<header class="cabecalho">
    <div class="container barra">
        <a class="marca" href="{{ route('inicio') }}">
            <span class="logo">⚙</span> Oficina Mecânica
        </a>
        <nav aria-label="Navegação principal">
            <a class="{{ request()->routeIs('inicio') ? 'ativo' : '' }}" href="{{ route('inicio') }}">Início</a>
            <a class="{{ request()->routeIs('sobre') ? 'ativo' : '' }}" href="{{ route('sobre') }}">Sobre</a>
            <a class="{{ request()->routeIs('contato') ? 'ativo' : '' }}" href="{{ route('contato') }}">Contato</a>
            <a class="{{ request()->routeIs('ordens.*') ? 'ativo' : '' }}" href="{{ route('ordens.index') }}">Ordens</a>
            <a class="{{ request()->routeIs('servicos.*') ? 'ativo' : '' }}" href="{{ route('servicos.index') }}">Serviços</a>
        </nav>
    </div>
</header>