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
        Schema::create('resenas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('cita_id')->constrained()->onDelete('cascade');
            $table->integer('calificacion'); // 1-5 estrellas
            $table->text('comentario')->nullable();
            $table->boolean('visible')->default(true); // Admin puede ocultar reseñas
            $table->timestamps();
            
            // Un usuario solo puede dejar una reseña por cita
            $table->unique(['user_id', 'cita_id']);
            
            // Índices para búsquedas
            $table->index('calificacion');
            $table->index('visible');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('resenas');
    }
};