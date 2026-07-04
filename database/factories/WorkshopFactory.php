<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class WorkshopFactory extends Factory
{
    public function definition(): array
    {
        $name = fake()->company();

        return [
            'owner_id' => User::factory(),
            'name' => $name,
            'slug' => fake()->unique()->slug(),
            'phone' => fake()->numerify('021########'),
            'address' => fake()->address(),
            'is_active' => true,
        ];
    }
}
