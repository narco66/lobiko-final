@extends('layouts.dashboard')
@section('title', 'Demande de remboursement')
@section('page-title', 'Détail de la demande')
@section('content')
<div class="py-6 space-y-6 max-w-3xl">
    @if(session('success'))
        <div class="p-3 bg-green-50 border border-green-200 text-green-700 rounded-lg text-sm">{{ session('success') }}</div>
    @endif

    @php
        $sc = ['submitted'=>'amber','under_review'=>'blue','approved'=>'green','rejected'=>'red','paid'=>'sky'];
        $sl = ['submitted'=>'Soumise','under_review'=>'En cours d\'examen','approved'=>'Approuvée','rejected'=>'Rejetée','paid'=>'Payée'];
        $c  = $sc[$claim->status] ?? 'gray';
    @endphp

    <div class="bg-white border border-gray-100 rounded-xl shadow-sm p-6">
        <div class="flex items-start justify-between gap-4 mb-5">
            <div>
                <p class="text-xs text-gray-400 font-mono">{{ $claim->number }}</p>
                <h2 class="text-lg font-semibold text-gray-900 mt-0.5">Demande de remboursement</h2>
                <p class="text-sm text-gray-500 mt-1">
                    Patient : <span class="font-medium text-gray-700">{{ $claim->patient?->full_name ?? $claim->insuranceMember?->patient?->full_name ?? '—' }}</span>
                </p>
                @if($claim->insuranceMember)
                <p class="text-sm text-gray-500">
                    N° membre : <span class="font-mono text-gray-700">{{ $claim->insuranceMember->member_number }}</span>
                </p>
                @endif
                <p class="text-sm text-gray-500">
                    Soumise le {{ $claim->created_at->translatedFormat('d M Y') }}
                </p>
            </div>
            <span class="inline-flex px-3 py-1 rounded-full text-sm font-medium bg-{{ $c }}-100 text-{{ $c }}-800 shrink-0">
                {{ $sl[$claim->status] ?? $claim->status }}
            </span>
        </div>

        <dl class="grid grid-cols-2 gap-x-6 gap-y-4 text-sm mb-5">
            <div>
                <dt class="text-gray-400 text-xs uppercase font-medium">Type</dt>
                <dd class="text-gray-800 font-medium mt-0.5">{{ $claim->claim_type }}</dd>
            </div>
            <div>
                <dt class="text-gray-400 text-xs uppercase font-medium">Montant total</dt>
                <dd class="text-gray-800 font-bold mt-0.5">{{ format_currency($claim->total_amount) }}</dd>
            </div>
            @if($claim->covered_amount)
            <div>
                <dt class="text-gray-400 text-xs uppercase font-medium">Montant couvert</dt>
                <dd class="text-green-700 font-semibold mt-0.5">{{ format_currency($claim->covered_amount) }}</dd>
            </div>
            @endif
            @if($claim->patient_amount)
            <div>
                <dt class="text-gray-400 text-xs uppercase font-medium">Part patient</dt>
                <dd class="text-gray-700 font-semibold mt-0.5">{{ format_currency($claim->patient_amount) }}</dd>
            </div>
            @endif
            @if($claim->reviewed_at)
            <div>
                <dt class="text-gray-400 text-xs uppercase font-medium">Examinée le</dt>
                <dd class="text-gray-700 mt-0.5">{{ $claim->reviewed_at->translatedFormat('d M Y') }}</dd>
            </div>
            @endif
            @if($claim->paid_at)
            <div>
                <dt class="text-gray-400 text-xs uppercase font-medium">Payée le</dt>
                <dd class="text-gray-700 mt-0.5">{{ $claim->paid_at->translatedFormat('d M Y') }}</dd>
            </div>
            @endif
        </dl>

        @if($claim->justification)
        <div class="mb-5 bg-blue-50 rounded-lg p-4">
            <p class="text-xs font-medium text-blue-700 mb-1">Justification</p>
            <p class="text-sm text-blue-900">{{ $claim->justification }}</p>
        </div>
        @endif

        @if($claim->rejection_reason)
        <div class="mb-5 bg-red-50 rounded-lg p-4">
            <p class="text-xs font-medium text-red-700 mb-1">Motif de rejet</p>
            <p class="text-sm text-red-900">{{ $claim->rejection_reason }}</p>
        </div>
        @endif

        {{-- Actions --}}
        @if(in_array($claim->status, ['submitted', 'under_review']))
        <div class="pt-5 border-t border-gray-100 flex flex-wrap gap-3">
            <form method="POST" action="{{ route('assurance.claims.approve', $claim) }}">
                @csrf
                <button class="px-4 py-2 text-sm bg-green-600 text-white rounded-lg hover:bg-green-700 font-medium">
                    Approuver
                </button>
            </form>
            <div x-data="{ open: false }">
                <button @click="open = !open" type="button"
                        class="px-4 py-2 text-sm bg-red-50 text-red-700 rounded-lg hover:bg-red-100 font-medium">
                    Rejeter
                </button>
                <div x-show="open" class="mt-3">
                    <form method="POST" action="{{ route('assurance.claims.reject', $claim) }}">
                        @csrf
                        <div class="flex gap-2">
                            <input type="text" name="reason" placeholder="Motif du rejet (requis)"
                                   class="flex-1 border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-red-300"
                                   required>
                            <button class="px-3 py-2 bg-red-600 text-white rounded-lg text-sm hover:bg-red-700">
                                Confirmer
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        @elseif($claim->status === 'approved')
        <div class="pt-5 border-t border-gray-100">
            <form method="POST" action="{{ route('assurance.claims.mark-paid', $claim) }}"
                  onsubmit="return confirm('Marquer ce remboursement comme payé ?')">
                @csrf
                <button class="px-4 py-2 text-sm bg-sky-600 text-white rounded-lg hover:bg-sky-700 font-medium">
                    Marquer comme payé
                </button>
            </form>
        </div>
        @endif
    </div>

    <div class="flex items-center gap-4">
        <a href="{{ route('assurance.claims.index') }}" class="text-sm text-gray-500 hover:text-gray-700">← Retour</a>
        @if($claim->insuranceMember)
        <a href="{{ route('assurance.members.show', $claim->insuranceMember) }}"
           class="text-sm text-blue-600 hover:underline">Voir la fiche membre →</a>
        @endif
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('alpine:init', () => {});
</script>
@endpush
@endsection
