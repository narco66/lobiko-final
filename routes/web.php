<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

// ── Welcome ────────────────────────────────────────────────────────────────
Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }
    return view('welcome');
})->name('home');

// ── Main dashboard (role-dispatcher) ──────────────────────────────────────
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// ── Profile ────────────────────────────────────────────────────────────────
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ── Notifications ──────────────────────────────────────────────────────────
Route::middleware(['auth'])->prefix('notifications')->name('notifications.')->group(function () {
    Route::get('/', [NotificationController::class, 'index'])->name('index');
    Route::post('/{id}/read', [NotificationController::class, 'markAsRead'])->name('read');
    Route::post('/read-all', [NotificationController::class, 'markAllAsRead'])->name('read-all');
    Route::delete('/{id}', [NotificationController::class, 'destroy'])->name('destroy');
});

// ── Super Admin & Admin Système ────────────────────────────────────────────
Route::middleware(['auth', 'verified', 'role:super_admin,admin_systeme'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [\App\Http\Controllers\Admin\AdminDashboardController::class, 'index'])->name('dashboard');
        Route::resource('users', \App\Http\Controllers\Admin\UserController::class);
        Route::post('users/{user}/suspend', [\App\Http\Controllers\Admin\UserController::class, 'suspend'])->name('users.suspend');
        Route::post('users/{user}/restore', [\App\Http\Controllers\Admin\UserController::class, 'restore'])->name('users.restore');
        Route::get('roles', [\App\Http\Controllers\Admin\RoleController::class, 'index'])->name('roles.index');
        Route::get('structures', [\App\Http\Controllers\Admin\StructureController::class, 'index'])->name('structures.index');
        Route::post('structures/{structure}/approve', [\App\Http\Controllers\Admin\StructureController::class, 'approve'])->name('structures.approve');
        Route::post('structures/{structure}/suspend', [\App\Http\Controllers\Admin\StructureController::class, 'suspend'])->name('structures.suspend');
        Route::get('medecins', [\App\Http\Controllers\Admin\MedecinAdminController::class, 'index'])->name('medecins.index');
        Route::post('medecins/{medecin}/approve', [\App\Http\Controllers\Admin\MedecinAdminController::class, 'approve'])->name('medecins.approve');
        Route::post('medecins/{medecin}/suspend', [\App\Http\Controllers\Admin\MedecinAdminController::class, 'suspend'])->name('medecins.suspend');
        Route::get('patients', [\App\Http\Controllers\Admin\PatientAdminController::class, 'index'])->name('patients.index');
        Route::post('patients/{patient}/suspend', [\App\Http\Controllers\Admin\PatientAdminController::class, 'suspend'])->name('patients.suspend');
        Route::post('patients/{patient}/activate', [\App\Http\Controllers\Admin\PatientAdminController::class, 'activate'])->name('patients.activate');
        Route::get('audit', [\App\Http\Controllers\Admin\AuditController::class, 'index'])->name('audit.index');
        Route::get('reports', [\App\Http\Controllers\Admin\ReportController::class, 'index'])->name('reports.index');
        Route::get('settings', [\App\Http\Controllers\Admin\SettingsController::class, 'index'])->name('settings.index');
        Route::post('settings', [\App\Http\Controllers\Admin\SettingsController::class, 'update'])->name('settings.update');
    });

// ── Admin Financier ─────────────────────────────────────────────────────────
Route::middleware(['auth', 'verified', 'role:admin_financier,super_admin,admin_systeme'])
    ->prefix('finance')
    ->name('finance.')
    ->group(function () {
        Route::get('/dashboard', [\App\Http\Controllers\Finance\FinanceDashboardController::class, 'index'])->name('dashboard');
        Route::resource('invoices', \App\Http\Controllers\Finance\InvoiceController::class);
        Route::get('invoices/{invoice}/download', [\App\Http\Controllers\Finance\InvoiceController::class, 'download'])->name('invoices.download');
        Route::resource('payments', \App\Http\Controllers\Finance\PaymentController::class)->only(['index', 'show']);
        Route::post('payments/{payment}/refund', [\App\Http\Controllers\Finance\PaymentController::class, 'refund'])->name('payments.refund');
        Route::resource('payouts', \App\Http\Controllers\Finance\PayoutController::class);
        Route::post('payouts/{payout}/approve', [\App\Http\Controllers\Finance\PayoutController::class, 'approve'])->name('payouts.approve');
        Route::post('payouts/{payout}/reject', [\App\Http\Controllers\Finance\PayoutController::class, 'reject'])->name('payouts.reject');
        Route::get('revenue', [\App\Http\Controllers\Finance\RevenueController::class, 'index'])->name('revenue.index');
        Route::get('reports', [\App\Http\Controllers\Finance\FinanceReportController::class, 'index'])->name('reports.index');
    });

