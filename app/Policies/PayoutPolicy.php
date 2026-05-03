<?php

namespace App\Policies;

use App\Models\User;

class PayoutPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyPermission(['view_payouts', 'view_own_payouts']);
    }

    public function view(User $user, \App\Models\Payout $payout): bool
    {
        if ($user->id === $payout->beneficiary_id) {
            return true;
        }
        return $user->hasPermissionTo('view_payouts');
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo('request_payouts');
    }

    public function approve(User $user): bool
    {
        return $user->hasPermissionTo('approve_payouts');
    }

    public function reject(User $user): bool
    {
        return $user->hasPermissionTo('reject_payouts');
    }

    public function process(User $user): bool
    {
        return $user->hasPermissionTo('process_payouts');
    }
}
