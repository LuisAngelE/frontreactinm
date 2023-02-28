<?php

namespace Database\Factories;

use App\Models\Municipality;
use App\Models\Property;
use App\Models\State;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Address>
 */
class AddressFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        return [
            'addressable_type'=>Property::class,
            'addressable_id'=>Property::all()->random()->id,
//            'person_name' => fake()->name,
            'postal_code' => fake()->postcode,
            'municipality_id' => Municipality::all()->random()->id,
//            'property_id' => Property::all()->random()->id,
            'state_id' => State::all()->random()->id,
            'colony' => fake()->streetName,
            'street_name' => fake()->streetAddress,
//            'number_street' => fake()->streetName,
            'number_building' => fake()->buildingNumber,
            'iframe' => fake()->sentence,
//            'references' => fake()->text,
            ];
    }
}
