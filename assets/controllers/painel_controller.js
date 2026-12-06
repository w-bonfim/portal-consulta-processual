import { Controller } from '@hotwired/stimulus';
import { Offcanvas } from 'bootstrap';

export default class extends Controller {
    static targets = ['janela', 'conteudo', 'carregando', 'erro'];

    connect() {
        this.offcanvas = Offcanvas.getOrCreateInstance(this.janelaTarget);
    }

    disconnect() {
        this.offcanvas.dispose();
    }

    abrir(event) {
        if (event.ctrlKey || event.metaKey) {
            return;
        }

        event.preventDefault();
        this.url = event.params.url;
        this.offcanvas.show();
        this.carregar();
    }

    tentarNovamente() {
        this.carregar();
    }

    async carregar() {
        this.conteudoTarget.innerHTML = this.carregandoTarget.innerHTML;

        try {
            const resposta = await fetch(this.url);
            if (!resposta.ok) {
                throw new Error(`HTTP ${resposta.status}`);
            }

            this.conteudoTarget.innerHTML = await resposta.text();
        } catch (erro) {
            console.error(erro);
            this.conteudoTarget.innerHTML = this.erroTarget.innerHTML;
        }
    }
}
