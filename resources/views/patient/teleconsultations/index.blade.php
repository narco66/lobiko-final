@extends('layouts.dashboard')
@section('title', 'Mes téléconsultations')
@section('page-title', 'Mes téléconsultations')
@section('content')
<div class="py-6 space-y-4">
    @if(session('success'))
        <div class="p-3 bg-green-50 border border-green-200 text-green-700 rounded-lg text-sm">{{ session('success') }}</div>
    @endif

    @forelse($teleconsultations as $tc)
    @php
        $sc = ['scheduled'=>'sky','in_progress'=>'amber','completed'=>'green','cancelled'=>'red'];
        $sl = ['scheduled'=>'Planifiée','in_progress'=>'En cours','completed'=>'Terminée','cancelled'=>'Annulée'];
        $c  = $sc[$tc->status] ?? 'gray';
    @endphp
    <div class="bg-white border border-gray-100 rounded-xl shadow-sm p-5">
        <div class="flex items-start justify-between gap-4">
            <div>
                <p class="text-sm font-semibold text-gray-900">
                    Téléconsultation avec {{ $tc->medecin?->full_name ?? '—' }}
                </p>
                <p class="text-xs text-sky-600 mt-0.5">{{ $tc->medecin?->specialty }}</p>
                <p class="text-xs text-gray-400 mt-1">
                    {{ $tc->appointment?->scheduled_at?->translatedFormat('d M Y à H:i') ?? $tc->created_at->translatedFormat('d M Y') }}
                </p>
            </div>
            <div class="flex flex-col items-end gap-2 shrink-0">
                <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium bg-{{ $c }}-100 text-{{ $c }}-800">
                    {{ $sl[$tc->status] ?? $tc->status }}
                </span>
                @if(in_array($tc->status, ['scheduled','in_progress']))
                <a href="{{ route('patient.teleconsultations.room', $tc) }}"
                   class="px-3 py-1.5 bg-sky-600 text-white rounded-lg text-xs font-semibold hover:bg-sky-700 flex items-center gap-1">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.277A1 1 0 0121 8.67v6.66a1 1 0 01-1.447.894L15 14M3 8a2 2 0 012-2h8a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2V8z"/>
                    </svg>
                    Rejoindre
                </a>
                @else
                <a href="{{ route('patient.teleconsultations.show', $tc) }}" class="text-xs text-sky-600 hover:text-sky-800">
                    Voir détail →
                </a>
                @endif
            </div>
        </div>
    </div>
    @empty
    <div class="bg-white border border-gray-100 rounded-xl shadow-sm p-12 text-center">
        <div class="w-16 h-16 bg-sky-50 rounded-full flex items-center justify-center mx-auto mb-4">
            <svg class="w-8 h-8 text-sky-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.277A1 1 0 0121 8.67v6.66a1 1 0 01-1.447.894L15 14M3 8a2 2 0 012-2h8a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2V8z"/>
            </svg>
        </div>
        <p class="text-gray-700 font-medium">Aucune téléconsultation</p>
        <p class="text-gray-500 text-sm mt-1">Vos séances vidéo avec vos médecins apparaîtront ici.</p>
        <a href="{{ route('patient.appointments.create') }}"
           class="mt-4 inline-block px-4 py-2 bg-sky-600 text-white rounded-lg text-sm font-medium hover:bg-sky-700">
            Prendre un rendez-vous
        </a>
    </div>
    @endforelse

    @if($teleconsultations->hasPages())
    <div>{{ $teleconsultations->links() }}</div>
    @endif
</div>
@endsection
