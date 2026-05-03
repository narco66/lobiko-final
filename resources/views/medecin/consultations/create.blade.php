@extends('layouts.dashboard')
@section('title', 'Nouvelle consultation')
@section('page-title', 'Nouvelle consultation')
@section('content')
<div class="py-6 max-w-2xl">
    <form method="POST" action="{{ route('medecin.consultations.store') }}" class="space-y-6">
        @csrf

        @if($appointment)
        <input type="hidden" name="appointment_id" value="{{ $appointment->id }}">
        <div class="bg-sky-50 border border-sky-200 rounded-xl p-4">
            <p class="text-xs font-medium text-sky-600 mb-1">Rendez-vous lié</p>
            <p class="text-sm font-semibold text-sky-900">{{ $appointment->patient->full_name }}</p>
            <p class="text-xs text-sky-700 mt-0.5">{{ $appointment->scheduled_at?->translatedFormat('d M Y à H:i') }}</p>
        </div>
        @else
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Rendez-vous <span class="text-red-500">*</span></label>
            <select name="appointment_id" required
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-sky-500 focus:outline-none @error('appointment_id') border-red-500 @enderror">
                <option value="">Sélectionner un rendez-vous…</option>
                @foreach(auth()->user()->medecin?->appointments()->where('status','confirmed')->with('patient')->latest()->get() ?? [] as $appt)
                <option value="{{ $appt->id }}" {{ old('appointment_id') == $appt->id ? 'selected' : '' }}>
                    {{ $appt->patient->full_name }} — {{ $appt->scheduled_at?->format('d/m/Y H:i') }}
                </option>
                @endforeach
            </select>
            @error('appointment_id')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
        </div>
        @endif

        {{-- Vitals --}}
        <div class="bg-white border border-gray-100 rounded-xl shadow-sm p-5">
            <h3 class="text-sm font-semibold text-gray-700 uppercase tracking-wide mb-4">Constantes vitales</h3>
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Poids (kg)</label>
                    <input type="number" name="weight" step="0.1" min="1" max="300"
                           value="{{ old('weight') }}"
                           placeholder="70"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-sky-500 focus:outline-none @error('weight') border-red-500 @enderror">
                    @error('weight')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Taille (cm)</label>
                    <input type="number" name="height" step="0.1" min="30" max="250"
                           value="{{ old('height') }}"
                           placeholder="170"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-sky-500 focus:outline-none @error('height') border-red-500 @enderror">
                    @error('height')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Tension artérielle</label>
                    <input type="text" name="blood_pressure"
                           value="{{ old('blood_pressure') }}"
                           placeholder="120/80"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-sky-500 focus:outline-none @error('blood_pressure') border-red-500 @enderror">
                    @error('blood_pressure')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Température (×10 °C)</label>
                    <input type="number" name="temperature" min="300" max="450"
                           value="{{ old('temperature') }}"
                           placeholder="370"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-sky-500 focus:outline-none @error('temperature') border-red-500 @enderror">
                    <p class="text-xs text-gray-400 mt-0.5">Ex: 370 = 37,0 °C</p>
                    @error('temperature')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Pouls (bpm)</label>
                    <input type="number" name="pulse" min="20" max="300"
                           value="{{ old('pulse') }}"
                           placeholder="72"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-sky-500 focus:outline-none @error('pulse') border-red-500 @enderror">
                    @error('pulse')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
            </div>
        </div>

        {{-- Clinical notes --}}
        <div class="bg-white border border-gray-100 rounded-xl shadow-sm p-5 space-y-4">
            <h3 class="text-sm font-semibold text-gray-700 uppercase tracking-wide">Données cliniques</h3>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Motif de consultation <span class="text-red-500">*</span></label>
                <textarea name="chief_complaint" rows="2" required
                          placeholder="Douleur thoracique depuis 3 jours…"
                          class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-sky-500 focus:outline-none resize-none @error('chief_complaint') border-red-500 @enderror">{{ old('chief_complaint') }}</textarea>
                @error('chief_complaint')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Antécédents / Anamnèse</label>
                <textarea name="history" rows="3"
                          placeholder="Antécédents médicaux, chirurgicaux, familiaux…"
                          class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-sky-500 focus:outline-none resize-none">{{ old('history') }}</textarea>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Examen clinique</label>
                <textarea name="examination" rows="3"
                          placeholder="Résultats de l'examen physique…"
                          class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-sky-500 focus:outline-none resize-none">{{ old('examination') }}</textarea>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Diagnostic</label>
                <textarea name="diagnosis" rows="2"
                          placeholder="Diagnostic principal et différentiel…"
                          class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-sky-500 focus:outline-none resize-none">{{ old('diagnosis') }}</textarea>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Plan de traitement</label>
                <textarea name="treatment_plan" rows="2"
                          placeholder="Traitement prescrit, recommandations…"
                          class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-sky-500 focus:outline-none resize-none">{{ old('treatment_plan') }}</textarea>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Notes internes</label>
                <textarea name="notes" rows="2"
                          class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-sky-500 focus:outline-none resize-none">{{ old('notes') }}</textarea>
            </div>
        </div>

        <div class="flex gap-3">
            <a href="{{ route('medecin.consultations.index') }}"
               class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg text-sm font-medium hover:bg-gray-50">
                Annuler
            </a>
            <button type="submit" class="px-5 py-2 bg-sky-600 text-white rounded-lg text-sm font-medium hover:bg-sky-700">
                Démarrer la consultation
            </button>
        </div>
    </form>
</div>
@endsection
