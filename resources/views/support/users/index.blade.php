@extends('layouts.dashboard')
@section('title', 'Utilisateurs')
@section('page-title', 'Gestion des utilisateurs')
@section('content')
<div class="py-6 space-y-6">
    @php
        $users = \App\Models\User::with('roles')
            ->when(request('search'), fn($q) => $q->where('name','like','%'.request('search').'%')->orWhere('email','like','%'.request('search').'%'))
            ->when(request('role'), fn($q) => $q->whereHas('roles', fn($r) => $r->where('name', request('role'))))
            ->latest()
            ->paginate(25);
        $roles = \Spatie\Permission\Models\Role::orderBy('name')->pluck('name');
    @endphp

    <form method="GET" class="bg-white border border-gray-100 rounded-lg shadow-sm p-4 flex flex-wrap gap-3">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Nom ou email…"
            class="flex-1 min-w-[200px] rounded-lg border-gray-300 text-sm shadow-sm focus:ring-sky-500 focus:border-sky-500">
        <select name="role" class="rounded-lg border-gray-300 text-sm shadow-sm focus:ring-sky-500 focus:border-sky-500">
            <option value="">Tous les rôles</option>
            @foreach($roles as $role)<option value="{{ $role }}" {{ request('role')==$role?'selected':'' }}>{{ $role }}</option>@endforeach
        </select>
        <button type="submit" class="px-4 py-2 bg-sky-600 text-white rounded-lg text-sm font-medium hover:bg-sky-700">Filtrer</button>
        @if(request()->hasAny(['search','role']))
            <a href="{{ route('support.users.index') }}" class="px-3 py-2 text-sm text-gray-500 hover:text-gray-700">Réinitialiser</a>
        @endif
    </form>

    <div class="bg-white border border-gray-100 rounded-lg shadow-sm overflow-hidden">
        <table class="min-w-full divide-y divide-gray-100 text-sm">
            <thead class="bg-gray-50 text-xs text-gray-500 uppercase tracking-wider">
                <tr><th class="px-5 py-3 text-left">Utilisateur</th><th class="px-5 py-3 text-left">Rôle(s)</th><th class="px-5 py-3 text-left">Vérifié</th><th class="px-5 py-3 text-left">Inscrit le</th></tr>
            </thead>
            <tbody class="divide-y divide-gray-50 bg-white">
                @forelse($users as $user)
                <tr class="hover:bg-gray-50">
                    <td class="px-5 py-3">
                        <p class="font-medium text-gray-900">{{ $user->name }}</p>
                        <p class="text-xs text-gray-400">{{ $user->email }}</p>
                    </td>
                    <td class="px-5 py-3">
                        <div class="flex flex-wrap gap-1">
                            @foreach($user->roles as $role)
                            <span class="inline-flex px-2 py-0.5 rounded-full text-xs bg-sky-100 text-sky-800">{{ $role->name }}</span>
                            @endforeach
                        </div>
                    </td>
                    <td class="px-5 py-3">
                        @if($user->email_verified_at)
                            <span class="inline-flex px-2 py-0.5 rounded-full text-xs bg-green-100 text-green-800">Vérifié</span>
                        @else
                            <span class="inline-flex px-2 py-0.5 rounded-full text-xs bg-gray-100 text-gray-600">Non vérifié</span>
                        @endif
                    </td>
                    <td class="px-5 py-3 text-gray-400 text-xs">{{ $user->created_at->format('d/m/Y') }}</td>
                </tr>
                @empty
                <tr><td colspan="4" class="px-5 py-8 text-center text-gray-400">Aucun utilisateur trouvé.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-5 py-4">{{ $users->withQueryString()->links() }}</div>
    </div>
</div>
@endsection
