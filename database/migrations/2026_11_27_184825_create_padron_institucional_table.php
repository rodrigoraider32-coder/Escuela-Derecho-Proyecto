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
        Schema::create('padron_institucional', function (Blueprint $table) {
            $table->id();
            $table->string('matricula', 15)->unique();
            $table->string('curp', 18)->unique();
            $table->string('nombre_completo');
            $table->string('correo_institucional')->unique();
            $table->foreignId('carrera_id')->nullable()->constrained('carreras')->nullOnDelete();
            $table->boolean('cuenta_activada')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('padron_institucional');
    }
};
