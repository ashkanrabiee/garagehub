<?php

namespace Database\Factories;

use App\Models\Workshop;
use Illuminate\Database\Eloquent\Factories\Factory;

class CustomerFactory extends Factory
{
    public function definition(): array
    {
        return [
            'workshop_id' => Workshop::factory(),
            'name' => fake()->name(),
            'phone' => fake()->numerify('0912#######'),
            'address' => fake()->address(),
            'notes' => fake()->sentence(),
        ];
    }
}
