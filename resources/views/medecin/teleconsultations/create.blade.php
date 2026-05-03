@extends('layouts.dashboard')
@section('title', 'Nouvelle téléconsultation')
@section('page-title', 'Nouvelle téléconsultation')
@section('content')
<div class="py-6 max-w-xl">
    <form method="POST" action="{{ route('medecin.teleconsultations.store') }}" class="space-y-5">
        @csrf

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Rendez-vous de téléconsultation <span class="text-red-500">*</span></label>
            <select name="appointment_id" required
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-sky-500 focus:outline-none @error('appointment_id') border-red-500 @enderror">
                <option value="">Sélectionner un rendez-vous…</option>
                @foreach($appointments as $appt)
                <option value="{{ $appt->id }}"
                    {{ (old('appointment_id') ?? $selectedAppointment?->id) == $appt->id ? 'selected' : '' }}>
                    {{ $appt->patient->full_name }} — {{ $appt->scheduled_at?->format('d/m/Y H:i') }}
                </option>
                @endforeach
            </select>
            @error('appointment_id')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            @if($appointments->isEmpty())
                <p class="mt-1 text-xs text-amber-600">Aucun rendez-vous de téléconsultation confirmé disponible.</p>
            @endif
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Motif de consultation</label>
            <textarea name="chief_complaint" rows="2"
                      placeholder="Motif principal de la séance…"
                      class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-sky-500 focus:outline-none resize-none">{{ old('chief_complaint') }}</textarea>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Notes préliminaires</label>
            <textarea name="notes" rows="2"
                      class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-sky-500 focus:outline-none resize-none">{{ old('notes') }}</textarea>
        </div>

        <div class="bg-sky-50 border border-sky-200 rounded-xl p-4">
            <p class="text-xs font-medium text-sky-700 mb-1">Comment ça fonctionne</p>
            <p class="text-xs text-sky-600">
                Un lien de salle vidéo unique sera généré via <strong>Jitsi Meet</strong> (gratuit, sans installation).
                Partagez ce lien avec votre patient pour qu'il rejoigne la séance.
            </p>
        </div>

        @if($errors->any())
        <div class="p-3 bg-red-50 border border-red-200 rounded-lg text-sm text-red-700">
            <ul class="list-disc list-inside space-y-1">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
        @endif

        <div class="flex gap-3">
            <a href="{{ route('medecin.teleconsultations.index') }}"
               class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg text-sm font-medium hover:bg-gray-50">
                Annuler
            </a>
            <button type="submit" class="px-5 py-2 bg-sky-600 text-white rounded-lg text-sm font-medium hover:bg-sky-700">
                Créer la salle
            </button>
        </div>
    </form>
</div>
@endsection
