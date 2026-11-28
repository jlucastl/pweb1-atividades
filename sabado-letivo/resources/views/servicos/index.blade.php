@extends('layouts.app')

@section('titulo', 'Serviços da Oficina')

@section('conteudo')
    <h1>Serviços da oficina</h1>

    <ul>
        @forelse ($servicos as $indice => $servico)
            <li>
                <a href="{{ route('servicos.show', $indice) }}">
                    {{ $servico->getNome() }}
                </a>
                ({{ $servico->tipo() }}):
                para quantidade 2, custa R$ {{ number_format($servico->calcularValor(2), 2, ',', '.') }}
            </li>
        @empty
            <li>Nenhum serviço cadastrado.</li>
        @endforelse
    </ul>
@endsection