<?php

namespace App\Http\Controllers\Finance;

use App\Http\Controllers\Controller;
use App\Models\Payout;
use App\Notifications\PayoutStatusNotification;
use Illuminate\Http\Request;

class PayoutController extends Controller
{
    public function index(Request $request)
    {
        $payouts = Payout::with(['requester', 'processor', 'wallet.user'])
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->latest()
            ->paginate(20);

        $summary = [
            'pending'   => Payout::where('status', 'pending')->count(),
            'pendingAmt'=> Payout::where('status', 'pending')->sum('amount'),
            'completed' => Payout::where('status', 'completed')->count(),
            'totalPaid' => Payout::where('status', 'completed')->sum('amount'),
        ];

        return view('finance.payouts.index', compact('payouts', 'summary'));
    }

    public function show(Payout $payout)
    {
        $payout->load(['requester', 'wallet.user']);

        return view('finance.payouts.show', compact('payout'));
    }

    public function approve(Payout $payout)
    {
        abort_unless($payout->status === 'pending', 422, 'Ce reversement ne peut pas être approuvé.');

        $payout->update([
            'status'       => 'approved',
            'processed_by' => auth()->id(),
            'approved_at'  => now(),
        ]);

        $payout->requester?->notify(new PayoutStatusNotification($payout, 'approved'));

        return back()->with('success', 'Reversement approuvé.');
    }

    public function reject(Request $request, Payout $payout)
    {
        abort_unless(in_array($payout->status, ['pending','approved']), 422);

        $payout->update([
            'status'           => 'rejected',
            'processed_by'     => auth()->id(),
            'rejection_reason' => $request->reason ?? 'Rejeté par l\'administrateur financier',
        ]);

        $payout->requester?->notify(new PayoutStatusNotification($payout, 'rejected'));

        return back()->with('success', 'Reversement rejeté.');
    }
}
