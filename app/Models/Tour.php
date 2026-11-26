<?php

namespace App\Models;

use Database\Factories\TourFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['nombre', 'precioPorPersona', 'duracionHoras'])]
class Tour extends Model
{
    /** @use HasFactory<TourFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'precioPorPersona' => 'decimal:2',
            'duracionHoras' => 'integer',
        ];
    }

    /**
     * Salidas del tour (0..*). Composición: se eliminan junto con el tour
     * (cascadeOnDelete en la migración de salidas).
     *
     * @return HasMany<Salida, $this>
     */
    public function salidas(): HasMany
    {
        return $this->hasMany(Salida::class);
    }
}
