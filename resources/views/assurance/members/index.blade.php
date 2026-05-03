@extends('layouts.dashboard')
@section('title', 'Assurés')
@section('page-title', 'Gestion des assurés')
@section('content')
<div class="py-6 space-y-6">
    <div class="flex items-center justify-between gap-4">
        <form method="GET" class="flex flex-wrap gap-3">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="N° membre ou nom…"
                class="rounded-lg border-gray-300 text-sm shadow-sm focus:ring-sky-500 focus:border-sky-500">
            <select name="status" class="rounded-lg border-gray-300 text-sm shadow-sm focus:ring-sky-500 focus:border-sky-500">
                <option value="">Tous les statuts</option>
                @foreach(['active'=>'Actif','suspended'=>'Suspendu','expired'=>'Expiré'] as $v=>$l)
                    <option value="{{ $v }}" {{ request('status')==$v?'selected':'' }}>{{ $l }}</option>
                @endforeach
            </select>
            <button type="submit" class="px-4 py-2 bg-sky-600 text-white rounded-lg text-sm font-medium hover:bg-sky-700">Filtrer</button>
        </form>
        <a href="{{ route('assurance.members.create') }}" class="px-4 py-2 bg-sky-600 text-white rounded-lg text-sm font-medium hover:bg-sky-700 shrink-0">+ Ajouter un assuré</a>
    </div>

    <div class="bg-white border border-gray-100 rounded-lg shadow-sm overflow-hidden">
        <table class="min-w-full divide-y divide-gray-100 text-sm">
            <thead class="bg-gray-50 text-xs text-gray-500 uppercase tracking-wider">
                <tr>
                    <th class="px-5 py-3 text-left">N° membre</th>
                    <th class="px-5 py-3 text-left">Patient</th>
                    <th class="px-5 py-3 text-left">Plan</th>
                    <th class="px-5 py-3 text-center">Couverture</th>
                    <th class="px-5 py-3 text-left">Validité</th>
                    <th class="px-5 py-3 text-left">Statut</th>
                    <th class="px-5 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50 bg-white">
                @forelse($members as $member)
                @php $c=$member->status==='active'?'green':($member->status==='expired'?'gray':'red'); $l=['active'=>'Actif','suspended'=>'Suspendu','expired'=>'Expiré'][$member->status]??$member->status; @endphp
                <tr class="hover:bg-gray-50">
                    <td class="px-5 py-3 font-mono text-xs text-gray-700">{{ $member->member_number }}</td>
                    <td class="px-5 py-3 font-medium text-gray-900">{{ $member->patient?->full_name }}</td>
                    <td class="px-5 py-3 text-gray-600">{{ $member->plan_name }}</td>
                    <td class="px-5 py-3 text-center text-gray-700">{{ $member->coverage_percent }}%</td>
                    <td class="px-5 py-3 text-gray-500 text-xs">{{ $member->valid_from?->format('d/m/Y') }} → {{ $member->valid_until?->format('d/m/Y') }}</td>
                    <td class="px-5 py-3"><span class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium bg-{{ $c }}-100 text-{{ $c }}-800">{{ $l }}</span></td>
                    <td class="px-5 py-3 text-right">
                        <a href="{{ route('assurance.members.show', $member) }}" class="px-3 py-1 text-xs bg-sky-50 text-sky-700 rounded-lg hover:bg-sky-100">Voir</a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="px-5 py-8 text-center text-gray-400">Aucun assuré trouvé.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-5 py-4">{{ $members->withQueryString()->links() }}</div>
    </div>
</div>
@endsection
