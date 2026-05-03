@extends('layouts.dashboard')
@section('title', 'Dispensations')
@section('page-title', 'Dispensations')
@section('content')
<div class="py-6 space-y-6">
    <div class="flex justify-between items-center">
        <h2 class="text-sm text-gray-500">{{ $dispensations->total() }} dispensation(s)</h2>
        <a href="{{ route('pharmacie.dispensations.create') }}" class="px-4 py-2 bg-sky-600 text-white rounded-lg text-sm font-medium hover:bg-sky-700">+ Nouvelle dispensation</a>
    </div>

    <div class="bg-white border border-gray-100 rounded-lg shadow-sm overflow-hidden">
        <table class="min-w-full divide-y divide-gray-100 text-sm">
            <thead class="bg-gray-50 text-xs text-gray-500 uppercase tracking-wider">
                <tr>
                    <th class="px-5 py-3 text-left">Ordonnance</th>
                    <th class="px-5 py-3 text-left">Patient</th>
                    <th class="px-5 py-3 text-center">Médicaments</th>
                    <th class="px-5 py-3 text-right">Montant</th>
                    <th class="px-5 py-3 text-left">Date</th>
                    <th class="px-5 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50 bg-white">
                @forelse($dispensations as $dispensation)
                <tr class="hover:bg-gray-50">
                    <td class="px-5 py-3 font-mono text-xs text-gray-700">{{ $dispensation->prescription?->number }}</td>
                    <td class="px-5 py-3 font-medium text-gray-900">{{ $dispensation->prescription?->patient?->full_name }}</td>
                    <td class="px-5 py-3 text-center text-gray-700">{{ count($dispensation->items_dispensed ?? []) }}</td>
                    <td class="px-5 py-3 text-right font-medium text-gray-900">{{ format_currency($dispensation->total_amount) }}</td>
                    <td class="px-5 py-3 text-gray-400 text-xs">{{ $dispensation->dispensed_at?->format('d/m/Y H:i') }}</td>
                    <td class="px-5 py-3 text-right">
                        <a href="{{ route('pharmacie.dispensations.show', $dispensation) }}" class="px-3 py-1 text-xs bg-sky-50 text-sky-700 rounded-lg hover:bg-sky-100">Détail</a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="px-5 py-8 text-center text-gray-400">Aucune dispensation trouvée.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-5 py-4">{{ $dispensations->links() }}</div>
    </div>
</div>
@endsection
