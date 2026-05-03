@extends('layouts.dashboard')
@section('title', 'Mes patients')
@section('page-title', 'Mes patients')
@section('content')
<div class="py-6 space-y-6">
    <form method="GET" class="bg-white border border-gray-100 rounded-lg shadow-sm p-4 flex flex-wrap gap-3">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Nom du patient…"
            class="flex-1 min-w-[180px] rounded-lg border-gray-300 text-sm shadow-sm focus:ring-sky-500 focus:border-sky-500">
        <button type="submit" class="px-4 py-2 bg-sky-600 text-white rounded-lg text-sm font-medium hover:bg-sky-700">Rechercher</button>
        @if(request('search'))
            <a href="{{ route('medecin.patients.index') }}" class="px-3 py-2 text-sm text-gray-500 hover:text-gray-700">Réinitialiser</a>
        @endif
    </form>

    <div class="bg-white border border-gray-100 rounded-lg shadow-sm overflow-hidden">
        <table class="min-w-full divide-y divide-gray-100 text-sm">
            <thead class="bg-gray-50 text-xs text-gray-500 uppercase tracking-wider">
                <tr>
                    <th class="px-5 py-3 text-left">Patient</th>
                    <th class="px-5 py-3 text-left">Ville</th>
                    <th class="px-5 py-3 text-center">Visites</th>
                    <th class="px-5 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50 bg-white">
                @forelse($patients as $patient)
                <tr class="hover:bg-gray-50">
                    <td class="px-5 py-3">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-full bg-sky-100 flex items-center justify-center text-sky-700 font-bold text-sm shrink-0">
                                {{ strtoupper(substr($patient->first_name,0,1)) }}
                            </div>
                            <div>
                                <p class="font-medium text-gray-900">{{ $patient->full_name }}</p>
                                <p class="text-xs text-gray-400">{{ $patient->user?->email }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-5 py-3 text-gray-600">{{ $patient->city ?? '—' }}</td>
                    <td class="px-5 py-3 text-center text-gray-700">{{ $patient->total_visits }}</td>
                    <td class="px-5 py-3 text-right">
                        <a href="{{ route('medecin.patients.show', $patient) }}" class="px-3 py-1 text-xs bg-sky-50 text-sky-700 rounded-lg hover:bg-sky-100">Dossier</a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="4" class="px-5 py-8 text-center text-gray-400">Aucun patient trouvé.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-5 py-4">{{ $patients->withQueryString()->links() }}</div>
    </div>
</div>
@endsection
