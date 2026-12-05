<?php

declare(strict_types=1);

namespace App\Http\Requests\Reservas;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ConsultarDisponibilidadRequest extends FormRequest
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
            'servicio_ids' => ['required', 'array', 'min:1'],
            'servicio_ids.*' => [
                'required',
                'integer',
                Rule::exists('servicios', 'id')->where('activo', true),
            ],
            'barbero_id' => [
                'nullable',
                'integer',
                Rule::exists('barberos', 'id')->where('activo', true),
            ],
            'fecha' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'servicio_ids.required' => 'Selecciona al menos un servicio.',
            'servicio_ids.array' => 'La seleccion de servicios no es valida.',
            'servicio_ids.min' => 'Selecciona al menos un servicio.',
            'servicio_ids.*.integer' => 'Uno de los servicios seleccionados no es valido.',
            'servicio_ids.*.exists' => 'Uno de los servicios seleccionados no esta disponible.',
            'barbero_id.integer' => 'El barbero seleccionado no es valido.',
            'barbero_id.exists' => 'El barbero seleccionado no esta disponible.',
            'fecha.required' => 'Selecciona una fecha.',
            'fecha.date_format' => 'La fecha seleccionada no es valida.',
            'fecha.after_or_equal' => 'Selecciona una fecha igual o posterior a hoy.',
        ];
    }
}
