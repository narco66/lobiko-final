@extends('layouts.dashboard')
@section('title', 'Facture')
@section('page-title', 'Détail de la facture')
@section('content')
<div class="py-6 space-y-6 max-w-3xl">
    @if(session('success'))
        <div class="p-3 bg-green-50 border border-green-200 text-green-700 rounded-lg text-sm">{{ session('success') }}</div>
    @endif

    @php
        $sc = ['draft'=>'gray','sent'=>'blue','partial'=>'amber','paid'=>'green','cancelled'=>'red','overdue'=>'red'];
        $sl = ['draft'=>'Brouillon','sent'=>'Envoyée','partial'=>'Partiel','paid'=>'Payée','cancelled'=>'Annulée','overdue'=>'En retard'];
        $c  = $sc[$invoice->status] ?? 'gray';
    @endphp

    <div class="bg-white border border-gray-100 rounded-xl shadow-sm p-6">
        <div class="flex items-start justify-between gap-4 mb-5">
            <div>
                <p class="text-xs text-gray-400 font-mono">{{ $invoice->number }}</p>
                <h2 class="text-lg font-semibold text-gray-900 mt-0.5">Facture médicale</h2>
                <p class="text-sm text-gray-500 mt-1">
                    Patient : <span class="font-medium text-gray-700">{{ $invoice->patient?->full_name ?? '—' }}</span>
                </p>
                @if($invoice->medecin)
                <p class="text-sm text-gray-500">
                    Médecin : <span class="font-medium text-gray-700">{{ $invoice->medecin->full_name }}</span>
                </p>
                @endif
                @if($invoice->structure)
                <p class="text-sm text-gray-500">
                    Structure : <span class="font-medium text-gray-700">{{ $invoice->structure->name }}</span>
                </p>
                @endif
                <p class="text-sm text-gray-500">
                    Créée le {{ $invoice->created_at->translatedFormat('d M Y') }}
                </p>
            </div>
            <span class="inline-flex px-3 py-1 rounded-full text-sm font-medium bg-{{ $c }}-100 text-{{ $c }}-800 shrink-0">
                {{ $sl[$invoice->status] ?? $invoice->status }}
            </span>
        </div>

        {{-- Items --}}
        @if($invoice->items && count($invoice->items))
        <div class="mb-5">
            <h3 class="text-sm font-semibold text-gray-700 uppercase tracking-wide mb-3">Lignes de facturation</h3>
            <div class="border border-gray-100 rounded-lg overflow-hidden">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 text-gray-600 text-xs uppercase">
                        <tr>
                            <th class="px-4 py-2 text-left">Désignation</th>
                            <th class="px-4 py-2 text-right">Qté</th>
                            <th class="px-4 py-2 text-right">PU</th>
                            <th class="px-4 py-2 text-right">Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach($invoice->items as $item)
                        @php $lineTotal = ($item['quantity'] ?? 1) * ($item['unit_price'] ?? 0); @endphp
                        <tr>
                            <td class="px-4 py-3 text-gray-800">{{ $item['description'] ?? '—' }}</td>
                            <td class="px-4 py-3 text-right text-gray-600">{{ $item['quantity'] ?? 1 }}</td>
                            <td class="px-4 py-3 text-right text-gray-600">{{ format_currency($item['unit_price'] ?? 0) }}</td>
                            <td class="px-4 py-3 text-right font-medium text-gray-800">{{ format_currency($lineTotal) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @endif

        {{-- Totals --}}
        <div class="bg-gray-50 rounded-lg p-4 space-y-2">
            <div class="flex justify-between text-sm text-gray-600">
                <span>Sous-total</span>
                <span>{{ format_currency($invoice->subtotal ?? $invoice->total) }}</span>
            </div>
            @if(($invoice->discount ?? 0) > 0)
            <div class="flex justify-between text-sm text-green-600">
                <span>Remise</span>
                <span>- {{ format_currency($invoice->discount) }}</span>
            </div>
            @endif
            @if(($invoice->tax ?? 0) > 0)
            <div class="flex justify-between text-sm text-gray-600">
                <span>Taxes</span>
                <span>{{ format_currency($invoice->tax) }}</span>
            </div>
            @endif
            <div class="flex justify-between font-semibold text-gray-900 pt-2 border-t border-gray-200">
                <span>Total</span>
                <span>{{ format_currency($invoice->total) }}</span>
            </div>
            <div class="flex justify-between text-sm text-green-700">
                <span>Payé</span>
                <span>{{ format_currency($invoice->amount_paid ?? 0) }}</span>
            </div>
            <div class="flex justify-between text-sm font-medium {{ ($invoice->amount_due ?? 0) > 0 ? 'text-red-600' : 'text-gray-600' }}">
                <span>Reste dû</span>
                <span>{{ format_currency($invoice->amount_due ?? 0) }}</span>
            </div>
        </div>
    </div>

    {{-- Payments --}}
    @if($invoice->payments->isNotEmpty())
    <div class="bg-white border border-gray-100 rounded-xl shadow-sm p-5">
        <h3 class="text-base font-semibold text-gray-900 mb-3">Paiements reçus</h3>
        <div class="space-y-2">
            @foreach($invoice->payments as $pay)
            @php
                $pc = ['completed'=>'green','pending'=>'amber','failed'=>'red'];
                $pg = ['mtn_momo'=>'MTN MoMo','airtel_money'=>'Airtel Money','orange_money'=>'Orange Money'];
                $pcs = $pc[$pay->status] ?? 'gray';
            @endphp
            <div class="flex items-center justify-between gap-3 py-2 border-b border-gray-50 last:border-0">
                <div>
                    <p class="text-sm font-mono text-gray-700">{{ $pay->reference }}</p>
                    <p class="text-xs text-gray-400">
                        {{ $pg[$pay->gateway] ?? $pay->gateway }} — {{ $pay->paid_at?->format('d/m/Y H:i') ?? '—' }}
                    </p>
                </div>
                <div class="text-right shrink-0">
                    <p class="text-sm font-medium text-gray-900">{{ format_currency($pay->amount) }}</p>
                    <span class="text-xs text-{{ $pcs }}-600">{{ $pay->status }}</span>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    <div class="flex items-center gap-4">
        <a href="{{ route('finance.invoices.index') }}" class="text-sm text-gray-500 hover:text-gray-700">← Retour</a>
        <a href="{{ route('finance.invoices.download', $invoice) }}"
           class="px-4 py-2 bg-sky-600 text-white rounded-lg text-sm font-medium hover:bg-sky-700 ml-auto">
            Télécharger PDF
        </a>
    </div>
</div>
@endsection