// ── Patient ─────────────────────────────────────────────────────────────────
Route::middleware(['auth', 'verified', 'role:patient'])
    ->prefix('patient')
    ->name('patient.')
    ->group(function () {
        Route::get('/dashboard', [\App\Http\Controllers\Patient\PatientDashboardController::class, 'index'])->name('dashboard');
        Route::resource('appointments', \App\Http\Controllers\Patient\AppointmentController::class)->only(['index', 'create', 'store', 'show']);
        Route::post('appointments/{appointment}/cancel', [\App\Http\Controllers\Patient\AppointmentController::class, 'cancel'])->name('appointments.cancel');
        Route::resource('consultations', \App\Http\Controllers\Patient\ConsultationController::class)->only(['index', 'show']);
        Route::resource('prescriptions', \App\Http\Controllers\Patient\PrescriptionController::class)->only(['index', 'show']);
        Route::get('lab-results', [\App\Http\Controllers\Patient\LabResultController::class, 'index'])->name('lab-results.index');
        Route::get('lab-results/{result}', [\App\Http\Controllers\Patient\LabResultController::class, 'show'])->name('lab-results.show');
        Route::resource('invoices', \App\Http\Controllers\Patient\PatientInvoiceController::class)->only(['index', 'show']);
        Route::get('invoices/{invoice}/download', [\App\Http\Controllers\Patient\PatientInvoiceController::class, 'download'])->name('invoices.download');
        Route::get('teleconsultations', [\App\Http\Controllers\Patient\TeleconsultationController::class, 'index'])->name('teleconsultations.index');
        Route::get('teleconsultations/{teleconsultation}', [\App\Http\Controllers\Patient\TeleconsultationController::class, 'show'])->name('teleconsultations.show');
        Route::get('teleconsultations/{teleconsultation}/room', [\App\Http\Controllers\Patient\TeleconsultationController::class, 'room'])->name('teleconsultations.room');
        Route::get('wallet', [\App\Http\Controllers\Patient\WalletController::class, 'index'])->name('wallet.index');
        Route::post('wallet/top-up', [\App\Http\Controllers\Patient\WalletController::class, 'topUp'])->name('wallet.top-up');
        Route::get('medecins', [\App\Http\Controllers\Patient\MedecinSearchController::class, 'index'])->name('medecins.index');
        Route::get('pharmacies', [\App\Http\Controllers\Patient\PharmacieSearchController::class, 'index'])->name('pharmacies.index');
    });

// ── Médecin ──────────────────────────────────────────────────────────────────
Route::middleware(['auth', 'verified', 'role:medecin'])
    ->prefix('medecin')
    ->name('medecin.')
    ->group(function () {
        Route::get('/dashboard', [\App\Http\Controllers\Medecin\MedecinDashboardController::class, 'index'])->name('dashboard');
        Route::resource('appointments', \App\Http\Controllers\Medecin\AppointmentController::class);
        Route::post('appointments/{appointment}/confirm', [\App\Http\Controllers\Medecin\AppointmentController::class, 'confirm'])->name('appointments.confirm');
        Route::post('appointments/{appointment}/cancel',  [\App\Http\Controllers\Medecin\AppointmentController::class, 'cancel'])->name('appointments.cancel');
        Route::post('appointments/{appointment}/no-show', [\App\Http\Controllers\Medecin\AppointmentController::class, 'noShow'])->name('appointments.no-show');
        Route::resource('consultations', \App\Http\Controllers\Medecin\ConsultationController::class);
        Route::resource('teleconsultations', \App\Http\Controllers\Medecin\TeleconsultationController::class);
        Route::get('teleconsultations/{teleconsultation}/room', [\App\Http\Controllers\Medecin\TeleconsultationController::class, 'room'])->name('teleconsultations.room');
        Route::resource('patients', \App\Http\Controllers\Medecin\PatientController::class)->only(['index', 'show']);
        Route::resource('prescriptions', \App\Http\Controllers\Medecin\PrescriptionController::class);
        Route::get('prescriptions/{prescription}/download', [\App\Http\Controllers\Medecin\PrescriptionController::class, 'download'])->name('prescriptions.download');
        Route::resource('invoices', \App\Http\Controllers\Medecin\InvoiceController::class)->only(['index', 'show']);
        Route::get('payouts', [\App\Http\Controllers\Medecin\PayoutController::class, 'index'])->name('payouts.index');
        Route::post('payouts', [\App\Http\Controllers\Medecin\PayoutController::class, 'store'])->name('payouts.store');
    });

