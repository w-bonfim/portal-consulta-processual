import { Controller } from '@hotwired/stimulus';
import { EVENTO_FAVORITOS, lerFavoritos } from '../services/favoritos_storage.js';

export default class extends Controller {
    static targets = ['lista', 'contagem', 'vazio', 'erro'];
    static values = { url: String };

    connect() {
        this.carregar();
        this.aoAlterar = this.aoAlterar.bind(this);
        window.addEventListener(EVENTO_FAVORITOS, this.aoAlterar);
    }

    disconnect() {
        window.removeEventListener(EVENTO_FAVORITOS, this.aoAlterar);
    }

    async carregar() {
        const ids = lerFavoritos();
        if (ids.length === 0) {
            this.mostrarVazio();
            return;
        }

        try {
            const resposta = await fetch(`${this.urlValue}?ids=${ids.join(',')}`);
            if (!resposta.ok) {
                throw new Error(`HTTP ${resposta.status}`);
            }

            this.listaTarget.innerHTML = await resposta.text();
            this.atualizarContagem();
        } catch (erro) {
            console.error(erro);
            this.listaTarget.innerHTML = this.erroTarget.innerHTML;
            this.contagemTarget.textContent = '';
        }
    }

    aoAlterar() {
        const ids = lerFavoritos();

        this.listaTarget.querySelectorAll('[data-item-id]').forEach((item) => {
            if (!ids.includes(Number(item.dataset.itemId))) {
                item.remove();
            }
        });

        const exibidos = this.listaTarget.querySelectorAll('tr[data-item-id]').length;
        if (ids.length > exibidos) {
            this.carregar();
            return;
        }

        this.atualizarContagem();
    }

    atualizarContagem() {
        const total = this.listaTarget.querySelectorAll('tr[data-item-id]').length;

        if (total === 0) {
            this.mostrarVazio();
            return;
        }

        this.contagemTarget.textContent = `${total} ${total === 1 ? 'processo' : 'processos'}`;
    }

    mostrarVazio() {
        this.listaTarget.innerHTML = this.vazioTarget.innerHTML;
        this.contagemTarget.textContent = '0 processos';
    }
}
