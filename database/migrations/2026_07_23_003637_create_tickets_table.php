<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tickets', function (Blueprint $table) {
            $table->id(); // clave primaria estándar

            // Relación con clientes
            $table->foreignId('cliente_id')
                  ->constrained('clientes')
                  ->onDelete('cascade'); // si eliminas cliente, se borran sus tickets

            // Relación con paquetes
            $table->foreignId('paquete_id')
                  ->constrained('paquetes')
                  ->onDelete('restrict'); // no se pueden borrar paquetes si tienen tickets

            $table->dateTime('fecha_hora'); // fecha y hora del servicio
            $table->string('estado', 50)->default('activo'); // estado del ticket

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};
