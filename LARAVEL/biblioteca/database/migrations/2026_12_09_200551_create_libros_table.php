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
        Schema::create('libros', function (Blueprint $table) {
            $table->id();
            $table->string('isbn', 13)->unique();
            $table->string('titulo');
            $table->text('sinopsis')->nullable();
            $table->unsignedSmallInteger('anio_publicacion')->nullable();
            $table->unsignedInteger('paginas')->nullable();
            $table->decimal('precio', total: 8, places: 2)->default(0);
            $table->string('idioma', 2)->default('es')->comment('código ISO 639-1');
            $table->boolean('disponible')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('libros');
    }
};
