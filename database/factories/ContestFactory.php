<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Contest>
 */
class ContestFactory extends Factory
{
    public function definition()
    {
        return [
            'title' => $this->faker->sentence,
            'slug' => $this->faker->unique()->slug,
            'type' => 'talent',
            'objective' => 'Découverte',
            'description' => $this->faker->paragraph,
            'rules' => ['Rule 1', 'Rule 2'],
            'prizes' => ['1st' => 'Pack Premium'],
            'status' => 'active',
            'started_at' => now(),
            'ended_at' => now()->addMonth(),
            'voting_enabled' => true,
        ];
    }
}