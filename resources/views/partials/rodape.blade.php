<footer class="rodape">
    <div class="rodape-marca">
        <img src="{{ asset('imagens/logo.png') }}"
             alt="Áurea Imobiliária">

        <p>Encontre o lugar onde começa a sua história.</p>
    </div>

    <div class="rodape-links">
        <a href="{{ route('imoveis.index') }}">Imóveis</a>
        <a href="{{ route('concelhos.index') }}">Concelhos</a>
        <a href="{{ route('contactos.index') }}">Contactos</a>
    </div>

    <div class="rodape-contactos">
        <span>{{ config('aurea.telefone') }}</span>
        <span>{{ config('aurea.email') }}</span>
        <small>Contactos de um projeto académico · Email ilustrativo</small>
    </div>

    <div class="rodape-creditos">
        <p>© 2026 Áurea Imobiliária</p>
        <p>Projeto académico · Programação Web - Servidor I</p>
    </div>
</footer>
