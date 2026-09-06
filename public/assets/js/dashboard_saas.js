document.addEventListener('DOMContentLoaded', function () {
    const selectRange = document.getElementById('select-chart-range');
    if (!selectRange) return;

    selectRange.addEventListener('change', function () {
        const value = this.value === 'Este año' ? 'este_anio' : '6meses';

        fetch('/Clinica_Saas/api/dashboard/ingresos-chart?rango=' + value)
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    const valEl = document.getElementById('ingresos-acumulados-val');
                    if (valEl) valEl.textContent = 'S/ ' + data.acumulados;

                    const crecEl = document.getElementById('crecimiento-acumulado-val');
                    if (crecEl) {
                        crecEl.style.color = data.color;
                        crecEl.textContent = data.signo + ' ' + data.crecimiento + '%';
                    }

                    const monthsEl = document.getElementById('chart-months-container');
                    if (monthsEl) {
                        monthsEl.innerHTML = '';
                        data.meses.forEach(mes => {
                            const span = document.createElement('span');
                            span.textContent = mes;
                            monthsEl.appendChild(span);
                        });
                    }
                }
            })
            .catch(err => console.error('Error fetching chart data:', err));
    });
});

