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
        Schema::create('comentario_estados', function (Blueprint $table) {
            $table->id();

            $table->foreignId('postulacion_id')
                  ->constrained('postulaciones')
                  ->onDelete('cascade');

            $table->string('estado_anterior')->nullable();

            $table->string('estado_nuevo');

            $table->text('comentario');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('comentario_estados');
    }
};