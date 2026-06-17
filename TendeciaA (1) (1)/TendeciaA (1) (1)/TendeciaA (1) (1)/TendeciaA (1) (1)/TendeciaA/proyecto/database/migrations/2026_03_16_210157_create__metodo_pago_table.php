<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('metodopagos', function (Blueprint $table) {
            $table->id();
            $table->string('nombre'); // ← cambiado de nombreMetodo
            $table->text('descripcion')->nullable(); // ← cambiado de descripcionMetodo
            $table->string('estado'); // ← agregadas comillas
            $table->string('registradopor'); // ← agregadas comillas
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('metodopagos'); // ← corregido
    }
};