<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {

        Category::create([
            'name' => 'Residencial'
        ]);
        Category::create([
            'name' => 'Comercial'
        ]);
        Category::create([
            'name' => 'Terreno'
        ]);
        Category::create([
            'name' => 'Rancho o finca'
        ]);
        Category::create([
            'name' => 'Departamento'
        ]);

    }
}
