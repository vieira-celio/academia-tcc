<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // <-- precisa adicionar isto, pra importar o id do usuario
use App\Models\Exercicio;

class ExercicioController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $exercicios = Exercicio::all();
        return view('exercicios.index', compact('exercicios'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('exercicios.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nome' => 'required|string|max:255',
            'descricao' => 'nullable|string|max:400',
            'imagem' => 'nullable|url|max:255'
        ]);

        // Adiciona o id do usuário logado
        $validatedData['user_id'] = Auth::id();

        Exercicio::create($validatedData);

        return redirect()->route('exercicios.create')
        ->with('success', 'Exercício cadastrado com sucesso.');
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
    public function edit(Exercicio $exercicio)
    {
        return view('exercicios.edit', compact('exercicio'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Exercicio $exercicio)
    {
        $request->validate([
            'nome' => 'required|string|max:255',
            'descricao' => 'nullable|string|max:400',
            'imagem' => 'nullable|url|max:255'
        ]);

        $exercicio->update($request->all());

        return redirect()->route('exercicios.index')
        ->with('success', 'Exercício atualizado com sucesso.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Exercicio $exercicio)
    {
        $exercicio->delete();

        return redirect()->route('exercicios.index')
        ->with('success', 'Exercício excluído com sucesso.');
    }
}
