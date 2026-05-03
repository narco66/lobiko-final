@extends('layouts.dashboard')
@section('title', 'Rendez-vous')
@section('page-title', 'Rendez-vous')
@section('content')
<div class="py-6 space-y-6">
    <div class="grid grid-cols-3 gap-4">
        <div class="bg-white border border-amber-100 rounded-lg shadow-sm p-4 text-center"><p class="text-2xl font-bold text-amber-700">{{ $counts['pending'] }}</p><p class="text-xs text-amber-700 mt-1">En attente</p></div>
        <div class="bg-white border border-green-100 rounded-lg shadow-sm p-4 text-center"><p class="text-2xl font-bold text-green-700">{{ $counts['confirmed'] }}</p><p class="text-xs text-green-700 mt-1">Confirmés</p></div>
        <div class="bg-white border border-sky-100 rounded-lg shadow-sm p-4 text-center"><p class="text-2xl font-bold text-sky-700">{{ $counts['today'] }}</p><p class="text-xs text-sky-700 mt-1">Aujourd'hui</p></div>
    </div>

    <section class="bg-white border border-gray-100 rounded-lg shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-100 flex flex-wrap gap-3 items-center">
            <form method="GET" class="flex flex-wrap gap-3 flex-1">
                <input type="date" name="date" value="{{ request('date') }}" class="rounded-lg border-gray-300 text-sm shadow-sm focus:ring-sky-500 focus:border-sky-500">
                <select name="status" class="rounded-lg border-gray-300 text-sm shadow-sm focus:ring-sky-500 focus:border-sky-500">
                    <option value="">Tous les statuts</option>
                    @foreach(['pending'=>'En attente','confirmed'=>'Confirmé','completed'=>'Terminé','cancelled'=>'Annulé'] as $v=>$l)
                        <option value="{{ $v }}" {{ request('status')==$v?'selected':'' }}>{{ $l }}</option>
                    @endforeach
                </select>
                <select name="type" class="rounded-lg border-gray-300 text-sm shadow-sm focus:ring-sky-500 focus:border-sky-500">
                    <option value="">Tous les types</option>
                    <option value="consultation" {{ request('type')==='consultation'?'selected':'' }}>Consultation</option>
                    <option value="teleconsultation" {{ request('type')==='teleconsultation'?'selected':'' }}>Téléconsultation</option>
                </select>
                <button type="submit" class="px-4 py-2 bg-sky-600 text-white rounded-lg text-sm font-medium hover:bg-sky-700">Filtrer</button>
            </form>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-100 text-sm">
                <thead class="bg-gray-50 text-xs text-gray-500 uppercase tracking-wider">
                    <tr><th class="px-5 py-3 text-left">Patient</th><th class="px-5 py-3 text-left">Médecin</th><th class="px-5 py-3 text-left">Type</th><th class="px-5 py-3 text-left">Date</th><th class="px-5 py-3 text-left">Statut</th></tr>
                </thead>
                <tbody class="divide-y divide-gray-50 bg-white">
                    @forelse($appointments as $appt)
                    @php $sc=['pending'=>'amber','confirmed'=>'green','completed'=>'sky','cancelled'=>'red','no_show'=>'gray']; $sl=['pending'=>'En attente','confirmed'=>'Confirmé','completed'=>'Terminé','cancelled'=>'Annulé','no_show'=>'Absent']; $c=$sc[$appt->status]??'gray'; @endphp
                    <tr class="hover:bg-gray-50">
                        <td class="px-5 py-3 font-medium text-gray-900">{{ $appt->patient?->full_name }}</td>
                        <td class="px-5 py-3 text-gray-600">{{ $appt->medecin?->full_name }}</td>
                        <td class="px-5 py-3 text-gray-500">{{ $appt->type === 'teleconsultation' ? 'Téléconsult.' : 'Consultation' }}</td>
                        <td class="px-5 py-3 text-gray-700">{{ $appt->scheduled_at?->format('d/m/Y H:i') }}</td>
                        <td class="px-5 py-3"><span class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium bg-{{ $c }}-100 text-{{ $c }}-800">{{ $sl[$appt->status]??$appt->status }}</span></td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="px-5 py-8 text-center text-gray-400">Aucun rendez-vous.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-5 py-4">{{ $appointments->withQueryString()->links() }}</div>
    </section>
</div>
@endsection
