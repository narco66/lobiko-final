@extends('layouts.dashboard')
@section('title', 'Nouvelle ordonnance')
@section('page-title', 'Nouvelle ordonnance')
@section('content')
<div class="py-6 max-w-2xl">
    <form method="POST" action="{{ route('medecin.prescriptions.store') }}" id="rx-form" class="space-y-6">
        @csrf

        @if($consultation)
        <input type="hidden" name="consultation_id" value="{{ $consultation->id }}">
        <input type="hidden" name="patient_id" value="{{ $consultation->patient_id }}">
        <div class="bg-sky-50 border border-sky-200 rounded-xl p-4">
            <p class="text-xs font-medium text-sky-600 mb-1">Consultation liée</p>
            <p class="text-sm font-semibold text-sky-900">{{ $consultation->patient->full_name }}</p>
            <p class="text-xs text-sky-700 mt-0.5">{{ $consultation->started_at?->translatedFormat('d M Y') }}</p>
        </div>
        @else
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Patient <span class="text-red-500">*</span></label>
            <select name="patient_id" required
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-sky-500 focus:outline-none @error('patient_id') border-red-500 @enderror">
                <option value="">Sélectionner un patient…</option>
                @foreach(auth()->user()->medecin?->appointments()->distinct('patient_id')->with('patient')->get()->pluck('patient')->unique('id') ?? [] as $pt)
                <option value="{{ $pt->id }}" {{ old('patient_id') == $pt->id ? 'selected' : '' }}>
                    {{ $pt->full_name }}
                </option>
                @endforeach
            </select>
            @error('patient_id')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
        </div>
        @endif

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Valide jusqu'au</label>
                <input type="date" name="valid_until"
                       value="{{ old('valid_until', now()->addDays(30)->format('Y-m-d')) }}"
                       min="{{ now()->addDay()->format('Y-m-d') }}"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-sky-500 focus:outline-none @error('valid_until') border-red-500 @enderror">
                @error('valid_until')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>
        </div>

        {{-- Medication items --}}
        <div class="bg-white border border-gray-100 rounded-xl shadow-sm p-5">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-sm font-semibold text-gray-700 uppercase tracking-wide">Médicaments</h3>
                <button type="button" id="add-item"
                        class="px-3 py-1.5 bg-sky-50 text-sky-700 rounded-lg text-xs font-medium hover:bg-sky-100">
                    + Ajouter
                </button>
            </div>

            <div id="items-container" class="space-y-4">
                @if(old('items'))
                    @foreach(old('items') as $idx => $oldItem)
                    <div class="item-row border border-gray-100 rounded-xl p-4 relative">
                        <button type="button" class="remove-item absolute top-2 right-2 text-gray-400 hover:text-red-500 text-lg leading-none">×</button>
                        <div class="grid grid-cols-2 gap-3">
                            <div class="col-span-2">
                                <label class="block text-xs font-medium text-gray-600 mb-1">Médicament <span class="text-red-500">*</span></label>
                                <input type="text" name="items[{{ $idx }}][medication_name]" required
                                       value="{{ $oldItem['medication_name'] ?? '' }}"
                                       placeholder="Amoxicilline 500 mg"
                                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-sky-500 focus:outline-none">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-600 mb-1">Dosage</label>
                                <input type="text" name="items[{{ $idx }}][dosage]"
                                       value="{{ $oldItem['dosage'] ?? '' }}"
                                       placeholder="500 mg"
                                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-sky-500 focus:outline-none">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-600 mb-1">Fréquence</label>
                                <input type="text" name="items[{{ $idx }}][frequency]"
                                       value="{{ $oldItem['frequency'] ?? '' }}"
                                       placeholder="3× par jour"
                                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-sky-500 focus:outline-none">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-600 mb-1">Durée</label>
                                <input type="text" name="items[{{ $idx }}][duration]"
                                       value="{{ $oldItem['duration'] ?? '' }}"
                                       placeholder="7 jours"
                                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-sky-500 focus:outline-none">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-600 mb-1">Quantité</label>
                                <input type="number" name="items[{{ $idx }}][quantity]" min="1"
                                       value="{{ $oldItem['quantity'] ?? 1 }}"
                                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-sky-500 focus:outline-none">
                            </div>
                            <div class="col-span-2">
                                <label class="block text-xs font-medium text-gray-600 mb-1">Instructions spéciales</label>
                                <input type="text" name="items[{{ $idx }}][instructions]"
                                       value="{{ $oldItem['instructions'] ?? '' }}"
                                       placeholder="À prendre avant les repas"
                                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-sky-500 focus:outline-none">
                            </div>
                        </div>
                    </div>
                    @endforeach
                @else
                <div class="item-row border border-gray-100 rounded-xl p-4 relative">
                    <button type="button" class="remove-item absolute top-2 right-2 text-gray-400 hover:text-red-500 text-lg leading-none hidden">×</button>
                    <div class="grid grid-cols-2 gap-3">
                        <div class="col-span-2">
                            <label class="block text-xs font-medium text-gray-600 mb-1">Médicament <span class="text-red-500">*</span></label>
                            <input type="text" name="items[0][medication_name]" required
                                   placeholder="Amoxicilline 500 mg"
                                   class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-sky-500 focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-600 mb-1">Dosage</label>
                            <input type="text" name="items[0][dosage]" placeholder="500 mg"
                                   class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-sky-500 focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-600 mb-1">Fréquence</label>
                            <input type="text" name="items[0][frequency]" placeholder="3× par jour"
                                   class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-sky-500 focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-600 mb-1">Durée</label>
                            <input type="text" name="items[0][duration]" placeholder="7 jours"
                                   class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-sky-500 focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-600 mb-1">Quantité</label>
                            <input type="number" name="items[0][quantity]" min="1" value="1"
                                   class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-sky-500 focus:outline-none">
                        </div>
                        <div class="col-span-2">
                            <label class="block text-xs font-medium text-gray-600 mb-1">Instructions spéciales</label>
                            <input type="text" name="items[0][instructions]" placeholder="À prendre avant les repas"
                                   class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-sky-500 focus:outline-none">
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Notes</label>
            <textarea name="notes" rows="2"
                      class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-sky-500 focus:outline-none resize-none">{{ old('notes') }}</textarea>
        </div>

        @if($errors->any())
        <div class="p-3 bg-red-50 border border-red-200 rounded-lg text-sm text-red-700">
            <ul class="list-disc list-inside space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <div class="flex gap-3">
            <a href="{{ route('medecin.prescriptions.index') }}"
               class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg text-sm font-medium hover:bg-gray-50">
                Annuler
            </a>
            <button type="submit" class="px-5 py-2 bg-sky-600 text-white rounded-lg text-sm font-medium hover:bg-sky-700">
                Créer l'ordonnance
            </button>
        </div>
    </form>
