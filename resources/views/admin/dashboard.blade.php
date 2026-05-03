@extends('layouts.dashboard')
@section('title', 'Administration')
@section('page-title', 'Tableau de bord — Administration')
@section('content')

    <div class="py-6">

        {{-- Stats cards --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500 font-medium">Utilisateurs totaux</p>
                        <p class="text-3xl font-bold text-gray-900 mt-1">{{ number_format($stats['total_users']) }}</p>
                    </div>
                    <div class="bg-sky-100 rounded-full p-3">
                        <svg class="w-6 h-6 text-sky-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                        </svg>
                    </div>
                </div>
                <p class="text-xs text-green-600 mt-2">
                    <span class="font-medium">{{ $stats['active_users'] }}</span> vérifiés
                </p>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500 font-medium">Rôles configurés</p>
                        <p class="text-3xl font-bold text-gray-900 mt-1">{{ $stats['total_roles'] }}</p>
                    </div>
                    <div class="bg-indigo-100 rounded-full p-3">
                        <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                    </div>
                </div>
                <p class="text-xs text-gray-400 mt-2">12 rôles LOBIKO</p>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500 font-medium">Activités récentes</p>
                        <p class="text-3xl font-bold text-gray-900 mt-1">{{ $stats['recent_activities']->count() }}</p>
                    </div>
                    <div class="bg-green-100 rounded-full p-3">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                        </svg>
                    </div>
                </div>
                <a href="{{ route('admin.audit.index') }}" class="text-xs text-sky-600 hover:underline mt-2 block">Voir le journal d'audit →</a>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500 font-medium">Version</p>
                        <p class="text-xl font-bold text-gray-900 mt-1">LOBIKO v1.0</p>
                    </div>
                    <div class="bg-orange-100 rounded-full p-3">
                        <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                    </div>
                </div>
                <p class="text-xs text-gray-400 mt-2">{{ config('lobiko.country') }}</p>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

            {{-- Users per role --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-base font-semibold text-gray-900">Utilisateurs par rôle</h3>
                    <a href="{{ route('admin.users.index') }}" class="text-xs text-sky-600 hover:underline">Voir tous →</a>
                </div>
                <div class="space-y-3">
                    @foreach($usersPerRole as $role)
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-gray-600">{{ user_role_label($role->name) }}</span>
                            <div class="flex items-center space-x-2">
                                <div class="w-24 bg-gray-100 rounded-full h-1.5">
                                    @php $pct = $stats['total_users'] > 0 ? ($role->users_count / $stats['total_users']) * 100 : 0; @endphp
                                    <div class="bg-sky-500 h-1.5 rounded-full" style="width: {{ $pct }}%"></div>
                                </div>
                                <span class="text-sm font-medium text-gray-900 w-6 text-right">{{ $role->users_count }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Recent users --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-base font-semibold text-gray-900">Derniers inscrits</h3>
                    <a href="{{ route('admin.users.index') }}" class="text-xs text-sky-600 hover:underline">Voir tous →</a>
                </div>
                <div class="space-y-3">
                    @foreach($recentUsers as $user)
                        <div class="flex items-center space-x-3">
                            <img src="{{ lobiko_avatar($user->name) }}" alt="{{ $user->name }}" class="h-8 w-8 rounded-full">
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-gray-900 truncate">{{ $user->name }}</p>
                                <p class="text-xs text-gray-500 truncate">{{ $user->email }}</p>
                            </div>
                            <span class="text-xs text-gray-400">{{ time_ago($user->created_at) }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Recent audit activities --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 lg:col-span-2">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-base font-semibold text-gray-900">Journal d'activité récent</h3>
                    <a href="{{ route('admin.audit.index') }}" class="text-xs text-sky-600 hover:underline">Voir tout →</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b border-gray-100">
                                <th class="pb-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Événement</th>
                                <th class="pb-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Description</th>
                                <th class="pb-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Utilisateur</th>
                                <th class="pb-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @forelse($stats['recent_activities'] as $activity)
                                <tr>
                                    <td class="py-2">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-blue-100 text-blue-800">
                                            {{ $activity->event ?? 'log' }}
                                        </span>
                                    </td>
                                    <td class="py-2 text-gray-700">{{ Str::limit($activity->description, 60) }}</td>
                                    <td class="py-2 text-gray-500">{{ $activity->causer?->name ?? 'Système' }}</td>
                                    <td class="py-2 text-gray-400 text-xs">{{ time_ago($activity->created_at) }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="py-4 text-center text-gray-400 text-sm">Aucune activité récente.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
