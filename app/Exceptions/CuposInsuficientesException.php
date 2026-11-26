<?php

namespace App\Exceptions;

use App\Models\Salida;
use DomainException;
use Illuminate\Http\JsonResponse;

class CuposInsuficientesException extends DomainException
{
    public function __construct(public readonly Salida $salida, public readonly int $solicitados)
    {
        parent::__construct(
            "La salida {$salida->id} no tiene cupos suficientes (solicitados: {$solicitados})."
        );
    }

    /**
     * Laravel usa este método para convertir la excepción en respuesta HTTP,
     * así el controlador no necesita try/catch.
     */
    public function render(): JsonResponse
    {
        return response()->json([
            'message' => $this->getMessage(),
            'errors' => ['items' => [$this->getMessage()]],
        ], 422);
    }
}
