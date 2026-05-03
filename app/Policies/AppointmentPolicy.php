<?php

namespace App\Policies;

use App\Models\User;

class AppointmentPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyPermission(['view_appointments', 'view_own_appointments']);
    }

    public function view(User $user, \App\Models\Appointment $appointment): bool
    {
        if ($user->hasRole('patient')) {
            return $user->patient?->id === $appointment->patient_id;
        }
        if ($user->hasRole('medecin')) {
            return $user->medecin?->id === $appointment->medecin_id;
        }
        return $user->hasPermissionTo('view_appointments');
    }

    public function create(User $user): bool
    {
        return $user->hasAnyPermission(['create_appointments']);
    }

    public function update(User $user, \App\Models\Appointment $appointment): bool
    {
        if ($user->hasRole('medecin')) {
            return $user->medecin?->id === $appointment->medecin_id;
        }
        return $user->hasPermissionTo('edit_appointments');
    }

    public function cancel(User $user, \App\Models\Appointment $appointment): bool
    {
        if ($user->hasRole('patient')) {
            return $user->patient?->id === $appointment->patient_id;
        }
        return $user->hasPermissionTo('cancel_appointments');
    }

    public function confirm(User $user): bool
    {
        return $user->hasPermissionTo('confirm_appointments');
    }
}
