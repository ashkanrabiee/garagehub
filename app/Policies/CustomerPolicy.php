<?php

namespace App\Policies;

use App\Models\User;

class CustomerPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isOwner() || $user->isEmployee() || $user->is_super_admin;
    }

    public function view(User $user, $customer): bool
    {
        if ($user->is_super_admin) {
            return true;
        }

        return $customer->workshop_id === session('current_workshop_id');
    }

    public function create(User $user): bool
    {
        return $user->isOwner() || $user->is_super_admin;
    }

    public function update(User $user, $customer): bool
    {
        if ($user->is_super_admin) {
            return true;
        }

        return $customer->workshop_id === session('current_workshop_id');
    }

    public function delete(User $user, $customer): bool
    {
        return $user->isOwner() || $user->is_super_admin;
    }
}
