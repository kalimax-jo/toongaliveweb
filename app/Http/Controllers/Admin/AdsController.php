<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Ad;

class AdsController extends Controller
{
    public function index(Request $request)
    {
        $query = Ad::with(['vendor', 'partner']);

        if ($request->has('vendor_id')) {
            $query->where('vendor_id', $request->get('vendor_id'));
        }

        if ($request->has('partner_id')) {
            $query->where('partner_id', $request->get('partner_id'));
        }

        if ($request->has('status')) {
            $query->where('status', $request->get('status'));
        }

        $ads = $query->orderBy('created_at', 'desc')->paginate($request->get('per_page', 20));

        return response()->json($ads);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'vendor_id' => 'nullable|exists:vendors,id',
            'partner_id' => 'nullable|exists:partners,id',
            'channels' => 'nullable|array',
            'start_at' => 'nullable|date',
            'end_at' => 'nullable|date',
            'time_slots' => 'nullable|array',
            'details' => 'nullable|string',
            'status' => 'nullable|in:draft,scheduled,running,completed,cancelled',
            'is_active' => 'nullable|boolean',
        ]);

        $ad = Ad::create($data);

        return response()->json(['ad' => $ad], 201);
    }

    public function show(Ad $ad)
    {
        $ad->load(['vendor', 'partner']);
        return response()->json($ad);
    }

    public function update(Request $request, Ad $ad)
    {
        // Allow partial updates for quick toggles from UI
        $data = $request->validate([
            'title' => 'sometimes|string|max:255',
            'vendor_id' => 'sometimes|nullable|exists:vendors,id',
            'partner_id' => 'sometimes|nullable|exists:partners,id',
            'channels' => 'sometimes|nullable|array',
            'start_at' => 'sometimes|nullable|date',
            'end_at' => 'sometimes|nullable|date',
            'time_slots' => 'sometimes|nullable|array',
            'details' => 'sometimes|nullable|string',
            'status' => 'sometimes|nullable|in:draft,scheduled,running,completed,cancelled',
            'is_active' => 'sometimes|nullable|boolean',
        ]);

        $ad->update($data);

        return response()->json(['ad' => $ad]);
    }

    public function destroy(Ad $ad)
    {
        $ad->delete();
        return response()->json(['success' => true]);
    }
}
