@extends('layouts.dashboard')

@section('title', 'Structures medicales')
@section('page-title', 'Structures medicales')

@section('content')
@php
    $statusMeta = [
        'approved' => ['label' => 'Approuvee', 'class' => 'bg-green-50 text-green-700 border-green-100'],
        'pending' => ['label' => 'En attente', 'class' => 'bg-amber-50 text-amber-700 border-amber-100'],
        'suspended' => ['label' => 'Suspendue', 'class' => 'bg-red-50 text-red-700 border-red-100'],
    ];
@endphp

<div class="py-6 space-y-6">
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white border border-gray-100 rounded-lg shadow-sm p-5">
            <p class="text-sm text-gray-500">Total structures</p>
            <p class="mt-2 text-3xl font-semibold text-gray-900">{{ $stats['total'] }}</p>
        </div>
        <div class="bg-white border border-green-100 rounded-lg shadow-sm p-5">
            <p class="text-sm text-green-700">Approuvees</p>
            <p class="mt-2 text-3xl font-semibold text-green-700">{{ $stats['approved'] }}</p>
        </div>
        <div class="bg-white border border-amber-100 rounded-lg shadow-sm p-5">
            <p class="text-sm text-amber-700">En attente</p>
            <p class="mt-2 text-3xl font-semibold text-amber-700">{{ $stats['pending'] }}</p>
        </div>
    </div>

    <section class="bg-white border border-gray-100 rounded-lg shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-100 flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <h2 class="text-base font-semibold text-gray-900">Registre des structures</h2>
                <p class="mt-1 text-sm text-gray-500">{{ $structures->total() }} structure(s) trouvee(s).</p>
            </div>

            <form method="GET" class="flex flex-col sm:flex-row gap-3 lg:min-w-[680px]">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Nom ou ville"
                    class="flex-1 rounded-lg border-gray-300 text-sm shadow-sm focus:ring-sky-500 focus:border-sky-500">

                <select name="type" class="rounded-lg border-gray-300 text-sm shadow-sm focus:ring-sky-500 focus:border-sky-500">
                    <option value="">Tous les types</option>
                    @foreach($types as $type)
                        <option value="{{ $type }}" {{ request('type') == $type ? 'selected' : '' }}>{{ $type }}</option>
                    @endforeach
                </select>

                <select name="status" class="rounded-lg border-gray-300 text-sm shadow-sm focus:ring-sky-500 focus:border-sky-500">
                    <option value="">Tous les statuts</option>
                    @foreach(['pending' => 'En attente', 'approved' => 'Approuvee', 'suspended' => 'Suspendue'] as $value => $label)
                        <option value="{{ $value }}" {{ request('status') == $value ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>

                <button type="submit" class="px-4 py-2 bg-sky-600 text-white rounded-lg text-sm font-medium hover:bg-sky-700">
                    Filtrer
                </button>

                @if(request()->hasAny(['search', 'type', 'status']))
                    <a href="{{ route('admin.structures.index') }}" class="px-3 py-2 text-sm text-gray-600 hover:text-gray-900">
                        Reinitialiser
                    </a>
                @endif
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-100">
                <thead class="bg-gray-50">
                    <tr class="text-xs font-semibold text-gray-500 uppercase tracking-wider">
                        <th class="px-5 py-3 text-left">Structure</th>
                        <th class="px-5 py-3 text-left">Type</th>
                        <th class="px-5 py-3 text-left">Ville</th>
                        <th class="px-5 py-3 text-center">Medecins</th>
                        <th class="px-5 py-3 text-center">RDV</th>
                        <th class="px-5 py-3 text-left">Statut</th>
                        <th class="px-5 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 bg-white text-sm">
                    @forelse($structures as $structure)
                        @php
                            $meta = $statusMeta[$structure->status] ?? ['label' => $structure->status, 'class' => 'bg-gray-50 text-gray-700 border-gray-100'];
                        @endphp
                        <tr class="hover:bg-gray-50">
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="h-10 w-10 rounded-lg bg-sky-50 text-sky-700 flex items-center justify-center font-semibold flex-shrink-0">
                                        {{ strtoupper(substr($structure->name, 0, 1)) }}
                                    </div>
                                    <div class="min-w-0">
                                        <p class="font-medium text-gray-900 truncate">{{ $structure->name }}</p>
                                        <p class="text-xs text-gray-500 truncate">{{ $structure->user?->email ?? 'Aucun compte associe' }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-4 text-gray-700">{{ $structure->type }}</td>
                            <td class="px-5 py-4 text-gray-700">{{ $structure->city ?? '-' }}</td>
                            <td class="px-5 py-4 text-center">
                                <span class="inline-flex items-center justify-center min-w-8 rounded-lg bg-gray-50 px-2 py-1 text-sm font-medium text-gray-800">
                                    {{ $structure->medecins_count }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-center">
                                <span class="inline-flex items-center justify-center min-w-8 rounded-lg bg-gray-50 px-2 py-1 text-sm font-medium text-gray-800">
                                    {{ $structure->appointments_count }}
                                </span>
                            </td>
                            <td class="px-5 py-4">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full border text-xs font-medium {{ $meta['class'] }}">
                                    {{ $meta['label'] }}
                                </span>
                            </td>
                            <td class="px-5 py-4">
                                <div class="flex justify-end gap-2">
                                    @if($structure->status === 'pending')
                                        <form method="POST" action="{{ route('admin.structures.approve', $structure) }}">
                                            @csrf
                                            <button type="submit" class="px-3 py-1.5 text-xs font-medium bg-green-600 text-white rounded-lg hover:bg-green-700">
                                                Approuver
                                            </button>
                                        </form>
                                    @endif

                                    @if($structure->status !== 'suspended')
                                        <form method="POST" action="{{ route('admin.structures.suspend', $structure) }}">
                                            @csrf
                                            <button type="submit" class="px-3 py-1.5 text-xs font-medium border border-red-200 text-red-700 rounded-lg hover:bg-red-50">
                                                Suspendre
                                            </button>
                                        </form>
                                    @else
                                        <span class="px-3 py-1.5 text-xs font-medium text-gray-400">Aucune action</span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-12 text-center">
                                <div class="mx-auto h-12 w-12 rounded-lg bg-gray-100 flex items-center justify-center text-gray-400">
                                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 21h18M5 21V7l8-4v18M19 21V11l-6-3"/>
                                    </svg>
                                </div>
                                <p class="mt-3 text-sm font-medium text-gray-700">Aucune structure trouvee</p>
                                <p class="mt-1 text-sm text-gray-500">Modifiez les filtres pour elargir la recherche.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-5 py-4 border-t border-gray-100">
            {{ $structures->withQueryString()->links() }}
        </div>
    </section>
</div>
@endsection
