<?php

namespace App\Http\Controllers\Medecin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Notifications\AppointmentConfirmedNotification;
use App\Notifications\AppointmentCancelledNotification;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    private function medecin()
    {
        return auth()->user()->medecin ?? abort(403, 'Profil médecin non configuré.');
    }

    public function index(Request $request)
    {
        $medecin = $this->medecin();

        $appointments = $medecin->appointments()
            ->with('patient')
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->when($request->date, fn($q) => $q->whereDate('scheduled_at', $request->date))
            ->when($request->type, fn($q) => $q->where('type', $request->type))
            ->orderByDesc('scheduled_at')
            ->paginate(20);

        $pendingCount   = $medecin->appointments()->where('status', 'pending')->count();
        $confirmedToday = $medecin->appointments()->whereDate('scheduled_at', today())->whereIn('status', ['confirmed','pending'])->count();

        return view('medecin.appointments.index', compact('appointments', 'pendingCount', 'confirmedToday'));
    }

    public function show(Appointment $appointment)
    {
        $this->authorizeMedecin($appointment);
        $appointment->load(['patient', 'consultation', 'teleconsultation', 'invoice']);

        return view('medecin.appointments.show', compact('appointment'));
    }

    public function confirm(Appointment $appointment)
    {
        $this->authorizeMedecin($appointment);
        abort_unless($appointment->status === 'pending', 422, 'Statut invalide.');

        $appointment->update(['status' => 'confirmed', 'confirmed_at' => now()]);

        $appointment->patient?->user?->notify(new AppointmentConfirmedNotification($appointment));

        return back()->with('success', 'Rendez-vous confirmé.');
    }

    public function cancel(Appointment $appointment)
    {
        $this->authorizeMedecin($appointment);
        abort_unless(in_array($appointment->status, ['pending','confirmed']), 422, 'Statut invalide.');

        $appointment->update([
            'status'              => 'cancelled',
            'cancelled_at'        => now(),
            'cancellation_reason' => request('reason', 'Annulé par le médecin'),
        ]);

        $appointment->patient?->user?->notify(new AppointmentCancelledNotification($appointment, 'médecin'));

        return back()->with('success', 'Rendez-vous annulé.');
    }

    public function noShow(Appointment $appointment)
    {
        $this->authorizeMedecin($appointment);
        $appointment->update(['status' => 'no_show']);

        return back()->with('success', 'Marqué comme non présenté.');
    }

    private function authorizeMedecin(Appointment $appointment): void
    {
        abort_unless(auth()->user()->medecin?->id === $appointment->medecin_id, 403);
    }
}
