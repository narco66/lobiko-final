<?php

namespace App\Policies;

use App\Models\User;

class PaymentPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyPermission(['view_payments', 'view_own_payments']);
    }

    public function view(User $user, \App\Models\Payment $payment): bool
    {
        if ($user->id === $payment->user_id) {
            return true;
        }
        return $user->hasPermissionTo('view_payments');
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo('create_payments');
    }

    public function refund(User $user): bool
    {
        return $user->hasPermissionTo('refund_payments');
    }
}
