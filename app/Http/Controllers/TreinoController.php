<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Treino;

class TreinoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $treinos = Treino::all();
        return view('treinos.index', compact('treinos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('treinos.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nome' => 'required|string|max:255',
            'descricao' => 'nullable|string|max:255',
            'data_realizado' => 'required|date',
            'duracao_treino' => 'nullable|integer',
        ]);
        Treino::create($request->all());

        return redirect()->route('treinos.index')
        ->with('success', 'Treino cadastrado com sucesso.');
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
        return view('treinos.edit', compact('treino'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'nome' => 'required|string|max:255',
            'descricao' => 'nullable|string|max:255',
            'data_realizado' => 'required|date',
            'duracao_treino' => 'nullable|integer',
        ]);

        $treino->update($request->all());

        return redirect()->route('treinos.index')
        ->with('success', 'Treino atualizado com sucesso.');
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
