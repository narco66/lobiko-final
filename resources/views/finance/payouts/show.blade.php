@extends('layouts.dashboard')
@section('title', 'Reversement')
@section('page-title', 'Détail du reversement')
@section('content')
<div class="py-6 space-y-6 max-w-2xl">
    @if(session('success'))
        <div class="p-3 bg-green-50 border border-green-200 text-green-700 rounded-lg text-sm">{{ session('success') }}</div>
    @endif

    @php
        $sc = ['pending'=>'amber','approved'=>'blue','completed'=>'green','rejected'=>'red'];
        $sl = ['pending'=>'En attente','approved'=>'Approuvé','completed'=>'Complété','rejected'=>'Rejeté'];
        $gc = ['mtn_momo'=>'MTN MoMo','airtel_money'=>'Airtel Money','orange_money'=>'Orange Money'];
        $c  = $sc[$payout->status] ?? 'gray';
    @endphp

    <div class="bg-white border border-gray-100 rounded-xl shadow-sm p-6">
        <div class="flex items-start justify-between gap-4 mb-6">
            <div>
                <p class="text-xs text-gray-400 font-mono">{{ $payout->reference }}</p>
                <h2 class="text-2xl font-bold text-gray-900 mt-1">{{ format_currency($payout->amount) }}</h2>
                @if($payout->gateway)
                <p class="text-sm text-gray-500 mt-1">
                    Via <span class="font-medium text-gray-700">{{ $gc[$payout->gateway] ?? $payout->gateway }}</span>
                </p>
                @endif
            </div>
            <span class="inline-flex px-3 py-1 rounded-full text-sm font-medium bg-{{ $c }}-100 text-{{ $c }}-800 shrink-0">
                {{ $sl[$payout->status] ?? $payout->status }}
            </span>
        </div>

        <dl class="grid grid-cols-2 gap-x-6 gap-y-4 text-sm">
            <div>
                <dt class="text-gray-400 text-xs uppercase font-medium">Demandeur</dt>
                <dd class="text-gray-800 font-medium mt-0.5">{{ $payout->requester?->name ?? '—' }}</dd>
            </div>
            <div>
                <dt class="text-gray-400 text-xs uppercase font-medium">Compte destination</dt>
                <dd class="text-gray-700 font-mono mt-0.5">{{ $payout->account_number ?? '—' }}</dd>
            </div>
            <div>
                <dt class="text-gray-400 text-xs uppercase font-medium">Devise</dt>
                <dd class="text-gray-700 mt-0.5">{{ $payout->currency ?? 'XAF' }}</dd>
            </div>
            <div>
                <dt class="text-gray-400 text-xs uppercase font-medium">Demandé le</dt>
                <dd class="text-gray-700 mt-0.5">{{ $payout->created_at->translatedFormat('d M Y') }}</dd>
            </div>
            @if($payout->approved_at)
            <div>
                <dt class="text-gray-400 text-xs uppercase font-medium">Approuvé le</dt>
                <dd class="text-gray-700 mt-0.5">{{ $payout->approved_at->translatedFormat('d M Y') }}</dd>
            </div>
            @endif
            @if($payout->completed_at)
            <div>
                <dt class="text-gray-400 text-xs uppercase font-medium">Complété le</dt>
                <dd class="text-gray-700 mt-0.5">{{ $payout->completed_at->translatedFormat('d M Y') }}</dd>
            </div>
            @endif
        </dl>

        @if($payout->rejection_reason)
        <div class="mt-5 bg-red-50 rounded-lg p-4">
            <p class="text-xs font-medium text-red-700 mb-1">Motif de rejet</p>
            <p class="text-sm text-red-900">{{ $payout->rejection_reason }}</p>
        </div>
        @endif

        @if(in_array($payout->status, ['pending','approved']))
        <div class="mt-5 pt-5 border-t border-gray-100 flex flex-wrap gap-3">
            @if($payout->status === 'pending')
            <form method="POST" action="{{ route('finance.payouts.approve', $payout) }}">
                @csrf
                <button class="px-4 py-2 text-sm bg-green-600 text-white rounded-lg hover:bg-green-700 font-medium">
                    Approuver
                </button>
            </form>
            @endif
            <form method="POST" action="{{ route('finance.payouts.reject', $payout) }}"
                  onsubmit="return confirm('Rejeter ce reversement ?')">
                @csrf
                <input type="hidden" name="reason" value="Rejeté par l'administrateur financier">
                <button class="px-4 py-2 text-sm bg-red-50 text-red-700 rounded-lg hover:bg-red-100 font-medium">
                    Rejeter
                </button>
            </form>
        </div>
        @endif
    </div>

    <div class="flex items-center gap-4">
        <a href="{{ route('finance.payouts.index') }}" class="text-sm text-gray-500 hover:text-gray-700">← Retour</a>
    </div>
</div>
@endsection
