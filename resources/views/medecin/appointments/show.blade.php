@extends('layouts.dashboard')
@section('title', 'Rendez-vous')
@section('page-title', 'Détail du rendez-vous')
@section('content')
<div class="py-6 space-y-6 max-w-3xl">
    @if(session('success'))
        <div class="p-3 bg-green-50 border border-green-200 text-green-700 rounded-lg text-sm">{{ session('success') }}</div>
    @endif

    @php
        $sc = ['pending'=>'amber','confirmed'=>'blue','completed'=>'green','cancelled'=>'red','no_show'=>'gray'];
        $sl = ['pending'=>'En attente','confirmed'=>'Confirmé','completed'=>'Terminé','cancelled'=>'Annulé','no_show'=>'Non présenté'];
        $tc = ['in_person'=>'Présentiel','teleconsultation'=>'Téléconsultation','home_visit'=>'Visite à domicile'];
        $c  = $sc[$appointment->status] ?? 'gray';
    @endphp

    {{-- Main card --}}
    <div class="bg-white border border-gray-100 rounded-xl shadow-sm p-6">
        <div class="flex items-start justify-between gap-4 mb-5">
            <div>
                <h2 class="text-lg font-semibold text-gray-900">
                    {{ $appointment->patient?->full_name ?? '—' }}
                </h2>
                <p class="text-sm text-gray-500 mt-0.5">
                    {{ $appointment->scheduled_at?->translatedFormat('l d M Y à H:i') }}
                </p>
                <p class="text-sm text-gray-500">
                    Type : <span class="font-medium text-gray-700">{{ $tc[$appointment->type] ?? $appointment->type }}</span>
                </p>
            </div>
            <span class="inline-flex px-3 py-1 rounded-full text-sm font-medium bg-{{ $c }}-100 text-{{ $c }}-800 shrink-0">
                {{ $sl[$appointment->status] ?? $appointment->status }}
            </span>
        </div>

        @if($appointment->notes)
        <div class="mb-5 bg-amber-50 rounded-lg p-4">
            <p class="text-xs font-medium text-amber-700 mb-1">Notes</p>
            <p class="text-sm text-amber-900">{{ $appointment->notes }}</p>
        </div>
        @endif

        @if($appointment->cancellation_reason)
        <div class="mb-5 bg-red-50 rounded-lg p-4">
            <p class="text-xs font-medium text-red-700 mb-1">Motif d'annulation</p>
            <p class="text-sm text-red-900">{{ $appointment->cancellation_reason }}</p>
        </div>
        @endif

        {{-- Action buttons --}}
        @if($appointment->status === 'pending')
        <div class="flex flex-wrap gap-3 pt-5 border-t border-gray-100">
            <form method="POST" action="{{ route('medecin.appointments.confirm', $appointment) }}">
                @csrf
                <button class="px-4 py-2 text-sm bg-green-600 text-white rounded-lg hover:bg-green-700 font-medium">
                    Confirmer
                </button>
            </form>
            <form method="POST" action="{{ route('medecin.appointments.cancel', $appointment) }}"
                  onsubmit="return confirm('Annuler ce rendez-vous ?')">
                @csrf
                <button class="px-4 py-2 text-sm bg-red-50 text-red-700 rounded-lg hover:bg-red-100 font-medium">
                    Annuler
                </button>
            </form>
        </div>
        @elseif($appointment->status === 'confirmed')
        <div class="flex flex-wrap gap-3 pt-5 border-t border-gray-100">
            <a href="{{ route('medecin.consultations.create', ['appointment_id' => $appointment->id]) }}"
               class="px-4 py-2 text-sm bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium">
                Démarrer la consultation
            </a>
            <form method="POST" action="{{ route('medecin.appointments.no-show', $appointment) }}">
                @csrf
                <button class="px-4 py-2 text-sm bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 font-medium">
                    Non présenté
                </button>
            </form>
            <form method="POST" action="{{ route('medecin.appointments.cancel', $appointment) }}"
                  onsubmit="return confirm('Annuler ce rendez-vous ?')">
                @csrf
                <button class="px-4 py-2 text-sm bg-red-50 text-red-700 rounded-lg hover:bg-red-100 font-medium">
                    Annuler
                </button>
            </form>
        </div>
        @endif
    </div>

    {{-- Linked consultation --}}
    @if($appointment->consultation)
    <div class="bg-white border border-gray-100 rounded-xl shadow-sm p-5">
        <h3 class="text-base font-semibold text-gray-900 mb-3">Consultation liée</h3>
        <div class="flex items-center justify-between gap-3">
            <div>
                <p class="text-sm text-gray-700">
                    {{ $appointment->consultation->chief_complaint ?? 'Consultation du '.$appointment->scheduled_at?->format('d/m/Y') }}
                </p>
                <p class="text-xs text-gray-400 mt-0.5">
                    Statut : {{ $appointment->consultation->status }}
                </p>
            </div>
            <a href="{{ route('medecin.consultations.show', $appointment->consultation) }}"
               class="text-sm text-blue-600 hover:underline shrink-0">Voir →</a>
        </div>
    </div>
    @endif

    {{-- Teleconsultation --}}
    @if($appointment->teleconsultation)
    <div class="bg-white border border-gray-100 rounded-xl shadow-sm p-5">
        <h3 class="text-base font-semibold text-gray-900 mb-3">Téléconsultation liée</h3>
        <div class="flex items-center justify-between gap-3">
            <div>
                <p class="text-sm text-gray-700">Statut : {{ $appointment->teleconsultation->status }}</p>
                @if($appointment->teleconsultation->scheduled_at)
                    <p class="text-xs text-gray-400 mt-0.5">
                        {{ $appointment->teleconsultation->scheduled_at->translatedFormat('d M Y à H:i') }}
                    </p>
                @endif
            </div>
            <a href="{{ route('medecin.teleconsultations.show', $appointment->teleconsultation) }}"
               class="text-sm text-blue-600 hover:underline shrink-0">Voir →</a>
        </div>
    </div>
    @endif

    {{-- Invoice --}}
    @if($appointment->invoice)
    <div class="bg-white border border-gray-100 rounded-xl shadow-sm p-5">
        <h3 class="text-base font-semibold text-gray-900 mb-3">Facture</h3>
        <div class="flex items-center justify-between gap-3">
            <div>
                <p class="text-sm font-mono text-gray-700">{{ $appointment->invoice->number }}</p>
                <p class="text-sm text-gray-500">{{ format_currency($appointment->invoice->total) }}</p>
            </div>
            <a href="{{ route('medecin.invoices.show', $appointment->invoice) }}"
               class="text-sm text-blue-600 hover:underline shrink-0">Voir →</a>
        </div>
    </div>
    @endif

    <div class="flex items-center gap-4">
        <a href="{{ route('medecin.appointments.index') }}" class="text-sm text-gray-500 hover:text-gray-700">← Retour</a>
    </div>
</div>
@endsection
