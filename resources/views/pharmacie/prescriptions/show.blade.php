@extends('layouts.dashboard')
@section('title', 'Ordonnance')
@section('page-title', 'Détail de l\'ordonnance')
@section('content')
<div class="py-6 space-y-6 max-w-3xl">
    @if(session('success'))
        <div class="p-3 bg-green-50 border border-green-200 text-green-700 rounded-lg text-sm">{{ session('success') }}</div>
    @endif

    @php
        $sc = ['active'=>'green','dispensed'=>'sky','expired'=>'gray','cancelled'=>'red'];
        $sl = ['active'=>'Active','dispensed'=>'Dispensée','expired'=>'Expirée','cancelled'=>'Annulée'];
        $c  = $sc[$prescription->status] ?? 'gray';
    @endphp

    <div class="bg-white border border-gray-100 rounded-xl shadow-sm p-6">
        <div class="flex items-start justify-between gap-4 mb-5">
            <div>
                <p class="text-xs text-gray-400 font-mono">{{ $prescription->number }}</p>
                <h2 class="text-lg font-semibold text-gray-900 mt-0.5">Ordonnance médicale</h2>
                <p class="text-sm text-gray-500 mt-1">
                    Patient : <span class="font-medium text-gray-700">{{ $prescription->patient?->full_name ?? '—' }}</span>
                </p>
                @if($prescription->medecin)
                <p class="text-sm text-gray-500">
                    Prescrit par : <span class="font-medium text-gray-700">{{ $prescription->medecin->full_name }}</span>
                </p>
                @endif
                <p class="text-sm text-gray-500">
                    Créée le {{ $prescription->created_at->translatedFormat('d M Y') }}
                </p>
            </div>
            <span class="inline-flex px-3 py-1 rounded-full text-sm font-medium bg-{{ $c }}-100 text-{{ $c }}-800 shrink-0">
                {{ $sl[$prescription->status] ?? $prescription->status }}
            </span>
        </div>

        @if($prescription->valid_until)
        <div class="flex items-center gap-2 mb-5 text-sm {{ $prescription->valid_until->isPast() ? 'text-red-600' : 'text-gray-600' }}">
            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
            Valide jusqu'au {{ $prescription->valid_until->format('d/m/Y') }}
            @if($prescription->valid_until->isPast()) <span class="font-medium">(expirée)</span> @endif
        </div>
        @endif

        <div class="space-y-3">
            <h3 class="text-sm font-semibold text-gray-700 uppercase tracking-wide">Médicaments prescrits</h3>
            @foreach($prescription->items as $item)
            <div class="border border-gray-100 rounded-lg p-4">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="font-semibold text-gray-900">{{ $item->medication_name }}</p>
                        @if($item->dosage)
                            <p class="text-sm text-gray-600 mt-0.5">Dosage : {{ $item->dosage }}</p>
                        @endif
                        @if($item->frequency)
                            <p class="text-sm text-gray-600">Fréquence : {{ $item->frequency }}</p>
                        @endif
                        @if($item->duration)
                            <p class="text-sm text-gray-600">Durée : {{ $item->duration }}</p>
                        @endif
                        @if($item->instructions)
                            <p class="text-xs text-amber-700 bg-amber-50 rounded px-2 py-1 mt-2">{{ $item->instructions }}</p>
                        @endif
                    </div>
                    @if($item->quantity)
                    <span class="text-sm font-medium text-gray-700 shrink-0">× {{ $item->quantity }}</span>
                    @endif
                </div>
            </div>
            @endforeach
        </div>

        @if($prescription->notes)
        <div class="mt-5 bg-blue-50 rounded-lg p-4">
            <p class="text-xs font-medium text-blue-700 mb-1">Notes</p>
            <p class="text-sm text-blue-900">{{ $prescription->notes }}</p>
        </div>
        @endif

        @if($prescription->status === 'active')
        <div class="mt-5 pt-5 border-t border-gray-100">
            <a href="{{ route('pharmacie.dispensations.create', ['prescription_id' => $prescription->id]) }}"
               class="px-4 py-2 bg-green-600 text-white rounded-lg text-sm font-medium hover:bg-green-700 inline-block">
                Dispenser cette ordonnance
            </a>
        </div>
        @endif
    </div>

    {{-- Dispensations --}}
    @if($prescription->dispensations->isNotEmpty())
    <div class="bg-white border border-gray-100 rounded-xl shadow-sm p-5">
        <h3 class="text-base font-semibold text-gray-900 mb-3">Dispensation(s)</h3>
        @foreach($prescription->dispensations as $disp)
        <div class="py-2 border-b border-gray-50 last:border-0">
            <div class="flex items-center justify-between gap-3">
                <div>
                    <p class="text-sm text-gray-700">
                        Dispensé le {{ $disp->dispensed_at?->format('d/m/Y') ?? '—' }}
                        @if($disp->dispenser) par {{ $disp->dispenser->name }} @endif
                    </p>
                    @if($disp->notes)
                        <p class="text-xs text-gray-500 mt-0.5">{{ $disp->notes }}</p>
                    @endif
                </div>
                <div class="flex items-center gap-3 shrink-0">
                    <p class="text-sm font-medium text-gray-900">{{ format_currency($disp->total_amount) }}</p>
                    <a href="{{ route('pharmacie.dispensations.show', $disp) }}"
                       class="text-xs text-blue-600 hover:underline">Voir →</a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    @endif

    <div class="flex items-center gap-4">
        <a href="{{ route('pharmacie.prescriptions.index') }}" class="text-sm text-gray-500 hover:text-gray-700">← Retour</a>
    </div>
</div>
@endsection
