<?php

namespace App\Policies;

use App\Models\User;

class PatientPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyPermission(['view_patients', 'manage_patients']);
    }

    public function view(User $user, \App\Models\Patient $patient): bool
    {
        // Patient can view their own record
        if ($user->hasRole('patient') && $user->patient?->id === $patient->id) {
            return true;
        }
        return $user->hasAnyPermission(['view_patients', 'manage_patients']);
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo('create_patients');
    }

    public function update(User $user, \App\Models\Patient $patient): bool
    {
        if ($user->hasRole('patient') && $user->patient?->id === $patient->id) {
            return true;
        }
        return $user->hasPermissionTo('edit_patients');
    }

    public function delete(User $user): bool
    {
        return $user->hasPermissionTo('delete_patients');
    }
}
