<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('user_profiles', function (Blueprint $table) {
            $table->id();

            // RELACIÓN 1:1 -> Un perfil pertenece a un usuario
            // 'constrained' asegura que el usuario exista. 
            // 'onDelete cascade' borra el perfil si borras al usuario.
            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            // TUS DATOS EXTRA
            $table->string('telefono')->nullable();
            $table->string('direccion')->nullable();
            $table->string('ciudad')->nullable();
            $table->text('bio')->nullable(); // Texto largo

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_profiles');
    }
};
