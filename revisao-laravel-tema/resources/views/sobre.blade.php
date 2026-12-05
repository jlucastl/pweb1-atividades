@extends('layouts.app')

@section('titulo', 'Sobre')

@section('conteudo')
    <h1>Sobre o sistema {{ $sistema }}</h1>
    <p>Versão atual: <strong>{{ $versao }}</strong></p>
    <p>Sistema desenvolvido em Laravel para o controle de serviços e ordens de uma oficina mecânica.</p>
@endsection