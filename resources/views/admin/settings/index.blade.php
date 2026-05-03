@extends('layouts.dashboard')

@section('title', 'Parametres')
@section('page-title', 'Parametres systeme')

@section('content')
@php
    $gateways = collect(config('lobiko.payment_gateways', []));
    $enabledGateways = $gateways->filter(fn ($gateway) => $gateway['enabled'] ?? false)->count();
    $cities = collect(config('lobiko.cities', []));
    $roles = collect(config('lobiko.roles', []));
    $specialties = collect(config('lobiko.specialties', []));
    $commissions = config('lobiko.commissions', []);
    $invoice = config('lobiko.invoice', []);
@endphp

<div class="py-6 space-y-6">
    <div class="bg-white border border-gray-100 rounded-lg shadow-sm overflow-hidden">
        <div class="px-5 py-5 sm:px-6 flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <div class="inline-flex items-center px-2.5 py-1 rounded-full bg-sky-50 text-sky-700 text-xs font-medium">
                    Configuration active
                </div>
                <h2 class="mt-3 text-xl font-semibold text-gray-900">{{ config('lobiko.name', config('app.name')) }}</h2>
                <p class="mt-1 text-sm text-gray-500">{{ config('lobiko.slogan') }} - {{ config('lobiko.country') }}</p>
            </div>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 lg:min-w-[520px]">
                <div class="rounded-lg bg-gray-50 border border-gray-100 p-3">
                    <p class="text-xs text-gray-500">Devise</p>
                    <p class="mt-1 text-sm font-semibold text-gray-900">{{ config('lobiko.currency_symbol') }}</p>
                </div>
                <div class="rounded-lg bg-gray-50 border border-gray-100 p-3">
                    <p class="text-xs text-gray-500">Passerelles</p>
                    <p class="mt-1 text-sm font-semibold text-gray-900">{{ $enabledGateways }}/{{ $gateways->count() }}</p>
                </div>
                <div class="rounded-lg bg-gray-50 border border-gray-100 p-3">
                    <p class="text-xs text-gray-500">Villes</p>
                    <p class="mt-1 text-sm font-semibold text-gray-900">{{ $cities->count() }}</p>
                </div>
                <div class="rounded-lg bg-gray-50 border border-gray-100 p-3">
                    <p class="text-xs text-gray-500">Roles</p>
                    <p class="mt-1 text-sm font-semibold text-gray-900">{{ $roles->count() }}</p>
                </div>
            </div>
        </div>
    </div>

    <form method="POST" action="{{ route('admin.settings.update') }}" class="grid grid-cols-1 xl:grid-cols-12 gap-6 items-start">
        @csrf

        <section class="xl:col-span-8 space-y-6">
            <div class="bg-white border border-gray-100 rounded-lg shadow-sm overflow-hidden">
                <div class="px-5 py-4 border-b border-gray-100">
                    <h2 class="text-base font-semibold text-gray-900">Identite et localisation</h2>
                    <p class="mt-1 text-sm text-gray-500">Parametres publics utilises dans les en-tetes, factures et interfaces.</p>
                </div>
                <div class="p-5 grid grid-cols-1 md:grid-cols-2 gap-5">
                    @foreach([
                        'Nom de la plateforme' => config('lobiko.name'),
                        'Slogan' => config('lobiko.slogan'),
                        'Pays' => config('lobiko.country'),
                        'Fuseau horaire' => config('lobiko.timezone'),
                    ] as $label => $value)
                        <label class="block">
                            <span class="text-sm font-medium text-gray-700">{{ $label }}</span>
                            <input type="text" value="{{ $value }}" readonly class="mt-1 block w-full rounded-lg border-gray-200 bg-gray-50 text-gray-700 text-sm focus:border-sky-500 focus:ring-sky-500">
                        </label>
                    @endforeach
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="bg-white border border-gray-100 rounded-lg shadow-sm overflow-hidden">
                    <div class="px-5 py-4 border-b border-gray-100">
                        <h2 class="text-base font-semibold text-gray-900">Commissions</h2>
                        <p class="mt-1 text-sm text-gray-500">Regles appliquees aux revenus de la plateforme.</p>
                    </div>
                    <div class="p-5 space-y-3">
                        @foreach([
                            'default_rate' => 'Par defaut',
                            'teleconsultation_rate' => 'Teleconsultation',
                            'laboratory_rate' => 'Laboratoire',
                            'pharmacy_rate' => 'Pharmacie',
                            'insurance_rate' => 'Assurance',
                        ] as $key => $label)
                            @php $percent = (($commissions[$key] ?? 0) * 100); @endphp
                            <div>
                                <div class="flex items-center justify-between text-sm">
                                    <span class="text-gray-600">{{ $label }}</span>
                                    <span class="font-semibold text-gray-900">{{ $percent }}%</span>
                                </div>
                                <div class="mt-2 h-2 rounded-full bg-gray-100 overflow-hidden">
                                    <div class="h-2 rounded-full bg-sky-500" style="width: {{ min(100, $percent) }}%"></div>
                                </div>
                            </div>
                        @endforeach
                        <div class="pt-3 mt-3 border-t border-gray-100 flex items-center justify-between">
                            <span class="text-sm text-gray-600">Versement minimum</span>
                            <span class="text-sm font-semibold text-sky-700">{{ format_currency($commissions['min_payout_amount'] ?? 0) }}</span>
                        </div>
                    </div>
                </div>

                <div class="bg-white border border-gray-100 rounded-lg shadow-sm overflow-hidden">
                    <div class="px-5 py-4 border-b border-gray-100">
                        <h2 class="text-base font-semibold text-gray-900">Facturation</h2>
                        <p class="mt-1 text-sm text-gray-500">Numerotation et delais des factures.</p>
                    </div>
                    <div class="p-5 space-y-3">
                        @foreach([
                            'Prefixe' => $invoice['prefix'] ?? '',
                            'Format' => $invoice['number_format'] ?? '',
                            'Echeance' => ($invoice['due_days'] ?? 0).' jours',
                            'TVA' => (($invoice['vat_rate'] ?? 0) * 100).'%',
                        ] as $label => $value)
                            <div class="rounded-lg border border-gray-100 bg-gray-50 px-4 py-3">
                                <p class="text-xs text-gray-500">{{ $label }}</p>
                                <p class="mt-1 text-sm font-semibold text-gray-900 break-words">{{ $value }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="bg-white border border-gray-100 rounded-lg shadow-sm overflow-hidden">
                <div class="px-5 py-4 border-b border-gray-100">
                    <h2 class="text-base font-semibold text-gray-900">Passerelles de paiement</h2>
                    <p class="mt-1 text-sm text-gray-500">Etat des canaux disponibles pour les paiements et remboursements.</p>
                </div>
                <div class="divide-y divide-gray-100">
                    @foreach($gateways as $name => $gateway)
                        <div class="px-5 py-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                            <div>
                                <p class="text-sm font-semibold text-gray-900">{{ str_replace('_', ' ', ucfirst($name)) }}</p>
                                <p class="mt-1 text-xs text-gray-500">Devise {{ $gateway['currency'] ?? config('lobiko.currency') }}</p>
                            </div>
                            <div class="flex items-center gap-3">
                                <span class="h-2.5 w-2.5 rounded-full {{ ($gateway['enabled'] ?? false) ? 'bg-green-500' : 'bg-gray-300' }}"></span>
                                <span class="text-sm font-medium {{ ($gateway['enabled'] ?? false) ? 'text-green-700' : 'text-gray-500' }}">
                                    {{ ($gateway['enabled'] ?? false) ? 'Active' : 'Inactive' }}
                                </span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <aside class="xl:col-span-4 space-y-6">
            <div class="bg-white border border-gray-100 rounded-lg shadow-sm p-5">
                <h2 class="text-base font-semibold text-gray-900">Referentiel territorial</h2>
                <p class="mt-1 text-sm text-gray-500">{{ $cities->count() }} villes configurees.</p>
                <div class="mt-4 flex flex-wrap gap-2">
                    @foreach($cities->take(12) as $city)
                        <span class="inline-flex rounded-lg bg-gray-50 border border-gray-100 px-2.5 py-1 text-xs text-gray-700">{{ $city }}</span>
                    @endforeach
                    @if($cities->count() > 12)
                        <span class="inline-flex rounded-lg bg-gray-100 px-2.5 py-1 text-xs text-gray-500">+{{ $cities->count() - 12 }}</span>
                    @endif
                </div>
            </div>

            <div class="bg-white border border-gray-100 rounded-lg shadow-sm p-5">
                <h2 class="text-base font-semibold text-gray-900">Catalogue medical</h2>
                <div class="mt-4 grid grid-cols-2 gap-3">
                    <div class="rounded-lg bg-sky-50 border border-sky-100 p-4">
                        <p class="text-xs text-sky-700">Specialites</p>
                        <p class="mt-1 text-2xl font-semibold text-sky-900">{{ $specialties->count() }}</p>
                    </div>
                    <div class="rounded-lg bg-green-50 border border-green-100 p-4">
                        <p class="text-xs text-green-700">Groupes sang</p>
                        <p class="mt-1 text-2xl font-semibold text-green-900">{{ count(config('lobiko.blood_groups', [])) }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white border border-amber-100 rounded-lg shadow-sm p-5">
                <h2 class="text-base font-semibold text-amber-900">Source de configuration</h2>
                <p class="mt-2 text-sm text-amber-700">Ces valeurs sont actuellement lues depuis `config/lobiko.php` et `.env`.</p>
                <button type="submit" class="mt-4 w-full inline-flex justify-center items-center px-4 py-2 bg-sky-600 text-white rounded-lg text-sm font-medium hover:bg-sky-700 focus:outline-none focus:ring-2 focus:ring-sky-500 focus:ring-offset-2">
                    Enregistrer
                </button>
            </div>
        </aside>
    </form>
</div>
@endsection
