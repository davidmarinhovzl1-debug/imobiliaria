@extends('layouts.app')

@section('titulo', 'Imóveis')

@section('conteudo')
@include('partials.mapa-imoveis')
    <section class="banner">
        <span class="banner-etiqueta">O SEU PRÓXIMO CAPÍTULO COMEÇA AQUI</span>

        <h1>Encontre a sua próxima casa</h1>

        <p>Descubra imóveis exclusivos para venda e arrendamento.</p>

        <form class="pesquisa" action="{{ route('imoveis.index') }}" method="GET">
            <select name="finalidade" aria-label="Finalidade">
                <option value="">Comprar ou arrendar</option>
                <option value="venda" @selected($finalidade === 'venda')>Comprar</option>
                <option value="arrendamento" @selected($finalidade === 'arrendamento')>Arrendar</option>
            </select>

            <select name="concelho" aria-label="Concelho">
                <option value="">Todos os concelhos</option>

                @foreach ($concelhos as $local)
                    <option value="{{ $local->id }}" @selected($concelho === $local->id)>
                        {{ $local->nome }}
                    </option>
                @endforeach
            </select>

            <button type="submit">Pesquisar imóveis</button>
        </form>
    </section>

    <div class="cabecalho-imoveis">
        <div>
            <span class="subtitulo-secao">ENCONTRE O SEU ESPAÇO</span>
            <h2 class="titulo-imoveis">Imóveis disponíveis</h2>
            <p class="texto-secundario">Explore a nossa seleção de propriedades.</p>
        </div>

        <span class="total-imoveis">
            {{ $imoveis->count() }}
            {{ $imoveis->count() === 1 ? 'imóvel encontrado' : 'imóveis encontrados' }}
        </span>
    </div>

    <nav class="filtros">
        <a href="{{ route('imoveis.index', ['concelho' => $concelho ?: null]) }}" @class(['ativo' => ! $finalidade])>Todos</a>

        <a href="{{ route('imoveis.index', ['finalidade' => 'venda', 'concelho' => $concelho ?: null]) }}" @class(['ativo' => $finalidade === 'venda'])>Venda</a>

        <a href="{{ route('imoveis.index', ['finalidade' => 'arrendamento', 'concelho' => $concelho ?: null]) }}" @class(['ativo' => $finalidade === 'arrendamento'])>Arrendamento</a>

        @if ($finalidade || $concelho)
            <a class="limpar-filtros" href="{{ route('imoveis.index') }}">Limpar filtros</a>
        @endif
    </nav>

    <div class="grelha">
        @forelse ($imoveis as $imovel)
            <x-cartao-imovel :imovel="$imovel" />
        @empty
            <div class="sem-resultados">
                <h3>Não foram encontrados imóveis.</h3>
                <p>Experimente selecionar outra finalidade ou outro concelho.</p>
                <a class="botao-detalhes" href="{{ route('imoveis.index') }}">
                    Ver todos os imóveis
                </a>
            </div>
        @endforelse
    </div>
@endsection