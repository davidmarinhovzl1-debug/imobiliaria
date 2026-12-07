@extends('layouts.app')

@section('titulo', 'Página não encontrada')

@section('conteudo')
    <h1>404 · Página não encontrada</h1>
    <p>O endereço ou o registo que procuras não existe.</p>
    <p><a href="{{ route('imoveis.index') }}">Ver os imóveis</a></p>
@endsection
