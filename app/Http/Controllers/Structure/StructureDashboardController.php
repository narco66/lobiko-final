<?php

namespace App\Http\Controllers\Structure;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Invoice;
use App\Models\Payout;

class StructureDashboardController extends Controller
{
    public function index()
    {
        $structure = auth()->user()->structure;

        $stats = [
            'medecins'          => $structure?->medecins()->count() ?? 0,
            'appointments_today' => $structure
                ? Appointment::where('structure_id', $structure->id)
                    ->whereDate('scheduled_at', today())
                    ->count()
                : 0,
            'revenue_month'     => $structure
                ? Invoice::where('structure_id', $structure->id)
                    ->where('status', 'paid')
                    ->whereMonth('created_at', now()->month)
                    ->sum('amount_paid')
                : 0,
            'pending_payouts'   => $structure
                ? Payout::where('payable_type', \App\Models\Structure::class)
                    ->where('payable_id', $structure?->id)
                    ->where('status', 'pending')
                    ->sum('amount')
                : 0,
        ];

        $recentAppointments = $structure
            ? Appointment::with(['medecin', 'patient'])
                ->where('structure_id', $structure->id)
                ->latest('scheduled_at')
                ->limit(5)
                ->get()
            : collect();

        return view('structure.dashboard', compact('stats', 'recentAppointments', 'structure'));
    }
}
