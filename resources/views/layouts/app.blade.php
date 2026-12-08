<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('titulo') · Áurea Imobiliária</title>

    <link rel="icon" type="image/png" href="{{ asset('imagens/logo.png') }}">
    <link rel="stylesheet" href="{{ asset('css/estilo.css') }}">
    <link rel="stylesheet" href="{{ asset('css/marca.css') }}">
    <link rel="stylesheet" href="{{ asset('css/contactos.css') }}">
    <link rel="stylesheet" href="{{ asset('css/animacoes.css') }}">
<script defer src="{{ asset('js/animacoes.js') }}"></script>
<link rel="stylesheet" href="{{ asset('css/entrada-aurea.css') }}">
<script defer src="{{ asset('js/entrada-aurea.js') }}" data-logo="{{ asset('imagens/logo.png') }}"></script>
</head>
<body>
    @include('partials.menu')

    <main class="conteudo">
        @yield('conteudo')
    </main>

    @include('partials.rodape')
</body>
</html>
