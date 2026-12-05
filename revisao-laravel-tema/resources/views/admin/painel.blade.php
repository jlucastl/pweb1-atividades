@extends('layouts.app')

@section('titulo', 'Painel Administrativo')

@section('conteudo')
    <h1>Painel Administrativo — Oficina Mecânica</h1>

    <p>Total de ordens cadastradas: <strong>{{ count($cadastrados) }}</strong></p>

    <h2>Quantidade por tipo</h2>
    <ul>
        @forelse ($porTipo as $tipo => $qtd)
            <li>{{ $tipo }}: {{ $qtd }}</li>
        @empty
            <li>Nenhum item cadastrado na sessão.</li>
        @endforelse
    </ul>

    <form method="POST" action="{{ route('admin.limpar') }}">
        @csrf
        <button type="submit" class="botao">Limpar cadastros</button>
    </form>

    <p><a href="{{ route('admin.ajuda') }}">Ver página de ajuda do admin</a></p>
@endsection