@extends('layouts.app')

@section('titulo', 'Detalhes da ordem')

@section('conteudo')
    <div class="linha-titulo titulo-pagina">
        <div>
            <div class="eyebrow">ORDEM DE SERVIÇO #{{ $ordem->getId() }}</div>
            <h1>Detalhes do atendimento</h1>
            <p>Confira cliente, veículo, serviços e total do orçamento.</p>
        </div>
        <span class="etiqueta {{ $ordem->getStatus() }}">{{ $ordem->getStatus() }}</span>
    </div>

    <div class="grid-detalhes">
        <section class="cartao">
            <h2>Cliente</h2>
            <p><strong>{{ $ordem->getVeiculo()->getCliente()->getNome() }}</strong></p>
            <p>{{ $ordem->getVeiculo()->getCliente()->getTelefone() }}</p>
        </section>

        <section class="cartao">
            <h2>Veículo</h2>
            <p><strong>{{ $ordem->getVeiculo()->getModelo() }}</strong></p>
            <p>{{ $ordem->getVeiculo()->getPlaca() }} · Ano {{ $ordem->getVeiculo()->getAno() }}</p>
        </section>
    </div>

    <section class="cartao">
        <div class="linha-titulo">
            <h2>Serviços da ordem</h2>
            <strong>{{ count($ordem->getServicos()) }} item(ns)</strong>
        </div>

        <div class="lista-ordens">
            @foreach ($ordem->getServicos() as $servico)
                <div class="item-ordem">
                    <span>
                        <strong>{{ $servico->getNomeTipo() }}</strong>
                        <small>{{ $servico->getDescricao() }}</small>
                        @if ($servico instanceof \App\Domain\Revisao)
                            <small>Nível: {{ $servico->getNivel() }}</small>
                        @elseif ($servico instanceof \App\Domain\TrocaOleo)
                            <small>{{ $servico->getLitros() }} litro(s) × R$ {{ number_format($servico->getPrecoLitro(), 2, ',', '.') }}</small>
                        @elseif ($servico instanceof \App\Domain\Funilaria)
                            <small>{{ $servico->getHoras() }} hora(s) × R$ {{ number_format($servico->getValorHora(), 2, ',', '.') }}</small>
                        @endif
                    </span>
                    <b>R$ {{ number_format($servico->calcularValor(), 2, ',', '.') }}</b>
                </div>
            @endforeach
        </div>

        <div class="total">
            <span>Total da ordem</span>
            <strong>R$ {{ number_format($ordem->calcularTotal(), 2, ',', '.') }}</strong>
        </div>
    </section>

    <div class="acoes">
        <a class="botao secundario" href="{{ route('ordens.index') }}">← Voltar à lista</a>
        <form method="POST" action="{{ route('ordens.destroy', $indice) }}" class="form-inline">
            @csrf
            @method('DELETE')
            <button type="submit" class="botao perigo">Excluir ordem</button>
        </form>
    </div>
@endsection