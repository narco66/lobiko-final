@extends('layouts.dashboard')
@section('title', 'Ordonnances reçues')
@section('page-title', 'Ordonnances reçues')
@section('content')
<div class="py-6 space-y-6">
    <div class="flex items-center justify-between gap-4">
        <form method="GET" class="flex flex-wrap gap-3">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="N° ordonnance ou nom patient…"
                class="rounded-lg border-gray-300 text-sm shadow-sm focus:ring-sky-500 focus:border-sky-500">
            <select name="status" class="rounded-lg border-gray-300 text-sm shadow-sm focus:ring-sky-500 focus:border-sky-500">
                <option value="">Tous les statuts</option>
                @foreach(['active'=>'Active','dispensed'=>'Dispensée','expired'=>'Expirée','cancelled'=>'Annulée'] as $v=>$l)
                    <option value="{{ $v }}" {{ request('status')==$v?'selected':'' }}>{{ $l }}</option>
                @endforeach
            </select>
            <button type="submit" class="px-4 py-2 bg-sky-600 text-white rounded-lg text-sm font-medium hover:bg-sky-700">Filtrer</button>
        </form>
    </div>

    <div class="bg-white border border-gray-100 rounded-lg shadow-sm overflow-hidden">
        <table class="min-w-full divide-y divide-gray-100 text-sm">
            <thead class="bg-gray-50 text-xs text-gray-500 uppercase tracking-wider">
                <tr>
                    <th class="px-5 py-3 text-left">N°</th>
                    <th class="px-5 py-3 text-left">Patient</th>
                    <th class="px-5 py-3 text-left">Médecin</th>
                    <th class="px-5 py-3 text-center">Médicaments</th>
                    <th class="px-5 py-3 text-left">Statut</th>
                    <th class="px-5 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50 bg-white">
                @forelse($prescriptions as $prescription)
                @php $sc=['active'=>'green','dispensed'=>'sky','expired'=>'gray','cancelled'=>'red']; $sl=['active'=>'Active','dispensed'=>'Dispensée','expired'=>'Expirée','cancelled'=>'Annulée']; $c=$sc[$prescription->status]??'gray'; @endphp
                <tr class="hover:bg-gray-50">
                    <td class="px-5 py-3 font-mono text-xs text-gray-700">{{ $prescription->number }}</td>
                    <td class="px-5 py-3 font-medium text-gray-900">{{ $prescription->patient?->full_name }}</td>
                    <td class="px-5 py-3 text-gray-600">{{ $prescription->medecin?->full_name }}</td>
                    <td class="px-5 py-3 text-center text-gray-700">{{ $prescription->items->count() }}</td>
                    <td class="px-5 py-3"><span class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium bg-{{ $c }}-100 text-{{ $c }}-800">{{ $sl[$prescription->status]??$prescription->status }}</span></td>
                    <td class="px-5 py-3 text-right">
                        <div class="flex justify-end gap-2">
                            <a href="{{ route('pharmacie.prescriptions.show', $prescription) }}" class="px-3 py-1 text-xs bg-sky-50 text-sky-700 rounded-lg hover:bg-sky-100">Voir</a>
                            @if($prescription->status === 'active')
                            <a href="{{ route('pharmacie.dispensations.create', ['prescription_id'=>$prescription->id]) }}" class="px-3 py-1 text-xs bg-green-600 text-white rounded-lg hover:bg-green-700">Dispenser</a>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="px-5 py-8 text-center text-gray-400">Aucune ordonnance trouvée.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-5 py-4">{{ $prescriptions->withQueryString()->links() }}</div>
    </div>
</div>
@endsection
