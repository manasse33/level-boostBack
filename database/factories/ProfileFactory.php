<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Profile>
 */class ProfileFactory extends Factory
{
    public function definition()
    {
        return [
            'user_id' => User::factory(),
            'type' => $this->faker->randomElement(['artist', 'entrepreneur', 'startup', 'freelance']),
            'title' => $this->faker->company,
            'slug' => $this->faker->unique()->slug,
            'description' => $this->faker->paragraph(3),
            'category' => $this->faker->word,
            'status' => 'active',
            'views_count' => $this->faker->numberBetween(0, 10000),
        ];
    }
}
