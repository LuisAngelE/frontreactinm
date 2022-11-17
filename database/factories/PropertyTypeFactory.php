<?php

namespace Database\Factories;

use App\Models\Property;
use App\Models\Type;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\PropertyType>
 */
class PropertyTypeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        return ['type_id' => Type::all()->random()->id, 'property_id' => Property::all()->random()->id, 'final_price' => fake()->randomNumber(6), 'old_price' => fake()->randomNumber(4),];
    }
}
