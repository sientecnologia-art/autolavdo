<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('clientes', function (Blueprint $table) {
            $table->id(); // clave primaria estándar
            $table->string('nombre', 255)->nullable();
            $table->string('placas', 50)->unique(); // sigue siendo único para búsquedas
            $table->string('marca', 100);
            $table->string('modelo', 100);
            $table->string('telefono', 20)->nullable();
            $table->string('correo', 255)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('clientes');
    }
};
