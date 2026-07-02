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
        Schema::create('revisiones', function (Blueprint $table) {
            $table->id('codigo');
            $table->string('filtro', 50);
            $table->string('aceite', 50);
            $table->string('frenos', 50);

            $table->string('coche_matricula', 20);
            $table->timestamps();

             $table->foreign('coche_matricula')->references('matricula')->on('coches')->onDelete('cascade');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('revisiones');
    }
};
