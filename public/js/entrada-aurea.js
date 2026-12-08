(() => {
    const script = document.currentScript;
    const chave = 'aurea-entrada-v2';
    const teste = new URLSearchParams(location.search).get('intro') === '1';
    const movimentoReduzido = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    if (!document.body || (movimentoReduzido && !teste)) return;
    if (document.querySelector('.entrada-aurea')) return;

    if (!teste) {
        try {
            if (sessionStorage.getItem(chave)) return;
            sessionStorage.setItem(chave, '1');
        } catch {
        }
    }

    const entrada = document.createElement('div');
    entrada.className = 'entrada-aurea';
    if (teste) entrada.classList.add('entrada-aurea-teste');

    const conteudo = document.createElement('div');
    conteudo.className = 'entrada-aurea-conteudo';
    conteudo.setAttribute('aria-hidden', 'true');

    const nome = document.createElement('div');
    nome.className = 'entrada-aurea-nome';
    nome.append(document.createTextNode('ÁUREA'));
    const subtitulo = document.createElement('small');
    subtitulo.textContent = 'IMOBILIÁRIA';
    nome.append(subtitulo);

    const logo = document.createElement('img');
    logo.className = 'entrada-aurea-logo';
    logo.alt = '';
    logo.hidden = true;
    logo.addEventListener('load', () => {
        logo.hidden = false;
        nome.hidden = true;
    });
    logo.src = script?.dataset.logo || '/imagens/logo.png';

    const linha = document.createElement('div');
    linha.className = 'entrada-aurea-linha';
    conteudo.append(nome, logo, linha);

    const saltar = document.createElement('button');
    saltar.type = 'button';
    saltar.className = 'entrada-aurea-saltar';
    saltar.textContent = 'Saltar apresentação';
    entrada.append(conteudo, saltar);
    document.body.prepend(entrada);

    let temporizador;
    let terminou = false;

    function fechar() {
        if (terminou) return;
        terminou = true;
        clearTimeout(temporizador);
        document.removeEventListener('keydown', teclado);
        document.removeEventListener('pointerdown', interacao);
        document.removeEventListener('focusin', foco);
        entrada.classList.add('a-sair');
        saltar.disabled = true;
        setTimeout(() => entrada.remove(), 350);
    }

    function teclado(evento) {
        if (evento.key === 'Escape' || evento.key === 'Tab') fechar();
    }

    function interacao(evento) {
        if (!entrada.contains(evento.target)) fechar();
    }

    function foco(evento) {
        if (!entrada.contains(evento.target)) fechar();
    }

    saltar.addEventListener('click', fechar);
    document.addEventListener('keydown', teclado);
    document.addEventListener('pointerdown', interacao);
    document.addEventListener('focusin', foco);
    temporizador = setTimeout(fechar, teste ? 3000 : 1450);
})();
