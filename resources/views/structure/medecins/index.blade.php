@extends('layouts.dashboard')
@section('title', 'Médecins affiliés')
@section('page-title', 'Médecins affiliés')
@section('content')
<div class="py-6 space-y-6">
    <form method="GET" class="bg-white border border-gray-100 rounded-lg shadow-sm p-4 flex flex-wrap gap-3">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Nom, spécialité…"
            class="flex-1 min-w-[180px] rounded-lg border-gray-300 text-sm shadow-sm focus:ring-sky-500 focus:border-sky-500">
        <select name="status" class="rounded-lg border-gray-300 text-sm shadow-sm focus:ring-sky-500 focus:border-sky-500">
            <option value="">Tous les statuts</option>
            @foreach(['approved'=>'Approuvé','pending'=>'En attente','suspended'=>'Suspendu'] as $v=>$l)
                <option value="{{ $v }}" {{ request('status')==$v?'selected':'' }}>{{ $l }}</option>
            @endforeach
        </select>
        <button type="submit" class="px-4 py-2 bg-sky-600 text-white rounded-lg text-sm font-medium hover:bg-sky-700">Filtrer</button>
    </form>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
        @forelse($medecins as $medecin)
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5 hover:shadow-md hover:border-sky-200 transition-all">
            <div class="flex items-start gap-3 mb-4">
                <div class="w-11 h-11 rounded-full bg-sky-100 flex items-center justify-center text-sky-700 font-bold text-lg shrink-0">
                    {{ strtoupper(substr($medecin->first_name,0,1)) }}
                </div>
                <div>
                    <p class="font-semibold text-gray-900">{{ $medecin->full_name }}</p>
                    <p class="text-xs text-sky-600">{{ $medecin->specialty }}</p>
                    <p class="text-xs text-gray-400">{{ $medecin->appointments_count }} RDV total</p>
                </div>
            </div>
            @php $c=['approved'=>'green','pending'=>'amber','suspended'=>'red'][$medecin->status]??'gray'; $l=['approved'=>'Approuvé','pending'=>'En attente','suspended'=>'Suspendu'][$medecin->status]??$medecin->status; @endphp
            <div class="flex items-center justify-between">
                <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium bg-{{ $c }}-100 text-{{ $c }}-800">{{ $l }}</span>
                <a href="{{ route('structure.medecins.show', $medecin) }}" class="px-3 py-1 text-xs bg-sky-50 text-sky-700 rounded-lg hover:bg-sky-100">Profil</a>
            </div>
        </div>
        @empty
        <div class="col-span-3 bg-white rounded-xl border border-gray-100 shadow-sm p-12 text-center">
            <p class="text-gray-400 text-sm">Aucun médecin affilié.</p>
        </div>
        @endforelse
    </div>
    <div>{{ $medecins->withQueryString()->links() }}</div>
</div>
@endsection
