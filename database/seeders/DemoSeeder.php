<?php

namespace Database\Seeders;

use App\Models\Producto;
use App\Models\Categoria;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DemoSeeder extends Seeder
{

    public function run(): void
    {
        Categoria::factory()
        ->count(5)
        ->has(Producto::factory()->count(8))
        ->create();
    }
}
