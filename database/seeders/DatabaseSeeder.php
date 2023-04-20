<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Address;
use App\Models\Property;
use App\Models\PropertyDetail;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $this->call([
            CategorySeeder::class,
            ServiceSeeder::class,
            StateSeeder::class,
            MunicipalitySeeder::class,
            ServiceSeeder::class,
            RoleSeeder::class,

        ]);
        \App\Models\User::factory(10)->create();
//        \App\Models\Contact::factory(10)->create();
       $properties = \App\Models\Property::factory(1)->create();

       foreach ($properties as $property){
           $propertyDetail = PropertyDetail::factory()->create();
           $address = Address::factory()->create();
           $property->details()->save($propertyDetail);
           $property->address()->save($address);

       }
//        \App\Models\Booking::factory(10)->create();
//
//        \App\Models\PropertyRule::factory(10)->create();

         \App\Models\User::factory()->create([
             'name' => 'Test User',
             'email' => 'test@example.com',
         ]);
    }
}
