<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Models\Consultation;
use Illuminate\Http\Request;

class ConsultationController extends Controller
{
    private function patient()
    {
        return auth()->user()->patient ?? abort(403);
    }

    public function index(Request $request)
    {
        $patient = $this->patient();

        $consultations = Consultation::with(['medecin', 'appointment'])
            ->where('patient_id', $patient->id)
            ->latest()
            ->paginate(15);

        return view('patient.consultations.index', compact('consultations'));
    }

    public function show(Consultation $consultation)
    {
        $patient = $this->patient();
        abort_unless($consultation->patient_id === $patient->id, 403);

        $consultation->load(['medecin', 'appointment', 'prescriptions.items', 'labOrders']);

        return view('patient.consultations.show', compact('consultation'));
    }
}
