@extends('layouts.dashboard')
@section('title', 'Téléconsultation')
@section('page-title', 'Téléconsultation')
@section('content')
<div class="py-6 space-y-6 max-w-3xl">
    @if(session('success'))
        <div class="p-3 bg-green-50 border border-green-200 text-green-700 rounded-lg text-sm">{{ session('success') }}</div>
    @endif

    @php
        $sc = ['scheduled'=>'sky','in_progress'=>'amber','completed'=>'green','cancelled'=>'red'];
        $sl = ['scheduled'=>'Planifiée','in_progress'=>'En cours','completed'=>'Terminée','cancelled'=>'Annulée'];
        $c  = $sc[$teleconsultation->status] ?? 'gray';
    @endphp

    <div class="bg-white border border-gray-100 rounded-xl shadow-sm p-6">
        <div class="flex items-start justify-between gap-4 mb-5">
            <div>
                <h2 class="text-lg font-semibold text-gray-900">
                    Téléconsultation avec {{ $teleconsultation->patient->full_name }}
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    {{ $teleconsultation->appointment?->scheduled_at?->translatedFormat('d M Y à H:i') ?? $teleconsultation->created_at->translatedFormat('d M Y') }}
                </p>
            </div>
            <span class="inline-flex px-3 py-1 rounded-full text-sm font-medium bg-{{ $c }}-100 text-{{ $c }}-800 shrink-0">
                {{ $sl[$teleconsultation->status] ?? $teleconsultation->status }}
            </span>
        </div>

        {{-- Room link --}}
        @if(in_array($teleconsultation->status, ['scheduled','in_progress']))
        <div class="bg-sky-50 border border-sky-200 rounded-xl p-4 mb-5">
            <p class="text-xs font-medium text-sky-600 mb-2">Lien de la salle</p>
            <div class="flex items-center gap-3">
                <code class="flex-1 text-xs bg-white border border-sky-200 rounded px-3 py-2 text-sky-800 font-mono truncate">
                    {{ $teleconsultation->room_url }}
                </code>
                <button onclick="navigator.clipboard.writeText('{{ $teleconsultation->room_url }}')"
                        class="px-3 py-2 bg-sky-100 text-sky-700 rounded-lg text-xs font-medium hover:bg-sky-200 shrink-0">
                    Copier
                </button>
            </div>
            <p class="text-xs text-sky-600 mt-2">Partagez ce lien avec votre patient pour qu'il rejoigne la séance.</p>
        </div>

        <div class="flex gap-3 mb-5">
            <a href="{{ route('medecin.teleconsultations.room', $teleconsultation) }}"
               class="px-5 py-2.5 bg-sky-600 text-white rounded-xl text-sm font-semibold hover:bg-sky-700 flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.277A1 1 0 0121 8.67v6.66a1 1 0 01-1.447.894L15 14M3 8a2 2 0 012-2h8a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2V8z"/>
                </svg>
                Démarrer / Rejoindre
            </a>
        </div>
        @endif

        {{-- Clinical notes --}}
        @if($teleconsultation->chief_complaint || $teleconsultation->diagnosis || $teleconsultation->treatment_plan)
        <div class="space-y-3 mb-5">
            @if($teleconsultation->chief_complaint)
            <div><p class="text-xs text-gray-500">Motif</p><p class="text-sm text-gray-800">{{ $teleconsultation->chief_complaint }}</p></div>
            @endif
            @if($teleconsultation->diagnosis)
            <div class="bg-blue-50 rounded-lg p-3"><p class="text-xs font-medium text-blue-600 mb-1">Diagnostic</p><p class="text-sm text-blue-900">{{ $teleconsultation->diagnosis }}</p></div>
            @endif
            @if($teleconsultation->treatment_plan)
            <div><p class="text-xs text-gray-500">Plan de traitement</p><p class="text-sm text-gray-800">{{ $teleconsultation->treatment_plan }}</p></div>
            @endif
            @if($teleconsultation->notes)
            <div class="bg-amber-50 rounded-lg p-3"><p class="text-xs font-medium text-amber-700 mb-1">Notes</p><p class="text-sm text-amber-900">{{ $teleconsultation->notes }}</p></div>
            @endif
        </div>
        @endif

        {{-- Update form for in_progress --}}
        @if($teleconsultation->status === 'in_progress')
        <form method="POST" action="{{ route('medecin.teleconsultations.update', $teleconsultation) }}" class="pt-5 border-t border-gray-100 space-y-3">
            @csrf @method('PUT')
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Diagnostic</label>
                <textarea name="diagnosis" rows="2" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-sky-500 focus:outline-none">{{ old('diagnosis', $teleconsultation->diagnosis) }}</textarea>
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Plan de traitement</label>
                <textarea name="treatment_plan" rows="2" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-sky-500 focus:outline-none">{{ old('treatment_plan', $teleconsultation->treatment_plan) }}</textarea>
            </div>
            <div class="flex gap-3">
                <button type="submit" name="status" value="in_progress" class="px-4 py-2 bg-sky-600 text-white rounded-lg text-sm font-medium hover:bg-sky-700">Enregistrer</button>
                <button type="submit" name="status" value="completed" class="px-4 py-2 bg-green-600 text-white rounded-lg text-sm font-medium hover:bg-green-700">Terminer la séance</button>
            </div>
        </form>
        @endif

        @if($teleconsultation->duration_minutes)
        <p class="text-xs text-gray-400 mt-3">Durée: {{ $teleconsultation->duration_minutes }} min</p>
        @endif
    </div>

    {{-- Prescriptions --}}
    @if($teleconsultation->prescriptions->isNotEmpty())
    <div class="bg-white border border-gray-100 rounded-xl shadow-sm p-5">
        <div class="flex items-center justify-between mb-3">
            <h3 class="text-base font-semibold text-gray-900">Ordonnances</h3>
            <a href="{{ route('medecin.prescriptions.create', ['consultation_id' => $teleconsultation->id]) }}"
               class="px-3 py-1.5 bg-sky-50 text-sky-700 rounded-lg text-xs font-medium hover:bg-sky-100">+ Nouvelle</a>
        </div>
        @foreach($teleconsultation->prescriptions as $rx)
        <div class="flex items-center justify-between py-2 border-b border-gray-50 last:border-0">
            <p class="text-sm text-gray-800">{{ $rx->number }} — {{ $rx->items->count() }} médicament(s)</p>
            <a href="{{ route('medecin.prescriptions.show', $rx) }}" class="text-xs text-sky-600 hover:text-sky-800">Voir →</a>
        </div>
        @endforeach
    </div>
    @endif

    <a href="{{ route('medecin.teleconsultations.index') }}" class="inline-block text-sm text-gray-500 hover:text-gray-700">← Retour aux téléconsultations</a>
</div>
@endsection
