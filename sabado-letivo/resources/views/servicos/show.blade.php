@extends('layouts.app')

@section('titulo', $servico->getNome())

@section('conteudo')
    <h1>{{ $servico->getNome() }}</h1>

    <p><strong>Tipo:</strong> {{ $servico->tipo() }}</p>
    <p><strong>Valor base:</strong> R$ {{ number_format($servico->getValorBase(), 2, ',', '.') }}</p>

    <h2>Simulação de valores</h2>
    <ul>
        @foreach ([1, 2, 5] as $qtd)
            <li>
                Quantidade {{ $qtd }}:
                R$ {{ number_format($servico->calcularValor($qtd), 2, ',', '.') }}
            </li>
        @endforeach
    </ul>

    <p><a href="{{ route('servicos.index') }}">Voltar para a lista</a></p>
@endsection