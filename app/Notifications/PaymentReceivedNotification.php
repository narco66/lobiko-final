<?php

namespace App\Notifications;

use App\Models\Payment;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class PaymentReceivedNotification extends Notification
{
    use Queueable;

    public function __construct(private Payment $payment) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        $p = $this->payment;
        $gatewayLabel = ['mtn_momo'=>'MTN Mobile Money','airtel_money'=>'Airtel Money','orange_money'=>'Orange Money'][$p->gateway] ?? $p->gateway;
        return [
            'title'   => 'Paiement confirmé',
            'message' => 'Votre paiement de ' . number_format($p->amount) . ' XAF via ' . $gatewayLabel .
                         ' a été reçu et confirmé. Référence: ' . $p->reference . '.',
            'url'     => route('patient.invoices.show', $p->payable_id),
            'icon'    => 'credit-card',
        ];
    }
}
