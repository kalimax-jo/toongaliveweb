<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ExperienceTableBookingSeeder extends Seeder
{
    public function run(): void
    {
        $vendorId = 4;
        $userId = 9;

        $vendor = DB::table('vendors')->where('id', $vendorId)->first();
        $user = DB::table('users')->where('id', $userId)->first();

        if (!$vendor) {
            throw new \RuntimeException("Vendor {$vendorId} not found.");
        }
        if (!$user) {
            throw new \RuntimeException("User {$userId} not found.");
        }

        $typeId = DB::table('experience_types')->orderBy('id')->value('id');
        if (!$typeId) {
            $typeId = DB::table('experience_types')->insertGetId([
                'code' => 'table_dining',
                'name' => 'Table Dining',
                'description' => 'Seeded table-based experience',
                'icon' => null,
                'sort_order' => 0,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $experienceId = DB::table('experiences')
            ->where('vendor_id', $vendorId)
            ->where('title', 'Seeded Table Experience')
            ->value('id');

        if (!$experienceId) {
            $experienceId = DB::table('experiences')->insertGetId([
                'vendor_id' => $vendorId,
                'type_id' => $typeId,
                'title' => 'Seeded Table Experience',
                'description' => 'Seeded experience with table-based booking.',
                'base_price' => 15000,
                'currency' => 'RWF',
                'location_name' => 'Kigali',
                'address' => 'Seeded Venue Address',
                'lat' => null,
                'lng' => null,
                'cover_media_url' => null,
                'gallery_media_json' => json_encode([]),
                'status' => 'published',
                'booking_mode' => 'table',
                'is_featured' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $start = now()->addDays(2)->setTime(19, 0, 0);
        $end = (clone $start)->addHours(2);
        $slotId = DB::table('experience_slots')->insertGetId([
            'experience_id' => $experienceId,
            'start_at' => $start,
            'end_at' => $end,
            'capacity_total' => 30,
            'capacity_booked' => 0,
            'price_override' => null,
            'status' => 'open',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $venueId = DB::table('experience_venues')
            ->where('vendor_id', $vendorId)
            ->where('name', 'Seeded Venue')
            ->value('id');

        if (!$venueId) {
            $venueId = DB::table('experience_venues')->insertGetId([
                'vendor_id' => $vendorId,
                'name' => 'Seeded Venue',
                'address' => 'Seeded Venue Address',
                'city' => 'Kigali',
                'lat' => null,
                'lng' => null,
                'active' => true,
                'layout_zones_json' => json_encode([
                    [
                        'id' => 'zone_seed',
                        'name' => 'VIP',
                        'color' => '#f59e0b',
                        'layout_x' => 40,
                        'layout_y' => 40,
                        'layout_w' => 240,
                        'layout_h' => 140,
                    ],
                ]),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $vendorPrefix = preg_replace('/[^A-Za-z0-9]/', '', (string) $vendor->business_name);
        $vendorPrefix = strtoupper(substr($vendorPrefix, 0, 3));
        $vendorPrefix = str_pad($vendorPrefix, 3, 'X');
        $codeBase = 'TABLE-' . $vendorPrefix . '-';
        $maxCode = DB::table('experience_venue_tables')
            ->where('vendor_id', $vendorId)
            ->where('table_code', 'like', $codeBase . '%')
            ->pluck('table_code')
            ->map(function ($code) use ($codeBase) {
                $num = (int) str_replace($codeBase, '', $code);
                return $num;
            })
            ->max();
        $nextCode = $codeBase . str_pad((string) (($maxCode ?? 0) + 1), 3, '0', STR_PAD_LEFT);

        $tableId = DB::table('experience_venue_tables')->insertGetId([
            'vendor_id' => $vendorId,
            'venue_id' => $venueId,
            'table_code' => $nextCode,
            'name' => 'Window Table',
            'zone' => 'VIP',
            'min_capacity' => 2,
            'max_capacity' => 4,
            'active' => true,
            'layout_order' => 0,
            'layout_x' => 80,
            'layout_y' => 120,
            'layout_w' => 100,
            'layout_h' => 70,
            'layout_rotation' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('experience_slot_table_inventory')->insert([
            'slot_id' => $slotId,
            'table_id' => $tableId,
            'available' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $guests = 2;
        $subtotal = 15000;
        $addonsTotal = 0;
        $feesTotal = 0;
        $total = $subtotal + $addonsTotal + $feesTotal;

        $bookingId = DB::table('experience_bookings')->insertGetId([
            'booking_ref' => 'EXPB-' . strtoupper(Str::random(8)),
            'user_id' => $userId,
            'vendor_id' => $vendorId,
            'experience_id' => $experienceId,
            'slot_id' => $slotId,
            'guests_count' => $guests,
            'notes' => 'Seeded booking',
            'subtotal' => $subtotal,
            'addons_total' => $addonsTotal,
            'fees_total' => $feesTotal,
            'total' => $total,
            'status' => 'paid',
            'policy_snapshot_json' => json_encode([
                'name' => 'Seeded policy',
                'refund_percent' => 0,
                'cancel_before_hours' => 0,
            ]),
            'paid_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('experience_slot_holds')->insert([
            'slot_id' => $slotId,
            'booking_id' => $bookingId,
            'qty' => $guests,
            'expires_at' => now()->addMinutes(10),
            'status' => 'converted',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('experience_table_holds')->insert([
            'slot_id' => $slotId,
            'table_id' => $tableId,
            'user_id' => $userId,
            'booking_id' => $bookingId,
            'status' => 'converted',
            'expires_at' => now()->addMinutes(10),
            'created_at' => now(),
        ]);

        DB::table('experience_booking_tables')->insert([
            'booking_id' => $bookingId,
            'slot_id' => $slotId,
            'table_id' => $tableId,
            'guests_count' => $guests,
            'assigned_by_user_id' => null,
            'status' => 'paid',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('experience_payments')->insert([
            'booking_id' => $bookingId,
            'provider' => 'momo',
            'provider_reference' => 'SEED-' . strtoupper(Str::random(10)),
            'amount' => $total,
            'currency' => 'RWF',
            'status' => 'success',
            'callback_payload_json' => json_encode(['seeded' => true]),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('experience_tickets')->insert([
            'booking_id' => $bookingId,
            'qr_token' => Str::random(32),
            'status' => 'valid',
            'validated_by_vendor_user_id' => null,
            'validated_at' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
