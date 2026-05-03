<?php

namespace App\Notifications;

use App\Models\Payout;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class PayoutStatusNotification extends Notification
{
    use Queueable;

    public function __construct(private Payout $payout, private string $newStatus) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        $p       = $this->payout;
        $amount  = number_format($p->amount) . ' XAF';
        $isOk    = $this->newStatus === 'approved';

        return [
            'title'   => $isOk ? 'Reversement approuvé' : 'Reversement rejeté',
            'message' => $isOk
                ? "Votre demande de reversement de {$amount} a été approuvée."
                : "Votre demande de reversement de {$amount} a été rejetée." .
                  ($p->rejection_reason ? ' Motif: ' . $p->rejection_reason : ''),
            'icon'    => $isOk ? 'cash' : 'x-circle',
        ];
    }
}
