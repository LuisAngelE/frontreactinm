<?php

namespace Database\Factories;

use App\Models\Property;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\PropertyDetail>
 */
class PropertyDetailFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        return [
            'detailable_type'=>Property::class,
            'detailable_id'=>Property::all()->random()->id,
//            'latitude'=>fake()->latitude,
//            'longitude'=>fake()->longitude,
            'age'=>fake()->randomDigit(),
            'rooms'=>fake()->randomDigit(),
            'parking'=>fake()->randomDigit(),
            'remodel'=> fake()->randomElement(array(0,1)),
            'bathroom'=>fake()->randomDigit(),
            'size'=>fake()->randomFloat(2,100,1000),
//            'property_id'=>Property::all()->random()->id,
        ];
    }
}
