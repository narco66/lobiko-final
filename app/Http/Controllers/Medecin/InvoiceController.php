<?php

namespace App\Http\Controllers\Medecin;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    public function index(Request $request)
    {
        $medecin = auth()->user()->medecin;

        $invoices = Invoice::with(['patient', 'appointment'])
            ->when($medecin, fn($q) => $q->whereHas('appointment', fn($a) => $a->where('medecin_id', $medecin->id)))
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->latest()
            ->paginate(20);

        $totals = [
            'total'   => Invoice::when($medecin, fn($q) => $q->whereHas('appointment', fn($a) => $a->where('medecin_id', $medecin->id)))->sum('amount_due'),
            'paid'    => Invoice::when($medecin, fn($q) => $q->whereHas('appointment', fn($a) => $a->where('medecin_id', $medecin->id)))->where('status', 'paid')->sum('amount_paid'),
            'pending' => Invoice::when($medecin, fn($q) => $q->whereHas('appointment', fn($a) => $a->where('medecin_id', $medecin->id)))->whereIn('status', ['pending', 'partial'])->sum('amount_due'),
        ];

        return view('medecin.invoices.index', compact('invoices', 'totals'));
    }

    public function show(Invoice $invoice)
    {
        $medecin = auth()->user()->medecin;

        if ($medecin && $invoice->appointment?->medecin_id !== $medecin->id) {
            abort(403);
        }

        $invoice->load(['patient', 'appointment.medecin', 'payments']);

        return view('medecin.invoices.show', compact('invoice'));
    }
}
