@extends('layouts.app')

@section('titulo', 'Contactos')

@section('conteudo')
    <section class="contactos-banner">
        <span class="contacto-sobretitulo">ÁUREA IMOBILIÁRIA</span>
        <h1>Estamos aqui para ajudar</h1>
        <p>O próximo capítulo da sua história começa com uma conversa.</p>
    </section>

    <div class="contactos-grelha">
        <aside class="contactos-painel">
            <span class="contacto-sobretitulo">FALE CONNOSCO</span>
            <h2>Vamos conversar</h2>
            <p>Conheça os contactos apresentados nesta demonstração da Áurea Imobiliária.</p>
            <dl class="contactos-dados">
                <div>
                    <dt>Telemóvel</dt>
                    <dd>{{ config('aurea.telefone') }}</dd>
                </div>
                <div>
                    <dt>Email ilustrativo</dt>
                    <dd>{{ config('aurea.email') }}</dd>
                </div>
                <div>
                    <dt>Localização</dt>
                    <dd>Porto, Portugal</dd>
                </div>
            </dl>
            <p class="contactos-nota">A Áurea é uma marca fictícia. Esta página não constitui um serviço imobiliário real.</p>
        </aside>

        <section class="contactos-formulario" aria-labelledby="titulo-formulario">
            <span class="subtitulo-secao">O SEU PRÓXIMO PASSO</span>
            <h2 id="titulo-formulario">Solicitar informações</h2>
            <p>Preencha o formulário com dados fictícios para experimentar o funcionamento da página.</p>

            @if ($imovel)
                <div class="contactos-referencia">
                    <span>Imóvel selecionado · IM-{{ str_pad($imovel->id, 3, '0', STR_PAD_LEFT) }}</span>
                    <a href="{{ route('imoveis.show', $imovel) }}">{{ $imovel->titulo }}</a>
                </div>
            @endif

            @if (session('contacto_estado'))
                <p class="contactos-sucesso" role="status">{{ session('contacto_estado') }}</p>
            @endif

            @if ($errors->any())
                <div class="contactos-erros" role="alert">
                    <strong>Verifique os dados do formulário.</strong>
                    <ul>
                        @foreach ($errors->all() as $erro)
                            <li>{{ $erro }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('contactos.store') }}">
                @csrf
                @if ($imovel)
                    <input type="hidden" name="imovel" value="{{ $imovel->id }}">
                @endif

                <label for="nome">Nome</label>
                <input id="nome" name="nome" type="text" maxlength="100" value="{{ old('nome') }}" placeholder="Nome de exemplo" required>

                <label for="email">Email</label>
                <input id="email" name="email" type="email" maxlength="254" value="{{ old('email') }}" placeholder="nome@example.com" required>

                <label for="mensagem">Mensagem</label>
                <textarea id="mensagem" name="mensagem" rows="6" maxlength="2000" placeholder="Como podemos ajudar?" required>{{ old('mensagem') }}</textarea>

                <p class="contactos-aviso">Demonstração académica: a mensagem não será enviada por email nem guardada permanentemente.</p>
                <button class="contacto-botao" type="submit">Simular pedido &#8594;</button>
            </form>
        </section>
    </div>
@endsection
