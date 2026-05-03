@extends('layouts.dashboard')
@section('title', 'Demandes de prise en charge')
@section('page-title', 'Demandes de prise en charge')
@section('content')
<div class="py-6 space-y-6">
    <div class="grid grid-cols-3 gap-4">
        <div class="bg-white border border-amber-100 rounded-lg shadow-sm p-5 text-center">
            <p class="text-2xl font-semibold text-amber-700">{{ $counts['submitted'] }}</p>
            <p class="text-sm text-amber-700 mt-1">Soumises</p>
        </div>
        <div class="bg-white border border-sky-100 rounded-lg shadow-sm p-5 text-center">
            <p class="text-2xl font-semibold text-sky-700">{{ $counts['under_review'] }}</p>
            <p class="text-sm text-sky-700 mt-1">En révision</p>
        </div>
        <div class="bg-white border border-green-100 rounded-lg shadow-sm p-5 text-center">
            <p class="text-2xl font-semibold text-green-700">{{ $counts['approved'] }}</p>
            <p class="text-sm text-green-700 mt-1">Approuvées</p>
        </div>
    </div>

    <section class="bg-white border border-gray-100 rounded-lg shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between gap-4">
            <h2 class="text-base font-semibold text-gray-900">Dossiers de prise en charge</h2>
            <form method="GET" class="flex flex-wrap gap-3">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="N° dossier…"
                    class="rounded-lg border-gray-300 text-sm shadow-sm focus:ring-sky-500 focus:border-sky-500">
                <select name="status" class="rounded-lg border-gray-300 text-sm shadow-sm focus:ring-sky-500 focus:border-sky-500">
                    <option value="">Tous les statuts</option>
                    @foreach(['submitted'=>'Soumise','under_review'=>'En révision','approved'=>'Approuvée','rejected'=>'Rejetée','paid'=>'Payée'] as $v=>$l)
                        <option value="{{ $v }}" {{ request('status')==$v?'selected':'' }}>{{ $l }}</option>
                    @endforeach
                </select>
                <button type="submit" class="px-4 py-2 bg-sky-600 text-white rounded-lg text-sm font-medium hover:bg-sky-700">Filtrer</button>
            </form>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-100 text-sm">
                <thead class="bg-gray-50 text-xs text-gray-500 uppercase tracking-wider">
                    <tr>
                        <th class="px-5 py-3 text-left">N° dossier</th>
                        <th class="px-5 py-3 text-left">Assuré</th>
                        <th class="px-5 py-3 text-right">Montant réclamé</th>
                        <th class="px-5 py-3 text-left">Statut</th>
                        <th class="px-5 py-3 text-left">Date</th>
                        <th class="px-5 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50 bg-white">
                    @forelse($claims as $claim)
                    @php $sc=['submitted'=>'amber','under_review'=>'sky','approved'=>'green','rejected'=>'red','paid'=>'violet']; $sl=['submitted'=>'Soumise','under_review'=>'En révision','approved'=>'Approuvée','rejected'=>'Rejetée','paid'=>'Payée']; $c=$sc[$claim->status]??'gray'; @endphp
                    <tr class="hover:bg-gray-50">
                        <td class="px-5 py-3 font-mono text-xs text-gray-700">{{ $claim->number }}</td>
                        <td class="px-5 py-3 font-medium text-gray-900">{{ $claim->insuranceMember?->patient?->full_name }}</td>
                        <td class="px-5 py-3 text-right text-gray-700">{{ format_currency($claim->claimed_amount) }}</td>
                        <td class="px-5 py-3"><span class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium bg-{{ $c }}-100 text-{{ $c }}-800">{{ $sl[$claim->status]??$claim->status }}</span></td>
                        <td class="px-5 py-3 text-gray-400 text-xs">{{ $claim->created_at->format('d/m/Y') }}</td>
                        <td class="px-5 py-3 text-right">
                            <div class="flex justify-end gap-2">
                                <a href="{{ route('assurance.claims.show', $claim) }}" class="px-3 py-1 text-xs bg-sky-50 text-sky-700 rounded-lg hover:bg-sky-100">Voir</a>
                                @if(in_array($claim->status, ['submitted','under_review']))
                                <form method="POST" action="{{ route('assurance.claims.approve', $claim) }}">@csrf
                                    <button class="px-3 py-1 text-xs bg-green-600 text-white rounded-lg hover:bg-green-700">Approuver</button>
                                </form>
                                @endif
                                @if($claim->status === 'approved')
                                <form method="POST" action="{{ route('assurance.claims.mark-paid', $claim) }}">@csrf
                                    <button class="px-3 py-1 text-xs bg-violet-600 text-white rounded-lg hover:bg-violet-700">Marquer payé</button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="px-5 py-8 text-center text-gray-400">Aucune demande trouvée.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-5 py-4">{{ $claims->withQueryString()->links() }}</div>
    </section>
</div>
@endsection
