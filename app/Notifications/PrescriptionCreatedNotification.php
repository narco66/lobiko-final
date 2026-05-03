<?php

namespace App\Notifications;

use App\Models\Prescription;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class PrescriptionCreatedNotification extends Notification
{
    use Queueable;

    public function __construct(private Prescription $prescription) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        $rx = $this->prescription;
        return [
            'title'   => 'Nouvelle ordonnance',
            'message' => ($rx->medecin?->full_name ?? 'Votre médecin') . ' vous a prescrit une ordonnance (' .
                         $rx->items()->count() . ' médicament(s)). Ordonnance N° ' . $rx->number . '.',
            'url'     => route('patient.prescriptions.show', $rx->id),
            'icon'    => 'document-text',
        ];
    }
}
