@extends('layouts.dashboard')
@section('title', 'Rendez-vous')
@section('page-title', 'Mes rendez-vous')
@section('content')
<div class="py-6">
    @if(session('success'))
        <div class="mb-4 p-4 bg-green-50 border border-green-200 rounded-xl text-green-800 text-sm">{{ session('success') }}</div>
    @endif

    <form method="GET" class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 mb-6 flex flex-wrap gap-3">
        <input type="date" name="date" value="{{ request('date') }}"
            class="rounded-lg border-gray-300 text-sm shadow-sm focus:ring-sky-500 focus:border-sky-500">
        <select name="status" class="rounded-lg border-gray-300 text-sm shadow-sm focus:ring-sky-500 focus:border-sky-500">
            <option value="">Tous les statuts</option>
            @foreach(['pending'=>'En attente','confirmed'=>'Confirmé','completed'=>'Terminé','cancelled'=>'Annulé','no_show'=>'Non présenté'] as $val=>$label)
                <option value="{{ $val }}" {{ request('status')==$val ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
        </select>
        <select name="type" class="rounded-lg border-gray-300 text-sm shadow-sm focus:ring-sky-500 focus:border-sky-500">
            <option value="">Tous types</option>
            <option value="consultation" {{ request('type')=='consultation' ? 'selected' : '' }}>Consultation</option>
            <option value="teleconsultation" {{ request('type')=='teleconsultation' ? 'selected' : '' }}>Téléconsultation</option>
        </select>
        <button type="submit" class="px-4 py-2 bg-sky-600 text-white rounded-lg text-sm font-medium hover:bg-sky-700">Filtrer</button>
        @if(request()->hasAny(['date','status','type']))
            <a href="{{ route('medecin.appointments.index') }}" class="px-3 py-2 text-sm text-gray-500">Réinitialiser</a>
        @endif
    </form>

    <div class="flex gap-4 mb-5 text-sm">
        <span class="bg-yellow-50 text-yellow-700 border border-yellow-200 rounded-lg px-3 py-1.5 font-medium">
            {{ $pendingCount }} en attente de confirmation
        </span>
        <span class="bg-green-50 text-green-700 border border-green-200 rounded-lg px-3 py-1.5 font-medium">
            {{ $confirmedToday }} confirmés aujourd'hui
        </span>
    </div>

    @if($appointments->isEmpty())
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-12 text-center">
            <p class="text-gray-400 text-sm">Aucun rendez-vous trouvé.</p>
        </div>
    @else
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-gray-100 bg-gray-50 text-left">
                        <th class="px-5 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">Date & heure</th>
                        <th class="px-5 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">Patient</th>
                        <th class="px-5 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">Type</th>
                        <th class="px-5 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">Statut</th>
                        <th class="px-5 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach($appointments as $appt)
                    @php
                        $sc = ['pending'=>'yellow','confirmed'=>'green','completed'=>'blue','cancelled'=>'red','no_show'=>'gray'];
                        $sl = ['pending'=>'En attente','confirmed'=>'Confirmé','completed'=>'Terminé','cancelled'=>'Annulé','no_show'=>'Non présenté'];
                        $c = $sc[$appt->status] ?? 'gray';
                    @endphp
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-5 py-3">
                            <p class="font-medium text-gray-900">{{ $appt->scheduled_at->format('d/m/Y') }}</p>
                            <p class="text-xs text-gray-400">{{ $appt->scheduled_at->format('H:i') }}</p>
                        </td>
                        <td class="px-5 py-3 font-medium text-gray-900">{{ $appt->patient?->full_name }}</td>
                        <td class="px-5 py-3 text-xs {{ $appt->type === 'teleconsultation' ? 'text-indigo-600' : 'text-gray-600' }}">
                            {{ $appt->type === 'teleconsultation' ? 'Téléconsult.' : 'Consultation' }}
                        </td>
                        <td class="px-5 py-3">
                            <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium bg-{{ $c }}-100 text-{{ $c }}-800">
                                {{ $sl[$appt->status] ?? $appt->status }}
                            </span>
                        </td>
                        <td class="px-5 py-3">
                            <div class="flex gap-3">
                                @if($appt->status === 'pending')
                                    <form method="POST" action="{{ route('medecin.appointments.confirm', $appt) }}">
                                        @csrf
                                        <button class="text-xs text-green-600 hover:text-green-800 font-medium">Confirmer</button>
                                    </form>
                                @endif
                                @if(in_array($appt->status, ['pending','confirmed']))
                                    <a href="{{ route('medecin.consultations.create', ['appointment_id' => $appt->id]) }}"
                                        class="text-xs text-sky-600 hover:text-sky-800 font-medium">Ouvrir consultation</a>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $appointments->links() }}</div>
    @endif
</div>
@endsection
