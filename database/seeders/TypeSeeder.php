<?php

namespace Database\Seeders;

use App\Models\Type;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
      Type::create([
          'name' => 'Renta'
      ]);
      Type::create([
          'name' => 'Venta'
      ]);
      Type::create([
          'name' => 'Ambos'
      ]);
    }
}
