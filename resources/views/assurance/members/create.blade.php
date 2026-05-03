@extends('layouts.dashboard')
@section('title', 'Nouveau membre')
@section('page-title', 'Ajouter un membre')
@section('content')
<div class="py-6 max-w-xl">
    <form method="POST" action="{{ route('assurance.members.store') }}" class="space-y-5">
        @csrf

        <div class="bg-white border border-gray-100 rounded-xl shadow-sm p-5 space-y-4">
            <h3 class="text-sm font-semibold text-gray-700 uppercase tracking-wide">Informations du membre</h3>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Patient <span class="text-red-500">*</span></label>
                <select name="patient_id" required
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-sky-500 focus:outline-none @error('patient_id') border-red-500 @enderror">
                    <option value="">Sélectionner un patient…</option>
                    @foreach($patients as $patient)
                    <option value="{{ $patient->id }}" {{ old('patient_id') == $patient->id ? 'selected' : '' }}>
                        {{ $patient->full_name }}
                        @if($patient->user) — {{ $patient->user->email }} @endif
                    </option>
                    @endforeach
                </select>
                @error('patient_id')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nom du plan <span class="text-red-500">*</span></label>
                <input type="text" name="plan_name" required
                       value="{{ old('plan_name') }}"
                       placeholder="Plan Premium, Plan Standard…"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-sky-500 focus:outline-none @error('plan_name') border-red-500 @enderror">
                @error('plan_name')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Taux de couverture (%) <span class="text-red-500">*</span></label>
                    <input type="number" name="coverage_percent" required min="0" max="100"
                           value="{{ old('coverage_percent', 80) }}"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-sky-500 focus:outline-none @error('coverage_percent') border-red-500 @enderror">
                    @error('coverage_percent')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Plafond annuel (XAF)</label>
                    <input type="number" name="annual_limit" min="0"
                           value="{{ old('annual_limit') }}"
                           placeholder="2 000 000"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-sky-500 focus:outline-none @error('annual_limit') border-red-500 @enderror">
                    @error('annual_limit')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Valide du <span class="text-red-500">*</span></label>
                    <input type="date" name="valid_from" required
                           value="{{ old('valid_from', now()->format('Y-m-d')) }}"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-sky-500 focus:outline-none @error('valid_from') border-red-500 @enderror">
                    @error('valid_from')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">au <span class="text-red-500">*</span></label>
                    <input type="date" name="valid_until" required
                           value="{{ old('valid_until', now()->addYear()->format('Y-m-d')) }}"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-sky-500 focus:outline-none @error('valid_until') border-red-500 @enderror">
                    @error('valid_until')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
            </div>
        </div>

        @if($errors->any())
        <div class="p-3 bg-red-50 border border-red-200 rounded-lg text-sm text-red-700">
            <ul class="list-disc list-inside space-y-1">
                @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
            </ul>
        </div>
        @endif

        <div class="flex gap-3">
            <a href="{{ route('assurance.members.index') }}"
               class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg text-sm font-medium hover:bg-gray-50">
                Annuler
            </a>
            <button type="submit" class="px-5 py-2 bg-sky-600 text-white rounded-lg text-sm font-medium hover:bg-sky-700">
                Ajouter le membre
            </button>
        </div>
    </form>
</div>
@endsection
