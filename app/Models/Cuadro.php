<?php

namespace App\Models;
use Illuminate\Database\Eloquent\SoftDeletes;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Cuadro extends Model


{
    use HasFactory , SoftDeletes;


protected $table = 'cuadros';



    protected $fillable = [
        'nombre',
        'monto_por_turno',
        'total_participantes',
        'numero_0',
        'fecha_inicio',
        'frecuencia',
        'estado',
        'admin_id',
    ];

     protected $casts = [
        'numero_0'           => 'boolean',
        'monto_por_turno'    => 'decimal:2',
        'fecha_inicio'       => 'date',
        'total_participantes'=> 'integer',
    ];

    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }
}
