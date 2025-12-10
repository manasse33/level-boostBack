<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Package>
 */class PackageFactory extends Factory
{
    public function definition()
    {
        return [
            'name' => $this->faker->words(3, true),
            'slug' => $this->faker->unique()->slug,
            'type' => 'standard',
            'price' => $this->faker->randomElement([25000, 60000, 150000, 450000]),
            'description' => $this->faker->sentence,
            'features' => ['Feature 1', 'Feature 2', 'Feature 3'],
            'duration_days' => 30,
            'posts_count' => 5,
            'active' => true,
        ];
    }
}