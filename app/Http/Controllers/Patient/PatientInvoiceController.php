<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use Illuminate\Http\Request;

class PatientInvoiceController extends Controller
{
    public function index(Request $request)
    {
        $patient = auth()->user()->patient;

        if (!$patient) {
            return view('patient.invoices.index', ['invoices' => collect(), 'patient' => null]);
        }

        $invoices = $patient->invoices()
            ->with(['medecin', 'items'])
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->latest()
            ->paginate(15);

        return view('patient.invoices.index', compact('invoices', 'patient'));
    }

    public function show(Invoice $invoice)
    {
        abort_unless(auth()->user()->patient?->id === $invoice->patient_id, 403);
        $invoice->load(['medecin', 'structure', 'items', 'payments']);

        return view('patient.invoices.show', compact('invoice'));
    }

    public function download(Invoice $invoice)
    {
        abort_unless(auth()->user()->patient?->id === $invoice->patient_id, 403);
        $invoice->load(['patient', 'medecin', 'structure', 'items', 'payments']);

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.invoice', compact('invoice'))
            ->setPaper('a4', 'portrait');

        return $pdf->download('facture-' . $invoice->number . '.pdf');
    }
}
