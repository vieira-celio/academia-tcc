<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Treino;
use App\Models\Exercicio;
use Illuminate\Support\Facades\Auth;

class TreinoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $treinos = Treino::with('exercicios')->get();
        //precisa buscar todos exercicios na view index, como era no metodo create...
        //pois create esta dentro de index agora...
        $exercicios = Exercicio::all();
        return view('treinos.index', compact('treinos', 'exercicios'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'nome' => 'required|string|max:255',
            'descricao' => 'nullable|string|max:400',
            'data_realizado' => 'required|date',
            'duracao_treino' => 'nullable|integer',
            'exercicios' => 'nullable|array',
            'exercicios.*.peso' => 'nullable|numeric',
            'exercicios.*.series' => 'nullable|integer',
            'exercicios.*.repeticoes' => 'nullable|integer',
            'exercicios.*.descricao' => 'nullable|string|max:255',
        ]);

        $data['user_id'] = Auth::id();

        $treino = Treino::create([
            'nome' => $data['nome'],
            'descricao' => $data['descricao'] ?? null,
            'data_realizado' => $data['data_realizado'],
            'duracao_treino' => $data['duracao_treino'] ?? null,
            'user_id' => $data['user_id'],
        ]);

        // montar attachData no formato [id => [pivotCols]]
        $attachData = [];
        foreach ($request->input('exercicios', []) as $exId => $vals) {
            // se não foi marcado/nenhum valor, pula
            $hasAny = isset($vals['peso']) || isset($vals['series']) || isset($vals['repeticoes']) || !empty($vals['descricao']);
            if (! $hasAny) continue;

            $attachData[$exId] = [
                'peso' => $vals['peso'] ?? null,
                'series' => $vals['series'] ?? null,
                'repeticoes' => $vals['repeticoes'] ?? null,
                'descricao' => $vals['descricao'] ?? null,
            ];
        }

        if (!empty($attachData)) {
            $treino->exercicios()->attach($attachData);
        }

        return redirect()->route('treinos.index')->with('success', 'Treino criado com sucesso.');
    }


    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Treino $treino)
    {
        $treino->load('exercicios'); // carrega dados do pivot
        $exercicios = Exercicio::all(); // <- aqui nasce o $exercicios
        return view('treinos.edit', compact('treino', 'exercicios'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Treino $treino)
    {
        $data = $request->validate([
            'nome' => 'required|string|max:255',
            'descricao' => 'nullable|string|max:400',
            'data_realizado' => 'required|date',
            'duracao_treino' => 'nullable|integer',
            'exercicios' => 'nullable|array',
            'exercicios.*.peso' => 'nullable|numeric',
            'exercicios.*.series' => 'nullable|integer',
            'exercicios.*.repeticoes' => 'nullable|integer',
            'exercicios.*.descricao' => 'nullable|string|max:255',
        ]);

        $treino->update([
            'nome' => $data['nome'],
            'descricao' => $data['descricao'] ?? null,
            'data_realizado' => $data['data_realizado'],
            'duracao_treino' => $data['duracao_treino'] ?? null,
        ]);

        $attachData = [];
        foreach ($request->input('exercicios', []) as $exId => $vals) {
            $hasAny = isset($vals['peso']) || isset($vals['series']) || isset($vals['repeticoes']) || !empty($vals['descricao']);
            if (! $hasAny) continue;

            $attachData[$exId] = [
                'peso' => $vals['peso'] ?? null,
                'series' => $vals['series'] ?? null,
                'repeticoes' => $vals['repeticoes'] ?? null,
                'descricao' => $vals['descricao'] ?? null,
            ];
        }

        // Substitui a associação antiga pelas novas (remove as que não vieram)
        $treino->exercicios()->sync($attachData);

        return redirect()->route('treinos.index')->with('success', 'Treino atualizado.');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Treino $treino)
    {
        $treino->delete();

        return redirect()->route('treinos.index')
            ->with('success', 'Treino excluído com sucesso.');
    }
}
