@extends('layouts.app')

@section('titulo', 'Nova ordem')

@section('conteudo')
    <div class="titulo-pagina">
        <div class="eyebrow">NOVO ATENDIMENTO</div>
        <h1>Criar ordem de serviço</h1>
        <p>Informe os dados do cliente, veículo e primeiro serviço.</p>
    </div>

    <form method="POST" action="{{ route('ordens.store') }}" class="formulario">
        @csrf

        <section class="cartao">
            <h2>1. Dados do cliente</h2>
            <div class="campos duas-colunas">
                <label>
                    Nome completo
                    <input name="nome" required minlength="3" maxlength="100" value="{{ old('nome') }}" placeholder="Ex.: Maria da Silva">
                </label>
                <label>
                    Telefone
                    <input name="telefone" required maxlength="20" value="{{ old('telefone') }}" placeholder="(85) 99999-9999">
                </label>
            </div>
        </section>

        <section class="cartao">
            <h2>2. Dados do veículo</h2>
            <div class="campos tres-colunas">
                <label>
                    Placa
                    <input name="placa" required maxlength="7" value="{{ old('placa') }}" placeholder="ABC1D23">
                </label>
                <label>
                    Modelo
                    <input name="modelo" required maxlength="80" value="{{ old('modelo') }}" placeholder="Ex.: Gol 1.6">
                </label>
                <label>
                    Ano
                    <input name="ano" type="number" required min="1950" max="{{ (int) date('Y') + 1 }}" value="{{ old('ano', '2020') }}">
                </label>
            </div>
        </section>

        <section class="cartao">
            <h2>3. Primeiro serviço</h2>
            <div class="campos duas-colunas">
                <label>
                    Tipo de serviço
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
                <input name="descricao" required maxlength="180" value="{{ old('descricao') }}" placeholder="Ex.: Revisão preventiva de 10.000 km">
            </label>

            <div class="opcoes-servico" data-tipo="revisao">
                <label>
                    Nível da revisão
                    <select name="nivel">
                        <option value="basica" @selected(old('nivel', 'basica') === 'basica')>Básica (preço base)</option>
                        <option value="completa" @selected(old('nivel') === 'completa')>Completa (+50%)</option>
                    </select>
                </label>
            </div>

            <div class="opcoes-servico duas-colunas campos" data-tipo="troca_oleo">
                <label>
                    Litros de óleo
                    <input name="litros" type="number" min="0.01" max="15" step="0.01" value="{{ old('litros', '4') }}">
                </label>
                <label>
                    Preço por litro (R$)
                    <input name="preco_litro" type="number" min="0.01" step="0.01" value="{{ old('preco_litro', '35') }}">
                </label>
            </div>

            <div class="opcoes-servico duas-colunas campos" data-tipo="funilaria">
                <label>
                    Horas de trabalho
                    <input name="horas" type="number" min="1" max="200" value="{{ old('horas', '2') }}">
                </label>
                <label>
                    Valor por hora (R$)
                    <input name="valor_hora" type="number" min="0.01" step="0.01" value="{{ old('valor_hora', '80') }}">
                </label>
            </div>
        </section>

        <div class="acoes">
            <button class="botao" type="submit">Salvar ordem de serviço</button>
            <a class="botao secundario" href="{{ route('ordens.index') }}">Cancelar</a>
        </div>
    </form>
@endsection