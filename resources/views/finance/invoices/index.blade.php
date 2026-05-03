@extends('layouts.dashboard')
@section('title', 'Factures')
@section('page-title', 'Factures')
@section('content')
<div class="py-6">
    {{-- Summary --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
            <p class="text-xs text-gray-500">Total facturé</p>
            <p class="text-xl font-bold text-gray-900 mt-1">{{ format_currency($totals['total']) }}</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
            <p class="text-xs text-gray-500">Encaissé</p>
            <p class="text-xl font-bold text-green-600 mt-1">{{ format_currency($totals['paid']) }}</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
            <p class="text-xs text-gray-500">En attente</p>
            <p class="text-xl font-bold text-yellow-600 mt-1">{{ format_currency($totals['pending']) }}</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
            <p class="text-xs text-gray-500">Brouillons</p>
            <p class="text-xl font-bold text-gray-500 mt-1">{{ $totals['draft'] }}</p>
        </div>
    </div>

    {{-- Filters --}}
    <form method="GET" class="flex flex-wrap gap-3 mb-5">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="N° facture…"
            class="rounded-lg border-gray-300 text-sm shadow-sm focus:ring-sky-500 focus:border-sky-500">
        <select name="status" class="rounded-lg border-gray-300 text-sm shadow-sm focus:ring-sky-500 focus:border-sky-500">
            <option value="">Tous les statuts</option>
            @foreach(['draft'=>'Brouillon','sent'=>'Envoyée','partial'=>'Partiel','paid'=>'Payée','cancelled'=>'Annulée'] as $val=>$label)
                <option value="{{ $val }}" {{ request('status')==$val ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
        </select>
        <button type="submit" class="px-4 py-2 bg-sky-600 text-white rounded-lg text-sm font-medium hover:bg-sky-700">Filtrer</button>
    </form>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-gray-100 bg-gray-50 text-left">
                    <th class="px-5 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">N°</th>
                    <th class="px-5 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">Patient</th>
                    <th class="px-5 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">Médecin</th>
                    <th class="px-5 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">Total</th>
                    <th class="px-5 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">Statut</th>
                    <th class="px-5 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">Date</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($invoices as $invoice)
                @php
                    $sc = ['draft'=>'gray','sent'=>'yellow','partial'=>'orange','paid'=>'green','cancelled'=>'red'];
                    $sl = ['draft'=>'Brouillon','sent'=>'Envoyée','partial'=>'Partiel','paid'=>'Payée','cancelled'=>'Annulée'];
                    $c = $sc[$invoice->status] ?? 'gray';
                @endphp
                <tr class="hover:bg-gray-50">
                    <td class="px-5 py-3 font-mono text-xs text-gray-600">{{ $invoice->number }}</td>
                    <td class="px-5 py-3 font-medium text-gray-900">{{ $invoice->patient?->full_name }}</td>
                    <td class="px-5 py-3 text-gray-600">{{ $invoice->medecin?->full_name ?? '—' }}</td>
                    <td class="px-5 py-3 font-semibold text-gray-900">{{ format_currency($invoice->total) }}</td>
                    <td class="px-5 py-3">
                        <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium bg-{{ $c }}-100 text-{{ $c }}-800">
                            {{ $sl[$invoice->status] ?? $invoice->status }}
                        </span>
                    </td>
                    <td class="px-5 py-3 text-xs text-gray-400">{{ $invoice->created_at->format('d/m/Y') }}</td>
                </tr>
                @empty
                <tr><td colspan="6" class="px-5 py-12 text-center text-gray-400">Aucune facture trouvée.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $invoices->links() }}</div>
</div>
@endsection
