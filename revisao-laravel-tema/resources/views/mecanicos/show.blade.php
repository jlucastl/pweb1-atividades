@extends('layouts.app')

@section('titulo', $mecanico['nome'])

@section('conteudo')
    <h1>{{ $mecanico['nome'] }}</h1>
    <p><strong>Especialidade:</strong> {{ $mecanico['especialidade'] }}</p>
    <p><strong>Experiência:</strong> {{ $mecanico['experiencia'] }}</p>
    <p><a href="{{ route('mecanicos.index') }}">Voltar para a equipe</a></p>
@endsection