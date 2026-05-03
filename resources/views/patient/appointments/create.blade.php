@extends('layouts.dashboard')
@section('title', 'Nouveau rendez-vous')
@section('page-title', 'Nouveau rendez-vous')
@section('content')
<div class="py-6 max-w-2xl">
    @if(session('error'))
        <div class="mb-4 p-4 bg-red-50 border border-red-200 rounded-xl text-red-800 text-sm">{{ session('error') }}</div>
    @endif

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <form method="POST" action="{{ route('patient.appointments.store') }}" class="space-y-6">
            @csrf

            {{-- Doctor selection --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Médecin <span class="text-red-500">*</span></label>
                @if($medecin)
                    <input type="hidden" name="medecin_id" value="{{ $medecin->id }}">
                    <div class="flex items-center gap-3 p-3 bg-sky-50 rounded-lg border border-sky-200">
                        <div class="w-10 h-10 rounded-full bg-sky-200 flex items-center justify-center text-sky-700 font-bold text-sm">
                            {{ strtoupper(substr($medecin->first_name, 0, 1)) }}
                        </div>
                        <div>
                            <p class="font-semibold text-gray-900 text-sm">{{ $medecin->full_name }}</p>
                            <p class="text-xs text-gray-500">{{ $medecin->specialty }}</p>
                        </div>
                    </div>
                @else
                    <select name="medecin_id" required class="w-full rounded-lg border-gray-300 shadow-sm focus:ring-sky-500 focus:border-sky-500 text-sm @error('medecin_id') border-red-500 @enderror">
                        <option value="">Sélectionner un médecin…</option>
                        @foreach($medecins as $m)
                            <option value="{{ $m->id }}" {{ old('medecin_id') == $m->id ? 'selected' : '' }}>
                                {{ $m->full_name }} — {{ $m->specialty }} ({{ $m->city }})
                            </option>
                        @endforeach
                    </select>
                    @error('medecin_id')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
                @endif
            </div>

            {{-- Type --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Type de rendez-vous <span class="text-red-500">*</span></label>
                <div class="grid grid-cols-2 gap-3">
                    @foreach(['consultation'=>['Consultation','En cabinet'],'teleconsultation'=>['Téléconsultation','En ligne']] as $val => [$label, $desc])
                    <label class="flex items-start gap-3 p-4 border rounded-xl cursor-pointer hover:border-sky-400 transition-colors has-[:checked]:border-sky-500 has-[:checked]:bg-sky-50">
                        <input type="radio" name="type" value="{{ $val }}" {{ old('type', 'consultation') === $val ? 'checked' : '' }} class="mt-0.5 text-sky-600">
                        <div>
                            <p class="text-sm font-semibold text-gray-900">{{ $label }}</p>
                            <p class="text-xs text-gray-500">{{ $desc }}</p>
                        </div>
                    </label>
                    @endforeach
                </div>
            </div>

            {{-- Date & time --}}
            <div>
                <label for="scheduled_at" class="block text-sm font-medium text-gray-700 mb-1">Date et heure souhaitées <span class="text-red-500">*</span></label>
                <input type="datetime-local" id="scheduled_at" name="scheduled_at"
                    value="{{ old('scheduled_at') }}"
                    min="{{ now()->addHour()->format('Y-m-d\TH:i') }}"
                    required
                    class="w-full rounded-lg border-gray-300 shadow-sm focus:ring-sky-500 focus:border-sky-500 text-sm @error('scheduled_at') border-red-500 @enderror">
                @error('scheduled_at')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
            </div>

            {{-- Notes --}}
            <div>
                <label for="notes" class="block text-sm font-medium text-gray-700 mb-1">Motif de consultation</label>
                <textarea id="notes" name="notes" rows="3" placeholder="Décrivez brièvement votre motif de consultation…"
                    class="w-full rounded-lg border-gray-300 shadow-sm focus:ring-sky-500 focus:border-sky-500 text-sm">{{ old('notes') }}</textarea>
                @error('notes')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
            </div>

            <div class="flex gap-3 pt-2">
                <button type="submit" class="flex-1 py-2.5 bg-sky-600 text-white rounded-lg text-sm font-medium hover:bg-sky-700 transition-colors">
                    Confirmer la demande
                </button>
                <a href="{{ route('patient.appointments.index') }}" class="px-4 py-2.5 border border-gray-300 rounded-lg text-sm text-gray-600 hover:bg-gray-50 transition-colors">
                    Annuler
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
