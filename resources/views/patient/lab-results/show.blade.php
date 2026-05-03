@extends('layouts.dashboard')
@section('title', 'Résultats de laboratoire')
@section('page-title', 'Résultats de laboratoire')
@section('content')
<div class="py-6 space-y-6 max-w-3xl">
    @php
        $sc = ['pending'=>'amber','accepted'=>'sky','in_progress'=>'violet','completed'=>'green'];
        $sl = ['pending'=>'En attente','accepted'=>'Accepté','in_progress'=>'En cours','completed'=>'Disponible'];
        $c  = $sc[$order->status] ?? 'gray';
    @endphp

    <div class="bg-white border border-gray-100 rounded-xl shadow-sm p-6">
        <div class="flex items-start justify-between gap-4 mb-4">
            <div>
                <h2 class="text-lg font-semibold text-gray-900">Prescription de laboratoire</h2>
                <p class="text-sm text-gray-500 mt-1">
                    Prescrit par Dr {{ $order->medecin?->full_name }} —
                    {{ $order->created_at->translatedFormat('d M Y') }}
                </p>
                @if($order->structure)
                    <p class="text-xs text-gray-400 mt-0.5">{{ $order->structure->name }}</p>
                @endif
            </div>
            <span class="inline-flex px-3 py-1 rounded-full text-sm font-medium bg-{{ $c }}-100 text-{{ $c }}-800 shrink-0">
                {{ $sl[$order->status] ?? $order->status }}
            </span>
        </div>

        @if($order->test_types)
        <div class="bg-gray-50 rounded-lg p-4 mb-4">
            <p class="text-xs text-gray-500 mb-1">Types d'analyses</p>
            <p class="text-sm text-gray-800">{{ $order->test_types }}</p>
        </div>
        @endif

        @if($order->clinical_notes)
        <div class="bg-blue-50 rounded-lg p-4">
            <p class="text-xs text-blue-600 font-medium mb-1">Notes cliniques</p>
            <p class="text-sm text-blue-900">{{ $order->clinical_notes }}</p>
        </div>
        @endif
    </div>

    @if($order->results->isNotEmpty())
    <div class="bg-white border border-gray-100 rounded-xl shadow-sm p-6">
        <h3 class="text-base font-semibold text-gray-900 mb-4">Résultats</h3>
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead>
                    <tr class="text-xs text-gray-500 uppercase border-b border-gray-100">
                        <th class="pb-2 text-left">Analyse</th>
                        <th class="pb-2 text-right">Résultat</th>
                        <th class="pb-2 text-center">Unité</th>
                        <th class="pb-2 text-center">Norme</th>
                        <th class="pb-2 text-center">Interprétation</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach($order->results as $result)
                    @php
                        $fc = ['N'=>'gray','H'=>'red','L'=>'sky','C'=>'red'];
                        $fl = ['N'=>'Normal','H'=>'Élevé','L'=>'Bas','C'=>'Critique'];
                        $fc_color = $fc[$result->flag ?? 'N'] ?? 'gray';
                    @endphp
                    <tr>
                        <td class="py-3 font-medium text-gray-900">{{ $result->analysis_name }}</td>
                        <td class="py-3 text-right">
                            <span class="font-semibold text-{{ $result->flag && $result->flag !== 'N' ? $fc_color.'-700' : 'gray-900' }}">
                                {{ $result->result_value ?? '—' }}
                            </span>
                        </td>
                        <td class="py-3 text-center text-gray-500">{{ $result->unit ?? '—' }}</td>
                        <td class="py-3 text-center text-gray-500 text-xs">{{ $result->reference_range ?? '—' }}</td>
                        <td class="py-3 text-center">
                            @if($result->flag)
                            <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium bg-{{ $fc_color }}-100 text-{{ $fc_color }}-800">
                                {{ $fl[$result->flag] ?? $result->flag }}
                            </span>
                            @else
                            <span class="text-gray-400">—</span>
                            @endif
                        </td>
                    </tr>
                    @if($result->interpretation)
                    <tr>
                        <td colspan="5" class="pb-3 text-xs text-amber-700 bg-amber-50 rounded px-2 -mt-1">{{ $result->interpretation }}</td>
                    </tr>
                    @endif
                    @endforeach
                </tbody>
            </table>
        </div>

        @php $validated = $order->results->where('status','validated'); @endphp
        @if($validated->isNotEmpty())
        <p class="text-xs text-green-600 mt-4">✓ Résultats validés par le laboratoire</p>
        @endif
    </div>
    @else
    <div class="bg-white border border-amber-100 rounded-xl shadow-sm p-6 text-center">
        <p class="text-amber-700 text-sm">Les résultats ne sont pas encore disponibles.</p>
    </div>
    @endif

    <a href="{{ route('patient.lab-results.index') }}" class="inline-block text-sm text-gray-500 hover:text-gray-700">← Retour aux résultats</a>
</div>
@endsection
