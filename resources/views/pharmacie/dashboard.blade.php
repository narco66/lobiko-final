@extends('layouts.dashboard')
@section('title', 'Pharmacie')
@section('page-title', 'Tableau de bord — Pharmacie')
@section('content')
<div class="py-6">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        <a href="{{ route('pharmacie.prescriptions.index') }}" class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 hover:border-sky-200 hover:shadow-md transition-all">
            <p class="text-sm text-gray-500">Ordonnances reçues</p>
            <p class="text-3xl font-bold text-gray-900 mt-1">0</p>
        </a>
        <a href="{{ route('pharmacie.dispensations.index') }}" class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 hover:border-sky-200 hover:shadow-md transition-all">
            <p class="text-sm text-gray-500">Dispensations ce mois</p>
            <p class="text-3xl font-bold text-gray-900 mt-1">0</p>
        </a>
        <a href="{{ route('pharmacie.payouts.index') }}" class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 hover:border-sky-200 hover:shadow-md transition-all">
            <p class="text-sm text-gray-500">Revenus du mois</p>
            <p class="text-3xl font-bold text-gray-900 mt-1">0 FCFA</p>
        </a>
    </div>
</div>
@endsection
