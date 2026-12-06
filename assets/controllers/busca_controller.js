import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    static targets = ['form', 'pagina', 'resultados', 'botaoBuscar', 'templateErro'];
    static values = { url: String };

    buscar(event) {
        event?.preventDefault();
        this.paginaTarget.value = 1;
        this.carregar();
    }

    repetir() {
        this.carregar();
    }

    irParaPagina(event) {
        event.preventDefault();
        this.paginaTarget.value = event.params.pagina;
        this.carregar();
        this.resultadosTarget.scrollIntoView({ behavior: 'smooth' });
    }

    limpar(event) {
        event.preventDefault();

        for (const campo of this.formTarget.elements) {
            if (campo.type === 'search') {
                campo.value = '';
            } else if (campo.tagName === 'SELECT') {
                campo.selectedIndex = 0;
            }
        }

        this.buscar();
    }

    async carregar() {
        const parametros = this.parametros();

        this.resultadosTarget.classList.add('pc-carregando');
        this.botaoBuscarTarget.disabled = true;

        try {
            const resposta = await fetch(`${this.urlValue}?${parametros}`);
            if (!resposta.ok) {
                throw new Error(`HTTP ${resposta.status}`);
            }

            this.resultadosTarget.innerHTML = await resposta.text();

            const pagina = this.resultadosTarget.querySelector('[data-pagina]');
            this.paginaTarget.value = pagina ? pagina.dataset.pagina : 1;

            const query = this.parametros().toString();
            window.history.replaceState(null, '', query ? `?${query}` : window.location.pathname);
        } catch (erro) {
            console.error(erro);
            this.resultadosTarget.innerHTML = this.templateErroTarget.innerHTML;
        } finally {
            this.resultadosTarget.classList.remove('pc-carregando');
            this.botaoBuscarTarget.disabled = false;
        }
    }

    parametros() {
        const parametros = new URLSearchParams(new FormData(this.formTarget));

        for (const [nome, valor] of [...parametros]) {
            if (valor.trim() === '' || (nome === 'pagina' && valor === '1')) {
                parametros.delete(nome);
            }
        }

        return parametros;
    }
}
