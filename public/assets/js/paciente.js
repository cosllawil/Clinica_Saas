

document.addEventListener('DOMContentLoaded', () => {

    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }


    const searchForm = document.getElementById('search-pacientes-form');
    const searchInput = document.getElementById('search-pacientes-input');

    if (searchInput && searchForm) {
        let typingTimer;
        const doneTypingInterval = 50;
        let abortController = null;

        const performSearch = () => {
            const val = searchInput.value;
            const url = '/Clinica_Saas/pacientes?search=' + encodeURIComponent(val);

            if (abortController) abortController.abort();
            abortController = new AbortController();

            const tbody = document.getElementById('pacientes-list');

            fetch(url, { signal: abortController.signal })
                .then(res => res.text())
                .then(html => {
                    const parser = new DOMParser();
                    const doc = parser.parseFromString(html, 'text/html');

                    const newTbody = doc.getElementById('pacientes-list');
                    if (newTbody && tbody) {
                        tbody.innerHTML = newTbody.innerHTML;
                        tbody.style.opacity = '1';
                    }

                    const currentPagination = document.querySelector('.table-footer-pagination');
                    const newPagination = doc.querySelector('.table-footer-pagination');
                    if (currentPagination && newPagination) {
                        currentPagination.innerHTML = newPagination.innerHTML;
                    }

                    selectedUuid = null;
                    selectedId = null;
                    const btnEditar = document.getElementById('btn-editar-historia');
                    if (btnEditar) btnEditar.setAttribute('disabled', 'true');
                    const btnFicha = document.getElementById('btn-ficha-afiliacion');
                    if (btnFicha) btnFicha.setAttribute('disabled', 'true');

                })
                .catch(err => {
                    if (err.name !== 'AbortError' && tbody) {
                        tbody.style.opacity = '1';
                    }
                });
        };

        searchForm.addEventListener('submit', (e) => {
            e.preventDefault();
            performSearch();
        });

        searchInput.addEventListener('input', () => {
            clearTimeout(typingTimer);
            typingTimer = setTimeout(performSearch, doneTypingInterval);
        });

        const val = searchInput.value;
        if (val) {
            searchInput.focus();
            searchInput.setSelectionRange(val.length, val.length);
        }
    }

    let selectedUuid = null;
    let selectedId = null;

    document.addEventListener('click', (e) => {
        const row = e.target.closest('.paciente-item');
        const btnEditar = document.getElementById('btn-editar-historia');
        const btnFicha = document.getElementById('btn-ficha-afiliacion');

        const btnEditarClicked = e.target.closest('#btn-editar-historia');
        const btnFichaClicked = e.target.closest('#btn-ficha-afiliacion');

        if (row) {
            const rows = document.querySelectorAll('.paciente-item');
            rows.forEach(r => r.classList.remove('selected'));
            row.classList.add('selected');
            selectedUuid = row.getAttribute('data-uuid');
            selectedId = row.getAttribute('data-id');

            if (btnEditar) btnEditar.removeAttribute('disabled');
            if (btnFicha) btnFicha.removeAttribute('disabled');
        } else if (btnEditarClicked) {
            if (selectedUuid) {
                window.location.href = '/Clinica_Saas/historia/editar?uuid=' + encodeURIComponent(selectedUuid);
            } else if (selectedId) {
                window.location.href = '/Clinica_Saas/historia/editar?id=' + encodeURIComponent(selectedId);
            }
        } else if (btnFichaClicked && !btnFichaClicked.hasAttribute('disabled')) {
            if (selectedUuid || selectedId) {
                openFichaModal(selectedUuid, selectedId);
            }
        } else {
            const isPagination = e.target.closest('.pagination-controls');
            const isSearch = e.target.closest('.search-form');
            const isAction = e.target.closest('button') || e.target.closest('a');

            if (!isPagination && !isSearch && (!isAction || (isAction.id === 'btn-editar-historia' || isAction.id === 'btn-ficha-afiliacion'))) {
                const rows = document.querySelectorAll('.paciente-item');
                rows.forEach(r => r.classList.remove('selected'));
                selectedUuid = null;
                selectedId = null;

                if (btnEditar) btnEditar.setAttribute('disabled', 'true');
                if (btnFicha) btnFicha.setAttribute('disabled', 'true');
            }
        }
    });

});
function openFichaModal(uuid, id) {
    const modal = document.getElementById('ficha-modal');
    const loading = document.getElementById('ficha-loading');
    const content = document.getElementById('ficha-content-container');

    modal.classList.remove('hidden');
    modal.classList.add('flex');
    setTimeout(() => {
        modal.classList.remove('opacity-0');
        modal.classList.add('opacity-100');
    }, 10);

    loading.classList.remove('hidden');
    loading.classList.add('flex');
    content.innerHTML = '';

    let url = '/Clinica_Saas/api/ficha-afiliacion?';
    if (uuid) url += 'uuid=' + encodeURIComponent(uuid);
    else if (id) url += 'id=' + encodeURIComponent(id);
    url += '&_ts=' + Date.now();

    const iframe = document.createElement('iframe');
    iframe.src = url;
    iframe.className = 'w-full h-full border-0';
    iframe.id = 'ficha-pdf-iframe';

    iframe.onload = function () {
        loading.classList.add('hidden');
        loading.classList.remove('flex');
    };

    iframe.onerror = function () {
        loading.classList.add('hidden');
        loading.classList.remove('flex');
        content.innerHTML = '<div class="p-8 text-center text-white">Error al cargar la ficha de afiliación.</div>';
    };

    content.appendChild(iframe);
}

function closeFichaModal() {
    const modal = document.getElementById('ficha-modal');
    modal.classList.remove('opacity-100');
    modal.classList.add('opacity-0');
    setTimeout(() => {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        document.getElementById('ficha-content-container').innerHTML = '';
    }, 300);
}

function printFicha() {
    const iframe = document.getElementById('ficha-pdf-iframe');
    if (iframe && iframe.contentWindow) {
        iframe.contentWindow.focus();
        iframe.contentWindow.print();
    }
}
