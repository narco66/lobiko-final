@extends('layouts.dashboard')
@section('title', 'Mes consultations')
@section('page-title', 'Mes consultations')
@section('content')
<div class="py-6">
    @php
        $patient = auth()->user()->patient;
        $consultations = $patient ? \App\Models\Consultation::where('patient_id',$patient->id)->with('medecin')->when(request('status'), fn($q) => $q->where('status', request('status')))->latest()->paginate(15) : collect();
    @endphp

    <div class="mb-4">
        <form method="GET">
            <select name="status" onchange="this.form.submit()" class="rounded-lg border-gray-300 text-sm shadow-sm focus:ring-sky-500 focus:border-sky-500">
                <option value="">Tous les statuts</option>
                @foreach(['in_progress'=>'En cours','completed'=>'Terminée'] as $v=>$l)
                    <option value="{{ $v }}" {{ request('status')==$v?'selected':'' }}>{{ $l }}</option>
                @endforeach
            </select>
        </form>
    </div>

    @if($consultations->isEmpty())
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-12 text-center">
        <p class="text-gray-400 text-sm">Aucune consultation trouvée.</p>
        <a href="{{ route('patient.medecins.index') }}" class="mt-4 inline-block px-4 py-2 bg-sky-600 text-white rounded-lg text-sm font-medium hover:bg-sky-700">Prendre un RDV</a>
    </div>
    @else
    <div class="space-y-4">
        @foreach($consultations as $consultation)
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="font-semibold text-gray-900">Dr {{ $consultation->medecin?->full_name }}</p>
                    <p class="text-sm text-gray-500 mt-0.5">{{ $consultation->chief_complaint }}</p>
                    @if($consultation->diagnosis)
                        <p class="text-sm text-sky-700 mt-1"><span class="font-medium">Diagnostic:</span> {{ $consultation->diagnosis }}</p>
                    @endif
                    <p class="text-xs text-gray-400 mt-2">{{ $consultation->started_at?->format('d/m/Y') }}</p>
                </div>
                @php $c=$consultation->status==='completed'?'green':'amber'; $l=$consultation->status==='completed'?'Terminée':'En cours'; @endphp
                <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-medium bg-{{ $c }}-100 text-{{ $c }}-800 shrink-0">{{ $l }}</span>
            </div>
        </div>
        @endforeach
    </div>
    <div class="mt-4">{{ $consultations->withQueryString()->links() }}</div>
    @endif
</div>
@endsection
