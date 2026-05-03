@extends('layouts.dashboard')
@section('title', 'Reversements')
@section('page-title', 'Reversements assurance')
@section('content')
<div class="py-6 space-y-6">
    @php
        $structure = auth()->user()->structure;
        $payouts = \App\Models\Payout::where('payable_type', \App\Models\Structure::class)->when($structure, fn($q) => $q->where('payable_id',$structure->id))->when(request('status'), fn($q) => $q->where('status',request('status')))->latest()->paginate(20);
        $paid = \App\Models\Payout::where('payable_type',\App\Models\Structure::class)->when($structure, fn($q) => $q->where('payable_id',$structure->id))->where('status','paid')->sum('amount');
        $pending = \App\Models\Payout::where('payable_type',\App\Models\Structure::class)->when($structure, fn($q) => $q->where('payable_id',$structure->id))->where('status','pending')->sum('amount');
    @endphp

    <div class="grid grid-cols-2 gap-4">
        <div class="bg-white border border-green-100 rounded-lg shadow-sm p-5"><p class="text-sm text-green-700">Total versé</p><p class="mt-2 text-2xl font-semibold text-green-700">{{ format_currency($paid) }}</p></div>
        <div class="bg-white border border-amber-100 rounded-lg shadow-sm p-5"><p class="text-sm text-amber-700">En attente</p><p class="mt-2 text-2xl font-semibold text-amber-700">{{ format_currency($pending) }}</p></div>
    </div>

    <div class="bg-white border border-gray-100 rounded-lg shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
            <h2 class="text-base font-semibold text-gray-900">Historique des reversements</h2>
            <form method="GET"><select name="status" onchange="this.form.submit()" class="rounded-lg border-gray-300 text-sm shadow-sm focus:ring-sky-500 focus:border-sky-500">
                <option value="">Tous</option>
                @foreach(['pending'=>'En attente','approved'=>'Approuvé','completed'=>'Complété','rejected'=>'Rejeté'] as $v=>$l)
                    <option value="{{ $v }}" {{ request('status')==$v?'selected':'' }}>{{ $l }}</option>
                @endforeach
            </select></form>
        </div>
        <table class="min-w-full divide-y divide-gray-100 text-sm">
            <thead class="bg-gray-50 text-xs text-gray-500 uppercase"><tr><th class="px-5 py-3 text-left">Méthode</th><th class="px-5 py-3 text-right">Montant</th><th class="px-5 py-3 text-left">Statut</th><th class="px-5 py-3 text-left">Date</th></tr></thead>
            <tbody class="divide-y divide-gray-50 bg-white">
                @forelse($payouts as $payout)
                @php $sc=['pending'=>'amber','approved'=>'sky','completed'=>'green','rejected'=>'red']; $sl=['pending'=>'En attente','approved'=>'Approuvé','completed'=>'Complété','rejected'=>'Rejeté']; $c=$sc[$payout->status]??'gray'; @endphp
                <tr class="hover:bg-gray-50">
                    <td class="px-5 py-3 text-gray-700">{{ str_replace('_',' ',strtoupper($payout->payment_method??'—')) }}</td>
                    <td class="px-5 py-3 text-right font-medium text-gray-900">{{ format_currency($payout->amount) }}</td>
                    <td class="px-5 py-3"><span class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium bg-{{ $c }}-100 text-{{ $c }}-800">{{ $sl[$payout->status]??$payout->status }}</span></td>
                    <td class="px-5 py-3 text-gray-400 text-xs">{{ $payout->requested_at?->format('d/m/Y') ?? $payout->created_at->format('d/m/Y') }}</td>
                </tr>
                @empty
                <tr><td colspan="4" class="px-5 py-8 text-center text-gray-400">Aucun reversement.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-5 py-4">{{ $payouts->withQueryString()->links() }}</div>
    </div>
</div>
@endsection
