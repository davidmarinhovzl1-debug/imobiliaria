<header class="topo">
    <a class="marca" href="{{ route('inicio') }}">Imobiliária</a>
    <nav>
        <a href="{{ route('imoveis.index') }}" @class(['ativo' => request()->routeIs('imoveis.*')])>Imóveis</a>
        <a href="{{ route('concelhos.index') }}" @class(['ativo' => request()->routeIs('concelhos.*')])>Concelhos</a>
    </nav>
</header>
