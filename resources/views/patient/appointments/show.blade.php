@extends('layouts.dashboard')
@section('title', 'Détail du rendez-vous')
@section('page-title', 'Détail du rendez-vous')
@section('content')
<div class="py-6 space-y-6 max-w-3xl">
    @if(session('success'))
        <div class="p-3 bg-green-50 border border-green-200 text-green-700 rounded-lg text-sm">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="p-3 bg-red-50 border border-red-200 text-red-700 rounded-lg text-sm">{{ session('error') }}</div>
    @endif

    {{-- Header --}}
    @php
        $sc = ['pending'=>'amber','confirmed'=>'green','completed'=>'sky','cancelled'=>'red','no_show'=>'gray'];
        $sl = ['pending'=>'En attente','confirmed'=>'Confirmé','completed'=>'Terminé','cancelled'=>'Annulé','no_show'=>'Absent'];
        $c  = $sc[$appointment->status] ?? 'gray';
    @endphp
    <div class="bg-white border border-gray-100 rounded-xl shadow-sm p-6">
        <div class="flex items-start justify-between gap-4">
            <div>
                <h2 class="text-lg font-semibold text-gray-900">
                    {{ $appointment->type === 'teleconsultation' ? 'Téléconsultation' : 'Consultation' }}
                    avec Dr {{ $appointment->medecin?->full_name }}
                </h2>
                <p class="text-sm text-sky-600 mt-0.5">{{ $appointment->medecin?->specialty }}</p>
                @if($appointment->medecin?->structure)
                    <p class="text-xs text-gray-500 mt-1">{{ $appointment->medecin->structure->name }} — {{ $appointment->medecin->structure->city }}</p>
                @endif
            </div>
            <span class="inline-flex px-3 py-1 rounded-full text-sm font-medium bg-{{ $c }}-100 text-{{ $c }}-800 shrink-0">
                {{ $sl[$appointment->status] ?? $appointment->status }}
            </span>
        </div>

        <div class="mt-5 grid grid-cols-2 gap-4">
            <div class="bg-gray-50 rounded-lg p-4">
                <p class="text-xs text-gray-500 mb-1">Date & Heure</p>
                <p class="font-semibold text-gray-900">{{ $appointment->scheduled_at?->translatedFormat('l d M Y') }}</p>
                <p class="text-sm text-gray-600">{{ $appointment->scheduled_at?->format('H:i') }}</p>
            </div>
            <div class="bg-gray-50 rounded-lg p-4">
                <p class="text-xs text-gray-500 mb-1">Type</p>
                <p class="font-semibold text-gray-900">{{ $appointment->type === 'teleconsultation' ? 'Téléconsultation' : 'Consultation en cabinet' }}</p>
            </div>
        </div>

        @if($appointment->notes)
        <div class="mt-4 bg-blue-50 rounded-lg p-4">
            <p class="text-xs text-blue-600 font-medium mb-1">Notes</p>
            <p class="text-sm text-blue-900">{{ $appointment->notes }}</p>
        </div>
        @endif

        @if(in_array($appointment->status, ['pending','confirmed']))
        <div class="mt-5 pt-5 border-t border-gray-100">
            <form method="POST" action="{{ route('patient.appointments.cancel', $appointment) }}"
                  onsubmit="return confirm('Annuler ce rendez-vous ?')">
                @csrf
                <button class="px-4 py-2 text-sm bg-red-50 text-red-700 rounded-lg hover:bg-red-100 font-medium">
                    Annuler ce rendez-vous
                </button>
            </form>
        </div>
        @endif
    </div>

    {{-- Consultation liée --}}
    @if($appointment->consultation)
    <div class="bg-white border border-gray-100 rounded-xl shadow-sm p-6">
        <h3 class="text-base font-semibold text-gray-900 mb-4">Compte-rendu de consultation</h3>
        <div class="space-y-3">
            @if($appointment->consultation->chief_complaint)
            <div><p class="text-xs text-gray-500">Motif</p><p class="text-sm text-gray-800">{{ $appointment->consultation->chief_complaint }}</p></div>
            @endif
            @if($appointment->consultation->diagnosis)
            <div><p class="text-xs text-gray-500">Diagnostic</p><p class="text-sm font-medium text-gray-900">{{ $appointment->consultation->diagnosis }}</p></div>
            @endif
            @if($appointment->consultation->treatment_plan)
            <div><p class="text-xs text-gray-500">Plan de traitement</p><p class="text-sm text-gray-800">{{ $appointment->consultation->treatment_plan }}</p></div>
            @endif
        </div>
    </div>
    @endif

    {{-- Facture liée --}}
    @if($appointment->invoice)
    <div class="bg-white border border-gray-100 rounded-xl shadow-sm p-5 flex items-center justify-between gap-4">
        <div>
            <p class="text-sm font-medium text-gray-900">Facture {{ $appointment->invoice->number }}</p>
            <p class="text-xs text-gray-500 mt-0.5">{{ format_currency($appointment->invoice->amount_due) }}</p>
        </div>
        <a href="{{ route('patient.invoices.show', $appointment->invoice) }}" class="px-4 py-2 text-sm bg-sky-50 text-sky-700 rounded-lg hover:bg-sky-100">Voir la facture</a>
    </div>
    @endif

    <a href="{{ route('patient.appointments.index') }}" class="inline-block text-sm text-gray-500 hover:text-gray-700">← Retour à mes rendez-vous</a>
</div>
@endsection
