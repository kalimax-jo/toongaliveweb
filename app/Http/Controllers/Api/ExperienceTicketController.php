<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ExperienceTicketController extends Controller
{
    public function index(): JsonResponse
    {
        $userId = Auth::id();
        if (!$userId) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $tickets = DB::table('experience_tickets as t')
            ->join('experience_bookings as b', 'b.id', '=', 't.booking_id')
            ->join('experiences as e', 'e.id', '=', 'b.experience_id')
            ->where('b.user_id', $userId)
            ->orderByDesc('t.created_at')
            ->select([
                't.id',
                't.status',
                't.qr_token',
                't.created_at',
                'b.booking_ref',
                'b.status as booking_status',
                'b.total',
                'b.currency',
                'e.id as experience_id',
                'e.title as experience_title',
            ])
            ->get();

        return response()->json(['tickets' => $tickets]);
    }

    public function show(int $id): JsonResponse
    {
        $userId = Auth::id();
        if (!$userId) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $ticket = DB::table('experience_tickets as t')
            ->join('experience_bookings as b', 'b.id', '=', 't.booking_id')
            ->join('experiences as e', 'e.id', '=', 'b.experience_id')
            ->leftJoin('experience_booking_tables as bt', 'bt.booking_id', '=', 'b.id')
            ->leftJoin('experience_venue_tables as vt', 'vt.id', '=', 'bt.table_id')
            ->leftJoin('experience_venues as ve', 've.id', '=', 'vt.venue_id')
            ->where('t.id', $id)
            ->where('b.user_id', $userId)
            ->select([
                't.id',
                't.status',
                't.qr_token',
                't.created_at',
                'b.booking_ref',
                'b.status as booking_status',
                'b.total',
                'b.currency',
                'e.id as experience_id',
                'e.title as experience_title',
                'bt.status as table_status',
                'vt.table_code',
                'vt.name as table_name',
                'vt.zone',
                've.name as venue_name',
            ])
            ->first();

        if (!$ticket) {
            return response()->json(['message' => 'Ticket not found'], 404);
        }

        return response()->json(['ticket' => $ticket]);
    }
}
