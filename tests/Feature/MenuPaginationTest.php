<?php

use App\Models\Categoria;
use App\Models\Producto;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;

uses(LazilyRefreshDatabase::class);

function crearProductosDeMenu(int $cantidad): Categoria
{
    $categoria = Categoria::factory()->create(['nombre' => 'Cafés']);

    foreach (range(1, $cantidad) as $numero) {
        Producto::factory()->create([
            'categoria_id' => $categoria->id,
            'nombre' => "Producto {$numero}",
        ]);
    }

    return $categoria;
}

it('muestra 6 productos por página en el menú', function () {
    crearProductosDeMenu(7);

    $this->get(route('menu.index'))
        ->assertOk()
        ->assertSee('Producto 1')
        ->assertSee('Producto 6')
        ->assertDontSee('Producto 7')
        ->assertSee('page=2', false);

    $this->get(route('menu.index', ['page' => 2]))
        ->assertOk()
        ->assertSee('Producto 7')
        ->assertDontSee('Producto 1');
});

it('mantiene el buscador y la categoría en los enlaces de paginación', function () {
    $categoria = crearProductosDeMenu(7);

    $this->get(route('menu.index', ['buscar' => 'Producto', 'categoria' => $categoria->id]))
        ->assertOk()
        ->assertSee('buscar=Producto', false)
        ->assertSee("categoria={$categoria->id}", false);
});
