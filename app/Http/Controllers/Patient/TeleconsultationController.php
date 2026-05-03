<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Models\Teleconsultation;

class TeleconsultationController extends Controller
{
    private function patient()
    {
        return auth()->user()->patient ?? abort(403);
    }

    public function index()
    {
        $patient = $this->patient();

        $teleconsultations = $patient->teleconsultations()
            ->with('medecin')
            ->latest()
            ->paginate(15);

        return view('patient.teleconsultations.index', compact('teleconsultations'));
    }

    public function show(Teleconsultation $teleconsultation)
    {
        abort_unless($this->patient()->id === $teleconsultation->patient_id, 403);
        $teleconsultation->load(['medecin.structure', 'appointment', 'prescriptions.items']);

        return view('patient.teleconsultations.show', compact('teleconsultation'));
    }

    public function room(Teleconsultation $teleconsultation)
    {
        abort_unless($this->patient()->id === $teleconsultation->patient_id, 403);
        abort_unless(in_array($teleconsultation->status, ['scheduled', 'in_progress']), 422, 'La séance est terminée ou annulée.');

        if (!$teleconsultation->patient_joined_at) {
            $teleconsultation->update(['patient_joined_at' => now()]);
        }

        return view('patient.teleconsultations.room', compact('teleconsultation'));
    }
}
