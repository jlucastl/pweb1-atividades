@extends('layouts.app')

@section('titulo', 'Início')

@section('conteudo')
    <section class="hero">
        <div>
            <div class="eyebrow">CONTROLE DE OFICINA</div>
            <h1>Organize os serviços de cada veículo.</h1>
            <p>Cadastre clientes e veículos, calcule o orçamento e acompanhe suas ordens de serviço em um só lugar.</p>
            <div class="acoes">
                <a class="botao" href="{{ route('ordens.create') }}">+ Criar ordem</a>
                <a class="botao secundario" href="{{ route('ordens.index') }}">Ver ordens</a>
            </div>
        </div>
        <div class="painel-hero" aria-hidden="true">
            <span>⚙</span>
            <strong>Serviço bem feito começa com organização.</strong>
        </div>
    </section>

    <div class="estatisticas">
        <article class="cartao"><span>Ordens cadastradas</span><strong>{{ $totalOrdens }}</strong></article>
        <article class="cartao"><span>Ordens em aberto</span><strong>{{ $abertas }}</strong></article>
        <article class="cartao"><span>Ordens concluídas</span><strong>{{ $concluidas }}</strong></article>
    </div>

    <section class="cartao">
        <div class="linha-titulo">
            <h2>Últimas ordens</h2>
            <a href="{{ route('ordens.index') }}">Ver todas</a>
        </div>

        @if (empty($ultimas))
            <p>Nenhuma ordem cadastrada. Comece criando a primeira!</p>
        @else
            <div class="lista-ordens">
                @foreach ($ultimas as $itemOrdem)
                    <a class="item-ordem" href="{{ route('ordens.show', $itemOrdem['id']) }}">
                        <span>
                            <strong>#{{ $itemOrdem['id'] }} · {{ $itemOrdem['veiculo']['modelo'] }}</strong>
                            <small>{{ $itemOrdem['cliente']['nome'] }} · {{ $itemOrdem['veiculo']['placa'] }}</small>
                        </span>
                        <span class="final-item">
                            <b>R$ {{ number_format($itemOrdem['total'], 2, ',', '.') }}</b>
                            <span class="etiqueta {{ $itemOrdem['status'] }}">{{ $itemOrdem['status'] }}</span>
                        </span>
                    </a>
                @endforeach
            </div>
        @endif
    </section>
@endsection