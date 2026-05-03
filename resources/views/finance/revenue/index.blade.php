@extends('layouts.dashboard')
@section('title', 'Partage des revenus')
@section('page-title', 'Partage des revenus')
@section('content')
<div class="py-6 space-y-6">
    @php
        $totalRevenue = \App\Models\Payment::where('status','completed')->sum('amount');
        $monthRevenue = \App\Models\Payment::where('status','completed')->whereMonth('paid_at', now()->month)->sum('amount');
        $platformShare = \App\Models\RevenueSharing::sum('platform_amount');
        $providerShare = \App\Models\RevenueSharing::sum('provider_amount');
    @endphp

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white border border-gray-100 rounded-lg shadow-sm p-5">
            <p class="text-sm text-gray-500">Revenu total</p>
            <p class="mt-2 text-2xl font-semibold text-gray-900">{{ format_currency($totalRevenue) }}</p>
        </div>
        <div class="bg-white border border-sky-100 rounded-lg shadow-sm p-5">
            <p class="text-sm text-sky-700">Ce mois</p>
            <p class="mt-2 text-2xl font-semibold text-sky-700">{{ format_currency($monthRevenue) }}</p>
        </div>
        <div class="bg-white border border-green-100 rounded-lg shadow-sm p-5">
            <p class="text-sm text-green-700">Part plateforme</p>
            <p class="mt-2 text-2xl font-semibold text-green-700">{{ format_currency($platformShare) }}</p>
        </div>
        <div class="bg-white border border-violet-100 rounded-lg shadow-sm p-5">
            <p class="text-sm text-violet-700">Part prestataires</p>
            <p class="mt-2 text-2xl font-semibold text-violet-700">{{ format_currency($providerShare) }}</p>
        </div>
    </div>

    <div class="bg-white border border-gray-100 rounded-lg shadow-sm p-5">
        <h2 class="text-base font-semibold text-gray-900 mb-4">Bilan mensuel ({{ now()->year }})</h2>
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm divide-y divide-gray-100">
                <thead class="text-xs text-gray-500 uppercase">
                    <tr>
                        <th class="py-2 text-left">Mois</th>
                        <th class="py-2 text-right">Total encaissé</th>
                        <th class="py-2 text-right">Part plateforme</th>
                        <th class="py-2 text-right">Part prestataires</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach(['01'=>'Janvier','02'=>'Février','03'=>'Mars','04'=>'Avril','05'=>'Mai','06'=>'Juin','07'=>'Juillet','08'=>'Août','09'=>'Septembre','10'=>'Octobre','11'=>'Novembre','12'=>'Décembre'] as $m=>$label)
                    @php
                        $yr = now()->year;
                        $mTotal = \App\Models\Payment::where('status','completed')->whereRaw("strftime('%m',paid_at)=?",$m)->whereRaw("strftime('%Y',paid_at)=?",[$yr])->sum('amount');
                        $mPlatform = \App\Models\RevenueSharing::whereRaw("strftime('%m',created_at)=?",$m)->whereRaw("strftime('%Y',created_at)=?",[$yr])->sum('platform_amount');
                        $mProvider = \App\Models\RevenueSharing::whereRaw("strftime('%m',created_at)=?",$m)->whereRaw("strftime('%Y',created_at)=?",[$yr])->sum('provider_amount');
                    @endphp
                    <tr class="{{ $m == now()->format('m') ? 'bg-sky-50' : '' }}">
                        <td class="py-2 font-medium text-gray-800">{{ $label }}</td>
                        <td class="py-2 text-right text-gray-700">{{ $mTotal ? format_currency($mTotal) : '—' }}</td>
                        <td class="py-2 text-right text-green-700">{{ $mPlatform ? format_currency($mPlatform) : '—' }}</td>
                        <td class="py-2 text-right text-violet-700">{{ $mProvider ? format_currency($mProvider) : '—' }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
