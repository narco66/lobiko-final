<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class PermissionSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $permissions = [
            // ── Dashboard ──────────────────────────────────────────
            'access_dashboard',
            'access_admin_dashboard',
            'access_finance_dashboard',
            'access_patient_dashboard',
            'access_medecin_dashboard',
            'access_structure_dashboard',
            'access_laboratoire_dashboard',
            'access_pharmacie_dashboard',
            'access_assurance_dashboard',
            'access_agent_dashboard',
            'access_support_dashboard',
            'access_regulateur_dashboard',

            // ── Users ──────────────────────────────────────────────
            'view_users',
            'create_users',
            'edit_users',
            'delete_users',
            'suspend_users',
            'restore_users',
            'manage_users',

            // ── Roles & Permissions ────────────────────────────────
            'view_roles',
            'create_roles',
            'edit_roles',
            'delete_roles',
            'assign_roles',
            'view_permissions',
            'assign_permissions',
            'manage_roles',
            'manage_permissions',

            // ── Patients ───────────────────────────────────────────
            'view_patients',
            'create_patients',
            'edit_patients',
            'delete_patients',
            'view_own_patient_record',
            'manage_patients',

            // ── Medecins ───────────────────────────────────────────
            'view_medecins',
            'create_medecins',
            'edit_medecins',
            'delete_medecins',
            'approve_medecins',
            'manage_medecins',

            // ── Structures ─────────────────────────────────────────
            'view_structures',
            'create_structures',
            'edit_structures',
            'delete_structures',
            'approve_structures',
            'manage_structures',

            // ── Appointments ───────────────────────────────────────
            'view_appointments',
            'create_appointments',
            'edit_appointments',
            'cancel_appointments',
            'confirm_appointments',
            'manage_appointments',
            'view_own_appointments',

            // ── Consultations ──────────────────────────────────────
            'view_consultations',
            'create_consultations',
            'edit_consultations',
            'delete_consultations',
            'manage_consultations',
            'view_own_consultations',

            // ── Teleconsultations ──────────────────────────────────
            'view_teleconsultations',
            'create_teleconsultations',
            'join_teleconsultations',
            'manage_teleconsultations',

            // ── Prescriptions ──────────────────────────────────────
            'view_prescriptions',
            'create_prescriptions',
            'edit_prescriptions',
            'cancel_prescriptions',
            'dispense_prescriptions',
            'manage_prescriptions',
            'view_own_prescriptions',

            // ── Laboratory ─────────────────────────────────────────
            'view_lab_orders',
            'create_lab_orders',
            'edit_lab_orders',
            'manage_lab_orders',
            'view_lab_results',
            'create_lab_results',
            'edit_lab_results',
            'manage_lab_results',
            'view_own_lab_results',

            // ── Pharmacy ───────────────────────────────────────────
            'view_dispensations',
            'create_dispensations',
            'manage_dispensations',

            // ── Insurance ──────────────────────────────────────────
            'view_insurance_members',
            'create_insurance_members',
            'edit_insurance_members',
            'manage_insurance_members',
            'view_insurance_claims',
            'create_insurance_claims',
            'approve_insurance_claims',
            'reject_insurance_claims',
            'manage_insurance_claims',

            // ── Payments ───────────────────────────────────────────
            'view_payments',
            'create_payments',
            'refund_payments',
            'manage_payments',
            'view_own_payments',

            // ── Invoices ───────────────────────────────────────────
            'view_invoices',
            'create_invoices',
            'edit_invoices',
            'cancel_invoices',
            'download_invoices',
            'manage_invoices',
            'view_own_invoices',

            // ── Revenue sharing ────────────────────────────────────
            'view_revenue_sharing',
            'manage_revenue_sharing',
            'configure_commissions',

            // ── Payouts ────────────────────────────────────────────
            'view_payouts',
            'request_payouts',
            'approve_payouts',
            'reject_payouts',
            'process_payouts',
            'manage_payouts',
            'view_own_payouts',

            // ── Notifications ──────────────────────────────────────
            'view_notifications',
            'manage_notifications',
            'send_notifications',
            'view_own_notifications',

            // ── Reports ────────────────────────────────────────────
            'view_reports',
            'export_reports',
            'view_financial_reports',
            'view_health_reports',
            'view_operational_reports',

            // ── Audit ──────────────────────────────────────────────
            'view_audit_logs',
            'export_audit_logs',
            'manage_audit_logs',

            // ── Settings ───────────────────────────────────────────
            'view_settings',
            'edit_settings',
            'manage_settings',

            // ── Wallet ─────────────────────────────────────────────
            'view_wallet',
            'top_up_wallet',
            'view_own_wallet',

            // ── Agents ─────────────────────────────────────────────
            'view_agent_commissions',
            'manage_agent_commissions',
            'view_own_commissions',

            // ── Support ────────────────────────────────────────────
            'view_support_tickets',
            'create_support_tickets',
            'respond_support_tickets',
            'close_support_tickets',
            'manage_support_tickets',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        $this->command->info('✓ ' . count($permissions) . ' permissions created/verified.');
    }
}
