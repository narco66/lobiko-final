@extends('layouts.dashboard')

@section('title', 'Rapports')
@section('page-title', 'Rapports & statistiques')

@section('content')
@php
    $stats = [
        ['label' => 'Utilisateurs', 'value' => \App\Models\User::count(), 'tone' => 'sky'],
        ['label' => 'Medecins approuves', 'value' => \App\Models\Medecin::where('status', 'approved')->count(), 'tone' => 'green'],
        ['label' => 'Structures approuvees', 'value' => \App\Models\Structure::where('status', 'approved')->count(), 'tone' => 'violet'],
        ['label' => 'Consultations', 'value' => \App\Models\Consultation::count(), 'tone' => 'amber'],
    ];

    $roles = \Spatie\Permission\Models\Role::withCount('users')->orderByDesc('users_count')->get();
    $totalUsersByRole = max(1, $roles->sum('users_count'));
    $activities = \Spatie\Activitylog\Models\Activity::with('causer')->latest()->limit(10)->get();
    $pendingDoctors = \App\Models\Medecin::where('status', 'pending')->count();
    $pendingStructures = \App\Models\Structure::where('status', 'pending')->count();
@endphp

<div class="py-6 space-y-6">
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        @foreach($stats as $stat)
            <div class="bg-white border border-gray-100 rounded-lg shadow-sm p-5">
                <p class="text-sm text-gray-500">{{ $stat['label'] }}</p>
                <p class="mt-2 text-3xl font-semibold text-{{ $stat['tone'] }}-600">{{ $stat['value'] }}</p>
            </div>
        @endforeach
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-12 gap-6 items-start">
        <section class="xl:col-span-7 bg-white border border-gray-100 rounded-lg shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between gap-4">
                <div>
                    <h2 class="text-base font-semibold text-gray-900">Utilisateurs par role</h2>
                    <p class="mt-1 text-sm text-gray-500">Repartition des comptes par profil d'acces.</p>
                </div>
                <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-gray-100 text-xs font-medium text-gray-700">
                    {{ $roles->sum('users_count') }} compte(s)
                </span>
            </div>

            <div class="divide-y divide-gray-100">
                @forelse($roles as $role)
                    @php $ratio = round(($role->users_count / $totalUsersByRole) * 100); @endphp
                    <div class="p-5">
                        <div class="flex items-center justify-between gap-4">
                            <div class="min-w-0">
                                <p class="text-sm font-medium text-gray-900 truncate">{{ user_role_label($role->name) }}</p>
                                <p class="mt-1 text-xs text-gray-500">{{ $role->name }}</p>
                            </div>
                            <div class="text-right flex-shrink-0">
                                <p class="text-sm font-semibold text-gray-900">{{ $role->users_count }}</p>
                                <p class="text-xs text-gray-500">{{ $ratio }}%</p>
                            </div>
                        </div>
                        <div class="mt-3 h-2 rounded-full bg-gray-100 overflow-hidden">
                            <div class="h-2 rounded-full bg-sky-500" style="width: {{ $ratio }}%"></div>
                        </div>
                    </div>
                @empty
                    <div class="p-8 text-center text-sm text-gray-500">Aucun role trouve.</div>
                @endforelse
            </div>
        </section>

        <aside class="xl:col-span-5 space-y-6">
            <div class="bg-white border border-gray-100 rounded-lg shadow-sm p-5">
                <h2 class="text-base font-semibold text-gray-900">Points de controle</h2>
                <div class="mt-4 grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-1 gap-3">
                    <a href="{{ route('admin.medecins.index', ['status' => 'pending']) }}" class="block rounded-lg border border-amber-100 bg-amber-50 p-4 hover:bg-amber-100">
                        <p class="text-sm font-medium text-amber-900">Medecins en attente</p>
                        <p class="mt-1 text-2xl font-semibold text-amber-900">{{ $pendingDoctors }}</p>
                    </a>
                    <a href="{{ route('admin.structures.index', ['status' => 'pending']) }}" class="block rounded-lg border border-sky-100 bg-sky-50 p-4 hover:bg-sky-100">
                        <p class="text-sm font-medium text-sky-900">Structures en attente</p>
                        <p class="mt-1 text-2xl font-semibold text-sky-900">{{ $pendingStructures }}</p>
                    </a>
                </div>
            </div>

            <div class="bg-white border border-gray-100 rounded-lg shadow-sm overflow-hidden">
                <div class="px-5 py-4 border-b border-gray-100">
                    <h2 class="text-base font-semibold text-gray-900">Activite recente</h2>
                    <p class="mt-1 text-sm text-gray-500">Derniers evenements enregistres dans le journal.</p>
                </div>
                <div class="p-5 space-y-4">
                    @forelse($activities as $activity)
                        <div class="flex items-start gap-3">
                            <span class="mt-1.5 h-2 w-2 rounded-full bg-sky-500 flex-shrink-0"></span>
                            <div class="min-w-0">
                                <p class="text-sm text-gray-800">{{ $activity->description }}</p>
                                <p class="mt-1 text-xs text-gray-500">
                                    {{ $activity->created_at->diffForHumans() }} - {{ $activity->causer?->email ?? 'systeme' }}
                                </p>
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-gray-500">Aucune activite recente.</p>
                    @endforelse
                </div>
            </div>
        </aside>
    </div>
</div>
@endsection
