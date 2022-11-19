<?php

namespace Database\Factories;

use App\Models\Property;
use App\Models\Rule;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\PropertyRule>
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
            'rule_id' => Rule::all()->random()->id,
            'property_id' => Property::all()->random()->id,
            'final_price' => fake()->randomNumber(6),
            'old_price' => fake()->randomNumber(4),];
    }
}
