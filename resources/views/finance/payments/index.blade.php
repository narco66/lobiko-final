@extends('layouts.dashboard')
@section('title', 'Paiements')
@section('page-title', 'Paiements')
@section('content')
<div class="py-6 space-y-6">
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white border border-green-100 rounded-lg shadow-sm p-5">
            <p class="text-sm text-green-700">Encaissé total</p>
            <p class="mt-2 text-2xl font-semibold text-green-700">{{ format_currency($summary['total_completed']) }}</p>
        </div>
        <div class="bg-white border border-sky-100 rounded-lg shadow-sm p-5">
            <p class="text-sm text-sky-700">Aujourd'hui</p>
            <p class="mt-2 text-2xl font-semibold text-sky-700">{{ format_currency($summary['today']) }}</p>
        </div>
        <div class="bg-white border border-amber-100 rounded-lg shadow-sm p-5">
            <p class="text-sm text-amber-700">En attente</p>
            <p class="mt-2 text-2xl font-semibold text-amber-700">{{ $summary['total_pending'] }}</p>
        </div>
        <div class="bg-white border border-red-100 rounded-lg shadow-sm p-5">
            <p class="text-sm text-red-600">Échoués</p>
            <p class="mt-2 text-2xl font-semibold text-red-600">{{ $summary['total_failed'] }}</p>
        </div>
    </div>

    <section class="bg-white border border-gray-100 rounded-lg shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-100 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <h2 class="text-base font-semibold text-gray-900">Historique des paiements</h2>
            <form method="GET" class="flex flex-wrap gap-3">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Référence…"
                    class="rounded-lg border-gray-300 text-sm shadow-sm focus:ring-sky-500 focus:border-sky-500">
                <select name="status" class="rounded-lg border-gray-300 text-sm shadow-sm focus:ring-sky-500 focus:border-sky-500">
                    <option value="">Tous les statuts</option>
                    @foreach(['pending'=>'En attente','completed'=>'Complété','failed'=>'Échoué','refunded'=>'Remboursé'] as $v=>$l)
                        <option value="{{ $v }}" {{ request('status')==$v?'selected':'' }}>{{ $l }}</option>
                    @endforeach
                </select>
                <select name="gateway" class="rounded-lg border-gray-300 text-sm shadow-sm focus:ring-sky-500 focus:border-sky-500">
                    <option value="">Tous les gateways</option>
                    @foreach(['mtn_money'=>'MTN Money','airtel_money'=>'Airtel Money','orange_money'=>'Orange Money','cash'=>'Espèces'] as $v=>$l)
                        <option value="{{ $v }}" {{ request('gateway')==$v?'selected':'' }}>{{ $l }}</option>
                    @endforeach
                </select>
                <button type="submit" class="px-4 py-2 bg-sky-600 text-white rounded-lg text-sm font-medium hover:bg-sky-700">Filtrer</button>
            </form>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-100 text-sm">
                <thead class="bg-gray-50 text-xs text-gray-500 uppercase tracking-wider">
                    <tr>
                        <th class="px-5 py-3 text-left">Référence</th>
                        <th class="px-5 py-3 text-left">Payeur</th>
                        <th class="px-5 py-3 text-left">Gateway</th>
                        <th class="px-5 py-3 text-right">Montant</th>
                        <th class="px-5 py-3 text-left">Statut</th>
                        <th class="px-5 py-3 text-left">Date</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50 bg-white">
                    @forelse($payments as $payment)
                    @php $sc=['pending'=>'amber','completed'=>'green','failed'=>'red','refunded'=>'gray']; $sl=['pending'=>'En attente','completed'=>'Complété','failed'=>'Échoué','refunded'=>'Remboursé']; $c=$sc[$payment->status]??'gray'; @endphp
                    <tr class="hover:bg-gray-50">
                        <td class="px-5 py-3 font-mono text-xs text-gray-700">{{ $payment->reference }}</td>
                        <td class="px-5 py-3 text-gray-700">{{ $payment->payer?->name ?? '—' }}</td>
                        <td class="px-5 py-3 text-gray-600">{{ str_replace('_',' ',strtoupper($payment->gateway ?? '—')) }}</td>
                        <td class="px-5 py-3 text-right font-medium text-gray-900">{{ format_currency($payment->amount) }}</td>
                        <td class="px-5 py-3"><span class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium bg-{{ $c }}-100 text-{{ $c }}-800">{{ $sl[$payment->status]??$payment->status }}</span></td>
                        <td class="px-5 py-3 text-gray-400 text-xs">{{ $payment->paid_at?->format('d/m/Y H:i') ?? $payment->created_at->format('d/m/Y') }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="px-5 py-8 text-center text-gray-400">Aucun paiement trouvé.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-5 py-4">{{ $payments->withQueryString()->links() }}</div>
    </section>
</div>
@endsection
