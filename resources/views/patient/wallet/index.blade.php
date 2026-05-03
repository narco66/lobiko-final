@extends('layouts.dashboard')
@section('title', 'Mon portefeuille')
@section('page-title', 'Mon portefeuille')
@section('content')
<div class="py-6 space-y-6">
    <div class="bg-gradient-to-br from-sky-600 to-sky-800 rounded-xl shadow-sm p-6 text-white">
        <p class="text-sm text-sky-200">Solde disponible</p>
        <p class="text-4xl font-bold mt-2">{{ format_currency($wallet->balance) }}</p>
        <p class="text-xs text-sky-300 mt-2">Devise: {{ $wallet->currency }}</p>
    </div>

    <div class="bg-white border border-gray-100 rounded-lg shadow-sm p-5">
        <h2 class="text-base font-semibold text-gray-900 mb-4">Recharger mon portefeuille</h2>
        @if(session('success'))
            <div class="mb-4 p-3 bg-green-50 border border-green-200 text-green-700 rounded-lg text-sm">{{ session('success') }}</div>
        @endif
        <form method="POST" action="{{ route('patient.wallet.top-up') }}" class="flex flex-wrap gap-4">
            @csrf
            <div class="flex-1 min-w-[140px]">
                <label class="block text-xs text-gray-500 mb-1">Montant (XAF)</label>
                <input type="number" name="amount" min="500" max="5000000" placeholder="10 000"
                    class="w-full rounded-lg border-gray-300 text-sm shadow-sm focus:ring-sky-500 focus:border-sky-500">
                @error('amount')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
            </div>
            <div class="flex-1 min-w-[160px]">
                <label class="block text-xs text-gray-500 mb-1">Méthode de paiement</label>
                <select name="payment_method" class="w-full rounded-lg border-gray-300 text-sm shadow-sm focus:ring-sky-500 focus:border-sky-500">
                    <option value="">Choisir…</option>
                    @foreach(['mtn_money'=>'MTN Money','airtel_money'=>'Airtel Money','orange_money'=>'Orange Money'] as $v=>$l)
                        <option value="{{ $v }}">{{ $l }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex-1 min-w-[140px]">
                <label class="block text-xs text-gray-500 mb-1">Numéro de téléphone</label>
                <input type="text" name="phone" placeholder="077 000 0000"
                    class="w-full rounded-lg border-gray-300 text-sm shadow-sm focus:ring-sky-500 focus:border-sky-500">
            </div>
            <div class="flex items-end">
                <button type="submit" class="px-5 py-2 bg-sky-600 text-white rounded-lg text-sm font-medium hover:bg-sky-700">Recharger</button>
            </div>
        </form>
    </div>

    <div class="bg-white border border-gray-100 rounded-lg shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-100">
            <h2 class="text-base font-semibold text-gray-900">Historique des transactions</h2>
        </div>
        <div class="divide-y divide-gray-50">
            @forelse($wallet->transactions ?? [] as $tx)
            @php $c=$tx->type==='credit'?'green':'red'; $sign=$tx->type==='credit'?'+':'-'; @endphp
            <div class="px-5 py-4 flex items-center justify-between gap-4">
                <div>
                    <p class="text-sm font-medium text-gray-900">{{ $tx->description }}</p>
                    <p class="text-xs text-gray-400 mt-0.5">{{ $tx->created_at->format('d/m/Y H:i') }}</p>
                </div>
                <p class="font-semibold text-{{ $c }}-600 shrink-0">{{ $sign }} {{ format_currency($tx->amount) }}</p>
            </div>
            @empty
            <div class="px-5 py-8 text-center text-gray-400 text-sm">Aucune transaction.</div>
            @endforelse
        </div>
    </div>
</div>
@endsection
