@extends('layouts.dashboard')
@section('title', 'Consultation')
@section('page-title', 'Détail de la consultation')
@section('content')
<div class="py-6 space-y-6 max-w-3xl">

    @php
        $sc = ['pending'=>'amber','in_progress'=>'blue','completed'=>'green','cancelled'=>'red'];
        $sl = ['pending'=>'En attente','in_progress'=>'En cours','completed'=>'Terminée','cancelled'=>'Annulée'];
        $c  = $sc[$consultation->status] ?? 'gray';
    @endphp

    {{-- Header --}}
    <div class="bg-white border border-gray-100 rounded-xl shadow-sm p-6">
        <div class="flex items-start justify-between gap-4 mb-5">
            <div>
                <h2 class="text-lg font-semibold text-gray-900">Consultation médicale</h2>
                @if($consultation->medecin)
                <p class="text-sm text-gray-500 mt-0.5">
                    Médecin : <span class="font-medium text-gray-700">{{ $consultation->medecin->full_name }}</span>
                    @if($consultation->medecin->specialty)
                        — {{ $consultation->medecin->specialty }}
                    @endif
                </p>
                @endif
                <p class="text-sm text-gray-500 mt-0.5">
                    {{ $consultation->created_at->translatedFormat('d M Y') }}
                </p>
            </div>
            <span class="inline-flex px-3 py-1 rounded-full text-sm font-medium bg-{{ $c }}-100 text-{{ $c }}-800 shrink-0">
                {{ $sl[$consultation->status] ?? $consultation->status }}
            </span>
        </div>

        {{-- Vitals --}}
        @php
            $vitals = array_filter([
                'Poids'          => $consultation->weight ? $consultation->weight.' kg' : null,
                'Taille'         => $consultation->height ? $consultation->height.' cm' : null,
                'Pression arté.' => $consultation->blood_pressure ?? null,
                'Température'    => $consultation->temperature ? ($consultation->temperature/10).' °C' : null,
                'Pouls'          => $consultation->pulse ? $consultation->pulse.' bpm' : null,
            ]);
        @endphp

        @if(count($vitals))
        <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 mb-5">
            @foreach($vitals as $label => $value)
            <div class="bg-gray-50 rounded-lg p-3 text-center">
                <p class="text-xs text-gray-400">{{ $label }}</p>
                <p class="font-semibold text-gray-800 mt-0.5">{{ $value }}</p>
            </div>
            @endforeach
        </div>
        @endif

        {{-- Clinical fields --}}
        @if($consultation->chief_complaint)
        <div class="mb-4">
            <p class="text-xs font-medium text-gray-500 uppercase mb-1">Motif principal</p>
            <p class="text-sm text-gray-800">{{ $consultation->chief_complaint }}</p>
        </div>
        @endif

        @if($consultation->history)
        <div class="mb-4">
            <p class="text-xs font-medium text-gray-500 uppercase mb-1">Anamnèse</p>
            <p class="text-sm text-gray-800">{{ $consultation->history }}</p>
        </div>
        @endif

        @if($consultation->examination)
        <div class="mb-4">
            <p class="text-xs font-medium text-gray-500 uppercase mb-1">Examen clinique</p>
            <p class="text-sm text-gray-800">{{ $consultation->examination }}</p>
        </div>
        @endif

        @if($consultation->diagnosis)
        <div class="mb-4 bg-blue-50 rounded-lg p-4">
            <p class="text-xs font-medium text-blue-700 uppercase mb-1">Diagnostic</p>
            <p class="text-sm text-blue-900 font-medium">{{ $consultation->diagnosis }}</p>
        </div>
        @endif

        @if($consultation->treatment_plan)
        <div class="mb-4">
            <p class="text-xs font-medium text-gray-500 uppercase mb-1">Plan de traitement</p>
            <p class="text-sm text-gray-800">{{ $consultation->treatment_plan }}</p>
        </div>
        @endif

        @if($consultation->notes)
        <div class="bg-amber-50 rounded-lg p-4">
            <p class="text-xs font-medium text-amber-700 mb-1">Notes</p>
            <p class="text-sm text-amber-900">{{ $consultation->notes }}</p>
        </div>
        @endif
    </div>

    {{-- Prescriptions --}}
    @if($consultation->prescriptions->isNotEmpty())
    <div class="bg-white border border-gray-100 rounded-xl shadow-sm p-5">
        <h3 class="text-base font-semibold text-gray-900 mb-3">Ordonnances ({{ $consultation->prescriptions->count() }})</h3>
        @foreach($consultation->prescriptions as $pres)
        @php
            $psc = ['active'=>'green','dispensed'=>'sky','expired'=>'gray','cancelled'=>'red'];
            $pc  = $psc[$pres->status] ?? 'gray';
        @endphp
        <div class="flex items-center justify-between gap-3 py-2 border-b border-gray-50 last:border-0">
            <div>
                <p class="text-sm font-mono text-gray-700">{{ $pres->number }}</p>
                <p class="text-xs text-gray-400 mt-0.5">{{ $pres->items->count() }} médicament(s)</p>
            </div>
            <div class="flex items-center gap-3 shrink-0">
                <span class="inline-flex px-2 py-0.5 rounded-full text-xs bg-{{ $pc }}-100 text-{{ $pc }}-700">
                    {{ $pres->status }}
                </span>
                <a href="{{ route('patient.prescriptions.show', $pres) }}"
                   class="text-xs text-blue-600 hover:underline">Voir →</a>
            </div>
        </div>
        @endforeach
    </div>
    @endif

    {{-- Lab orders --}}
    @if($consultation->labOrders->isNotEmpty())
    <div class="bg-white border border-gray-100 rounded-xl shadow-sm p-5">
        <h3 class="text-base font-semibold text-gray-900 mb-3">Analyses prescrites ({{ $consultation->labOrders->count() }})</h3>
        @foreach($consultation->labOrders as $order)
        @php
            $lsc = ['pending'=>'amber','in_progress'=>'blue','completed'=>'green'];
            $lc  = $lsc[$order->status] ?? 'gray';
        @endphp
        <div class="flex items-center justify-between gap-3 py-2 border-b border-gray-50 last:border-0">
            <div>
                <p class="text-sm font-mono text-gray-700">{{ $order->number }}</p>
                <p class="text-xs text-gray-400 mt-0.5">{{ $order->priority }}</p>
            </div>
            <span class="inline-flex px-2 py-0.5 rounded-full text-xs bg-{{ $lc }}-100 text-{{ $lc }}-700">
                {{ $order->status }}
            </span>
        </div>
        @endforeach
    </div>
    @endif

    <div class="flex items-center gap-4">
        <a href="{{ route('patient.consultations.index') }}" class="text-sm text-gray-500 hover:text-gray-700">← Retour</a>
    </div>
</div>
@endsection
