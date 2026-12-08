(() => {
    const iniciar = () => {
        const conteudo = document.querySelector('main.conteudo, main');
        if (!conteudo) return;

        const seletores = '.cartao, .cartao-imovel, .cartao-concelho, .concelho-card, .card-concelho';
        const candidatos = [...conteudo.querySelectorAll(seletores)];
        const cartoes = candidatos.filter(elemento => !elemento.parentElement.closest(seletores));

        cartoes.forEach(cartao => {
            cartao.classList.add('aurea-cartao');
            const foto = cartao.querySelector('img');
            if (!foto) return;
            const moldura = foto.parentElement;
            if (moldura !== cartao && moldura.children.length === 1 && getComputedStyle(moldura).display !== 'inline') {
                moldura.classList.add('aurea-moldura-foto');
            } else if (moldura === cartao) {
                cartao.classList.add('aurea-moldura-foto');
            }
        });

        if (!('IntersectionObserver' in window) || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

        const secoes = [...conteudo.querySelectorAll('.resumo-imovel, .informacoes-imovel')];
        const elementos = [...new Set([...cartoes, ...secoes])];

        const observador = new IntersectionObserver(entradas => {
            let ordem = 0;
            entradas.forEach(entrada => {
                if (!entrada.isIntersecting) return;
                const elemento = entrada.target;
                elemento.style.setProperty('--aurea-atraso', `${Math.min(ordem++, 3) * 55}ms`);
                elemento.classList.add('aurea-revelar');
                elemento.addEventListener('animationend', evento => {
                    if (evento.target !== elemento || evento.animationName !== 'aurea-entrada-suave') return;
                    elemento.classList.remove('aurea-revelar');
                    elemento.style.removeProperty('--aurea-atraso');
                }, { once: true });
                observador.unobserve(elemento);
            });
        }, { threshold: 0.05 });

        elementos.forEach(elemento => observador.observe(elemento));
    };

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', iniciar, { once: true });
    } else {
        iniciar();
    }
})();
