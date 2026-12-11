@extends('layouts.app')

@section('titulo', $artista->nome)

@section('conteudo')
    <h1>{{ $artista->nome }}</h1>

    @if ($artista->pais)
        <p>{{ $artista->pais }}</p>
    @endif

    <h2>Discografia</h2>

    <div class="grelha">
        @forelse ($artista->discos as $disco)
            <x-cartao-disco :disco="$disco" />
        @empty
            <x-alerta tipo="aviso">Este artista ainda não tem discos.</x-alerta>
        @endforelse
    </div>
@endsection