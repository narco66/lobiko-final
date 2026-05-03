@extends('layouts.dashboard')

@section('title', 'Modifier l\'utilisateur')
@section('page-title', 'Modifier - ' . $user->name)

@section('content')
@php
    $currentRole = $user->getRoleNames()->first();
    $isSuspended = ! is_null($user->suspended_at);
@endphp

<div class="py-6 space-y-6">
    <div class="bg-white border border-gray-100 rounded-lg shadow-sm overflow-hidden">
        <div class="px-5 py-5 sm:px-6 flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div class="flex items-center gap-4 min-w-0">
                <img src="{{ lobiko_avatar($user->name, 64) }}" alt="{{ $user->name }}" class="h-16 w-16 rounded-lg object-cover flex-shrink-0">
                <div class="min-w-0">
                    <h2 class="text-xl font-semibold text-gray-900 truncate">{{ $user->name }}</h2>
                    <p class="text-sm text-gray-500 truncate">{{ $user->email }}</p>
                    <div class="mt-2 flex flex-wrap gap-2">
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-sky-50 text-sky-700">
                            {{ user_role_label($currentRole ?? '') }}
                        </span>
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium {{ $isSuspended ? 'bg-red-50 text-red-700' : 'bg-green-50 text-green-700' }}">
                            {{ $isSuspended ? 'Suspendu' : 'Actif' }}
                        </span>
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium {{ $user->email_verified_at ? 'bg-green-50 text-green-700' : 'bg-amber-50 text-amber-700' }}">
                            {{ $user->email_verified_at ? 'Email verifie' : 'Email non verifie' }}
                        </span>
                    </div>
                </div>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('admin.users.show', $user) }}" class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg text-sm font-medium hover:bg-gray-50">
                    Voir le profil
                </a>
                <a href="{{ route('admin.users.index') }}" class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg text-sm font-medium hover:bg-gray-50">
                    Retour
                </a>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-12 gap-6 items-start">
        <section class="xl:col-span-8 bg-white border border-gray-100 rounded-lg shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-100">
                <h3 class="text-base font-semibold text-gray-900">Informations du compte</h3>
                <p class="mt-1 text-sm text-gray-500">Modifiez l'identite, l'adresse email et le role principal de l'utilisateur.</p>
            </div>

            <form method="POST" action="{{ route('admin.users.update', $user) }}" class="p-5 space-y-5">
                @csrf
                @method('PATCH')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700">Nom complet <span class="text-red-500">*</span></label>
                        <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" required
                               class="mt-1 w-full rounded-lg border-gray-300 text-sm focus:ring-sky-500 focus:border-sky-500 @error('name') border-red-300 @enderror">
                        @error('name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700">Email <span class="text-red-500">*</span></label>
                        <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required
                               class="mt-1 w-full rounded-lg border-gray-300 text-sm focus:ring-sky-500 focus:border-sky-500 @error('email') border-red-300 @enderror">
                        @error('email')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                </div>

                <div>
                    <label for="role" class="block text-sm font-medium text-gray-700">Role <span class="text-red-500">*</span></label>
                    <select id="role" name="role" required class="mt-1 w-full rounded-lg border-gray-300 text-sm focus:ring-sky-500 focus:border-sky-500 @error('role') border-red-300 @enderror">
                        @foreach($roles as $role)
                            <option value="{{ $role->name }}" {{ old('role', $currentRole) === $role->name ? 'selected' : '' }}>
                                {{ user_role_label($role->name) }}
                            </option>
                        @endforeach
                    </select>
                    @error('role')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <div class="rounded-lg border border-amber-100 bg-amber-50 p-4">
                    <p class="text-sm font-medium text-amber-900">Impact de la modification</p>
                    <p class="mt-1 text-sm text-amber-700">Le changement de role remplace les roles actuels de cet utilisateur et peut modifier immediatement ses acces.</p>
                </div>

                <div class="flex flex-col-reverse gap-3 sm:flex-row sm:items-center sm:justify-end pt-2 border-t border-gray-100">
                    <a href="{{ route('admin.users.index') }}" class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg text-sm font-medium text-center hover:bg-gray-50">
                        Annuler
                    </a>
                    <button type="submit" class="px-4 py-2 bg-sky-600 text-white rounded-lg text-sm font-medium hover:bg-sky-700 focus:outline-none focus:ring-2 focus:ring-sky-500 focus:ring-offset-2">
                        Enregistrer les modifications
                    </button>
                </div>
            </form>
        </section>

        <aside class="xl:col-span-4 space-y-6">
            <div class="bg-white border border-gray-100 rounded-lg shadow-sm p-5">
                <h3 class="text-base font-semibold text-gray-900">Resume</h3>
                <dl class="mt-4 space-y-3 text-sm">
                    <div class="flex items-center justify-between gap-4">
                        <dt class="text-gray-500">ID</dt>
                        <dd class="font-medium text-gray-900">#{{ $user->id }}</dd>
                    </div>
                    <div class="flex items-center justify-between gap-4">
                        <dt class="text-gray-500">Inscrit le</dt>
                        <dd class="font-medium text-gray-900">{{ $user->created_at?->format('d/m/Y') }}</dd>
                    </div>
                    <div class="flex items-center justify-between gap-4">
                        <dt class="text-gray-500">Derniere mise a jour</dt>
                        <dd class="font-medium text-gray-900">{{ $user->updated_at?->format('d/m/Y') }}</dd>
                    </div>
                    <div class="flex items-center justify-between gap-4">
                        <dt class="text-gray-500">Role actuel</dt>
                        <dd class="font-medium text-gray-900">{{ user_role_label($currentRole ?? '') }}</dd>
                    </div>
                </dl>
            </div>

            @if($user->id !== auth()->id())
                <div class="bg-white border border-gray-100 rounded-lg shadow-sm p-5">
                    <h3 class="text-base font-semibold text-gray-900">Actions rapides</h3>
                    <div class="mt-4 space-y-3">
                        @if($isSuspended)
                            <form method="POST" action="{{ route('admin.users.restore', $user) }}">
                                @csrf
                                <button type="submit" class="w-full px-4 py-2 bg-green-600 text-white rounded-lg text-sm font-medium hover:bg-green-700">
                                    Reactiver le compte
                                </button>
                            </form>
                        @else
                            <form method="POST" action="{{ route('admin.users.suspend', $user) }}">
                                @csrf
                                <button type="submit" class="w-full px-4 py-2 border border-red-200 text-red-700 rounded-lg text-sm font-medium hover:bg-red-50">
                                    Suspendre le compte
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            @endif
        </aside>
    </div>
</div>
@endsection
