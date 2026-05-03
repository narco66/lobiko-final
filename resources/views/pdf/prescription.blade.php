<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #111; background: #fff; }
    .page { padding: 40px 48px; }

    .header { border-bottom: 2px solid #0369a1; padding-bottom: 20px; margin-bottom: 28px; }
    .header-top { display: flex; justify-content: space-between; align-items: flex-start; }
    .logo h1 { font-size: 22px; font-weight: 700; color: #0369a1; }
    .logo p { font-size: 10px; color: #6b7280; margin-top: 3px; }
    .rx-meta { text-align: right; }
    .rx-meta .rx-title { font-size: 20px; font-weight: 700; color: #111; }
    .rx-meta .rx-number { font-size: 12px; font-family: monospace; color: #6b7280; margin-top: 4px; }

    .doctor-section { background: #f0f9ff; border: 1px solid #bae6fd; border-radius: 6px; padding: 14px 16px; margin-bottom: 20px; }
    .doctor-section h2 { font-size: 14px; font-weight: 700; color: #0c4a6e; }
    .doctor-section p { font-size: 11px; color: #075985; margin-top: 3px; }

    .patient-section { display: flex; gap: 32px; margin-bottom: 24px; }
    .info-block { flex: 1; }
    .info-label { font-size: 9px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.8px; color: #9ca3af; margin-bottom: 5px; }
    .info-value { font-size: 12px; color: #111; font-weight: 600; }
    .info-sub { font-size: 10px; color: #6b7280; margin-top: 2px; }

    .rx-symbol { font-size: 48px; font-weight: 700; color: #0369a1; opacity: 0.15; position: absolute; right: 48px; top: 180px; }

    .medications-title { font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.8px; color: #6b7280; margin-bottom: 12px; border-bottom: 1px solid #e5e7eb; padding-bottom: 6px; }

    .med-item { margin-bottom: 16px; border: 1px solid #e5e7eb; border-radius: 6px; padding: 12px 14px; }
    .med-name { font-size: 14px; font-weight: 700; color: #111; }
    .med-details { margin-top: 6px; display: flex; gap: 24px; flex-wrap: wrap; }
    .med-detail { font-size: 11px; color: #4b5563; }
    .med-detail strong { color: #374151; }
    .med-instructions { margin-top: 6px; font-size: 10px; color: #92400e; background: #fffbeb; border: 1px solid #fde68a; border-radius: 4px; padding: 4px 8px; }

    .validity { display: flex; gap: 16px; margin-top: 20px; padding-top: 16px; border-top: 1px solid #e5e7eb; }
    .validity-box { flex: 1; text-align: center; background: #f8fafc; border-radius: 6px; padding: 10px; }
    .validity-box .v-label { font-size: 9px; color: #9ca3af; text-transform: uppercase; letter-spacing: 0.5px; }
    .validity-box .v-value { font-size: 12px; font-weight: 600; color: #111; margin-top: 3px; }

    .notes-box { margin-top: 20px; background: #eff6ff; border-left: 3px solid #3b82f6; padding: 10px 14px; font-size: 11px; color: #1e40af; border-radius: 0 4px 4px 0; }

    .signature-area { margin-top: 36px; display: flex; justify-content: flex-end; }
    .signature-box { text-align: center; width: 200px; }
    .signature-line { border-bottom: 1px solid #374151; width: 180px; margin: 48px auto 6px; }
    .signature-label { font-size: 10px; color: #6b7280; }

    .footer { margin-top: 40px; padding-top: 14px; border-top: 1px solid #e5e7eb; font-size: 9px; color: #9ca3af; text-align: center; line-height: 1.6; }
</style>
</head>
<body>
<div class="page">

    <div class="header">
        <div class="header-top">
            <div class="logo">
                <h1>LOBIKO</h1>
                <p>Plateforme e-santé — Congo Brazzaville</p>
                @if($prescription->medecin?->structure)
                <p style="font-size:11px; color:#374151; font-weight:600; margin-top:6px;">{{ $prescription->medecin->structure->name }}</p>
                <p style="font-size:10px; color:#6b7280;">{{ $prescription->medecin->structure->city }}</p>
                @endif
            </div>
            <div class="rx-meta">
                <div class="rx-title">ORDONNANCE</div>
                <div class="rx-number">{{ $prescription->number }}</div>
                <div style="font-size:10px; color:#6b7280; margin-top:4px;">{{ $prescription->created_at->format('d/m/Y') }}</div>
            </div>
        </div>
    </div>

    <div class="doctor-section">
        <h2>{{ $prescription->medecin?->full_name ?? 'Médecin' }}</h2>
        @if($prescription->medecin?->specialty)
        <p>{{ $prescription->medecin->specialty }}</p>
        @endif
        @if($prescription->medecin?->license_number)
        <p>Licence N° {{ $prescription->medecin->license_number }}</p>
        @endif
    </div>

    <div class="patient-section">
        <div class="info-block">
            <div class="info-label">Patient</div>
            <div class="info-value">{{ $prescription->patient->full_name }}</div>
            @if($prescription->patient->date_of_birth)
            <div class="info-sub">{{ $prescription->patient->date_of_birth->age }} ans — {{ ucfirst($prescription->patient->gender ?? '') }}</div>
            @endif
        </div>
        @if($prescription->patient->city)
        <div class="info-block">
            <div class="info-label">Ville</div>
            <div class="info-value">{{ $prescription->patient->city }}</div>
        </div>
        @endif
        <div class="info-block">
            <div class="info-label">Date</div>
            <div class="info-value">{{ $prescription->created_at->translatedFormat('d M Y') }}</div>
        </div>
    </div>

    <div class="medications-title">Médicaments prescrits</div>

    @foreach($prescription->items as $item)
    <div class="med-item">
        <div class="med-name">{{ $item->medication_name }}</div>
        <div class="med-details">
            @if($item->dosage)
            <div class="med-detail"><strong>Dosage:</strong> {{ $item->dosage }}</div>
            @endif
            @if($item->frequency)
            <div class="med-detail"><strong>Fréquence:</strong> {{ $item->frequency }}</div>
            @endif
            @if($item->duration)
            <div class="med-detail"><strong>Durée:</strong> {{ $item->duration }}</div>
            @endif
            @if($item->quantity)
            <div class="med-detail"><strong>Quantité:</strong> × {{ $item->quantity }}</div>
            @endif
        </div>
        @if($item->instructions)
        <div class="med-instructions">⚠ {{ $item->instructions }}</div>
        @endif
    </div>
    @endforeach

    <div class="validity">
        <div class="validity-box">
            <div class="v-label">Date de prescription</div>
            <div class="v-value">{{ $prescription->created_at->format('d/m/Y') }}</div>
        </div>
        @if($prescription->valid_until)
        <div class="validity-box" style="{{ $prescription->valid_until->isPast() ? 'background:#fee2e2;' : '' }}">
            <div class="v-label">Valable jusqu'au</div>
            <div class="v-value" style="{{ $prescription->valid_until->isPast() ? 'color:#991b1b;' : '' }}">
                {{ $prescription->valid_until->format('d/m/Y') }}
                @if($prescription->valid_until->isPast()) (EXPIRÉE) @endif
            </div>
        </div>
        @endif
    </div>

    @if($prescription->notes)
    <div class="notes-box">
        <strong>Notes:</strong> {{ $prescription->notes }}
    </div>
    @endif

    <div class="signature-area">
        <div class="signature-box">
            <div class="signature-line"></div>
            <div class="signature-label">Signature et cachet du médecin</div>
            <div style="font-size:10px; color:#374151; margin-top:4px; font-weight:600;">{{ $prescription->medecin?->full_name }}</div>
        </div>
    </div>

    <div class="footer">
        Ordonnance N° {{ $prescription->number }} — Générée par LOBIKO le {{ now()->format('d/m/Y à H:i') }}<br>
        Ce document est confidentiel et destiné exclusivement à l'usage du patient désigné.
    </div>
</div>
</body>
</html>
