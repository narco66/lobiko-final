@extends('layouts.dashboard')
@section('title', 'Profil — ' . $user->name)
@section('page-title', $user->name)
@section('content')
<div class="py-6">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- User card --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <div class="text-center mb-4">
                <img src="{{ lobiko_avatar($user->name, 80) }}" alt="{{ $user->name }}" class="h-20 w-20 rounded-full mx-auto mb-3">
                <h3 class="text-lg font-semibold text-gray-900">{{ $user->name }}</h3>
                <p class="text-sm text-gray-500">{{ $user->email }}</p>
            </div>
            <div class="space-y-2 text-sm">
                <div class="flex justify-between">
                    <span class="text-gray-500">Rôle</span>
                    <span class="font-medium">{{ user_role_label($user->getRoleNames()->first() ?? '') }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500">Statut</span>
                    @if($user->email_verified_at)
                        <span class="text-green-600 font-medium">Vérifié</span>
                    @else
                        <span class="text-yellow-600 font-medium">Non vérifié</span>
                    @endif
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500">Inscrit le</span>
                    <span>{{ $user->created_at->format('d/m/Y') }}</span>
                </div>
            </div>
            <div class="mt-4 flex flex-col space-y-2">
                <a href="{{ route('admin.users.edit', $user) }}" class="w-full text-center px-4 py-2 bg-sky-600 text-white rounded-lg text-sm hover:bg-sky-700">
                    Modifier
                </a>
                @if($user->id !== auth()->id())
                    <form method="POST" action="{{ route('admin.users.destroy', $user) }}"
                          onsubmit="return confirm('Supprimer cet utilisateur ?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-full px-4 py-2 border border-red-300 text-red-600 rounded-lg text-sm hover:bg-red-50">
                            Supprimer
                        </button>
                    </form>
                @endif
            </div>
        </div>

        {{-- Activity log --}}
        <div class="lg:col-span-2 bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <h3 class="text-base font-semibold text-gray-900 mb-4">Journal d'activité</h3>
            <div class="space-y-3">
                @forelse($activities as $activity)
                    <div class="flex items-start space-x-3 text-sm">
                        <div class="flex-shrink-0 mt-0.5">
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-blue-100 text-blue-800">
                                {{ $activity->event ?? 'log' }}
                            </span>
                        </div>
                        <div class="flex-1">
                            <p class="text-gray-700">{{ $activity->description }}</p>
                            <p class="text-xs text-gray-400 mt-0.5">{{ time_ago($activity->created_at) }}</p>
                        </div>
                    </div>
                @empty
                    <p class="text-gray-400 text-sm text-center py-8">Aucune activité enregistrée.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
