<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreReservaRequest;
use App\Services\ServicioReservas;
use Illuminate\Http\JsonResponse;

class ReservaController extends Controller
{
    /**
     * Registrar reserva: solo valida (StoreReservaRequest) y delega en ServicioReservas.
     */
    public function store(StoreReservaRequest $request, ServicioReservas $servicio): JsonResponse
    {
        $reserva = $servicio->reservar(
            $request->validated('cliente_id'),
            $request->validated('items'),
        );

        return response()->json($reserva, 201);
    }
}
