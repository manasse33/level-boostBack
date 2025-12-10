<?php

namespace App\Policies;

use App\Models\User;

class ProfilePolicy
{
    public function view(?User $user, Profile $profile)
    {
        return $profile->status === 'active' || 
               ($user && ($user->id === $profile->user_id || in_array($user->role, ['admin', 'cm'])));
    }

    public function update(User $user, Profile $profile)
    {
        return $user->id === $profile->user_id || 
               in_array($user->role, ['admin', 'cm']);
    }

    public function delete(User $user, Profile $profile)
    {
        return $user->id === $profile->user_id || $user->role === 'admin';
    }
}
