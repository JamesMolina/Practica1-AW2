<?php

namespace Database\Factories\Api;

use App\Models\Producto;
use App\Models\Categoria;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Api\Producto>
 */
class ProductoFactory extends Factory
{
    protected $model = Producto::class;
    public function definition(): array
    {
        return [
            'categoria_id' => Categoria::factory(),
            'nombre' => $this->faker->unique()->words(3, true),
            'sku' => strtoupper($this->faker->unique()->bothify('SKU-#####')),
            'precio' => $this->faker->randomFloat(2, 1, 500),
            'stock' => $this->faker->numberBetween(0, 200),
            'activo' => $this->faker->boolean(90),
        ];
    }
}
