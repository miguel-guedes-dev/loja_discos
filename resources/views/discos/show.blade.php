@extends('layouts.app')

@section('titulo', $disco->titulo)

@section('conteudo')
    <h1>{{ $disco->titulo }}</h1>

    <p>
        <a href="{{ route('artistas.show', $disco->artista) }}">{{ $disco->artista->nome }}</a>
        · {{ $disco->genero }}
    </p>

    <ul>
        <li>Lançamento: {{ $disco->data_lancamento?->format('d/m/Y') ?? 'Desconhecido' }}</li>
        <li>Duração: {{ $disco->duracao_minutos ? $disco->duracao_minutos . ' min' : 'Desconhecida' }}</li>
    </ul>

    @if ($disco->descricao)
        <p>{{ $disco->descricao }}</p>
    @endif

    <a class="botao" href="{{ route('discos.index') }}">Voltar aos discos</a>
@endsection