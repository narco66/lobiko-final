@extends('layouts.dashboard')
@section('title', 'Téléconsultation')
@section('page-title', 'Téléconsultation')
@section('content')
<div class="py-6 space-y-6 max-w-2xl">
    @php
        $sc = ['scheduled'=>'sky','in_progress'=>'amber','completed'=>'green','cancelled'=>'red'];
        $sl = ['scheduled'=>'Planifiée','in_progress'=>'En cours','completed'=>'Terminée','cancelled'=>'Annulée'];
        $c  = $sc[$teleconsultation->status] ?? 'gray';
    @endphp

    <div class="bg-white border border-gray-100 rounded-xl shadow-sm p-6">
        <div class="flex items-start justify-between gap-4 mb-5">
            <div>
                <h2 class="text-lg font-semibold text-gray-900">
                    Téléconsultation avec {{ $teleconsultation->medecin?->full_name }}
                </h2>
                <p class="text-sm text-sky-600 mt-0.5">{{ $teleconsultation->medecin?->specialty }}</p>
                @if($teleconsultation->medecin?->structure)
                <p class="text-xs text-gray-500 mt-1">{{ $teleconsultation->medecin->structure->name }}</p>
                @endif
                <p class="text-sm text-gray-500 mt-2">
                    {{ $teleconsultation->appointment?->scheduled_at?->translatedFormat('d M Y à H:i') ?? $teleconsultation->created_at->translatedFormat('d M Y') }}
                </p>
            </div>
            <span class="inline-flex px-3 py-1 rounded-full text-sm font-medium bg-{{ $c }}-100 text-{{ $c }}-800 shrink-0">
                {{ $sl[$teleconsultation->status] ?? $teleconsultation->status }}
            </span>
        </div>

        @if(in_array($teleconsultation->status, ['scheduled','in_progress']))
        <a href="{{ route('patient.teleconsultations.room', $teleconsultation) }}"
           class="flex items-center justify-center gap-2 w-full py-3 bg-sky-600 text-white rounded-xl text-sm font-semibold hover:bg-sky-700 mb-5">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.277A1 1 0 0121 8.67v6.66a1 1 0 01-1.447.894L15 14M3 8a2 2 0 012-2h8a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2V8z"/>
            </svg>
            Rejoindre la salle vidéo
        </a>
        @endif

        @if($teleconsultation->chief_complaint)
        <div class="mb-3">
            <p class="text-xs text-gray-500">Motif</p>
            <p class="text-sm text-gray-800">{{ $teleconsultation->chief_complaint }}</p>
        </div>
        @endif

        @if($teleconsultation->diagnosis)
        <div class="bg-blue-50 rounded-lg p-4 mb-3">
            <p class="text-xs font-medium text-blue-600 mb-1">Diagnostic</p>
            <p class="text-sm text-blue-900">{{ $teleconsultation->diagnosis }}</p>
        </div>
        @endif

        @if($teleconsultation->treatment_plan)
        <div class="mb-3">
            <p class="text-xs text-gray-500">Plan de traitement</p>
            <p class="text-sm text-gray-800">{{ $teleconsultation->treatment_plan }}</p>
        </div>
        @endif

        @if($teleconsultation->duration_minutes)
        <p class="text-xs text-gray-400">Durée de la séance: {{ $teleconsultation->duration_minutes }} min</p>
        @endif
    </div>

    @if($teleconsultation->prescriptions->isNotEmpty())
    <div class="bg-white border border-gray-100 rounded-xl shadow-sm p-5">
        <h3 class="text-base font-semibold text-gray-900 mb-3">Ordonnances issues de cette séance</h3>
        @foreach($teleconsultation->prescriptions as $rx)
        <div class="flex items-center justify-between py-2 border-b border-gray-50 last:border-0">
            <div>
                <p class="text-sm font-medium text-gray-800">{{ $rx->number }}</p>
                <p class="text-xs text-gray-500">{{ $rx->items->count() }} médicament(s)</p>
            </div>
            <a href="{{ route('patient.prescriptions.show', $rx) }}" class="text-xs text-sky-600 hover:text-sky-800">Voir →</a>
        </div>
        @endforeach
    </div>
    @endif

    <a href="{{ route('patient.teleconsultations.index') }}" class="inline-block text-sm text-gray-500 hover:text-gray-700">
        ← Retour aux téléconsultations
    </a>
</div>
@endsection
