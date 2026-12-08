(() => {
    const secao = document.getElementById('aurea-mapa-geral');
    if (!secao) return;
    const botao = document.getElementById('am-alternar');
    const painel = document.getElementById('am-painel');
    const mapaElemento = document.getElementById('am-mapa');
    const estado = document.getElementById('am-estado');
    const repor = document.getElementById('am-repor');
    const pontos = JSON.parse(secao.dataset.imoveis);
    let mapa = null;
    let grupo = null;

    function aviso(texto) {
        estado.textContent = texto;
        estado.hidden = !texto;
    }

    function popup(ponto) {
        const caixa = document.createElement('div');
        caixa.className = 'am-popup';
        if (ponto.foto) {
            const foto = document.createElement('img');
            foto.src = ponto.foto;
            foto.alt = ponto.titulo;
            caixa.append(foto);
        }
        const titulo = document.createElement('h3');
        titulo.textContent = ponto.titulo;
        const detalhes = document.createElement('p');
        detalhes.textContent = `${ponto.concelho} · ${ponto.tipologia} · ${ponto.finalidade === 'venda' ? 'Venda' : 'Arrendamento'}`;
        const preco = document.createElement('strong');
        preco.textContent = ponto.preco;
        const link = document.createElement('a');
        link.className = 'am-popup-link';
        link.href = ponto.url;
        link.textContent = 'Consultar imóvel';
        caixa.append(titulo, detalhes, preco, link);
        return caixa;
    }

    function enquadrar() {
        if (!mapa || !grupo) return;
        if (grupo.getLayers().length) {
            mapa.fitBounds(grupo.getBounds(), { padding: [35, 35], maxZoom: 14, animate: false });
        } else {
            mapa.setView([41.24, -8.60], 10);
        }
    }

    function iniciar() {
        if (!pontos.length) {
            aviso('Não existem imóveis com localização disponível para os filtros atuais.');
            mapaElemento.hidden = true;
            repor.disabled = true;
            return;
        }
        if (!window.L) {
            aviso('Não foi possível carregar o mapa. Verifique a ligação à Internet e atualize a página.');
            mapaElemento.hidden = true;
            repor.disabled = true;
            return;
        }
        mapa = L.map(mapaElemento, { scrollWheelZoom: true });
        const camada = L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
        }).addTo(mapa);
        camada.on('tileerror', () => aviso('Alguns elementos do mapa não carregaram. Verifique a ligação à Internet.'));
        grupo = L.featureGroup().addTo(mapa);
        pontos.forEach(ponto => {
            const venda = ponto.finalidade === 'venda';
            const icone = L.divIcon({
                className: 'am-pin-icon',
                html: `<span class="am-pin ${venda ? 'am-venda' : 'am-renda'}"><b>${venda ? 'V' : 'A'}</b></span>`,
                iconSize: [34, 34],
                iconAnchor: [7, 29],
                popupAnchor: [10, -26]
            });
            L.marker(ponto.coordenadas, { icon: icone, title: ponto.titulo, alt: ponto.titulo })
                .bindPopup(() => popup(ponto), { maxWidth: 250 })
                .addTo(grupo);
        });
        enquadrar();
    }

    botao.addEventListener('click', () => {
        const abrir = painel.hidden;
        painel.hidden = !abrir;
        botao.setAttribute('aria-expanded', String(abrir));
        botao.querySelector('span').textContent = abrir ? 'Fechar mapa' : 'Explorar imóveis no mapa';
        if (abrir) {
            if (!mapa) iniciar();
            if (mapa) requestAnimationFrame(() => { mapa.invalidateSize(); enquadrar(); });
        }
    });
    repor.addEventListener('click', enquadrar);
})();
