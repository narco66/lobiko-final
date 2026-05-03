<?php

namespace App\Http\Controllers\Medecin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Consultation;
use Illuminate\Http\Request;

class ConsultationController extends Controller
{
    private function medecin()
    {
        return auth()->user()->medecin ?? abort(403);
    }

    public function index(Request $request)
    {
        $medecin = $this->medecin();

        $consultations = $medecin->consultations()
            ->with('patient')
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->when($request->search, fn($q) => $q->whereHas('patient', fn($p) =>
                $p->where('first_name', 'like', '%' . $request->search . '%')
                  ->orWhere('last_name',  'like', '%' . $request->search . '%')
            ))
            ->latest()
            ->paginate(20);

        return view('medecin.consultations.index', compact('consultations'));
    }

    public function create(Request $request)
    {
        $appointment = null;
        if ($request->appointment_id) {
            $appointment = Appointment::with('patient')
                ->where('medecin_id', $this->medecin()->id)
                ->findOrFail($request->appointment_id);
        }

        return view('medecin.consultations.create', compact('appointment'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'appointment_id'  => ['required', 'exists:appointments,id'],
            'chief_complaint' => ['required', 'string', 'max:1000'],
            'history'         => ['nullable', 'string'],
            'examination'     => ['nullable', 'string'],
            'diagnosis'       => ['nullable', 'string', 'max:1000'],
            'treatment_plan'  => ['nullable', 'string'],
            'notes'           => ['nullable', 'string'],
            'weight'          => ['nullable', 'numeric', 'min:1', 'max:300'],
            'height'          => ['nullable', 'numeric', 'min:30', 'max:250'],
            'blood_pressure'  => ['nullable', 'string', 'max:20'],
            'temperature'     => ['nullable', 'integer', 'min:300', 'max:450'],
            'pulse'           => ['nullable', 'integer', 'min:20', 'max:300'],
        ]);

        $medecin     = $this->medecin();
        $appointment = Appointment::where('medecin_id', $medecin->id)->findOrFail($validated['appointment_id']);

        $consultation = Consultation::create(array_merge($validated, [
            'uuid'       => \Str::uuid(),
            'patient_id' => $appointment->patient_id,
            'medecin_id' => $medecin->id,
            'status'     => 'in_progress',
            'started_at' => now(),
        ]));

        $appointment->update(['status' => 'completed']);

        return redirect()->route('medecin.consultations.show', $consultation)
            ->with('success', 'Consultation démarrée.');
    }

    public function show(Consultation $consultation)
    {
        abort_unless(auth()->user()->medecin?->id === $consultation->medecin_id, 403);
        $consultation->load(['patient', 'prescriptions.items', 'labOrders.results', 'appointment']);

        return view('medecin.consultations.show', compact('consultation'));
    }

    public function update(Request $request, Consultation $consultation)
    {
        abort_unless(auth()->user()->medecin?->id === $consultation->medecin_id, 403);

        $validated = $request->validate([
            'diagnosis'      => ['nullable', 'string'],
            'treatment_plan' => ['nullable', 'string'],
            'notes'          => ['nullable', 'string'],
            'status'         => ['nullable', 'in:in_progress,completed'],
        ]);

        if (($validated['status'] ?? null) === 'completed') {
            $validated['ended_at'] = now();
        }

        $consultation->update($validated);

        return back()->with('success', 'Consultation mise à jour.');
    }
}
