@extends('layouts.dashboard')
@section('title', 'Demande d\'analyses')
@section('page-title', 'Détail de la demande')
@section('content')
<div class="py-6 space-y-6 max-w-3xl">
    @if(session('success'))
        <div class="p-3 bg-green-50 border border-green-200 text-green-700 rounded-lg text-sm">{{ session('success') }}</div>
    @endif

    @php
        $sc = ['pending'=>'amber','in_progress'=>'blue','completed'=>'green','cancelled'=>'red'];
        $sl = ['pending'=>'En attente','in_progress'=>'En cours','completed'=>'Complétée','cancelled'=>'Annulée'];
        $pr = ['routine'=>'gray','urgent'=>'amber','stat'=>'red'];
        $pl = ['routine'=>'Routine','urgent'=>'Urgent','stat'=>'STAT'];
        $c  = $sc[$order->status] ?? 'gray';
        $cp = $pr[$order->priority] ?? 'gray';
    @endphp

    <div class="bg-white border border-gray-100 rounded-xl shadow-sm p-6">
        <div class="flex items-start justify-between gap-4 mb-5">
            <div>
                <p class="text-xs text-gray-400 font-mono">{{ $order->number }}</p>
                <h2 class="text-lg font-semibold text-gray-900 mt-0.5">Demande d'analyses</h2>
                <p class="text-sm text-gray-500 mt-1">
                    Patient : <span class="font-medium text-gray-700">{{ $order->patient?->full_name ?? '—' }}</span>
                </p>
                @if($order->medecin)
                <p class="text-sm text-gray-500">
                    Prescrit par : <span class="font-medium text-gray-700">{{ $order->medecin->full_name }}</span>
                </p>
                @endif
                <p class="text-sm text-gray-500">
                    Créée le {{ $order->created_at->translatedFormat('d M Y') }}
                </p>
            </div>
            <div class="flex flex-col items-end gap-2 shrink-0">
                <span class="inline-flex px-3 py-1 rounded-full text-sm font-medium bg-{{ $c }}-100 text-{{ $c }}-800">
                    {{ $sl[$order->status] ?? $order->status }}
                </span>
                <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-medium bg-{{ $cp }}-100 text-{{ $cp }}-700">
                    {{ $pl[$order->priority] ?? $order->priority }}
                </span>
            </div>
        </div>

        @if($order->clinical_info)
        <div class="mb-5 bg-blue-50 rounded-lg p-4">
            <p class="text-xs font-medium text-blue-700 mb-1">Informations cliniques</p>
            <p class="text-sm text-blue-900">{{ $order->clinical_info }}</p>
        </div>
        @endif

        @if($order->analyses && count($order->analyses))
        <div class="mb-5">
            <h3 class="text-sm font-semibold text-gray-700 uppercase tracking-wide mb-3">Analyses demandées</h3>
            <div class="space-y-2">
                @foreach($order->analyses as $analysis)
                <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-lg">
                    <svg class="w-4 h-4 text-blue-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                    <span class="text-sm text-gray-800">{{ is_array($analysis) ? ($analysis['name'] ?? $analysis) : $analysis }}</span>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        @if($order->notes)
        <div class="mb-5 bg-amber-50 rounded-lg p-4">
            <p class="text-xs font-medium text-amber-700 mb-1">Notes</p>
            <p class="text-sm text-amber-900">{{ $order->notes }}</p>
        </div>
        @endif

        <div class="grid grid-cols-2 gap-4 text-sm text-gray-500 mb-5">
            @if($order->received_at)
            <div>
                <span class="text-xs text-gray-400 block">Reçue le</span>
                <span class="text-gray-700">{{ $order->received_at->translatedFormat('d M Y à H:i') }}</span>
            </div>
            @endif
            @if($order->completed_at)
            <div>
                <span class="text-xs text-gray-400 block">Complétée le</span>
                <span class="text-gray-700">{{ $order->completed_at->translatedFormat('d M Y à H:i') }}</span>
            </div>
            @endif
        </div>

        @if($order->status === 'pending')
        <div class="pt-5 border-t border-gray-100 flex gap-3">
            <form method="POST" action="{{ route('laboratoire.orders.accept', $order) }}">
                @csrf
                <button class="px-4 py-2 text-sm bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium">
                    Prendre en charge
                </button>
            </form>
        </div>
        @elseif($order->status === 'in_progress')
        <div class="pt-5 border-t border-gray-100">
            <a href="{{ route('laboratoire.results.create', ['order_id' => $order->id]) }}"
               class="px-4 py-2 text-sm bg-green-600 text-white rounded-lg hover:bg-green-700 font-medium inline-block">
                Saisir les résultats
            </a>
        </div>
        @endif
    </div>

    {{-- Results --}}
    @if($order->results->isNotEmpty())
    <div class="bg-white border border-gray-100 rounded-xl shadow-sm p-5">
        <h3 class="text-base font-semibold text-gray-900 mb-3">Résultats ({{ $order->results->count() }})</h3>
        <div class="space-y-3">
            @foreach($order->results as $result)
            @php
                $fc = ['N'=>'gray','H'=>'red','L'=>'blue','C'=>'purple'];
                $fl = ['N'=>'Normal','H'=>'Élevé','L'=>'Bas','C'=>'Critique'];
                $fcs = $fc[$result->flag] ?? 'gray';
            @endphp
            <div class="border border-gray-100 rounded-lg p-4">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="font-medium text-gray-900">{{ $result->analysis_name }}</p>
                        <p class="text-lg font-bold text-gray-800 mt-0.5">
                            {{ $result->result_value }}
                            @if($result->unit) <span class="text-sm font-normal text-gray-500">{{ $result->unit }}</span> @endif
                        </p>
                        @if($result->reference_range)
                            <p class="text-xs text-gray-400 mt-0.5">Ref : {{ $result->reference_range }}</p>
                        @endif
                    </div>
                    @if($result->flag)
                    <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium bg-{{ $fcs }}-100 text-{{ $fcs }}-700 shrink-0">
                        {{ $fl[$result->flag] ?? $result->flag }}
                    </span>
                    @endif
                </div>
                @if($result->interpretation)
                    <p class="text-xs text-gray-500 mt-2 italic">{{ $result->interpretation }}</p>
                @endif
            </div>
            @endforeach
        </div>
    </div>
    @endif

    <div class="flex items-center gap-4">
        <a href="{{ route('laboratoire.orders.index') }}" class="text-sm text-gray-500 hover:text-gray-700">← Retour</a>
    </div>
</div>
@endsection
