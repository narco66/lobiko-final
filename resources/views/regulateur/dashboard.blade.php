@extends('layouts.dashboard')
@section('title', 'Régulation santé')
@section('page-title', 'Tableau de bord — Régulateur Santé')
@section('content')
<div class="py-6 space-y-6">
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <a href="{{ route('regulateur.medecins.index') }}" class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 hover:border-sky-200 hover:shadow-md transition-all">
            <p class="text-sm text-gray-500">Médecins approuvés</p>
            <p class="text-3xl font-bold text-green-600 mt-2">{{ $stats['medecins_approved'] }}</p>
        </a>
        <a href="{{ route('regulateur.medecins.index', ['status'=>'pending']) }}" class="bg-white rounded-xl shadow-sm border border-amber-100 p-5 hover:shadow-md transition-all">
            <p class="text-sm text-amber-700">Médecins en attente</p>
            <p class="text-3xl font-bold text-amber-700 mt-2">{{ $stats['medecins_pending'] }}</p>
        </a>
        <a href="{{ route('regulateur.structures.index') }}" class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 hover:border-sky-200 hover:shadow-md transition-all">
            <p class="text-sm text-gray-500">Structures approuvées</p>
            <p class="text-3xl font-bold text-sky-600 mt-2">{{ $stats['structures_approved'] }}</p>
        </a>
        <a href="{{ route('regulateur.stats.index') }}" class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 hover:border-sky-200 hover:shadow-md transition-all">
            <p class="text-sm text-gray-500">Consultations ce mois</p>
            <p class="text-3xl font-bold text-violet-600 mt-2">{{ $stats['consultations_month'] }}</p>
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-xl border border-amber-100 shadow-sm p-5">
            <h2 class="text-base font-semibold text-gray-900 mb-4">Médecins en attente d'approbation</h2>
            <div class="space-y-3">
                @forelse($pendingMedecins as $medecin)
                <div class="flex items-center justify-between gap-3">
                    <div>
                        <p class="text-sm font-medium text-gray-900">{{ $medecin->full_name }}</p>
                        <p class="text-xs text-gray-400">{{ $medecin->specialty }} — {{ $medecin->city }}</p>
                    </div>
                    <a href="{{ route('regulateur.medecins.index', ['status'=>'pending']) }}" class="px-3 py-1 text-xs bg-amber-50 text-amber-700 rounded-lg hover:bg-amber-100 shrink-0">Voir</a>
                </div>
                @empty
                <p class="text-sm text-gray-400">Aucun médecin en attente.</p>
                @endforelse
            </div>
        </div>

        <div class="bg-white rounded-xl border border-sky-100 shadow-sm p-5">
            <h2 class="text-base font-semibold text-gray-900 mb-4">Structures en attente d'approbation</h2>
            <div class="space-y-3">
                @forelse($pendingStructures as $structure)
                <div class="flex items-center justify-between gap-3">
                    <div>
                        <p class="text-sm font-medium text-gray-900">{{ $structure->name }}</p>
                        <p class="text-xs text-gray-400">{{ $structure->type }} — {{ $structure->city }}</p>
                    </div>
                    <a href="{{ route('regulateur.structures.index', ['status'=>'pending']) }}" class="px-3 py-1 text-xs bg-sky-50 text-sky-700 rounded-lg hover:bg-sky-100 shrink-0">Voir</a>
                </div>
                @empty
                <p class="text-sm text-gray-400">Aucune structure en attente.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
