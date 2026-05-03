@extends('layouts.dashboard')
@section('title', 'Nouvelle dispensation')
@section('page-title', 'Dispenser une ordonnance')
@section('content')
<div class="py-6 max-w-2xl">
    <form method="POST" action="{{ route('pharmacie.dispensations.store') }}" id="disp-form" class="space-y-6">
        @csrf

        @if($prescription)
        <input type="hidden" name="prescription_id" value="{{ $prescription->id }}">
        <div class="bg-sky-50 border border-sky-200 rounded-xl p-4">
            <p class="text-xs font-medium text-sky-600 mb-1">Ordonnance</p>
            <p class="text-sm font-semibold text-sky-900">{{ $prescription->number }} — {{ $prescription->patient->full_name }}</p>
            <p class="text-xs text-sky-700 mt-0.5">
                Prescrit par Dr {{ $prescription->medecin?->full_name ?? '—' }} le {{ $prescription->created_at->format('d/m/Y') }}
            </p>
        </div>
        @else
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Ordonnance <span class="text-red-500">*</span></label>
            <select name="prescription_id" id="prescription-select" required
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-sky-500 focus:outline-none @error('prescription_id') border-red-500 @enderror">
                <option value="">Sélectionner une ordonnance…</option>
                @foreach(App\Models\Prescription::with('patient')->where('status','active')->latest()->get() as $rx)
                <option value="{{ $rx->id }}" {{ old('prescription_id') == $rx->id ? 'selected' : '' }}>
                    {{ $rx->number }} — {{ $rx->patient->full_name }}
                </option>
                @endforeach
            </select>
            @error('prescription_id')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
        </div>
        @endif

        {{-- Medication items --}}
        <div class="bg-white border border-gray-100 rounded-xl shadow-sm p-5">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-sm font-semibold text-gray-700 uppercase tracking-wide">Médicaments dispensés</h3>
                <button type="button" id="add-item"
                        class="px-3 py-1.5 bg-sky-50 text-sky-700 rounded-lg text-xs font-medium hover:bg-sky-100">
                    + Ajouter
                </button>
            </div>

            <div id="items-container" class="space-y-3">
                @if($prescription && $prescription->items->isNotEmpty())
                    @foreach($prescription->items as $idx => $item)
                    <div class="item-row grid grid-cols-3 gap-3 items-end border-b border-gray-50 pb-3 last:border-0 last:pb-0 relative">
                        <div class="col-span-3 sm:col-span-1">
                            <label class="block text-xs font-medium text-gray-600 mb-1">Médicament</label>
                            <input type="text" name="items_dispensed[{{ $idx }}][medication_name]" required
                                   value="{{ old('items_dispensed.'.$idx.'.medication_name', $item->medication_name) }}"
                                   class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-sky-500 focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-600 mb-1">Quantité <span class="text-red-500">*</span></label>
                            <input type="number" name="items_dispensed[{{ $idx }}][quantity]" required min="1"
                                   value="{{ old('items_dispensed.'.$idx.'.quantity', $item->quantity ?? 1) }}"
                                   class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-sky-500 focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-600 mb-1">Prix unitaire (XAF) <span class="text-red-500">*</span></label>
                            <input type="number" name="items_dispensed[{{ $idx }}][unit_price]" required min="0"
                                   value="{{ old('items_dispensed.'.$idx.'.unit_price', 0) }}"
                                   class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-sky-500 focus:outline-none">
                        </div>
                        @if($loop->index > 0)
                        <button type="button" class="remove-item absolute -top-1 right-0 text-gray-400 hover:text-red-500 text-lg leading-none">×</button>
                        @endif
                    </div>
                    @endforeach
                @elseif(old('items_dispensed'))
                    @foreach(old('items_dispensed') as $idx => $oldItem)
                    <div class="item-row grid grid-cols-3 gap-3 items-end border-b border-gray-50 pb-3 last:border-0 last:pb-0 relative">
                        <div class="col-span-3 sm:col-span-1">
                            <label class="block text-xs font-medium text-gray-600 mb-1">Médicament</label>
                            <input type="text" name="items_dispensed[{{ $idx }}][medication_name]" required
                                   value="{{ $oldItem['medication_name'] ?? '' }}"
                                   class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-sky-500 focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-600 mb-1">Quantité <span class="text-red-500">*</span></label>
                            <input type="number" name="items_dispensed[{{ $idx }}][quantity]" required min="1"
                                   value="{{ $oldItem['quantity'] ?? 1 }}"
                                   class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-sky-500 focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-600 mb-1">Prix unitaire (XAF) <span class="text-red-500">*</span></label>
                            <input type="number" name="items_dispensed[{{ $idx }}][unit_price]" required min="0"
                                   value="{{ $oldItem['unit_price'] ?? 0 }}"
                                   class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-sky-500 focus:outline-none">
                        </div>
                        @if($idx > 0)
                        <button type="button" class="remove-item absolute -top-1 right-0 text-gray-400 hover:text-red-500 text-lg leading-none">×</button>
                        @endif
                    </div>
                    @endforeach
                @else
                <div class="item-row grid grid-cols-3 gap-3 items-end border-b border-gray-50 pb-3 last:border-0 last:pb-0 relative">
                    <div class="col-span-3 sm:col-span-1">
                        <label class="block text-xs font-medium text-gray-600 mb-1">Médicament</label>
                        <input type="text" name="items_dispensed[0][medication_name]" required placeholder="Amoxicilline"
                               class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-sky-500 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-600 mb-1">Quantité <span class="text-red-500">*</span></label>
                        <input type="number" name="items_dispensed[0][quantity]" required min="1" value="1"
                               class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-sky-500 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-600 mb-1">Prix unitaire (XAF) <span class="text-red-500">*</span></label>
                        <input type="number" name="items_dispensed[0][unit_price]" required min="0" value="0"
                               class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-sky-500 focus:outline-none">
                    </div>
                </div>
                @endif
            </div>

            {{-- Running total --}}
            <div class="mt-4 pt-3 border-t border-gray-100 flex justify-end">
                <p class="text-sm text-gray-600">Total estimé: <span id="total-display" class="font-bold text-gray-900">0 XAF</span></p>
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
                @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
            </ul>
        </div>
        @endif

        <div class="flex gap-3">
            <a href="{{ route('pharmacie.dispensations.index') }}"
               class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg text-sm font-medium hover:bg-gray-50">
                Annuler
            </a>
            <button type="submit" class="px-5 py-2 bg-sky-600 text-white rounded-lg text-sm font-medium hover:bg-sky-700">
                Enregistrer la dispensation
            </button>
        </div>
    </form>
