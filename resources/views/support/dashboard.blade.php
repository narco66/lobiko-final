@extends('layouts.dashboard')
@section('title', 'Support')
@section('page-title', 'Tableau de bord — Support')
@section('content')
<div class="py-6">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        <a href="{{ route('support.tickets.index') }}" class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 hover:border-sky-200 hover:shadow-md transition-all">
            <p class="text-sm text-gray-500">Tickets ouverts</p>
            <p class="text-3xl font-bold text-gray-900 mt-1">0</p>
        </a>
        <a href="{{ route('support.users.index') }}" class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 hover:border-sky-200 hover:shadow-md transition-all">
            <p class="text-sm text-gray-500">Utilisateurs actifs</p>
            <p class="text-3xl font-bold text-gray-900 mt-1">0</p>
        </a>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <p class="text-sm text-gray-500">Temps de résolution moyen</p>
            <p class="text-3xl font-bold text-gray-900 mt-1">—</p>
        </div>
    </div>
</div>
@endsection
