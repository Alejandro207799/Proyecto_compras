<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('facturas', function (Blueprint $table) {
            $table->id();
            $table->date('fecha');
            $table->decimal('total', 10, 2);
            $table->unsignedBigInteger('proveedor_id'); // ← cambiado de cliente_id
            $table->foreign('proveedor_id')->references('id')->on('proveedores'); // ← cambiado
            $table->string('tipopago');
            $table->decimal('saldopendiente', 10, 2)->nullable();
            $table->string('estado');
            $table->string('registradopor');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('facturas'); // ← corregido
    }
};