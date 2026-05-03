@extends('layouts.dashboard')

@section('title', 'Notifications')
@section('page-title', 'Notifications')

@section('content')
@php
    $unreadCount = $notifications->getCollection()->whereNull('read_at')->count();
    $readCount = $notifications->getCollection()->whereNotNull('read_at')->count();
@endphp

<div class="py-6 space-y-6">
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white border border-gray-100 rounded-lg shadow-sm p-5">
            <p class="text-sm text-gray-500">Total</p>
            <p class="mt-2 text-3xl font-semibold text-gray-900">{{ $notifications->total() }}</p>
        </div>
        <div class="bg-white border border-sky-100 rounded-lg shadow-sm p-5">
            <p class="text-sm text-sky-700">Non lues sur cette page</p>
            <p class="mt-2 text-3xl font-semibold text-sky-700">{{ $unreadCount }}</p>
        </div>
        <div class="bg-white border border-gray-100 rounded-lg shadow-sm p-5">
            <p class="text-sm text-gray-500">Lues sur cette page</p>
            <p class="mt-2 text-3xl font-semibold text-gray-700">{{ $readCount }}</p>
        </div>
    </div>

    <section class="bg-white border border-gray-100 rounded-lg shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-100 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-base font-semibold text-gray-900">Centre de notifications</h2>
                <p class="mt-1 text-sm text-gray-500">{{ $notifications->total() }} notification(s) dans votre historique.</p>
            </div>
            <form method="POST" action="{{ route('notifications.read-all') }}">
                @csrf
                <button type="submit" class="inline-flex items-center px-4 py-2 bg-sky-600 text-white rounded-lg text-sm font-medium hover:bg-sky-700 focus:outline-none focus:ring-2 focus:ring-sky-500 focus:ring-offset-2">
                    Tout marquer comme lu
                </button>
            </form>
        </div>

        <div class="divide-y divide-gray-100">
            @forelse($notifications as $notification)
                @php
                    $isUnread = is_null($notification->read_at);
                    $title = $notification->data['title'] ?? 'Notification';
                    $message = $notification->data['message'] ?? '';
                @endphp
                <article class="p-5 {{ $isUnread ? 'bg-sky-50/70' : 'bg-white' }}">
                    <div class="flex flex-col gap-4 md:flex-row md:items-start md:justify-between">
                        <div class="flex items-start gap-4 min-w-0">
                            <div class="h-10 w-10 rounded-lg {{ $isUnread ? 'bg-sky-600 text-white' : 'bg-gray-100 text-gray-500' }} flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                                </svg>
                            </div>
                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <h3 class="text-sm font-semibold text-gray-900">{{ $title }}</h3>
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium {{ $isUnread ? 'bg-sky-100 text-sky-700' : 'bg-gray-100 text-gray-600' }}">
                                        {{ $isUnread ? 'Non lue' : 'Lue' }}
                                    </span>
                                </div>
                                @if($message !== '')
                                    <p class="mt-1 text-sm text-gray-600">{{ $message }}</p>
                                @endif
                                <p class="mt-2 text-xs text-gray-500">{{ time_ago($notification->created_at) }}</p>
                            </div>
                        </div>

                        <div class="flex items-center gap-2 md:flex-shrink-0 md:justify-end">
                            @if($isUnread)
                                <form method="POST" action="{{ route('notifications.read', $notification->id) }}">
                                    @csrf
                                    <button type="submit" class="px-3 py-1.5 text-xs font-medium text-sky-700 bg-white border border-sky-200 rounded-lg hover:bg-sky-50">
                                        Marquer lu
                                    </button>
                                </form>
                            @endif
                            <form method="POST" action="{{ route('notifications.destroy', $notification->id) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-3 py-1.5 text-xs font-medium text-red-700 bg-white border border-red-200 rounded-lg hover:bg-red-50">
                                    Supprimer
                                </button>
                            </form>
                        </div>
                    </div>
                </article>
            @empty
                <div class="p-12 text-center">
                    <div class="bg-gray-100 rounded-lg w-16 h-16 flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                        </svg>
                    </div>
                    <p class="text-gray-700 font-medium">Aucune notification</p>
                    <p class="text-gray-500 text-sm mt-1">Les evenements importants apparaitront ici.</p>
                </div>
            @endforelse
        </div>
    </section>

    <div>
        {{ $notifications->links() }}
    </div>
</div>
@endsection
