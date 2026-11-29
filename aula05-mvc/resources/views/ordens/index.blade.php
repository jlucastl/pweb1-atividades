@extends('layouts.app')

@section('titulo', 'Ordens de serviço')

@section('conteudo')
    <div class="linha-titulo titulo-pagina">
        <div>
            <div class="eyebrow">ACOMPANHAMENTO</div>
            <h1>Ordens de serviço</h1>
            <p>Consulte valores, veículos e andamento de cada atendimento.</p>
        </div>
        <a class="botao" href="{{ route('ordens.create') }}">+ Nova ordem</a>
    </div>

    <section class="cartao">
        @if (count($ordens) === 0)
            <p>Nenhuma ordem de serviço cadastrada ainda.</p>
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
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($ordens as $indice => $ordem)
                            <tr>
                                <td><strong>#{{ $ordem->getId() }}</strong></td>
                                <td>{{ $ordem->getVeiculo()->getCliente()->getNome() }}</td>
                                <td>
                                    {{ $ordem->getVeiculo()->getModelo() }}
                                    <small>{{ $ordem->getVeiculo()->getPlaca() }}</small>
                                </td>
                                <td>{{ count($ordem->getServicos()) }}</td>
                                <td><strong>R$ {{ number_format($ordem->calcularTotal(), 2, ',', '.') }}</strong></td>
                                <td><span class="etiqueta {{ $ordem->getStatus() }}">{{ $ordem->getStatus() }}</span></td>
                                <td>
                                    <a href="{{ route('ordens.show', $indice) }}">Abrir</a>
                                    &nbsp;
                                    <form method="POST" action="{{ route('ordens.destroy', $indice) }}" class="form-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="botao perigo">Excluir</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
@endsection