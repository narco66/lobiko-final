@extends('layouts.dashboard')
@section('title', 'Reversements')
@section('page-title', 'Reversements')
@section('content')
<div class="py-6 space-y-6">
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white border border-amber-100 rounded-lg shadow-sm p-5">
            <p class="text-sm text-amber-700">En attente</p>
            <p class="mt-2 text-2xl font-semibold text-amber-700">{{ $summary['pending'] }}</p>
        </div>
        <div class="bg-white border border-amber-100 rounded-lg shadow-sm p-5">
            <p class="text-sm text-amber-700">Montant en attente</p>
            <p class="mt-2 text-2xl font-semibold text-amber-700">{{ format_currency($summary['pendingAmt']) }}</p>
        </div>
        <div class="bg-white border border-green-100 rounded-lg shadow-sm p-5">
            <p class="text-sm text-green-700">Traités</p>
            <p class="mt-2 text-2xl font-semibold text-green-700">{{ $summary['completed'] }}</p>
        </div>
        <div class="bg-white border border-green-100 rounded-lg shadow-sm p-5">
            <p class="text-sm text-green-700">Total versé</p>
            <p class="mt-2 text-2xl font-semibold text-green-700">{{ format_currency($summary['totalPaid']) }}</p>
        </div>
    </div>

    <section class="bg-white border border-gray-100 rounded-lg shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between gap-4">
            <h2 class="text-base font-semibold text-gray-900">Demandes de reversement</h2>
            <form method="GET" class="flex gap-3">
                <select name="status" onchange="this.form.submit()" class="rounded-lg border-gray-300 text-sm shadow-sm focus:ring-sky-500 focus:border-sky-500">
                    <option value="">Tous les statuts</option>
                    @foreach(['pending'=>'En attente','approved'=>'Approuvé','completed'=>'Complété','rejected'=>'Rejeté'] as $v=>$l)
                        <option value="{{ $v }}" {{ request('status')==$v?'selected':'' }}>{{ $l }}</option>
                    @endforeach
                </select>
            </form>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-100 text-sm">
                <thead class="bg-gray-50 text-xs text-gray-500 uppercase tracking-wider">
                    <tr>
                        <th class="px-5 py-3 text-left">Bénéficiaire</th>
                        <th class="px-5 py-3 text-left">Méthode</th>
                        <th class="px-5 py-3 text-right">Montant</th>
                        <th class="px-5 py-3 text-left">Statut</th>
                        <th class="px-5 py-3 text-left">Demandé le</th>
                        <th class="px-5 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50 bg-white">
                    @forelse($payouts as $payout)
                    @php $sc=['pending'=>'amber','approved'=>'sky','completed'=>'green','rejected'=>'red']; $sl=['pending'=>'En attente','approved'=>'Approuvé','completed'=>'Complété','rejected'=>'Rejeté']; $c=$sc[$payout->status]??'gray'; @endphp
                    <tr class="hover:bg-gray-50">
                        <td class="px-5 py-3">
                            <p class="font-medium text-gray-900">{{ $payout->payable?->full_name ?? $payout->payable?->name ?? '—' }}</p>
                            <p class="text-xs text-gray-400">{{ class_basename($payout->payable_type ?? '') }}</p>
                        </td>
                        <td class="px-5 py-3 text-gray-600">{{ str_replace('_',' ',strtoupper($payout->payment_method ?? '—')) }}</td>
                        <td class="px-5 py-3 text-right font-medium text-gray-900">{{ format_currency($payout->amount) }}</td>
                        <td class="px-5 py-3"><span class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium bg-{{ $c }}-100 text-{{ $c }}-800">{{ $sl[$payout->status]??$payout->status }}</span></td>
                        <td class="px-5 py-3 text-gray-400 text-xs">{{ $payout->requested_at?->format('d/m/Y') ?? $payout->created_at->format('d/m/Y') }}</td>
                        <td class="px-5 py-3 text-right">
                            @if($payout->status === 'pending')
                            <div class="flex justify-end gap-2">
                                <form method="POST" action="{{ route('finance.payouts.approve', $payout) }}">@csrf
                                    <button class="px-3 py-1 text-xs bg-green-600 text-white rounded-lg hover:bg-green-700">Approuver</button>
                                </form>
                                <form method="POST" action="{{ route('finance.payouts.reject', $payout) }}">@csrf
                                    <button class="px-3 py-1 text-xs bg-red-100 text-red-700 rounded-lg hover:bg-red-200">Rejeter</button>
                                </form>
                            </div>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="px-5 py-8 text-center text-gray-400">Aucun reversement trouvé.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-5 py-4">{{ $payouts->withQueryString()->links() }}</div>
    </section>
</div>
@endsection
