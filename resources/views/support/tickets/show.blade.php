@extends('layouts.dashboard')
@section('title', 'Ticket')
@section('page-title', 'Ticket support')
@section('content')
<div class="py-6 space-y-6 max-w-3xl">
    @if(session('success'))
        <div class="p-3 bg-green-50 border border-green-200 text-green-700 rounded-lg text-sm">{{ session('success') }}</div>
    @endif

    @php
        $sc = ['open'=>'sky','in_progress'=>'amber','resolved'=>'green','closed'=>'gray'];
        $sl = ['open'=>'Ouvert','in_progress'=>'En cours','resolved'=>'Résolu','closed'=>'Fermé'];
        $pc = ['low'=>'gray','medium'=>'amber','high'=>'orange','urgent'=>'red'];
        $pl = ['low'=>'Bas','medium'=>'Moyen','high'=>'Élevé','urgent'=>'Urgent'];
        $c  = $sc[$ticket->status] ?? 'gray';
        $cp = $pc[$ticket->priority] ?? 'gray';
    @endphp

    {{-- Header --}}
    <div class="bg-white border border-gray-100 rounded-xl shadow-sm p-6">
        <div class="flex items-start justify-between gap-4 mb-4">
            <div>
                <p class="text-xs text-gray-400 font-mono">{{ $ticket->number }}</p>
                <h2 class="text-lg font-semibold text-gray-900 mt-0.5">{{ $ticket->subject }}</h2>
                <div class="flex flex-wrap gap-2 mt-2">
                    <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium bg-{{ $c }}-100 text-{{ $c }}-800">
                        {{ $sl[$ticket->status] ?? $ticket->status }}
                    </span>
                    <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium bg-{{ $cp }}-100 text-{{ $cp }}-800">
                        {{ $pl[$ticket->priority] ?? $ticket->priority }}
                    </span>
                    @if($ticket->category)
                    <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-600">
                        {{ $ticket->category }}
                    </span>
                    @endif
                </div>
                <p class="text-xs text-gray-500 mt-2">
                    Soumis par <span class="font-medium">{{ $ticket->user->name }}</span>
                    le {{ $ticket->created_at->translatedFormat('d M Y à H:i') }}
                </p>
            </div>
        </div>

        {{-- Assignment & actions --}}
        <div class="flex flex-wrap gap-3 pt-4 border-t border-gray-100">
            {{-- Assign --}}
            <form method="POST" action="{{ route('support.tickets.assign', $ticket) }}" class="flex items-center gap-2">
                @csrf
                <select name="assigned_to" class="border border-gray-300 rounded-lg px-3 py-1.5 text-sm focus:ring-2 focus:ring-sky-500 focus:outline-none">
                    <option value="">Assigner à…</option>
                    @foreach(App\Models\User::role('support_client')->get() as $agent)
                    <option value="{{ $agent->id }}" {{ $ticket->assigned_to == $agent->id ? 'selected' : '' }}>
                        {{ $agent->name }}
                    </option>
                    @endforeach
                </select>
                <button class="px-3 py-1.5 bg-gray-100 text-gray-700 rounded-lg text-sm hover:bg-gray-200">Assigner</button>
            </form>

            @if(!in_array($ticket->status, ['resolved','closed']))
            <form method="POST" action="{{ route('support.tickets.resolve', $ticket) }}">
                @csrf
                <button class="px-3 py-1.5 bg-green-50 text-green-700 rounded-lg text-sm font-medium hover:bg-green-100">Marquer résolu</button>
            </form>
            <form method="POST" action="{{ route('support.tickets.close', $ticket) }}">
                @csrf
                <button class="px-3 py-1.5 bg-gray-100 text-gray-600 rounded-lg text-sm hover:bg-gray-200">Fermer</button>
            </form>
            @endif
        </div>
    </div>

    {{-- Conversation thread --}}
    <div class="bg-white border border-gray-100 rounded-xl shadow-sm p-5">
        <h3 class="text-base font-semibold text-gray-900 mb-4">Conversation</h3>

        @if($ticket->messages->isEmpty())
            <p class="text-sm text-gray-400 text-center py-6">Aucun message pour l'instant.</p>
        @else
        <div class="space-y-4">
            @foreach($ticket->messages as $msg)
            @php
                $isMe = $msg->user_id === auth()->id();
                $isInternal = $msg->is_internal;
            @endphp
            <div class="flex gap-3 {{ $isMe ? 'flex-row-reverse' : '' }}">
                <div class="w-8 h-8 rounded-full bg-{{ $isMe ? 'sky' : 'gray' }}-100 flex items-center justify-center text-{{ $isMe ? 'sky' : 'gray' }}-700 font-semibold text-sm shrink-0">
                    {{ strtoupper(substr($msg->user->name ?? '?', 0, 1)) }}
                </div>
                <div class="max-w-md">
                    <div class="flex items-center gap-2 mb-1 {{ $isMe ? 'flex-row-reverse' : '' }}">
                        <p class="text-xs font-medium text-gray-700">{{ $msg->user->name ?? 'Utilisateur' }}</p>
                        <p class="text-xs text-gray-400">{{ $msg->created_at->format('d/m/Y H:i') }}</p>
                        @if($isInternal)
                        <span class="inline-flex px-1.5 py-0.5 rounded text-xs font-medium bg-violet-100 text-violet-700">Interne</span>
                        @endif
                    </div>
                    <div class="rounded-2xl px-4 py-3 text-sm
                        {{ $isMe ? 'bg-sky-600 text-white rounded-tr-sm' : ($isInternal ? 'bg-violet-50 text-violet-900 border border-violet-100 rounded-tl-sm' : 'bg-gray-100 text-gray-800 rounded-tl-sm') }}">
                        {{ $msg->body }}
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @endif

        {{-- Reply form --}}
        @if(!in_array($ticket->status, ['closed']))
        <form method="POST" action="{{ route('support.tickets.reply', $ticket) }}" class="mt-5 pt-5 border-t border-gray-100 space-y-3">
            @csrf
            <textarea name="body" rows="3" required
                      placeholder="Votre réponse…"
                      class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-sky-500 focus:outline-none resize-none">{{ old('body') }}</textarea>
            @error('body')<p class="text-xs text-red-600">{{ $message }}</p>@enderror
            <div class="flex items-center justify-between">
                <label class="flex items-center gap-2 text-sm text-gray-600 cursor-pointer">
                    <input type="checkbox" name="is_internal" value="1" class="rounded border-gray-300 text-violet-600">
                    Note interne
                </label>
                <button class="px-4 py-2 bg-sky-600 text-white rounded-lg text-sm font-medium hover:bg-sky-700">
                    Envoyer
                </button>
            </div>
        </form>
        @else
        <p class="mt-4 text-xs text-gray-400 text-center">Ce ticket est fermé.</p>
        @endif
    </div>

    <a href="{{ route('support.tickets.index') }}" class="inline-block text-sm text-gray-500 hover:text-gray-700">← Retour aux tickets</a>
</div>
@endsection
