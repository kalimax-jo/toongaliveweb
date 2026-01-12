<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TicketController extends Controller
{
    public function index(Request $request)
    {
        $query = Ticket::query()->orderByDesc('created_at');

        if ($request->filled('search')) {
            $search = trim($request->input('search'));
            $query->where(function ($builder) use ($search) {
                $builder->where('ticket_name', 'like', "%{$search}%")
                    ->orWhere('ticket_class', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('reel_id')) {
            $query->where('reel_id', $request->input('reel_id'));
        }

        if ($request->boolean('paginated', true)) {
            $perPage = (int) $request->input('per_page', 15);
            return response()->json($query->paginate($perPage));
        }

        return response()->json(['data' => $query->get()]);
    }

    public function show(Ticket $ticket)
    {
        return response()->json(['data' => $ticket]);
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request);
        $data['unique_ticket_code'] = $data['unique_ticket_code'] ?? Str::uuid()->toString();
        $ticket = Ticket::create($data);
        return response()->json(['data' => $ticket], 201);
    }

    public function update(Request $request, Ticket $ticket)
    {
        $data = $this->validateData($request, $ticket->id);
        if (!isset($data['unique_ticket_code'])) {
            unset($data['unique_ticket_code']);
        }
        $ticket->update($data);
        return response()->json(['data' => $ticket]);
    }

    public function destroy(Ticket $ticket)
    {
        $ticket->delete();
        return response()->json(['deleted' => true]);
    }

    protected function validateData(Request $request, ?int $currentId = null): array
    {
        $payload = $request->validate([
            'reel_id' => 'nullable|exists:reels,id',
            'event_id' => 'nullable|integer',
            'ticket_name' => 'required|string|max:255',
            'ticket_type' => 'nullable|string|max:50',
            'ticket_class' => 'nullable|string|max:50',
            'seat_mode' => 'nullable|string|in:ga,seatmap',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'fee' => 'nullable|numeric|min:0',
            'currency' => 'required|string|size:3',
            'quantity_available' => 'nullable|integer|min:0',
            'max_per_user' => 'nullable|integer|min:1',
            'event_date' => 'nullable|date',
            'event_start_time' => 'nullable|date_format:H:i',
            'event_end_time' => 'nullable|date_format:H:i',
            'entry_start_time' => 'nullable|date_format:H:i',
            'entry_end_time' => 'nullable|date_format:H:i',
            'venue_name' => 'nullable|string|max:255',
            'address' => 'nullable|string|max:255',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'is_vip_table' => 'nullable|boolean',
            'table_number' => 'nullable|string|max:50',
            'number_of_seats' => 'nullable|integer|min:1',
            'includes_bottles' => 'nullable|boolean',
            'table_zone' => 'nullable|string|max:100',
            'perks' => 'nullable|array',
            'ticket_image' => 'nullable|string|max:255',
            'event_banner' => 'nullable|string|max:255',
            'event_video_url' => 'nullable|string|max:255',
            'notify_event_update' => 'nullable|boolean',
            'notify_cancellation' => 'nullable|boolean',
            'notify_reminder_sent' => 'nullable|boolean',
            'status' => 'nullable|string|max:30',
            'is_refundable' => 'nullable|boolean',
            'refund_policy' => 'nullable|string',
            'unique_ticket_code' => 'nullable|string|max:255|unique:tickets,unique_ticket_code,' . ($currentId ?? 'NULL') . ',id',
        ]);

        $payload['ticket_type'] = $payload['ticket_type'] ?? 'general';
        $payload['ticket_class'] = $payload['ticket_class'] ?? 'standard';
        $payload['seat_mode'] = $payload['seat_mode'] ?? 'ga';
        $payload['status'] = $payload['status'] ?? 'draft';
        $payload['fee'] = $payload['fee'] ?? 0;

        // In seatmap mode, quantity is derived from seats, so ignore quantity_available if not provided
        if (($payload['seat_mode'] ?? 'ga') === 'seatmap' && !isset($payload['quantity_available'])) {
          $payload['quantity_available'] = null;
        }

        // Perks: allow array to pass through; sanitize empty arrays to null
        if (isset($payload['perks']) && is_array($payload['perks'])) {
            $payload['perks'] = array_filter($payload['perks'], fn($v) => $v !== null && $v !== '');
            if (empty($payload['perks'])) {
                $payload['perks'] = null;
            }
        }

        return $payload;
    }
}
