@extends('layouts.dashboard')
@section('title', 'Tickets support')
@section('page-title', 'Tickets support')
@section('content')
<div class="py-6">
    @if(session('success'))
        <div class="mb-4 p-4 bg-green-50 border border-green-200 rounded-xl text-green-800 text-sm">{{ session('success') }}</div>
    @endif

    {{-- Counts --}}
    <div class="flex flex-wrap gap-3 mb-6">
        <a href="{{ route('support.tickets.index', ['status'=>'open']) }}"
            class="bg-white rounded-xl border px-4 py-2 text-sm font-medium hover:border-red-300 transition-all {{ request('status')=='open' ? 'border-red-400 text-red-700 bg-red-50' : 'border-gray-200 text-gray-600' }}">
            Ouverts <span class="ml-1 font-bold">{{ $counts['open'] }}</span>
        </a>
        <a href="{{ route('support.tickets.index', ['status'=>'in_progress']) }}"
            class="bg-white rounded-xl border px-4 py-2 text-sm font-medium hover:border-yellow-300 transition-all {{ request('status')=='in_progress' ? 'border-yellow-400 text-yellow-700 bg-yellow-50' : 'border-gray-200 text-gray-600' }}">
            En cours <span class="ml-1 font-bold">{{ $counts['in_progress'] }}</span>
        </a>
        <a href="{{ route('support.tickets.index', ['status'=>'resolved']) }}"
            class="bg-white rounded-xl border px-4 py-2 text-sm font-medium hover:border-green-300 transition-all {{ request('status')=='resolved' ? 'border-green-400 text-green-700 bg-green-50' : 'border-gray-200 text-gray-600' }}">
            Résolus <span class="ml-1 font-bold">{{ $counts['resolved'] }}</span>
        </a>
        @if(request('status'))
            <a href="{{ route('support.tickets.index') }}" class="px-4 py-2 text-sm text-gray-400 hover:text-gray-600">Tous</a>
        @endif
    </div>

    {{-- Filters --}}
    <form method="GET" class="flex flex-wrap gap-3 mb-5">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Sujet, N° ticket…"
            class="flex-1 min-w-[200px] rounded-lg border-gray-300 text-sm shadow-sm focus:ring-sky-500 focus:border-sky-500">
        <select name="priority" class="rounded-lg border-gray-300 text-sm shadow-sm focus:ring-sky-500 focus:border-sky-500">
            <option value="">Toutes priorités</option>
            @foreach(['low'=>'Faible','normal'=>'Normale','high'=>'Haute','urgent'=>'Urgente'] as $val=>$label)
                <option value="{{ $val }}" {{ request('priority')==$val ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
        </select>
        <select name="category" class="rounded-lg border-gray-300 text-sm shadow-sm focus:ring-sky-500 focus:border-sky-500">
            <option value="">Toutes catégories</option>
            @foreach(['general'=>'Général','payment'=>'Paiement','technical'=>'Technique','medical'=>'Médical'] as $val=>$label)
                <option value="{{ $val }}" {{ request('category')==$val ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
        </select>
        <button type="submit" class="px-4 py-2 bg-sky-600 text-white rounded-lg text-sm font-medium hover:bg-sky-700">Filtrer</button>
    </form>

    @if($tickets->isEmpty())
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-12 text-center">
            <p class="text-gray-400 text-sm">Aucun ticket trouvé.</p>
        </div>
    @else
        <div class="space-y-3">
            @foreach($tickets as $ticket)
            @php
                $pc = ['low'=>'gray','normal'=>'blue','high'=>'orange','urgent'=>'red'];
                $pl = ['low'=>'Faible','normal'=>'Normale','high'=>'Haute','urgent'=>'Urgente'];
                $sc = ['open'=>'red','in_progress'=>'yellow','waiting'=>'purple','resolved'=>'green','closed'=>'gray'];
                $sl = ['open'=>'Ouvert','in_progress'=>'En cours','waiting'=>'En attente','resolved'=>'Résolu','closed'=>'Fermé'];
                $p = $pc[$ticket->priority] ?? 'gray';
                $s = $sc[$ticket->status] ?? 'gray';
            @endphp
            <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5 hover:border-sky-200 transition-all">
                <div class="flex items-start gap-4">
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center gap-2 mb-1 flex-wrap">
                            <span class="font-mono text-xs text-gray-400">{{ $ticket->number }}</span>
                            <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium bg-{{ $p }}-100 text-{{ $p }}-800">
                                {{ $pl[$ticket->priority] ?? $ticket->priority }}
                            </span>
                            <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium bg-{{ $s }}-100 text-{{ $s }}-800">
                                {{ $sl[$ticket->status] ?? $ticket->status }}
                            </span>
                        </div>
                        <p class="font-semibold text-gray-900 truncate">{{ $ticket->subject }}</p>
                        <p class="text-xs text-gray-500 mt-0.5">
                            {{ $ticket->user?->name }} — {{ $ticket->created_at->diffForHumans() }}
                            @if($ticket->assignee) · Assigné à {{ $ticket->assignee->name }}@endif
                        </p>
                    </div>
                    <div class="flex gap-2 shrink-0">
                        <a href="{{ route('support.tickets.show', $ticket) }}"
                            class="text-xs px-3 py-1.5 bg-sky-50 text-sky-700 rounded-lg hover:bg-sky-100 font-medium">
                            Voir
                        </a>
                        @if($ticket->status === 'in_progress')
                            <form method="POST" action="{{ route('support.tickets.resolve', $ticket) }}">
                                @csrf
                                <button class="text-xs px-3 py-1.5 bg-green-50 text-green-700 rounded-lg hover:bg-green-100 font-medium">
                                    Résoudre
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        <div class="mt-4">{{ $tickets->links() }}</div>
    @endif
</div>
@endsection
