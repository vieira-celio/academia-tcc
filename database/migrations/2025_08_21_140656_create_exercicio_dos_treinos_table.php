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
        Schema::create('exercicio_dos_treinos', function (Blueprint $table) {
            $table->id();
            $table->float('peso')->nullable();
            $table->integer('series');
            $table->integer('repeticoes');
            $table->string('descricao', 255)->nullable();

            $table->unsignedBigInteger('treino_idTreino');
            $table->unsignedBigInteger('exercicio_idExercicio');

            $table->foreign('treino_idTreino')->references('idTreino')->on('treinos')->onDelete('cascade');
            $table->foreign('exercicio_idExercicio')->references('idExercicio')->on('exercicios')->onDelete('cascade');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('exercicio_dos_treinos');
    }
};
