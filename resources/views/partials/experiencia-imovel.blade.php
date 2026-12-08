@php
    $localizacoes = [
        1 => ['Fluvial, Porto', 41.1521, -8.6552],
        2 => ['Monte dos Burgos, Porto', 41.1766, -8.6281],
        3 => ['Trindade, Porto', 41.1523, -8.6094],
        4 => ['Rua de Camões, Porto', 41.1563, -8.6099],
        5 => ['Campo 24 de Agosto, Porto', 41.1488, -8.5987],
        6 => ['Senhora do Monte, Pedroso', 41.0835, -8.5845],
        7 => ['Canidelo, Vila Nova de Gaia', 41.1242, -8.6485],
        8 => ['São Mamede de Infesta', 41.1912, -8.6106],
        9 => ['São Victor, Braga', 41.5527, -8.4135],
        10 => ['Matosinhos Sul', 41.1797, -8.6911],
    ];

    $local = $localizacoes[$imovel->id] ?? null;
@endphp

@if ($local)
    @php
        [$zona, $latitude, $longitude] = $local;

        $limites = implode(',', [
            $longitude - 0.008,
            $latitude - 0.005,
            $longitude + 0.008,
            $latitude + 0.005,
        ]);
    @endphp

    <section class="localizacao-mapa">
        <span class="subtitulo-secao">EXPLORE A ENVOLVENTE</span>

        <h2>Localização do imóvel</h2>

        <p>{{ $zona }}</p>

        <div class="mapa-interativo">
            <iframe
                title="Mapa da zona de {{ $zona }}"
                loading="lazy"
                src="https://www.openstreetmap.org/export/embed.html?bbox={{ $limites }}&amp;layer=mapnik&amp;marker={{ $latitude }},{{ $longitude }}">
            </iframe>
        </div>

        <p class="aviso-mapa">
            Localização aproximada. O marcador indica uma referência
            na zona do imóvel, não a sua morada exata.
        </p>

        <a class="botao-detalhes abrir-mapa"
           href="https://www.openstreetmap.org/?mlat={{ $latitude }}&amp;mlon={{ $longitude }}#map=16/{{ $latitude }}/{{ $longitude }}"
           target="_blank"
           rel="noopener noreferrer">
            Explorar localização &#8599;
        </a>
    </section>
@endif