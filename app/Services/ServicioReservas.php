<?php

namespace App\Services;

use App\Exceptions\CuposInsuficientesException;
use App\Models\Reserva;
use App\Models\Salida;
use Illuminate\Support\Facades\DB;

/**
 * Clase de control del caso de uso "Registrar reserva".
 */
class ServicioReservas
{
    /**
     * Registra una reserva con sus ítems, descuenta los cupos de cada salida
     * y calcula el total.
     *
     * Reglas:
     *  - Se guarda el precio por persona VIGENTE del tour en cada ítem (precioUnitario).
     *  - Si alguna salida no tiene cupos suficientes, no se registra nada (transacción).
     *  - Concurrencia: dos clientes pueden pedir los últimos cupos a la vez. Por eso
     *    las salidas se bloquean (lockForUpdate) y el descuento es un UPDATE
     *    condicional (cuposDisponibles >= cantidad), que es atómico en la base de datos:
     *    solo uno de los dos lo logra y el otro recibe la excepción.
     *
     * @param  array<int, array{salida_id: int, cantidad_personas: int}>  $items
     *
     * @throws CuposInsuficientesException
     */
    public function reservar(int $clienteId, array $items): Reserva
    {
        return DB::transaction(function () use ($clienteId, $items) {
            // Orden fijo por id para evitar interbloqueos entre transacciones concurrentes.
            $items = collect($items)->sortBy('salida_id')->values();

            $salidas = Salida::with('tour')
                ->whereIn('id', $items->pluck('salida_id'))
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $reserva = Reserva::create([
                'cliente_id' => $clienteId,
                'fecha' => now()->toDateString(),
                'total' => 0,
            ]);

            $total = 0.0;

            foreach ($items as $item) {
                $salida = $salidas[$item['salida_id']];
                $cantidad = (int) $item['cantidad_personas'];

                $descontadas = Salida::whereKey($salida->id)
                    ->where('cuposDisponibles', '>=', $cantidad)
                    ->decrement('cuposDisponibles', $cantidad);

                if ($descontadas === 0) {
                    // Se lanza dentro de la transacción: se revierte todo lo anterior.
                    throw new CuposInsuficientesException($salida, $cantidad);
                }

                $precioUnitario = (float) $salida->tour->precioPorPersona;

                $reserva->salidas()->attach($salida->id, [
                    'cantidadPersonas' => $cantidad,
                    'precioUnitario' => $precioUnitario,
                ]);

                $total += $cantidad * $precioUnitario;
            }

            $reserva->update(['total' => round($total, 2)]);

            return $reserva->load('cliente', 'salidas.tour');
        });
    }
}
