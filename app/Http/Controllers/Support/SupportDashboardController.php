<?php

namespace App\Http\Controllers\Support;

use App\Http\Controllers\Controller;
use App\Models\SupportTicket;
use App\Models\User;

class SupportDashboardController extends Controller
{
    public function index()
    {
        $open        = SupportTicket::where('status', 'open')->count();
        $inProgress  = SupportTicket::where('status', 'in_progress')->count();
        $resolved    = SupportTicket::where('status', 'resolved')->count();
        $urgent      = SupportTicket::where('priority', 'urgent')->whereNotIn('status', ['resolved','closed'])->count();
        $myTickets   = SupportTicket::where('assigned_to', auth()->id())->whereNotIn('status', ['resolved','closed'])->count();

        $recentTickets = SupportTicket::with('user')
            ->whereNotIn('status', ['resolved','closed'])
            ->latest()
            ->limit(8)
            ->get();

        return view('support.dashboard', compact(
            'open', 'inProgress', 'resolved', 'urgent', 'myTickets', 'recentTickets'
        ));
    }
}
