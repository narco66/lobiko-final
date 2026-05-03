<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('view_users');
    }

    public function view(User $user, User $model): bool
    {
        return $user->hasPermissionTo('view_users') || $user->id === $model->id;
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo('create_users');
    }

    public function update(User $user, User $model): bool
    {
        if ($user->id === $model->id) {
            return true;
        }
        return $user->hasPermissionTo('edit_users');
    }

    public function delete(User $user, User $model): bool
    {
        if ($user->id === $model->id) {
            return false;
        }
        return $user->hasPermissionTo('delete_users');
    }

    public function suspend(User $user, User $model): bool
    {
        return $user->hasPermissionTo('suspend_users') && $user->id !== $model->id;
    }

    public function restore(User $user, User $model): bool
    {
        return $user->hasPermissionTo('restore_users');
    }

    public function assignRole(User $user): bool
    {
        return $user->hasPermissionTo('assign_roles');
    }
}
