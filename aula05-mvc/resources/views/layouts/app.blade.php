<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titulo') | Oficina Mecânica</title>
    <link rel="stylesheet" href="{{ asset('css/estilo.css') }}">
</head>
<body>
    @include('partials.menu')

    <main class="container conteudo">
        @if (session('sucesso'))
            <div class="alerta sucesso" role="status">{{ session('sucesso') }}</div>
        @endif

        @yield('conteudo')
    </main>

    <footer class="rodape">
        <div class="container">
            <span>Oficina Mecânica · Programação Web I | IFCE Campus Boa Viagem</span>
            <span>Laravel MVC</span>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>