@extends('layouts.dashboard')
@section('title', 'Nouveau rendez-vous')
@section('page-title', 'Prendre un rendez-vous')
@section('content')
<div class="py-6 max-w-2xl">
    @if($errors->any())
    <div class="mb-5 p-4 bg-red-50 border border-red-200 rounded-lg">
        <ul class="text-sm text-red-700 space-y-1">
            @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form method="POST" action="{{ route('agent.appointments.store') }}" class="space-y-6">
        @csrf

        <div class="bg-white border border-gray-100 rounded-xl shadow-sm p-6 space-y-4">
            <h2 class="text-base font-semibold text-gray-900">Informations du rendez-vous</h2>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Patient <span class="text-red-500">*</span></label>
                <select name="patient_id" required
                        class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-300">
                    <option value="">— Sélectionner un patient —</option>
                    @foreach($patients as $pat)
                    <option value="{{ $pat->id }}" {{ (old('patient_id', request('patient_id')) == $pat->id) ? 'selected' : '' }}>
                        {{ $pat->full_name }}
                        @if($pat->phone) ({{ $pat->phone }}) @endif
                    </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Médecin <span class="text-red-500">*</span></label>
                <select name="medecin_id" required
                        class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-300">
                    <option value="">— Sélectionner un médecin —</option>
                    @foreach($medecins as $med)
                    <option value="{{ $med->id }}" {{ old('medecin_id') == $med->id ? 'selected' : '' }}>
                        {{ $med->full_name }}
                        @if($med->specialty) — {{ $med->specialty }} @endif
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Date et heure <span class="text-red-500">*</span></label>
                    <input type="datetime-local" name="scheduled_at" value="{{ old('scheduled_at') }}" required
                           min="{{ now()->addHour()->format('Y-m-d\TH:i') }}"
                           class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-300">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Type <span class="text-red-500">*</span></label>
                    <select name="type" required
                            class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-300">
                        <option value="in_person"       {{ old('type') === 'in_person'       ? 'selected' : '' }}>Présentiel</option>
                        <option value="teleconsultation"{{ old('type') === 'teleconsultation' ? 'selected' : '' }}>Téléconsultation</option>
                        <option value="home_visit"      {{ old('type') === 'home_visit'       ? 'selected' : '' }}>Visite à domicile</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Notes (optionnel)</label>
                <textarea name="notes" rows="3"
                          class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-300 resize-none"
                          placeholder="Motif de consultation, informations utiles…">{{ old('notes') }}</textarea>
            </div>
        </div>

        <div class="flex items-center gap-4">
            <a href="{{ route('agent.appointments.index') }}" class="text-sm text-gray-500 hover:text-gray-700">Annuler</a>
            <button type="submit"
                    class="px-6 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700 ml-auto">
                Confirmer le rendez-vous
            </button>
        </div>
    </form>
</div>
@endsection
