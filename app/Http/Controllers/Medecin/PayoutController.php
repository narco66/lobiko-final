<?php

namespace App\Http\Controllers\Medecin;

use App\Http\Controllers\Controller;
use App\Models\Medecin;
use App\Models\Payout;
use Illuminate\Http\Request;

class PayoutController extends Controller
{
    public function index(Request $request)
    {
        $medecin = auth()->user()->medecin;

        $payouts = Payout::where('payable_type', Medecin::class)
            ->when($medecin, fn($q) => $q->where('payable_id', $medecin->id))
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->latest()
            ->paginate(20);

        $totals = [
            'paid'    => Payout::where('payable_type', Medecin::class)->when($medecin, fn($q) => $q->where('payable_id', $medecin->id))->where('status', 'paid')->sum('amount'),
            'pending' => Payout::where('payable_type', Medecin::class)->when($medecin, fn($q) => $q->where('payable_id', $medecin->id))->where('status', 'pending')->sum('amount'),
        ];

        return view('medecin.payouts.index', compact('payouts', 'totals'));
    }

    public function store(Request $request)
    {
        $medecin = auth()->user()->medecin;

        $validated = $request->validate([
            'amount'          => 'required|integer|min:500',
            'payment_method'  => 'required|string|max:50',
            'payment_details' => 'nullable|string|max:255',
            'notes'           => 'nullable|string|max:500',
        ]);

        Payout::create([
            'uuid'            => \Str::uuid(),
            'payable_type'    => Medecin::class,
            'payable_id'      => $medecin->id,
            'amount'          => $validated['amount'],
            'currency'        => 'XAF',
            'status'          => 'pending',
            'payment_method'  => $validated['payment_method'],
            'payment_details' => $validated['payment_details'] ?? null,
            'notes'           => $validated['notes'] ?? null,
            'requested_at'    => now(),
        ]);

        return back()->with('success', 'Demande de reversement soumise.');
    }
}
