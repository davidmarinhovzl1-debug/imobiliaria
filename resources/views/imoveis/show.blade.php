@extends('layouts.app')

@section('titulo', $imovel->titulo)

@section('conteudo')
    <x-etiqueta :tipo="$imovel->finalidade">{{ ucfirst($imovel->finalidade) }}</x-etiqueta>
    <h1>{{ $imovel->titulo }}</h1>

    <dl class="ficha">
        <dt>Concelho</dt>
        <dd><a href="{{ route('concelhos.show', $imovel->concelho) }}">{{ $imovel->concelho->nome }}</a></dd>
        <dt>Tipologia</dt>
        <dd>{{ $imovel->tipologia ?? 'Sem tipologia' }}</dd>
        <dt>Área</dt>
        <dd>{{ $imovel->area }} m²</dd>
        <dt>Preço</dt>
        <dd>{{ number_format($imovel->preco, 0, ',', ' ') }} €{{ $imovel->finalidade === 'arrendamento' ? ' / mês' : '' }}</dd>
        <dt>Publicado em</dt>
        <dd>{{ $imovel->data_publicacao->format('d/m/Y') }}</dd>
    </dl>

    <p>{{ $imovel->descricao }}</p>
    <p><a href="{{ route('imoveis.index') }}">Voltar à listagem</a></p>
@endsection