</div>

<template id="item-template">
    <div class="item-row border border-gray-100 rounded-xl p-4 relative">
        <button type="button" class="remove-item absolute top-2 right-2 text-gray-400 hover:text-red-500 text-lg leading-none">×</button>
        <div class="grid grid-cols-2 gap-3">
            <div class="col-span-2">
                <label class="block text-xs font-medium text-gray-600 mb-1">Médicament <span class="text-red-500">*</span></label>
                <input type="text" name="" required placeholder="Amoxicilline 500 mg"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-sky-500 focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Dosage</label>
                <input type="text" name="" placeholder="500 mg"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-sky-500 focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Fréquence</label>
                <input type="text" name="" placeholder="3× par jour"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-sky-500 focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Durée</label>
                <input type="text" name="" placeholder="7 jours"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-sky-500 focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Quantité</label>
                <input type="number" name="" min="1" value="1"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-sky-500 focus:outline-none">
            </div>
            <div class="col-span-2">
                <label class="block text-xs font-medium text-gray-600 mb-1">Instructions spéciales</label>
                <input type="text" name="" placeholder="À prendre avant les repas"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-sky-500 focus:outline-none">
            </div>
        </div>
    </div>
</template>

<script>
(function () {
    const container = document.getElementById('items-container');
    const addBtn    = document.getElementById('add-item');
    const tpl       = document.getElementById('item-template');
    const fields    = ['medication_name','dosage','frequency','duration','quantity','instructions'];

    function reindex() {
        container.querySelectorAll('.item-row').forEach((row, i) => {
            fields.forEach((f, fi) => {
                const input = row.querySelectorAll('input')[fi];
                if (input) input.name = `items[${i}][${f}]`;
            });
            const btn = row.querySelector('.remove-item');
            if (btn) btn.classList.toggle('hidden', container.querySelectorAll('.item-row').length === 1);
        });
    }

    addBtn.addEventListener('click', () => {
        const clone = tpl.content.cloneNode(true);
        container.appendChild(clone);
        reindex();
    });

    container.addEventListener('click', e => {
        if (e.target.classList.contains('remove-item')) {
            e.target.closest('.item-row').remove();
            reindex();
        }
    });

    reindex();
})();
</script>
@endsection
