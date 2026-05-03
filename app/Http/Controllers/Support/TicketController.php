<?php

namespace App\Http\Controllers\Support;

use App\Http\Controllers\Controller;
use App\Models\SupportMessage;
use App\Models\SupportTicket;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TicketController extends Controller
{
    public function index(Request $request)
    {
        $tickets = SupportTicket::with(['user', 'assignee'])
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->when($request->priority, fn($q) => $q->where('priority', $request->priority))
            ->when($request->category, fn($q) => $q->where('category', $request->category))
            ->when($request->search, fn($q) => $q->where(fn($s) =>
                $s->where('subject', 'like', '%' . $request->search . '%')
                  ->orWhere('number', 'like', '%' . $request->search . '%')
            ))
            ->latest()
            ->paginate(20);

        $counts = [
            'open'        => SupportTicket::where('status', 'open')->count(),
            'in_progress' => SupportTicket::where('status', 'in_progress')->count(),
            'resolved'    => SupportTicket::where('status', 'resolved')->count(),
        ];

        $agents = User::role('support_client')->get();

        return view('support.tickets.index', compact('tickets', 'counts', 'agents'));
    }

    public function show(SupportTicket $ticket)
    {
        $ticket->load(['user', 'assignee', 'messages.user']);

        return view('support.tickets.show', compact('ticket'));
    }

    public function reply(Request $request, SupportTicket $ticket)
    {
        $validated = $request->validate([
            'body'        => ['required', 'string', 'max:5000'],
            'is_internal' => ['boolean'],
        ]);

        $ticket->messages()->create([
            'user_id'     => auth()->id(),
            'body'        => $validated['body'],
            'is_internal' => $request->boolean('is_internal'),
        ]);

        if ($ticket->status === 'open') {
            $ticket->update(['status' => 'in_progress']);
        }

        return back()->with('success', 'Réponse envoyée.');
    }

    public function assign(Request $request, SupportTicket $ticket)
    {
        $validated = $request->validate([
            'assigned_to' => ['required', 'exists:users,id'],
        ]);

        $ticket->update(['assigned_to' => $validated['assigned_to']]);

        return back()->with('success', 'Ticket assigné.');
    }

    public function resolve(SupportTicket $ticket)
    {
        $ticket->update(['status' => 'resolved', 'resolved_at' => now()]);

        return back()->with('success', 'Ticket marqué comme résolu.');
    }

    public function close(SupportTicket $ticket)
    {
        $ticket->update(['status' => 'closed', 'closed_at' => now()]);

        return back()->with('success', 'Ticket fermé.');
    }
}
