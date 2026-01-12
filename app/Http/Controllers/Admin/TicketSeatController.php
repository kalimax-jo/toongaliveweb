<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use App\Models\TicketSeat;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TicketSeatController extends Controller
{
    public function index(Ticket $ticket)
    {
        $seats = $ticket->seats()->orderBy('seat_label')->get();
        return response()->json(['data' => $seats]);
    }

    public function store(Request $request, Ticket $ticket)
    {
        $data = $request->validate([
            'seat_labels' => 'required|array|min:1',
            'seat_labels.*' => 'required|string|max:100',
            'seat_class' => 'nullable|string|max:50',
            'seat_price' => 'nullable|numeric|min:0',
            'zone' => 'nullable|string|max:100',
            'row' => 'nullable|string|max:50',
            'metadata' => 'nullable|array',
        ]);

        $created = [];
        foreach ($data['seat_labels'] as $label) {
            $label = trim($label);
            if ($label === '') {
                continue;
            }
            $existing = TicketSeat::where('ticket_id', $ticket->id)
                ->where('seat_label', $label)
                ->first();
            if ($existing) {
                continue;
            }
            $created[] = TicketSeat::create([
                'ticket_id' => $ticket->id,
                'seat_label' => $label,
                'seat_class' => $data['seat_class'] ?? null,
                'seat_price' => $data['seat_price'] ?? null,
                'zone' => $data['zone'] ?? null,
                'row' => $data['row'] ?? null,
                'metadata' => $data['metadata'] ?? null,
            ]);
        }

        return response()->json([
            'data' => $created,
            'created_count' => count($created),
        ], 201);
    }

    public function destroy(Ticket $ticket, TicketSeat $seat)
    {
        if ($seat->ticket_id !== $ticket->id) {
            return response()->json(['message' => 'Seat does not belong to ticket'], 422);
        }
        if ($seat->is_sold) {
            return response()->json(['message' => 'Cannot delete a sold seat'], 422);
        }
        $seat->delete();
        return response()->json(['deleted' => true]);
    }

    public function reserve(Request $request, Ticket $ticket, TicketSeat $seat)
    {
        if ($seat->ticket_id !== $ticket->id) {
            return response()->json(['message' => 'Seat does not belong to ticket'], 422);
        }
        if ($seat->is_sold) {
            return response()->json(['message' => 'Seat already sold'], 409);
        }
        $minutes = (int) $request->input('minutes', 15);
        $seat->is_reserved = true;
        $seat->reserved_until = now()->addMinutes(max(1, min($minutes, 120)));
        $seat->save();

        return response()->json(['data' => $seat]);
    }

    public function release(Ticket $ticket, TicketSeat $seat)
    {
        if ($seat->ticket_id !== $ticket->id) {
            return response()->json(['message' => 'Seat does not belong to ticket'], 422);
        }
        if ($seat->is_sold) {
            return response()->json(['message' => 'Seat already sold'], 409);
        }
        $seat->is_reserved = false;
        $seat->reserved_until = null;
        $seat->save();

        return response()->json(['data' => $seat]);
    }

    public function sell(Request $request, Ticket $ticket, TicketSeat $seat)
    {
        if ($seat->ticket_id !== $ticket->id) {
            return response()->json(['message' => 'Seat does not belong to ticket'], 422);
        }
        if ($seat->is_sold) {
            return response()->json(['message' => 'Seat already sold'], 409);
        }

        $seat->is_reserved = false;
        $seat->reserved_until = null;
        $seat->is_sold = true;
        $seat->order_item_id = $request->input('order_item_id');
        $seat->save();

        return response()->json(['data' => $seat]);
    }

    public function import(Request $request, Ticket $ticket)
    {
        $request->validate([
            'file' => 'required|file|mimes:csv,txt',
        ]);

        $path = $request->file('file')->getRealPath();
        $handle = fopen($path, 'r');
        if (!$handle) {
            return response()->json(['message' => 'Unable to read file'], 422);
        }

        $created = 0;
        $errors = 0;
        $headerMap = null;
        while (($row = fgetcsv($handle)) !== false) {
            // skip empty rows
            if (count(array_filter($row, fn($v) => trim((string)$v) !== '')) === 0) {
                continue;
            }
            if ($headerMap === null) {
                // detect header row if it contains seat_label
                $lower = array_map(fn($v) => strtolower(trim($v)), $row);
                if (in_array('seat_label', $lower)) {
                    $headerMap = array_flip($lower);
                    continue;
                }
            }

            $seatLabel = null;
            $seatClass = null;
            $seatPrice = null;
            $zone = null;
            $rowVal = null;

            if ($headerMap) {
                $seatLabel = $row[$headerMap['seat_label']] ?? null;
                $seatClass = $headerMap['seat_class'] ?? null ? ($row[$headerMap['seat_class']] ?? null) : null;
                $seatPrice = $headerMap['seat_price'] ?? null ? ($row[$headerMap['seat_price']] ?? null) : null;
                $zone = $headerMap['zone'] ?? null ? ($row[$headerMap['zone']] ?? null) : null;
                $rowVal = $headerMap['row'] ?? null ? ($row[$headerMap['row']] ?? null) : null;
            } else {
                // positional: label, class, price, zone, row
                $seatLabel = $row[0] ?? null;
                $seatClass = $row[1] ?? null;
                $seatPrice = $row[2] ?? null;
                $zone = $row[3] ?? null;
                $rowVal = $row[4] ?? null;
            }

            $seatLabel = trim((string) $seatLabel);
            if ($seatLabel === '') {
                $errors++;
                continue;
            }

            $exists = TicketSeat::where('ticket_id', $ticket->id)
                ->where('seat_label', $seatLabel)
                ->first();
            if ($exists) {
                continue;
            }

            try {
                TicketSeat::create([
                    'ticket_id' => $ticket->id,
                    'seat_label' => $seatLabel,
                    'seat_class' => $seatClass ? trim($seatClass) : null,
                    'seat_price' => ($seatPrice === '' || $seatPrice === null) ? null : (float) $seatPrice,
                    'zone' => $zone ? trim($zone) : null,
                    'row' => $rowVal ? trim($rowVal) : null,
                ]);
                $created++;
            } catch (\Throwable $e) {
                $errors++;
            }
        }
        fclose($handle);

        return response()->json([
            'created' => $created,
            'errors' => $errors,
        ]);
    }
}
