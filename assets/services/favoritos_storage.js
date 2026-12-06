const CHAVE = 'portal-consulta:favoritos';
export const EVENTO_FAVORITOS = 'favoritos:alterados';

export function lerFavoritos() {
    try {
        return JSON.parse(localStorage.getItem(CHAVE)) || [];
    } catch {
        return [];
    }
}

export function ehFavorito(id) {
    return lerFavoritos().includes(id);
}

export function alternarFavorito(id) {
    let ids = lerFavoritos();

    if (ids.includes(id)) {
        ids = ids.filter((item) => item !== id);
    } else {
        ids.push(id);
    }

    localStorage.setItem(CHAVE, JSON.stringify(ids));
    window.dispatchEvent(new CustomEvent(EVENTO_FAVORITOS));
}
