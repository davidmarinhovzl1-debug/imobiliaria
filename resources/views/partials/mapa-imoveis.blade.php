@php
    $coordenadasMapa = [
        1 => [41.1521, -8.6552],
        2 => [41.1766, -8.6281],
        3 => [41.1523, -8.6094],
        4 => [41.1563, -8.6099],
        5 => [41.1488, -8.5987],
        6 => [41.0835, -8.5845],
        7 => [41.1242, -8.6485],
        8 => [41.1912, -8.6106],
        9 => [41.5527, -8.4135],
        10 => [41.1797, -8.6911],
    ];
    $pontosMapa = [];
    foreach ($imoveis as $itemMapa) {
        if (!isset($coordenadasMapa[$itemMapa->id])) {
            continue;
        }
        $fotoMapa = 'imagens/imoveis/' . $itemMapa->id . '/1.jpg';
        $pontosMapa[] = [
            'titulo' => $itemMapa->titulo,
            'concelho' => $itemMapa->concelho->nome,
            'tipologia' => $itemMapa->tipologia ?? 'Sem tipologia',
            'finalidade' => $itemMapa->finalidade,
            'preco' => number_format($itemMapa->preco, 0, ',', ' ') . ' €' . ($itemMapa->finalidade === 'arrendamento' ? ' / mês' : ''),
            'foto' => is_file(public_path($fotoMapa)) ? asset($fotoMapa) : null,
            'url' => route('imoveis.show', $itemMapa),
            'coordenadas' => $coordenadasMapa[$itemMapa->id],
        ];
    }
@endphp

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/leaflet.css">
<link rel="stylesheet" href="{{ asset('css/mapa-imoveis.css') }}">

<section id="aurea-mapa-geral" aria-label="Mapa dos imóveis" data-imoveis="{{ json_encode($pontosMapa, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE) }}">
    <div class="am-barra">
        <div>
            <span class="am-marca">ÁUREA · LOCALIZAÇÕES</span>
            <h2>Encontre o seu próximo imóvel</h2>
        </div>
        <button type="button" class="am-botao" id="am-alternar" aria-controls="am-painel" aria-expanded="false">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="M20 10c0 5-8 11-8 11S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg>
            <span>Explorar imóveis no mapa</span>
        </button>
    </div>
    <div id="am-painel" hidden>
        <div class="am-opcoes">
            <div class="am-legenda">
                <span><i class="am-venda"></i> Venda</span>
                <span><i class="am-renda"></i> Arrendamento</span>
                <span class="am-total">{{ count($pontosMapa) }} {{ count($pontosMapa) === 1 ? 'imóvel no mapa' : 'imóveis no mapa' }}</span>
            </div>
            <button type="button" class="am-repor" id="am-repor">Ver todos os marcadores</button>
        </div>
        <p id="am-estado" role="status" hidden></p>
        <div id="am-mapa" aria-label="Mapa interativo de imóveis"></div>
        <p class="am-aviso">Localizações aproximadas, não correspondem às moradas exatas. O mapa acompanha os filtros da página.</p>
    </div>
</section>

<script defer src="https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/leaflet.js"></script>
<script defer src="{{ asset('js/mapa-imoveis.js') }}"></script>
