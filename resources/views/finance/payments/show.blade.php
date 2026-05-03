@extends('layouts.dashboard')
@section('title', 'Paiement')
@section('page-title', 'Détail du paiement')
@section('content')
<div class="py-6 space-y-6 max-w-2xl">
    @if(session('success'))
        <div class="p-3 bg-green-50 border border-green-200 text-green-700 rounded-lg text-sm">{{ session('success') }}</div>
    @endif

    @php
        $sc = ['pending'=>'amber','completed'=>'green','failed'=>'red','refunded'=>'blue'];
        $sl = ['pending'=>'En attente','completed'=>'Complété','failed'=>'Échoué','refunded'=>'Remboursé'];
        $gc = ['mtn_momo'=>'MTN MoMo','airtel_money'=>'Airtel Money','orange_money'=>'Orange Money'];
        $c  = $sc[$payment->status] ?? 'gray';
    @endphp

    <div class="bg-white border border-gray-100 rounded-xl shadow-sm p-6">
        <div class="flex items-start justify-between gap-4 mb-6">
            <div>
                <p class="text-xs text-gray-400 font-mono">{{ $payment->reference }}</p>
                <h2 class="text-2xl font-bold text-gray-900 mt-1">{{ format_currency($payment->amount) }}</h2>
                <p class="text-sm text-gray-500 mt-1">
                    Via <span class="font-medium text-gray-700">{{ $gc[$payment->gateway] ?? $payment->gateway }}</span>
                </p>
            </div>
            <span class="inline-flex px-3 py-1 rounded-full text-sm font-medium bg-{{ $c }}-100 text-{{ $c }}-800 shrink-0">
                {{ $sl[$payment->status] ?? $payment->status }}
            </span>
        </div>

        <dl class="grid grid-cols-2 gap-x-6 gap-y-4 text-sm">
            <div>
                <dt class="text-gray-400 text-xs uppercase font-medium">Payeur</dt>
                <dd class="text-gray-800 font-medium mt-0.5">{{ $payment->payer?->name ?? '—' }}</dd>
            </div>
            <div>
                <dt class="text-gray-400 text-xs uppercase font-medium">Devise</dt>
                <dd class="text-gray-800 font-medium mt-0.5">{{ $payment->currency ?? 'XAF' }}</dd>
            </div>
            <div>
                <dt class="text-gray-400 text-xs uppercase font-medium">Référence gateway</dt>
                <dd class="text-gray-700 font-mono mt-0.5">{{ $payment->gateway_reference ?? '—' }}</dd>
            </div>
            <div>
                <dt class="text-gray-400 text-xs uppercase font-medium">Statut gateway</dt>
                <dd class="text-gray-700 mt-0.5">{{ $payment->gateway_status ?? '—' }}</dd>
            </div>
            <div>
                <dt class="text-gray-400 text-xs uppercase font-medium">Payé le</dt>
                <dd class="text-gray-700 mt-0.5">{{ $payment->paid_at?->translatedFormat('d M Y à H:i') ?? '—' }}</dd>
            </div>
            <div>
                <dt class="text-gray-400 text-xs uppercase font-medium">Créé le</dt>
                <dd class="text-gray-700 mt-0.5">{{ $payment->created_at->translatedFormat('d M Y à H:i') }}</dd>
            </div>
        </dl>

        @if($payment->failure_reason)
        <div class="mt-5 bg-red-50 rounded-lg p-4">
            <p class="text-xs font-medium text-red-700 mb-1">Motif d'échec</p>
            <p class="text-sm text-red-900">{{ $payment->failure_reason }}</p>
        </div>
        @endif

        @if($payment->gateway_response)
        <div class="mt-5">
            <p class="text-xs font-medium text-gray-500 mb-2">Réponse gateway (JSON)</p>
            <pre class="bg-gray-50 rounded-lg p-3 text-xs text-gray-700 overflow-x-auto">{{ json_encode($payment->gateway_response, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
        </div>
        @endif

        @if($payment->status === 'completed')
        <div class="mt-5 pt-5 border-t border-gray-100">
            <form method="POST" action="{{ route('finance.payments.refund', $payment) }}"
                  onsubmit="return confirm('Rembourser ce paiement ?')">
                @csrf
                <button class="px-4 py-2 text-sm bg-blue-50 text-blue-700 rounded-lg hover:bg-blue-100 font-medium">
                    Initier un remboursement
                </button>
            </form>
        </div>
        @endif
    </div>

    <div class="flex items-center gap-4">
        <a href="{{ route('finance.payments.index') }}" class="text-sm text-gray-500 hover:text-gray-700">← Retour</a>
    </div>
</div>
@endsection
