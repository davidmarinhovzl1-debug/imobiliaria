@extends('layouts.app')

@section('titulo', 'Imóveis')

@section('conteudo')
    <h1>Imóveis</h1>

    <nav class="filtros">
        <a href="{{ route('imoveis.index') }}" @class(['ativo' => ! $finalidade])>Todos</a>
        <a href="{{ route('imoveis.index', ['finalidade' => 'venda']) }}" @class(['ativo' => $finalidade === 'venda'])>Venda</a>
        <a href="{{ route('imoveis.index', ['finalidade' => 'arrendamento']) }}" @class(['ativo' => $finalidade === 'arrendamento'])>Arrendamento</a>
    </nav>

    <div class="grelha">
        @forelse ($imoveis as $imovel)
            <x-cartao-imovel :imovel="$imovel" />
        @empty
            <p>Não há imóveis para este filtro.</p>
        @endforelse
    </div>
@endsection
