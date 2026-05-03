<?php

namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Medecin;
use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AppointmentController extends Controller
{
    public function index()
    {
        return view('agent.appointments.index');
    }

    public function create(Request $request)
    {
        $patients = Patient::with('user')->orderBy('last_name')->get();
        $medecins = Medecin::where('status', 'active')->orderBy('last_name')->get();

        return view('agent.appointments.create', compact('patients', 'medecins'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'patient_id'   => ['required', 'exists:patients,id'],
            'medecin_id'   => ['required', 'exists:medecins,id'],
            'scheduled_at' => ['required', 'date', 'after:now'],
            'type'         => ['required', 'in:in_person,teleconsultation,home_visit'],
            'notes'        => ['nullable', 'string', 'max:1000'],
        ]);

        $medecin = Medecin::findOrFail($validated['medecin_id']);

        Appointment::create(array_merge($validated, [
            'uuid'         => Str::uuid(),
            'structure_id' => $medecin->structure_id,
            'status'       => 'pending',
        ]));

        return redirect()->route('agent.appointments.index')
            ->with('success', 'Rendez-vous enregistré avec succès.');
    }

    public function show($id)
    {
        $appointment = Appointment::with(['patient', 'medecin'])->findOrFail($id);

        return view('agent.appointments.show', compact('appointment'));
    }

    public function edit($id)
    {
        $appointment = Appointment::findOrFail($id);

        return view('agent.appointments.edit', compact('appointment'));
    }

    public function update(Request $request, $id)
    {
        return redirect()->route('agent.appointments.index');
    }

    public function destroy($id)
    {
        return redirect()->route('agent.appointments.index');
    }
}
