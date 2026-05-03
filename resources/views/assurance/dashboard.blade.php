@extends('layouts.dashboard')
@section('title', 'Assurance')
@section('page-title', 'Tableau de bord — Assurance')
@section('content')
<div class="py-6">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        <a href="{{ route('assurance.members.index') }}" class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 hover:border-sky-200 hover:shadow-md transition-all">
            <p class="text-sm text-gray-500">Assurés actifs</p>
            <p class="text-3xl font-bold text-gray-900 mt-1">0</p>
        </a>
        <a href="{{ route('assurance.claims.index') }}" class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 hover:border-sky-200 hover:shadow-md transition-all">
            <p class="text-sm text-gray-500">Demandes en attente</p>
            <p class="text-3xl font-bold text-gray-900 mt-1">0</p>
        </a>
        <a href="{{ route('assurance.payouts.index') }}" class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 hover:border-sky-200 hover:shadow-md transition-all">
            <p class="text-sm text-gray-500">Montants versés ce mois</p>
            <p class="text-3xl font-bold text-gray-900 mt-1">0 FCFA</p>
        </a>
    </div>
</div>
@endsection
