<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Exercicio extends Model
{
    protected $primaryKey = 'idExercicio'; //adicionar a escrita correta da primarykey...
    //o laravel espera id, mas é exercicioId
    protected $fillable = [
        'user_id',
        'nome',
        'descricao',
        'imagem',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function treinos()
    {
        return $this->belongsToMany(Treino::class, 'exercicio_dos_treinos', 'exercicio_idExercicio', 'treino_idTreino')
            ->withPivot('peso', 'series', 'repeticoes', 'descricao')
            ->withTimestamps();
    }
}
