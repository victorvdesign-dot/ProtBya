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
        Schema::create('historicos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('protocolo_id')->constrained()->onDelete('cascade');
            $table->string('acao');
            $table->string('usuario');
            $table->string('usuario_email')->nullable();
            $table->dateTime('data');
            $table->text('descricao');
            $table->string('setor_origem')->nullable();
            $table->string('setor_destino')->nullable();
            $table->json('anexos')->nullable();
            $table->timestamps();
            
            // Índices
            $table->index('protocolo_id');
            $table->index('data');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('historicos');
    }
};