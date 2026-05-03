@extends('layouts.dashboard')
@section('title', 'Membre assuré')
@section('page-title', 'Détail du membre')
@section('content')
<div class="py-6 space-y-6 max-w-3xl">
    @if(session('success'))
        <div class="p-3 bg-green-50 border border-green-200 text-green-700 rounded-lg text-sm">{{ session('success') }}</div>
    @endif

    @php
        $sc = ['active'=>'green','suspended'=>'red','expired'=>'gray'];
        $sl = ['active'=>'Actif','suspended'=>'Suspendu','expired'=>'Expiré'];
        $c  = $sc[$member->status] ?? 'gray';
    @endphp

    <div class="bg-white border border-gray-100 rounded-xl shadow-sm p-6">
        <div class="flex items-start justify-between gap-4 mb-5">
            <div>
                <p class="text-xs text-gray-400 font-mono">{{ $member->member_number }}</p>
                <h2 class="text-lg font-semibold text-gray-900 mt-0.5">
                    {{ $member->patient?->full_name ?? '—' }}
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    Plan : <span class="font-medium text-gray-700">{{ $member->plan_name }}</span>
                </p>
            </div>
            <span class="inline-flex px-3 py-1 rounded-full text-sm font-medium bg-{{ $c }}-100 text-{{ $c }}-800 shrink-0">
                {{ $sl[$member->status] ?? $member->status }}
            </span>
        </div>

        <dl class="grid grid-cols-2 gap-x-6 gap-y-4 text-sm">
            <div>
                <dt class="text-gray-400 text-xs uppercase font-medium">Taux de couverture</dt>
                <dd class="text-gray-800 font-semibold mt-0.5">{{ $member->coverage_percent }}%</dd>
            </div>
            @if($member->annual_limit)
            <div>
                <dt class="text-gray-400 text-xs uppercase font-medium">Plafond annuel</dt>
                <dd class="text-gray-800 font-semibold mt-0.5">{{ format_currency($member->annual_limit) }}</dd>
            </div>
            @endif
            <div>
                <dt class="text-gray-400 text-xs uppercase font-medium">Valide du</dt>
                <dd class="text-gray-700 mt-0.5">
                    @if($member->valid_from instanceof \Carbon\Carbon)
                        {{ $member->valid_from->format('d/m/Y') }}
                    @else
                        {{ $member->valid_from }}
                    @endif
                </dd>
            </div>
            <div>
                <dt class="text-gray-400 text-xs uppercase font-medium">Au</dt>
                <dd class="text-gray-700 mt-0.5">
                    @if($member->valid_until instanceof \Carbon\Carbon)
                        {{ $member->valid_until->format('d/m/Y') }}
                    @else
                        {{ $member->valid_until }}
                    @endif
                </dd>
            </div>
        </dl>

        {{-- Patient info --}}
        @if($member->patient)
        <div class="mt-5 pt-5 border-t border-gray-100">
            <h3 class="text-sm font-semibold text-gray-700 mb-3">Informations patient</h3>
            <dl class="grid grid-cols-2 gap-x-6 gap-y-3 text-sm">
                @if($member->patient->phone)
                <div>
                    <dt class="text-gray-400 text-xs">Téléphone</dt>
                    <dd class="text-gray-700">{{ $member->patient->phone }}</dd>
                </div>
                @endif
                @if($member->patient->birth_date)
                <div>
                    <dt class="text-gray-400 text-xs">Date de naissance</dt>
                    <dd class="text-gray-700">{{ $member->patient->birth_date->format('d/m/Y') }}</dd>
                </div>
                @endif
                @if($member->patient->blood_group)
                <div>
                    <dt class="text-gray-400 text-xs">Groupe sanguin</dt>
                    <dd class="text-gray-700">{{ $member->patient->blood_group }}</dd>
                </div>
                @endif
            </dl>
        </div>
        @endif
    </div>

    {{-- Claims --}}
    @if($member->claims->isNotEmpty())
    <div class="bg-white border border-gray-100 rounded-xl shadow-sm p-5">
        <h3 class="text-base font-semibold text-gray-900 mb-3">Demandes de remboursement ({{ $member->claims->count() }})</h3>
        <div class="space-y-2">
            @foreach($member->claims as $claim)
            @php
                $csc = ['submitted'=>'amber','under_review'=>'blue','approved'=>'green','rejected'=>'red','paid'=>'sky'];
                $csl = ['submitted'=>'Soumise','under_review'=>'En cours','approved'=>'Approuvée','rejected'=>'Rejetée','paid'=>'Payée'];
                $cc  = $csc[$claim->status] ?? 'gray';
            @endphp
            <div class="flex items-center justify-between gap-3 py-2 border-b border-gray-50 last:border-0">
                <div>
                    <p class="text-sm font-mono text-gray-700">{{ $claim->number }}</p>
                    <p class="text-xs text-gray-400 mt-0.5">{{ $claim->claim_type }} — {{ $claim->created_at->format('d/m/Y') }}</p>
                </div>
                <div class="flex items-center gap-3 shrink-0">
                    <div class="text-right">
                        <p class="text-sm font-medium text-gray-900">{{ format_currency($claim->total_amount) }}</p>
                        <span class="text-xs text-{{ $cc }}-600">{{ $csl[$claim->status] ?? $claim->status }}</span>
                    </div>
                    <a href="{{ route('assurance.claims.show', $claim) }}"
                       class="text-xs text-blue-600 hover:underline">Voir →</a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    <div class="flex items-center gap-4">
        <a href="{{ route('assurance.members.index') }}" class="text-sm text-gray-500 hover:text-gray-700">← Retour</a>
    </div>
</div>
@endsection
