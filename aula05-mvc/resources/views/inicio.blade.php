@extends('layouts.app')

@section('titulo', 'Início')

@section('conteudo')
    <section class="hero">
        <div>
            <div class="eyebrow">CONTROLE DE OFICINA</div>
            <h1>Organize os serviços de cada veículo.</h1>
            <p>Cadastre clientes, veículos, serviços mecânicos e acompanhe suas ordens de serviço em um só lugar.</p>
            <div class="acoes">
                <a class="botao" href="{{ route('sobre') }}">Sobre o sistema</a>
                <a class="botao secundario" href="{{ route('contato') }}">Fale conosco</a>
            </div>
        </div>
        <div class="painel-hero" aria-hidden="true">
            <span>⚙</span>
            <strong>Serviço bem feito começa com organização.</strong>
        </div>
    </section>
@endsection