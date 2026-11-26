<?php

use App\Models\Cliente;
use App\Models\Reserva;
use App\Models\Salida;
use App\Models\Tour;
use App\Services\ServicioReservas;

mutates(ServicioReservas::class);

// ---------------------------------------------------------------
// Datos de prueba
// ---------------------------------------------------------------

function salidaDe(string $tour, float $precio, int $cupos): Salida
{
    $tour = Tour::factory()->create([
        'nombre' => $tour,
        'precioPorPersona' => $precio,
        'duracionHoras' => 3,
    ]);

    return Salida::factory()->create([
        'tour_id' => $tour->id,
        'fecha' => '2026-12-15',
        'cuposDisponibles' => $cupos,
    ]);
}

// ---------------------------------------------------------------
// Pruebas contra el endpoint POST /reservas
// ---------------------------------------------------------------

test('una reserva válida con dos salidas se registra y descuenta los cupos', function () {
    $cliente = Cliente::factory()->create();
    $canopy = salidaDe('Canopy', 45.00, 10);
    $termales = salidaDe('Aguas termales', 30.00, 8);

    $respuesta = $this->postJson('/reservas', [
        'cliente_id' => $cliente->id,
        'items' => [
            ['salida_id' => $canopy->id, 'cantidad_personas' => 3],
            ['salida_id' => $termales->id, 'cantidad_personas' => 2],
        ],
    ]);

    $respuesta->assertCreated();

    // Se registró una reserva del cliente con el total correcto: 3*45 + 2*30 = 195
    $this->assertDatabaseCount('reservas', 1);
    $reserva = Reserva::first();
    expect($reserva->cliente_id)->toBe($cliente->id)
        ->and((float) $reserva->total)->toBe(195.0);

    // Dos ítems, cada uno con el precio por persona vigente del tour
    $this->assertDatabaseCount('items_reserva', 2);
    $this->assertDatabaseHas('items_reserva', [
        'reserva_id' => $reserva->id,
        'salida_id' => $canopy->id,
        'cantidadPersonas' => 3,
        'precioUnitario' => 45.00,
    ]);
    $this->assertDatabaseHas('items_reserva', [
        'reserva_id' => $reserva->id,
        'salida_id' => $termales->id,
        'cantidadPersonas' => 2,
        'precioUnitario' => 30.00,
    ]);

    // Se descontaron los cupos de ambas salidas
    expect($canopy->fresh()->cuposDisponibles)->toBe(7)
        ->and($termales->fresh()->cuposDisponibles)->toBe(6);
});

test('si la segunda salida no tiene cupos no queda ningún registro y los cupos de la primera no cambian', function () {
    $cliente = Cliente::factory()->create();
    $canopy = salidaDe('Canopy', 45.00, 10);
    $termales = salidaDe('Aguas termales', 30.00, 1);

    $respuesta = $this->postJson('/reservas', [
        'cliente_id' => $cliente->id,
        'items' => [
            ['salida_id' => $canopy->id, 'cantidad_personas' => 3],
            ['salida_id' => $termales->id, 'cantidad_personas' => 2],
        ],
    ]);

    $respuesta->assertUnprocessable();

    // No queda ningún registro
    $this->assertDatabaseCount('reservas', 0);
    $this->assertDatabaseCount('items_reserva', 0);

    // Los cupos de ambas salidas quedan como estaban
    expect($canopy->fresh()->cuposDisponibles)->toBe(10)
        ->and($termales->fresh()->cuposDisponibles)->toBe(1);
});
