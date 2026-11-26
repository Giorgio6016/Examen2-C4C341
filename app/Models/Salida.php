<?php

namespace App\Models;

use Database\Factories\SalidaFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Navegabilidad Reserva -> Salida: la salida NO conoce sus reservas,
 * por eso este modelo no define relación hacia Reserva ni ItemReserva.
 */
#[Fillable(['tour_id', 'guia_id', 'fecha', 'cuposDisponibles'])]
class Salida extends Model
{
    /** @use HasFactory<SalidaFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'fecha' => 'date',
            'cuposDisponibles' => 'integer',
        ];
    }

    /**
     * Tour al que pertenece (exactamente 1, composición).
     *
     * @return BelongsTo<Tour, $this>
     */
    public function tour(): BelongsTo
    {
        return $this->belongsTo(Tour::class);
    }

    /**
     * Guía asignado (0..1).
     *
     * @return BelongsTo<Guia, $this>
     */
    public function guia(): BelongsTo
    {
        return $this->belongsTo(Guia::class);
    }
}
