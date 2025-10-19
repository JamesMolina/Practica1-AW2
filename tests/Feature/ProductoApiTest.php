<?php

use App\Models\Producto;
use App\Models\Categoria;

beforeEach(function () {
    // Crear una categoría base para las pruebas
    $this->categoria = Categoria::factory()->create();
});

it('puede crear un producto via API', function () {
    $payload = [
        'nombre' => 'Producto de prueba',
        'precio' => 19.99,
        'stock' => 10,
        'categoria_id' => $this->categoria->id,
        'sku' => 'TEST-SKU-001',
        'activo' => true,
    ];

    $response = $this->postJson('/api/product/save', $payload);

    $response->assertStatus(201)
        ->assertJsonFragment(['nombre' => 'Producto de prueba', 'sku' => 'TEST-SKU-001']);

    $this->assertDatabaseHas('productos', ['sku' => 'TEST-SKU-001']);
});

it('puede consultar todos los productos via API', function () {
    // Crear varios productos
    Producto::factory()->count(3)->for($this->categoria)->create();

    $response = $this->getJson('/api/product/getAll');

    $response->assertStatus(200)
        ->assertJsonCount(3);
});

it('puede eliminar un producto via API', function () {
    $producto = Producto::factory()->for($this->categoria)->create();

    $response = $this->deleteJson('/api/product/delete/' . $producto->id);

    $response->assertStatus(200)
        ->assertJsonFragment(['message' => 'Producto eliminado']);

    $this->assertDatabaseMissing('productos', ['id' => $producto->id]);
});

