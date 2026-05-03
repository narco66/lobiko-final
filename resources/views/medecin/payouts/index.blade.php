@extends('layouts.dashboard')
@section('title', 'Reversements')
@section('page-title', 'Mes reversements')
@section('content')
<div class="py-6 space-y-6">
    <div class="grid grid-cols-2 gap-4">
        <div class="bg-white border border-green-100 rounded-lg shadow-sm p-5">
            <p class="text-sm text-green-700">Total versé</p>
            <p class="mt-2 text-2xl font-semibold text-green-700">{{ format_currency($totals['paid']) }}</p>
        </div>
        <div class="bg-white border border-amber-100 rounded-lg shadow-sm p-5">
            <p class="text-sm text-amber-700">En attente</p>
            <p class="mt-2 text-2xl font-semibold text-amber-700">{{ format_currency($totals['pending']) }}</p>
        </div>
    </div>

    <div class="bg-white border border-gray-100 rounded-lg shadow-sm p-5">
        <h2 class="text-base font-semibold text-gray-900 mb-4">Demander un reversement</h2>
        <form method="POST" action="{{ route('medecin.payouts.store') }}" class="flex flex-wrap gap-4">
            @csrf
            <div class="flex-1 min-w-[160px]">
                <label class="block text-xs text-gray-500 mb-1">Montant (XAF)</label>
                <input type="number" name="amount" min="500" placeholder="50000" required
                    class="w-full rounded-lg border-gray-300 text-sm shadow-sm focus:ring-sky-500 focus:border-sky-500 @error('amount') border-red-500 @enderror">
                @error('amount')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
            </div>
            <div class="flex-1 min-w-[160px]">
                <label class="block text-xs text-gray-500 mb-1">Méthode de paiement</label>
                <select name="payment_method" required class="w-full rounded-lg border-gray-300 text-sm shadow-sm focus:ring-sky-500 focus:border-sky-500">
                    <option value="">Choisir…</option>
                    @foreach(['mtn_money'=>'MTN Money','airtel_money'=>'Airtel Money','orange_money'=>'Orange Money','bank_transfer'=>'Virement bancaire'] as $v=>$l)
                        <option value="{{ $v }}">{{ $l }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex-1 min-w-[160px]">
                <label class="block text-xs text-gray-500 mb-1">N° compte / téléphone</label>
                <input type="text" name="payment_details" placeholder="077 000 0000"
                    class="w-full rounded-lg border-gray-300 text-sm shadow-sm focus:ring-sky-500 focus:border-sky-500">
            </div>
            <div class="flex items-end">
                <button type="submit" class="px-5 py-2 bg-sky-600 text-white rounded-lg text-sm font-medium hover:bg-sky-700">Demander</button>
            </div>
        </form>
    </div>

    <div class="bg-white border border-gray-100 rounded-lg shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
            <h2 class="text-base font-semibold text-gray-900">Historique</h2>
            <form method="GET" class="flex gap-3">
                <select name="status" onchange="this.form.submit()" class="rounded-lg border-gray-300 text-sm shadow-sm focus:ring-sky-500 focus:border-sky-500">
                    <option value="">Tous</option>
                    @foreach(['pending'=>'En attente','approved'=>'Approuvé','completed'=>'Complété','rejected'=>'Rejeté'] as $v=>$l)
                        <option value="{{ $v }}" {{ request('status')==$v?'selected':'' }}>{{ $l }}</option>
                    @endforeach
                </select>
            </form>
        </div>
        <table class="min-w-full divide-y divide-gray-100 text-sm">
            <thead class="bg-gray-50 text-xs text-gray-500 uppercase tracking-wider">
                <tr>
                    <th class="px-5 py-3 text-left">Méthode</th>
                    <th class="px-5 py-3 text-right">Montant</th>
                    <th class="px-5 py-3 text-left">Statut</th>
                    <th class="px-5 py-3 text-left">Demandé le</th>
                </tr>
            </thead>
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
