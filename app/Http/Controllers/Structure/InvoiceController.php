<?php

namespace App\Http\Controllers\Structure;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    public function index(Request $request)
    {
        $structure = auth()->user()->structure;

        $invoices = Invoice::with(['patient', 'appointment'])
            ->when($structure, fn($q) => $q->where('structure_id', $structure->id))
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->when($request->month,  fn($q) => $q->whereMonth('created_at', $request->month))
            ->latest()
            ->paginate(25);

        $totals = [
            'total'    => Invoice::when($structure, fn($q) => $q->where('structure_id', $structure->id))->sum('amount_due'),
            'paid'     => Invoice::when($structure, fn($q) => $q->where('structure_id', $structure->id))->where('status', 'paid')->sum('amount_paid'),
            'pending'  => Invoice::when($structure, fn($q) => $q->where('structure_id', $structure->id))->whereIn('status', ['pending', 'partial'])->sum('amount_due'),
        ];

        return view('structure.invoices.index', compact('invoices', 'totals'));
    }

    public function show(Invoice $invoice)
    {
        $structure = auth()->user()->structure;

        if ($structure && $invoice->structure_id !== $structure->id) {
            abort(403);
        }

        $invoice->load(['patient', 'appointment.medecin', 'payments']);

        return view('structure.invoices.show', compact('invoice'));
    }
}
