
@props(['imovel'])

<article class="cartao">
    @if (file_exists(public_path('imagens/imoveis/' . $imovel->id . '/1.jpg')))
        <a href="{{ route('imoveis.show', $imovel) }}">
            <img class="foto-imovel"
                 src="{{ asset('imagens/imoveis/' . $imovel->id . '/1.jpg') }}"
                 alt="{{ $imovel->titulo }}">
        </a>
    @else
        <div class="sem-foto">Fotografia indisponível</div>
    @endif

    <x-etiqueta :tipo="$imovel->finalidade">
        {{ ucfirst($imovel->finalidade) }}
    </x-etiqueta>

    <h2>
        <a href="{{ route('imoveis.show', $imovel) }}">
            {{ $imovel->titulo }}
        </a>
    </h2>

    <p>
        <a href="{{ route('concelhos.show', $imovel->concelho) }}">
            {{ $imovel->concelho->nome }}
        </a>
        · {{ $imovel->tipologia ?? 'Sem tipologia' }}
        · {{ $imovel->area }} m²
    </p>

    <p class="preco">
        {{ number_format($imovel->preco, 0, ',', ' ') }} €
        {{ $imovel->finalidade === 'arrendamento' ? ' / mês' : '' }}
    </p>

    <a class="botao-detalhes" href="{{ route('imoveis.show', $imovel) }}">
        Ver detalhes
    </a>
</article>
