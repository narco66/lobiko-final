@extends('layouts.dashboard')
@section('title', 'Résultats de laboratoire')
@section('page-title', 'Résultats de laboratoire')
@section('content')
<div class="py-6">
    <div class="mb-4">
        <form method="GET">
            <select name="status" onchange="this.form.submit()" class="rounded-lg border-gray-300 text-sm shadow-sm focus:ring-sky-500 focus:border-sky-500">
                <option value="">Tous les statuts</option>
                @foreach(['pending'=>'En attente','accepted'=>'Accepté','in_progress'=>'En cours','completed'=>'Résultats disponibles'] as $v=>$l)
                    <option value="{{ $v }}" {{ request('status')==$v?'selected':'' }}>{{ $l }}</option>
                @endforeach
            </select>
        </form>
    </div>

    @if($orders->isEmpty())
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-12 text-center">
        <p class="text-gray-400 text-sm">Aucune prescription de laboratoire.</p>
    </div>
    @else
    <div class="space-y-4">
        @foreach($orders as $order)
        @php $sc=['pending'=>'amber','accepted'=>'sky','in_progress'=>'violet','completed'=>'green']; $sl=['pending'=>'En attente','accepted'=>'Accepté','in_progress'=>'En cours','completed'=>'Disponible']; $c=$sc[$order->status]??'gray'; @endphp
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
            <div class="flex items-start justify-between gap-4 mb-3">
                <div>
                    <p class="font-semibold text-gray-900">{{ $order->test_types ?? 'Analyse de laboratoire' }}</p>
                    <p class="text-sm text-gray-500">Prescrit par Dr {{ $order->medecin?->full_name }} — {{ $order->created_at->format('d/m/Y') }}</p>
                </div>
                <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-medium bg-{{ $c }}-100 text-{{ $c }}-800 shrink-0">{{ $sl[$order->status]??$order->status }}</span>
            </div>
            @if($order->results->isNotEmpty())
            <div class="mt-3 border-t border-gray-50 pt-3">
                <p class="text-xs font-medium text-gray-500 mb-2">Résultats ({{ $order->results->count() }})</p>
                <div class="flex flex-wrap gap-2">
                    @foreach($order->results as $result)
                    @php $fc=['N'=>'gray','H'=>'red','L'=>'sky','C'=>'amber']; $fc_color=$fc[$result->flag??'N']??'gray'; @endphp
                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs bg-{{ $fc_color }}-50 text-{{ $fc_color }}-800 border border-{{ $fc_color }}-200">
                        {{ $result->analysis_name }}: <strong>{{ $result->result_value }} {{ $result->unit }}</strong>
                    </span>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
        @endforeach
    </div>
    <div class="mt-4">{{ $orders->withQueryString()->links() }}</div>
    @endif
</div>
@endsection
