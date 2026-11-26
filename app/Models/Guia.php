<?php

namespace App\Models;

use Database\Factories\GuiaFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Navegabilidad Salida -> Guia: el guía NO conoce sus salidas,
 * por eso este modelo no define la relación inversa.
 */
#[Fillable(['nombre', 'telefono'])]
class Guia extends Model
{
    /** @use HasFactory<GuiaFactory> */
    use HasFactory;
}
