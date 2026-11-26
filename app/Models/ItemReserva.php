<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\Pivot;

/**
 * Clase asociación entre Reserva y Salida.
 */
#[Fillable(['reserva_id', 'salida_id', 'cantidadPersonas', 'precioUnitario'])]
class ItemReserva extends Pivot
{
    protected $table = 'items_reserva';

    public $incrementing = true;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'cantidadPersonas' => 'integer',
            'precioUnitario' => 'decimal:2',
        ];
    }

    /**
     * @return BelongsTo<Reserva, $this>
     */
    public function reserva(): BelongsTo
    {
        return $this->belongsTo(Reserva::class);
    }

    /**
     * @return BelongsTo<Salida, $this>
     */
    public function salida(): BelongsTo
    {
        return $this->belongsTo(Salida::class);
    }
}
