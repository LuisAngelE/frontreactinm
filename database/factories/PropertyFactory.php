<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Property>
 */
class PropertyFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        return [
            'name' => fake()->name,
            'address' => fake()->streetAddress,
            'description' => fake()->sentence,
            'user_id' => User::all()->random()->id,
            'category_id' => Category::all()->random()->id,
            'status' => fake()->numberBetween(array(1,2,3))
        ];
    }
}
