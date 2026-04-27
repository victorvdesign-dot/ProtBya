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
        Schema::create('anexos', function (Blueprint $table) {
            $table->id();
            $table->morphs('anexavel'); // Cria anexavel_id e anexavel_type
            $table->string('nome_original');
            $table->string('caminho');
            $table->string('tipo');
            $table->integer('tamanho');
            $table->string('extensao', 10);
            $table->foreignId('uploaded_by')->constrained('usuarios');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('anexos');
    }
};