// ── Structure médicale ────────────────────────────────────────────────────────
Route::middleware(['auth', 'verified', 'role:structure_medicale'])
    ->prefix('structure')
    ->name('structure.')
    ->group(function () {
        Route::get('/dashboard', [\App\Http\Controllers\Structure\StructureDashboardController::class, 'index'])->name('dashboard');
        Route::resource('medecins', \App\Http\Controllers\Structure\MedecinController::class)->only(['index', 'show']);
        Route::resource('appointments', \App\Http\Controllers\Structure\AppointmentController::class)->only(['index', 'show']);
        Route::resource('invoices', \App\Http\Controllers\Structure\InvoiceController::class)->only(['index', 'show']);
        Route::get('payouts', [\App\Http\Controllers\Structure\PayoutController::class, 'index'])->name('payouts.index');
        Route::post('payouts', [\App\Http\Controllers\Structure\PayoutController::class, 'store'])->name('payouts.store');
    });

// ── Laboratoire ──────────────────────────────────────────────────────────────
Route::middleware(['auth', 'verified', 'role:laboratoire'])
    ->prefix('laboratoire')
    ->name('laboratoire.')
    ->group(function () {
        Route::get('/dashboard', [\App\Http\Controllers\Laboratoire\LabodasboardController::class, 'index'])->name('dashboard');
        Route::resource('orders', \App\Http\Controllers\Laboratoire\LabOrderController::class)->only(['index','show']);
        Route::post('orders/{order}/accept', [\App\Http\Controllers\Laboratoire\LabOrderController::class, 'accept'])->name('orders.accept');
        Route::resource('results', \App\Http\Controllers\Laboratoire\LabResultController::class)->only(['index','show','create','store']);
        Route::post('results/{result}/validate', [\App\Http\Controllers\Laboratoire\LabResultController::class, 'validate_result'])->name('results.validate');
        Route::resource('invoices', \App\Http\Controllers\Laboratoire\InvoiceController::class)->only(['index', 'show']);
        Route::get('payouts', [\App\Http\Controllers\Laboratoire\PayoutController::class, 'index'])->name('payouts.index');
        Route::post('payouts', [\App\Http\Controllers\Laboratoire\PayoutController::class, 'store'])->name('payouts.store');
    });

// ── Pharmacie ──────────────────────────────────────────────────────────────
Route::middleware(['auth', 'verified', 'role:pharmacie'])
    ->prefix('pharmacie')
    ->name('pharmacie.')
    ->group(function () {
        Route::get('/dashboard', [\App\Http\Controllers\Pharmacie\PharmacieDashboardController::class, 'index'])->name('dashboard');
        Route::resource('prescriptions', \App\Http\Controllers\Pharmacie\PrescriptionController::class)->only(['index', 'show']);
        Route::resource('dispensations', \App\Http\Controllers\Pharmacie\DispensationController::class);
        Route::resource('invoices', \App\Http\Controllers\Pharmacie\InvoiceController::class)->only(['index', 'show']);
        Route::get('payouts', [\App\Http\Controllers\Pharmacie\PayoutController::class, 'index'])->name('payouts.index');
        Route::post('payouts', [\App\Http\Controllers\Pharmacie\PayoutController::class, 'store'])->name('payouts.store');
    });

