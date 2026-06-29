<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CuadroResource extends JsonResource
{
    // Este método define exactamente qué campos
    // se van a incluir en la respuesta JSON
    public function toArray(Request $request): array
    {
        return [

            'id'                   => $this->id,
            'nombre'               => $this->nombre,
            'monto_por_turno'      => $this->monto_por_turno,
            'total_participantes'  => $this->total_participantes,
            'numero_0'             => $this->numero_0,
            'fecha_inicio'         => $this->fecha_inicio->toDateString(),
            'frecuencia'           => $this->frecuencia,
            'estado'               => $this->estado,

            // En lugar de mandar solo el admin_id (un número frío),
            // mandamos un objeto con los datos del admin
            // Esto solo funciona si el controlador carga la relación con eager loading
            'admin'                => [
                'id'     => $this->admin->id,
                'name'   => $this->admin->name,
                'email'  => $this->admin->email,
            ],


            'creado_en'            => $this->created_at->toDateTimeString(),
            'actualizado_en'       => $this->updated_at->toDateTimeString(),
        ];
    }
}
