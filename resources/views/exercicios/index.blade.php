@extends('layouts.app')

@section('content')
    <!--agora o create esta aqui. exclui o create.-->
    <h1 class="text-center pt-6 pb-6 text-xl">Cadastro de Exercícios</h1>

    <div class="bg-neutral-900 flex justify-center mx-auto w-full max-w-md sm:max-w-lg md:max-w-lg rounded-lg p-4">
        <form action="{{ route('exercicios.store') }}" method="POST" class="w-full">
            @csrf
            <div class="flex flex-col pb-6">
                <label class="pb-1" for="nome">Nome</label>
                <input class="rounded-md border-0 text-black" type="text" id="nome" name="nome" required
                    placeholder="Digite o nome do Exercício">
            </div>

            <div class="flex flex-col pb-6">
                <label class="pb-1" for="descricao">Descrição (opcional)</label>
                <textarea class="rounded-md border-0 text-black" id="descricao" name="descricao"
                    placeholder="Descreva detalhes, peso livre, máquina..."></textarea>
            </div>

            <!-- basta adicionar o type url-->
            <div class="flex flex-col pb-6">
                <label class="pb-1" for="imagem">Imagem (opcional)</label>
                <input class="rounded-md border-0 text-black" type="url" id="imagem" name="imagem"
                    placeholder="https://exemplo.com">
            </div>

            <div class="flex justify-end">
                <x-primary-button class="" type="submit">Cadastrar</x-primary-button>
            </div>
        </form>
    </div>

    <h1 class="text-center pt-10 pb-10 text-xl">Lista de Exercícios</h1>

    <div class="max-w-5xl mx-auto pb-8 overflow-x-auto">
        <table class="table-fixed w-full border border-neutral-600">
            <thead class="bg-neutral-900 border-b border-neutral-600">
                <tr>
                    <th class="p-4 min-w-[120px] sm:min-w-[180px] md:w-[200px] border-r border-neutral-600 break-words">Nome</th>
                    <th class="p-4 min-w-[120px] sm:min-w-[180px] md:w-[320px] border-r border-neutral-600 break-words">Descrição</th>
                    <th class="p-4 min-w-[120px] sm:min-w-[180px] md:w-[200px] border-r border-neutral-600 break-words">Imagem</th>
                    <th class="p-4 min-w-[120px] sm:min-w-[180px] md:w-[150px] border-r border-neutral-600 break-words">Ações</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-neutral-600">
                @foreach ($exercicios as $exercicio)
                    <tr class="h-[120px] align-middle">
                        <td class="text-center border-r border-neutral-600 break-words">{{ $exercicio->nome }}</td>
                        <td class="text-center border-r border-neutral-600 break-words">{{ $exercicio->descricao }}</td>
                        <td class="border-r border-neutral-600 p-4">
                            <!-- se o exercicio tiver imagem, ele exibe normalmente -->
                            @if ($exercicio->imagem)
                                <!--O jeito foi colocar img e span em div e centralizar as divs com flex
                                                        pois quando esse flex estava no td, ele quebrava as linhas... -->
                                <div class="flex justify-center items-center h-full">
                                    <img class="rounded-md w-32 h-30" src="{{ $exercicio->imagem }}"
                                        alt="{{ $exercicio->nome }}" width="120">
                                @else
                                </div>

                                <!-- porem, se nao, nao exibe-->
                                <div class="flex justify-center items-center h-full">
                                    <span class="text-sm text-neutral-400">Sem imagem</span>
                                </div>
                            @endif
                        </td>

                        <td class="px-2 py-3 text-center">
                            <div class="sm:flex-row justify-center gap-2">
                                <div class="pb-4">
                                    <form action="{{ route('exercicios.edit', $exercicio->idExercicio) }}" method="GET">
                                        <x-primary-button class="w-full sm:w-auto px-3 py-1 text-sm break-words" type="submit">
                                            Editar
                                        </x-primary-button>
                                    </form>
                                </div>

                                <div>
                                    <form action="{{ route('exercicios.destroy', $exercicio->idExercicio) }}"
                                        method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <x-primary-button class="w-full sm:w-auto px-3 py-1 text-sm break-words" type="submit"
                                            onclick="return confirm('Tem certeza que deseja excluir?')">
                                            Excluir
                                        </x-primary-button>
                                    </form>
                                <div>
                            </div>
                        </td>

                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
