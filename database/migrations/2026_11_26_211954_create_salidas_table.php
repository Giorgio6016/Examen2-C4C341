<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('salidas', function (Blueprint $table) {
            $table->id();
            // Composición: la salida no existe sin su tour (1); si se borra el tour, se borran sus salidas.
            $table->foreignId('tour_id')->constrained('tours')->cascadeOnDelete();
            // 0..1 guía: opcional; si se borra el guía la salida queda sin guía.
            $table->foreignId('guia_id')->nullable()->constrained('guias')->nullOnDelete();
            $table->date('fecha');
            $table->unsignedInteger('cuposDisponibles');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('salidas');
    }
};
