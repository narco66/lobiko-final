@extends('layouts.dashboard')
@section('title', 'Médecin')
@section('page-title', 'Profil du médecin')
@section('content')
<div class="py-6 space-y-6 max-w-3xl">

    @php
        $sc = ['active'=>'green','pending'=>'amber','suspended'=>'red','inactive'=>'gray'];
        $sl = ['active'=>'Actif','pending'=>'En attente','suspended'=>'Suspendu','inactive'=>'Inactif'];
        $c  = $sc[$medecin->status] ?? 'gray';
    @endphp

    <div class="bg-white border border-gray-100 rounded-xl shadow-sm p-6">
        <div class="flex items-start gap-5 mb-5">
            <div class="w-16 h-16 rounded-full bg-blue-100 flex items-center justify-center text-2xl font-bold text-blue-700 shrink-0">
                {{ strtoupper(substr($medecin->first_name, 0, 1)) }}{{ strtoupper(substr($medecin->last_name, 0, 1)) }}
            </div>
            <div class="flex-1">
                <h2 class="text-xl font-semibold text-gray-900">{{ $medecin->full_name }}</h2>
                <p class="text-sm text-gray-500 mt-0.5">{{ $medecin->specialty }}</p>
                @if($medecin->license_number)
                <p class="text-xs text-gray-400 font-mono mt-1">N° ordre : {{ $medecin->license_number }}</p>
                @endif
            </div>
            <span class="inline-flex px-3 py-1 rounded-full text-sm font-medium bg-{{ $c }}-100 text-{{ $c }}-800 shrink-0">
                {{ $sl[$medecin->status] ?? $medecin->status }}
            </span>
        </div>

        <dl class="grid grid-cols-2 gap-x-6 gap-y-4 text-sm">
            @if($medecin->phone)
            <div>
                <dt class="text-gray-400 text-xs uppercase font-medium">Téléphone</dt>
                <dd class="text-gray-700 mt-0.5">{{ $medecin->phone }}</dd>
            </div>
            @endif
            <div>
                <dt class="text-gray-400 text-xs uppercase font-medium">Email</dt>
                <dd class="text-gray-700 mt-0.5">{{ $medecin->user?->email ?? '—' }}</dd>
            </div>
            <div>
                <dt class="text-gray-400 text-xs uppercase font-medium">Consultation</dt>
                <dd class="text-gray-700 mt-0.5">{{ format_currency($medecin->consultation_fee ?? 0) }}</dd>
            </div>
            <div>
                <dt class="text-gray-400 text-xs uppercase font-medium">Téléconsultation</dt>
                <dd class="text-gray-700 mt-0.5">{{ format_currency($medecin->teleconsultation_fee ?? 0) }}</dd>
            </div>
            <div>
                <dt class="text-gray-400 text-xs uppercase font-medium">Disponible</dt>
                <dd class="mt-0.5">
                    @if($medecin->is_available)
                        <span class="text-green-600 font-medium">Oui</span>
                    @else
                        <span class="text-gray-500">Non</span>
                    @endif
                </dd>
            </div>
            @if($medecin->city)
            <div>
                <dt class="text-gray-400 text-xs uppercase font-medium">Ville</dt>
                <dd class="text-gray-700 mt-0.5">{{ $medecin->city }}</dd>
            </div>
            @endif
        </dl>

        @if($medecin->bio)
        <div class="mt-5 pt-5 border-t border-gray-100">
            <p class="text-xs text-gray-400 uppercase font-medium mb-2">Biographie</p>
            <p class="text-sm text-gray-700 leading-relaxed">{{ $medecin->bio }}</p>
        </div>
        @endif
    </div>

    {{-- Stats --}}
    <div class="grid grid-cols-3 gap-4">
        <div class="bg-white border border-gray-100 rounded-xl shadow-sm p-4 text-center">
            <p class="text-2xl font-bold text-blue-700">{{ $stats['total_appointments'] }}</p>
            <p class="text-xs text-gray-500 mt-1">Total RDV</p>
        </div>
        <div class="bg-white border border-gray-100 rounded-xl shadow-sm p-4 text-center">
            <p class="text-2xl font-bold text-green-600">{{ $stats['this_month'] }}</p>
            <p class="text-xs text-gray-500 mt-1">Ce mois</p>
        </div>
        <div class="bg-white border border-gray-100 rounded-xl shadow-sm p-4 text-center">
            <p class="text-2xl font-bold text-purple-600">{{ $stats['consultations'] }}</p>
            <p class="text-xs text-gray-500 mt-1">Consultations</p>
        </div>
    </div>

    {{-- Recent appointments --}}
    @if($medecin->appointments->isNotEmpty())
    <div class="bg-white border border-gray-100 rounded-xl shadow-sm p-5">
        <h3 class="text-base font-semibold text-gray-900 mb-3">Derniers rendez-vous</h3>
        <div class="space-y-2">
            @foreach($medecin->appointments as $appt)
            @php
                $asc = ['pending'=>'amber','confirmed'=>'blue','completed'=>'green','cancelled'=>'red','no_show'=>'gray'];
                $asl = ['pending'=>'En attente','confirmed'=>'Confirmé','completed'=>'Terminé','cancelled'=>'Annulé','no_show'=>'Non présenté'];
                $ac  = $asc[$appt->status] ?? 'gray';
            @endphp
            <div class="flex items-center justify-between gap-3 py-2 border-b border-gray-50 last:border-0">
                <div>
                    <p class="text-sm text-gray-800">{{ $appt->patient?->full_name ?? '—' }}</p>
                    <p class="text-xs text-gray-400">{{ $appt->scheduled_at?->format('d/m/Y H:i') ?? '—' }}</p>
                </div>
                <span class="inline-flex px-2 py-0.5 rounded-full text-xs bg-{{ $ac }}-100 text-{{ $ac }}-700">
                    {{ $asl[$appt->status] ?? $appt->status }}
                </span>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    <div class="flex items-center gap-4">
        <a href="{{ route('structure.medecins.index') }}" class="text-sm text-gray-500 hover:text-gray-700">← Retour</a>
    </div>
</div>
@endsection
