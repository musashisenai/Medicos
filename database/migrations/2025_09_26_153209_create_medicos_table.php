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
        Schema::create('medicos', function (Blueprint $table) {
            $table->id();
            $table->string('nome_completo', 255);
            $table->string('especialidade', 255);
            $table->string('crm', 255);
            $table->date('data_nascimento', 255);
            $table->string('cpf', 255);
            $table->string('email', 255);
            $table->string('telefone', 255);
            $table->string('horarios_disponiveis', 255);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('medicos');
    }
};
