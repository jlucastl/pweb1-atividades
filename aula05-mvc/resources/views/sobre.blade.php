@extends('layouts.app')

@section('titulo', 'Sobre o sistema')

@section('conteudo')
    <div class="titulo-pagina">
        <div class="eyebrow">PROJETO ACADÊMICO</div>
        <h1>Sobre o sistema</h1>
        <p>Projeto de Programação Web I: Sistema Web da Oficina Mecânica em Laravel.</p>
    </div>

    <section class="cartao">
        <h2>O que este sistema faz?</h2>
        <p>Permite gerenciar serviços de oficina (revisão, troca de óleo e funilaria) e montar ordens de serviço associadas a clientes e veículos.</p>

        <h2>Conceitos de POO aplicados</h2>
        <p>
            <strong>Herança:</strong> <code>Revisao</code>, <code>TrocaOleo</code> e <code>Funilaria</code> estendem <code>Servico</code>.
            <strong>Polimorfismo:</strong> cada serviço calcula seu valor final em <code>calcularValor()</code>.
            <strong>Composição:</strong> <code>OrdemServico</code> agrega <code>Veiculo</code> e uma lista de <code>Servico</code>.
            <strong>Encapsulamento:</strong> atributos privados acessados por getters.
        </p>
    </section>
@endsection