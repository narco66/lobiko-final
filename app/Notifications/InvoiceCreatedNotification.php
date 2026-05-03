<?php

namespace App\Notifications;

use App\Models\Invoice;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class InvoiceCreatedNotification extends Notification
{
    use Queueable;

    public function __construct(private Invoice $invoice) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        $inv = $this->invoice;
        return [
            'title'   => 'Nouvelle facture',
            'message' => 'Une facture de ' . number_format($inv->amount_due) . ' XAF (N° ' . $inv->number . ') vous a été adressée.',
            'url'     => route('patient.invoices.show', $inv->id),
            'icon'    => 'receipt',
        ];
    }
}
