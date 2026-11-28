<?php

use App\Enums\TipoTitulo;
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
        Schema::create('titulos', function (Blueprint $table) {
            $table->id();
            $table->string('nome', 150);
            $table->enum('tipo', array_column(TipoTitulo::cases(), 'value'));
            $table->text('sinopse');
            $table->unsignedSmallInteger('ano');
            $table->string('classificacao', 2);
            $table->string('capa_url');
            $table->string('banner_url')->nullable();
            $table->boolean('destaque')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('titulos');
    }
};
