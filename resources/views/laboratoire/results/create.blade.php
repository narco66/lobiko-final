@extends('layouts.dashboard')
@section('title', 'Saisir des résultats')
@section('page-title', 'Saisir des résultats')
@section('content')
<div class="py-6 max-w-3xl">
    <form method="POST" action="{{ route('laboratoire.results.store') }}" id="results-form" class="space-y-6">
        @csrf

        @if($order)
        <input type="hidden" name="lab_order_id" value="{{ $order->id }}">
        <div class="bg-sky-50 border border-sky-200 rounded-xl p-4">
            <p class="text-xs font-medium text-sky-600 mb-1">Prescription de laboratoire</p>
            <p class="text-sm font-semibold text-sky-900">{{ $order->patient->full_name }}</p>
            @if($order->test_types)
                <p class="text-xs text-sky-700 mt-0.5">{{ $order->test_types }}</p>
            @endif
            <p class="text-xs text-sky-600 mt-1">Prescrit le {{ $order->created_at->format('d/m/Y') }}</p>
        </div>
        @else
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Prescription <span class="text-red-500">*</span></label>
            <select name="lab_order_id" required
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-sky-500 focus:outline-none @error('lab_order_id') border-red-500 @enderror">
                <option value="">Sélectionner une prescription…</option>
                @foreach(App\Models\LabOrder::with('patient')->whereIn('status',['accepted','in_progress'])->latest()->get() as $lo)
                <option value="{{ $lo->id }}" {{ old('lab_order_id') == $lo->id ? 'selected' : '' }}>
                    {{ $lo->patient->full_name }} — {{ $lo->created_at->format('d/m/Y') }}
                    @if($lo->test_types) ({{ $lo->test_types }}) @endif
                </option>
                @endforeach
            </select>
            @error('lab_order_id')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
        </div>
        @endif

        {{-- Result rows --}}
        <div class="bg-white border border-gray-100 rounded-xl shadow-sm p-5">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-sm font-semibold text-gray-700 uppercase tracking-wide">Résultats d'analyses</h3>
                <button type="button" id="add-result"
                        class="px-3 py-1.5 bg-sky-50 text-sky-700 rounded-lg text-xs font-medium hover:bg-sky-100">
                    + Ajouter une analyse
                </button>
            </div>

            <div id="results-container" class="space-y-4">
                @if(old('results'))
                    @foreach(old('results') as $idx => $oldResult)
                    <div class="result-row border border-gray-100 rounded-xl p-4 relative">
                        <button type="button" class="remove-result absolute top-2 right-2 text-gray-400 hover:text-red-500 text-lg leading-none">×</button>
                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                            <div class="col-span-2">
                                <label class="block text-xs font-medium text-gray-600 mb-1">Analyse <span class="text-red-500">*</span></label>
                                <input type="text" name="results[{{ $idx }}][analysis_name]" required
                                       value="{{ $oldResult['analysis_name'] ?? '' }}"
                                       placeholder="Hémoglobine"
                                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-sky-500 focus:outline-none">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-600 mb-1">Résultat</label>
                                <input type="text" name="results[{{ $idx }}][result_value]"
                                       value="{{ $oldResult['result_value'] ?? '' }}"
                                       placeholder="12.5"
                                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-sky-500 focus:outline-none">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-600 mb-1">Unité</label>
                                <input type="text" name="results[{{ $idx }}][unit]"
                                       value="{{ $oldResult['unit'] ?? '' }}"
                                       placeholder="g/dL"
                                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-sky-500 focus:outline-none">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-600 mb-1">Valeurs normales</label>
                                <input type="text" name="results[{{ $idx }}][reference_range]"
                                       value="{{ $oldResult['reference_range'] ?? '' }}"
                                       placeholder="12–16"
                                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-sky-500 focus:outline-none">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-600 mb-1">Interprétation</label>
                                <select name="results[{{ $idx }}][flag]"
                                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-sky-500 focus:outline-none">
                                    <option value="N" {{ ($oldResult['flag'] ?? 'N') === 'N' ? 'selected' : '' }}>Normal</option>
                                    <option value="H" {{ ($oldResult['flag'] ?? '') === 'H' ? 'selected' : '' }}>Élevé (H)</option>
                                    <option value="L" {{ ($oldResult['flag'] ?? '') === 'L' ? 'selected' : '' }}>Bas (L)</option>
                                    <option value="C" {{ ($oldResult['flag'] ?? '') === 'C' ? 'selected' : '' }}>Critique (C)</option>
                                </select>
                            </div>
                            <div class="col-span-2 sm:col-span-3">
                                <label class="block text-xs font-medium text-gray-600 mb-1">Commentaire</label>
                                <input type="text" name="results[{{ $idx }}][interpretation]"
                                       value="{{ $oldResult['interpretation'] ?? '' }}"
                                       placeholder="Légère anémie microcytaire…"
                                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-sky-500 focus:outline-none">
                            </div>
                        </div>
                    </div>
                    @endforeach
                @else
                <div class="result-row border border-gray-100 rounded-xl p-4 relative">
                    <button type="button" class="remove-result absolute top-2 right-2 text-gray-400 hover:text-red-500 text-lg leading-none hidden">×</button>
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                        <div class="col-span-2">
                            <label class="block text-xs font-medium text-gray-600 mb-1">Analyse <span class="text-red-500">*</span></label>
                            <input type="text" name="results[0][analysis_name]" required placeholder="Hémoglobine"
                                   class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-sky-500 focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-600 mb-1">Résultat</label>
                            <input type="text" name="results[0][result_value]" placeholder="12.5"
                                   class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-sky-500 focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-600 mb-1">Unité</label>
                            <input type="text" name="results[0][unit]" placeholder="g/dL"
                                   class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-sky-500 focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-600 mb-1">Valeurs normales</label>
                            <input type="text" name="results[0][reference_range]" placeholder="12–16"
                                   class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-sky-500 focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-600 mb-1">Interprétation</label>
                            <select name="results[0][flag]"
                                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-sky-500 focus:outline-none">
                                <option value="N" selected>Normal</option>
                                <option value="H">Élevé (H)</option>
                                <option value="L">Bas (L)</option>
                                <option value="C">Critique (C)</option>
                            </select>
                        </div>
                        <div class="col-span-2 sm:col-span-3">
                            <label class="block text-xs font-medium text-gray-600 mb-1">Commentaire</label>
                            <input type="text" name="results[0][interpretation]" placeholder="Légère anémie microcytaire…"
                                   class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-sky-500 focus:outline-none">
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div>

        @if($errors->any())
        <div class="p-3 bg-red-50 border border-red-200 rounded-lg text-sm text-red-700">
            <ul class="list-disc list-inside space-y-1">
                @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
            </ul>
        </div>
        @endif

        <div class="flex gap-3">
            <a href="{{ route('laboratoire.results.index') }}"
               class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg text-sm font-medium hover:bg-gray-50">
                Annuler
            </a>
            <button type="submit" class="px-5 py-2 bg-sky-600 text-white rounded-lg text-sm font-medium hover:bg-sky-700">
                Enregistrer les résultats
            </button>
        </div>
    </form>
