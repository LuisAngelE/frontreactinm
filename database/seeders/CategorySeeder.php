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
            'name' => 'Casa'
        ]);
        Category::create([
            'name' => 'Departamento'
        ]);
        Category::create([
            'name' => 'Bodega'
        ]);
        Category::create([
            'name' => 'Local Comercial'
        ]);
        Category::create([
            'name' => 'Terreno/Lote'
        ]);
        Category::create([
            'name' => 'Nave'
        ]);

    }
}
