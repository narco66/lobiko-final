@extends('layouts.dashboard')
@section('title', 'Dossier patient')
@section('page-title', 'Dossier patient')
@section('content')
<div class="py-6 space-y-6 max-w-3xl">

    {{-- Patient header --}}
    <div class="bg-white border border-gray-100 rounded-xl shadow-sm p-6">
        <div class="flex items-center gap-4">
            <div class="w-14 h-14 rounded-full bg-sky-100 flex items-center justify-center text-sky-700 font-bold text-xl shrink-0">
                {{ strtoupper(substr($patient->first_name, 0, 1) . substr($patient->last_name, 0, 1)) }}
            </div>
            <div>
                <h2 class="text-lg font-semibold text-gray-900">{{ $patient->full_name }}</h2>
                <p class="text-sm text-gray-500">
                    @if($patient->date_of_birth)
                        {{ $patient->date_of_birth->age }} ans —
                    @endif
                    {{ ucfirst($patient->gender ?? '—') }}
                    @if($patient->blood_type)
                        — Groupe {{ $patient->blood_type }}
                    @endif
                </p>
                @if($patient->city)
                    <p class="text-xs text-gray-400 mt-0.5">{{ $patient->city }}</p>
                @endif
            </div>
        </div>

        @if($patient->allergies || $patient->chronic_conditions)
        <div class="mt-4 grid grid-cols-1 sm:grid-cols-2 gap-3">
            @if($patient->allergies)
            <div class="bg-red-50 rounded-lg p-3">
                <p class="text-xs font-medium text-red-600 mb-1">Allergies</p>
                <p class="text-sm text-red-800">{{ $patient->allergies }}</p>
            </div>
            @endif
            @if($patient->chronic_conditions)
            <div class="bg-amber-50 rounded-lg p-3">
                <p class="text-xs font-medium text-amber-700 mb-1">Maladies chroniques</p>
                <p class="text-sm text-amber-800">{{ $patient->chronic_conditions }}</p>
            </div>
            @endif
        </div>
        @endif
    </div>

    {{-- Recent appointments --}}
    <div class="bg-white border border-gray-100 rounded-xl shadow-sm p-5">
        <div class="flex items-center justify-between mb-3">
            <h3 class="text-base font-semibold text-gray-900">Rendez-vous récents</h3>
            <span class="text-xs text-gray-400">10 derniers</span>
        </div>
        @if($patient->appointments->isEmpty())
            <p class="text-sm text-gray-400 text-center py-4">Aucun rendez-vous.</p>
        @else
        <div class="space-y-1">
            @foreach($patient->appointments as $appt)
            @php
                $ac = ['pending'=>'amber','confirmed'=>'green','completed'=>'sky','cancelled'=>'red','no_show'=>'gray'];
                $al = ['pending'=>'En attente','confirmed'=>'Confirmé','completed'=>'Terminé','cancelled'=>'Annulé','no_show'=>'Absent'];
                $acolor = $ac[$appt->status] ?? 'gray';
            @endphp
            <div class="flex items-center justify-between py-2 border-b border-gray-50 last:border-0">
                <div>
                    <p class="text-sm text-gray-800">{{ $appt->scheduled_at?->translatedFormat('d M Y') }}</p>
                    <p class="text-xs text-gray-500">{{ $appt->scheduled_at?->format('H:i') }} — {{ $appt->type === 'teleconsultation' ? 'Téléconsultation' : 'Cabinet' }}</p>
                </div>
                <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium bg-{{ $acolor }}-100 text-{{ $acolor }}-800">
                    {{ $al[$appt->status] ?? $appt->status }}
                </span>
            </div>
            @endforeach
        </div>
        @endif
    </div>

    {{-- Recent prescriptions --}}
    <div class="bg-white border border-gray-100 rounded-xl shadow-sm p-5">
        <div class="flex items-center justify-between mb-3">
            <h3 class="text-base font-semibold text-gray-900">Ordonnances récentes</h3>
            <a href="{{ route('medecin.prescriptions.create', ['patient_id' => $patient->id]) }}"
               class="px-3 py-1.5 bg-sky-50 text-sky-700 rounded-lg text-xs font-medium hover:bg-sky-100">
                + Nouvelle
            </a>
        </div>
        @if($patient->prescriptions->isEmpty())
            <p class="text-sm text-gray-400 text-center py-4">Aucune ordonnance.</p>
        @else
        <div class="space-y-1">
            @foreach($patient->prescriptions as $rx)
            @php
                $rc = ['active'=>'green','dispensed'=>'sky','expired'=>'gray','cancelled'=>'red'];
                $rcolor = $rc[$rx->status] ?? 'gray';
            @endphp
            <div class="flex items-center justify-between py-2 border-b border-gray-50 last:border-0">
                <div>
                    <p class="text-sm font-medium text-gray-800">{{ $rx->number }}</p>
                    <p class="text-xs text-gray-500">
                        {{ $rx->items->count() }} médicament(s) —
                        {{ $rx->created_at->format('d/m/Y') }}
                    </p>
                </div>
                <div class="flex items-center gap-2">
                    <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium bg-{{ $rcolor }}-100 text-{{ $rcolor }}-800">
                        {{ ['active'=>'Active','dispensed'=>'Dispensée','expired'=>'Expirée','cancelled'=>'Annulée'][$rx->status] ?? $rx->status }}
                    </span>
                    <a href="{{ route('medecin.prescriptions.show', $rx) }}" class="text-xs text-sky-600 hover:text-sky-800">Voir</a>
                </div>
            </div>
            @endforeach
        </div>
        @endif
    </div>

    {{-- Recent lab orders --}}
    <div class="bg-white border border-gray-100 rounded-xl shadow-sm p-5">
        <h3 class="text-base font-semibold text-gray-900 mb-3">Analyses récentes</h3>
        @if($patient->labOrders->isEmpty())
            <p class="text-sm text-gray-400 text-center py-4">Aucune analyse.</p>
        @else
        <div class="space-y-1">
            @foreach($patient->labOrders as $order)
            @php
                $lc = ['pending'=>'amber','accepted'=>'sky','in_progress'=>'violet','completed'=>'green'];
                $lcolor = $lc[$order->status] ?? 'gray';
            @endphp
            <div class="flex items-center justify-between py-2 border-b border-gray-50 last:border-0">
                <div>
                    <p class="text-sm text-gray-800">{{ $order->test_types ?? 'Analyses' }}</p>
                    <p class="text-xs text-gray-500">
                        {{ $order->results->count() }} résultat(s) —
                        {{ $order->created_at->format('d/m/Y') }}
                    </p>
                </div>
                <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium bg-{{ $lcolor }}-100 text-{{ $lcolor }}-800">
                    {{ ['pending'=>'En attente','accepted'=>'Accepté','in_progress'=>'En cours','completed'=>'Disponible'][$order->status] ?? $order->status }}
                </span>
            </div>
            @endforeach
        </div>
        @endif
    </div>

    <a href="{{ route('medecin.patients.index') }}" class="inline-block text-sm text-gray-500 hover:text-gray-700">← Retour aux patients</a>
</div>
@endsection
