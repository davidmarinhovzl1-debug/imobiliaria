@extends('layouts.app')

@section('titulo', $concelho->nome)

@section('conteudo')
    <link rel="stylesheet" href="{{ asset('css/concelhos.css') }}">

    <a class="voltar-concelhos" href="{{ route('concelhos.index') }}">
        &#8592; Voltar aos concelhos
    </a>

    <section class="banner-concelhos banner-local">
        <span class="banner-etiqueta">
            DISTRITO DE {{ mb_strtoupper($concelho->distrito) }}
        </span>

        <h1>{{ $concelho->nome }}</h1>

        <p>Descubra a nossa seleção de imóveis neste concelho.</p>
    </section>

    <div class="cabecalho-imoveis">
        <div>
            <span class="subtitulo-secao">ENCONTRE O SEU ESPAÇO</span>

            <h2 class="titulo-imoveis">
                Imóveis em {{ $concelho->nome }}
            </h2>

            <p class="texto-secundario">
                Explore as propriedades disponíveis nesta localização.
            </p>
        </div>

        <span class="total-imoveis">
            {{ $concelho->imoveis->count() }}
            {{ $concelho->imoveis->count() === 1 ? 'imóvel disponível' : 'imóveis disponíveis' }}
        </span>
    </div>

    <nav class="filtros">
        <a class="ativo" href="{{ route('concelhos.show', $concelho) }}">
            Todos
        </a>

        <a href="{{ route('imoveis.index', ['concelho' => $concelho->id, 'finalidade' => 'venda']) }}">
            Venda
        </a>

        <a href="{{ route('imoveis.index', ['concelho' => $concelho->id, 'finalidade' => 'arrendamento']) }}">
            Arrendamento
        </a>
    </nav>

    <div class="grelha">
        @forelse ($concelho->imoveis as $imovel)
            <x-cartao-imovel :imovel="$imovel" />
        @empty
            <div class="sem-resultados">
                <h3>Este concelho ainda não tem imóveis.</h3>

                <p>Explore as propriedades disponíveis noutros concelhos.</p>

                <a class="botao-detalhes" href="{{ route('concelhos.index') }}">
                    Explorar concelhos
                </a>
            </div>
        @endforelse
    </div>

    <a class="botao-detalhes outros-concelhos" href="{{ route('concelhos.index') }}">
        Explorar outros concelhos
    </a>
@endsection