</div>

<template id="item-template">
    <div class="item-row grid grid-cols-3 gap-3 items-end border-b border-gray-50 pb-3 relative">
        <div class="col-span-3 sm:col-span-1">
            <label class="block text-xs font-medium text-gray-600 mb-1">Médicament</label>
            <input type="text" name="" required placeholder="Médicament"
                   class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-sky-500 focus:outline-none">
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-600 mb-1">Quantité <span class="text-red-500">*</span></label>
            <input type="number" name="" required min="1" value="1"
                   class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-sky-500 focus:outline-none qty-input">
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-600 mb-1">Prix unitaire (XAF) <span class="text-red-500">*</span></label>
            <input type="number" name="" required min="0" value="0"
                   class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-sky-500 focus:outline-none price-input">
        </div>
        <button type="button" class="remove-item absolute -top-1 right-0 text-gray-400 hover:text-red-500 text-lg leading-none">×</button>
    </div>
</template>

<script>
(function () {
    const container  = document.getElementById('items-container');
    const addBtn     = document.getElementById('add-item');
    const tpl        = document.getElementById('item-template');
    const totalEl    = document.getElementById('total-display');
    const fields     = ['medication_name','quantity','unit_price'];

    function reindex() {
        container.querySelectorAll('.item-row').forEach((row, i) => {
            row.querySelectorAll('input').forEach((el, fi) => {
                el.name = `items_dispensed[${i}][${fields[fi]}]`;
            });
        });
    }

    function updateTotal() {
        let total = 0;
        container.querySelectorAll('.item-row').forEach(row => {
            const inputs = row.querySelectorAll('input[type=number]');
            const qty   = parseFloat(inputs[0]?.value || 0);
            const price = parseFloat(inputs[1]?.value || 0);
            total += qty * price;
        });
        totalEl.textContent = new Intl.NumberFormat('fr-CG').format(total) + ' XAF';
    }

    addBtn.addEventListener('click', () => {
        container.appendChild(tpl.content.cloneNode(true));
        reindex();
        updateTotal();
    });

    container.addEventListener('click', e => {
        if (e.target.classList.contains('remove-item')) {
            e.target.closest('.item-row').remove();
            reindex();
            updateTotal();
        }
    });

    container.addEventListener('input', e => {
        if (e.target.type === 'number') updateTotal();
    });

    reindex();
    updateTotal();
})();
</script>
@endsection
