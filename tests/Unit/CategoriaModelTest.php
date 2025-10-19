<?php

use App\Models\Categoria;
use App\Models\Producto;

beforeEach(function () {
    // nothing global yet
});

it('obtiene todos los productos de una categoria', function () {
    $categoria = Categoria::factory()
        ->has(Producto::factory()->count(4))
        ->create();

    $productos = $categoria->productos;

    expect($productos)->toHaveCount(4);
    foreach ($productos as $producto) {
        expect($producto)->toBeInstanceOf(Producto::class);
        expect($producto->categoria_id)->toBe($categoria->id);
    }
});