</div>

<template id="result-template">
    <div class="result-row border border-gray-100 rounded-xl p-4 relative">
        <button type="button" class="remove-result absolute top-2 right-2 text-gray-400 hover:text-red-500 text-lg leading-none">×</button>
        <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
            <div class="col-span-2">
                <label class="block text-xs font-medium text-gray-600 mb-1">Analyse <span class="text-red-500">*</span></label>
                <input type="text" name="" required placeholder="Hémoglobine"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-sky-500 focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Résultat</label>
                <input type="text" name="" placeholder="12.5"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-sky-500 focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Unité</label>
                <input type="text" name="" placeholder="g/dL"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-sky-500 focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Valeurs normales</label>
                <input type="text" name="" placeholder="12–16"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-sky-500 focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Interprétation</label>
                <select name="" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-sky-500 focus:outline-none">
                    <option value="N" selected>Normal</option>
                    <option value="H">Élevé (H)</option>
                    <option value="L">Bas (L)</option>
                    <option value="C">Critique (C)</option>
                </select>
            </div>
            <div class="col-span-2 sm:col-span-3">
                <label class="block text-xs font-medium text-gray-600 mb-1">Commentaire</label>
                <input type="text" name="" placeholder="Légère anémie microcytaire…"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-sky-500 focus:outline-none">
            </div>
        </div>
    </div>
</template>

<script>
(function () {
    const container = document.getElementById('results-container');
    const addBtn    = document.getElementById('add-result');
    const tpl       = document.getElementById('result-template');
    const fields    = ['analysis_name','result_value','unit','reference_range','flag','interpretation'];

    function reindex() {
        container.querySelectorAll('.result-row').forEach((row, i) => {
            row.querySelectorAll('input, select').forEach((el, fi) => {
                el.name = `results[${i}][${fields[fi]}]`;
            });
            const btn = row.querySelector('.remove-result');
            if (btn) btn.classList.toggle('hidden', container.querySelectorAll('.result-row').length === 1);
        });
    }

    addBtn.addEventListener('click', () => {
        container.appendChild(tpl.content.cloneNode(true));
        reindex();
    });

    container.addEventListener('click', e => {
        if (e.target.classList.contains('remove-result')) {
            e.target.closest('.result-row').remove();
            reindex();
        }
    });

    reindex();
})();
</script>
@endsection
