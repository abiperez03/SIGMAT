<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('configuraciones', function (Blueprint $table) {
            $table->id();
            $table->json('dias_laborales')->nullable(); // ["Lunes", "Martes", ...]
            $table->string('hora_inicio', 5)->default('08:00');
            $table->string('hora_fin', 5)->default('18:00');
            $table->integer('limite_normal')->default(48); // horas
            $table->integer('limite_urgente')->default(4); // horas
            $table->boolean('activar_correo')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('configuraciones');
    }
};
