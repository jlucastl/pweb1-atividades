@extends('layouts.app')

@section('titulo', 'Página não encontrada')

@section('conteudo')
    <section class="cartao destaque">
        <div class="eyebrow">ERRO 404</div>
        <h1>Não encontramos o que você procura</h1>
        <p>A página ou a ordem de serviço informada não existe.</p>
        <a class="botao" href="{{ route('ordens.index') }}">Ver ordens cadastradas</a>
    </section>
@endsection