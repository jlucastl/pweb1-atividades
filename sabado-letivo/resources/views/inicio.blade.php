@extends('layouts.app')

@section('titulo', 'Início — ' . $sistema)

@section('conteudo')
    <h1>{{ $sistema }}</h1>
    <p>{{ $tema }}</p>
    <p>Sistema desenvolvido em Laravel com classes de orientação a objetos em <code>app/Domain/Oficina</code>.</p>
@endsection