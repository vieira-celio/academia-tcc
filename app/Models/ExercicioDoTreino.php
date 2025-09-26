<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExercicioDoTreino extends Model
{
    protected $table = 'exercicio_dos_treinos';

    protected $fillable = [
        'treino_idTreino',
        'exercicio_idExercicio',
        'peso',
        'series',
        'repeticoes',
        'descricao',
    ];

    public function treino()
    {
        return $this->belongsTo(Treino::class, 'treino_idTreino');
    }

    public function exercicio()
    {
        return $this->belongsTo(Exercicio::class, 'exercicio_idExercicio');
    }
}
