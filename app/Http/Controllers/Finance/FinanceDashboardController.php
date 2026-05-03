<?php

namespace App\Http\Controllers\Finance;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Payout;
use App\Models\RevenueSharing;

class FinanceDashboardController extends Controller
{
    public function index()
    {
        $monthRevenue      = Payment::where('status', 'completed')->whereMonth('created_at', now()->month)->sum('amount');
        $pendingPayouts    = Payout::where('status', 'pending')->count();
        $pendingPayoutAmt  = Payout::where('status', 'pending')->sum('amount');
        $unpaidInvoices    = Invoice::whereIn('status', ['sent','partial'])->count();
        $platformRevenue   = RevenueSharing::whereMonth('created_at', now()->month)->sum('platform_amount');
        $recentPayments    = Payment::with('payer')->where('status', 'completed')->latest()->limit(8)->get();

        $monthlyTotals = Payment::where('status', 'completed')
            ->selectRaw("strftime('%m', created_at) as month, SUM(amount) as total")
            ->whereYear('created_at', now()->year)
            ->groupByRaw("strftime('%m', created_at)")
            ->pluck('total', 'month');

        return view('finance.dashboard', compact(
            'monthRevenue', 'pendingPayouts', 'pendingPayoutAmt',
            'unpaidInvoices', 'platformRevenue', 'recentPayments', 'monthlyTotals'
        ));
    }
}
