<?php

namespace App\Notifications;

use App\Models\Teleconsultation;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class TeleconsultationScheduledNotification extends Notification
{
    use Queueable;

    public function __construct(private Teleconsultation $teleconsultation) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        $tc  = $this->teleconsultation;
        $url = $tc->room_url;
        return [
            'title'     => 'Téléconsultation prête',
            'message'   => 'Votre téléconsultation avec ' . ($tc->medecin?->full_name ?? 'votre médecin') .
                           ' est prête. Cliquez pour rejoindre la salle vidéo.',
            'url'       => route('patient.teleconsultations.show', $tc->id),
            'room_url'  => $url,
            'icon'      => 'video',
        ];
    }
}
