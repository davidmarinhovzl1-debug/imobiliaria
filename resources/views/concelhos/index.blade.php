@extends('layouts.app')

@section('titulo', 'Concelhos')

@section('conteudo')
    <link rel="stylesheet" href="{{ asset('css/concelhos.css') }}">

    @php
        $fotografias = [
            'porto' => [
                'autor' => 'Jason Rogers',
                'fonte' => 'https://commons.wikimedia.org/wiki/File:Panorama_do_Porto_e_do_rio_Douro.jpg',
                'licenca' => 'https://creativecommons.org/licenses/by/2.0/',
                'tipo' => 'CC BY 2.0'
            ],
            'vila-nova-de-gaia' => [
                'autor' => 'Jonik',
                'fonte' => 'https://commons.wikimedia.org/wiki/File:Vila_Nova_de_Gaia_seen_from_Porto.jpg',
                'licenca' => 'https://creativecommons.org/licenses/by-sa/2.5/',
                'tipo' => 'CC BY-SA 2.5'
            ],
            'matosinhos' => [
                'autor' => 'Balou46',
                'fonte' => 'https://commons.wikimedia.org/wiki/File:PT-matosin-praia.jpg',
                'licenca' => 'https://creativecommons.org/licenses/by-sa/4.0/',
                'tipo' => 'CC BY-SA 4.0'
            ],
            'braga' => [
                'autor' => 'Palickap',
                'fonte' => 'https://commons.wikimedia.org/wiki/File:Braga,_Avenida_da_Liberdade_(1).jpg',
                'licenca' => 'https://creativecommons.org/licenses/by-sa/4.0/',
                'tipo' => 'CC BY-SA 4.0'
            ]
        ];
    @endphp

    <section class="banner-concelhos">
        <span class="banner-etiqueta">DESCUBRA NOVOS LUGARES</span>
        <h1>Explore os nossos concelhos</h1>
        <p>Encontre o lugar ideal para começar uma nova etapa da sua vida.</p>
    </section>

    <div class="cabecalho-imoveis">
        <div>
            <span class="subtitulo-secao">ESCOLHA A SUA LOCALIZAÇÃO</span>
            <h2 class="titulo-imoveis">Onde pretende viver?</h2>
            <p class="texto-secundario">
                Descubra os imóveis disponíveis em cada concelho.
            </p>
        </div>

        <span class="total-imoveis">
            {{ $concelhos->count() }} concelhos
        </span>
    </div>

    <div class="grelha-concelhos">
        @foreach ($concelhos as $concelho)
            @php
                $nomeImagem = \Illuminate\Support\Str::slug($concelho->nome);
                $imagem = 'imagens/concelhos/' . $nomeImagem . '.jpg';
                $credito = $fotografias[$nomeImagem] ?? null;
            @endphp

            <article class="cartao-concelho">
                <a class="imagem-concelho" href="{{ route('concelhos.show', $concelho) }}">
                    @if (file_exists(public_path($imagem)))
                        <img src="{{ asset($imagem) }}"
                             alt="{{ $concelho->nome }}"
                             loading="lazy">
                    @endif

                    <span class="distrito-concelho">
                        Distrito de {{ $concelho->distrito }}
                    </span>
                </a>

                <div class="corpo-concelho">
                    <h2>
                        <a href="{{ route('concelhos.show', $concelho) }}">
                            {{ $concelho->nome }}
                        </a>
                    </h2>

                    <p class="quantidade-concelho">
                        <strong>{{ $concelho->imoveis_count }}</strong>
                        {{ $concelho->imoveis_count == 1 ? 'imóvel disponível' : 'imóveis disponíveis' }}
                    </p>

                    <a class="botao-detalhes" href="{{ route('concelhos.show', $concelho) }}">
                        Explorar imóveis &#8594;
                    </a>

                    @if ($credito && file_exists(public_path($imagem)))
                        <p class="credito-foto">
                            Fotografia:
                            <a href="{{ $credito['fonte'] }}" target="_blank" rel="noopener noreferrer">
                                {{ $credito['autor'] }}
                            </a>
                            ·
                            <a href="{{ $credito['licenca'] }}" target="_blank" rel="noopener noreferrer">
                                {{ $credito['tipo'] }}
                            </a>
                            · Enquadramento ajustado
                        </p>
                    @endif
                </div>
            </article>
        @endforeach
    </div>
@endsection