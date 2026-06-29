<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cuadros', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->decimal('monto_por_turno', 10, 2);
            $table->integer('total_participantes');
            $table->boolean('numero_0')->default(false);
            $table->date('fecha_inicio');
            $table->enum('frecuencia', ['semanal', 'quincenal', 'mensual']);
            $table->enum('estado', ['activo', 'pausado', 'finalizado'])->default('activo');
            $table->foreignId('admin_id')->constrained('users')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cuadros');
    }
};
