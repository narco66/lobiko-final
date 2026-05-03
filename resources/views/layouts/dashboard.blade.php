<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', config('app.name', 'LOBIKO')) — {{ config('lobiko.slogan', 'Votre assistant médical') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

    <!-- Scripts & Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
</head>
<body class="font-sans antialiased bg-gray-50" x-data="{ sidebarOpen: false }">

    <!-- Mobile sidebar backdrop -->
    <div x-show="sidebarOpen"
         x-transition:enter="transition-opacity ease-linear duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition-opacity ease-linear duration-300"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         @click="sidebarOpen = false"
         class="fixed inset-0 z-40 bg-gray-600 bg-opacity-75 lg:hidden"
         style="display:none;"></div>

    <!-- Sidebar -->
    <div class="fixed inset-y-0 left-0 z-50 w-64 bg-gray-900 transform transition-transform duration-300 ease-in-out
                lg:translate-x-0"
         :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'">

        <!-- Logo -->
        <div class="flex items-center justify-between h-16 px-4 bg-gray-900 border-b border-gray-700">
            <a href="{{ route('dashboard') }}" class="flex items-center space-x-2">
                <img src="{{ asset('images/logo-lobiko.jpeg') }}" alt="LOBIKO" class="h-9 w-9 rounded-lg object-cover">
                <div class="flex flex-col">
                    <span class="text-white font-bold text-base leading-tight">LOBIKO</span>
                    <span class="text-sky-400 text-xs leading-tight">{{ config('lobiko.slogan') }}</span>
                </div>
            </a>
            <button @click="sidebarOpen = false" class="lg:hidden text-gray-400 hover:text-white">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <!-- Nav -->
        <nav class="flex-1 overflow-y-auto py-4 px-3 space-y-1">

            {{-- ===== SUPER ADMIN & ADMIN SYSTEME ===== --}}
            @hasanyrole('super_admin|admin_systeme')
            <div class="mb-2">
                <p class="px-3 text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">Administration</p>
                @include('layouts.partials.sidebar-item', ['route' => 'admin.dashboard', 'icon' => 'home', 'label' => 'Tableau de bord'])
                @include('layouts.partials.sidebar-item', ['route' => 'admin.users.index', 'icon' => 'users', 'label' => 'Utilisateurs'])
                @include('layouts.partials.sidebar-item', ['route' => 'admin.roles.index', 'icon' => 'shield', 'label' => 'Rôles & Permissions'])
                @include('layouts.partials.sidebar-item', ['route' => 'admin.structures.index', 'icon' => 'building', 'label' => 'Structures médicales'])
                @include('layouts.partials.sidebar-item', ['route' => 'admin.medecins.index', 'icon' => 'user-md', 'label' => 'Médecins'])
                @include('layouts.partials.sidebar-item', ['route' => 'admin.patients.index', 'icon' => 'heart', 'label' => 'Patients'])
            </div>
            <div class="mb-2">
                <p class="px-3 text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">Système</p>
                @include('layouts.partials.sidebar-item', ['route' => 'admin.audit.index', 'icon' => 'clipboard-list', 'label' => 'Journal d\'audit'])
                @include('layouts.partials.sidebar-item', ['route' => 'admin.settings.index', 'icon' => 'cog', 'label' => 'Paramètres'])
                @include('layouts.partials.sidebar-item', ['route' => 'admin.reports.index', 'icon' => 'chart-bar', 'label' => 'Rapports'])
            </div>
            @endhasanyrole

            {{-- ===== ADMIN FINANCIER ===== --}}
            @hasrole('admin_financier')
            <div class="mb-2">
                <p class="px-3 text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">Finance</p>
                @include('layouts.partials.sidebar-item', ['route' => 'finance.dashboard', 'icon' => 'home', 'label' => 'Tableau de bord'])
                @include('layouts.partials.sidebar-item', ['route' => 'finance.invoices.index', 'icon' => 'document', 'label' => 'Factures'])
                @include('layouts.partials.sidebar-item', ['route' => 'finance.payments.index', 'icon' => 'credit-card', 'label' => 'Paiements'])
                @include('layouts.partials.sidebar-item', ['route' => 'finance.payouts.index', 'icon' => 'cash', 'label' => 'Reversements'])
                @include('layouts.partials.sidebar-item', ['route' => 'finance.revenue.index', 'icon' => 'trending-up', 'label' => 'Partage revenus'])
                @include('layouts.partials.sidebar-item', ['route' => 'finance.reports.index', 'icon' => 'chart-bar', 'label' => 'Rapports financiers'])
            </div>
            @endhasrole

            {{-- ===== PATIENT ===== --}}
            @hasrole('patient')
            <div class="mb-2">
                <p class="px-3 text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">Mon espace santé</p>
                @include('layouts.partials.sidebar-item', ['route' => 'patient.dashboard', 'icon' => 'home', 'label' => 'Tableau de bord'])
                @include('layouts.partials.sidebar-item', ['route' => 'patient.appointments.index', 'icon' => 'calendar', 'label' => 'Mes rendez-vous'])
                @include('layouts.partials.sidebar-item', ['route' => 'patient.consultations.index', 'icon' => 'chat', 'label' => 'Mes consultations'])
                @include('layouts.partials.sidebar-item', ['route' => 'patient.prescriptions.index', 'icon' => 'document-text', 'label' => 'Mes ordonnances'])
                @include('layouts.partials.sidebar-item', ['route' => 'patient.teleconsultations.index', 'icon' => 'video-camera', 'label' => 'Téléconsultations'])
                @include('layouts.partials.sidebar-item', ['route' => 'patient.lab-results.index', 'icon' => 'beaker', 'label' => 'Résultats labo'])
                @include('layouts.partials.sidebar-item', ['route' => 'patient.invoices.index', 'icon' => 'receipt', 'label' => 'Mes factures'])
                @include('layouts.partials.sidebar-item', ['route' => 'patient.wallet.index', 'icon' => 'wallet', 'label' => 'Mon portefeuille'])
            </div>
            <div class="mb-2">
                <p class="px-3 text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">Services</p>
                @include('layouts.partials.sidebar-item', ['route' => 'patient.medecins.index', 'icon' => 'search', 'label' => 'Trouver un médecin'])
                @include('layouts.partials.sidebar-item', ['route' => 'patient.pharmacies.index', 'icon' => 'plus', 'label' => 'Pharmacies'])
            </div>
            @endhasrole

            {{-- ===== MEDECIN ===== --}}
            @hasrole('medecin')
            <div class="mb-2">
                <p class="px-3 text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">Mon cabinet</p>
                @include('layouts.partials.sidebar-item', ['route' => 'medecin.dashboard', 'icon' => 'home', 'label' => 'Tableau de bord'])
                @include('layouts.partials.sidebar-item', ['route' => 'medecin.appointments.index', 'icon' => 'calendar', 'label' => 'Agenda'])
                @include('layouts.partials.sidebar-item', ['route' => 'medecin.consultations.index', 'icon' => 'chat', 'label' => 'Consultations'])
                @include('layouts.partials.sidebar-item', ['route' => 'medecin.teleconsultations.index', 'icon' => 'video-camera', 'label' => 'Téléconsultations'])
                @include('layouts.partials.sidebar-item', ['route' => 'medecin.patients.index', 'icon' => 'users', 'label' => 'Mes patients'])
                @include('layouts.partials.sidebar-item', ['route' => 'medecin.prescriptions.index', 'icon' => 'document-text', 'label' => 'Ordonnances'])
            </div>
            <div class="mb-2">
                <p class="px-3 text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">Revenus</p>
                @include('layouts.partials.sidebar-item', ['route' => 'medecin.invoices.index', 'icon' => 'document', 'label' => 'Factures'])
                @include('layouts.partials.sidebar-item', ['route' => 'medecin.payouts.index', 'icon' => 'cash', 'label' => 'Mes reversements'])
            </div>
            @endhasrole

            {{-- ===== STRUCTURE MÉDICALE ===== --}}
            @hasrole('structure_medicale')
            <div class="mb-2">
                <p class="px-3 text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">Ma structure</p>
                @include('layouts.partials.sidebar-item', ['route' => 'structure.dashboard', 'icon' => 'home', 'label' => 'Tableau de bord'])
                @include('layouts.partials.sidebar-item', ['route' => 'structure.medecins.index', 'icon' => 'users', 'label' => 'Médecins affiliés'])
                @include('layouts.partials.sidebar-item', ['route' => 'structure.appointments.index', 'icon' => 'calendar', 'label' => 'Rendez-vous'])
                @include('layouts.partials.sidebar-item', ['route' => 'structure.invoices.index', 'icon' => 'document', 'label' => 'Facturation'])
                @include('layouts.partials.sidebar-item', ['route' => 'structure.payouts.index', 'icon' => 'cash', 'label' => 'Reversements'])
            </div>
            @endhasrole

            {{-- ===== LABORATOIRE ===== --}}
            @hasrole('laboratoire')
            <div class="mb-2">
                <p class="px-3 text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">Mon laboratoire</p>
                @include('layouts.partials.sidebar-item', ['route' => 'laboratoire.dashboard', 'icon' => 'home', 'label' => 'Tableau de bord'])
                @include('layouts.partials.sidebar-item', ['route' => 'laboratoire.orders.index', 'icon' => 'clipboard', 'label' => 'Demandes d\'analyse'])
                @include('layouts.partials.sidebar-item', ['route' => 'laboratoire.results.index', 'icon' => 'beaker', 'label' => 'Résultats'])
                @include('layouts.partials.sidebar-item', ['route' => 'laboratoire.invoices.index', 'icon' => 'document', 'label' => 'Facturation'])
                @include('layouts.partials.sidebar-item', ['route' => 'laboratoire.payouts.index', 'icon' => 'cash', 'label' => 'Reversements'])
            </div>
            @endhasrole

            {{-- ===== PHARMACIE ===== --}}
            @hasrole('pharmacie')
            <div class="mb-2">
                <p class="px-3 text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">Ma pharmacie</p>
                @include('layouts.partials.sidebar-item', ['route' => 'pharmacie.dashboard', 'icon' => 'home', 'label' => 'Tableau de bord'])
                @include('layouts.partials.sidebar-item', ['route' => 'pharmacie.prescriptions.index', 'icon' => 'document-text', 'label' => 'Ordonnances reçues'])
                @include('layouts.partials.sidebar-item', ['route' => 'pharmacie.dispensations.index', 'icon' => 'plus', 'label' => 'Dispensations'])
                @include('layouts.partials.sidebar-item', ['route' => 'pharmacie.invoices.index', 'icon' => 'document', 'label' => 'Facturation'])
                @include('layouts.partials.sidebar-item', ['route' => 'pharmacie.payouts.index', 'icon' => 'cash', 'label' => 'Reversements'])
            </div>
            @endhasrole

            {{-- ===== ASSURANCE ===== --}}
            @hasrole('assurance')
            <div class="mb-2">
                <p class="px-3 text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">Mon espace assurance</p>
                @include('layouts.partials.sidebar-item', ['route' => 'assurance.dashboard', 'icon' => 'home', 'label' => 'Tableau de bord'])
                @include('layouts.partials.sidebar-item', ['route' => 'assurance.members.index', 'icon' => 'users', 'label' => 'Assurés'])
                @include('layouts.partials.sidebar-item', ['route' => 'assurance.claims.index', 'icon' => 'clipboard', 'label' => 'Demandes de prise en charge'])
                @include('layouts.partials.sidebar-item', ['route' => 'assurance.invoices.index', 'icon' => 'document', 'label' => 'Factures'])
                @include('layouts.partials.sidebar-item', ['route' => 'assurance.payouts.index', 'icon' => 'cash', 'label' => 'Reversements'])
            </div>
            @endhasrole

            {{-- ===== AGENT AGRÉÉ ===== --}}
            @hasrole('agent_agree')
            <div class="mb-2">
                <p class="px-3 text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">Mon espace agent</p>
                @include('layouts.partials.sidebar-item', ['route' => 'agent.dashboard', 'icon' => 'home', 'label' => 'Tableau de bord'])
                @include('layouts.partials.sidebar-item', ['route' => 'agent.patients.index', 'icon' => 'users', 'label' => 'Patients assistés'])
                @include('layouts.partials.sidebar-item', ['route' => 'agent.appointments.index', 'icon' => 'calendar', 'label' => 'Rendez-vous gérés'])
                @include('layouts.partials.sidebar-item', ['route' => 'agent.commissions.index', 'icon' => 'cash', 'label' => 'Mes commissions'])
            </div>
            @endhasrole

            {{-- ===== SUPPORT CLIENT ===== --}}
            @hasrole('support_client')
            <div class="mb-2">
                <p class="px-3 text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">Support</p>
                @include('layouts.partials.sidebar-item', ['route' => 'support.dashboard', 'icon' => 'home', 'label' => 'Tableau de bord'])
                @include('layouts.partials.sidebar-item', ['route' => 'support.tickets.index', 'icon' => 'support', 'label' => 'Tickets support'])
                @include('layouts.partials.sidebar-item', ['route' => 'support.users.index', 'icon' => 'users', 'label' => 'Utilisateurs'])
            </div>
            @endhasrole

            {{-- ===== RÉGULATEUR SANTÉ ===== --}}
            @hasrole('regulateur_sante')
            <div class="mb-2">
                <p class="px-3 text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">Régulation</p>
                @include('layouts.partials.sidebar-item', ['route' => 'regulateur.dashboard', 'icon' => 'home', 'label' => 'Tableau de bord'])
                @include('layouts.partials.sidebar-item', ['route' => 'regulateur.structures.index', 'icon' => 'building', 'label' => 'Structures'])
                @include('layouts.partials.sidebar-item', ['route' => 'regulateur.medecins.index', 'icon' => 'users', 'label' => 'Professionnels de santé'])
                @include('layouts.partials.sidebar-item', ['route' => 'regulateur.stats.index', 'icon' => 'chart-bar', 'label' => 'Statistiques santé'])
            </div>
            @endhasrole

            {{-- ===== COMMON LINKS ===== --}}
            <div class="pt-4 border-t border-gray-700 mt-4">
                @include('layouts.partials.sidebar-item', ['route' => 'profile.edit', 'icon' => 'user', 'label' => 'Mon profil'])
                @include('layouts.partials.sidebar-item', ['route' => 'notifications.index', 'icon' => 'bell', 'label' => 'Notifications'])
            </div>
        </nav>

        <!-- User info at bottom -->
        <div class="border-t border-gray-700 p-4">
            <div class="flex items-center space-x-3">
                <img src="{{ lobiko_avatar(auth()->user()->name) }}" alt="{{ auth()->user()->name }}" class="h-8 w-8 rounded-full">
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium text-white truncate">{{ auth()->user()->name }}</p>
                    <p class="text-xs text-gray-400 truncate">{{ user_role_label(auth()->user()->getRoleNames()->first() ?? '') }}</p>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-gray-400 hover:text-white" title="Se déconnecter">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Main content -->
    <div class="lg:pl-64 flex flex-col min-h-screen">

        <!-- Top bar -->
        <div class="sticky top-0 z-30 bg-white border-b border-gray-200 shadow-sm">
            <div class="flex items-center justify-between h-16 px-4 sm:px-6">
                <!-- Mobile menu button -->
                <button @click="sidebarOpen = true" class="lg:hidden text-gray-500 hover:text-gray-700">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>

                <!-- Page title -->
                <h1 class="text-lg font-semibold text-gray-800 hidden sm:block">
                    @yield('page-title', 'Tableau de bord')
                </h1>

                <!-- Right actions -->
                <div class="flex items-center space-x-4">
                    <!-- Notifications bell -->
                    <a href="{{ route('notifications.index') }}" class="relative text-gray-500 hover:text-gray-700">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                        </svg>
                        @php $unread = app(\App\Services\NotificationService::class)->unreadCount(auth()->user()); @endphp
                        @if($unread > 0)
                            <span class="absolute -top-1 -right-1 inline-flex items-center justify-center w-4 h-4 text-xs font-bold text-white bg-red-500 rounded-full">
                                {{ $unread > 9 ? '9+' : $unread }}
                            </span>
                        @endif
                    </a>

                    <!-- User menu -->
                    <div x-data="{ open: false }" class="relative">
                        <button @click="open = !open" class="flex items-center space-x-2 text-sm">
                            <img src="{{ lobiko_avatar(auth()->user()->name) }}" alt="{{ auth()->user()->name }}" class="h-8 w-8 rounded-full">
                            <span class="hidden md:block text-gray-700 font-medium">{{ auth()->user()->name }}</span>
                            <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>
                        <div x-show="open" @click.outside="open = false" x-transition
                             class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg border border-gray-200 py-1 z-50"
                             style="display:none;">
                            <a href="{{ route('profile.edit') }}" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                                <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                                Mon profil
                            </a>
                            <hr class="my-1 border-gray-100">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="flex items-center w-full px-4 py-2 text-sm text-red-600 hover:bg-red-50">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                    </svg>
                                    Se déconnecter
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Flash messages -->
        <div class="px-4 sm:px-6 pt-4">
            @if(session('success'))
                <div x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 5000)"
                     class="mb-4 flex items-center p-4 bg-green-50 border border-green-200 rounded-lg text-green-800">
                    <svg class="w-5 h-5 mr-2 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                    {{ session('success') }}
                    <button @click="show = false" class="ml-auto text-green-500 hover:text-green-700">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/></svg>
                    </button>
                </div>
            @endif
            @if(session('error'))
                <div x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 7000)"
                     class="mb-4 flex items-center p-4 bg-red-50 border border-red-200 rounded-lg text-red-800">
                    <svg class="w-5 h-5 mr-2 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                    </svg>
                    {{ session('error') }}
                    <button @click="show = false" class="ml-auto text-red-500 hover:text-red-700">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/></svg>
                    </button>
                </div>
            @endif
            @if(session('warning'))
                <div x-data="{ show: true }" x-show="show" x-transition
                     class="mb-4 flex items-center p-4 bg-yellow-50 border border-yellow-200 rounded-lg text-yellow-800">
                    <svg class="w-5 h-5 mr-2 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                    </svg>
                    {{ session('warning') }}
                </div>
            @endif
            @if($errors->any())
                <div class="mb-4 p-4 bg-red-50 border border-red-200 rounded-lg text-red-800">
                    <ul class="list-disc list-inside text-sm space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>

        <!-- Page content -->
        <main class="flex-1 px-4 sm:px-6 pb-8">
            @yield('content')
        </main>

        <!-- Footer -->
        <footer class="border-t border-gray-200 bg-white px-4 sm:px-6 py-3">
            <p class="text-xs text-gray-400 text-center">
                &copy; {{ date('Y') }} LOBIKO — {{ config('lobiko.slogan') }} | {{ config('lobiko.country') }}
            </p>
        </footer>
    </div>

    @stack('scripts')
</body>
</html>
