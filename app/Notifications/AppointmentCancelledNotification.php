<?php

namespace App\Notifications;

use App\Models\Appointment;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class AppointmentCancelledNotification extends Notification
{
    use Queueable;

    public function __construct(private Appointment $appointment, private string $cancelledBy = 'médecin') {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        $appt = $this->appointment;
        return [
            'title'   => 'Rendez-vous annulé',
            'message' => 'Le rendez-vous du ' . $appt->scheduled_at?->format('d/m/Y à H:i') .
                         ' a été annulé par le ' . $this->cancelledBy . '.' .
                         ($appt->cancellation_reason ? ' Motif: ' . $appt->cancellation_reason : ''),
            'url'     => route('patient.appointments.index'),
            'icon'    => 'calendar',
        ];
    }
}
