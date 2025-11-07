@extends('layouts.app')

@section('content')
    <!--uso de variavel global guest e auth, que sao do laravel, facilitam.
        se for visitante "guest" exibe um conteudo na url base, se estiver logado "auth" exibe outra coisa.
         -->
    @guest
        <div class="w-full mx-auto mt-20 text-center">
            <h1 class="md:text-3xl sm:text-lg font-bold mb-6">Bem-vindo ao Sistema de Registro de Treinos.</h1>
            <div class="space-x-4 flex justify-center">
                <x-primary-button>
                    <a href="{{ route('register') }}">Registrar</a>
                </x-primary-button>
                <x-primary-button>
                    <a href="{{ route('login') }}">Login</a>
                </x-primary-button>
            </div>
        </div>
    @endguest
@endsection
