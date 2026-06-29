<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCuadroRequest extends FormRequest
{

    public function authorize(): bool
    {
        return true;
    }
    public function rules(): array
    {
        return [

            'nombre'              => 'required|string|max:255|unique:cuadros,nombre',
            'monto_por_turno'     => 'required|numeric|min:1',
            'total_participantes' => 'required|integer|min:2',
            'numero_0'            => 'nullable|boolean',
            'fecha_inicio'        => 'required|date|date_format:Y-m-d|after_or_equal:today',
            'frecuencia'          => 'required|in:semanal,quincenal,mensual',
        ];
    }


    public function messages(): array
    {
        return [
            'nombre.required'              => 'El nombre del cuadro es obligatorio.',
            'nombre.max'                   => 'El nombre no puede superar 255 caracteres.',
            'nombre.unique'                => 'El nombre del cuadro ya está en uso.',

            'monto_por_turno.required'     => 'El monto por turno es obligatorio.',
            'monto_por_turno.numeric'      => 'El monto debe ser un número válido.',
            'monto_por_turno.min'          => 'El monto debe ser mayor a 0.',

            'total_participantes.required' => 'El total de participantes es obligatorio.',
            'total_participantes.integer'  => 'El total de participantes debe ser un número entero.',
            'total_participantes.min'      => 'Debe haber al menos 2 participantes.',

            'fecha_inicio.required'        => 'La fecha de inicio es obligatoria.',
            'fecha_inicio.date'            => 'La fecha de inicio no es válida.',
            'fecha_inicio.date_format'     => 'La fecha debe tener el formato YYYY-MM-DD.',
            'fecha_inicio.after_or_equal'  => 'La fecha de inicio no puede ser en el pasado.',

            'frecuencia.required'          => 'La frecuencia es obligatoria.',
            'frecuencia.in'                => 'La frecuencia debe ser: semanal, quincenal o mensual.',
        ];
    }
}
