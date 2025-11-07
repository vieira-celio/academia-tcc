<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Treino extends Model
{
    protected $primaryKey = 'idTreino';
    protected $fillable = [
        'nome',
        'descricao',
        'data_realizado',
        'user_id',
        'duracao_treino',
    ];


    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function exercicios()
    {
        return $this->belongsToMany(Exercicio::class, 'exercicio_dos_treinos', 'treino_idTreino', 'exercicio_idExercicio')
            ->withPivot('peso', 'series', 'repeticoes', 'descricao')
            ->withTimestamps();
    }
}
