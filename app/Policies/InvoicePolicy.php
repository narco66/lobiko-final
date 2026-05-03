<?php

namespace App\Policies;

use App\Models\User;

class InvoicePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyPermission(['view_invoices', 'view_own_invoices']);
    }

    public function view(User $user, \App\Models\Invoice $invoice): bool
    {
        if ($user->hasRole('patient')) {
            return $user->patient?->id === $invoice->patient_id;
        }
        return $user->hasAnyPermission(['view_invoices', 'view_own_invoices']);
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo('create_invoices');
    }

    public function update(User $user): bool
    {
        return $user->hasPermissionTo('edit_invoices');
    }

    public function cancel(User $user): bool
    {
        return $user->hasPermissionTo('cancel_invoices');
    }

    public function download(User $user, \App\Models\Invoice $invoice): bool
    {
        if ($user->hasRole('patient')) {
            return $user->patient?->id === $invoice->patient_id;
        }
        return $user->hasPermissionTo('download_invoices');
    }
}
