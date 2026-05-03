<?php

namespace App\Notifications;

use App\Models\LabOrder;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class LabResultsReadyNotification extends Notification
{
    use Queueable;

    public function __construct(private LabOrder $labOrder) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        $order = $this->labOrder;
        return [
            'title'   => 'Résultats d\'analyses disponibles',
            'message' => 'Vos résultats d\'analyses' .
                         ($order->test_types ? ' (' . $order->test_types . ')' : '') .
                         ' sont maintenant disponibles.',
            'url'     => route('patient.lab-results.show', $order->id),
            'icon'    => 'beaker',
        ];
    }
}
