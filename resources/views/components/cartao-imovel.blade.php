@props(['imovel'])

<article class="cartao">
    <x-etiqueta :tipo="$imovel->finalidade">{{ ucfirst($imovel->finalidade) }}</x-etiqueta>
    <h2><a href="{{ route('imoveis.show', $imovel) }}">{{ $imovel->titulo }}</a></h2>
    <p>
        <a href="{{ route('concelhos.show', $imovel->concelho) }}">{{ $imovel->concelho->nome }}</a>
        · {{ $imovel->tipologia ?? 'Sem tipologia' }} · {{ $imovel->area }} m²
    </p>
    <p class="preco">{{ number_format($imovel->preco, 0, ',', ' ') }} €{{ $imovel->finalidade === 'arrendamento' ? ' / mês' : '' }}</p>
</article>
