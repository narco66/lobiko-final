@extends('layouts.dashboard')
@section('title', 'Téléconsultations')
@section('page-title', 'Téléconsultations')
@section('content')
<div class="py-6 space-y-6">
    @php
        $medecin = auth()->user()->medecin;
        $upcomingTele = $medecin ? \App\Models\Appointment::where('medecin_id',$medecin->id)->where('type','teleconsultation')->whereIn('status',['pending','confirmed'])->where('scheduled_at','>=',now())->with('patient')->orderBy('scheduled_at')->paginate(20) : collect();
    @endphp

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white border border-sky-100 rounded-lg shadow-sm p-5">
            <p class="text-sm text-sky-700">À venir</p>
            <p class="mt-2 text-2xl font-semibold text-sky-700">{{ $medecin ? \App\Models\Appointment::where('medecin_id',$medecin->id)->where('type','teleconsultation')->whereIn('status',['pending','confirmed'])->where('scheduled_at','>=',now())->count() : 0 }}</p>
        </div>
        <div class="bg-white border border-green-100 rounded-lg shadow-sm p-5">
            <p class="text-sm text-green-700">Terminées</p>
            <p class="mt-2 text-2xl font-semibold text-green-700">{{ $medecin ? \App\Models\Appointment::where('medecin_id',$medecin->id)->where('type','teleconsultation')->where('status','completed')->count() : 0 }}</p>
        </div>
        <div class="bg-white border border-violet-100 rounded-lg shadow-sm p-5">
            <p class="text-sm text-violet-700">Ce mois</p>
            <p class="mt-2 text-2xl font-semibold text-violet-700">{{ $medecin ? \App\Models\Appointment::where('medecin_id',$medecin->id)->where('type','teleconsultation')->whereMonth('scheduled_at',now()->month)->count() : 0 }}</p>
        </div>
    </div>

    <div class="bg-white border border-gray-100 rounded-lg shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-100">
            <h2 class="text-base font-semibold text-gray-900">Téléconsultations à venir</h2>
        </div>
        <table class="min-w-full divide-y divide-gray-100 text-sm">
            <thead class="bg-gray-50 text-xs text-gray-500 uppercase tracking-wider">
                <tr>
                    <th class="px-5 py-3 text-left">Patient</th>
                    <th class="px-5 py-3 text-left">Date & Heure</th>
                    <th class="px-5 py-3 text-left">Statut</th>
                    <th class="px-5 py-3 text-right">Rejoindre</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50 bg-white">
                @forelse($upcomingTele as $appt)
                <tr class="hover:bg-gray-50">
                    <td class="px-5 py-3 font-medium text-gray-900">{{ $appt->patient?->full_name }}</td>
                    <td class="px-5 py-3 text-gray-700">{{ $appt->scheduled_at->format('d/m/Y H:i') }}</td>
                    <td class="px-5 py-3">
                        @php $c=$appt->status==='confirmed'?'green':'amber'; @endphp
                        <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium bg-{{ $c }}-100 text-{{ $c }}-800">{{ $appt->status==='confirmed'?'Confirmé':'En attente' }}</span>
                    </td>
                    <td class="px-5 py-3 text-right">
                        @if($appt->status === 'confirmed')
                        <a href="#" class="px-3 py-1 text-xs bg-violet-600 text-white rounded-lg hover:bg-violet-700">Rejoindre</a>
                        @else
                        <span class="text-xs text-gray-400">Attente confirmation</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="4" class="px-5 py-8 text-center text-gray-400">Aucune téléconsultation prévue.</td></tr>
                @endforelse
            </tbody>
        </table>
        @if($upcomingTele instanceof \Illuminate\Pagination\LengthAwarePaginator)
        <div class="px-5 py-4">{{ $upcomingTele->links() }}</div>
        @endif
    </div>
</div>
@endsection
