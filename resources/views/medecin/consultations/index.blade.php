@extends('layouts.dashboard')
@section('title', 'Consultations')
@section('page-title', 'Mes consultations')
@section('content')
<div class="py-6 space-y-6">
    <div class="flex items-center justify-between gap-4">
        <form method="GET" class="flex flex-wrap gap-3">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Nom du patient…"
                class="rounded-lg border-gray-300 text-sm shadow-sm focus:ring-sky-500 focus:border-sky-500">
            <select name="status" class="rounded-lg border-gray-300 text-sm shadow-sm focus:ring-sky-500 focus:border-sky-500">
                <option value="">Tous les statuts</option>
                @foreach(['in_progress'=>'En cours','completed'=>'Terminée'] as $v=>$l)
                    <option value="{{ $v }}" {{ request('status')==$v?'selected':'' }}>{{ $l }}</option>
                @endforeach
            </select>
            <button type="submit" class="px-4 py-2 bg-sky-600 text-white rounded-lg text-sm font-medium hover:bg-sky-700">Filtrer</button>
        </form>
        <a href="{{ route('medecin.consultations.create') }}" class="px-4 py-2 bg-sky-600 text-white rounded-lg text-sm font-medium hover:bg-sky-700 shrink-0">
            + Nouvelle consultation
        </a>
    </div>

    <div class="bg-white border border-gray-100 rounded-lg shadow-sm overflow-hidden">
        <table class="min-w-full divide-y divide-gray-100 text-sm">
            <thead class="bg-gray-50 text-xs text-gray-500 uppercase tracking-wider">
                <tr>
                    <th class="px-5 py-3 text-left">Patient</th>
                    <th class="px-5 py-3 text-left">Motif</th>
                    <th class="px-5 py-3 text-left">Diagnostic</th>
                    <th class="px-5 py-3 text-left">Statut</th>
                    <th class="px-5 py-3 text-left">Date</th>
                    <th class="px-5 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50 bg-white">
                @forelse($consultations as $c)
                @php $sc=['in_progress'=>'amber','completed'=>'green']; $sl=['in_progress'=>'En cours','completed'=>'Terminée']; $col=$sc[$c->status]??'gray'; @endphp
                <tr class="hover:bg-gray-50">
                    <td class="px-5 py-3 font-medium text-gray-900">{{ $c->patient?->full_name }}</td>
                    <td class="px-5 py-3 text-gray-600 max-w-xs truncate">{{ Str::limit($c->chief_complaint, 50) }}</td>
                    <td class="px-5 py-3 text-gray-500 max-w-xs truncate">{{ Str::limit($c->diagnosis ?? '—', 50) }}</td>
                    <td class="px-5 py-3"><span class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium bg-{{ $col }}-100 text-{{ $col }}-800">{{ $sl[$c->status]??$c->status }}</span></td>
                    <td class="px-5 py-3 text-gray-400 text-xs">{{ $c->started_at?->format('d/m/Y') }}</td>
                    <td class="px-5 py-3 text-right">
                        <a href="{{ route('medecin.consultations.show', $c) }}" class="px-3 py-1 text-xs bg-sky-50 text-sky-700 rounded-lg hover:bg-sky-100">Voir</a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="px-5 py-8 text-center text-gray-400">Aucune consultation trouvée.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-5 py-4">{{ $consultations->withQueryString()->links() }}</div>
    </div>
</div>
@endsection
