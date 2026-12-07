@extends('layouts.app')

@section('titulo', 'Concelhos')

@section('conteudo')
    <h1>Concelhos</h1>

    <div class="grelha">
        @foreach ($concelhos as $concelho)
            <article class="cartao">
                <h2><a href="{{ route('concelhos.show', $concelho) }}">{{ $concelho->nome }}</a></h2>
                <p>Distrito de {{ $concelho->distrito }} · Imóveis: {{ $concelho->imoveis_count }}</p>
            </article>
        @endforeach
    </div>
@endsection
