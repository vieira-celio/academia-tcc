@extends('layouts.app')

@section('content')
    <h1 class="text-center pb-8 pt-8 text-lg">Editar Treinos</h1>
<!--englobei todo conteudo ja pronto em outra div... so pra ter como conseguir dar espaçamento
no fim da pagina-->
<div class="pb-8">
    <div class="overflow-x-auto bg-neutral-900 rounded-lg flex justify-center max-w-3xl mx-auto p-4">
        <form action="{{ route('treinos.update', $treino->idTreino) }}" method="POST" class="w-full">
            @csrf
            @method('PUT')
            <div class="flex flex-col pb-6">
                <label class="p-1">Nome do Treino</label>
                <input class="rounded-md border-0 text-black" name="nome" value="{{ old('nome', $treino->nome) }}"
                    placeholder="Nome" required>
            </div>

            <div class="flex flex-col pb-6">
                <label>Descrição</label>
                <textarea class="rounded-md border-0 text-black" name="descricao" placeholder="Descrição">{{ old('descricao', $treino->descricao) }}</textarea>
            </div>

            <div class="flex flex-col sm:flex-row">
                <div class="pb-4">
                    <label>Data</label>
                    <input class="rounded-md border-0 text-black" type="datetime-local" name="data_realizado"
                        value="{{ old('data_realizado', $treino->data_realizado) }}" required>
                </div>

                <div class="pl-4">
                    <label>Duração</label>
                    <input class="rounded-md border-0 text-black" type="number" name="duracao_treino"
                        placeholder="Duração (min)" value="{{ old('duracao_treino', $treino->duracao_treino) }}">
                </div>
            </div>

            <h3 class="text-center pb-8 pt-4">Exercícios do treino</h3>
            @if ($errors->has('exercicio_nao_selecionado'))
                <div class="text-red-500 text-sm mb-4">
                {{ $errors->first('exercicio_nao_selecionado') }}
                </div>
            @endif
            @foreach ($exercicios as $exercicio)
                @php
                    $pivot = $treino->exercicios->firstWhere('idExercicio', $exercicio->idExercicio)?->pivot;
                    //se os campos que vem da tabela pivor peso, series e repetiçoes nao estiver vazio
                    //"!", entao ele entra nessa variavel jaNoTreino, ai o fundo fica mais claro
                    $jaNoTreino = !empty($pivot?->peso) || !empty($pivot?->series) || !empty($pivot?->repeticoes);
                @endphp

                <div
                    class="flex flex-wrap items-center p-8 border border-neutral-800 rounded-md 
                    <!--se estiver no treino, deixa o fundo mais claro, se nao, deixa escuro...-->
                    {{ $jaNoTreino ? 'bg-neutral-800' : 'bg-neutral-900' }} mb-4">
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
                            <!--nos inputs adicionei logica se estiver no treino (de acordo com a variavel
                            ja no treino)... tambem muda a cor dos inputs... e inverte com a do fundo
                            que tambem ja foi alterado... deixei trocado as cores-->
                            <input
                                class="rounded-md border-0 text-white hover:bg-neutral-700 {{ $jaNoTreino ? 'bg-neutral-900' : 'bg-neutral-800' }}"
                                name="exercicios[{{ $exercicio->idExercicio }}][peso]" type="number" step="0.1"
                                value="{{ old('exercicios.' . $exercicio->idExercicio . '.peso', $pivot->peso ?? '') }}">
                        </div>

                        <div class="flex flex-col w-20">
                            <label>Séries</label>
                            <input
                                class="rounded-md border-0 text-white hover:bg-neutral-700 {{ $jaNoTreino ? 'bg-neutral-900' : 'bg-neutral-800' }}"
                                value="{{ old('exercicios.' . $exercicio->idExercicio . '.series', $pivot->series ?? '') }}"
                                name="exercicios[{{ $exercicio->idExercicio }}][series]" type="number">
                        </div>

                        <div class="flex flex-col w-20">
                            <label>Repetições</label>
                            <input
                                class="rounded-md border-0 text-white hover:bg-neutral-700 {{ $jaNoTreino ? 'bg-neutral-900' : 'bg-neutral-800' }}"
                                value="{{ old('exercicios.' . $exercicio->idExercicio . '.repeticoes', $pivot->repeticoes ?? '') }}"
                                name="exercicios[{{ $exercicio->idExercicio }}][repeticoes]" type="number">
                        </div>
                    </div>

                    <div class="flex flex-col w-full pt-4">
                        <label>Observações</label>
                        <input
                            class="rounded-md border-0 text-white hover:bg-neutral-700 {{ $jaNoTreino ? 'bg-neutral-900' : 'bg-neutral-800' }}"
                            value="{{ old('exercicios.' . $exercicio->idExercicio . '.descricao', $pivot->descricao ?? '') }}"
                            name="exercicios[{{ $exercicio->idExercicio }}][descricao]" type="text">
                    </div>

                    <!---->
                    <div class="flex justify-end w-full">
                        @if ($jaNoTreino)
                            <label class="text-xs text-neutral-500">pertence ao treino</label>
                        @else
                            <label class="text-xs text-neutral-500">adicionar ao treino</label>
                        @endif
                    </div>

                </div>
            @endforeach

            <div class="flex justify-end pt-4">
                <x-primary-button type="submit">Editar Treino</x-primary-button>
            </div>
        </form>
    </div>
</div>
@endsection
