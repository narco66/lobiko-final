@extends('layouts.dashboard')
@section('title', "Demandes d'analyse")
@section('page-title', "Demandes d'analyse")
@section('content')
<div class="py-6">
    @if(session('success'))
        <div class="mb-4 p-4 bg-green-50 border border-green-200 rounded-xl text-green-800 text-sm">{{ session('success') }}</div>
    @endif

    <form method="GET" class="flex flex-wrap gap-3 mb-5">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Patient, N° demande…"
            class="flex-1 min-w-[200px] rounded-lg border-gray-300 text-sm shadow-sm focus:ring-sky-500 focus:border-sky-500">
        <select name="status" class="rounded-lg border-gray-300 text-sm shadow-sm focus:ring-sky-500 focus:border-sky-500">
            <option value="">Tous les statuts</option>
            @foreach(['pending'=>'En attente','in_progress'=>'En cours','completed'=>'Terminé','cancelled'=>'Annulé'] as $val=>$label)
                <option value="{{ $val }}" {{ request('status')==$val ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
        </select>
        <select name="priority" class="rounded-lg border-gray-300 text-sm shadow-sm focus:ring-sky-500 focus:border-sky-500">
            <option value="">Toutes priorités</option>
            <option value="normal" {{ request('priority')=='normal' ? 'selected' : '' }}>Normale</option>
            <option value="urgent" {{ request('priority')=='urgent' ? 'selected' : '' }}>Urgente</option>
        </select>
        <button type="submit" class="px-4 py-2 bg-sky-600 text-white rounded-lg text-sm font-medium hover:bg-sky-700">Filtrer</button>
    </form>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-gray-100 bg-gray-50 text-left">
                    <th class="px-5 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">N°</th>
                    <th class="px-5 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">Patient</th>
                    <th class="px-5 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">Analyses demandées</th>
                    <th class="px-5 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">Priorité</th>
                    <th class="px-5 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">Statut</th>
                    <th class="px-5 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($orders as $order)
                @php
                    $sc = ['pending'=>'yellow','in_progress'=>'blue','completed'=>'green','cancelled'=>'red'];
                    $sl = ['pending'=>'En attente','in_progress'=>'En cours','completed'=>'Terminé','cancelled'=>'Annulé'];
                    $cs = $sc[$order->status] ?? 'gray';
                @endphp
                <tr class="hover:bg-gray-50">
                    <td class="px-5 py-3 font-mono text-xs text-gray-600">{{ $order->number }}</td>
                    <td class="px-5 py-3 font-medium text-gray-900">{{ $order->patient?->full_name }}</td>
                    <td class="px-5 py-3">
                        <div class="flex flex-wrap gap-1">
                            @foreach(array_slice((array)$order->analyses, 0, 3) as $a)
                                <span class="inline-flex px-1.5 py-0.5 rounded text-xs bg-gray-100 text-gray-700">{{ $a }}</span>
                            @endforeach
                            @if(count((array)$order->analyses) > 3)
                                <span class="text-xs text-gray-400">+{{ count((array)$order->analyses) - 3 }}</span>
                            @endif
                        </div>
                    </td>
                    <td class="px-5 py-3">
                        <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium {{ $order->priority === 'urgent' ? 'bg-red-100 text-red-800' : 'bg-gray-100 text-gray-700' }}">
                            {{ $order->priority === 'urgent' ? 'Urgent' : 'Normal' }}
                        </span>
                    </td>
                    <td class="px-5 py-3">
                        <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium bg-{{ $cs }}-100 text-{{ $cs }}-800">
                            {{ $sl[$order->status] ?? $order->status }}
                        </span>
                    </td>
                    <td class="px-5 py-3">
                        <div class="flex gap-2">
                            @if($order->status === 'pending')
                                <form method="POST" action="{{ route('laboratoire.orders.accept', $order) }}">
                                    @csrf
                                    <button class="text-xs text-green-600 hover:text-green-800 font-medium">Prendre en charge</button>
                                </form>
                            @endif
                            @if($order->status === 'in_progress')
                                <a href="{{ route('laboratoire.results.create', ['order_id' => $order->id]) }}"
                                    class="text-xs text-sky-600 hover:text-sky-800 font-medium">Saisir résultats</a>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="px-5 py-12 text-center text-gray-400">Aucune demande trouvée.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $orders->links() }}</div>
</div>
@endsection
