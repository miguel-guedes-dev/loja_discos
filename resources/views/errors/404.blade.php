@extends('layouts.app')

@section('titulo', 'Página não encontrada')

@section('conteudo')
    <h1>404</h1>
    <x-alerta tipo="aviso">Não encontrámos o que procuras.</x-alerta>
    <a class="botao" href="{{ route('discos.index') }}">Voltar aos discos</a>
@endsection