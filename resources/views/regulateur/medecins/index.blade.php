@extends('layouts.dashboard')
@section('title', 'Professionnels de santé')
@section('page-title', 'Professionnels de santé')
@section('content')
<div class="py-6 space-y-6">
    <div class="grid grid-cols-4 gap-4">
        @foreach([['label'=>'Total','value'=>$stats['total'],'color'=>'gray'],['label'=>'Approuvés','value'=>$stats['approved'],'color'=>'green'],['label'=>'En attente','value'=>$stats['pending'],'color'=>'amber'],['label'=>'Suspendus','value'=>$stats['suspended'],'color'=>'red']] as $s)
        <div class="bg-white border border-{{ $s['color'] }}-100 rounded-lg shadow-sm p-4 text-center">
            <p class="text-2xl font-semibold text-{{ $s['color'] }}-700">{{ $s['value'] }}</p>
            <p class="text-xs text-{{ $s['color'] }}-600 mt-1">{{ $s['label'] }}</p>
        </div>
        @endforeach
    </div>

    <section class="bg-white border border-gray-100 rounded-lg shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-100 flex flex-wrap gap-3 items-center justify-between">
            <h2 class="text-base font-semibold text-gray-900">Registre des médecins</h2>
            <form method="GET" class="flex flex-wrap gap-3">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Nom, spécialité…"
                    class="rounded-lg border-gray-300 text-sm shadow-sm focus:ring-sky-500 focus:border-sky-500">
                <select name="specialty" class="rounded-lg border-gray-300 text-sm shadow-sm focus:ring-sky-500 focus:border-sky-500">
                    <option value="">Toutes spécialités</option>
                    @foreach($specialties as $s)<option value="{{ $s }}" {{ request('specialty')==$s?'selected':'' }}>{{ $s }}</option>@endforeach
                </select>
                <select name="status" class="rounded-lg border-gray-300 text-sm shadow-sm focus:ring-sky-500 focus:border-sky-500">
                    <option value="">Tous les statuts</option>
                    @foreach(['pending'=>'En attente','approved'=>'Approuvé','suspended'=>'Suspendu'] as $v=>$l)
                        <option value="{{ $v }}" {{ request('status')==$v?'selected':'' }}>{{ $l }}</option>
                    @endforeach
                </select>
                <button type="submit" class="px-4 py-2 bg-sky-600 text-white rounded-lg text-sm font-medium hover:bg-sky-700">Filtrer</button>
            </form>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-100 text-sm">
                <thead class="bg-gray-50 text-xs text-gray-500 uppercase tracking-wider">
                    <tr><th class="px-5 py-3 text-left">Médecin</th><th class="px-5 py-3 text-left">Spécialité</th><th class="px-5 py-3 text-left">Ville</th><th class="px-5 py-3 text-left">Structure</th><th class="px-5 py-3 text-center">Consult.</th><th class="px-5 py-3 text-left">Statut</th></tr>
                </thead>
                <tbody class="divide-y divide-gray-50 bg-white">
                    @forelse($medecins as $medecin)
                    @php $sc=['approved'=>'green','pending'=>'amber','suspended'=>'red']; $sl=['approved'=>'Approuvé','pending'=>'En attente','suspended'=>'Suspendu']; $c=$sc[$medecin->status]??'gray'; @endphp
                    <tr class="hover:bg-gray-50">
                        <td class="px-5 py-3"><p class="font-medium text-gray-900">{{ $medecin->full_name }}</p><p class="text-xs text-gray-400">{{ $medecin->user?->email }}</p></td>
                        <td class="px-5 py-3 text-gray-600">{{ $medecin->specialty }}</td>
                        <td class="px-5 py-3 text-gray-600">{{ $medecin->city }}</td>
                        <td class="px-5 py-3 text-gray-500 text-xs">{{ $medecin->structure?->name ?? '—' }}</td>
                        <td class="px-5 py-3 text-center text-gray-700">{{ $medecin->consultations_count }}</td>
                        <td class="px-5 py-3"><span class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium bg-{{ $c }}-100 text-{{ $c }}-800">{{ $sl[$medecin->status]??$medecin->status }}</span></td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="px-5 py-8 text-center text-gray-400">Aucun médecin trouvé.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-5 py-4">{{ $medecins->withQueryString()->links() }}</div>
    </section>
</div>
@endsection
