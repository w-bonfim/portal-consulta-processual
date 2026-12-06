import { Controller } from '@hotwired/stimulus';
import { alternarFavorito, ehFavorito, EVENTO_FAVORITOS } from '../services/favoritos_storage.js';

export default class extends Controller {
    static values = { id: Number };

    connect() {
        this.atualizar = this.atualizar.bind(this);
        this.atualizar();
        window.addEventListener(EVENTO_FAVORITOS, this.atualizar);
    }

    disconnect() {
        window.removeEventListener(EVENTO_FAVORITOS, this.atualizar);
    }

    alternar() {
        alternarFavorito(this.idValue);
    }

    atualizar() {
        const favorito = ehFavorito(this.idValue);

        this.element.setAttribute('aria-pressed', favorito);
        this.element.title = favorito ? 'Remover dos favoritos' : 'Favoritar';
    }
}
