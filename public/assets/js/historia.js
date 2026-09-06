

document.addEventListener('DOMContentLoaded', () => {

    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }


    if (typeof jQuery !== 'undefined' && typeof jQuery.fn.select2 !== 'undefined') {
        jQuery('.historia-select2').select2({
            theme: 'perfil-select',
            width: '100%'
        });
    }


    const inputDocumento = document.querySelector('input[name="numero_documento"]');
    const inputHistoria = document.querySelector('input[name="numero_historia"]');

    if (inputDocumento && inputHistoria) {
        inputDocumento.addEventListener('input', function () {
            this.value = this.value.replace(/\D/g, '');
            inputHistoria.value = this.value;
        });
    }

    const phoneFields = document.querySelectorAll('input[name="celular"], input[name="telefono"]');
    phoneFields.forEach(field => {
        field.addEventListener('input', function () {
            this.value = this.value.replace(/\D/g, '');
        });
    });

    const nameFields = document.querySelectorAll('input[name="nombres"], input[name="apellido_paterno"], input[name="apellido_materno"]');
    nameFields.forEach(field => {
        field.addEventListener('input', function () {
            let val = this.value.replace(/[^a-zA-ZáéíóúÁÉÍÓÚñÑ\s']/g, '');

            val = val.split(' ').map(word => {
                if (word.length > 0) {
                    return word.charAt(0).toUpperCase() + word.slice(1).toLowerCase();
                }
                return word;
            }).join(' ');

            this.value = val;
        });
    });

    const selectTipoDoc = jQuery('select[name="tipo_documento"]');
    const btnBuscarReniec = document.getElementById('btn-buscar-reniec');

    function actualizarTipoDocumento() {
        if (!inputDocumento) return;
        const tipo = selectTipoDoc.val();

        if (tipo === 'DNI') {
            inputDocumento.setAttribute('maxlength', '8');
            if (btnBuscarReniec) btnBuscarReniec.style.display = 'flex';
        } else {
            inputDocumento.setAttribute('maxlength', '12');
            if (btnBuscarReniec) btnBuscarReniec.style.display = 'none';
        }
    }

    if (selectTipoDoc.length) {
        selectTipoDoc.on('change', function () {
            inputDocumento.value = '';
            if (inputHistoria) inputHistoria.value = '';
            actualizarTipoDocumento();
            setTimeout(() => {
                if (inputDocumento) inputDocumento.focus();
            }, 100);
        });
        actualizarTipoDocumento();
    }

    const selectDept = jQuery('#departamento');
    const selectProv = jQuery('#provincia');
    const selectDist = jQuery('#distrito');

    if (selectDept.length) {
        selectDept.on('change', function (e, preselectedDistrito) {
            if (window.isReniecLoading) return;
            const depto_id = jQuery(this).val();
            selectProv.empty().append('<option value="">Seleccione...</option>').val('').trigger('change.select2');
            selectDist.empty().append('<option value="">Seleccione...</option>').val('').trigger('change.select2');

            if (depto_id) {
                jQuery.ajax({
                    url: '/Clinica_Saas/api/get-provincias',
                    method: 'POST',
                    data: { departamento_id: depto_id },
                    success: function (data) {
                        data.forEach(function (item) {
                            selectProv.append('<option value="' + item.id + '">' + item.nombre + '</option>');
                        });
                        const selectedProv = selectProv.attr('data-selected');
                        if (selectedProv) {
                            selectProv.val(selectedProv).trigger('change.select2');
                            selectProv.removeAttr('data-selected');
                            selectProv.trigger('change', [selectDist.attr('data-selected')]);
                        }
                    }
                });
            }
        });

        selectProv.on('change', function (e, preselectedDistrito) {
            if (window.isReniecLoading) return;
            const prov_id = jQuery(this).val();
            selectDist.empty().append('<option value="">Seleccione...</option>').val('').trigger('change.select2');

            if (prov_id) {
                jQuery.ajax({
                    url: '/Clinica_Saas/api/get-distritos',
                    method: 'POST',
                    data: { provincia_id: prov_id },
                    success: function (data) {
                        data.forEach(function (item) {
                            selectDist.append('<option value="' + item.id + '">' + item.nombre + '</option>');
                        });
                        if (preselectedDistrito) {
                            selectDist.val(preselectedDistrito).trigger('change.select2');
                            selectDist.removeAttr('data-selected');
                        } else {
                            const selectedDist = selectDist.attr('data-selected');
                            if (selectedDist) {
                                selectDist.val(selectedDist).trigger('change.select2');
                                selectDist.removeAttr('data-selected');
                            }
                        }
                    }
                });
            }
        });

        if (selectDept.val()) {
            selectDept.trigger('change');
        }
    }
});


function previewImage(event) {
    const input = event.target;

    if (input.files && input.files[0]) {
        const reader = new FileReader();

        reader.onload = function (e) {
            const preview = document.getElementById('photo-preview');
            const iconContainer = document.getElementById('photo-icon-container');
            const hoverState = document.getElementById('photo-hover');
            const removeBtn = document.getElementById('photo-remove-btn');

            preview.src = e.target.result;
            preview.classList.remove('hidden');

            if (iconContainer) iconContainer.classList.add('hidden');
            if (hoverState) hoverState.classList.remove('hidden');
            if (removeBtn) removeBtn.classList.remove('hidden');
        };

        reader.readAsDataURL(input.files[0]);
    }
}
const loadingOverlay = document.getElementById('historia-loading-overlay');
if (loadingOverlay) {
    document.body.appendChild(loadingOverlay);
}
document.addEventListener('DOMContentLoaded', () => {
    const overlay = document.getElementById('historia-loading-overlay');
    if (overlay && overlay.parentElement !== document.body) document.body.appendChild(overlay);
});

function removePhoto(event) {
    if (event) {
        event.preventDefault();
        event.stopPropagation();
    }

    const input = document.getElementById('foto');
    const base64Input = document.getElementById('foto_base64');
    const preview = document.getElementById('photo-preview');
    const iconContainer = document.getElementById('photo-icon-container');
    const hoverState = document.getElementById('photo-hover');
    const removeBtn = document.getElementById('photo-remove-btn');

    if (input) input.value = '';
    if (base64Input) base64Input.value = '';

    if (preview) {
        preview.src = '';
        preview.classList.add('hidden');
    }

    if (iconContainer) iconContainer.classList.remove('hidden');
    if (hoverState) hoverState.classList.add('hidden');
    if (removeBtn) removeBtn.classList.add('hidden');
}
document.querySelectorAll('.historia-card input, .historia-card select').forEach((field) => {
    field.setAttribute('autocomplete', 'off');
});

const btnBuscarReniecHistoria = document.getElementById('btn-buscar-reniec');
const inputDniHistoria = document.querySelector('input[name="numero_documento"]');

function seleccionarPorTexto(select, texto) {
    if (!select || !texto) return;
    const normalizar = (valor) => String(valor).normalize('NFD').replace(/[\u0300-\u036f]/g, '').trim().toUpperCase();
    const buscado = normalizar(texto);
    const opcion = Array.from(select.options).find((item) => {
        const textoOpcion = normalizar(item.text);
        return textoOpcion === buscado || textoOpcion.startsWith(`${buscado} `);
    });
    if (opcion) {
        select.value = opcion.value;
        if (window.jQuery && window.jQuery.fn.select2) {
            window.jQuery(select).val(opcion.value).trigger('change');
        } else {
            select.dispatchEvent(new Event('change', { bubbles: true }));
        }
    }
}

async function llenarUbigeoReniec(departamento, provincia, distrito) {
    window.isReniecLoading = true;
    try {
        const dept = document.querySelector('[name="departamento"]');
        const prov = document.querySelector('[name="provincia"]');
        const dist = document.querySelector('[name="distrito"]');
        seleccionarPorTexto(dept, departamento);
        if (!dept?.value || !prov || !dist) return;

        const provincias = await fetch('/Clinica_Saas/api/get-provincias', {
            method: 'POST', headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: `departamento_id=${encodeURIComponent(dept.value)}`
        }).then((res) => res.json());
        prov.innerHTML = '<option value="">Seleccione...</option>';
        provincias.forEach((item) => prov.add(new Option(item.nombre, item.id)));
        seleccionarPorTexto(prov, provincia);
        if (!prov.value) return;

        const distritos = await fetch('/Clinica_Saas/api/get-distritos', {
            method: 'POST', headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: `provincia_id=${encodeURIComponent(prov.value)}`
        }).then((res) => res.json());
        dist.innerHTML = '<option value="">Seleccione...</option>';
        distritos.forEach((item) => dist.add(new Option(item.nombre, item.id)));
        seleccionarPorTexto(dist, distrito);
    } finally {
        window.isReniecLoading = false;
    }
}

function llenarFotoReniec(base64) {
    if (!base64) return;
    const src = base64.startsWith('data:') ? base64 : `data:image/jpeg;base64,${base64}`;
    const preview = document.getElementById('photo-preview');
    const iconContainer = document.getElementById('photo-icon-container');
    const hoverState = document.getElementById('photo-hover');
    const removeBtn = document.getElementById('photo-remove-btn');
    const base64Input = document.getElementById('foto_base64');

    if (base64Input) base64Input.value = src;
    if (preview) preview.src = src;
    if (preview) preview.classList.remove('hidden');
    if (iconContainer) iconContainer.classList.add('hidden');
    if (hoverState) hoverState.classList.remove('hidden');
    if (removeBtn) removeBtn.classList.remove('hidden');
}

async function buscarDatosReniecHistoria() {
    const dni = inputDniHistoria?.value.trim() || '';
    if (!/^\d{8}$/.test(dni)) {
        showHistoriaValidationModal(dni ? 'El DNI debe contener exactamente 8 dígitos.' : 'Ingresa el DNI para buscar sus datos correspondientes.');
        inputDniHistoria?.focus();
        return;
    }

    if (btnBuscarReniecHistoria) {
        btnBuscarReniecHistoria.disabled = true;
        btnBuscarReniecHistoria.dataset.originalText = btnBuscarReniecHistoria.textContent.trim();
        btnBuscarReniecHistoria.lastChild.textContent = ' Consultando...';
    }
    const loadingOverlay = document.getElementById('historia-loading-overlay');
    if (loadingOverlay) {
        loadingOverlay.classList.remove('hidden');
        loadingOverlay.classList.add('flex');
        if (typeof lucide !== 'undefined') lucide.createIcons();
    }

    try {
        const response = await fetch('/Clinica_Saas/api/consulta-dni', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
            body: JSON.stringify({ dni })
        });
        const payload = await response.json();
        const result = payload?.data?.result;
        if (!payload?.success || !result) throw new Error(payload?.message || 'No se encontraron datos para este DNI.');

        const setValue = (name, value) => {
            const field = document.querySelector(`[name="${name}"]`);
            if (field && value != null) field.value = value;
        };
        setValue('nombres', result.preNombres || '');
        setValue('apellido_paterno', result.apePaterno || '');
        setValue('apellido_materno', result.apeMaterno || '');
        setValue('fecha_nacimiento', result.feNacimiento ? result.feNacimiento.split('/').reverse().join('-') : '');
        setValue('numero_historia', result.nuDni || dni);
        setValue('direccion', result.desDireccion || '');
        setValue('correo', result.email || '');
        setValue('telefono', result.telefono || '');
        setValue('celular', result.telefono || '');
        seleccionarPorTexto(document.querySelector('[name="sexo"]'), result.sexo);
        seleccionarPorTexto(document.querySelector('[name="estado_civil"]'), result.estadoCivil);
        await llenarUbigeoReniec(result.depaDireccion || result.departamento, result.provDireccion, result.distDireccion);
        llenarFotoReniec(result.imagenes?.foto);
    } catch (error) {
        showHistoriaValidationModal(error.message || 'No se pudo consultar RENIEC.');
    } finally {
        if (btnBuscarReniecHistoria) {
            btnBuscarReniecHistoria.disabled = false;
            btnBuscarReniecHistoria.lastChild.textContent = ' Buscar';
        }
        if (loadingOverlay) {
            loadingOverlay.classList.remove('flex');
            loadingOverlay.classList.add('hidden');
        }
    }
}

