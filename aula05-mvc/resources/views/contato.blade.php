@extends('layouts.app')

@section('titulo', 'Contato')

@section('conteudo')
    <div class="titulo-pagina">
        <div class="eyebrow">ATENDIMENTO</div>
        <h1>Contato</h1>
        <p>Canais de atendimento da Oficina Mecânica.</p>
    </div>

    <section class="cartao">
        <h2>Fale com a equipe</h2>
        <p><strong>Telefone / WhatsApp:</strong> (85) 99999-9999</p>
        <p><strong>E-mail:</strong> contato@oficinamecanica.local</p>
        <p><strong>Horário:</strong> Segunda a sábado, das 8h às 18h.</p>
        <div class="acoes">
            <a class="botao secundario" href="{{ route('sobre') }}">Sobre o sistema</a>
        </div>
    </section>
@endsection