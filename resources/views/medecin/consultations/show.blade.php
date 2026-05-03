@extends('layouts.dashboard')
@section('title', 'Consultation')
@section('page-title', 'Consultation')
@section('content')
<div class="py-6 space-y-6 max-w-3xl">
    @if(session('success'))
        <div class="p-3 bg-green-50 border border-green-200 text-green-700 rounded-lg text-sm">{{ session('success') }}</div>
    @endif

    @php
        $sc = ['in_progress'=>'amber','completed'=>'green'];
        $sl = ['in_progress'=>'En cours','completed'=>'Terminée'];
        $c  = $sc[$consultation->status] ?? 'gray';
    @endphp

    {{-- Header --}}
    <div class="bg-white border border-gray-100 rounded-xl shadow-sm p-6">
        <div class="flex items-start justify-between gap-4 mb-4">
            <div>
                <h2 class="text-lg font-semibold text-gray-900">
                    Consultation — {{ $consultation->patient->full_name }}
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    {{ $consultation->started_at?->translatedFormat('d M Y à H:i') }}
                    @if($consultation->ended_at)
                        — terminée à {{ $consultation->ended_at->format('H:i') }}
                    @endif
                </p>
            </div>
            <span class="inline-flex px-3 py-1 rounded-full text-sm font-medium bg-{{ $c }}-100 text-{{ $c }}-800 shrink-0">
                {{ $sl[$consultation->status] ?? $consultation->status }}
            </span>
        </div>

        {{-- Vitals --}}
        @if($consultation->weight || $consultation->height || $consultation->blood_pressure || $consultation->temperature || $consultation->pulse)
        <div class="grid grid-cols-2 sm:grid-cols-5 gap-3 mb-5">
            @if($consultation->weight)
            <div class="bg-gray-50 rounded-lg p-3 text-center">
                <p class="text-xs text-gray-500">Poids</p>
                <p class="font-semibold text-gray-900 mt-0.5">{{ $consultation->weight }} <span class="text-xs font-normal">kg</span></p>
            </div>
            @endif
            @if($consultation->height)
            <div class="bg-gray-50 rounded-lg p-3 text-center">
                <p class="text-xs text-gray-500">Taille</p>
                <p class="font-semibold text-gray-900 mt-0.5">{{ $consultation->height }} <span class="text-xs font-normal">cm</span></p>
            </div>
            @endif
            @if($consultation->blood_pressure)
            <div class="bg-gray-50 rounded-lg p-3 text-center">
                <p class="text-xs text-gray-500">Tension</p>
                <p class="font-semibold text-gray-900 mt-0.5">{{ $consultation->blood_pressure }}</p>
            </div>
            @endif
            @if($consultation->temperature)
            <div class="bg-gray-50 rounded-lg p-3 text-center">
                <p class="text-xs text-gray-500">Température</p>
                <p class="font-semibold text-gray-900 mt-0.5">{{ $consultation->temperature / 10 }} <span class="text-xs font-normal">°C</span></p>
            </div>
            @endif
            @if($consultation->pulse)
            <div class="bg-gray-50 rounded-lg p-3 text-center">
                <p class="text-xs text-gray-500">Pouls</p>
                <p class="font-semibold text-gray-900 mt-0.5">{{ $consultation->pulse }} <span class="text-xs font-normal">bpm</span></p>
            </div>
            @endif
        </div>
        @endif

        {{-- Clinical fields --}}
        <div class="space-y-4">
            @if($consultation->chief_complaint)
            <div>
                <p class="text-xs font-medium text-gray-500 uppercase tracking-wide mb-1">Motif de consultation</p>
                <p class="text-sm text-gray-800">{{ $consultation->chief_complaint }}</p>
            </div>
            @endif
            @if($consultation->history)
            <div>
                <p class="text-xs font-medium text-gray-500 uppercase tracking-wide mb-1">Antécédents / Anamnèse</p>
                <p class="text-sm text-gray-800 whitespace-pre-wrap">{{ $consultation->history }}</p>
            </div>
            @endif
            @if($consultation->examination)
            <div>
                <p class="text-xs font-medium text-gray-500 uppercase tracking-wide mb-1">Examen clinique</p>
                <p class="text-sm text-gray-800 whitespace-pre-wrap">{{ $consultation->examination }}</p>
            </div>
            @endif
            @if($consultation->diagnosis)
            <div class="bg-blue-50 rounded-lg p-4">
                <p class="text-xs font-medium text-blue-600 mb-1">Diagnostic</p>
                <p class="text-sm font-medium text-blue-900">{{ $consultation->diagnosis }}</p>
            </div>
            @endif
            @if($consultation->treatment_plan)
            <div>
                <p class="text-xs font-medium text-gray-500 uppercase tracking-wide mb-1">Plan de traitement</p>
                <p class="text-sm text-gray-800 whitespace-pre-wrap">{{ $consultation->treatment_plan }}</p>
            </div>
            @endif
            @if($consultation->notes)
            <div class="bg-amber-50 rounded-lg p-4">
                <p class="text-xs font-medium text-amber-700 mb-1">Notes</p>
                <p class="text-sm text-amber-900">{{ $consultation->notes }}</p>
            </div>
            @endif
        </div>

        {{-- Update status form --}}
        @if($consultation->status === 'in_progress')
        <div class="mt-5 pt-5 border-t border-gray-100">
            <form method="POST" action="{{ route('medecin.consultations.update', $consultation) }}" class="space-y-3">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-1 gap-3">
                    <div>
                        <label class="block text-xs font-medium text-gray-600 mb-1">Diagnostic</label>
                        <textarea name="diagnosis" rows="2" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-sky-500 focus:outline-none">{{ old('diagnosis', $consultation->diagnosis) }}</textarea>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-600 mb-1">Plan de traitement</label>
                        <textarea name="treatment_plan" rows="2" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-sky-500 focus:outline-none">{{ old('treatment_plan', $consultation->treatment_plan) }}</textarea>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-600 mb-1">Notes</label>
                        <textarea name="notes" rows="2" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-sky-500 focus:outline-none">{{ old('notes', $consultation->notes) }}</textarea>
                    </div>
                </div>
                <div class="flex gap-3">
                    <button type="submit" name="status" value="in_progress" class="px-4 py-2 bg-sky-600 text-white rounded-lg text-sm font-medium hover:bg-sky-700">
                        Enregistrer
                    </button>
                    <button type="submit" name="status" value="completed" class="px-4 py-2 bg-green-600 text-white rounded-lg text-sm font-medium hover:bg-green-700">
                        Terminer la consultation
                    </button>
                </div>
            </form>
        </div>
        @endif
    </div>

    {{-- Prescriptions liées --}}
    @if($consultation->prescriptions->isNotEmpty())
    <div class="bg-white border border-gray-100 rounded-xl shadow-sm p-5">
        <div class="flex items-center justify-between mb-3">
            <h3 class="text-base font-semibold text-gray-900">Ordonnances</h3>
            <a href="{{ route('medecin.prescriptions.create', ['consultation_id' => $consultation->id]) }}"
               class="px-3 py-1.5 bg-sky-50 text-sky-700 rounded-lg text-xs font-medium hover:bg-sky-100">
                + Nouvelle ordonnance
            </a>
        </div>
        <div class="space-y-2">
            @foreach($consultation->prescriptions as $rx)
            <div class="flex items-center justify-between py-2 border-b border-gray-50 last:border-0">
                <div>
                    <p class="text-sm font-medium text-gray-800">{{ $rx->number }}</p>
                    <p class="text-xs text-gray-500">{{ $rx->items->count() }} médicament(s)</p>
                </div>
                <a href="{{ route('medecin.prescriptions.show', $rx) }}" class="text-xs text-sky-600 hover:text-sky-800">Voir →</a>
            </div>
            @endforeach
        </div>
    </div>
    @else
    <div class="flex justify-end">
        <a href="{{ route('medecin.prescriptions.create', ['consultation_id' => $consultation->id]) }}"
           class="px-4 py-2 bg-sky-600 text-white rounded-lg text-sm font-medium hover:bg-sky-700">
            + Créer une ordonnance
        </a>
    </div>
    @endif

    {{-- Analyses liées --}}
    @if($consultation->labOrders->isNotEmpty())
    <div class="bg-white border border-gray-100 rounded-xl shadow-sm p-5">
        <h3 class="text-base font-semibold text-gray-900 mb-3">Analyses demandées</h3>
        <div class="space-y-2">
            @foreach($consultation->labOrders as $order)
            <div class="flex items-center justify-between py-2 border-b border-gray-50 last:border-0">
                <div>
                    <p class="text-sm font-medium text-gray-800">{{ $order->test_types ?? 'Analyses' }}</p>
                    <p class="text-xs text-gray-500">{{ $order->results->count() }} résultat(s)</p>
                </div>
                <span class="text-xs text-gray-400">{{ $order->created_at->format('d/m/Y') }}</span>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    <a href="{{ route('medecin.consultations.index') }}" class="inline-block text-sm text-gray-500 hover:text-gray-700">← Retour aux consultations</a>
</div>
@endsection
