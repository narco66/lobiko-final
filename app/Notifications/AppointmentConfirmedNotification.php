<?php

namespace App\Notifications;

use App\Models\Appointment;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class AppointmentConfirmedNotification extends Notification
{
    use Queueable;

    public function __construct(private Appointment $appointment) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        $appt = $this->appointment;
        return [
            'title'   => 'Rendez-vous confirmé',
            'message' => 'Votre rendez-vous avec ' . ($appt->medecin?->full_name ?? 'votre médecin') .
                         ' le ' . $appt->scheduled_at?->translatedFormat('d M Y à H:i') . ' est confirmé.',
            'url'     => route('patient.appointments.show', $appt->id),
            'icon'    => 'calendar',
        ];
    }
}
