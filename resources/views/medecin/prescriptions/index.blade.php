@extends('layouts.dashboard')
@section('title', 'Ordonnances')
@section('page-title', 'Mes ordonnances')
@section('content')
<div class="py-6 space-y-6">
    <div class="flex items-center justify-between gap-4">
        <form method="GET" class="flex gap-3">
            <select name="status" onchange="this.form.submit()" class="rounded-lg border-gray-300 text-sm shadow-sm focus:ring-sky-500 focus:border-sky-500">
                <option value="">Tous les statuts</option>
                @foreach(['active'=>'Active','dispensed'=>'Dispensée','expired'=>'Expirée','cancelled'=>'Annulée'] as $v=>$l)
                    <option value="{{ $v }}" {{ request('status')==$v?'selected':'' }}>{{ $l }}</option>
                @endforeach
            </select>
        </form>
        <a href="{{ route('medecin.prescriptions.create') }}" class="px-4 py-2 bg-sky-600 text-white rounded-lg text-sm font-medium hover:bg-sky-700 shrink-0">
            + Nouvelle ordonnance
        </a>
    </div>

    @if($prescriptions->isEmpty())
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-12 text-center">
        <p class="text-gray-400 text-sm">Aucune ordonnance trouvée.</p>
    </div>
    @else
    <div class="space-y-4">
        @foreach($prescriptions as $prescription)
        @php $sc=['active'=>'green','dispensed'=>'blue','expired'=>'gray','cancelled'=>'red']; $sl=['active'=>'Active','dispensed'=>'Dispensée','expired'=>'Expirée','cancelled'=>'Annulée']; $c=$sc[$prescription->status]??'gray'; @endphp
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
            <div class="flex items-start justify-between gap-4 mb-3">
                <div>
                    <p class="font-semibold text-gray-900">{{ $prescription->number }}</p>
                    <p class="text-sm text-gray-500">{{ $prescription->patient?->full_name }} — {{ $prescription->created_at->format('d/m/Y') }}</p>
                </div>
                <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-medium bg-{{ $c }}-100 text-{{ $c }}-800 shrink-0">{{ $sl[$prescription->status]??$prescription->status }}</span>
            </div>
            <div class="flex flex-wrap gap-2 mb-3">
                @foreach($prescription->items->take(3) as $item)
                    <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs bg-gray-100 text-gray-700">{{ $item->medication_name }}{{ $item->dosage?' '.$item->dosage:'' }}</span>
                @endforeach
                @if($prescription->items->count() > 3)
                    <span class="text-xs text-gray-400">+{{ $prescription->items->count()-3 }} autres</span>
                @endif
            </div>
            <div class="flex gap-2">
                <a href="{{ route('medecin.prescriptions.show', $prescription) }}" class="px-3 py-1 text-xs bg-sky-50 text-sky-700 rounded-lg hover:bg-sky-100">Voir</a>
                @if($prescription->status === 'active')
                <form method="POST" action="{{ route('medecin.prescriptions.destroy', $prescription) }}">@csrf @method('DELETE')
                    <button class="px-3 py-1 text-xs bg-red-50 text-red-700 rounded-lg hover:bg-red-100" onclick="return confirm('Annuler cette ordonnance ?')">Annuler</button>
                </form>
                @endif
            </div>
        </div>
        @endforeach
    </div>
    <div class="mt-4">{{ $prescriptions->withQueryString()->links() }}</div>
    @endif
</div>
@endsection
