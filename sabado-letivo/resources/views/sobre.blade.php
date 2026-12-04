@extends('layouts.app')

@section('titulo', 'Sobre o sistema')

@section('conteudo')
    <div class="titulo-pagina">
        <div class="eyebrow">PROJETO ACADÊMICO</div>
        <h1>Sobre o sistema</h1>
        <p>Projeto de Programação Web I: Sistema Web Orientado a Objetos em PHP migrado para Laravel.</p>
    </div>

    <section class="cartao">
        <h2>O que este sistema faz?</h2>
        <p>Permite cadastrar uma ordem associada a um veículo e a um cliente, adicionar serviços de diferentes tipos, calcular o total e concluir o atendimento.</p>

        <h2>Onde entram os conceitos de POO?</h2>
        <p><strong>Herança:</strong> Revisao, TrocaOleo e Funilaria estendem Servico. <strong>Polimorfismo:</strong> cada serviço calcula seu valor de maneira diferente. <strong>Composição:</strong> OrdemServico guarda uma lista de objetos Servico. <strong>Encapsulamento:</strong> os atributos são privados e acessados por getters.</p>

        <h2>Camada web</h2>
        <p>As páginas usam rotas do Laravel com templates Blade, formulários protegidos por <code>@csrf</code> e a API JSON de leitura em <a href="{{ route('ordens.json') }}"><code>/api/ordens</code></a>. As ordens ficam salvas em <code>storage/app/ordens.json</code>.</p>
    </section>
@endsection