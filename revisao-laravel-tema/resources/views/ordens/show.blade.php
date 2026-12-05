@extends('layouts.app')

@section('titulo', 'Detalhes da ordem')

@section('conteudo')
    <div class="linha-titulo titulo-pagina">
        <div>
            <div class="eyebrow">ORDEM DE SERVIÇO #{{ $ordem['id'] }}</div>
            <h1>Detalhes do atendimento</h1>
            <p>Confira os serviços e o valor do orçamento.</p>
        </div>
        <span class="etiqueta {{ $ordem['status'] }}">{{ $ordem['status'] }}</span>
    </div>

    <div class="grid-detalhes">
        <section class="cartao">
            <h2>Cliente</h2>
            <p><strong>{{ $ordem['cliente']['nome'] }}</strong></p>
            <p>{{ $ordem['cliente']['telefone'] }}</p>
        </section>
        <section class="cartao">
            <h2>Veículo</h2>
            <p><strong>{{ $ordem['veiculo']['modelo'] }}</strong></p>
            <p>{{ $ordem['veiculo']['placa'] }} · Ano {{ $ordem['veiculo']['ano'] }}</p>
        </section>
    </div>

    <section class="cartao">
        <div class="linha-titulo">
            <h2>Serviços realizados / previstos</h2>
            <strong>{{ count($ordem['servicos']) }} item(ns)</strong>
        </div>

        <div class="lista-ordens">
            @foreach ($ordem['servicos'] as $indice => $servico)
                <div class="item-ordem">
                    <span>
                        <strong>{{ $servico['nome'] }}</strong>
                        <small>{{ $servico['descricao'] }}</small>
                        @if ($servico['tipo'] === 'revisao')
                            <small>Nível: {{ $servico['nivel'] }}</small>
                        @elseif ($servico['tipo'] === 'troca_oleo')
                            <small>{{ $servico['litros'] }} litro(s) × R$ {{ number_format($servico['preco_litro'], 2, ',', '.') }}</small>
                        @elseif ($servico['tipo'] === 'funilaria')
                            <small>{{ $servico['horas'] }} hora(s) × R$ {{ number_format($servico['valor_hora'], 2, ',', '.') }}</small>
                        @endif
                    </span>
                    <b>R$ {{ number_format($servico['valor'], 2, ',', '.') }}</b>
                </div>
            @endforeach
        </div>

        <h3>Simular valores</h3>
        <ul>
            <li><a href="{{ route('ordens.simular', ['indice' => 0, 'quantidade' => 1]) }}">Revisão — quantidade 1</a></li>
            <li><a href="{{ route('ordens.simular', ['indice' => 1, 'quantidade' => 2.5]) }}">Troca de óleo — quantidade 2.5</a></li>
            <li><a href="{{ route('ordens.simular', ['indice' => 2, 'quantidade' => 4]) }}">Funilaria — quantidade 4</a></li>
        </ul>

        <div class="total">
            <span>Total da ordem</span>
            <strong>R$ {{ number_format($ordem['total'], 2, ',', '.') }}</strong>
        </div>
    </section>

    @if ($ordem['status'] === 'aberta')
        <section class="cartao">
            <h2>Adicionar outro serviço</h2>
            <p>Vários serviços podem fazer parte da mesma ordem.</p>

            <form method="POST" action="{{ route('ordens.servicos.store', $ordem['id']) }}" class="formulario-interno">
                @csrf
                <div class="campos duas-colunas">
                    <label>
                        Tipo
                        <select name="tipo_servico" class="seletor-servico">
                            <option value="revisao" @selected(old('tipo_servico', 'revisao') === 'revisao')>Revisão</option>
                            <option value="troca_oleo" @selected(old('tipo_servico') === 'troca_oleo')>Troca de óleo</option>
                            <option value="funilaria" @selected(old('tipo_servico') === 'funilaria')>Funilaria</option>
                        </select>
                    </label>
                    <label>
                        Preço base (R$)
                        <input name="preco_base" type="number" min="0" step="0.01" required value="{{ old('preco_base', '100') }}">
                    </label>
                </div>

                <label>
                    Descrição
                    <input name="descricao" required value="{{ old('descricao') }}" placeholder="Descreva o serviço">
                </label>

                <div class="opcoes-servico" data-tipo="revisao">
                    <label>
                        Nível da revisão
                        <select name="nivel">
                            <option value="basica" @selected(old('nivel', 'basica') === 'basica')>Básica</option>
                            <option value="completa" @selected(old('nivel') === 'completa')>Completa (+50%)</option>
                        </select>
                    </label>
                </div>

                <div class="opcoes-servico campos duas-colunas" data-tipo="troca_oleo">
                    <label>
                        Litros de óleo
                        <input name="litros" type="number" min="0.01" max="15" step="0.01" value="{{ old('litros', '4') }}">
                    </label>
                    <label>
                        Preço por litro (R$)
                        <input name="preco_litro" type="number" min="0.01" step="0.01" value="{{ old('preco_litro', '35') }}">
                    </label>
                </div>

                <div class="opcoes-servico campos duas-colunas" data-tipo="funilaria">
                    <label>
                        Horas
                        <input name="horas" type="number" min="1" max="200" value="{{ old('horas', '2') }}">
                    </label>
                    <label>
                        Valor por hora (R$)
                        <input name="valor_hora" type="number" min="0.01" step="0.01" value="{{ old('valor_hora', '80') }}">
                    </label>
                </div>

                <button class="botao" type="submit">+ Adicionar serviço</button>
            </form>
        </section>

        <form method="POST" action="{{ route('ordens.concluir', $ordem['id']) }}" class="concluir-form">
            @csrf
            <button class="botao secundario" type="submit">Concluir esta ordem</button>
        </form>
    @else
        <div class="alerta sucesso">Esta ordem está concluída e não recebe novos serviços.</div>
    @endif

    <p class="links-pequenos">
        <a href="{{ route('ordens.index') }}">← Voltar à lista</a> ·
        <a href="{{ route('ordens.json.show', $ordem['id']) }}">Ver esta ordem em JSON</a>
    </p>
@endsection