@extends('layouts.app')

@section('titulo', 'Serviços')

@section('conteudo')
    <div class="linha-titulo titulo-pagina">
        <div>
            <div class="eyebrow">CATÁLOGO DE SERVIÇOS</div>
            <h1>Serviços da oficina</h1>
            <p>Valores calculados dinamicamente conforme o tipo de serviço.</p>
            <a class="botao" href="{{ route('servicos.create') }}">+ Novo serviço</a>
        </div>
    </div>

    <section class="cartao">
        <div class="tabela-rolagem">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Tipo</th>
                        <th>Descrição</th>
                        <th>Preço base</th>
                        <th>Valor final</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($servicos as $id => $servico)
                        <tr>
                            <td><strong>#{{ $id }}</strong></td>
                            <td><span class="etiqueta aberta">{{ is_object($servico) ? $servico->getNomeTipo() : ($servico['nome'] ?? 'Serviço') }}</span></td>
                            <td>{{ is_object($servico) ? $servico->getDescricao() : ($servico['descricao'] ?? '') }}</td>
                            <td>R$ {{ number_format(is_object($servico) ? $servico->getPrecoBase() : ($servico['preco'] ?? 0), 2, ',', '.') }}</td>
                            <td><strong>R$ {{ number_format(is_object($servico) ? $servico->calcularValor() : ($servico['preco'] ?? 0), 2, ',', '.') }}</strong></td>
                            <td><a href="{{ route('servicos.show', $id) }}">Detalhes</a></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">Nenhum serviço cadastrado.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection