@extends('layouts.app')

@section('titulo', 'Discos')

@section('conteudo')
    <h1>Discos</h1>

    <p class="filtros">
        <a href="{{ route('discos.index') }}">Todos</a>
        @foreach ($generos as $g)
            <a href="{{ route('discos.index', ['genero' => $g]) }}" @if ($g === $genero) aria-current="true" @endif>{{ $g }}</a>
        @endforeach
    </p>

    <div class="grelha">
        @forelse ($discos as $disco)
            <x-cartao-disco :disco="$disco" />
        @empty
            <x-alerta tipo="aviso">Não há discos para mostrar.</x-alerta>
        @endforelse
    </div>
@endsection