@extends('layouts.dashboard')
@section('title', 'Rendez-vous')
@section('page-title', 'Détail du rendez-vous')
@section('content')
<div class="py-6 space-y-6 max-w-3xl">

    @php
        $sc = ['pending'=>'amber','confirmed'=>'blue','completed'=>'green','cancelled'=>'red','no_show'=>'gray'];
        $sl = ['pending'=>'En attente','confirmed'=>'Confirmé','completed'=>'Terminé','cancelled'=>'Annulé','no_show'=>'Non présenté'];
        $tc = ['in_person'=>'Présentiel','teleconsultation'=>'Téléconsultation','home_visit'=>'Visite à domicile'];
        $c  = $sc[$appointment->status] ?? 'gray';
    @endphp

    <div class="bg-white border border-gray-100 rounded-xl shadow-sm p-6">
        <div class="flex items-start justify-between gap-4 mb-5">
            <div>
                <h2 class="text-lg font-semibold text-gray-900">
                    {{ $appointment->patient?->full_name ?? '—' }}
                </h2>
                <p class="text-sm text-gray-500 mt-0.5">
                    {{ $appointment->scheduled_at?->translatedFormat('l d M Y à H:i') }}
                </p>
                @if($appointment->medecin)
                <p class="text-sm text-gray-500">
                    Médecin : <span class="font-medium text-gray-700">{{ $appointment->medecin->full_name }}</span>
                </p>
                @endif
                <p class="text-sm text-gray-500">
                    Type : <span class="font-medium text-gray-700">{{ $tc[$appointment->type] ?? $appointment->type }}</span>
                </p>
            </div>
            <span class="inline-flex px-3 py-1 rounded-full text-sm font-medium bg-{{ $c }}-100 text-{{ $c }}-800 shrink-0">
                {{ $sl[$appointment->status] ?? $appointment->status }}
            </span>
        </div>

        @if($appointment->notes)
        <div class="bg-amber-50 rounded-lg p-4 mb-4">
            <p class="text-xs font-medium text-amber-700 mb-1">Notes</p>
            <p class="text-sm text-amber-900">{{ $appointment->notes }}</p>
        </div>
        @endif

        @if($appointment->cancellation_reason)
        <div class="bg-red-50 rounded-lg p-4">
            <p class="text-xs font-medium text-red-700 mb-1">Motif d'annulation</p>
            <p class="text-sm text-red-900">{{ $appointment->cancellation_reason }}</p>
        </div>
        @endif
    </div>

    @if($appointment->consultation)
    <div class="bg-white border border-gray-100 rounded-xl shadow-sm p-5">
        <h3 class="text-base font-semibold text-gray-900 mb-2">Consultation</h3>
        <p class="text-sm text-gray-600">{{ $appointment->consultation->chief_complaint ?? '—' }}</p>
        <p class="text-xs text-gray-400 mt-1">Statut : {{ $appointment->consultation->status }}</p>
    </div>
    @endif

    @if($appointment->invoice)
    <div class="bg-white border border-gray-100 rounded-xl shadow-sm p-5">
        <h3 class="text-base font-semibold text-gray-900 mb-3">Facture</h3>
        <div class="flex items-center justify-between gap-3">
            <div>
                <p class="text-sm font-mono text-gray-700">{{ $appointment->invoice->number }}</p>
                <p class="text-sm text-gray-500">{{ format_currency($appointment->invoice->total) }}</p>
            </div>
            <a href="{{ route('structure.invoices.show', $appointment->invoice) }}"
               class="text-sm text-blue-600 hover:underline shrink-0">Voir →</a>
        </div>
    </div>
    @endif

    <div class="flex items-center gap-4">
        <a href="{{ route('structure.appointments.index') }}" class="text-sm text-gray-500 hover:text-gray-700">← Retour</a>
    </div>
</div>
@endsection
