<?php

namespace App\Http\Controllers\Pharmacie;

use App\Http\Controllers\Controller;
use App\Models\Dispensation;
use App\Models\Prescription;

class PharmacieDashboardController extends Controller
{
    public function index()
    {
        $structure = auth()->user()->structure;

        $pendingPrescriptions = Prescription::where('status', 'active')->count();
        $todayDispensations   = Dispensation::when($structure, fn($q) => $q->where('structure_id', $structure->id))
            ->whereDate('dispensed_at', today())->count();
        $monthTotal = Dispensation::when($structure, fn($q) => $q->where('structure_id', $structure->id))
            ->whereMonth('created_at', now()->month)->sum('total_amount');

        $recentDispensations = Dispensation::with(['prescription.patient', 'prescription.items'])
            ->when($structure, fn($q) => $q->where('structure_id', $structure->id))
            ->latest()
            ->limit(8)
            ->get();

        return view('pharmacie.dashboard', compact(
            'pendingPrescriptions', 'todayDispensations', 'monthTotal', 'recentDispensations', 'structure'
        ));
    }
}
