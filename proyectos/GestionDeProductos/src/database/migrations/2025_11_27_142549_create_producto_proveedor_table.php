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
        Schema::create('producto_proveedor', function (Blueprint $table) {
            $table->id();

            // ID del Producto
            $table->foreignId('producto_id')->constrained()->onDelete('cascade');

            // ID del Proveedor
           // Le decimos explícitamente: "Apunta a la tabla 'proveedores'"
            $table->foreignId('proveedor_id')->constrained('proveedores')->onDelete('cascade');

            // Opcional: timestamps si quieres saber cuándo se creó la relación
            // $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('producto_proveedor');
    }
};
