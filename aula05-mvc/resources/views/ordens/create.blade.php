@extends('layouts.app')

@section('titulo', 'Nova ordem de serviço')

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
                <div>
                    <label>Nome completo
                        <input type="text" name="nome" value="{{ old('nome') }}" placeholder="Ex.: Maria da Silva">
                    </label>
                    @error('nome') <p class="erro">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label>Telefone
                        <input type="text" name="telefone" value="{{ old('telefone') }}" placeholder="(85) 99999-9999">
                    </label>
                    @error('telefone') <p class="erro">{{ $message }}</p> @enderror
                </div>
            </div>
        </section>

        <section class="cartao">
            <h2>2. Dados do veículo</h2>
            <div class="campos tres-colunas">
                <div>
                    <label>Placa
                        <input type="text" name="placa" value="{{ old('placa') }}" placeholder="ABC1D23">
                    </label>
                    @error('placa') <p class="erro">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label>Modelo
                        <input type="text" name="modelo" value="{{ old('modelo') }}" placeholder="Ex.: Gol 1.6">
                    </label>
                    @error('modelo') <p class="erro">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label>Ano
                        <input type="number" name="ano" value="{{ old('ano', '2020') }}">
                    </label>
                    @error('ano') <p class="erro">{{ $message }}</p> @enderror
                </div>
            </div>
        </section>

        <section class="cartao">
            <h2>3. Primeiro serviço</h2>
            <div class="campos duas-colunas">
                <div>
                    <label>Tipo de serviço
                        <select name="tipo_servico" class="seletor-servico">
                            <option value="revisao" {{ old('tipo_servico', 'revisao') === 'revisao' ? 'selected' : '' }}>Revisão</option>
                            <option value="troca_oleo" {{ old('tipo_servico') === 'troca_oleo' ? 'selected' : '' }}>Troca de óleo</option>
                            <option value="funilaria" {{ old('tipo_servico') === 'funilaria' ? 'selected' : '' }}>Funilaria</option>
                        </select>
                    </label>
                    @error('tipo_servico') <p class="erro">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label>Preço base (R$)
                        <input type="text" name="preco_base" value="{{ old('preco_base', '100') }}">
                    </label>
                    @error('preco_base') <p class="erro">{{ $message }}</p> @enderror
                </div>
            </div>

            <label>Descrição
                <input type="text" name="descricao" value="{{ old('descricao') }}" placeholder="Ex.: Revisão preventiva de 10.000 km">
            </label>
            @error('descricao') <p class="erro">{{ $message }}</p> @enderror

            <div class="opcoes-servico" data-tipo="revisao">
                <label>Nível da revisão
                    <select name="nivel">
                        <option value="basica" {{ old('nivel', 'basica') === 'basica' ? 'selected' : '' }}>Básica (preço base)</option>
                        <option value="completa" {{ old('nivel') === 'completa' ? 'selected' : '' }}>Completa (+50%)</option>
                    </select>
                </label>
                @error('nivel') <p class="erro">{{ $message }}</p> @enderror
            </div>

            <div class="opcoes-servico campos duas-colunas" data-tipo="troca_oleo">
                <div>
                    <label>Litros de óleo
                        <input type="text" name="litros" value="{{ old('litros', '4') }}">
                    </label>
                    @error('litros') <p class="erro">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label>Preço por litro (R$)
                        <input type="text" name="preco_litro" value="{{ old('preco_litro', '35') }}">
                    </label>
                    @error('preco_litro') <p class="erro">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="opcoes-servico campos duas-colunas" data-tipo="funilaria">
                <div>
                    <label>Horas de trabalho
                        <input type="text" name="horas" value="{{ old('horas', '2') }}">
                    </label>
                    @error('horas') <p class="erro">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label>Valor por hora (R$)
                        <input type="text" name="valor_hora" value="{{ old('valor_hora', '80') }}">
                    </label>
                    @error('valor_hora') <p class="erro">{{ $message }}</p> @enderror
                </div>
            </div>
        </section>

        <div class="acoes">
            <button class="botao" type="submit">Salvar ordem de serviço</button>
            <a class="botao secundario" href="{{ route('ordens.index') }}">Cancelar</a>
        </div>
    </form>
@endsection

@push('scripts')
<script>
for (const seletor of document.querySelectorAll('.seletor-servico')) {
    const formulario = seletor.closest('form');
    const atualizar = () => {
        for (const grupo of formulario.querySelectorAll('.opcoes-servico')) {
            const ativo = grupo.dataset.tipo === seletor.value;
            grupo.hidden = !ativo;
            for (const campo of grupo.querySelectorAll('input, select')) {
                campo.disabled = !ativo;
            }
        }
    };
    seletor.addEventListener('change', atualizar);
    atualizar();
}
</script>
@endpush