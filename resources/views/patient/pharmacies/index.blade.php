@extends('layouts.dashboard')
@section('title', 'Pharmacies')
@section('page-title', 'Trouver une pharmacie')
@section('content')
<div class="py-6">
    <form method="GET" class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 mb-6 flex flex-wrap gap-3">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Nom de la pharmacie…"
            class="flex-1 min-w-[180px] rounded-lg border-gray-300 text-sm shadow-sm focus:ring-sky-500 focus:border-sky-500">
        <select name="city" class="rounded-lg border-gray-300 text-sm shadow-sm focus:ring-sky-500 focus:border-sky-500">
            <option value="">Toutes les villes</option>
            @foreach($cities as $city)
                <option value="{{ $city }}" {{ request('city')==$city?'selected':'' }}>{{ $city }}</option>
            @endforeach
        </select>
        <button type="submit" class="px-4 py-2 bg-sky-600 text-white rounded-lg text-sm font-medium hover:bg-sky-700">Rechercher</button>
        @if(request()->hasAny(['search','city']))
            <a href="{{ route('patient.pharmacies.index') }}" class="px-3 py-2 text-sm text-gray-500 hover:text-gray-700">Réinitialiser</a>
        @endif
    </form>

    @if($pharmacies->isEmpty())
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-12 text-center">
        <p class="text-gray-400 text-sm">Aucune pharmacie trouvée.</p>
    </div>
    @else
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
        @foreach($pharmacies as $pharmacie)
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5 hover:shadow-md hover:border-sky-200 transition-all">
            <div class="flex items-start gap-3 mb-3">
                <div class="w-10 h-10 rounded-lg bg-green-100 flex items-center justify-center text-green-700 font-bold text-sm shrink-0">
                    {{ strtoupper(substr($pharmacie->name,0,1)) }}
                </div>
                <div>
                    <p class="font-semibold text-gray-900">{{ $pharmacie->name }}</p>
                    <p class="text-xs text-gray-400">{{ $pharmacie->city }}</p>
                </div>
            </div>
            @if($pharmacie->address)
                <p class="text-xs text-gray-500 mb-2">{{ $pharmacie->address }}</p>
            @endif
            @if($pharmacie->phone)
                <p class="text-xs text-sky-600">{{ $pharmacie->phone }}</p>
            @endif
        </div>
        @endforeach
    </div>
    <div class="mt-6">{{ $pharmacies->withQueryString()->links() }}</div>
    @endif
</div>
@endsection
