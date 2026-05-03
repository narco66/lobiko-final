@extends('layouts.dashboard')
@section('title', 'Factures')
@section('page-title', 'Mes factures')
@section('content')
<div class="py-6 space-y-6">
    <div class="grid grid-cols-3 gap-4">
        <div class="bg-white border border-gray-100 rounded-lg shadow-sm p-5">
            <p class="text-sm text-gray-500">Total généré</p>
            <p class="mt-2 text-2xl font-semibold text-gray-900">{{ format_currency($totals['total']) }}</p>
        </div>
        <div class="bg-white border border-green-100 rounded-lg shadow-sm p-5">
            <p class="text-sm text-green-700">Payé</p>
            <p class="mt-2 text-2xl font-semibold text-green-700">{{ format_currency($totals['paid']) }}</p>
        </div>
        <div class="bg-white border border-amber-100 rounded-lg shadow-sm p-5">
            <p class="text-sm text-amber-700">En attente</p>
            <p class="mt-2 text-2xl font-semibold text-amber-700">{{ format_currency($totals['pending']) }}</p>
        </div>
    </div>

    <section class="bg-white border border-gray-100 rounded-lg shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
            <h2 class="text-base font-semibold text-gray-900">Factures</h2>
            <form method="GET" class="flex gap-3">
                <select name="status" onchange="this.form.submit()" class="rounded-lg border-gray-300 text-sm shadow-sm focus:ring-sky-500 focus:border-sky-500">
                    <option value="">Tous les statuts</option>
                    @foreach(['draft'=>'Brouillon','sent'=>'Envoyée','paid'=>'Payée','partial'=>'Partielle','cancelled'=>'Annulée'] as $v=>$l)
                        <option value="{{ $v }}" {{ request('status')==$v?'selected':'' }}>{{ $l }}</option>
                    @endforeach
                </select>
            </form>
        </div>
        <table class="min-w-full divide-y divide-gray-100 text-sm">
            <thead class="bg-gray-50 text-xs text-gray-500 uppercase tracking-wider">
                <tr>
                    <th class="px-5 py-3 text-left">N°</th>
                    <th class="px-5 py-3 text-left">Patient</th>
                    <th class="px-5 py-3 text-right">Montant</th>
                    <th class="px-5 py-3 text-left">Statut</th>
                    <th class="px-5 py-3 text-left">Date</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50 bg-white">
                @forelse($invoices as $invoice)
                @php $sc=['draft'=>'gray','sent'=>'sky','paid'=>'green','partial'=>'amber','cancelled'=>'red']; $sl=['draft'=>'Brouillon','sent'=>'Envoyée','paid'=>'Payée','partial'=>'Partielle','cancelled'=>'Annulée']; $c=$sc[$invoice->status]??'gray'; @endphp
                <tr class="hover:bg-gray-50">
                    <td class="px-5 py-3 font-mono text-xs text-gray-700">{{ $invoice->number }}</td>
                    <td class="px-5 py-3 text-gray-700">{{ $invoice->patient?->full_name }}</td>
                    <td class="px-5 py-3 text-right font-medium text-gray-900">{{ format_currency($invoice->amount_due) }}</td>
                    <td class="px-5 py-3"><span class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium bg-{{ $c }}-100 text-{{ $c }}-800">{{ $sl[$invoice->status]??$invoice->status }}</span></td>
                    <td class="px-5 py-3 text-gray-400 text-xs">{{ $invoice->created_at->format('d/m/Y') }}</td>
                </tr>
                @empty
                <tr><td colspan="5" class="px-5 py-8 text-center text-gray-400">Aucune facture trouvée.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-5 py-4">{{ $invoices->withQueryString()->links() }}</div>
    </section>
</div>
@endsection
