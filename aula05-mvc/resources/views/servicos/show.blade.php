@extends('layouts.app')

@section('titulo', 'Detalhes do serviço')

@section('conteudo')
    <div class="linha-titulo titulo-pagina">
        <div>
            <div class="eyebrow">SERVIÇO #{{ $id }}</div>
            <h1>{{ $servico->getDescricao() }}</h1>
            <p>Detalhamento técnico e cálculo do orçamento.</p>
        </div>
        <span class="etiqueta aberta">{{ $servico->getNomeTipo() }}</span>
    </div>

    <section class="cartao">
        <h2>Composição do valor</h2>
        <p><strong>Preço base:</strong> R$ {{ number_format($servico->getPrecoBase(), 2, ',', '.') }}</p>

        @if ($servico instanceof \App\Domain\Revisao)
            <p><strong>Nível da revisão:</strong> {{ ucfirst($servico->getNivel()) }} ({{ $servico->getNivel() === 'completa' ? '+50%' : 'sem acréscimo' }})</p>
        @elseif ($servico instanceof \App\Domain\TrocaOleo)
            <p><strong>Óleo utilizado:</strong> {{ $servico->getLitros() }} litro(s) × R$ {{ number_format($servico->getPrecoLitro(), 2, ',', '.') }}</p>
        @elseif ($servico instanceof \App\Domain\Funilaria)
            <p><strong>Mão de obra:</strong> {{ $servico->getHoras() }} hora(s) × R$ {{ number_format($servico->getValorHora(), 2, ',', '.') }}</p>
        @endif

        <div class="total">
            <span>Valor final calculado</span>
            <strong>R$ {{ number_format($servico->calcularValor(), 2, ',', '.') }}</strong>
        </div>
    </section>

    <p class="links-pequenos"><a href="{{ route('servicos.index') }}">← Voltar para a lista de serviços</a></p>
@endsection