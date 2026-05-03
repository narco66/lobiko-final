@extends('layouts.dashboard')

@section('title', 'Roles & Permissions')
@section('page-title', 'Roles & Permissions')

@section('content')
@php
    $totalPermissions = $permissions->flatten()->count();
    $totalAssignments = $roles->sum(fn ($role) => $role->permissions->count());
    $topRole = $roles->sortByDesc('users_count')->first();
@endphp

<div class="py-6 space-y-6">
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white border border-gray-100 rounded-lg shadow-sm p-5">
            <p class="text-sm text-gray-500">Roles</p>
            <p class="mt-2 text-3xl font-semibold text-gray-900">{{ $roles->count() }}</p>
        </div>
        <div class="bg-white border border-gray-100 rounded-lg shadow-sm p-5">
            <p class="text-sm text-gray-500">Permissions</p>
            <p class="mt-2 text-3xl font-semibold text-sky-600">{{ $totalPermissions }}</p>
        </div>
        <div class="bg-white border border-gray-100 rounded-lg shadow-sm p-5">
            <p class="text-sm text-gray-500">Role le plus utilise</p>
            <p class="mt-2 text-lg font-semibold text-gray-900 truncate">
                {{ $topRole ? user_role_label($topRole->name) : 'Aucun role' }}
            </p>
            <p class="mt-1 text-sm text-gray-500">{{ $topRole?->users_count ?? 0 }} utilisateur(s)</p>
        </div>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-12 gap-6 items-start">
        <section class="xl:col-span-5 bg-white border border-gray-100 rounded-lg shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
                <div>
                    <h2 class="text-base font-semibold text-gray-900">Roles systeme</h2>
                    <p class="mt-1 text-sm text-gray-500">Utilisateurs et permissions assignees par role.</p>
                </div>
                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-700">
                    {{ $totalAssignments }} liens
                </span>
            </div>

            <div class="divide-y divide-gray-100">
                @forelse($roles as $role)
                    @php
                        $permissionCount = $role->permissions->count();
                        $ratio = $totalPermissions > 0 ? min(100, round(($permissionCount / $totalPermissions) * 100)) : 0;
                    @endphp
                    <article class="p-5 hover:bg-gray-50">
                        <div class="flex items-start justify-between gap-4">
                            <div class="min-w-0">
                                <h3 class="text-sm font-semibold text-gray-900 truncate">{{ user_role_label($role->name) }}</h3>
                                <p class="mt-1 text-xs text-gray-500">{{ $role->name }}</p>
                            </div>
                            <div class="text-right flex-shrink-0">
                                <p class="text-sm font-semibold text-gray-900">{{ $role->users_count }}</p>
                                <p class="text-xs text-gray-500">utilisateur(s)</p>
                            </div>
                        </div>

                        <div class="mt-4">
                            <div class="flex items-center justify-between text-xs text-gray-500 mb-1">
                                <span>{{ $permissionCount }} permission(s)</span>
                                <span>{{ $ratio }}%</span>
                            </div>
                            <div class="h-2 rounded-full bg-gray-100 overflow-hidden">
                                <div class="h-2 rounded-full {{ $role->name === 'super_admin' ? 'bg-green-500' : 'bg-sky-500' }}" style="width: {{ $ratio }}%"></div>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="p-8 text-center text-sm text-gray-500">Aucun role trouve.</div>
                @endforelse
            </div>
        </section>

        <section class="xl:col-span-7 bg-white border border-gray-100 rounded-lg shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-100">
                <h2 class="text-base font-semibold text-gray-900">Catalogue des permissions</h2>
                <p class="mt-1 text-sm text-gray-500">Permissions regroupees par domaine fonctionnel.</p>
            </div>

            <div class="divide-y divide-gray-100">
                @forelse($permissions as $group => $perms)
                    <div class="p-5">
                        <div class="flex items-center justify-between gap-4 mb-3">
                            <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wider">{{ ucfirst($group) }}</h3>
                            <span class="text-xs font-medium text-gray-500">{{ $perms->count() }} permission(s)</span>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-2">
                            @foreach($perms as $perm)
                                <span class="inline-flex items-center justify-between gap-3 rounded-lg border border-gray-100 bg-gray-50 px-3 py-2 text-xs text-gray-700">
                                    <span class="truncate">{{ $perm->name }}</span>
                                    <span class="h-1.5 w-1.5 rounded-full bg-sky-500 flex-shrink-0"></span>
                                </span>
                            @endforeach
                        </div>
                    </div>
                @empty
                    <div class="p-8 text-center text-sm text-gray-500">Aucune permission trouvee.</div>
                @endforelse
            </div>
        </section>
    </div>
</div>
@endsection
