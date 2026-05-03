@extends('layouts.dashboard')
@section('title', 'Trouver un médecin')
@section('page-title', 'Trouver un médecin')
@section('content')
<div class="py-6">
    <form method="GET" class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 mb-6 flex flex-wrap gap-3">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Nom, spécialité…"
            class="flex-1 min-w-[180px] rounded-lg border-gray-300 text-sm shadow-sm focus:ring-sky-500 focus:border-sky-500">
        <select name="specialty" class="rounded-lg border-gray-300 text-sm shadow-sm focus:ring-sky-500 focus:border-sky-500">
            <option value="">Toutes spécialités</option>
            @foreach($specialties as $s)
                <option value="{{ $s }}" {{ request('specialty') == $s ? 'selected' : '' }}>{{ $s }}</option>
            @endforeach
        </select>
        <select name="city" class="rounded-lg border-gray-300 text-sm shadow-sm focus:ring-sky-500 focus:border-sky-500">
            <option value="">Toutes les villes</option>
            @foreach($cities as $city)
                <option value="{{ $city }}" {{ request('city') == $city ? 'selected' : '' }}>{{ $city }}</option>
            @endforeach
        </select>
        <button type="submit" class="px-4 py-2 bg-sky-600 text-white rounded-lg text-sm font-medium hover:bg-sky-700">Rechercher</button>
        @if(request()->hasAny(['search','specialty','city']))
            <a href="{{ route('patient.medecins.index') }}" class="px-3 py-2 text-sm text-gray-500 hover:text-gray-700">Réinitialiser</a>
        @endif
    </form>

    @if($medecins->isEmpty())
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-12 text-center">
            <p class="text-gray-400 text-sm">Aucun médecin trouvé pour ces critères.</p>
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach($medecins as $medecin)
            <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5 hover:shadow-md hover:border-sky-200 transition-all">
                <div class="flex items-start gap-3 mb-4">
                    <div class="w-12 h-12 rounded-full bg-sky-100 flex items-center justify-center text-sky-700 font-bold text-lg shrink-0">
                        {{ strtoupper(substr($medecin->first_name, 0, 1)) }}
                    </div>
                    <div class="min-w-0">
                        <p class="font-semibold text-gray-900 truncate">{{ $medecin->full_name }}</p>
                        <p class="text-xs text-sky-600 font-medium">{{ $medecin->specialty }}</p>
                        <p class="text-xs text-gray-400 mt-0.5">{{ $medecin->city }}</p>
                    </div>
                </div>
                @if($medecin->structure)
                    <p class="text-xs text-gray-500 mb-3 truncate">
                        <span class="font-medium">Structure:</span> {{ $medecin->structure->name }}
                    </p>
                @endif
                <div class="flex gap-2 text-xs text-gray-500 mb-4">
                    <span class="flex-1 bg-gray-50 rounded-lg px-2 py-1.5 text-center">
                        Consultation<br><span class="font-semibold text-gray-700">{{ format_currency($medecin->consultation_fee) }}</span>
                    </span>
                    <span class="flex-1 bg-gray-50 rounded-lg px-2 py-1.5 text-center">
                        Téléconsult.<br><span class="font-semibold text-gray-700">{{ format_currency($medecin->teleconsultation_fee) }}</span>
                    </span>
                </div>
                <a href="{{ route('patient.appointments.create', ['medecin_id' => $medecin->id]) }}"
                    class="block w-full text-center py-2 bg-sky-600 text-white rounded-lg text-sm font-medium hover:bg-sky-700 transition-colors">
                    Prendre RDV
                </a>
            </div>
            @endforeach
        </div>
        <div class="mt-6">{{ $medecins->links() }}</div>
    @endif
</div>
@endsection
