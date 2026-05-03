@extends('layouts.dashboard')
@section('title', 'Mon cabinet')
@section('page-title', 'Mon cabinet médical')
@section('content')
<div class="py-6">
    <div class="mb-6">
        <h2 class="text-xl font-semibold text-gray-900">Bonjour, {{ auth()->user()->name }}</h2>
        <p class="text-gray-500 mt-1">{{ now()->translatedFormat('l d F Y') }}</p>
    </div>

    {{-- Stats --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        <a href="{{ route('medecin.appointments.index', ['date' => today()->toDateString()]) }}"
            class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 hover:border-sky-300 transition-all">
            <p class="text-xs text-gray-500 uppercase tracking-wide">RDV aujourd'hui</p>
            <p class="text-3xl font-bold text-sky-600 mt-1">{{ $todayCount }}</p>
            @if($pendingCount > 0)
                <p class="text-xs text-yellow-600 mt-1">{{ $pendingCount }} en attente de confirmation</p>
            @endif
        </a>
        <a href="{{ route('medecin.consultations.index') }}"
            class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 hover:border-green-300 transition-all">
            <p class="text-xs text-gray-500 uppercase tracking-wide">Consultations ce mois</p>
            <p class="text-3xl font-bold text-green-600 mt-1">{{ $monthConsult }}</p>
        </a>
        <a href="{{ route('medecin.patients.index') }}"
            class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 hover:border-indigo-300 transition-all">
            <p class="text-xs text-gray-500 uppercase tracking-wide">Patients suivis</p>
            <p class="text-3xl font-bold text-indigo-600 mt-1">{{ $patientCount }}</p>
        </a>
        <a href="{{ route('medecin.payouts.index') }}"
            class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 hover:border-orange-300 transition-all">
            <p class="text-xs text-gray-500 uppercase tracking-wide">Revenus du mois</p>
            <p class="text-2xl font-bold text-orange-600 mt-1">{{ format_currency($monthRevenue) }}</p>
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Today's agenda --}}
        <div class="lg:col-span-2">
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-sm font-semibold text-gray-900">Agenda du jour</h3>
                    <a href="{{ route('medecin.appointments.index') }}" class="text-xs text-sky-600 hover:underline">Voir tout →</a>
                </div>
                @if($todayAppointments->isEmpty())
                    <p class="text-gray-400 text-sm text-center py-8">Aucun rendez-vous aujourd'hui.</p>
                @else
                    <div class="space-y-3">
                        @foreach($todayAppointments as $appt)
                        <div class="flex items-center gap-4 p-3 bg-gray-50 rounded-lg">
                            <div class="text-center min-w-[44px]">
                                <p class="text-xs font-bold text-gray-700">{{ $appt->scheduled_at->format('H:i') }}</p>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-semibold text-gray-900 truncate">{{ $appt->patient?->full_name }}</p>
                                <p class="text-xs text-gray-500">{{ $appt->type === 'teleconsultation' ? 'Téléconsultation' : 'Consultation' }}</p>
                            </div>
                            <div class="flex gap-2 shrink-0">
                                @if($appt->status === 'pending')
                                    <form method="POST" action="{{ route('medecin.appointments.confirm', $appt) }}">
                                        @csrf
                                        <button class="text-xs px-2 py-1 bg-green-100 text-green-700 rounded hover:bg-green-200">Confirmer</button>
                                    </form>
                                @endif
                                <a href="{{ route('medecin.consultations.create', ['appointment_id' => $appt->id]) }}"
                                    class="text-xs px-2 py-1 bg-sky-100 text-sky-700 rounded hover:bg-sky-200">
                                    Consulter
                                </a>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        {{-- Quick links --}}
        <div class="space-y-3">
            @foreach([
                ['route' => 'medecin.appointments.index', 'label' => 'Tous les rendez-vous'],
                ['route' => 'medecin.consultations.index', 'label' => 'Consultations'],
                ['route' => 'medecin.prescriptions.index', 'label' => 'Ordonnances'],
                ['route' => 'medecin.patients.index', 'label' => 'Mes patients'],
                ['route' => 'medecin.teleconsultations.index', 'label' => 'Téléconsultations'],
                ['route' => 'medecin.invoices.index', 'label' => 'Factures'],
            ] as $item)
            <a href="{{ route($item['route']) }}" class="bg-white rounded-xl border border-gray-100 p-4 hover:border-sky-300 hover:shadow-sm transition-all flex items-center justify-between">
                <span class="text-sm font-medium text-gray-700">{{ $item['label'] }}</span>
                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
            @endforeach
        </div>
    </div>
</div>
@endsection
