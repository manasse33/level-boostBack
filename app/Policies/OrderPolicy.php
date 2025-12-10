<?php

namespace App\Policies;

use App\Models\User;

class OrderPolicy
{
    public function view(User $user, Order $order)
    {
        return $user->id === $order->user_id || 
               in_array($user->role, ['admin', 'cm', 'sales']);
    }

    public function update(User $user, Order $order)
    {
        return in_array($user->role, ['admin', 'cm']);
    }

    public function updatePayment(User $user, Order $order)
    {
        return $user->role === 'admin';
    }
}
