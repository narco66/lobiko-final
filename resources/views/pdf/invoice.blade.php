<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #111; background: #fff; }
    .page { padding: 40px 48px; }

    .header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 32px; border-bottom: 2px solid #0369a1; padding-bottom: 20px; }
    .logo-area h1 { font-size: 22px; font-weight: 700; color: #0369a1; letter-spacing: -0.5px; }
    .logo-area p { font-size: 10px; color: #6b7280; margin-top: 3px; }
    .invoice-meta { text-align: right; }
    .invoice-meta .number { font-size: 16px; font-weight: 700; color: #111; }
    .invoice-meta .date { font-size: 10px; color: #6b7280; margin-top: 4px; }

    .badge { display: inline-block; padding: 3px 10px; border-radius: 20px; font-size: 10px; font-weight: 600; }
    .badge-paid { background: #dcfce7; color: #166534; }
    .badge-pending { background: #fef3c7; color: #92400e; }
    .badge-partial { background: #fef3c7; color: #92400e; }
    .badge-cancelled { background: #fee2e2; color: #991b1b; }
    .badge-draft { background: #f3f4f6; color: #374151; }
    .badge-sent { background: #e0f2fe; color: #075985; }

    .parties { display: flex; gap: 40px; margin-bottom: 28px; }
    .party { flex: 1; }
    .party-label { font-size: 9px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.8px; color: #9ca3af; margin-bottom: 6px; }
    .party h3 { font-size: 13px; font-weight: 700; color: #111; }
    .party p { font-size: 11px; color: #4b5563; margin-top: 2px; line-height: 1.5; }

    table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
    thead th { background: #f8fafc; border-bottom: 1px solid #e2e8f0; padding: 9px 12px; font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; color: #6b7280; }
    thead th:last-child, thead th:nth-child(2), thead th:nth-child(3) { text-align: right; }
    tbody td { padding: 10px 12px; border-bottom: 1px solid #f1f5f9; font-size: 11px; color: #374151; }
    tbody td:nth-child(2), tbody td:nth-child(3), tbody td:nth-child(4) { text-align: right; }
    tbody tr:last-child td { border-bottom: none; }

    .totals { margin-left: auto; width: 260px; }
    .total-row { display: flex; justify-content: space-between; padding: 5px 0; font-size: 11px; color: #4b5563; }
    .total-row.discount { color: #16a34a; }
    .total-row.grand { border-top: 2px solid #0369a1; padding-top: 10px; margin-top: 6px; font-size: 14px; font-weight: 700; color: #111; }
    .total-row.paid-amount { color: #16a34a; font-size: 11px; }

    .footer { margin-top: 48px; padding-top: 16px; border-top: 1px solid #e5e7eb; font-size: 9px; color: #9ca3af; text-align: center; line-height: 1.6; }
</style>
</head>
<body>
<div class="page">

    <div class="header">
        <div class="logo-area">
            <h1>LOBIKO</h1>
            <p>Plateforme e-santé — Congo Brazzaville</p>
            @if($invoice->structure)
            <p style="margin-top:6px; font-size:11px; color:#374151; font-weight:600;">{{ $invoice->structure->name }}</p>
            <p style="font-size:10px; color:#6b7280;">{{ $invoice->structure->city }} @if($invoice->structure->phone) — {{ $invoice->structure->phone }} @endif</p>
            @endif
        </div>
        <div class="invoice-meta">
            <div class="number">FACTURE</div>
            <div class="number" style="font-size:13px; color:#0369a1; margin-top:4px;">{{ $invoice->number }}</div>
            <div class="date">Émise le {{ $invoice->created_at->format('d/m/Y') }}</div>
            @if($invoice->due_date)
            <div class="date">Échéance: {{ $invoice->due_date->format('d/m/Y') }}</div>
            @endif
            <div style="margin-top:8px;">
                @php $badges = ['paid'=>'paid','partial'=>'partial','pending'=>'pending','draft'=>'draft','sent'=>'sent','cancelled'=>'cancelled']; @endphp
                <span class="badge badge-{{ $badges[$invoice->status] ?? 'draft' }}">
                    {{ ['draft'=>'Brouillon','sent'=>'Envoyée','paid'=>'Payée','partial'=>'Partielle','cancelled'=>'Annulée','pending'=>'En attente'][$invoice->status] ?? $invoice->status }}
                </span>
            </div>
        </div>
    </div>

    <div class="parties">
        <div class="party">
            <div class="party-label">Facturé à</div>
            @if($invoice->patient)
            <h3>{{ $invoice->patient->full_name }}</h3>
            <p>{{ $invoice->patient->city ?? '' }}</p>
            <p>{{ $invoice->patient->phone ?? '' }}</p>
            @endif
        </div>
        @if($invoice->medecin)
        <div class="party">
            <div class="party-label">Médecin traitant</div>
            <h3>{{ $invoice->medecin->full_name }}</h3>
            <p>{{ $invoice->medecin->specialty ?? '' }}</p>
        </div>
        @endif
    </div>

    @if($invoice->items && $invoice->items->count())
    <table>
        <thead>
            <tr>
                <th style="text-align:left;">Description</th>
                <th>Qté</th>
                <th>Prix unit.</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($invoice->items as $item)
            <tr>
                <td>{{ $item->description }}</td>
                <td>{{ $item->quantity ?? 1 }}</td>
                <td>{{ format_currency($item->unit_price ?? $item->amount) }}</td>
                <td style="font-weight:600;">{{ format_currency(($item->quantity ?? 1) * ($item->unit_price ?? $item->amount)) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @endif

    <div class="totals">
        @if($invoice->subtotal)
        <div class="total-row"><span>Sous-total</span><span>{{ format_currency($invoice->subtotal) }}</span></div>
        @endif
        @if($invoice->discount)
        <div class="total-row discount"><span>Réduction</span><span>- {{ format_currency($invoice->discount) }}</span></div>
        @endif
        @if($invoice->insurance_coverage)
        <div class="total-row" style="color:#0369a1;"><span>Couverture assurance</span><span>- {{ format_currency($invoice->insurance_coverage) }}</span></div>
        @endif
        <div class="total-row grand"><span>Total à payer</span><span>{{ format_currency($invoice->amount_due) }}</span></div>
        @if($invoice->amount_paid)
        <div class="total-row paid-amount"><span>Déjà payé</span><span>{{ format_currency($invoice->amount_paid) }}</span></div>
        @endif
    </div>

    @if($invoice->notes)
    <div style="margin-top:24px; background:#f8fafc; border-left:3px solid #0369a1; padding:12px 16px; font-size:11px; color:#374151;">
        <strong>Notes:</strong> {{ $invoice->notes }}
    </div>
    @endif

    <div class="footer">
        Facture générée par la plateforme LOBIKO le {{ now()->format('d/m/Y à H:i') }}<br>
        Ce document est généré électroniquement et ne nécessite pas de signature manuscrite.
    </div>
</div>
</body>
</html>
