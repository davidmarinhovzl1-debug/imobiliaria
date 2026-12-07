@extends('layouts.app')

@section('titulo', $concelho->nome)

@section('conteudo')
    <h1>{{ $concelho->nome }}</h1>
    <p>Distrito de {{ $concelho->distrito }}</p>

    <div class="grelha">
        @forelse ($concelho->imoveis as $imovel)
            <x-cartao-imovel :imovel="$imovel" />
        @empty
            <p>Este concelho ainda não tem imóveis.</p>
        @endforelse
    </div>
@endsection
