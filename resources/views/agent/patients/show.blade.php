@extends('layouts.dashboard')
@section('title', 'Patient')
@section('page-title', 'Profil du patient')
@section('content')
<div class="py-6 space-y-6 max-w-3xl">

    @php
        $sc = ['active'=>'green','suspended'=>'red','inactive'=>'gray'];
        $sl = ['active'=>'Actif','suspended'=>'Suspendu','inactive'=>'Inactif'];
        $c  = $sc[$patient->status] ?? 'gray';
    @endphp

    <div class="bg-white border border-gray-100 rounded-xl shadow-sm p-6">
        <div class="flex items-start gap-5 mb-5">
            <div class="w-14 h-14 rounded-full bg-green-100 flex items-center justify-center text-xl font-bold text-green-700 shrink-0">
                {{ strtoupper(substr($patient->first_name, 0, 1)) }}{{ strtoupper(substr($patient->last_name, 0, 1)) }}
            </div>
            <div class="flex-1">
                <h2 class="text-xl font-semibold text-gray-900">{{ $patient->full_name }}</h2>
                @if($patient->user)
                <p class="text-sm text-gray-500 mt-0.5">{{ $patient->user->email }}</p>
                @endif
            </div>
            <span class="inline-flex px-3 py-1 rounded-full text-sm font-medium bg-{{ $c }}-100 text-{{ $c }}-800 shrink-0">
                {{ $sl[$patient->status] ?? $patient->status }}
            </span>
        </div>

        <dl class="grid grid-cols-2 gap-x-6 gap-y-4 text-sm">
            @if($patient->phone)
            <div>
                <dt class="text-gray-400 text-xs uppercase font-medium">Téléphone</dt>
                <dd class="text-gray-700 mt-0.5">{{ $patient->phone }}</dd>
            </div>
            @endif
            @if($patient->birth_date)
            <div>
                <dt class="text-gray-400 text-xs uppercase font-medium">Date de naissance</dt>
                <dd class="text-gray-700 mt-0.5">{{ $patient->birth_date->format('d/m/Y') }}</dd>
            </div>
            @endif
            @if($patient->gender)
            <div>
                <dt class="text-gray-400 text-xs uppercase font-medium">Genre</dt>
                <dd class="text-gray-700 mt-0.5">{{ $patient->gender === 'M' ? 'Masculin' : 'Féminin' }}</dd>
            </div>
            @endif
            @if($patient->blood_group)
            <div>
                <dt class="text-gray-400 text-xs uppercase font-medium">Groupe sanguin</dt>
                <dd class="text-gray-700 mt-0.5">{{ $patient->blood_group }}</dd>
            </div>
            @endif
            @if($patient->city)
            <div>
                <dt class="text-gray-400 text-xs uppercase font-medium">Ville</dt>
                <dd class="text-gray-700 mt-0.5">{{ $patient->city }}</dd>
            </div>
            @endif
            @if($patient->insurance_number)
            <div>
                <dt class="text-gray-400 text-xs uppercase font-medium">N° assurance</dt>
                <dd class="text-gray-700 font-mono mt-0.5">{{ $patient->insurance_number }}</dd>
            </div>
            @endif
        </dl>

        @if($patient->allergies && count($patient->allergies))
        <div class="mt-5 pt-5 border-t border-gray-100">
            <p class="text-xs text-gray-400 uppercase font-medium mb-2">Allergies</p>
            <div class="flex flex-wrap gap-2">
                @foreach($patient->allergies as $allergy)
                <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-medium bg-red-100 text-red-700">{{ $allergy }}</span>
                @endforeach
            </div>
        </div>
        @endif
    </div>

    <div class="flex items-center gap-4">
        <a href="{{ route('agent.patients.index') }}" class="text-sm text-gray-500 hover:text-gray-700">← Retour</a>
        <a href="{{ route('agent.appointments.create', ['patient_id' => $patient->id]) }}"
           class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700 ml-auto">
            Prendre un RDV
        </a>
    </div>
</div>
@endsection
