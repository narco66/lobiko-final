@extends('layouts.dashboard')
@section('title', 'Mon espace santé')
@section('page-title', 'Mon espace santé')
@section('content')
<div class="py-6">
    <div class="mb-6">
        <h2 class="text-xl font-semibold text-gray-900">Bonjour, {{ auth()->user()->name }}</h2>
        <p class="text-gray-500 mt-1">Bienvenue sur votre espace santé LOBIKO</p>
    </div>

    {{-- Stats --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        <a href="{{ route('patient.appointments.index') }}" class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 hover:border-sky-300 transition-all">
            <p class="text-xs text-gray-500 uppercase tracking-wide">RDV à venir</p>
            <p class="text-3xl font-bold text-sky-600 mt-1">{{ $upcomingCount }}</p>
        </a>
        <a href="{{ route('patient.prescriptions.index') }}" class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 hover:border-green-300 transition-all">
            <p class="text-xs text-gray-500 uppercase tracking-wide">Ordonnances actives</p>
            <p class="text-3xl font-bold text-green-600 mt-1">{{ $prescriptionCount }}</p>
        </a>
        <a href="{{ route('patient.lab-results.index') }}" class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 hover:border-purple-300 transition-all">
            <p class="text-xs text-gray-500 uppercase tracking-wide">Résultats labo</p>
            <p class="text-3xl font-bold text-purple-600 mt-1">{{ $labResultCount }}</p>
        </a>
        <a href="{{ route('patient.invoices.index') }}" class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 hover:border-orange-300 transition-all">
            <p class="text-xs text-gray-500 uppercase tracking-wide">Solde dû</p>
            <p class="text-2xl font-bold text-orange-600 mt-1">{{ format_currency($unpaidAmount) }}</p>
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Next appointment --}}
        <div class="lg:col-span-2">
            @if($nextAppointment)
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-6">
                <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wide mb-3">Prochain rendez-vous</h3>
                <div class="flex items-start gap-4">
                    <div class="bg-sky-100 rounded-xl p-3 text-center min-w-[56px]">
                        <p class="text-sky-700 font-bold text-xl leading-none">{{ $nextAppointment->scheduled_at->format('d') }}</p>
                        <p class="text-sky-500 text-xs">{{ $nextAppointment->scheduled_at->translatedFormat('M') }}</p>
                    </div>
                    <div class="flex-1">
                        <p class="font-semibold text-gray-900">{{ $nextAppointment->medecin->full_name }}</p>
                        <p class="text-sm text-gray-500">{{ $nextAppointment->medecin->specialty }}</p>
                        <p class="text-sm text-gray-400 mt-1">{{ $nextAppointment->scheduled_at->format('H:i') }} — {{ ucfirst($nextAppointment->type) }}</p>
                    </div>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                        {{ $nextAppointment->status === 'confirmed' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                        {{ $nextAppointment->status === 'confirmed' ? 'Confirmé' : 'En attente' }}
                    </span>
                </div>
            </div>
            @endif

            {{-- Quick actions --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <a href="{{ route('patient.appointments.create') }}" class="bg-sky-600 text-white rounded-xl p-5 hover:bg-sky-700 transition-colors flex items-center gap-3">
                    <svg class="w-6 h-6 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    <div>
                        <p class="font-semibold">Prendre un RDV</p>
                        <p class="text-sky-200 text-xs mt-0.5">Consultation ou téléconsultation</p>
                    </div>
                </a>
                <a href="{{ route('patient.medecins.index') }}" class="bg-white border border-gray-200 rounded-xl p-5 hover:border-sky-300 transition-colors flex items-center gap-3">
                    <svg class="w-6 h-6 text-gray-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    <div>
                        <p class="font-semibold text-gray-900">Trouver un médecin</p>
                        <p class="text-gray-400 text-xs mt-0.5">Chercher par spécialité ou ville</p>
                    </div>
                </a>
            </div>
        </div>

        {{-- Links --}}
        <div class="space-y-3">
            @foreach([
                ['route' => 'patient.prescriptions.index', 'label' => 'Mes ordonnances',   'color' => 'green'],
                ['route' => 'patient.lab-results.index',   'label' => 'Résultats de labo',  'color' => 'purple'],
                ['route' => 'patient.invoices.index',       'label' => 'Mes factures',        'color' => 'orange'],
                ['route' => 'patient.consultations.index',  'label' => 'Mes consultations',   'color' => 'blue'],
                ['route' => 'patient.wallet.index',         'label' => 'Mon portefeuille',    'color' => 'gray'],
            ] as $item)
            <a href="{{ route($item['route']) }}" class="bg-white rounded-xl border border-gray-100 p-4 hover:border-{{ $item['color'] }}-300 hover:shadow-sm transition-all flex items-center justify-between">
                <span class="text-sm font-medium text-gray-700">{{ $item['label'] }}</span>
                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
            @endforeach
        </div>
    </div>
</div>
@endsection
