<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreReservaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'cliente_id' => ['required', 'integer', 'exists:clientes,id'],
            'items' => ['required', 'array', 'min:1'], // 1..* salidas
            'items.*.salida_id' => ['required', 'integer', 'distinct', 'exists:salidas,id'],
            'items.*.cantidad_personas' => ['required', 'integer', 'min:1'],
        ];
    }
}