function showHistoriaValidationModal(message) {
    const modal = document.getElementById('validation-modal');
    const messageElement = document.getElementById('validation-modal-message');
    const closeButton = document.getElementById('validation-modal-close');
    if (!modal || !messageElement) return;

    messageElement.textContent = message;
    modal.classList.add('is-visible');
    closeButton?.focus();
    closeButton?.addEventListener('click', () => modal.classList.remove('is-visible'), { once: true });
}

btnBuscarReniecHistoria?.addEventListener('click', buscarDatosReniecHistoria);
const historiaEnterOrder = [
    'input[name="numero_documento"]',
    'input[name="nombres"]',
    'input[name="apellido_paterno"]',
    'input[name="apellido_materno"]',
    'input[name="fecha_nacimiento"]',
    'select[name="sexo"]',
    'select[name="estado_civil"]',
    'input[type="email"]',
    'input[name="celular"]',
    'input[name="telefono"]',
    'select[name="departamento"]',
    'select[name="provincia"]',
    'select[name="distrito"]',
    'select[name="grupo_sanguineo"]',
    '.historia-grid select:not([name])',
    'input[name="numero_historia"]',
    'input[placeholder*="dirección"]',
    'button[type="submit"]'
];

const historiaEnterFields = historiaEnterOrder
    .map((selector) => document.querySelector(selector))
    .filter(Boolean);

