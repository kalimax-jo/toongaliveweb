<?php

namespace App\Services\Payments;

use App\Jobs\ProcessCashbackPayout;
use App\Jobs\ProcessVendorPayout;
use App\Models\Payment;
use App\Models\Setting;
use App\Services\MilesService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class ExperiencePaymentService
{
    public function completeBookingPayment(int $bookingId, array $paymentData = []): array
    {
        return DB::transaction(function () use ($bookingId, $paymentData) {
            $booking = DB::table('experience_bookings')
                ->lockForUpdate()
                ->where('id', $bookingId)
                ->first();

            if (!$booking) {
                throw new \RuntimeException('Experience booking not found.');
            }

            if ($booking->status === 'paid') {
                return [
                    'status' => 'already_paid',
                    'booking_id' => $booking->id,
                ];
            }

            $experience = DB::table('experiences')->where('id', $booking->experience_id)->first();
            $vendor = DB::table('vendors')->where('id', $booking->vendor_id)->first();

            $commissionRate = (float) ($vendor->commission_rate ?? Setting::get('default_commission_rate', 10));
            $grossCommission = round(((float) $booking->total) * ($commissionRate / 100), 2);
            $vendorShare = max(0.0, round(((float) $booking->total) - $grossCommission, 2));

            $defaultCashback = (float) Setting::get(
                'default_cashback_percentage',
                Setting::get('cashback_percentage', 0)
            );
            $cashbackPct = $experience && $experience->cashback_percentage !== null
                ? (float) $experience->cashback_percentage
                : $defaultCashback;
            $cashbackTotal = 0.0;
            if ($experience && $experience->can_have_cashback && $cashbackPct > 0) {
                $cashbackTotal = round(((float) $booking->total) * ($cashbackPct / 100), 2);
            }
            if ($cashbackTotal > $grossCommission) {
                $cashbackTotal = $grossCommission;
            }

            $toongaNet = round($grossCommission - $cashbackTotal, 2);
            if ($toongaNet < 0) {
                $toongaNet = 0;
            }

            $milesEarned = 0;
            if ($experience && $experience->can_have_miles) {
                $rate = (float) Setting::get('miles_conversion_rate', Setting::get('miles_to_currency_rate', 1000));
                $milesEarned = $rate > 0 ? (int) floor(((float) $booking->total) / $rate) : 0;
            }

            DB::table('experience_bookings')
                ->where('id', $booking->id)
                ->update([
                    'status' => 'paid',
                    'paid_at' => now(),
                    'commission_rate' => $commissionRate,
                    'commission_amount' => $grossCommission,
                    'vendor_amount' => $vendorShare,
                    'toonga_amount' => $toongaNet,
                    'cashback_amount' => $cashbackTotal,
                    'miles_earned' => $milesEarned,
                    'updated_at' => now(),
                ]);

            DB::table('experience_booking_status_logs')->insert([
                'booking_id' => $booking->id,
                'old_status' => $booking->status,
                'new_status' => 'paid',
                'reason' => $paymentData['status_reason'] ?? null,
                'meta_json' => !empty($paymentData) ? json_encode($paymentData) : null,
                'created_at' => now(),
            ]);

            DB::table('experience_slot_holds')
                ->where('booking_id', $booking->id)
                ->where('status', 'active')
                ->update([
                    'status' => 'converted',
                    'updated_at' => now(),
                ]);

            DB::table('experience_table_holds')
                ->where('booking_id', $booking->id)
                ->where('status', 'held')
                ->update([
                    'status' => 'converted',
                ]);

            $this->ensureBookingTableAssignment($booking->id);
            $this->incrementSlotCapacity($booking->slot_id, (int) $booking->guests_count);
            $this->ensureTicket($booking->id);
            $this->upsertExperiencePayment($booking->id, $paymentData);

            $this->createVendorSharePayment($booking, $vendorShare, $commissionRate, $cashbackTotal);
            $this->createCashbackPayment($booking, $cashbackTotal, $commissionRate);
            $this->createCommissionPayment($booking, $toongaNet, $grossCommission, $commissionRate, $cashbackTotal, $vendorShare);
            $this->creditMiles($booking, $milesEarned);

            return [
                'status' => 'paid',
                'booking_id' => $booking->id,
                'commission_rate' => $commissionRate,
                'commission_amount' => $grossCommission,
                'vendor_amount' => $vendorShare,
                'toonga_amount' => $toongaNet,
                'cashback_amount' => $cashbackTotal,
                'miles_earned' => $milesEarned,
            ];
        });
    }

    protected function upsertExperiencePayment(int $bookingId, array $paymentData): void
    {
        if (empty($paymentData['provider']) || empty($paymentData['provider_reference'])) {
            return;
        }

        $payload = [
            'booking_id' => $bookingId,
            'provider' => $paymentData['provider'],
            'provider_reference' => $paymentData['provider_reference'],
            'amount' => $paymentData['amount'] ?? 0,
            'currency' => $paymentData['currency'] ?? 'RWF',
            'status' => $paymentData['status'] ?? 'success',
            'callback_payload_json' => isset($paymentData['callback_payload'])
                ? json_encode($paymentData['callback_payload'])
                : null,
            'updated_at' => now(),
        ];

        $existing = DB::table('experience_payments')
            ->where('provider_reference', $paymentData['provider_reference'])
            ->first();

        if ($existing) {
            DB::table('experience_payments')
                ->where('id', $existing->id)
                ->update($payload);
            return;
        }

        $payload['created_at'] = now();
        DB::table('experience_payments')->insert($payload);
    }

    protected function ensureTicket(int $bookingId): void
    {
        $exists = DB::table('experience_tickets')->where('booking_id', $bookingId)->exists();
        if ($exists) {
            return;
        }

        DB::table('experience_tickets')->insert([
            'booking_id' => $bookingId,
            'qr_token' => 'EXP-TKT-' . Str::upper(Str::random(10)),
            'status' => 'valid',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    protected function ensureBookingTableAssignment(int $bookingId): void
    {
        $booking = DB::table('experience_bookings as b')
            ->join('experiences as e', 'e.id', '=', 'b.experience_id')
            ->select('b.id', 'b.slot_id', 'b.guests_count', 'b.user_id', 'e.booking_mode')
            ->where('b.id', $bookingId)
            ->first();

        if (!$booking || ($booking->booking_mode ?? 'slot') !== 'table') {
            return;
        }

        $existing = DB::table('experience_booking_tables')->where('booking_id', $bookingId)->exists();
        if ($existing) {
            return;
        }

        $hold = DB::table('experience_table_holds')
            ->where('booking_id', $bookingId)
            ->orderByDesc('created_at')
            ->first();

        if (!$hold) {
            return;
        }

        DB::table('experience_booking_tables')->insert([
            'booking_id' => $bookingId,
            'slot_id' => $booking->slot_id,
            'table_id' => $hold->table_id,
            'guests_count' => $booking->guests_count,
            'assigned_by_user_id' => $booking->user_id,
            'status' => 'paid',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    protected function incrementSlotCapacity(int $slotId, int $guestsCount): void
    {
        DB::table('experience_slots')->where('id', $slotId)->increment('capacity_booked', max(0, $guestsCount));
    }

    protected function createVendorSharePayment(object $booking, float $vendorShare, float $commissionRate, float $cashbackTotal): void
    {
        if ($vendorShare <= 0) {
            return;
        }

        $exists = Payment::query()
            ->where('payment_type', Payment::TYPE_VENDOR_SHARE)
            ->where('vendor_id', $booking->vendor_id)
            ->where('metadata->experience_booking_id', $booking->id)
            ->exists();

        if ($exists) {
            return;
        }

        $vendorPayment = Payment::create([
            'payment_type' => Payment::TYPE_VENDOR_SHARE,
            'vendor_id' => $booking->vendor_id,
            'amount' => $vendorShare,
            'currency' => $booking->currency ?? 'RWF',
            'status' => Payment::STATUS_PENDING,
            'description' => "Vendor payout for experience booking {$booking->booking_ref}",
            'metadata' => [
                'experience_booking_id' => $booking->id,
                'experience_id' => $booking->experience_id,
                'commission_rate' => $commissionRate,
                'cashback_amount' => $cashbackTotal,
            ],
            'reference_number' => 'TMP-' . Str::uuid(),
        ]);
        $vendorPayment->update(['reference_number' => $vendorPayment->generateReferenceNumber()]);

        ProcessVendorPayout::dispatch($vendorPayment->id)->onQueue('payments');
    }

    protected function createCashbackPayment(object $booking, float $cashbackTotal, float $commissionRate): void
    {
        if ($cashbackTotal <= 0 || !$booking->user_id) {
            return;
        }

        $exists = Payment::query()
            ->where('payment_type', Payment::TYPE_CASHBACK)
            ->where('user_id', $booking->user_id)
            ->where('currency', $booking->currency ?? 'RWF')
            ->where('metadata->experience_booking_id', $booking->id)
            ->exists();

        if ($exists) {
            return;
        }

        $cashbackPayment = Payment::create([
            'payment_type' => Payment::TYPE_CASHBACK,
            'user_id' => $booking->user_id,
            'amount' => $cashbackTotal,
            'currency' => $booking->currency ?? 'RWF',
            'status' => Payment::STATUS_PENDING,
            'description' => "Cashback reward for experience booking {$booking->booking_ref}",
            'metadata' => [
                'experience_booking_id' => $booking->id,
                'experience_id' => $booking->experience_id,
                'commission_rate' => $commissionRate,
            ],
            'reference_number' => 'TMP-' . Str::uuid(),
        ]);
        $cashbackPayment->update(['reference_number' => $cashbackPayment->generateReferenceNumber()]);

        ProcessCashbackPayout::dispatch($cashbackPayment->id)->onQueue('payments');
    }

    protected function createCommissionPayment(object $booking, float $toongaNet, float $grossCommission, float $commissionRate, float $cashbackTotal, float $vendorShare): void
    {
        if ($toongaNet <= 0) {
            return;
        }

        $exists = Payment::query()
            ->where('payment_type', Payment::TYPE_COMMISSION)
            ->where('metadata->experience_booking_id', $booking->id)
            ->exists();

        if ($exists) {
            return;
        }

        $commissionPayment = Payment::create([
            'payment_type' => Payment::TYPE_COMMISSION,
            'amount' => $toongaNet,
            'currency' => $booking->currency ?? 'RWF',
            'status' => Payment::STATUS_COMPLETED,
            'description' => "Toonga commission for experience booking {$booking->booking_ref}",
            'metadata' => [
                'experience_booking_id' => $booking->id,
                'experience_id' => $booking->experience_id,
                'gross_commission' => $grossCommission,
                'commission_rate' => $commissionRate,
                'cashback_amount' => $cashbackTotal,
                'vendor_amount' => $vendorShare,
            ],
            'reference_number' => 'TMP-' . Str::uuid(),
        ]);
        $commissionPayment->update(['reference_number' => $commissionPayment->generateReferenceNumber()]);
    }

    protected function creditMiles(object $booking, int $milesEarned): void
    {
        if ($milesEarned <= 0 || !$booking->user_id) {
            return;
        }

        $exists = Payment::query()
            ->where('payment_type', Payment::TYPE_CASHBACK)
            ->where('user_id', $booking->user_id)
            ->where('currency', 'MILES')
            ->where('metadata->experience_booking_id', $booking->id)
            ->exists();

        if ($exists) {
            return;
        }

        try {
            $milesService = app(MilesService::class);
            $added = $milesService->addMiles(
                $booking->user_id,
                $milesEarned,
                "Miles reward for experience booking {$booking->booking_ref}",
                'experience_booking',
                $booking->id
            );

            if ($added) {
                $milesPayment = Payment::create([
                    'payment_type' => Payment::TYPE_CASHBACK,
                    'user_id' => $booking->user_id,
                    'amount' => $milesEarned,
                    'currency' => 'MILES',
                    'status' => Payment::STATUS_COMPLETED,
                    'description' => "Miles reward for experience booking {$booking->booking_ref}",
                    'metadata' => [
                        'experience_booking_id' => $booking->id,
                        'experience_id' => $booking->experience_id,
                        'reward_miles' => $milesEarned,
                    ],
                    'reference_number' => 'TMP-' . Str::uuid(),
                ]);
                $milesPayment->update(['reference_number' => $milesPayment->generateReferenceNumber()]);
            }
        } catch (\Throwable $e) {
            Log::error('experience.miles_credit_failed', [
                'booking_id' => $booking->id,
                'user_id' => $booking->user_id,
                'miles' => $milesEarned,
                'message' => $e->getMessage(),
            ]);
        }
    }
}
