<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\ReelProduct;
use Illuminate\Http\Request;

class PublicTicketController extends Controller
{
    public function show($id)
    {
        $ticket = Ticket::with(['reel.vendorProfile', 'reel.vendor', 'seats'])->findOrFail($id);
        $offer = ReelProduct::where('ticket_id', $ticket->id)->first();

        $vendor = $ticket->reel->vendorProfile
            ?? $ticket->reel->vendor
            ?? null;
        $vendorName = $vendor->business_name ?? $vendor->name ?? $vendor->contact_name ?? null;

        return view('tickets.show', [
            'ticket' => $ticket,
            'offer' => $offer,
            'vendorName' => $vendorName,
        ]);
    }
}
