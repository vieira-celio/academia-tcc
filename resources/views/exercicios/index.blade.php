@extends('layouts.app')

@section('content')

 <a href="{{ route('exercicios.create') }}">
        Novo Exercício
 </a>

<thead>
    <tr>
        <th>#</th>
        <th>Nome</th>
        <th>Descrição</th>
        <th>Imagem</th>
        <th>Ações</th>
    </tr>
</thead>

<tbody>
    @foreach($exercicios as $exercicio)
    <tr>
        <td>{{ $exercicio->id }}</td>
        <td>{{ $exercicio->nome }}</td>
        <td>{{ $exercicio->descricao }}</td>
        <td>
            <!-- se o exercicio tiver imagem, ele exibe normalmente -->
            @if($exercicio->imagem)
            <img src="{{ $exercicio->imagem }}" alt="{{ $exercicio->nome }}" width="100">
            @else
            <!-- porem, se nao, nao exibe-->
            <span>Sem imagem</span>
            @endif
        </td>
        <td>
        <a href="{{ route('exercicios.edit', $exercicio->idExercicio) }}" class="btn btn-sm btn-warning">Editar</a>

        <form action="{{ route('exercicios.destroy', $exercicio->idExercicio) }}" method="POST" >
            @csrf
            @method('DELETE')
            <button type="submit"
                onclick="return confirm('Tem certeza que deseja excluir?')">
                Excluir
            </button>  
        </form>
        </td>
    </tr>
    @endforeach
</tbody>
@endsection