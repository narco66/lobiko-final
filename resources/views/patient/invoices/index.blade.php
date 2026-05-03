@extends('layouts.dashboard')
@section('title', 'Mes factures')
@section('page-title', 'Mes factures')
@section('content')
<div class="py-6">
    <div class="mb-4">
        <form method="GET">
            <select name="status" onchange="this.form.submit()" class="rounded-lg border-gray-300 text-sm shadow-sm focus:ring-sky-500 focus:border-sky-500">
                <option value="">Tous les statuts</option>
                @foreach(['pending'=>'En attente','sent'=>'Envoyée','partial'=>'Partielle','paid'=>'Payée','cancelled'=>'Annulée'] as $v=>$l)
                    <option value="{{ $v }}" {{ request('status')==$v?'selected':'' }}>{{ $l }}</option>
                @endforeach
            </select>
        </form>
    </div>

    @if(!isset($invoices) || $invoices->isEmpty())
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-12 text-center">
        <p class="text-gray-400 text-sm">Aucune facture trouvée.</p>
    </div>
    @else
    <div class="space-y-4">
        @foreach($invoices as $invoice)
        @php $sc=['draft'=>'gray','sent'=>'sky','paid'=>'green','partial'=>'amber','cancelled'=>'red','pending'=>'amber']; $sl=['draft'=>'Brouillon','sent'=>'Envoyée','paid'=>'Payée','partial'=>'Partielle','cancelled'=>'Annulée','pending'=>'En attente']; $c=$sc[$invoice->status]??'gray'; @endphp
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
            <div class="flex items-start justify-between gap-4 mb-2">
                <div>
                    <p class="font-semibold text-gray-900">{{ $invoice->number }}</p>
                    <p class="text-sm text-gray-500">{{ $invoice->created_at->translatedFormat('d M Y') }}</p>
                </div>
                <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-medium bg-{{ $c }}-100 text-{{ $c }}-800 shrink-0">{{ $sl[$invoice->status]??$invoice->status }}</span>
            </div>
            <div class="flex items-center justify-between mt-3">
                <p class="text-lg font-bold text-gray-900">{{ format_currency($invoice->amount_due) }}</p>
                <a href="{{ route('patient.invoices.show', $invoice) }}" class="px-3 py-1 text-xs bg-sky-50 text-sky-700 rounded-lg hover:bg-sky-100">Voir détail</a>
            </div>
        </div>
        @endforeach
    </div>
    <div class="mt-4">{{ $invoices->withQueryString()->links() }}</div>
    @endif
</div>
@endsection
