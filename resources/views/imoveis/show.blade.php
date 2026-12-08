@extends('layouts.app')

@section('titulo', $imovel->titulo)

@section('conteudo')
    <link rel="stylesheet" href="{{ asset('css/detalhe.css') }}">
    <link rel="stylesheet" href="{{ asset('css/experiencia.css') }}">

    @php
        $arrendamento = $imovel->finalidade === 'arrendamento';
        $textoTransformacao = $arrendamento
            ? '✦ Imagine-se a viver aqui'
            : '✦ Descubra o potencial deste imóvel';
        $transformacoes = [
            4 => [['Quarto e casa de banho', 1, '4.jpg']],
            6 => [['Sala de estar e jantar', 2, '6.jpg']],
            7 => [['Sala e cozinha', 2, '7.jpg']],
        ];
        $nomes = [
            4 => [2 => 'Sala', 4 => 'Cozinha', 6 => 'Sala — outra perspetiva', 10 => 'Quarto', 12 => 'Casa de banho'],
            6 => [5 => 'Cozinha', 9 => 'Quarto', 11 => 'Quarto — outra perspetiva', 12 => 'Varanda'],
            7 => [5 => 'Cozinha', 7 => 'Sala', 11 => 'Quarto', 19 => 'Quarto com vista para o jardim', 21 => 'Piscina e terraço', 23 => 'Quarto com varanda', 27 => 'Quarto', 28 => 'Varanda'],
        ];
        $divisoes = $transformacoes[$imovel->id] ?? [];
        $novas = glob(public_path('imagens/transformacoes/' . $imovel->id . '-*.{jpg,jpeg,png,webp}'), GLOB_BRACE) ?: [];
        natsort($novas);
        foreach ($novas as $nova) {
            $ficheiro = basename($nova);
            if (preg_match('/^\d+-(\d+)\.(jpg|jpeg|png|webp)$/i', $ficheiro, $partes)) {
                $numero = (int) $partes[1];
                $nome = $nomes[$imovel->id][$numero] ?? 'Fotografia ' . $numero;
                $divisoes[] = [$nome, $numero, $ficheiro];
            }
        }
        $divisoes = array_values(array_filter($divisoes, fn ($divisao) =>
            is_file(public_path('imagens/imoveis/' . $imovel->id . '/' . $divisao[1] . '.jpg'))
            && is_file(public_path('imagens/transformacoes/' . $divisao[2]))
        ));
        $fotos = glob(public_path('imagens/imoveis/' . $imovel->id . '/*.jpg')) ?: [];
        natsort($fotos);
        $fotos = array_values($fotos);
    @endphp

    <div class="pagina-imovel">
        <a class="voltar-imoveis" href="{{ route('imoveis.index') }}">&#8592; Voltar aos imóveis</a>
        <div class="cabecalho-detalhe">
            <div>
                <x-etiqueta :tipo="$imovel->finalidade">{{ ucfirst($imovel->finalidade) }}</x-etiqueta>
                <h1>{{ $imovel->titulo }}</h1>
                <p class="localizacao-imovel">{{ $imovel->concelho->nome }}, {{ $imovel->concelho->distrito }}</p>
            </div>
            <div class="valor-imovel">
                <span>Preço do imóvel</span>
                <h2 class="preco-detalhe">{{ number_format($imovel->preco, 0, ',', ' ') }} €</h2>
                @if ($arrendamento)
                    <span>Por mês</span>
                @endif
            </div>
        </div>

        @if (count($fotos))
            <div class="galeria">
                @if (count($divisoes))
                    <div class="barra-transformacao">
                        <span class="marca-exclusive">ÁUREA EXCLUSIVE</span>
                        <button type="button" id="botaoTransformacao" class="botao-transformacao" data-texto="{{ $textoTransformacao }}" aria-expanded="false" aria-controls="modoComparacao" onclick="alternarTransformacao()">{{ $textoTransformacao }}</button>
                    </div>
                @endif

                <div id="modoGaleria">
                    <div class="galeria-principal">
                        <img id="fotoPrincipal" src="{{ asset('imagens/imoveis/' . $imovel->id . '/' . basename($fotos[0])) }}" alt="{{ $imovel->titulo }}" onclick="abrirFoto()">
                        @if (count($fotos) > 1)
                            <button type="button" class="seta anterior" aria-label="Fotografia anterior" onclick="mudarFoto(-1)">&#10094;</button>
                            <button type="button" class="seta seguinte" aria-label="Fotografia seguinte" onclick="mudarFoto(1)">&#10095;</button>
                        @endif
                        <div class="contador-fotos" id="contadorFotos">1 / {{ count($fotos) }}</div>
                    </div>
                    <div class="miniaturas" id="miniaturas">
                        @foreach ($fotos as $foto)
                            <img class="miniatura {{ $loop->first ? 'ativa' : '' }}" src="{{ asset('imagens/imoveis/' . $imovel->id . '/' . basename($foto)) }}" alt="Fotografia {{ $loop->iteration }}" onclick="mostrarFoto({{ $loop->index }})">
                        @endforeach
                    </div>
                </div>

                @if (count($divisoes))
                    <div id="modoComparacao" hidden>
                        @if (count($divisoes) > 1)
                            <div class="miniaturas-transformacao" aria-label="Escolher divisão">
                                @foreach ($divisoes as [$nome, $numero, $ficheiro])
                                    <button type="button" class="miniatura-transformacao {{ $loop->first ? 'ativa' : '' }}" aria-pressed="{{ $loop->first ? 'true' : 'false' }}" onclick="escolherDivisao({{ $loop->index }})">
                                        <img src="{{ asset('imagens/transformacoes/' . $ficheiro) }}" alt="" loading="lazy">
                                        <span>{{ $nome }}</span>
                                    </button>
                                @endforeach
                            </div>
                        @endif
                        @foreach ($divisoes as [$nome, $numero, $ficheiro])
                            <div class="painel-comparacao" @if (! $loop->first) hidden @endif>
                                <div class="comparador" style="--cortina: 50%">
                                    <img class="imagem-depois" src="{{ asset('imagens/transformacoes/' . $ficheiro) }}" alt="Simulação virtual de {{ $nome }}" draggable="false">
                                    <img class="imagem-antes" src="{{ asset('imagens/imoveis/' . $imovel->id . '/' . $numero . '.jpg') }}" alt="Fotografia original de {{ $nome }}" draggable="false">
                                    <span class="rotulo-antes">Original</span>
                                    <span class="rotulo-depois">Simulação IA</span>
                                    <div class="cortina"><span>&#10094; &#10095;</span></div>
                                    <input type="range" class="controlo-cortina" min="0" max="100" value="50" aria-label="Comparar antes e depois" oninput="this.parentElement.style.setProperty('--cortina', this.value + '%')">
                                </div>
                                <div class="legenda-transformacao">
                                    <strong>{{ $nome }}</strong>
                                    <p>Arraste a cortina dourada para descobrir a transformação.</p>
                                    @if ($arrendamento)
                                        <small>Simulação virtual de mobiliário e decoração criada com inteligência artificial. A imagem é ilustrativa e não representa o estado real do imóvel nem os bens incluídos no arrendamento.</small>
                                    @else
                                        <small>Simulação virtual criada com inteligência artificial. A decoração e as alterações apresentadas são ilustrativas e não representam o estado real do imóvel.</small>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
            <dialog id="fotoAmpliada" onclick="this.close()"><img id="imagemAmpliada" alt="{{ $imovel->titulo }}"></dialog>

            <script>
                let atual = 0;
                let comparacaoAtiva = false;
                const fotos = document.querySelectorAll('.miniatura');
                const miniaturas = document.getElementById('miniaturas');
                const fotoPrincipal = document.getElementById('fotoPrincipal');
                const contador = document.getElementById('contadorFotos');

                function mostrarFoto(indice) {
                    atual = indice;
                    fotoPrincipal.src = fotos[atual].src;
                    fotos.forEach(foto => foto.classList.remove('ativa'));
                    fotos[atual].classList.add('ativa');
                    contador.textContent = `${atual + 1} / ${fotos.length}`;
                    const area = miniaturas.getBoundingClientRect();
                    const foto = fotos[atual].getBoundingClientRect();
                    const posicao = miniaturas.scrollLeft + foto.left - area.left - (miniaturas.clientWidth - foto.width) / 2;
                    miniaturas.scrollTo({left: posicao, behavior: 'smooth'});
                }

                function mudarFoto(direcao) {
                    mostrarFoto((atual + direcao + fotos.length) % fotos.length);
                }

                function abrirFoto() {
                    document.getElementById('imagemAmpliada').src = fotoPrincipal.src;
                    document.getElementById('fotoAmpliada').showModal();
                }

                function alternarTransformacao() {
                    comparacaoAtiva = !comparacaoAtiva;
                    const galeria = document.getElementById('modoGaleria');
                    const comparacao = document.getElementById('modoComparacao');
                    const botao = document.getElementById('botaoTransformacao');
                    galeria.hidden = comparacaoAtiva;
                    comparacao.hidden = !comparacaoAtiva;
                    botao.textContent = comparacaoAtiva ? '← Voltar às fotografias' : botao.dataset.texto;
                    botao.setAttribute('aria-expanded', String(comparacaoAtiva));
                }

                function escolherDivisao(indice) {
                    document.querySelectorAll('.painel-comparacao').forEach((painel, i) => {
                        painel.hidden = i !== Number(indice);
                    });
                    document.querySelectorAll('.miniatura-transformacao').forEach((botao, i) => {
                        const ativo = i === Number(indice);
                        botao.classList.toggle('ativa', ativo);
                        botao.setAttribute('aria-pressed', String(ativo));
                    });
                }

                document.addEventListener('keydown', function(evento) {
                    if (comparacaoAtiva || document.getElementById('fotoAmpliada').open) return;
                    if (evento.target.closest('input, select, textarea, button, [contenteditable="true"]')) return;
                    if (evento.key === 'ArrowLeft') {
                        evento.preventDefault();
                        mudarFoto(-1);
                    }
                    if (evento.key === 'ArrowRight') {
                        evento.preventDefault();
                        mudarFoto(1);
                    }
                });
            </script>
        @endif

        <div class="resumo-imovel">
            <div class="caracteristica"><span>Tipologia</span><strong>{{ $imovel->tipologia ?? 'Sem tipologia' }}</strong></div>
            <div class="caracteristica"><span>Área</span><strong>{{ $imovel->area }} m²</strong></div>
            <div class="caracteristica"><span>Finalidade</span><strong>{{ ucfirst($imovel->finalidade) }}</strong></div>
            <div class="caracteristica"><span>Concelho</span><strong>{{ $imovel->concelho->nome }}</strong></div>
        </div>
        <div class="informacoes-imovel">
            <section class="descricao-imovel">
                <span class="subtitulo-secao">CONHEÇA A PROPRIEDADE</span>
                <h2>Sobre este imóvel</h2>
                <p>{{ $imovel->descricao }}</p>
            </section>
            <aside class="detalhes-imovel">
                <h2>Características</h2>
                <dl>
                    <dt>Referência</dt><dd>IM-{{ str_pad($imovel->id, 3, '0', STR_PAD_LEFT) }}</dd>
                    <dt>Tipologia</dt><dd>{{ $imovel->tipologia ?? 'Sem tipologia' }}</dd>
                    <dt>Área</dt><dd>{{ $imovel->area }} m²</dd>
                    <dt>Finalidade</dt><dd>{{ ucfirst($imovel->finalidade) }}</dd>
                    <dt>Concelho</dt><dd><a href="{{ route('concelhos.show', $imovel->concelho) }}">{{ $imovel->concelho->nome }}</a></dd>
                    <dt>Distrito</dt><dd>{{ $imovel->concelho->distrito }}</dd>
                    <dt>Publicado em</dt><dd>{{ $imovel->data_publicacao->format('d/m/Y') }}</dd>
                </dl>
            </aside>
        </div>
        <section class="contacto-imovel">
            <div>
                <span class="contacto-sobretitulo">FALE CONNOSCO</span>
                <h2>Interessado neste imóvel?</h2>
                <p>Solicite informações através do formulário demonstrativo.</p>
            </div>
            <a class="contacto-botao" href="{{ route('contactos.index', ['imovel' => $imovel->id]) }}">Solicitar informações &#8594;</a>
        </section>
        @include('partials.experiencia-imovel')
        <a class="botao-detalhes voltar-final" href="{{ route('imoveis.index') }}">Explorar outros imóveis</a>
    </div>
@endsection
