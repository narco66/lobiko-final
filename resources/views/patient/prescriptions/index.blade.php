@extends('layouts.dashboard')
@section('title', 'Mes ordonnances')
@section('page-title', 'Mes ordonnances')
@section('content')
<div class="py-6">
    <div class="mb-4">
        <form method="GET">
            <select name="status" onchange="this.form.submit()" class="rounded-lg border-gray-300 text-sm shadow-sm focus:ring-sky-500 focus:border-sky-500">
                <option value="">Tous les statuts</option>
                @foreach(['active'=>'Active','dispensed'=>'Dispensée','expired'=>'Expirée','cancelled'=>'Annulée'] as $val=>$label)
                    <option value="{{ $val }}" {{ request('status')==$val ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
        </form>
    </div>

    @if($prescriptions->isEmpty())
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-12 text-center">
            <p class="text-gray-400 text-sm">Aucune ordonnance trouvée.</p>
        </div>
    @else
        <div class="space-y-4">
            @foreach($prescriptions as $prescription)
            <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
                <div class="flex items-start justify-between gap-4 mb-3">
                    <div>
                        <p class="font-semibold text-gray-900">{{ $prescription->number }}</p>
                        <p class="text-sm text-gray-500">{{ $prescription->medecin?->full_name }} — {{ $prescription->created_at->translatedFormat('d M Y') }}</p>
                    </div>
                    @php
                        $sc = ['active'=>'green','dispensed'=>'blue','expired'=>'gray','cancelled'=>'red'];
                        $sl = ['active'=>'Active','dispensed'=>'Dispensée','expired'=>'Expirée','cancelled'=>'Annulée'];
                        $c = $sc[$prescription->status] ?? 'gray';
                    @endphp
                    <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-medium bg-{{ $c }}-100 text-{{ $c }}-800 shrink-0">
                        {{ $sl[$prescription->status] ?? $prescription->status }}
                    </span>
                </div>
                <div class="flex flex-wrap gap-2 mb-3">
                    @foreach($prescription->items->take(3) as $item)
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs bg-gray-100 text-gray-700">
                            {{ $item->medication_name }}{{ $item->dosage ? ' '.$item->dosage : '' }}
                        </span>
                    @endforeach
                    @if($prescription->items->count() > 3)
                        <span class="text-xs text-gray-400">+{{ $prescription->items->count() - 3 }} autres</span>
                    @endif
                </div>
                @if($prescription->valid_until)
                    <p class="text-xs text-gray-400">Valide jusqu'au {{ $prescription->valid_until->format('d/m/Y') }}</p>
                @endif
            </div>
            @endforeach
        </div>
        <div class="mt-4">{{ $prescriptions->links() }}</div>
    @endif
</div>
@endsection
