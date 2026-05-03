@extends('layouts.dashboard')
@section('title', 'Patients assistés')
@section('page-title', 'Patients assistés')
@section('content')
<div class="py-6 space-y-6">
    @php
        $user = auth()->user();
        $assignments = \App\Models\AgentAssignment::where('agent_id', $user->id)->with('patient.user')->when(request('search'), fn($q) => $q->whereHas('patient', fn($p) => $p->where('first_name','like','%'.request('search').'%')->orWhere('last_name','like','%'.request('search').'%')))->latest()->paginate(20);
    @endphp

    <form method="GET" class="bg-white border border-gray-100 rounded-lg shadow-sm p-4 flex flex-wrap gap-3">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Nom du patient…"
            class="flex-1 min-w-[180px] rounded-lg border-gray-300 text-sm shadow-sm focus:ring-sky-500 focus:border-sky-500">
        <button type="submit" class="px-4 py-2 bg-sky-600 text-white rounded-lg text-sm font-medium hover:bg-sky-700">Rechercher</button>
    </form>

    <div class="bg-white border border-gray-100 rounded-lg shadow-sm overflow-hidden">
        <table class="min-w-full divide-y divide-gray-100 text-sm">
            <thead class="bg-gray-50 text-xs text-gray-500 uppercase tracking-wider">
                <tr><th class="px-5 py-3 text-left">Patient</th><th class="px-5 py-3 text-left">Ville</th><th class="px-5 py-3 text-left">Assigné le</th></tr>
            </thead>
            <tbody class="divide-y divide-gray-50 bg-white">
                @forelse($assignments as $assignment)
                <tr class="hover:bg-gray-50">
                    <td class="px-5 py-3">
                        <p class="font-medium text-gray-900">{{ $assignment->patient?->full_name }}</p>
                        <p class="text-xs text-gray-400">{{ $assignment->patient?->user?->email }}</p>
                    </td>
                    <td class="px-5 py-3 text-gray-600">{{ $assignment->patient?->city ?? '—' }}</td>
                    <td class="px-5 py-3 text-gray-400 text-xs">{{ $assignment->created_at->format('d/m/Y') }}</td>
                </tr>
                @empty
                <tr><td colspan="3" class="px-5 py-8 text-center text-gray-400">Aucun patient assigné.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-5 py-4">{{ $assignments->withQueryString()->links() }}</div>
    </div>
</div>
@endsection
