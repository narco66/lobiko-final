@extends('layouts.dashboard')
@section('title', 'Facture')
@section('page-title', 'Détail de la facture')
@section('content')
<div class="py-6 space-y-6 max-w-3xl">

    @php
        $sc = ['draft'=>'gray','sent'=>'blue','partial'=>'amber','paid'=>'green','cancelled'=>'red','overdue'=>'red'];
        $sl = ['draft'=>'Brouillon','sent'=>'Envoyée','partial'=>'Partiel','paid'=>'Payée','cancelled'=>'Annulée','overdue'=>'En retard'];
        $c  = $sc[$invoice->status] ?? 'gray';
    @endphp

    <div class="bg-white border border-gray-100 rounded-xl shadow-sm p-6">
        <div class="flex items-start justify-between gap-4 mb-5">
            <div>
                <p class="text-xs text-gray-400 font-mono">{{ $invoice->number }}</p>
                <h2 class="text-lg font-semibold text-gray-900 mt-0.5">Facture</h2>
                <p class="text-sm text-gray-500 mt-1">
                    Patient : <span class="font-medium text-gray-700">{{ $invoice->patient?->full_name ?? '—' }}</span>
                </p>
                @if($invoice->appointment?->medecin)
                <p class="text-sm text-gray-500">
                    Médecin : <span class="font-medium text-gray-700">{{ $invoice->appointment->medecin->full_name }}</span>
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

        <div class="bg-gray-50 rounded-lg p-4 space-y-2">
            <div class="flex justify-between text-sm text-gray-600">
                <span>Total</span>
                <span class="font-semibold text-gray-900">{{ format_currency($invoice->total) }}</span>
            </div>
            <div class="flex justify-between text-sm text-green-700">
                <span>Payé</span>
                <span>{{ format_currency($invoice->amount_paid ?? 0) }}</span>
            </div>
            <div class="flex justify-between text-sm font-medium {{ ($invoice->amount_due ?? 0) > 0 ? 'text-red-600' : 'text-gray-600' }} pt-1 border-t border-gray-200">
                <span>Reste dû</span>
                <span>{{ format_currency($invoice->amount_due ?? 0) }}</span>
            </div>
        </div>
    </div>

    @if($invoice->payments->isNotEmpty())
    <div class="bg-white border border-gray-100 rounded-xl shadow-sm p-5">
        <h3 class="text-base font-semibold text-gray-900 mb-3">Paiements</h3>
        @foreach($invoice->payments as $pay)
        @php
            $gc = ['mtn_momo'=>'MTN MoMo','airtel_money'=>'Airtel Money','orange_money'=>'Orange Money'];
        @endphp
        <div class="flex items-center justify-between gap-3 py-2 border-b border-gray-50 last:border-0">
            <div>
                <p class="text-sm font-mono text-gray-700">{{ $pay->reference }}</p>
                <p class="text-xs text-gray-400">{{ $gc[$pay->gateway] ?? $pay->gateway }} — {{ $pay->paid_at?->format('d/m/Y') ?? '—' }}</p>
            </div>
            <p class="text-sm font-medium text-gray-900">{{ format_currency($pay->amount) }}</p>
        </div>
        @endforeach
    </div>
    @endif

    <div class="flex items-center gap-4">
        <a href="{{ route('structure.invoices.index') }}" class="text-sm text-gray-500 hover:text-gray-700">← Retour</a>
    </div>
</div>
@endsection