historiaEnterFields.forEach((field, index) => {
    field.addEventListener('keydown', (event) => {
        if (event.key !== 'Enter') return;
        event.preventDefault();

        const nextField = historiaEnterFields[index + 1];
        if (nextField) {
            nextField.focus();
            if (typeof nextField.select === 'function' && nextField.tagName === 'INPUT') {
                nextField.select();
            }
        }
    });
});

const formHistoria = document.querySelector('form.historia-card');
if (formHistoria) {
    formHistoria.addEventListener('submit', function (event) {
        const validaciones = [
            { name: 'tipo_documento', label: 'Tipo de Documento', tipo: 'select' },
            { name: 'numero_documento', label: 'Número de Documento', tipo: 'input' },
            { name: 'nombres', label: 'Nombres', tipo: 'input' },
            { name: 'apellido_paterno', label: 'Apellido Paterno', tipo: 'input' },
            { name: 'apellido_materno', label: 'Apellido Materno', tipo: 'input' },
            { name: 'fecha_nacimiento', label: 'Fecha de Nacimiento', tipo: 'input' },
            { name: 'sexo', label: 'Sexo', tipo: 'select' },
            { name: 'estado_civil', label: 'Estado Civil', tipo: 'select' },
            { name: 'celular', label: 'Celular', tipo: 'input' },
            { name: 'departamento', label: 'Departamento', tipo: 'select' },
            { name: 'provincia', label: 'Provincia', tipo: 'select' },
            { name: 'distrito', label: 'Distrito', tipo: 'select' },
            { name: 'direccion', label: 'Dirección', tipo: 'input' }
        ];

        for (let i = 0; i < validaciones.length; i++) {
            const fieldInfo = validaciones[i];
            const field = document.querySelector(`[name="${fieldInfo.name}"]`);
            if (!field || !field.value.trim()) {
                event.preventDefault();
                const accion = fieldInfo.tipo === 'select' ? 'selecciona' : 'ingresa';
                showHistoriaValidationModal(`Por favor, ${accion} tu ${fieldInfo.label}.`);

                if (window.jQuery && jQuery(field).hasClass('select2-hidden-accessible')) {
                    jQuery(field).select2('open');
                } else if (field) {
                    field.focus();
                }
                return;
            }
        }

        const loadingOverlay = document.getElementById('historia-loading-overlay');
        if (loadingOverlay) {
            if (loadingOverlay.parentElement !== document.body) document.body.appendChild(loadingOverlay);
            const loadingText = loadingOverlay.querySelector('span');
            if (loadingText) loadingText.textContent = 'Guardando datos...';
            loadingOverlay.classList.remove('hidden');
            loadingOverlay.classList.add('flex');
        }

        event.preventDefault();

        const formData = new FormData(formHistoria);
        fetch('/Clinica_Saas/api/guardar-historia', {
            method: 'POST',
            body: formData
        })
            .then(response => response.json())
            .then(data => {
                if (loadingOverlay) {
                    loadingOverlay.classList.remove('flex');
                    loadingOverlay.classList.add('hidden');
                    const loadingText = loadingOverlay.querySelector('span');
                    if (loadingText) loadingText.textContent = 'Buscando en reniec...';
                }

                if (data.success) {
                    window.location.href = '/Clinica_Saas/pacientes';
                } else {
                    showHistoriaValidationModal(data.message || 'Ocurrió un error al guardar.');
                }
            })
            .catch(error => {
                if (loadingOverlay) {
                    loadingOverlay.classList.remove('flex');
                    loadingOverlay.classList.add('hidden');
                    const loadingText = loadingOverlay.querySelector('span');
                    if (loadingText) loadingText.textContent = 'Buscando en reniec...';
                }
                showHistoriaValidationModal('Ocurrió un error de red al intentar guardar los datos.');
            });
    });
}
