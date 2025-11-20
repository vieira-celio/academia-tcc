@extends('layouts.app')

@section('content')
    <h1 class="text-center pt-8 pb-8 text-xl">Registre um novo Treino</h1>

    <div class="overflow-x-auto bg-neutral-900 flex justify-center mx-auto w-full max-w-md sm:max-w-lg md:max-w-3xl rounded-lg p-4">
        <form action="{{ route('treinos.store') }}" method="POST" class="w-full">
            @csrf
            <div class="flex flex-col pb-6 text-left">
                <label class="p-1">Nome do Treino</label>
                <input class="rounded-md border-0 text-black w-full" name="nome" placeholder="Nome do treino" required>
            </div>

            <div class="flex flex-col pb-6 text-left">
                <label>Descrição</label>
                <textarea class="rounded-md border-0 text-black w-full" name="descricao" placeholder="Descrição do treino"></textarea>
            </div>

            <div class="flex flex-col sm:flex-row"> <!-- 👈 Flex container horizontal -->
                <div class="pb-4">
                    <label>Data</label>
                    <input class="rounded-md border-0 text-black" type="datetime-local" name="data_realizado" required>
                </div>

                <div class="pl-4">
                    <label>Duração</label>
                    <input class="rounded-md border-0 text-black" type="number" name="duracao_treino"
                        placeholder="Duração (min)">
                </div>
            </div>

            <h3 class="text-center pb-8 pt-4">Adicionar exercicios ao treino:</h3>
            @foreach ($exercicios as $exercicio)
            @if ($errors->has('exercicio_nao_selecionado'))
                <div class="text-red-500 text-sm mb-4">
                {{ $errors->first('exercicio_nao_selecionado') }}
                </div>
            @endif

                <div class="w-full flex flex-wrap items-center p-8 border border-neutral-800 rounded-md  bg-neutral-900">
                    <div class="pr-4">
                        <label>{{ $exercicio->nome }}</label>
                    </div>

                    <div class="pr-4">
                        <img class="rounded-md w-32 h-18" src="{{ $exercicio->imagem }}" alt="{{ $exercicio->imagem }}"
                            style="width:100px ">
                    </div>

                    <div class="flex flex-col sm:flex-row ml-auto gap-x-8 pr-6">
                        <div class="flex flex-col w-20">
                            <!-- Inputs agrupados por id -->
                            <label>Peso (kg)</label>
                            <input class="rounded-md border-0 text-white bg-neutral-800 hover:bg-neutral-700"
                                name="exercicios[{{ $exercicio->idExercicio }}][peso]" type="number" step="0.1">
                        </div>

                        <div class="flex flex-col w-20">
                            <label>Séries</label>
                            <input class="rounded-md border-0 text-white bg-neutral-800 hover:bg-neutral-700"
                                name="exercicios[{{ $exercicio->idExercicio }}][series]" type="number">
                        </div>

                        <div class="flex flex-col w-20">
                            <label>Repetições</label>
                            <input class="rounded-md border-0 text-white bg-neutral-800 hover:bg-neutral-700"
                                name="exercicios[{{ $exercicio->idExercicio }}][repeticoes]" type="number">
                        </div>
                    </div>

                    <div class="flex flex-col w-full pt-4">
                        <label>Observações</label>
                        <input class="rounded-md border-0 text-white bg-neutral-800 hover:bg-neutral-700"
                            name="exercicios[{{ $exercicio->idExercicio }}][descricao]" type="text">
                    </div>
                </div>
            @endforeach

            <div class="flex justify-end pt-4">
                <x-primary-button type="submit">Criar treino</x-primary-button>
            </div>
        </form>
    </div>

    <h1 class="text-center pt-12 pb-12 text-lg">Histórico de Treinos</h1>

    <div class="max-w-5xl mx-auto pb-8 overflow-x-auto">
        @foreach ($treinos as $treino)
            <div class="mb-32"> <!-- Espaçamento entre blocos -->
                <table class="table-fixed w-full border border-neutral-600">
                    <thead class="bg-neutral-900 border-b border-neutral-600">
                        <tr>
                            <th class="p-4 w-[200px] border-r border-neutral-600 break-words">Nome do treino</th>
                            <th class="p-4 w-[180px] border-r border-neutral-600 break-words">Data Criação</th>
                            <th class="p-4 w-[180px] border-r border-neutral-600 break-words">Duração (Minutos)</th>
                            <th class="p-4 w-[320px] border-r border-neutral-600 break-words">Descrição (treino)</th>
                            <th class="p-6 w-[140px] border-r border-neutral-600 break-words">Ações</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-neutral-600">
                        <tr class="h-[120px] align-middle">
                            <td class="text-center border-r border-neutral-600 font-bold text-xl break-words">{{ $treino->nome }}</td>
                            <td class="text-center border-r border-neutral-600 break-words">{{ $treino->data_realizado }}</td>
                            <td class="text-center border-r border-neutral-600 break-words">{{ $treino->duracao_treino }}</td>
                            <td class="text-center border-r border-neutral-600 break-words">{{ $treino->descricao }}</td>

                            <td class="text-center px-4 py-4">
                                <form action="{{ route('treinos.edit', $treino->idTreino) }}" method="GET">
                                    <div class="pb-4">
                                        <x-primary-button class="flex mx-auto w-18" type="submit">
                                            Editar
                                        </x-primary-button>
                                    </div>
                                </form>

                                <form action="{{ route('treinos.destroy', $treino) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <x-primary-button class="flex mx-auto w-18" type="submit"
                                        onclick="return confirm('Tem certeza que deseja excluir?')">
                                        Excluir
                                    </x-primary-button>
                                </form>
                            </td>
                        </tr>
                    </tbody>
                </table>

                <table class="table-fixed w-full border border-neutral-600">
                    <thead class="bg-neutral-900 border-b border-neutral-600">
                        <tr>
                            <th class="p-4 w-[180px] border-r border-neutral-600 break-words">Exercicios</th>
                            <th class="p-4 w-[140px] border-r border-neutral-600 break-words">Imagem</th>
                            <th class="p-4 w-[100px] border-r border-neutral-600 break-words">Peso (kg)</th>
                            <th class="p-4 w-[100px] border-r border-neutral-600 break-words">Séries</th>
                            <th class="p-4 w-[110px] border-r border-neutral-600 break-words">Repetições</th>
                            <th class="p-4 w-[280px] border-r border-neutral-600 break-words">Observações (exercício)</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-neutral-600">
                        @foreach ($treino->exercicios as $exercicio)
                            <tr class="h-[100px] align-middle">
                                <td class="text-center p-4 border-r border-neutral-600">{{ $exercicio->nome }}</td>
                                <td class="border-r border-neutral-600 p-4">
                                    <div class="flex justify-center items-center h-full">
                                        <img class="rounded-md w-32 h-30" src="{{ $exercicio->imagem }}"
                                            alt="{{ $exercicio->imagem }}" style="width:120px ">
                                    </div>
                                </td>
                                <td class="p-4 text-center border-r border-neutral-600">
                                    {{ $exercicio->pivot->peso ?? '-' }}
                                </td>
                                <td class="p-4 text-center border-r border-neutral-600">
                                    {{ $exercicio->pivot->series ?? '-' }}
                                </td>
                                <td class="p-4 text-center border-r border-neutral-600">
                                    {{ $exercicio->pivot->repeticoes ?? '-' }}</td>
                                <td class="p-4 text-center border-r border-neutral-600 break-words">
                                    {{ $exercicio->pivot->descricao ?? '' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endforeach
    </div>
@endsection
