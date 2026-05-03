@extends('layouts.dashboard')
@section('title', 'Rapports financiers')
@section('page-title', 'Rapports financiers')
@section('content')
<div class="py-6 space-y-6">
    @php
        $kpis = [
            ['label'=>'Factures générées','value'=> \App\Models\Invoice::count(),'color'=>'sky'],
            ['label'=>'Factures payées','value'=> \App\Models\Invoice::where('status','paid')->count(),'color'=>'green'],
            ['label'=>'Paiements complétés','value'=> \App\Models\Payment::where('status','completed')->count(),'color'=>'violet'],
            ['label'=>'Reversements en attente','value'=> \App\Models\Payout::where('status','pending')->count(),'color'=>'amber'],
        ];
    @endphp

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        @foreach($kpis as $k)
        <div class="bg-white border border-gray-100 rounded-lg shadow-sm p-5">
            <p class="text-sm text-gray-500">{{ $k['label'] }}</p>
            <p class="mt-2 text-2xl font-semibold text-{{ $k['color'] }}-600">{{ $k['value'] }}</p>
        </div>
        @endforeach
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white border border-gray-100 rounded-lg shadow-sm p-5">
            <h2 class="text-base font-semibold text-gray-900 mb-4">Top 10 médecins (consultations)</h2>
            <table class="min-w-full text-sm divide-y divide-gray-100">
                <thead class="text-xs text-gray-500"><tr><th class="text-left pb-2">Médecin</th><th class="text-right pb-2">Consult.</th></tr></thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach(\App\Models\Medecin::withCount('consultations')->orderByDesc('consultations_count')->limit(10)->get() as $m)
                    <tr><td class="py-2 text-gray-700">{{ $m->full_name }}</td><td class="py-2 text-right font-medium text-gray-900">{{ $m->consultations_count }}</td></tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="bg-white border border-gray-100 rounded-lg shadow-sm p-5">
            <h2 class="text-base font-semibold text-gray-900 mb-4">Paiements par gateway</h2>
            <table class="min-w-full text-sm divide-y divide-gray-100">
                <thead class="text-xs text-gray-500"><tr><th class="text-left pb-2">Gateway</th><th class="text-right pb-2">Montant</th></tr></thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach(\Illuminate\Support\Facades\DB::table('payments')->select('gateway', \Illuminate\Support\Facades\DB::raw('SUM(amount) as total'))->where('status','completed')->groupBy('gateway')->orderByDesc('total')->get() as $row)
                    <tr><td class="py-2 text-gray-700">{{ str_replace('_',' ',strtoupper($row->gateway ?? 'Inconnu')) }}</td><td class="py-2 text-right font-medium text-gray-900">{{ format_currency($row->total) }}</td></tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
