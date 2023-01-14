<?php

namespace Database\Factories;

use App\Models\Property;
use App\Models\Service;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\PropertyService>
 */
class PropertyRuleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        return [
            'service_id' => Service::all()->random()->id,
            'property_id' => Property::all()->random()->id,
            'final_price' => fake()->randomNumber(6),
            'old_price' => fake()->randomNumber(4),];
    }
}
