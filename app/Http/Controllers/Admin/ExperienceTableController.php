<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ExperienceTableController extends Controller
{
    public function venues(Request $request): JsonResponse
    {
        $query = DB::table('experience_venues as v')
            ->join('vendors as ve', 've.id', '=', 'v.vendor_id')
            ->whereNull('v.deleted_at');

        if ($vendorId = $request->input('vendor_id')) {
            $query->where('v.vendor_id', (int) $vendorId);
        }
        if ($active = $request->input('active')) {
            $query->where('v.active', filter_var($active, FILTER_VALIDATE_BOOLEAN));
        }

        $venues = $query
            ->orderBy('v.name')
            ->select([
                'v.id',
                'v.name',
                'v.address',
                'v.city',
                'v.lat',
                'v.lng',
                'v.active',
                'v.layout_zones_json',
                'v.vendor_id',
                've.business_name as vendor_name',
            ])
            ->get();

        $vendors = DB::table('vendors')->select('id', 'business_name')->orderBy('business_name')->get();

        return response()->json(['venues' => $venues, 'vendors' => $vendors]);
    }

    public function storeVenue(Request $request): JsonResponse
    {
        $data = $request->validate([
            'vendor_id' => ['required', 'integer', 'exists:vendors,id'],
            'name' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:255'],
            'lat' => ['nullable', 'numeric'],
            'lng' => ['nullable', 'numeric'],
            'active' => ['required', 'boolean'],
            'layout_zones_json' => ['nullable'],
        ]);

        if (array_key_exists('layout_zones_json', $data) && is_array($data['layout_zones_json'])) {
            $data['layout_zones_json'] = json_encode($data['layout_zones_json']);
        }

        $id = DB::table('experience_venues')->insertGetId([
            'vendor_id' => $data['vendor_id'],
            'name' => $data['name'],
            'address' => $data['address'],
            'city' => $data['city'],
            'lat' => $data['lat'] ?? null,
            'lng' => $data['lng'] ?? null,
            'active' => $data['active'],
            'layout_zones_json' => $data['layout_zones_json'] ?? null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json(['id' => $id], 201);
    }

    public function updateVenue(Request $request, int $id): JsonResponse
    {
        $data = $request->validate([
            'vendor_id' => ['required', 'integer', 'exists:vendors,id'],
            'name' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:255'],
            'lat' => ['nullable', 'numeric'],
            'lng' => ['nullable', 'numeric'],
            'active' => ['required', 'boolean'],
            'layout_zones_json' => ['nullable'],
        ]);

        if (array_key_exists('layout_zones_json', $data) && is_array($data['layout_zones_json'])) {
            $data['layout_zones_json'] = json_encode($data['layout_zones_json']);
        }

        DB::table('experience_venues')->where('id', $id)->update([
            'vendor_id' => $data['vendor_id'],
            'name' => $data['name'],
            'address' => $data['address'],
            'city' => $data['city'],
            'lat' => $data['lat'] ?? null,
            'lng' => $data['lng'] ?? null,
            'active' => $data['active'],
            'layout_zones_json' => $data['layout_zones_json'] ?? null,
            'updated_at' => now(),
        ]);

        return response()->json(['success' => true]);
    }

    public function deleteVenue(int $id): JsonResponse
    {
        $hasTables = DB::table('experience_venue_tables')->where('venue_id', $id)->whereNull('deleted_at')->exists();
        if ($hasTables) {
            return response()->json(['error' => 'Venue has tables'], 400);
        }

        DB::table('experience_venues')->where('id', $id)->update([
            'deleted_at' => now(),
            'active' => false,
            'updated_at' => now(),
        ]);

        return response()->json(['success' => true]);
    }

    public function tables(Request $request): JsonResponse
    {
        $query = DB::table('experience_venue_tables as t')
            ->join('vendors as v', 'v.id', '=', 't.vendor_id')
            ->leftJoin('experience_venues as ve', 've.id', '=', 't.venue_id')
            ->whereNull('t.deleted_at');

        if ($vendorId = $request->input('vendor_id')) {
            $query->where('t.vendor_id', (int) $vendorId);
        }
        if ($venueId = $request->input('venue_id')) {
            $query->where('t.venue_id', (int) $venueId);
        }
        if ($active = $request->input('active')) {
            $query->where('t.active', filter_var($active, FILTER_VALIDATE_BOOLEAN));
        }

        $tables = $query
            ->orderBy('t.table_code')
            ->select([
                't.id',
                't.table_code',
                't.name',
                't.zone',
                't.min_capacity',
                't.max_capacity',
                't.active',
                't.layout_order',
                't.layout_x',
                't.layout_y',
                't.layout_w',
                't.layout_h',
                't.layout_rotation',
                't.vendor_id',
                't.venue_id',
                'v.business_name as vendor_name',
                've.name as venue_name',
            ])
            ->get();

        $vendors = DB::table('vendors')->select('id', 'business_name')->orderBy('business_name')->get();
        $venues = DB::table('experience_venues')
            ->whereNull('deleted_at')
            ->select('id', 'name', 'vendor_id', 'address', 'city', 'lat', 'lng', 'active', 'layout_zones_json')
            ->orderBy('name')
            ->get();

        return response()->json(['tables' => $tables, 'vendors' => $vendors, 'venues' => $venues]);
    }

    public function storeTable(Request $request): JsonResponse
    {
        $data = $request->validate([
            'vendor_id' => ['required', 'integer', 'exists:vendors,id'],
            'venue_id' => ['nullable', 'integer', 'exists:experience_venues,id'],
            'table_code' => ['required', 'string', 'max:50'],
            'name' => ['required', 'string', 'max:255'],
            'zone' => ['nullable', 'string', 'max:100'],
            'min_capacity' => ['required', 'integer', 'min:1'],
            'max_capacity' => ['required', 'integer', 'min:1'],
            'active' => ['required', 'boolean'],
            'layout_order' => ['nullable', 'integer'],
            'layout_x' => ['nullable', 'integer'],
            'layout_y' => ['nullable', 'integer'],
            'layout_w' => ['nullable', 'integer'],
            'layout_h' => ['nullable', 'integer'],
            'layout_rotation' => ['nullable', 'integer'],
        ]);

        if ($data['max_capacity'] < $data['min_capacity']) {
            return response()->json(['error' => 'Max capacity must be >= min capacity'], 422);
        }

        $exists = DB::table('experience_venue_tables')
            ->where('vendor_id', $data['vendor_id'])
            ->where('table_code', $data['table_code'])
            ->whereNull('deleted_at')
            ->exists();
        if ($exists) {
            return response()->json(['error' => 'Table code already exists for vendor'], 422);
        }

        $id = DB::table('experience_venue_tables')->insertGetId([
            'vendor_id' => $data['vendor_id'],
            'venue_id' => $data['venue_id'] ?? null,
            'table_code' => $data['table_code'],
            'name' => $data['name'],
            'zone' => $data['zone'] ?? null,
            'min_capacity' => $data['min_capacity'],
            'max_capacity' => $data['max_capacity'],
            'active' => $data['active'],
            'layout_order' => $data['layout_order'] ?? 0,
            'layout_x' => $data['layout_x'] ?? null,
            'layout_y' => $data['layout_y'] ?? null,
            'layout_w' => $data['layout_w'] ?? null,
            'layout_h' => $data['layout_h'] ?? null,
            'layout_rotation' => $data['layout_rotation'] ?? null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json(['id' => $id], 201);
    }

    public function updateTable(Request $request, int $id): JsonResponse
    {
        $data = $request->validate([
            'vendor_id' => ['required', 'integer', 'exists:vendors,id'],
            'venue_id' => ['nullable', 'integer', 'exists:experience_venues,id'],
            'table_code' => ['required', 'string', 'max:50'],
            'name' => ['required', 'string', 'max:255'],
            'zone' => ['nullable', 'string', 'max:100'],
            'min_capacity' => ['required', 'integer', 'min:1'],
            'max_capacity' => ['required', 'integer', 'min:1'],
            'active' => ['required', 'boolean'],
            'layout_order' => ['nullable', 'integer'],
            'layout_x' => ['nullable', 'integer'],
            'layout_y' => ['nullable', 'integer'],
            'layout_w' => ['nullable', 'integer'],
            'layout_h' => ['nullable', 'integer'],
            'layout_rotation' => ['nullable', 'integer'],
        ]);

        if ($data['max_capacity'] < $data['min_capacity']) {
            return response()->json(['error' => 'Max capacity must be >= min capacity'], 422);
        }

        $exists = DB::table('experience_venue_tables')
            ->where('vendor_id', $data['vendor_id'])
            ->where('table_code', $data['table_code'])
            ->where('id', '<>', $id)
            ->whereNull('deleted_at')
            ->exists();
        if ($exists) {
            return response()->json(['error' => 'Table code already exists for vendor'], 422);
        }

        DB::table('experience_venue_tables')->where('id', $id)->update([
            'vendor_id' => $data['vendor_id'],
            'venue_id' => $data['venue_id'] ?? null,
            'table_code' => $data['table_code'],
            'name' => $data['name'],
            'zone' => $data['zone'] ?? null,
            'min_capacity' => $data['min_capacity'],
            'max_capacity' => $data['max_capacity'],
            'active' => $data['active'],
            'layout_order' => $data['layout_order'] ?? 0,
            'layout_x' => $data['layout_x'] ?? null,
            'layout_y' => $data['layout_y'] ?? null,
            'layout_w' => $data['layout_w'] ?? null,
            'layout_h' => $data['layout_h'] ?? null,
            'layout_rotation' => $data['layout_rotation'] ?? null,
            'updated_at' => now(),
        ]);

        return response()->json(['success' => true]);
    }

    public function deleteTable(int $id): JsonResponse
    {
        $hasBooking = DB::table('experience_booking_tables')->where('table_id', $id)->exists();
        if ($hasBooking) {
            return response()->json(['error' => 'Table linked to bookings'], 400);
        }

        DB::table('experience_venue_tables')->where('id', $id)->update([
            'deleted_at' => now(),
            'active' => false,
            'updated_at' => now(),
        ]);

        return response()->json(['success' => true]);
    }

    public function slotInventory(Request $request): JsonResponse
    {
        $query = DB::table('experience_slot_table_inventory as i')
            ->join('experience_slots as s', 's.id', '=', 'i.slot_id')
            ->join('experiences as e', 'e.id', '=', 's.experience_id')
            ->join('experience_venue_tables as t', 't.id', '=', 'i.table_id');

        if ($experienceId = $request->input('experience_id')) {
            $query->where('s.experience_id', (int) $experienceId);
        }
        if ($slotId = $request->input('slot_id')) {
            $query->where('i.slot_id', (int) $slotId);
        }

        $items = $query
            ->orderBy('s.start_at')
            ->select([
                'i.id',
                'i.slot_id',
                'i.table_id',
                'i.available',
                's.start_at',
                's.end_at',
                'e.title as experience_title',
                't.table_code',
                't.name as table_name',
                't.max_capacity',
            ])
            ->get();

        $experiences = DB::table('experiences')->select('id', 'title')->orderBy('title')->get();
        $slots = DB::table('experience_slots')
            ->join('experiences as e', 'e.id', '=', 'experience_slots.experience_id')
            ->select('experience_slots.id', 'experience_slots.start_at', 'e.title as experience_title')
            ->orderBy('experience_slots.start_at')
            ->get();
        $tables = DB::table('experience_venue_tables')->whereNull('deleted_at')->select('id', 'table_code')->orderBy('table_code')->get();

        return response()->json([
            'items' => $items,
            'experiences' => $experiences,
            'slots' => $slots,
            'tables' => $tables,
        ]);
    }

    public function storeSlotInventory(Request $request): JsonResponse
    {
        $data = $request->validate([
            'slot_id' => ['required', 'integer', 'exists:experience_slots,id'],
            'table_id' => ['required', 'integer', 'exists:experience_venue_tables,id'],
            'available' => ['required', 'boolean'],
        ]);

        $exists = DB::table('experience_slot_table_inventory')
            ->where('slot_id', $data['slot_id'])
            ->where('table_id', $data['table_id'])
            ->exists();
        if ($exists) {
            return response()->json(['error' => 'Table already exists for slot'], 422);
        }

        $id = DB::table('experience_slot_table_inventory')->insertGetId([
            'slot_id' => $data['slot_id'],
            'table_id' => $data['table_id'],
            'available' => $data['available'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json(['id' => $id], 201);
    }

    public function updateSlotInventory(Request $request, int $id): JsonResponse
    {
        $data = $request->validate([
            'available' => ['required', 'boolean'],
        ]);

        DB::table('experience_slot_table_inventory')->where('id', $id)->update([
            'available' => $data['available'],
            'updated_at' => now(),
        ]);

        return response()->json(['success' => true]);
    }

    public function deleteSlotInventory(int $id): JsonResponse
    {
        DB::table('experience_slot_table_inventory')->where('id', $id)->delete();
        return response()->json(['success' => true]);
    }

    public function tableHolds(Request $request): JsonResponse
    {
        $query = DB::table('experience_table_holds as h')
            ->join('experience_slots as s', 's.id', '=', 'h.slot_id')
            ->join('experience_venue_tables as t', 't.id', '=', 'h.table_id')
            ->join('users as u', 'u.id', '=', 'h.user_id');

        if ($status = $request->input('status')) {
            $query->where('h.status', $status);
        }

        $holds = $query
            ->orderByDesc('h.created_at')
            ->select([
                'h.id',
                'h.status',
                'h.expires_at',
                'h.created_at',
                's.start_at',
                't.table_code',
                'u.name as user_name',
                'h.booking_id',
            ])
            ->limit(300)
            ->get();

        return response()->json(['holds' => $holds]);
    }

    public function releaseTableHold(int $id): JsonResponse
    {
        DB::table('experience_table_holds')->where('id', $id)->update([
            'status' => 'released',
        ]);

        return response()->json(['success' => true]);
    }

    public function bookingTables(Request $request): JsonResponse
    {
        $query = DB::table('experience_booking_tables as bt')
            ->join('experience_bookings as b', 'b.id', '=', 'bt.booking_id')
            ->join('experience_slots as s', 's.id', '=', 'bt.slot_id')
            ->join('experience_venue_tables as t', 't.id', '=', 'bt.table_id')
            ->join('experiences as e', 'e.id', '=', 'b.experience_id');

        if ($status = $request->input('status')) {
            $query->where('bt.status', $status);
        }
        if ($slotId = $request->input('slot_id')) {
            $query->where('bt.slot_id', (int) $slotId);
        }

        $rows = $query
            ->orderByDesc('bt.created_at')
            ->select([
                'bt.id',
                'b.booking_ref',
                'e.title as experience_title',
                's.start_at',
                't.table_code',
                'bt.guests_count',
                'bt.status',
            ])
            ->limit(300)
            ->get();

        $slots = DB::table('experience_slots')
            ->join('experiences as e', 'e.id', '=', 'experience_slots.experience_id')
            ->select('experience_slots.id', 'experience_slots.start_at', 'e.title as experience_title')
            ->orderBy('experience_slots.start_at')
            ->get();
        $tables = DB::table('experience_venue_tables')->whereNull('deleted_at')->select('id', 'table_code')->orderBy('table_code')->get();

        return response()->json(['rows' => $rows, 'slots' => $slots, 'tables' => $tables]);
    }

    public function reassignBookingTable(Request $request, int $id): JsonResponse
    {
        $data = $request->validate([
            'table_id' => ['required', 'integer', 'exists:experience_venue_tables,id'],
        ]);

        $bookingTable = DB::table('experience_booking_tables')->where('id', $id)->first();
        if (!$bookingTable) {
            return response()->json(['error' => 'Booking table not found'], 404);
        }
        if ($bookingTable->status === 'used') {
            return response()->json(['error' => 'Cannot reassign after use'], 400);
        }

        $exists = DB::table('experience_booking_tables')
            ->where('slot_id', $bookingTable->slot_id)
            ->where('table_id', $data['table_id'])
            ->exists();
        if ($exists) {
            return response()->json(['error' => 'Table already assigned for this slot'], 400);
        }

        DB::table('experience_booking_tables')->where('id', $id)->update([
            'table_id' => $data['table_id'],
            'updated_at' => now(),
        ]);

        return response()->json(['success' => true]);
    }

    public function voidBookingTable(int $id): JsonResponse
    {
        DB::table('experience_booking_tables')->where('id', $id)->update([
            'status' => 'cancelled',
            'updated_at' => now(),
        ]);

        return response()->json(['success' => true]);
    }
}
