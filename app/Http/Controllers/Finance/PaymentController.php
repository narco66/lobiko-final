<?php

namespace App\Http\Controllers\Finance;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $payments = Payment::with('payer')
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->when($request->gateway, fn($q) => $q->where('gateway', $request->gateway))
            ->when($request->search, fn($q) => $q->where('reference', 'like', '%' . $request->search . '%'))
            ->latest()
            ->paginate(25);

        $summary = [
            'total_completed' => Payment::where('status', 'completed')->sum('amount'),
            'total_pending'   => Payment::where('status', 'pending')->count(),
            'total_failed'    => Payment::where('status', 'failed')->count(),
            'today'           => Payment::where('status', 'completed')->whereDate('paid_at', today())->sum('amount'),
        ];

        return view('finance.payments.index', compact('payments', 'summary'));
    }

    public function show(Payment $payment)
    {
        $payment->load(['payer', 'payable']);

        return view('finance.payments.show', compact('payment'));
    }
}
