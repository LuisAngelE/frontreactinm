<?php

namespace Database\Factories;

use App\Models\Property;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Booking>
 */
class BookingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        return ['name' => fake()->text(50), 'date' => fake()->date, 'phone' => fake()->phoneNumber, 'email' => fake()->companyEmail, 'property_id' => Property::all()->random()->id
            ,];
    }
}
