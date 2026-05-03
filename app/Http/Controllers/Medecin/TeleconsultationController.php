<?php

namespace App\Http\Controllers\Medecin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Teleconsultation;
use App\Notifications\TeleconsultationScheduledNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TeleconsultationController extends Controller
{
    private function medecin()
    {
        return auth()->user()->medecin ?? abort(403);
    }

    public function index(Request $request)
    {
        $medecin = $this->medecin();

        $teleconsultations = $medecin->teleconsultations()
            ->with('patient')
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->latest()
            ->paginate(20);

        $counts = [
            'scheduled'  => $medecin->teleconsultations()->where('status', 'scheduled')->count(),
            'in_progress'=> $medecin->teleconsultations()->where('status', 'in_progress')->count(),
            'completed'  => $medecin->teleconsultations()->where('status', 'completed')->count(),
        ];

        return view('medecin.teleconsultations.index', compact('teleconsultations', 'counts'));
    }

    public function create(Request $request)
    {
        $medecin = $this->medecin();

        $appointments = $medecin->appointments()
            ->where('type', 'teleconsultation')
            ->whereIn('status', ['confirmed'])
            ->with('patient')
            ->latest()
            ->get();

        $selectedAppointment = null;
        if ($request->appointment_id) {
            $selectedAppointment = Appointment::where('medecin_id', $medecin->id)
                ->with('patient')
                ->findOrFail($request->appointment_id);
        }

        return view('medecin.teleconsultations.create', compact('appointments', 'selectedAppointment'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'appointment_id'  => ['required', 'exists:appointments,id'],
            'chief_complaint' => ['nullable', 'string', 'max:1000'],
            'notes'           => ['nullable', 'string'],
        ]);

        $medecin     = $this->medecin();
        $appointment = Appointment::where('medecin_id', $medecin->id)->findOrFail($validated['appointment_id']);
        $roomToken   = 'lobiko-' . Str::slug($medecin->last_name) . '-' . Str::lower(Str::random(8));

        $teleconsultation = Teleconsultation::create([
            'uuid'            => Str::uuid(),
            'appointment_id'  => $appointment->id,
            'patient_id'      => $appointment->patient_id,
            'medecin_id'      => $medecin->id,
            'room_token'      => $roomToken,
            'provider'        => 'jitsi',
            'room_url'        => 'https://meet.jit.si/' . $roomToken,
            'status'          => 'scheduled',
            'chief_complaint' => $validated['chief_complaint'] ?? null,
            'notes'           => $validated['notes'] ?? null,
        ]);

        $teleconsultation->patient?->user?->notify(new TeleconsultationScheduledNotification($teleconsultation));

        return redirect()->route('medecin.teleconsultations.show', $teleconsultation)
            ->with('success', 'Téléconsultation créée. Partagez le lien avec votre patient.');
    }

    public function show(Teleconsultation $teleconsultation)
    {
        abort_unless($this->medecin()->id === $teleconsultation->medecin_id, 403);
        $teleconsultation->load(['patient', 'appointment', 'prescriptions.items', 'labOrders']);

        return view('medecin.teleconsultations.show', compact('teleconsultation'));
    }

    public function edit(Teleconsultation $teleconsultation)
    {
        abort_unless($this->medecin()->id === $teleconsultation->medecin_id, 403);
        return view('medecin.teleconsultations.edit', compact('teleconsultation'));
    }

    public function update(Request $request, Teleconsultation $teleconsultation)
    {
        abort_unless($this->medecin()->id === $teleconsultation->medecin_id, 403);

        $validated = $request->validate([
            'chief_complaint' => ['nullable', 'string'],
            'diagnosis'       => ['nullable', 'string'],
            'treatment_plan'  => ['nullable', 'string'],
            'notes'           => ['nullable', 'string'],
            'status'          => ['nullable', 'in:scheduled,in_progress,completed,cancelled'],
        ]);

        if (($validated['status'] ?? null) === 'completed') {
            $validated['ended_at'] = now();
            $started = $teleconsultation->started_at;
            if ($started) {
                $validated['duration_minutes'] = (int) $started->diffInMinutes(now());
            }
        }

        if (($validated['status'] ?? null) === 'in_progress' && !$teleconsultation->started_at) {
            $validated['started_at'] = now();
            $validated['medecin_joined_at'] = now();
        }

        $teleconsultation->update($validated);

        return back()->with('success', 'Téléconsultation mise à jour.');
    }

    public function destroy(Teleconsultation $teleconsultation)
    {
        abort_unless($this->medecin()->id === $teleconsultation->medecin_id, 403);
        abort_unless($teleconsultation->status === 'scheduled', 422);

        $teleconsultation->update(['status' => 'cancelled']);

        return redirect()->route('medecin.teleconsultations.index')->with('success', 'Téléconsultation annulée.');
    }

    public function room(Teleconsultation $teleconsultation)
    {
        abort_unless($this->medecin()->id === $teleconsultation->medecin_id, 403);
        abort_unless(in_array($teleconsultation->status, ['scheduled', 'in_progress']), 422, 'La séance est terminée ou annulée.');

        if ($teleconsultation->status === 'scheduled') {
            $teleconsultation->update(['status' => 'in_progress', 'started_at' => now(), 'medecin_joined_at' => now()]);
        } else {
            $teleconsultation->update(['medecin_joined_at' => now()]);
        }

        return view('medecin.teleconsultations.room', compact('teleconsultation'));
    }
}
