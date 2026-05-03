@extends('layouts.dashboard')
@section('title', 'Finance')
@section('page-title', 'Tableau de bord — Finance')
@section('content')
<div class="py-6">
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
            <p class="text-xs text-gray-500 uppercase tracking-wide">Revenus du mois</p>
            <p class="text-2xl font-bold text-sky-600 mt-1">{{ format_currency($monthRevenue) }}</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
            <p class="text-xs text-gray-500 uppercase tracking-wide">Part plateforme (mois)</p>
            <p class="text-2xl font-bold text-green-600 mt-1">{{ format_currency($platformRevenue) }}</p>
        </div>
        <a href="{{ route('finance.payouts.index', ['status' => 'pending']) }}"
            class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 hover:border-yellow-300 transition-all">
            <p class="text-xs text-gray-500 uppercase tracking-wide">Reversements en attente</p>
            <p class="text-2xl font-bold text-yellow-600 mt-1">{{ $pendingPayouts }}</p>
            <p class="text-xs text-gray-400 mt-0.5">{{ format_currency($pendingPayoutAmt) }}</p>
        </a>
        <a href="{{ route('finance.invoices.index', ['status' => 'sent']) }}"
            class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 hover:border-red-300 transition-all">
            <p class="text-xs text-gray-500 uppercase tracking-wide">Factures impayées</p>
            <p class="text-2xl font-bold text-red-500 mt-1">{{ $unpaidInvoices }}</p>
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Recent payments --}}
        <div class="lg:col-span-2 bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-sm font-semibold text-gray-900">Paiements récents</h3>
                <a href="{{ route('finance.payments.index') }}" class="text-xs text-sky-600 hover:underline">Voir tout →</a>
            </div>
            @if($recentPayments->isEmpty())
                <p class="text-gray-400 text-sm text-center py-6">Aucun paiement enregistré.</p>
            @else
                <div class="space-y-2">
                    @foreach($recentPayments as $payment)
                    <div class="flex items-center justify-between py-2 border-b border-gray-50 last:border-0">
                        <div>
                            <p class="text-sm font-medium text-gray-900">{{ $payment->reference }}</p>
                            <p class="text-xs text-gray-400">{{ $payment->payer?->name }} — {{ payment_gateway_label($payment->gateway) }}</p>
                        </div>
                        <span class="text-sm font-semibold text-green-700">{{ format_currency($payment->amount) }}</span>
                    </div>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Quick links --}}
        <div class="space-y-3">
            @foreach([
                ['route'=>'finance.invoices.index',  'label'=>'Factures'],
                ['route'=>'finance.payments.index',  'label'=>'Paiements'],
                ['route'=>'finance.payouts.index',   'label'=>'Reversements'],
                ['route'=>'finance.revenue.index',   'label'=>'Partage de revenus'],
                ['route'=>'finance.reports.index',   'label'=>'Rapports financiers'],
            ] as $item)
            <a href="{{ route($item['route']) }}" class="bg-white rounded-xl border border-gray-100 p-4 hover:border-sky-300 hover:shadow-sm transition-all flex items-center justify-between">
                <span class="text-sm font-medium text-gray-700">{{ $item['label'] }}</span>
                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
            @endforeach
        </div>
    </div>
</div>
@endsection
