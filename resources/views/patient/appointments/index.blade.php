@extends('layouts.dashboard')
@section('title', 'Mes rendez-vous')
@section('page-title', 'Mes rendez-vous')
@section('content')
<div class="py-6">
    <div class="flex items-center justify-between mb-6">
        <form method="GET" class="flex gap-2">
            <select name="status" onchange="this.form.submit()" class="rounded-lg border-gray-300 text-sm shadow-sm focus:ring-sky-500 focus:border-sky-500">
                <option value="">Tous les statuts</option>
                @foreach(['pending'=>'En attente','confirmed'=>'Confirmé','completed'=>'Terminé','cancelled'=>'Annulé'] as $val => $label)
                    <option value="{{ $val }}" {{ request('status') == $val ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
        </form>
        <a href="{{ route('patient.appointments.create') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-sky-600 text-white rounded-lg text-sm font-medium hover:bg-sky-700 transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Nouveau RDV
        </a>
    </div>

    @if(session('success'))
        <div class="mb-4 p-4 bg-green-50 border border-green-200 rounded-xl text-green-800 text-sm">{{ session('success') }}</div>
    @endif

    @if($appointments->isEmpty())
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-12 text-center">
            <p class="text-gray-400 text-sm">Aucun rendez-vous trouvé.</p>
            <a href="{{ route('patient.appointments.create') }}" class="mt-4 inline-flex items-center px-4 py-2 bg-sky-600 text-white rounded-lg text-sm hover:bg-sky-700">Prendre un RDV</a>
        </div>
    @else
        <div class="space-y-3">
            @foreach($appointments as $appointment)
            <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5 flex items-start gap-4">
                <div class="bg-sky-50 rounded-xl p-3 text-center min-w-[56px] shrink-0">
                    <p class="text-sky-700 font-bold text-lg leading-none">{{ $appointment->scheduled_at->format('d') }}</p>
                    <p class="text-sky-400 text-xs">{{ $appointment->scheduled_at->translatedFormat('M') }}</p>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="font-semibold text-gray-900">{{ $appointment->medecin?->full_name ?? '—' }}</p>
                    <p class="text-sm text-gray-500">{{ $appointment->medecin?->specialty }}</p>
                    <p class="text-xs text-gray-400 mt-1">{{ $appointment->scheduled_at->format('H:i') }} — {{ $appointment->type === 'teleconsultation' ? 'Téléconsultation' : 'Consultation' }}</p>
                </div>
                <div class="flex flex-col items-end gap-2 shrink-0">
                    @php
                        $colors = ['pending'=>'yellow','confirmed'=>'green','completed'=>'blue','cancelled'=>'red','no_show'=>'gray'];
                        $labels = ['pending'=>'En attente','confirmed'=>'Confirmé','completed'=>'Terminé','cancelled'=>'Annulé','no_show'=>'Absent'];
                        $c = $colors[$appointment->status] ?? 'gray';
                    @endphp
                    <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-medium bg-{{ $c }}-100 text-{{ $c }}-800">
                        {{ $labels[$appointment->status] ?? $appointment->status }}
                    </span>
                    @if(in_array($appointment->status, ['pending','confirmed']))
                        <form method="POST" action="{{ route('patient.appointments.cancel', $appointment) }}" onsubmit="return confirm('Annuler ce rendez-vous ?')">
                            @csrf
                            <button type="submit" class="text-xs text-red-500 hover:text-red-700">Annuler</button>
                        </form>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
        <div class="mt-4">{{ $appointments->links() }}</div>
    @endif
</div>
@endsection
