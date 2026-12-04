@extends('layouts.app')

@section('titulo', 'Ordens de serviço')

@section('conteudo')
    <div class="linha-titulo titulo-pagina">
        <div>
            <div class="eyebrow">ACOMPANHAMENTO</div>
            <h1>Ordens de serviço</h1>
            <p>Consulte valores, veículos e andamento de cada ordem.</p>
        </div>
        <a class="botao" href="{{ route('ordens.create') }}">+ Nova ordem</a>
    </div>

    <section class="cartao">
        @if (empty($ordens))
            <p>Não há ordens cadastradas.</p>
        @else
            <div class="tabela-rolagem">
                <table>
                    <thead>
                        <tr>
                            <th>Ordem</th>
                            <th>Cliente</th>
                            <th>Veículo</th>
                            <th>Serviços</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($ordens as $itemOrdem)
                            <tr>
                                <td><strong>#{{ $itemOrdem['id'] }}</strong></td>
                                <td>{{ $itemOrdem['cliente']['nome'] }}</td>
                                <td>
                                    {{ $itemOrdem['veiculo']['modelo'] }}
                                    <small>{{ $itemOrdem['veiculo']['placa'] }}</small>
                                </td>
                                <td>{{ count($itemOrdem['servicos']) }}</td>
                                <td>R$ {{ number_format($itemOrdem['total'], 2, ',', '.') }}</td>
                                <td><span class="etiqueta {{ $itemOrdem['status'] }}">{{ $itemOrdem['status'] }}</span></td>
                                <td><a href="{{ route('ordens.show', $itemOrdem['id']) }}">Abrir</a></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
@endsection