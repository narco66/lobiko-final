<?php

namespace App\Http\Controllers\Medecin;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use Illuminate\Http\Request;

class PatientController extends Controller
{
    public function index(Request $request)
    {
        $medecin = auth()->user()->medecin ?? abort(403);

        // patients who have had an appointment with this doctor
        $patientIds = $medecin->appointments()->distinct('patient_id')->pluck('patient_id');

        $patients = Patient::whereIn('id', $patientIds)
            ->when($request->search, fn($q) => $q
                ->where('first_name', 'like', '%' . $request->search . '%')
                ->orWhere('last_name',  'like', '%' . $request->search . '%')
            )
            ->withCount(['appointments as total_visits' => fn($q) => $q->where('medecin_id', $medecin->id)])
            ->paginate(20);

        return view('medecin.patients.index', compact('patients'));
    }

    public function show(Patient $patient)
    {
        $medecin = auth()->user()->medecin ?? abort(403);

        // ensure this doctor has at least one appointment with this patient
        abort_unless(
            $medecin->appointments()->where('patient_id', $patient->id)->exists(),
            403
        );

        $patient->load([
            'appointments' => fn($q) => $q->where('medecin_id', $medecin->id)->latest()->limit(10),
            'prescriptions' => fn($q) => $q->where('medecin_id', $medecin->id)->with('items')->latest()->limit(5),
            'labOrders' => fn($q) => $q->where('medecin_id', $medecin->id)->with('results')->latest()->limit(5),
        ]);

        return view('medecin.patients.show', compact('patient'));
    }
}
