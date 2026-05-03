<?php

namespace App\Http\Controllers\Assurance;

use App\Http\Controllers\Controller;
use App\Models\InsuranceClaim;
use Illuminate\Http\Request;

class ClaimController extends Controller
{
    public function index(Request $request)
    {
        $structure = auth()->user()->structure;

        $claims = InsuranceClaim::with(['insuranceMember.patient'])
            ->when($structure, fn($q) => $q->where('structure_id', $structure->id))
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->when($request->search, fn($q) => $q->where('number', 'like', '%' . $request->search . '%'))
            ->latest()
            ->paginate(20);

        $counts = [
            'submitted'    => InsuranceClaim::when($structure, fn($q) => $q->where('structure_id', $structure->id))->where('status', 'submitted')->count(),
            'under_review' => InsuranceClaim::when($structure, fn($q) => $q->where('structure_id', $structure->id))->where('status', 'under_review')->count(),
            'approved'     => InsuranceClaim::when($structure, fn($q) => $q->where('structure_id', $structure->id))->where('status', 'approved')->count(),
        ];

        return view('assurance.claims.index', compact('claims', 'counts'));
    }

    public function show(InsuranceClaim $claim)
    {
        $claim->load(['insuranceMember.patient', 'patient']);

        return view('assurance.claims.show', compact('claim'));
    }

    public function approve(InsuranceClaim $claim)
    {
        abort_unless(in_array($claim->status, ['submitted','under_review']), 422);
        $claim->update(['status' => 'approved', 'reviewed_at' => now()]);

        return back()->with('success', 'Demande de remboursement approuvée.');
    }

    public function reject(Request $request, InsuranceClaim $claim)
    {
        abort_unless(in_array($claim->status, ['submitted','under_review']), 422);
        $claim->update([
            'status'           => 'rejected',
            'rejection_reason' => $request->reason,
            'reviewed_at'      => now(),
        ]);

        return back()->with('success', 'Demande rejetée.');
    }

    public function markPaid(InsuranceClaim $claim)
    {
        abort_unless($claim->status === 'approved', 422);
        $claim->update(['status' => 'paid', 'paid_at' => now()]);

        return back()->with('success', 'Remboursement marqué comme payé.');
    }
}
