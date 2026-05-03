@extends('layouts.dashboard')
@section('title', 'Dispensation')
@section('page-title', 'Détail de la dispensation')
@section('content')
<div class="py-6 space-y-6 max-w-3xl">

    @php $pres = $dispensation->prescription; @endphp

    <div class="bg-white border border-gray-100 rounded-xl shadow-sm p-6">
        <div class="flex items-start justify-between gap-4 mb-5">
            <div>
                <h2 class="text-lg font-semibold text-gray-900">Dispensation</h2>
                <p class="text-sm text-gray-500 mt-0.5">
                    Patient : <span class="font-medium text-gray-700">{{ $pres?->patient?->full_name ?? '—' }}</span>
                </p>
                @if($pres?->medecin)
                <p class="text-sm text-gray-500">
                    Ordonnance de : <span class="font-medium text-gray-700">{{ $pres->medecin->full_name }}</span>
                </p>
                @endif
                <p class="text-sm text-gray-500">
                    Dispensé le {{ $dispensation->dispensed_at?->translatedFormat('d M Y à H:i') ?? '—' }}
                </p>
            </div>
            <span class="inline-flex px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800 shrink-0">
                Complète
            </span>
        </div>

        {{-- Items dispensed --}}
        @if($dispensation->items_dispensed && count($dispensation->items_dispensed))
        <div class="mb-5">
            <h3 class="text-sm font-semibold text-gray-700 uppercase tracking-wide mb-3">Médicaments dispensés</h3>
            <div class="border border-gray-100 rounded-lg overflow-hidden">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 text-gray-500 text-xs uppercase">
                        <tr>
                            <th class="px-4 py-2 text-left">Médicament</th>
                            <th class="px-4 py-2 text-right">Qté</th>
                            <th class="px-4 py-2 text-right">PU</th>
                            <th class="px-4 py-2 text-right">Sous-total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach($dispensation->items_dispensed as $item)
                        @php $sub = ($item['quantity'] ?? 0) * ($item['unit_price'] ?? 0); @endphp
                        <tr>
                            <td class="px-4 py-3 text-gray-800">{{ $item['medication_name'] ?? '—' }}</td>
                            <td class="px-4 py-3 text-right text-gray-600">{{ $item['quantity'] ?? '—' }}</td>
                            <td class="px-4 py-3 text-right text-gray-600">{{ format_currency($item['unit_price'] ?? 0) }}</td>
                            <td class="px-4 py-3 text-right font-medium text-gray-800">{{ format_currency($sub) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="bg-gray-50">
                        <tr>
                            <td colspan="3" class="px-4 py-3 text-right font-semibold text-gray-700">Total</td>
                            <td class="px-4 py-3 text-right font-bold text-gray-900">{{ format_currency($dispensation->total_amount) }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
        @endif

        @if($dispensation->notes)
        <div class="bg-amber-50 rounded-lg p-4">
            <p class="text-xs font-medium text-amber-700 mb-1">Notes</p>
            <p class="text-sm text-amber-900">{{ $dispensation->notes }}</p>
        </div>
        @endif
    </div>

    {{-- Original prescription link --}}
    @if($pres)
    <div class="bg-white border border-gray-100 rounded-xl shadow-sm p-5">
        <h3 class="text-base font-semibold text-gray-900 mb-3">Ordonnance d'origine</h3>
        <div class="flex items-center justify-between gap-3">
            <div>
                <p class="text-sm font-mono text-gray-700">{{ $pres->number }}</p>
                <p class="text-xs text-gray-400 mt-0.5">Créée le {{ $pres->created_at->translatedFormat('d M Y') }}</p>
            </div>
            <a href="{{ route('pharmacie.prescriptions.show', $pres) }}"
               class="text-sm text-blue-600 hover:underline shrink-0">Voir →</a>
        </div>
    </div>
    @endif

    <div class="flex items-center gap-4">
        <a href="{{ route('pharmacie.dispensations.index') }}" class="text-sm text-gray-500 hover:text-gray-700">← Retour</a>
    </div>
</div>
@endsection
