@extends('layouts.dashboard')
@section('title', 'Résultats')
@section('page-title', 'Résultats de laboratoire')
@section('content')
<div class="py-6 space-y-6">
    <div class="flex items-center justify-between gap-4">
        <form method="GET" class="flex flex-wrap gap-3">
            <select name="status" class="rounded-lg border-gray-300 text-sm shadow-sm focus:ring-sky-500 focus:border-sky-500">
                <option value="">Tous les statuts</option>
                @foreach(['pending'=>'En attente','validated'=>'Validé'] as $v=>$l)
                    <option value="{{ $v }}" {{ request('status')==$v?'selected':'' }}>{{ $l }}</option>
                @endforeach
            </select>
            <select name="flag" class="rounded-lg border-gray-300 text-sm shadow-sm focus:ring-sky-500 focus:border-sky-500">
                <option value="">Tous les drapeaux</option>
                @foreach(['N'=>'Normal','H'=>'Élevé','L'=>'Bas','C'=>'Critique'] as $v=>$l)
                    <option value="{{ $v }}" {{ request('flag')==$v?'selected':'' }}>{{ $l }}</option>
                @endforeach
            </select>
            <button type="submit" class="px-4 py-2 bg-sky-600 text-white rounded-lg text-sm font-medium hover:bg-sky-700">Filtrer</button>
        </form>
        <a href="{{ route('laboratoire.results.create') }}" class="px-4 py-2 bg-sky-600 text-white rounded-lg text-sm font-medium hover:bg-sky-700 shrink-0">+ Saisir résultats</a>
    </div>

    <div class="bg-white border border-gray-100 rounded-lg shadow-sm overflow-hidden">
        <table class="min-w-full divide-y divide-gray-100 text-sm">
            <thead class="bg-gray-50 text-xs text-gray-500 uppercase tracking-wider">
                <tr>
                    <th class="px-5 py-3 text-left">Analyse</th>
                    <th class="px-5 py-3 text-left">Patient</th>
                    <th class="px-5 py-3 text-left">Résultat</th>
                    <th class="px-5 py-3 text-left">Drapeau</th>
                    <th class="px-5 py-3 text-left">Statut</th>
                    <th class="px-5 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50 bg-white">
                @forelse($results as $result)
                @php $fc=['N'=>'gray','H'=>'red','L'=>'sky','C'=>'amber']; $fc_color=$fc[$result->flag??'N']??'gray'; $sc=$result->status==='validated'?'green':'amber'; @endphp
                <tr class="hover:bg-gray-50">
                    <td class="px-5 py-3 font-medium text-gray-900">{{ $result->analysis_name }}</td>
                    <td class="px-5 py-3 text-gray-700">{{ $result->patient?->full_name }}</td>
                    <td class="px-5 py-3 text-gray-700">{{ $result->result_value }} {{ $result->unit }}</td>
                    <td class="px-5 py-3">
                        @if($result->flag)
                        <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium bg-{{ $fc_color }}-100 text-{{ $fc_color }}-800">{{ ['N'=>'Normal','H'=>'Élevé','L'=>'Bas','C'=>'Critique'][$result->flag] }}</span>
                        @else
                        <span class="text-gray-400">—</span>
                        @endif
                    </td>
                    <td class="px-5 py-3"><span class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium bg-{{ $sc }}-100 text-{{ $sc }}-800">{{ $result->status==='validated'?'Validé':'En attente' }}</span></td>
                    <td class="px-5 py-3 text-right">
                        @if($result->status !== 'validated')
                        <form method="POST" action="{{ route('laboratoire.results.validate', $result) }}">@csrf
                            <button class="px-3 py-1 text-xs bg-green-600 text-white rounded-lg hover:bg-green-700">Valider</button>
                        </form>
                        @else
                        <span class="text-xs text-green-600">✓ Validé</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="px-5 py-8 text-center text-gray-400">Aucun résultat trouvé.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-5 py-4">{{ $results->withQueryString()->links() }}</div>
    </div>
</div>
@endsection
