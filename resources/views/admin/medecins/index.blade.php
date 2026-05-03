@extends('layouts.dashboard')
@section('title', 'Médecins')
@section('page-title', 'Gestion des médecins')
@section('content')
<div class="py-6">
    {{-- Stats --}}
    <div class="grid grid-cols-3 gap-4 mb-6">
        @foreach([['label'=>'Total','value'=>$stats['total'],'color'=>'sky'],['label'=>'Approuvés','value'=>$stats['approved'],'color'=>'green'],['label'=>'En attente','value'=>$stats['pending'],'color'=>'amber']] as $s)
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5 text-center">
            <p class="text-2xl font-bold text-{{ $s['color'] }}-600">{{ $s['value'] }}</p>
            <p class="text-sm text-gray-500 mt-1">{{ $s['label'] }}</p>
        </div>
        @endforeach
    </div>

    {{-- Filters --}}
    <form method="GET" class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 mb-6 flex flex-wrap gap-3">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Nom, spécialité…"
            class="flex-1 min-w-[180px] rounded-lg border-gray-300 text-sm shadow-sm focus:ring-sky-500 focus:border-sky-500">
        <select name="status" class="rounded-lg border-gray-300 text-sm shadow-sm focus:ring-sky-500 focus:border-sky-500">
            <option value="">Tous les statuts</option>
            @foreach(['pending'=>'En attente','approved'=>'Approuvé','suspended'=>'Suspendu','rejected'=>'Rejeté'] as $val=>$label)
                <option value="{{ $val }}" {{ request('status')==$val ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
        </select>
        <button type="submit" class="px-4 py-2 bg-sky-600 text-white rounded-lg text-sm font-medium hover:bg-sky-700">Filtrer</button>
        @if(request()->hasAny(['search','status','city']))
            <a href="{{ route('admin.medecins.index') }}" class="px-3 py-2 text-sm text-gray-500 hover:text-gray-700">Réinitialiser</a>
        @endif
    </form>

    <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
        <table class="min-w-full divide-y divide-gray-100">
            <thead class="bg-gray-50 text-xs text-gray-500 uppercase tracking-wider">
                <tr>
                    <th class="px-4 py-3 text-left">Médecin</th>
                    <th class="px-4 py-3 text-left">Spécialité</th>
                    <th class="px-4 py-3 text-left">Ville</th>
                    <th class="px-4 py-3 text-left">Structure</th>
                    <th class="px-4 py-3 text-left">Statut</th>
                    <th class="px-4 py-3 text-left">Inscrit le</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50 text-sm">
                @forelse($medecins as $medecin)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3">
                        <div class="font-medium text-gray-900">{{ $medecin->full_name }}</div>
                        <div class="text-xs text-gray-400">{{ $medecin->user?->email }}</div>
                    </td>
                    <td class="px-4 py-3 text-gray-600">{{ $medecin->specialty }}</td>
                    <td class="px-4 py-3 text-gray-600">{{ $medecin->city }}</td>
                    <td class="px-4 py-3 text-gray-500 text-xs">{{ $medecin->structure?->name ?? '—' }}</td>
                    <td class="px-4 py-3">
                        @php $colors = ['approved'=>'green','pending'=>'amber','suspended'=>'red','rejected'=>'gray']; $labels = ['approved'=>'Approuvé','pending'=>'En attente','suspended'=>'Suspendu','rejected'=>'Rejeté']; $c = $colors[$medecin->status] ?? 'gray'; @endphp
                        <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium bg-{{ $c }}-100 text-{{ $c }}-800">
                            {{ $labels[$medecin->status] ?? $medecin->status }}
                        </span>
                    </td>
                    <td class="px-4 py-3 text-gray-400 text-xs">{{ $medecin->created_at->format('d/m/Y') }}</td>
                    <td class="px-4 py-3 text-right">
                        <div class="flex justify-end gap-2">
                            @if($medecin->status === 'pending')
                            <form method="POST" action="{{ route('admin.medecins.approve', $medecin) }}">
                                @csrf
                                <button class="px-3 py-1 text-xs bg-green-600 text-white rounded-lg hover:bg-green-700">Approuver</button>
                            </form>
                            @endif
                            @if($medecin->status !== 'suspended')
                            <form method="POST" action="{{ route('admin.medecins.suspend', $medecin) }}">
                                @csrf
                                <button class="px-3 py-1 text-xs bg-red-100 text-red-700 rounded-lg hover:bg-red-200">Suspendre</button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="px-4 py-8 text-center text-gray-400 text-sm">Aucun médecin trouvé.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $medecins->withQueryString()->links() }}</div>
</div>
@endsection
