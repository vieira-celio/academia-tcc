<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Validator;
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
        ]);

        $exercicios = $request->input('exercicios', []);
        $temExercicioValidado = false;
        // montar attachData no formato [id => [pivotCols]]
        $attachData = [];

        foreach ($exercicios as $exId => $vals) {
            // se não foi marcado/nenhum valor, pula
            $validado = isset($vals['peso']) || isset($vals['series']) || isset($vals['repeticoes']) || !empty($vals['descricao']);

            if ($validado) { // Valida os campos obrigatórios apenas se foi preenchido
                $validator = Validator::make($vals, [
                    'series' => 'required|integer',
                    'repeticoes' => 'required|integer',
                    'peso' => 'nullable|numeric',
                    'descricao' => 'nullable|string|max:255',
                ]);

                if ($validator->fails()) {
                    return back()->withErrors($validator)->withInput();
                }

                $attachData[$exId] = [
                    'peso' => $vals['peso'] ?? null,
                    'series' => $vals['series'],
                    'repeticoes' => $vals['repeticoes'],
                    'descricao' => $vals['descricao'] ?? null,
                ];
                //se chegou ate aqui entao algum exercicio do attachData com series e repetiçoes foi selecionado
                $temExercicioValidado = true;
            }
        }

        if (!$temExercicioValidado) {
            return back()->withErrors(['exercicio_nao_selecionado' => 'Selecione pelo menos um exercício com séries e repetições obrigatórias.'])->withInput();
        }

        $data['user_id'] = Auth::id();

        $treino = Treino::create([
            'nome' => $data['nome'],
            'descricao' => $data['descricao'] ?? null,
            'data_realizado' => $data['data_realizado'],
            'duracao_treino' => $data['duracao_treino'] ?? null,
            'user_id' => $data['user_id'],
        ]);

        $treino->exercicios()->attach($attachData);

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
        ]);

        $exercicios = $request->input('exercicios', []);
        $temExercicioValidado = false;
        // montar attachData no formato [id => [pivotCols]]
        $attachData = [];

        foreach ($exercicios as $exId => $vals) {
            // se não foi marcado/nenhum valor, pula
            $validado = isset($vals['peso']) || isset($vals['series']) || isset($vals['repeticoes']) || !empty($vals['descricao']);

            if ($validado) { // Valida os campos obrigatórios apenas se foi preenchido
                $validator = Validator::make($vals, [
                    'series' => 'required|integer',
                    'repeticoes' => 'required|integer',
                    'peso' => 'nullable|numeric',
                    'descricao' => 'nullable|string|max:255',
                ]);

                if ($validator->fails()) {
                    return back()->withErrors($validator)->withInput();
                }

                $attachData[$exId] = [
                    'peso' => $vals['peso'] ?? null,
                    'series' => $vals['series'],
                    'repeticoes' => $vals['repeticoes'],
                    'descricao' => $vals['descricao'] ?? null,
                ];
                //se chegou ate aqui entao algum exercicio do attachData com series e repetiçoes foi selecionado
                $temExercicioValidado = true;
            }
        }

        if (!$temExercicioValidado) {
            return back()->withErrors(['exercicio_nao_selecionado' => 'Selecione pelo menos um exercício com séries e repetições obrigatórias.'])->withInput();
        }

        $data['user_id'] = Auth::id();

        $treino->update([
            'nome' => $data['nome'],
            'descricao' => $data['descricao'] ?? null,
            'data_realizado' => $data['data_realizado'],
            'duracao_treino' => $data['duracao_treino'] ?? null,
            'user_id' => $data['user_id'],
        ]);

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
