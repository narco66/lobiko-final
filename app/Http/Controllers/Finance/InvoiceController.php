<?php

namespace App\Http\Controllers\Finance;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    public function index(Request $request)
    {
        $invoices = Invoice::with(['patient', 'medecin', 'structure'])
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->when($request->search, fn($q) => $q->where('number', 'like', '%' . $request->search . '%'))
            ->latest()
            ->paginate(20);

        $totals = [
            'total'   => Invoice::sum('total'),
            'paid'    => Invoice::where('status', 'paid')->sum('total'),
            'pending' => Invoice::whereIn('status', ['sent','partial'])->sum('amount_due'),
            'draft'   => Invoice::where('status', 'draft')->count(),
        ];

        return view('finance.invoices.index', compact('invoices', 'totals'));
    }

    public function show(Invoice $invoice)
    {
        $invoice->load(['patient', 'medecin', 'structure', 'items', 'payments']);

        return view('finance.invoices.show', compact('invoice'));
    }

    public function download(Invoice $invoice)
    {
        $invoice->load(['patient', 'medecin', 'structure', 'items', 'payments']);

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.invoice', compact('invoice'))
            ->setPaper('a4', 'portrait');

        return $pdf->download('facture-' . $invoice->number . '.pdf');
    }
}
