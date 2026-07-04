<?php

namespace Database\Factories;

use App\Models\Customer;
use App\Models\Workshop;
use Illuminate\Database\Eloquent\Factories\Factory;

class VehicleFactory extends Factory
{
    public function definition(): array
    {
        $brands = ['پراید', 'پژو', 'سمند', 'تیبا', 'کی‌ام‌سی', 'هایما', 'چری', 'ام‌وی‌ام'];
        $colors = ['سفید', 'مشکی', 'نقره‌ای', 'قرمز', 'آبی'];

        return [
            'workshop_id' => Workshop::factory(),
            'customer_id' => Customer::factory(),
            'plate_number' => fake()->unique()->numerify('##-###-##'),
            'brand' => fake()->randomElement($brands),
            'model' => fake()->randomElement(['۱۳۱', '۱۱۱', '۱۳۲', '۱۴۱', '۲۰۶', '۲۰۷', 'تیبا ۲', 'کوئیک']),
            'year' => fake()->numberBetween(1390, 1403),
            'color' => fake()->randomElement($colors),
            'mileage' => fake()->numberBetween(0, 200000),
        ];
    }
}
