<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    /**
     * Create a new policy instance.
     */
    public function viewUser(User $user): bool
    {
        return $user->user_type === 'user';
    }
        public function viewAdmin(User $user): bool
    {
        return $user->user_type === 'admin';
    }
}
