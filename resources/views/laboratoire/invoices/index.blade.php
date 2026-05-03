@extends('layouts.dashboard')
@section('title', 'Facturation')
@section('page-title', 'Facturation')
@section('content')
<div class="py-6">
    @php
        $structure = auth()->user()->structure;
        $invoices = \App\Models\Invoice::with(['patient'])->when($structure, fn($q) => $q->where('structure_id',$structure->id))->when(request('status'), fn($q) => $q->where('status', request('status')))->latest()->paginate(20);
        $totals = ['total' => \App\Models\Invoice::when($structure, fn($q) => $q->where('structure_id',$structure->id))->sum('amount_due'), 'paid' => \App\Models\Invoice::when($structure, fn($q) => $q->where('structure_id',$structure->id))->where('status','paid')->sum('amount_paid')];
    @endphp

    <div class="grid grid-cols-2 gap-4 mb-6">
        <div class="bg-white border border-gray-100 rounded-lg shadow-sm p-5">
            <p class="text-sm text-gray-500">Total facturé</p>
            <p class="mt-2 text-2xl font-semibold text-gray-900">{{ format_currency($totals['total']) }}</p>
        </div>
        <div class="bg-white border border-green-100 rounded-lg shadow-sm p-5">
            <p class="text-sm text-green-700">Encaissé</p>
            <p class="mt-2 text-2xl font-semibold text-green-700">{{ format_currency($totals['paid']) }}</p>
        </div>
    </div>

    <div class="bg-white border border-gray-100 rounded-lg shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
            <h2 class="text-base font-semibold text-gray-900">Factures</h2>
            <form method="GET"><select name="status" onchange="this.form.submit()" class="rounded-lg border-gray-300 text-sm shadow-sm focus:ring-sky-500 focus:border-sky-500">
                <option value="">Tous</option>
                @foreach(['pending'=>'En attente','paid'=>'Payée','partial'=>'Partielle','cancelled'=>'Annulée'] as $v=>$l)
                    <option value="{{ $v }}" {{ request('status')==$v?'selected':'' }}>{{ $l }}</option>
                @endforeach
            </select></form>
        </div>
        <table class="min-w-full divide-y divide-gray-100 text-sm">
            <thead class="bg-gray-50 text-xs text-gray-500 uppercase tracking-wider">
                <tr><th class="px-5 py-3 text-left">N°</th><th class="px-5 py-3 text-left">Patient</th><th class="px-5 py-3 text-right">Montant</th><th class="px-5 py-3 text-left">Statut</th><th class="px-5 py-3 text-left">Date</th></tr>
            </thead>
            <tbody class="divide-y divide-gray-50 bg-white">
                @forelse($invoices as $invoice)
                @php $sc=['pending'=>'amber','paid'=>'green','partial'=>'sky','cancelled'=>'red']; $sl=['pending'=>'En attente','paid'=>'Payée','partial'=>'Partielle','cancelled'=>'Annulée']; $c=$sc[$invoice->status]??'gray'; @endphp
                <tr class="hover:bg-gray-50">
                    <td class="px-5 py-3 font-mono text-xs text-gray-700">{{ $invoice->number }}</td>
                    <td class="px-5 py-3 text-gray-700">{{ $invoice->patient?->full_name }}</td>
                    <td class="px-5 py-3 text-right font-medium text-gray-900">{{ format_currency($invoice->amount_due) }}</td>
                    <td class="px-5 py-3"><span class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium bg-{{ $c }}-100 text-{{ $c }}-800">{{ $sl[$invoice->status]??$invoice->status }}</span></td>
                    <td class="px-5 py-3 text-gray-400 text-xs">{{ $invoice->created_at->format('d/m/Y') }}</td>
                </tr>
                @empty
                <tr><td colspan="5" class="px-5 py-8 text-center text-gray-400">Aucune facture.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-5 py-4">{{ $invoices->withQueryString()->links() }}</div>
    </div>
</div>
@endsection
