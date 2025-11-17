<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SalesTicket;
use App\Models\SalesTicketComment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SalesTicketController extends Controller
{
    public function index(Request $request)
    {
        $query = SalesTicket::with(['vendor', 'partner', 'user', 'assignee'])
            ->orderByDesc('created_at');

        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        if ($request->filled('priority') && $request->priority !== 'all') {
            $query->where('priority', $request->priority);
        }

        if ($request->filled('requester_type') && $request->requester_type !== 'all') {
            $query->where('requester_type', $request->requester_type);
        }

        if ($request->filled('search')) {
            $term = trim((string) $request->input('search'));
            $query->where(function ($q) use ($term) {
                $q->where('subject', 'like', "%{$term}%")
                    ->orWhere('description', 'like', "%{$term}%")
                    ->orWhere('requester_name', 'like', "%{$term}%")
                    ->orWhere('requester_email', 'like', "%{$term}%");
            });
        }

        $perPage = (int) $request->get('per_page', 15);
        $tickets = $query->paginate($perPage);

        $summary = [
            'total' => SalesTicket::count(),
            'open' => SalesTicket::where('status', 'open')->count(),
            'in_progress' => SalesTicket::where('status', 'in_progress')->count(),
            'resolved' => SalesTicket::where('status', 'resolved')->count(),
            'urgent' => SalesTicket::where('priority', 'urgent')->count(),
        ];

        return response()->json([
            'tickets' => $tickets,
            'summary' => $summary,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'subject' => 'required|string|max:255',
            'description' => 'required|string',
            'priority' => 'required|string|in:low,normal,high,urgent',
            'requester_type' => 'required|string|in:vendor,partner,client,other',
            'requester_name' => 'nullable|string|max:255',
            'requester_email' => 'nullable|email|max:255',
            'vendor_id' => 'nullable|exists:vendors,id',
            'partner_id' => 'nullable|exists:partners,id',
            'user_id' => 'nullable|exists:users,id',
        ]);

        $ticket = SalesTicket::create([
            'subject' => $data['subject'],
            'description' => $data['description'],
            'priority' => $data['priority'],
            'status' => 'open',
            'requester_type' => $data['requester_type'],
            'requester_name' => $data['requester_name'] ?? null,
            'requester_email' => $data['requester_email'] ?? null,
            'vendor_id' => $data['vendor_id'] ?? null,
            'partner_id' => $data['partner_id'] ?? null,
            'user_id' => $data['user_id'] ?? null,
            'assigned_to' => Auth::id(),
        ]);

        return response()->json([
            'message' => 'Ticket created.',
            'ticket' => $ticket->fresh(['vendor', 'partner', 'user', 'assignee']),
        ], 201);
    }

    public function update(Request $request, SalesTicket $ticket)
    {
        $data = $request->validate([
            'status' => 'nullable|string|in:open,in_progress,resolved,closed',
            'priority' => 'nullable|string|in:low,normal,high,urgent',
            'assigned_to' => 'nullable|exists:users,id',
            'note' => 'nullable|string',
            'note_attachment' => 'nullable|image|max:4096',
        ]);

        if (isset($data['status'])) {
            $ticket->status = $data['status'];
            if (in_array($data['status'], ['resolved', 'closed'])) {
                $ticket->closed_at = now();
            } else {
                $ticket->closed_at = null;
            }
        }

        if (isset($data['priority'])) {
            $ticket->priority = $data['priority'];
        }

        if (array_key_exists('assigned_to', $data)) {
            $ticket->assigned_to = $data['assigned_to'];
        }

        if (isset($data['note']) && trim($data['note']) !== '') {
            $this->createComment(
                $ticket,
                trim($data['note']),
                $request->file('note_attachment')
            );
        }

        $ticket->save();

        return response()->json([
            'message' => 'Ticket updated.',
            'ticket' => $ticket->fresh(['vendor', 'partner', 'user', 'assignee']),
        ]);
    }

    public function comments(SalesTicket $ticket)
    {
        $comments = $ticket->comments()->with('author:id,name,email')->orderBy('created_at')->get();
        return response()->json(['comments' => $comments]);
    }

    public function addComment(Request $request, SalesTicket $ticket)
    {
        $data = $request->validate([
            'body' => 'required|string',
            'screenshot' => 'nullable|image|max:4096',
        ]);

        $comment = $this->createComment($ticket, $data['body'], $request->file('screenshot'));

        return response()->json([
            'message' => 'Comment added.',
            'comment' => $comment->fresh('author:id,name,email'),
        ], 201);
    }

    protected function createComment(SalesTicket $ticket, string $body, $file = null): SalesTicketComment
    {
        $path = null;
        if ($file) {
            $path = $file->store('tickets/screenshots', 'public');
        }

        return $ticket->comments()->create([
            'user_id' => Auth::id(),
            'author_name' => Auth::user()->name ?? 'Sales',
            'author_role' => 'sales',
            'body' => $body,
            'screenshot_path' => $path,
        ]);
    }
}
