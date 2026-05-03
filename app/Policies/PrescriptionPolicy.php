<?php

namespace App\Policies;

use App\Models\User;

class PrescriptionPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyPermission(['view_prescriptions', 'view_own_prescriptions']);
    }

    public function view(User $user, \App\Models\Prescription $prescription): bool
    {
        if ($user->hasRole('patient')) {
            return $user->patient?->id === $prescription->patient_id;
        }
        if ($user->hasRole('medecin')) {
            return $user->medecin?->id === $prescription->medecin_id;
        }
        return $user->hasAnyPermission(['view_prescriptions', 'dispense_prescriptions']);
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo('create_prescriptions');
    }

    public function update(User $user, \App\Models\Prescription $prescription): bool
    {
        if ($user->hasRole('medecin')) {
            return $user->medecin?->id === $prescription->medecin_id;
        }
        return $user->hasPermissionTo('edit_prescriptions');
    }

    public function cancel(User $user, \App\Models\Prescription $prescription): bool
    {
        if ($user->hasRole('medecin')) {
            return $user->medecin?->id === $prescription->medecin_id;
        }
        return $user->hasPermissionTo('cancel_prescriptions');
    }

    public function dispense(User $user): bool
    {
        return $user->hasPermissionTo('dispense_prescriptions');
    }
}
