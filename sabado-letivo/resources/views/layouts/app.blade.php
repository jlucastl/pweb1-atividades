<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('titulo', 'Oficina Mecânica')</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 820px; margin: 24px auto; padding: 0 16px; line-height: 1.5; }
        nav { margin-bottom: 20px; padding-bottom: 10px; border-bottom: 1px solid #ccc; }
        nav a { margin-right: 14px; text-decoration: none; color: #0b5ed7; font-weight: bold; }
        footer { margin-top: 32px; padding-top: 10px; border-top: 1px solid #ccc; color: #555; font-size: 0.9rem; }
        .sucesso { background: #d1e7dd; color: #0f5132; padding: 10px 14px; border-radius: 4px; margin-bottom: 16px; }
        small.erro { color: #b02a37; display: block; margin-top: -10px; margin-bottom: 10px; }
    </style>
</head>
<body>
    @include('partials.menu')

    @if (session('sucesso'))
        <div class="sucesso">{{ session('sucesso') }}</div>
    @endif

    <main>
        @yield('conteudo')
    </main>

    <footer>
        Desenvolvido por SEU NOME AQUI — Programação Web I (IFCE Boa Viagem)
    </footer>
</body>
</html>