@extends('layouts.app')

@section('content')
    <h2>Cadastro de Exercícios</h2>
    <a href="{{ route('exercicios.index') }}">
        <button type="button">Listar Exercícios</button>
    </a>

    <form action="{{ route('exercicios.store') }}" method="POST">
        @csrf
        <div>
            <label for="nome">Nome</label>
            <input type="text" id="nome" name="nome" required>
        </div>

        <div>
            <label for="descricao">Descrição</label>
            <textarea id="descricao" name="descricao"></textarea>
        </div>

        <div>
            <label for="imagem">Imagem (link opcional)</label>
            <input type="url" id="imagem" name="imagem" placeholder="https://exemplo.com">
        </div>
        <button type="submit">Cadastrar</button>
    </form>
@endsection
