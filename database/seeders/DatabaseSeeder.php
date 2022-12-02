<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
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
            RuleSeeder::class,
            StateSeeder::class,
            MunicipalitySeeder::class

        ]);
//        \App\Models\User::factory(10)->create();
//        \App\Models\Contact::factory(10)->create();
//        \App\Models\Property::factory(10)->create();
//        \App\Models\PropertyDetail::factory(10)->create();
//        \App\Models\Booking::factory(10)->create();
//        \App\Models\Address::factory(10)->create();
//        \App\Models\PropertyRule::factory(10)->create();

        // \App\Models\User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
    }
}
