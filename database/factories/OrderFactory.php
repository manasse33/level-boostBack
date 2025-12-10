<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Order>
 */class OrderFactory extends Factory
{
    public function definition()
    {
        return [
            'user_id' => User::factory(),
            'profile_id' => Profile::factory(),
            'package_id' => Package::factory(),
            'order_number' => 'LB-' . strtoupper($this->faker->unique()->bothify('????####')),
            'total_amount' => $this->faker->numberBetween(25000, 1500000),
            'discount_amount' => 0,
            'payment_status' => 'pending',
            'status' => 'pending',
        ];
    }
}