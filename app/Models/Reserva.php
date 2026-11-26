<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['cliente_id', 'fecha', 'total'])]
class Reserva extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'fecha' => 'date',
            'total' => 'decimal:2',
        ];
    }

    /**
     * @return BelongsTo<Cliente, $this>
     */
    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class);
    }

    /**
     * @return BelongsToMany<Salida, $this>
     */
    public function salidas(): BelongsToMany
    {
        return $this->belongsToMany(Salida::class, 'items_reserva')
            ->using(ItemReserva::class)
            ->withPivot('id', 'cantidadPersonas', 'precioUnitario')
            ->withTimestamps();
    }

    /**
     * @return HasMany<ItemReserva, $this>
     */
    public function items(): HasMany
    {
        return $this->hasMany(ItemReserva::class);
    }
}
