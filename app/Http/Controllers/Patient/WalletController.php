<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class WalletController extends Controller
{
    public function index()
    {
        $wallet = auth()->user()->getOrCreateWallet();
        $wallet->load(['transactions' => fn($q) => $q->latest()->limit(30)]);

        return view('patient.wallet.index', compact('wallet'));
    }

    public function topUp(Request $request)
    {
        $validated = $request->validate([
            'amount'         => 'required|integer|min:500|max:5000000',
            'payment_method' => 'required|in:mtn_money,airtel_money,orange_money',
            'phone'          => 'required|string|max:20',
        ]);

        // Payment gateway integration placeholder — returns pending state
        $reference = 'TOPUP-' . strtoupper(\Str::random(10));

        return back()->with('success', "Rechargement de {$validated['amount']} XAF initié via {$validated['payment_method']}. Référence: {$reference}");
    }
}
