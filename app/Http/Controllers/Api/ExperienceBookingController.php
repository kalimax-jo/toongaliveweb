<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ExperienceBookingController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'experience_id' => ['required', 'integer', 'exists:experiences,id'],
            'slot_id' => ['required', 'integer', 'exists:experience_slots,id'],
            'guests_count' => ['required', 'integer', 'min:1'],
            'addons' => ['array'],
            'addons.*.addon_id' => ['required', 'integer'],
            'addons.*.qty' => ['required', 'integer', 'min:1'],
            'table_id' => ['nullable', 'integer'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $userId = Auth::id();
        if (!$userId) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        return DB::transaction(function () use ($data, $userId) {
            $experience = DB::table('experiences')
                ->where('id', $data['experience_id'])
                ->where('status', 'published')
                ->first();

            if (!$experience) {
                return response()->json(['message' => 'Experience not found'], 404);
            }

            $slot = DB::table('experience_slots')
                ->where('id', $data['slot_id'])
                ->where('experience_id', $data['experience_id'])
                ->where('status', 'open')
                ->first();

            if (!$slot) {
                return response()->json(['message' => 'Slot not available'], 404);
            }

            $now = now();
            $heldQty = (int) DB::table('experience_slot_holds')
                ->where('slot_id', $slot->id)
                ->where('status', 'active')
                ->where('expires_at', '>', $now)
                ->sum('qty');

            $capacityAvailable = (int) $slot->capacity_total - (int) $slot->capacity_booked - $heldQty;
            if ($capacityAvailable < (int) $data['guests_count']) {
                return response()->json(['message' => 'Not enough capacity'], 409);
            }

            if (($experience->booking_mode ?? 'slot') === 'table') {
                if (empty($data['table_id'])) {
                    return response()->json(['message' => 'Table is required for this experience'], 422);
                }

                $tableAvailable = $this->isTableAvailable((int) $data['table_id'], (int) $slot->id, (int) $data['guests_count']);
                if (!$tableAvailable) {
                    return response()->json(['message' => 'Table not available'], 409);
                }
            }

            $policySnapshot = $this->resolvePolicySnapshot((int) $experience->id);

            $price = $slot->price_override ?? $experience->base_price;
            $subtotal = (float) $price;

            $addonsTotal = 0.0;
            $addonLines = [];
            $addonPayload = $data['addons'] ?? [];
            if (!empty($addonPayload)) {
                $addonIds = collect($addonPayload)->pluck('addon_id')->unique()->values()->all();
                $addons = DB::table('experience_addons')
                    ->whereIn('id', $addonIds)
                    ->where('experience_id', $experience->id)
                    ->where('active', true)
                    ->get()
                    ->keyBy('id');

                foreach ($addonPayload as $item) {
                    $addon = $addons->get($item['addon_id']);
                    if (!$addon) {
                        return response()->json(['message' => 'Invalid add-on selected'], 422);
                    }
                    $qty = (int) $item['qty'];
                    if (!empty($addon->max_qty) && $qty > (int) $addon->max_qty) {
                        return response()->json(['message' => 'Add-on quantity exceeds limit'], 422);
                    }
                    $unit = (float) $addon->price;
                    $lineTotal = round($unit * $qty, 2);
                    $addonsTotal += $lineTotal;
                    $addonLines[] = [
                        'addon_id' => $addon->id,
                        'qty' => $qty,
                        'unit_price' => $unit,
                        'line_total' => $lineTotal,
                    ];
                }
            }

            $feesTotal = 0.0;
            $total = round($subtotal + $addonsTotal + $feesTotal, 2);

            $bookingId = DB::table('experience_bookings')->insertGetId([
                'booking_ref' => 'EXPB-' . strtoupper(Str::random(8)),
                'user_id' => $userId,
                'vendor_id' => $experience->vendor_id,
                'experience_id' => $experience->id,
                'slot_id' => $slot->id,
                'guests_count' => (int) $data['guests_count'],
                'notes' => $data['notes'] ?? null,
                'subtotal' => $subtotal,
                'addons_total' => $addonsTotal,
                'fees_total' => $feesTotal,
                'total' => $total,
                'status' => 'pending',
                'policy_snapshot_json' => json_encode($policySnapshot),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            if (!empty($addonLines)) {
                $rows = array_map(function ($line) use ($bookingId) {
                    return [
                        'booking_id' => $bookingId,
                        'addon_id' => $line['addon_id'],
                        'qty' => $line['qty'],
                        'unit_price' => $line['unit_price'],
                        'line_total' => $line['line_total'],
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                }, $addonLines);
                DB::table('experience_booking_addons')->insert($rows);
            }

            DB::table('experience_slot_holds')->insert([
                'slot_id' => $slot->id,
                'booking_id' => $bookingId,
                'qty' => (int) $data['guests_count'],
                'expires_at' => now()->addMinutes(10),
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            if (($experience->booking_mode ?? 'slot') === 'table') {
                DB::table('experience_table_holds')->insert([
                    'slot_id' => $slot->id,
                    'table_id' => (int) $data['table_id'],
                    'user_id' => $userId,
                    'booking_id' => $bookingId,
                    'status' => 'held',
                    'expires_at' => now()->addMinutes(10),
                    'created_at' => now(),
                ]);
            }

            DB::table('experience_booking_status_logs')->insert([
                'booking_id' => $bookingId,
                'old_status' => 'pending',
                'new_status' => 'pending',
                'reason' => 'booking_created',
                'meta_json' => null,
                'created_at' => now(),
            ]);

            return response()->json([
                'booking_id' => $bookingId,
                'booking_ref' => DB::table('experience_bookings')->where('id', $bookingId)->value('booking_ref'),
                'status' => 'pending',
                'expires_at' => now()->addMinutes(10),
                'total' => $total,
                'currency' => $experience->currency ?? 'RWF',
            ], 201);
        });
    }

    public function show(int $id): JsonResponse
    {
        $userId = Auth::id();
        if (!$userId) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $booking = DB::table('experience_bookings as b')
            ->leftJoin('experiences as e', 'e.id', '=', 'b.experience_id')
            ->leftJoin('experience_slots as s', 's.id', '=', 'b.slot_id')
            ->where('b.id', $id)
            ->where('b.user_id', $userId)
            ->select([
                'b.*',
                'e.title as experience_title',
                'e.booking_mode as experience_booking_mode',
                's.start_at as slot_start_at',
                's.end_at as slot_end_at',
            ])
            ->first();

        if (!$booking) {
            return response()->json(['message' => 'Booking not found'], 404);
        }

        $addons = DB::table('experience_booking_addons as ba')
            ->leftJoin('experience_addons as a', 'a.id', '=', 'ba.addon_id')
            ->where('ba.booking_id', $id)
            ->select('a.name', 'ba.qty', 'ba.unit_price', 'ba.line_total')
            ->get();

        $payment = DB::table('experience_payments')
            ->where('booking_id', $id)
            ->orderByDesc('created_at')
            ->first();

        $ticket = DB::table('experience_tickets')
            ->where('booking_id', $id)
            ->first();

        $table = DB::table('experience_booking_tables as bt')
            ->leftJoin('experience_venue_tables as vt', 'vt.id', '=', 'bt.table_id')
            ->leftJoin('experience_venues as ve', 've.id', '=', 'vt.venue_id')
            ->where('bt.booking_id', $id)
            ->select('vt.table_code', 'vt.name as table_name', 'vt.zone', 've.name as venue_name', 'bt.status', 'bt.guests_count')
            ->first();

        return response()->json([
            'booking' => $booking,
            'addons' => $addons,
            'payment' => $payment,
            'ticket' => $ticket,
            'table' => $table,
        ]);
    }

    public function paymentStatus(int $id): JsonResponse
    {
        $userId = Auth::id();
        if (!$userId) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $booking = DB::table('experience_bookings')
            ->where('id', $id)
            ->where('user_id', $userId)
            ->first();

        if (!$booking) {
            return response()->json(['message' => 'Booking not found'], 404);
        }

        $payment = DB::table('experience_payments')
            ->where('booking_id', $id)
            ->orderByDesc('created_at')
            ->first();

        return response()->json([
            'booking_id' => $booking->id,
            'status' => $booking->status,
            'payment' => $payment,
        ]);
    }

    public function cancel(int $id): JsonResponse
    {
        $userId = Auth::id();
        if (!$userId) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        return DB::transaction(function () use ($id, $userId) {
            $booking = DB::table('experience_bookings')
                ->lockForUpdate()
                ->where('id', $id)
                ->where('user_id', $userId)
                ->first();

            if (!$booking) {
                return response()->json(['message' => 'Booking not found'], 404);
            }

            if (in_array($booking->status, ['cancelled', 'refunded', 'expired'], true)) {
                return response()->json(['message' => 'Booking already cancelled'], 400);
            }

            $newStatus = $booking->status === 'paid' ? 'cancelled' : 'cancelled';
            DB::table('experience_bookings')->where('id', $booking->id)->update([
                'status' => $newStatus,
                'cancelled_at' => now(),
                'updated_at' => now(),
            ]);

            DB::table('experience_slot_holds')
                ->where('booking_id', $booking->id)
                ->where('status', 'active')
                ->update([
                    'status' => 'released',
                    'updated_at' => now(),
                ]);

            DB::table('experience_table_holds')
                ->where('booking_id', $booking->id)
                ->where('status', 'held')
                ->update([
                    'status' => 'released',
                ]);

            DB::table('experience_booking_status_logs')->insert([
                'booking_id' => $booking->id,
                'old_status' => $booking->status,
                'new_status' => $newStatus,
                'reason' => 'user_cancel',
                'meta_json' => null,
                'created_at' => now(),
            ]);

            return response()->json(['message' => 'Booking cancelled', 'status' => $newStatus]);
        });
    }

    private function resolvePolicySnapshot(int $experienceId): array
    {
        $policy = DB::table('experience_policy as ep')
            ->join('cancellation_policies as p', 'p.id', '=', 'ep.policy_id')
            ->where('ep.experience_id', $experienceId)
            ->select('p.name', 'p.cancel_before_hours', 'p.refund_percent', 'p.voucher_instead', 'p.voucher_validity_days', 'p.notes')
            ->first();

        if ($policy) {
            return (array) $policy;
        }

        return [
            'name' => 'No policy',
            'cancel_before_hours' => 0,
            'refund_percent' => 0,
            'voucher_instead' => false,
            'voucher_validity_days' => null,
            'notes' => null,
        ];
    }

    private function isTableAvailable(int $tableId, int $slotId, int $guestsCount): bool
    {
        $now = now();
        $row = DB::table('experience_slot_table_inventory as i')
            ->join('experience_venue_tables as t', 't.id', '=', 'i.table_id')
            ->leftJoin('experience_booking_tables as bt', function ($join) use ($slotId) {
                $join->on('bt.table_id', '=', 't.id')
                    ->where('bt.slot_id', '=', $slotId)
                    ->whereIn('bt.status', ['paid', 'used']);
            })
            ->leftJoin('experience_table_holds as th', function ($join) use ($slotId, $now) {
                $join->on('th.table_id', '=', 't.id')
                    ->where('th.slot_id', '=', $slotId)
                    ->where('th.status', '=', 'held')
                    ->where('th.expires_at', '>', $now);
            })
            ->where('i.slot_id', $slotId)
            ->where('i.available', true)
            ->where('t.active', true)
            ->where('t.id', $tableId)
            ->where('t.max_capacity', '>=', $guestsCount)
            ->where('t.min_capacity', '<=', $guestsCount)
            ->whereNull('bt.id')
            ->whereNull('th.id')
            ->select('t.id')
            ->first();

        return (bool) $row;
    }
}
