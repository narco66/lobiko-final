<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Medecin;
use App\Models\TimeSlot;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    public function index(Request $request)
    {
        $patient = auth()->user()->patient;

        if (!$patient) {
            return view('patient.appointments.index', ['appointments' => collect(), 'patient' => null]);
        }

        $appointments = $patient->appointments()
            ->with(['medecin', 'structure'])
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->orderByDesc('scheduled_at')
            ->paginate(15);

        return view('patient.appointments.index', compact('appointments', 'patient'));
    }

    public function create(Request $request)
    {
        $medecin = null;
        if ($request->medecin_id) {
            $medecin = Medecin::with('structure')->findOrFail($request->medecin_id);
        }

        $medecins = Medecin::with('structure')
            ->where('status', 'approved')
            ->where('is_available', true)
            ->get();

        return view('patient.appointments.create', compact('medecins', 'medecin'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'medecin_id'   => ['required', 'exists:medecins,id'],
            'scheduled_at' => ['required', 'date', 'after:now'],
            'type'         => ['required', 'in:consultation,teleconsultation'],
            'notes'        => ['nullable', 'string', 'max:500'],
        ]);

        $patient = auth()->user()->patient;

        if (!$patient) {
            return back()->with('error', 'Veuillez compléter votre profil patient d\'abord.');
        }

        $medecin = Medecin::findOrFail($validated['medecin_id']);

        $appointment = Appointment::create([
            'uuid'         => \Str::uuid(),
            'patient_id'   => $patient->id,
            'medecin_id'   => $medecin->id,
            'structure_id' => $medecin->structure_id,
            'scheduled_at' => $validated['scheduled_at'],
            'type'         => $validated['type'],
            'status'       => 'pending',
            'notes'        => $validated['notes'],
        ]);

        return redirect()->route('patient.appointments.index')
            ->with('success', 'Votre rendez-vous a été pris avec succès. Le médecin va confirmer prochainement.');
    }

    public function show(Appointment $appointment)
    {
        $this->authorizePatient($appointment);
        $appointment->load(['medecin.structure', 'consultation', 'teleconsultation', 'invoice']);

        return view('patient.appointments.show', compact('appointment'));
    }

    public function cancel(Appointment $appointment)
    {
        $this->authorizePatient($appointment);

        if (!in_array($appointment->status, ['pending', 'confirmed'])) {
            return back()->with('error', 'Ce rendez-vous ne peut plus être annulé.');
        }

        $appointment->update([
            'status'       => 'cancelled',
            'cancelled_at' => now(),
            'cancellation_reason' => request('reason', 'Annulé par le patient'),
        ]);

        return back()->with('success', 'Rendez-vous annulé.');
    }

    private function authorizePatient(Appointment $appointment): void
    {
        abort_unless(
            auth()->user()->patient?->id === $appointment->patient_id,
            403
        );
    }
}
