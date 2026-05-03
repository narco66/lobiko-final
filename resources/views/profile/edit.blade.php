@extends('layouts.dashboard')

@section('title', 'Mon profil')
@section('page-title', 'Mon profil')

@section('content')
<div class="py-6 space-y-6">
    <div class="bg-white border border-gray-100 shadow-sm rounded-lg overflow-hidden">
        <div class="px-5 py-5 sm:px-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex items-center gap-4 min-w-0">
                <img src="{{ lobiko_avatar($user->name, 64) }}" alt="{{ $user->name }}" class="h-16 w-16 rounded-lg object-cover flex-shrink-0">
                <div class="min-w-0">
                    <h2 class="text-xl font-semibold text-gray-900 truncate">{{ $user->name }}</h2>
                    <p class="text-sm text-gray-500 truncate">{{ $user->email }}</p>
                    <div class="mt-2 flex flex-wrap gap-2">
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-sky-50 text-sky-700">
                            {{ user_role_label($user->getRoleNames()->first() ?? '') }}
                        </span>
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium {{ $user->email_verified_at ? 'bg-green-50 text-green-700' : 'bg-amber-50 text-amber-700' }}">
                            {{ $user->email_verified_at ? 'Email verifie' : 'Email non verifie' }}
                        </span>
                    </div>
                </div>
            </div>
            <div class="text-sm text-gray-500 sm:text-right">
                <p>Compte cree le</p>
                <p class="font-medium text-gray-800">{{ $user->created_at?->format('d/m/Y') }}</p>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6 items-start">
        <div class="xl:col-span-2 space-y-6">
            <div class="bg-white border border-gray-100 shadow-sm rounded-lg p-5 sm:p-6">
                @include('profile.partials.update-profile-information-form')
            </div>

            <div class="bg-white border border-gray-100 shadow-sm rounded-lg p-5 sm:p-6">
                @include('profile.partials.update-password-form')
            </div>
        </div>

        <div class="bg-white border border-red-100 shadow-sm rounded-lg p-5 sm:p-6">
            @include('profile.partials.delete-user-form')
        </div>
    </div>
</div>
@endsection
