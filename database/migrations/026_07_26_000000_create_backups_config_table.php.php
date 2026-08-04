<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('backups_config', function (Blueprint $table) {
            $table->id();
            $table->string('path');
            $table->enum('frequency', ['daily','weekly','monthly']);
            $table->time('time');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('backups_config');
    }
};
