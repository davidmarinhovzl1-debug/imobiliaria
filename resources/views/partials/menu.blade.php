<header class="topo">
    <a class="marca" href="{{ route('imoveis.index') }}">
        <img class="logo-marca"
             src="{{ asset('imagens/logo.png') }}"
             alt="Áurea Imobiliária">
    </a>

    <nav>
        <a href="{{ route('imoveis.index') }}"
           @class(['ativo' => request()->routeIs('imoveis.*')])>
            Imóveis
        </a>

        <a href="{{ route('concelhos.index') }}"
           @class(['ativo' => request()->routeIs('concelhos.*')])>
            Concelhos
        </a>
        <a href="{{ route('contactos.index') }}"
           @class(['ativo' => request()->routeIs('contactos.*')])>
            Contactos
        </a>
    </nav>
</header>
