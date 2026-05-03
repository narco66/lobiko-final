@extends('layouts.dashboard')
@section('title', 'Agent agréé')
@section('page-title', 'Mon espace agent')
@section('content')
<div class="py-6">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        <a href="{{ route('agent.patients.index') }}" class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 hover:border-sky-200 hover:shadow-md transition-all">
            <p class="text-sm text-gray-500">Patients assistés</p>
            <p class="text-3xl font-bold text-gray-900 mt-1">0</p>
        </a>
        <a href="{{ route('agent.appointments.index') }}" class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 hover:border-sky-200 hover:shadow-md transition-all">
            <p class="text-sm text-gray-500">RDV gérés ce mois</p>
            <p class="text-3xl font-bold text-gray-900 mt-1">0</p>
        </a>
        <a href="{{ route('agent.commissions.index') }}" class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 hover:border-sky-200 hover:shadow-md transition-all">
            <p class="text-sm text-gray-500">Commissions ce mois</p>
            <p class="text-3xl font-bold text-gray-900 mt-1">0 FCFA</p>
        </a>
    </div>
</div>
@endsection