// ── Assurance ──────────────────────────────────────────────────────────────
Route::middleware(['auth', 'verified', 'role:assurance'])
    ->prefix('assurance')
    ->name('assurance.')
    ->group(function () {
        Route::get('/dashboard', [\App\Http\Controllers\Assurance\AssuranceDashboardController::class, 'index'])->name('dashboard');
        Route::resource('members', \App\Http\Controllers\Assurance\MemberController::class);
        Route::resource('claims', \App\Http\Controllers\Assurance\ClaimController::class);
        Route::post('claims/{claim}/approve',   [\App\Http\Controllers\Assurance\ClaimController::class, 'approve'])->name('claims.approve');
        Route::post('claims/{claim}/reject',    [\App\Http\Controllers\Assurance\ClaimController::class, 'reject'])->name('claims.reject');
        Route::post('claims/{claim}/mark-paid', [\App\Http\Controllers\Assurance\ClaimController::class, 'markPaid'])->name('claims.mark-paid');
        Route::resource('invoices', \App\Http\Controllers\Assurance\InvoiceController::class)->only(['index', 'show']);
        Route::get('payouts', [\App\Http\Controllers\Assurance\PayoutController::class, 'index'])->name('payouts.index');
        Route::post('payouts', [\App\Http\Controllers\Assurance\PayoutController::class, 'store'])->name('payouts.store');
    });

// ── Agent agréé ────────────────────────────────────────────────────────────
Route::middleware(['auth', 'verified', 'role:agent_agree'])
    ->prefix('agent')
    ->name('agent.')
    ->group(function () {
        Route::get('/dashboard', [\App\Http\Controllers\Agent\AgentDashboardController::class, 'index'])->name('dashboard');
        Route::resource('patients', \App\Http\Controllers\Agent\PatientController::class);
        Route::resource('appointments', \App\Http\Controllers\Agent\AppointmentController::class);
        Route::get('commissions', [\App\Http\Controllers\Agent\CommissionController::class, 'index'])->name('commissions.index');
    });

// ── Support client ─────────────────────────────────────────────────────────
Route::middleware(['auth', 'verified', 'role:support_client'])
    ->prefix('support')
    ->name('support.')
    ->group(function () {
        Route::get('/dashboard', [\App\Http\Controllers\Support\SupportDashboardController::class, 'index'])->name('dashboard');
        Route::resource('tickets', \App\Http\Controllers\Support\TicketController::class)->only(['index','show']);
        Route::post('tickets/{ticket}/reply',   [\App\Http\Controllers\Support\TicketController::class, 'reply'])->name('tickets.reply');
        Route::post('tickets/{ticket}/assign',  [\App\Http\Controllers\Support\TicketController::class, 'assign'])->name('tickets.assign');
        Route::post('tickets/{ticket}/resolve', [\App\Http\Controllers\Support\TicketController::class, 'resolve'])->name('tickets.resolve');
        Route::post('tickets/{ticket}/close',   [\App\Http\Controllers\Support\TicketController::class, 'close'])->name('tickets.close');
        Route::resource('users', \App\Http\Controllers\Support\UserController::class)->only(['index', 'show', 'edit', 'update']);
    });

// ── Régulateur santé ───────────────────────────────────────────────────────
Route::middleware(['auth', 'verified', 'role:regulateur_sante'])
    ->prefix('regulateur')
    ->name('regulateur.')
    ->group(function () {
        Route::get('/dashboard', [\App\Http\Controllers\Regulateur\RegulateurDashboardController::class, 'index'])->name('dashboard');
        Route::get('structures', [\App\Http\Controllers\Regulateur\StructureController::class, 'index'])->name('structures.index');
        Route::get('medecins', [\App\Http\Controllers\Regulateur\MedecinController::class, 'index'])->name('medecins.index');
        Route::get('stats', [\App\Http\Controllers\Regulateur\StatsController::class, 'index'])->name('stats.index');
    });

// ── Payment Gateway ────────────────────────────────────────────────────────
// Authenticated initiate + status check + pending page
Route::middleware(['auth', 'verified'])->prefix('payment')->name('payment.')->group(function () {
    Route::post('initiate', [\App\Http\Controllers\Payment\GatewayController::class, 'initiate'])->name('initiate');
    Route::get('pending',   [\App\Http\Controllers\Payment\GatewayController::class, 'pending'])->name('pending');
    Route::get('check',     [\App\Http\Controllers\Payment\GatewayController::class, 'check'])->name('check');
    Route::get('{gateway}/callback', [\App\Http\Controllers\Payment\GatewayController::class, 'callback'])->name('callback');
});

// Webhooks are unauthenticated (called by gateway servers)
Route::post('payment/{gateway}/webhook', [\App\Http\Controllers\Payment\GatewayController::class, 'webhook'])
    ->name('payment.webhook')
    ->withoutMiddleware([\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class]);

require __DIR__.'/auth.php';
