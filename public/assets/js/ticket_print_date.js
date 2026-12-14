(() => {
    const stamp = document.getElementById('ticket-print-date');
    if (!stamp) return;
    const serverTime = Number(stamp.dataset.serverTime) * 1000;
    if (!Number.isFinite(serverTime)) return;
    const loadedAt = performance.now();
    const format = new Intl.DateTimeFormat('es-PE', {
        timeZone: 'America/Lima', day: '2-digit', month: '2-digit', year: 'numeric',
        hour: '2-digit', minute: '2-digit', second: '2-digit', hourCycle: 'h23'
    });
    const update = () => {
        const parts = Object.fromEntries(format.formatToParts(new Date(serverTime + performance.now() - loadedAt)).map(({type, value}) => [type, value]));
        // La paginación A4 reemplaza el nodo original por una copia.
        const currentStamp = document.getElementById('ticket-print-date');
        if (!currentStamp) return;
        currentStamp.textContent = `${parts.day}/${parts.month}/${parts.year} ${parts.hour}:${parts.minute}:${parts.second}`;
    };
    window.addEventListener('beforeprint', update);
})();
