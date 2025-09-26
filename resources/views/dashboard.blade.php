@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="bg-white shadow-sm rounded-lg p-6">
        {{ __("You're logged in!") }}
    </div>

    <nav class="mt-4">
        <ul>
            <li><a href="{{ route('exercicios.create') }}">Exercícios</a></li>
        </ul>
    </nav>
@endsection
