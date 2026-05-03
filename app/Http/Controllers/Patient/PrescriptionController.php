<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Models\Prescription;
use Illuminate\Http\Request;

class PrescriptionController extends Controller
{
    public function index(Request $request)
    {
        $patient = auth()->user()->patient;

        if (!$patient) {
            return view('patient.prescriptions.index', ['prescriptions' => collect(), 'patient' => null]);
        }

        $prescriptions = $patient->prescriptions()
            ->with(['medecin', 'items'])
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->latest()
            ->paginate(15);

        return view('patient.prescriptions.index', compact('prescriptions', 'patient'));
    }

    public function show(Prescription $prescription)
    {
        abort_unless(auth()->user()->patient?->id === $prescription->patient_id, 403);
        $prescription->load(['medecin', 'items', 'consultation', 'teleconsultation', 'dispensations']);

        return view('patient.prescriptions.show', compact('prescription'));
    }
}
