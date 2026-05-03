@extends('layouts.dashboard')
@section('title', 'Statistiques santé')
@section('page-title', 'Statistiques santé nationale')
@section('content')
<div class="py-6 space-y-6">
    <div class="grid grid-cols-2 lg:grid-cols-3 gap-4">
        @foreach([
            ['label'=>'Patients inscrits','value'=>$stats['patients'],'color'=>'sky'],
            ['label'=>'Médecins actifs','value'=>$stats['medecins'],'color'=>'green'],
            ['label'=>'Structures actives','value'=>$stats['structures'],'color'=>'violet'],
            ['label'=>'Total consultations','value'=>$stats['consultations_total'],'color'=>'amber'],
            ['label'=>'RDV total','value'=>$stats['appointments_total'],'color'=>'gray'],
            ['label'=>'RDV ce mois','value'=>$stats['appointments_month'],'color'=>'sky'],
        ] as $s)
        <div class="bg-white border border-{{ $s['color'] }}-100 rounded-lg shadow-sm p-5">
            <p class="text-sm text-{{ $s['color'] }}-700">{{ $s['label'] }}</p>
            <p class="mt-2 text-2xl font-semibold text-{{ $s['color'] }}-700">{{ $s['value'] }}</p>
        </div>
        @endforeach
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white border border-gray-100 rounded-lg shadow-sm p-5">
            <h2 class="text-base font-semibold text-gray-900 mb-4">Top spécialités</h2>
            <div class="space-y-3">
                @foreach($topSpecialties as $item)
                <div class="flex items-center justify-between gap-3">
                    <span class="text-sm text-gray-700">{{ $item->specialty }}</span>
                    <span class="text-sm font-semibold text-gray-900 shrink-0">{{ $item->count }} médecins</span>
                </div>
                @endforeach
            </div>
        </div>

        <div class="bg-white border border-gray-100 rounded-lg shadow-sm p-5">
            <h2 class="text-base font-semibold text-gray-900 mb-4">Médecins par ville</h2>
            <div class="space-y-3">
                @foreach($topCities as $item)
                <div class="flex items-center justify-between gap-3">
                    <span class="text-sm text-gray-700">{{ $item->city }}</span>
                    <span class="text-sm font-semibold text-gray-900 shrink-0">{{ $item->count }} médecins</span>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="bg-white border border-gray-100 rounded-lg shadow-sm p-5">
        <h2 class="text-base font-semibold text-gray-900 mb-4">Activité mensuelle ({{ now()->year }})</h2>
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm divide-y divide-gray-100">
                <thead class="text-xs text-gray-500 uppercase">
                    <tr><th class="py-2 text-left">Mois</th><th class="py-2 text-right">Rendez-vous</th></tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach(['01'=>'Janvier','02'=>'Février','03'=>'Mars','04'=>'Avril','05'=>'Mai','06'=>'Juin','07'=>'Juillet','08'=>'Août','09'=>'Septembre','10'=>'Octobre','11'=>'Novembre','12'=>'Décembre'] as $m=>$label)
                    <tr class="{{ $m == now()->format('m') ? 'bg-sky-50' : '' }}">
                        <td class="py-2 font-medium text-gray-800">{{ $label }}</td>
                        <td class="py-2 text-right text-gray-700">{{ $appointmentsByMonth[$m] ?? '—' }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
