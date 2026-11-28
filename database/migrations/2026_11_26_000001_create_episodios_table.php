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
        Schema::create('episodios', function (Blueprint $table) {
            $table->id();
            $table->foreignId('titulo_id')->constrained('titulos')->cascadeOnDelete();
            $table->unsignedTinyInteger('temporada');
            $table->unsignedSmallInteger('numero');
            $table->string('nome', 150);
            $table->unsignedSmallInteger('duracao_min');
            $table->string('miniatura_url');
            $table->string('video_url');
            $table->timestamps();

            $table->unique(['titulo_id', 'temporada', 'numero']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('episodios');
    }
};
