<?php

namespace Database\Seeders;

use App\Models\Rule;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;


class RuleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
      Rule::create([
          'name' => 'Renta'
      ]);
      Rule::create([
          'name' => 'Venta'
      ]);
      Rule::create([
          'name' => 'Ambos'
      ]);
    }
}
