@extends('layouts.dashboard')
@section('title', 'Mes commissions')
@section('page-title', 'Mes commissions')
@section('content')
<div class="py-6 space-y-6">
    @php
        $user = auth()->user();
        $commissions = \App\Models\Commission::where('agent_id', $user->id)
            ->with('appointment')
            ->when(request('status'), fn($q) => $q->where('status', request('status')))
            ->latest()
            ->paginate(20);
        $totalEarned = \App\Models\Commission::where('agent_id', $user->id)->where('status','paid')->sum('amount');
        $totalPending = \App\Models\Commission::where('agent_id', $user->id)->where('status','pending')->sum('amount');
    @endphp

    <div class="grid grid-cols-2 gap-4">
        <div class="bg-white border border-green-100 rounded-lg shadow-sm p-5"><p class="text-sm text-green-700">Commissions gagnées</p><p class="mt-2 text-2xl font-semibold text-green-700">{{ format_currency($totalEarned) }}</p></div>
        <div class="bg-white border border-amber-100 rounded-lg shadow-sm p-5"><p class="text-sm text-amber-700">En attente</p><p class="mt-2 text-2xl font-semibold text-amber-700">{{ format_currency($totalPending) }}</p></div>
    </div>

    <div class="bg-white border border-gray-100 rounded-lg shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
            <h2 class="text-base font-semibold text-gray-900">Historique des commissions</h2>
            <form method="GET"><select name="status" onchange="this.form.submit()" class="rounded-lg border-gray-300 text-sm shadow-sm focus:ring-sky-500 focus:border-sky-500">
                <option value="">Tous</option>
                @foreach(['pending'=>'En attente','paid'=>'Payée','cancelled'=>'Annulée'] as $v=>$l)
                    <option value="{{ $v }}" {{ request('status')==$v?'selected':'' }}>{{ $l }}</option>
                @endforeach
            </select></form>
        </div>
        <table class="min-w-full divide-y divide-gray-100 text-sm">
            <thead class="bg-gray-50 text-xs text-gray-500 uppercase tracking-wider">
                <tr><th class="px-5 py-3 text-left">Description</th><th class="px-5 py-3 text-right">Montant</th><th class="px-5 py-3 text-left">Statut</th><th class="px-5 py-3 text-left">Date</th></tr>
            </thead>
            <tbody class="divide-y divide-gray-50 bg-white">
                @forelse($commissions as $commission)
                @php $c=$commission->status==='paid'?'green':($commission->status==='pending'?'amber':'red'); $l=['paid'=>'Payée','pending'=>'En attente','cancelled'=>'Annulée'][$commission->status]??$commission->status; @endphp
                <tr class="hover:bg-gray-50">
                    <td class="px-5 py-3 text-gray-700">{{ $commission->description ?? 'Commission RDV' }}</td>
                    <td class="px-5 py-3 text-right font-medium text-gray-900">{{ format_currency($commission->amount) }}</td>
                    <td class="px-5 py-3"><span class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium bg-{{ $c }}-100 text-{{ $c }}-800">{{ $l }}</span></td>
                    <td class="px-5 py-3 text-gray-400 text-xs">{{ $commission->created_at->format('d/m/Y') }}</td>
                </tr>
                @empty
                <tr><td colspan="4" class="px-5 py-8 text-center text-gray-400">Aucune commission.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-5 py-4">{{ $commissions->withQueryString()->links() }}</div>
    </div>
</div>
@endsection
