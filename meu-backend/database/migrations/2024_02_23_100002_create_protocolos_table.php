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
        Schema::create('protocolos', function (Blueprint $table) {
            $table->id();
            $table->string('numero_oficio')->unique();
            $table->foreignId('tipo_processo_id')->constrained('tipos_processo');
            $table->string('tipo_principal');
            $table->string('sub_tipo');
            $table->string('descricao');
            $table->decimal('valor', 15, 2)->nullable();
            $table->date('data_protocolo');
            $table->enum('status', ['No Prazo', 'Pendente', 'Atrasado', 'Concluído'])->default('No Prazo');
            $table->text('detalhes')->nullable();
            $table->text('observacoes')->nullable();
            $table->foreignId('responsavel_id')->constrained('usuarios');
            $table->foreignId('setor_atual_id')->constrained('setores');
            $table->json('campos_dinamicos')->nullable();
            $table->date('prazo')->nullable();
            $table->date('data_conclusao')->nullable();
            $table->timestamps();
            
            // Índices para melhor performance
            $table->index('numero_oficio');
            $table->index('status');
            $table->index('data_protocolo');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('protocolos');
    }
};