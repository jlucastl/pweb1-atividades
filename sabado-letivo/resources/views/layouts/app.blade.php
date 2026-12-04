<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titulo', 'Oficina Mecânica') | Oficina Mecânica</title>
    <link rel="stylesheet" href="{{ asset('estilo.css') }}">
</head>
<body>
<header class="cabecalho">
    <div class="container barra">
        <a class="marca" href="{{ route('inicio') }}"><span class="logo">⚙</span> Oficina Mecânica</a>
        <nav aria-label="Navegação principal">
            <a class="{{ request()->routeIs('inicio') ? 'ativo' : '' }}" href="{{ route('inicio') }}">Início</a>
            <a class="{{ request()->routeIs('ordens.index', 'ordens.show') ? 'ativo' : '' }}" href="{{ route('ordens.index') }}">Ordens</a>
            <a class="{{ request()->routeIs('ordens.create') ? 'ativo' : '' }}" href="{{ route('ordens.create') }}">Nova ordem</a>
            <a class="{{ request()->routeIs('sobre') ? 'ativo' : '' }}" href="{{ route('sobre') }}">Sobre</a>
        </nav>
    </div>
</header>

<main class="container conteudo">
    @if ($errors->any())
        <div class="alerta erro" role="alert">
            {{ $errors->first() }}
        </div>
    @endif

    @if (session('erro'))
        <div class="alerta erro" role="alert">
            {{ session('erro') }}
        </div>
    @endif

    @if (session('sucesso'))
        <div class="alerta sucesso" role="status">
            {{ session('sucesso') }}
        </div>
    @endif

    @yield('conteudo')
</main>

<footer class="rodape">
    <div class="container">
        <span>Oficina Mecânica · Programação Web I</span>
        <a href="{{ route('ordens.json') }}">Dados em JSON</a>
    </div>
</footer>

<script>
for (const seletor of document.querySelectorAll('.seletor-servico')) {
    const formulario = seletor.closest('form');
    const atualizar = () => {
        for (const grupo of formulario.querySelectorAll('.opcoes-servico')) {
            const ativo = grupo.dataset.tipo === seletor.value;
            grupo.hidden = !ativo;
            for (const campo of grupo.querySelectorAll('input, select')) {
                campo.disabled = !ativo;
            }
        }
    };
    seletor.addEventListener('change', atualizar);
    atualizar();
}
</script>
</body>
</html>