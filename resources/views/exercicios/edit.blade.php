@extends('layouts.app')

@section('content')
    <h1 class="text-center pt-6 pb-6 text-xl">Editar Exercícios</h1>

    <!--basicamente, toda view, so funciona, como essa de ediçao, por que ela chama a funçao que faz
    a edição, do controller, e como o controller sabe o nome dos campos, por que o controller,
    usa os campos dos models, os models tem os campos das tabelas, e os controllers, sao funçoes pra
    manipular essas campos dessas tabelas, como a tabela exercicio, com seus campos nome, descricao e
    imagem.
    depois e so criar uma view, ou seja, um campo de exibiçao, pra manipular esse campos dessas tabelas.
    a view vai ser como ponte do usuario a funçao do controller, e o banco de dados, sendo manipulado
    pelo controller, e chegando essa opçao de manipular esses campos da tabela ao usuario pela view.
    aqui, sera apenas um formulario de ediçao, que vai pro controller, ai o controller manipula os
    campos da tabela dele, no caso, cada controller refere-se a uma unica tabela no banco de dados...
    entao, controller de exercicio, é encarregado de manipular com, adicionar, editar, remover e listar
    a sua tabela, no caso tabela exercicio do branco, assim, cada controller, é encarregado
    de criar as funçoes para manipular os valores dos atributos dessa tabela...-->
    <!--pra o formulario saber qual exercicio ira ser editado, precisa passar
    o id, no caso, idExercicio, tabela exercicio, como no formulario de criaçao...-->

    <div class="bg-neutral-900 flex justify-center mx-auto w-full max-w-md sm:max-w-lg md:max-w-lg rounded-lg p-4">
        <form action="{{ route('exercicios.update', $exercicio->idExercicio) }}" method="POST" class="w-full">
            @csrf
            @method('PUT')
            <div class="flex flex-col pb-6">
                <label class="pb-1" for="nome">Nome</label>
                <input class="rounded-md border-0 text-black" type="text" name="nome" class="text-black" value="{{ old('nome', $exercicio->nome) }}" required>
            </div>
            <div class="flex flex-col pb-6">
                <label class="pb-1" for="descricao">Descrição (opcional)</label>
                <textarea class="rounded-md border-0 text-black" name="descricao" class="text-black">{{ old('descricao', $exercicio->descricao) }}</textarea>
            </div>
            <!--pra ter um campo que adione imagem por link e exiba
            basta adicionar o type url-->
            <div class="flex flex-col pb-6">
                <label class="pb-1" for="imagem">Imagem (opcional)</label>
                <input class="rounded-md border-0 text-black" type="text" name="imagem" class="text-black" value="{{ old('imagem', $exercicio->imagem) }}">
            </div>
            <div class="flex justify-end">
                <x-primary-button type="submit">Editar</x-primary-button>
            </div>
        </form>
    </div>
@endsection
