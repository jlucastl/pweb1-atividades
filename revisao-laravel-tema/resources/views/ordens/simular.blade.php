@extends('layouts.app')

@section('titulo', 'Simulação de Serviço')

@section('conteudo')
    <h1>Simulação: {{ $servico->getNome() }}</h1>
    <p><strong>Tipo:</strong> {{ $servico->tipo() }}</p>
    <p><strong>Quantidade informada:</strong> {{ $quantidade }}</p>
    <p><strong>Valor calculado:</strong> R$ {{ number_format($total, 2, ',', '.') }}</p>

    <p>
        <a href="{{ route('ordens.simular', ['indice' => $indice, 'quantidade' => $quantidade, 'formato' => 'json']) }}">
            Ver em JSON
        </a> |
        <a href="{{ route('ordens.show', $indice) }}">Voltar ao detalhe</a>
    </p>
@endsection