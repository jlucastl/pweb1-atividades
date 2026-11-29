@extends('layouts.app')

@section('titulo', 'Serviços')

@section('conteudo')
    <div class="titulo-pagina">
        <div class="eyebrow">CATÁLOGO DA OFICINA</div>
        <h1>Serviços disponíveis</h1>
        <p>Tabela de serviços básicos e de destaque da oficina.</p>
    </div>

    <section class="cartao">
        <div class="tabela-rolagem">
            <table>
                <thead>
                    <tr>
                        <th>Serviço</th>
                        <th>Preço</th>
                        <th>Categoria</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($servicos as $servico)
                        <tr>
                            <td>{{ $servico['nome'] }}</td>
                            <td>R$ {{ number_format($servico['preco'], 2, ',', '.') }}</td>
                            <td>
                                @if ($servico['preco'] > 30)
                                    <span class="etiqueta aberta">Destaque</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3">Nenhum serviço cadastrado.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection