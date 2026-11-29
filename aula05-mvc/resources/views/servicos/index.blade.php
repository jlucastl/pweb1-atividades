@extends('layouts.app')

@section('titulo', 'Serviços')

@section('conteudo')
    <div class="linha-titulo titulo-pagina">
        <div>
            <div class="eyebrow">CATÁLOGO DE SERVIÇOS</div>
            <h1>Serviços da oficina</h1>
            <p>Valores calculados dinamicamente conforme o tipo de serviço.</p>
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
                            <td><span class="etiqueta aberta">{{ $servico->getNomeTipo() }}</span></td>
                            <td>{{ $servico->getDescricao() }}</td>
                            <td>R$ {{ number_format($servico->getPrecoBase(), 2, ',', '.') }}</td>
                            <td><strong>R$ {{ number_format($servico->calcularValor(), 2, ',', '.') }}</strong></td>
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