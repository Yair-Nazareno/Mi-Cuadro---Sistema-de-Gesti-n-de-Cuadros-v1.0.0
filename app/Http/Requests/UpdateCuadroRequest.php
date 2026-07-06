<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateCuadroRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
         $cuadroId = $this->route('id');
        return [

            'nombre' => "sometimes|string|max:255|unique:cuadros,nombre,{$cuadroId}",

            'monto_por_turno'     => 'sometimes|numeric|min:1',
            'total_participantes' => 'sometimes|integer|min:2',
            'numero_0'            => 'sometimes|boolean',
            'fecha_inicio'        => 'sometimes|date|date_format:Y-m-d|after_or_equal:today',
            'frecuencia'          => 'sometimes|in:semanal,quincenal,mensual',
        ];
    }

    public function messages(): array
    {
        return [
            'nombre.string'    => 'El nombre debe ser un texto válido.',
            'nombre.max'       => 'El nombre no puede superar 255 caracteres.',
            'nombre.unique'    => 'Ya existe otro cuadro con ese nombre.',

            'monto_por_turno.numeric' => 'El monto debe ser un número válido.',
            'monto_por_turno.min'     => 'El monto debe ser mayor a 0.',

            'total_participantes.integer' => 'El total de participantes debe ser un número entero.',
            'total_participantes.min'     => 'Debe haber al menos 2 participantes.',

            'fecha_inicio.date'           => 'La fecha de inicio no es válida.',
            'fecha_inicio.date_format'    => 'La fecha debe tener el formato YYYY-MM-DD.',
            'fecha_inicio.after_or_equal' => 'La fecha de inicio no puede ser en el pasado.',

            'frecuencia.in' => 'La frecuencia debe ser: semanal, quincenal o mensual.',
        ];

    }
}
