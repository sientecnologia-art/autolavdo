<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
  public function up(): void
{
    Schema::create('cortes_caja', function (Blueprint $table) {
        $table->id();
        $table->date('fecha');
        $table->foreignId('usuario_id')->constrained('users');
        $table->decimal('total_ingresos', 10, 2);
        $table->integer('total_servicios');
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cortes_caja');
    }
};
