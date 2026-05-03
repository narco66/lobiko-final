@extends('layouts.dashboard')
@section('title', 'Facture')
@section('page-title', 'Facture')
@section('content')
<div class="py-6 space-y-6 max-w-3xl">
    @php
        $sc = ['draft'=>'gray','sent'=>'sky','paid'=>'green','partial'=>'amber','cancelled'=>'red','pending'=>'amber'];
        $sl = ['draft'=>'Brouillon','sent'=>'Envoyée','paid'=>'Payée','partial'=>'Partielle','cancelled'=>'Annulée','pending'=>'En attente'];
        $c  = $sc[$invoice->status] ?? 'gray';
    @endphp

    <div class="bg-white border border-gray-100 rounded-xl shadow-sm p-6">
        <div class="flex items-start justify-between gap-4 mb-5">
            <div>
                <p class="text-xs text-gray-400 font-mono">{{ $invoice->number }}</p>
                <h2 class="text-lg font-semibold text-gray-900 mt-0.5">Facture médicale</h2>
                <p class="text-sm text-gray-500 mt-1">
                    {{ $invoice->created_at->translatedFormat('d M Y') }}
                    @if($invoice->medecin) — Dr {{ $invoice->medecin->full_name }} @endif
                </p>
                @if($invoice->structure)
                    <p class="text-xs text-gray-400 mt-0.5">{{ $invoice->structure->name }}</p>
                @endif
            </div>
            <span class="inline-flex px-3 py-1 rounded-full text-sm font-medium bg-{{ $c }}-100 text-{{ $c }}-800 shrink-0">
                {{ $sl[$invoice->status] ?? $invoice->status }}
            </span>
        </div>

        @if($invoice->items && $invoice->items->count())
        <table class="min-w-full text-sm mb-5">
            <thead>
                <tr class="text-xs text-gray-500 uppercase border-b border-gray-100">
                    <th class="pb-2 text-left">Description</th>
                    <th class="pb-2 text-right">Qté</th>
                    <th class="pb-2 text-right">Prix unit.</th>
                    <th class="pb-2 text-right">Total</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @foreach($invoice->items as $item)
                <tr>
                    <td class="py-3 text-gray-800">{{ $item->description }}</td>
                    <td class="py-3 text-right text-gray-600">{{ $item->quantity ?? 1 }}</td>
                    <td class="py-3 text-right text-gray-600">{{ format_currency($item->unit_price ?? $item->amount) }}</td>
                    <td class="py-3 text-right font-medium text-gray-900">{{ format_currency(($item->quantity ?? 1) * ($item->unit_price ?? $item->amount)) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @endif

        <div class="border-t border-gray-100 pt-4 space-y-2">
            @if(isset($invoice->subtotal) && $invoice->subtotal)
            <div class="flex justify-between text-sm text-gray-600"><span>Sous-total</span><span>{{ format_currency($invoice->subtotal) }}</span></div>
            @endif
            @if(isset($invoice->discount_amount) && $invoice->discount_amount)
            <div class="flex justify-between text-sm text-green-600"><span>Réduction</span><span>- {{ format_currency($invoice->discount_amount) }}</span></div>
            @endif
            @if(isset($invoice->tax_amount) && $invoice->tax_amount)
            <div class="flex justify-between text-sm text-gray-600"><span>Taxes</span><span>{{ format_currency($invoice->tax_amount) }}</span></div>
            @endif
            <div class="flex justify-between text-base font-bold text-gray-900 pt-2 border-t border-gray-100">
                <span>Total à payer</span>
                <span>{{ format_currency($invoice->amount_due) }}</span>
            </div>
            @if($invoice->amount_paid)
            <div class="flex justify-between text-sm text-green-600">
                <span>Déjà payé</span>
                <span>{{ format_currency($invoice->amount_paid) }}</span>
            </div>
            @endif
        </div>
    </div>

    @if($invoice->payments->isNotEmpty())
    <div class="bg-white border border-gray-100 rounded-xl shadow-sm p-5">
        <h3 class="text-base font-semibold text-gray-900 mb-3">Paiements reçus</h3>
        <div class="space-y-2">
            @foreach($invoice->payments as $payment)
            <div class="flex items-center justify-between text-sm py-2 border-b border-gray-50 last:border-0">
                <div>
                    <p class="text-gray-700">{{ str_replace('_',' ',strtoupper($payment->gateway ?? 'Inconnu')) }}</p>
                    <p class="text-xs text-gray-400">{{ $payment->paid_at?->format('d/m/Y H:i') }}</p>
                </div>
                <p class="font-medium text-green-700">{{ format_currency($payment->amount) }}</p>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    {{-- Pay now panel --}}
    @if(in_array($invoice->status, ['sent','partial','pending']) && $invoice->amount_due > 0)
    <div class="bg-white border border-gray-100 rounded-xl shadow-sm p-5" x-data="{ open: false }">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-semibold text-gray-900">Payer maintenant</p>
                <p class="text-xs text-gray-500 mt-0.5">Reste à payer: <strong>{{ format_currency($invoice->amount_due) }}</strong></p>
            </div>
            <button @click="open = !open"
                    class="px-4 py-2 bg-green-600 text-white rounded-lg text-sm font-medium hover:bg-green-700">
                Payer via Mobile Money
            </button>
        </div>
        <div x-show="open" x-cloak class="mt-4 pt-4 border-t border-gray-100">
            <form method="POST" action="{{ route('payment.initiate') }}" class="space-y-3">
                @csrf
                <input type="hidden" name="invoice_id" value="{{ $invoice->id }}">
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Opérateur <span class="text-red-500">*</span></label>
                    <select name="gateway" required class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-sky-500 focus:outline-none">
                        <option value="">Choisir un opérateur…</option>
                        <option value="mtn_momo">MTN Mobile Money</option>
                        <option value="airtel_money">Airtel Money</option>
                        <option value="orange_money">Orange Money</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Numéro de téléphone <span class="text-red-500">*</span></label>
                    <input type="tel" name="phone" required placeholder="06XXXXXXXX"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-sky-500 focus:outline-none">
                    <p class="text-xs text-gray-400 mt-0.5">Numéro Mobile Money associé à votre compte.</p>
                </div>
                @if($errors->any())
                    <p class="text-xs text-red-600">{{ $errors->first() }}</p>
                @endif
                <button type="submit" class="w-full py-2.5 bg-green-600 text-white rounded-lg text-sm font-semibold hover:bg-green-700">
                    Confirmer le paiement de {{ format_currency($invoice->amount_due) }}
                </button>
            </form>
        </div>
    </div>
    @endif

    <div class="flex gap-3">
        <a href="{{ route('patient.invoices.index') }}" class="text-sm text-gray-500 hover:text-gray-700">← Retour aux factures</a>
        <a href="{{ route('patient.invoices.download', $invoice) }}" class="px-4 py-2 bg-sky-600 text-white rounded-lg text-sm font-medium hover:bg-sky-700 ml-auto">
            Télécharger PDF
        </a>
    </div>
</div>
@endsection
