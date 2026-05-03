@extends('layouts.dashboard')
@section('title', 'Ma structure')
@section('page-title', 'Tableau de bord — Structure médicale')
@section('content')
<div class="py-6 space-y-6">
    @if(session('success'))
        <div class="p-3 bg-green-50 border border-green-200 text-green-700 rounded-lg text-sm">{{ session('success') }}</div>
    @endif

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <a href="{{ route('structure.medecins.index') }}" class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 hover:border-sky-200 hover:shadow-md transition-all">
            <p class="text-sm text-gray-500">Médecins affiliés</p>
            <p class="text-3xl font-bold text-gray-900 mt-2">{{ $stats['medecins'] }}</p>
        </a>
        <a href="{{ route('structure.appointments.index') }}" class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 hover:border-sky-200 hover:shadow-md transition-all">
            <p class="text-sm text-gray-500">RDV aujourd'hui</p>
            <p class="text-3xl font-bold text-sky-600 mt-2">{{ $stats['appointments_today'] }}</p>
        </a>
        <a href="{{ route('structure.invoices.index') }}" class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 hover:border-sky-200 hover:shadow-md transition-all">
            <p class="text-sm text-gray-500">Revenu du mois</p>
            <p class="text-2xl font-bold text-green-600 mt-2">{{ format_currency($stats['revenue_month']) }}</p>
        </a>
        <a href="{{ route('structure.payouts.index') }}" class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 hover:border-sky-200 hover:shadow-md transition-all">
            <p class="text-sm text-gray-500">Reversements en attente</p>
            <p class="text-2xl font-bold text-amber-600 mt-2">{{ format_currency($stats['pending_payouts']) }}</p>
        </a>
    </div>

    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
        <h2 class="text-base font-semibold text-gray-900 mb-4">Derniers rendez-vous</h2>
        @if($recentAppointments->isEmpty())
            <p class="text-sm text-gray-400">Aucun rendez-vous récent.</p>
        @else
        <div class="space-y-3">
            @foreach($recentAppointments as $appt)
            <div class="flex items-center justify-between gap-4 py-2 border-b border-gray-50 last:border-0">
                <div>
                    <p class="text-sm font-medium text-gray-900">{{ $appt->patient?->full_name }}</p>
                    <p class="text-xs text-gray-500">Dr {{ $appt->medecin?->full_name }}</p>
                </div>
                <div class="text-right">
                    <p class="text-xs text-gray-600">{{ $appt->scheduled_at?->format('d/m/Y H:i') }}</p>
                    @php $c=['pending'=>'amber','confirmed'=>'green','completed'=>'sky','cancelled'=>'red'][$appt->status]??'gray'; @endphp
                    <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium bg-{{ $c }}-100 text-{{ $c }}-800">{{ $appt->status }}</span>
                </div>
            </div>
            @endforeach
        </div>
        @endif
    </div>
</div>
@endsection
