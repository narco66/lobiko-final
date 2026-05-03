<?php

namespace App\Http\Controllers\Assurance;

use App\Http\Controllers\Controller;
use App\Models\InsuranceClaim;
use App\Models\InsuranceMember;

class AssuranceDashboardController extends Controller
{
    public function index()
    {
        $structure = auth()->user()->structure;

        $totalMembers   = InsuranceMember::when($structure, fn($q) => $q->where('structure_id', $structure->id))->where('status', 'active')->count();
        $pendingClaims  = InsuranceClaim::when($structure, fn($q) => $q->where('structure_id', $structure->id))->where('status', 'submitted')->count();
        $approvedClaims = InsuranceClaim::when($structure, fn($q) => $q->where('structure_id', $structure->id))->where('status', 'approved')->count();
        $monthPaid      = InsuranceClaim::when($structure, fn($q) => $q->where('structure_id', $structure->id))
            ->where('status', 'paid')->whereMonth('paid_at', now()->month)->sum('covered_amount');

        $recentClaims = InsuranceClaim::with(['insuranceMember.patient'])
            ->when($structure, fn($q) => $q->where('structure_id', $structure->id))
            ->latest()
            ->limit(8)
            ->get();

        return view('assurance.dashboard', compact(
            'totalMembers', 'pendingClaims', 'approvedClaims', 'monthPaid', 'recentClaims', 'structure'
        ));
    }
}
