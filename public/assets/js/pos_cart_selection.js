'use strict';
// Una sola selección por carrito; la confirmación y las reglas de retiro siguen en PosRemove.
window.PosCartSelection = function(body, button) {
    let selection = null;
    const actions = new WeakMap();
    function sync() { button.disabled = !selection || !selection.row.isConnected || selection.blocked(); }
    function clear() {
        if (selection) { selection.row.classList.remove('selected'); selection.row.setAttribute('aria-selected', 'false'); }
        selection = null; sync();
    }
    function select(row) {
        const action = actions.get(row); if (!action) return;
        clear(); selection = {row, ...action}; row.classList.add('selected'); row.setAttribute('aria-selected', 'true'); sync();
    }
    function bind(row, remove, blocked, productName) {
        actions.set(row, {remove, blocked, productName}); row.setAttribute('aria-selected', 'false');
    }
    document.addEventListener('click', event => {
        const row = event.target.closest('#fp-cart .paciente-item');
        if (row && body.contains(row)) { select(row); return; }
        if (event.target.closest('#fp-remove-selected, #fp-remove-modal')) return;
        clear();
    });
    button.addEventListener('click', () => {
        const current = selection; if (!current || button.disabled) return;
        const blocked = () => selection !== current || !current.row.isConnected || current.blocked();
        window.PosRemove.confirmDelete(current.remove, blocked, {productName: current.productName});
    });
    return {bind, clear, sync};
};
