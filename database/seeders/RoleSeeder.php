<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class RoleSeeder extends Seeder
{
    use WithoutModelEvents;

    private array $rolePermissions = [
        'super_admin' => ['*'], // All permissions granted via gate

        'admin_systeme' => [
            'access_dashboard', 'access_admin_dashboard',
            'view_users', 'create_users', 'edit_users', 'delete_users', 'suspend_users', 'restore_users', 'manage_users',
            'view_roles', 'create_roles', 'edit_roles', 'delete_roles', 'assign_roles', 'manage_roles',
            'view_permissions', 'assign_permissions', 'manage_permissions',
            'view_patients', 'manage_patients',
            'view_medecins', 'create_medecins', 'edit_medecins', 'approve_medecins', 'manage_medecins',
            'view_structures', 'create_structures', 'edit_structures', 'approve_structures', 'manage_structures',
            'view_appointments', 'manage_appointments',
            'view_consultations', 'manage_consultations',
            'view_teleconsultations', 'manage_teleconsultations',
            'view_prescriptions', 'manage_prescriptions',
            'view_lab_orders', 'manage_lab_orders', 'view_lab_results', 'manage_lab_results',
            'view_dispensations', 'manage_dispensations',
            'view_insurance_members', 'manage_insurance_members', 'view_insurance_claims', 'manage_insurance_claims',
            'view_payments', 'manage_payments',
            'view_invoices', 'manage_invoices',
            'view_revenue_sharing', 'manage_revenue_sharing', 'configure_commissions',
            'view_payouts', 'manage_payouts',
            'view_notifications', 'manage_notifications', 'send_notifications',
            'view_reports', 'export_reports', 'view_financial_reports', 'view_health_reports', 'view_operational_reports',
            'view_audit_logs', 'export_audit_logs', 'manage_audit_logs',
            'view_settings', 'edit_settings', 'manage_settings',
            'view_wallet', 'manage_agent_commissions',
            'view_support_tickets', 'manage_support_tickets',
        ],

        'admin_financier' => [
            'access_dashboard', 'access_finance_dashboard',
            'view_users',
            'view_payments', 'create_payments', 'refund_payments', 'manage_payments',
            'view_invoices', 'create_invoices', 'edit_invoices', 'cancel_invoices', 'download_invoices', 'manage_invoices',
            'view_revenue_sharing', 'manage_revenue_sharing', 'configure_commissions',
            'view_payouts', 'approve_payouts', 'reject_payouts', 'process_payouts', 'manage_payouts',
            'view_reports', 'export_reports', 'view_financial_reports',
            'view_notifications', 'send_notifications',
            'view_audit_logs',
            'view_wallet',
            'view_agent_commissions', 'manage_agent_commissions',
        ],

        'patient' => [
            'access_dashboard', 'access_patient_dashboard',
            'view_own_patient_record',
            'view_own_appointments', 'create_appointments', 'cancel_appointments',
            'view_own_consultations',
            'join_teleconsultations',
            'view_own_prescriptions',
            'view_own_lab_results',
            'view_own_invoices', 'download_invoices',
            'view_own_payments', 'create_payments',
            'view_own_wallet', 'top_up_wallet',
            'view_own_notifications',
            'create_support_tickets',
        ],

        'medecin' => [
            'access_dashboard', 'access_medecin_dashboard',
            'view_patients', 'create_patients', 'edit_patients',
            'view_appointments', 'create_appointments', 'edit_appointments', 'confirm_appointments', 'cancel_appointments', 'manage_appointments',
            'view_consultations', 'create_consultations', 'edit_consultations', 'manage_consultations',
            'view_teleconsultations', 'create_teleconsultations', 'join_teleconsultations', 'manage_teleconsultations',
            'view_prescriptions', 'create_prescriptions', 'edit_prescriptions', 'cancel_prescriptions', 'manage_prescriptions',
            'view_lab_orders', 'create_lab_orders', 'view_lab_results',
            'view_own_invoices', 'download_invoices',
            'view_own_payments',
            'view_own_payouts', 'request_payouts',
            'view_own_notifications',
            'create_support_tickets',
        ],

        'structure_medicale' => [
            'access_dashboard', 'access_structure_dashboard',
            'view_medecins', 'create_medecins', 'edit_medecins',
            'view_patients',
            'view_appointments', 'manage_appointments',
            'view_consultations', 'manage_consultations',
            'view_own_invoices', 'download_invoices', 'create_invoices',
            'view_own_payments',
            'view_own_payouts', 'request_payouts',
            'view_own_notifications',
            'create_support_tickets',
        ],

        'laboratoire' => [
            'access_dashboard', 'access_laboratoire_dashboard',
            'view_lab_orders', 'create_lab_orders', 'edit_lab_orders', 'manage_lab_orders',
            'view_lab_results', 'create_lab_results', 'edit_lab_results', 'manage_lab_results',
            'view_patients',
            'view_own_invoices', 'download_invoices', 'create_invoices',
            'view_own_payments',
            'view_own_payouts', 'request_payouts',
            'view_own_notifications',
            'create_support_tickets',
        ],

        'pharmacie' => [
            'access_dashboard', 'access_pharmacie_dashboard',
            'view_prescriptions', 'dispense_prescriptions',
            'view_dispensations', 'create_dispensations', 'manage_dispensations',
            'view_patients',
            'view_own_invoices', 'download_invoices', 'create_invoices',
            'view_own_payments',
            'view_own_payouts', 'request_payouts',
            'view_own_notifications',
            'create_support_tickets',
        ],

        'assurance' => [
            'access_dashboard', 'access_assurance_dashboard',
            'view_insurance_members', 'create_insurance_members', 'edit_insurance_members', 'manage_insurance_members',
            'view_insurance_claims', 'create_insurance_claims', 'approve_insurance_claims', 'reject_insurance_claims', 'manage_insurance_claims',
            'view_patients',
            'view_own_invoices', 'download_invoices',
            'view_own_payments',
            'view_own_payouts', 'request_payouts',
            'view_own_notifications',
            'create_support_tickets',
        ],

        'agent_agree' => [
            'access_dashboard', 'access_agent_dashboard',
            'view_patients', 'create_patients', 'edit_patients',
            'view_appointments', 'create_appointments', 'manage_appointments',
            'view_own_commissions',
            'view_own_payouts', 'request_payouts',
            'view_own_notifications',
            'create_support_tickets',
        ],

        'support_client' => [
            'access_dashboard', 'access_support_dashboard',
            'view_users', 'edit_users',
            'view_patients',
            'view_support_tickets', 'respond_support_tickets', 'close_support_tickets', 'manage_support_tickets',
            'view_own_notifications',
        ],

        'regulateur_sante' => [
            'access_dashboard', 'access_regulateur_dashboard',
            'view_structures', 'view_medecins',
            'view_patients',
            'view_appointments',
            'view_consultations',
            'view_health_reports', 'view_reports', 'export_reports',
            'view_own_notifications',
        ],
    ];

    public function run(): void
    {
        foreach ($this->rolePermissions as $roleName => $permissions) {
            $role = Role::firstOrCreate(['name' => $roleName, 'guard_name' => 'web']);

            if ($permissions === ['*']) {
                $this->command->info("✓ Role [{$roleName}] created (all permissions via Gate::before).");
                continue;
            }

            $role->syncPermissions($permissions);
            $this->command->info("✓ Role [{$roleName}] synced with " . count($permissions) . ' permissions.');
        }
    }
}
