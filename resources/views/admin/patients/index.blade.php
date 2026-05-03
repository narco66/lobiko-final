@extends('layouts.dashboard')
@section('title', 'Patients')
@section('page-title', 'Gestion des patients')
@section('content')
<div class="py-6">
    {{-- Stats --}}
    <div class="grid grid-cols-2 gap-4 mb-6">
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5 text-center">
            <p class="text-2xl font-bold text-sky-600">{{ $stats['total'] }}</p>
            <p class="text-sm text-gray-500 mt-1">Total patients</p>
        </div>
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5 text-center">
            <p class="text-2xl font-bold text-green-600">{{ $stats['active'] }}</p>
            <p class="text-sm text-gray-500 mt-1">Actifs</p>
        </div>
    </div>

    {{-- Filters --}}
    <form method="GET" class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 mb-6 flex flex-wrap gap-3">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Nom ou email…"
            class="flex-1 min-w-[180px] rounded-lg border-gray-300 text-sm shadow-sm focus:ring-sky-500 focus:border-sky-500">
        <select name="city" class="rounded-lg border-gray-300 text-sm shadow-sm focus:ring-sky-500 focus:border-sky-500">
            <option value="">Toutes les villes</option>
            @foreach($cities as $city)
                <option value="{{ $city }}" {{ request('city')==$city ? 'selected' : '' }}>{{ $city }}</option>
            @endforeach
        </select>
        <select name="status" class="rounded-lg border-gray-300 text-sm shadow-sm focus:ring-sky-500 focus:border-sky-500">
            <option value="">Tous les statuts</option>
            @foreach(['active'=>'Actif','suspended'=>'Suspendu'] as $val=>$label)
                <option value="{{ $val }}" {{ request('status')==$val ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
        </select>
        <button type="submit" class="px-4 py-2 bg-sky-600 text-white rounded-lg text-sm font-medium hover:bg-sky-700">Filtrer</button>
        @if(request()->hasAny(['search','city','status']))
            <a href="{{ route('admin.patients.index') }}" class="px-3 py-2 text-sm text-gray-500 hover:text-gray-700">Réinitialiser</a>
        @endif
    </form>

    <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
        <table class="min-w-full divide-y divide-gray-100">
            <thead class="bg-gray-50 text-xs text-gray-500 uppercase tracking-wider">
                <tr>
                    <th class="px-4 py-3 text-left">Patient</th>
                    <th class="px-4 py-3 text-left">Ville</th>
                    <th class="px-4 py-3 text-center">RDV</th>
                    <th class="px-4 py-3 text-center">Ordonnances</th>
                    <th class="px-4 py-3 text-left">Statut</th>
                    <th class="px-4 py-3 text-left">Inscrit le</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50 text-sm">
                @forelse($patients as $patient)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3">
                        <div class="font-medium text-gray-900">{{ $patient->full_name }}</div>
                        <div class="text-xs text-gray-400">{{ $patient->user?->email }}</div>
                    </td>
                    <td class="px-4 py-3 text-gray-600">{{ $patient->city ?? '—' }}</td>
                    <td class="px-4 py-3 text-center text-gray-600">{{ $patient->appointments_count }}</td>
                    <td class="px-4 py-3 text-center text-gray-600">{{ $patient->prescriptions_count }}</td>
                    <td class="px-4 py-3">
                        @php $c = $patient->status === 'active' ? 'green' : 'red'; @endphp
                        <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium bg-{{ $c }}-100 text-{{ $c }}-800">
                            {{ $patient->status === 'active' ? 'Actif' : 'Suspendu' }}
                        </span>
                    </td>
                    <td class="px-4 py-3 text-gray-400 text-xs">{{ $patient->created_at->format('d/m/Y') }}</td>
                    <td class="px-4 py-3 text-right">
                        @if($patient->status === 'active')
                        <form method="POST" action="{{ route('admin.patients.suspend', $patient) }}">
                            @csrf
                            <button class="px-3 py-1 text-xs bg-red-100 text-red-700 rounded-lg hover:bg-red-200">Suspendre</button>
                        </form>
                        @else
                        <form method="POST" action="{{ route('admin.patients.activate', $patient) }}">
                            @csrf
                            <button class="px-3 py-1 text-xs bg-green-100 text-green-700 rounded-lg hover:bg-green-200">Activer</button>
                        </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="px-4 py-8 text-center text-gray-400 text-sm">Aucun patient trouvé.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $patients->withQueryString()->links() }}</div>
</div>
@endsection
