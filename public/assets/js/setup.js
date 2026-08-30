document.addEventListener('DOMContentLoaded', () => {
    const dynamicSections = document.querySelectorAll('.dynamic-section, [id^="dynamic-"]');
    const form = document.getElementById('setupForm');
    
    const modal = document.querySelector('#validation-modal');
    const message = document.querySelector('#validation-modal-message');
    const closeBtn = document.querySelector('#validation-modal-close');

    closeBtn?.addEventListener('click', () => {
        modal?.classList.remove('is-visible');
    });

    const showError = (text, focusField = null) => {
        if (message) message.textContent = text;
        modal?.classList.add('is-visible');
        if (focusField) {
            const el = document.getElementById(focusField);
            if (el) {
                if (typeof jQuery !== 'undefined' && $(el).hasClass('select2-hidden-accessible')) {
                    $(el).select2('open');
                } else {
                    el.focus();
                }
            }
        }
    };

    // Inicializar Select2 si está disponible
    if (typeof jQuery !== 'undefined' && $.fn.select2) {
        $('#especialidad, #moneda, #zona_horaria, #departamento, #provincia, #distrito, #tamano_equipo').select2({
            minimumResultsForSearch: 0, // Siempre mostrar buscador
            width: '100%'
        });
        $('#oftalmologia_optotipo').select2({
            minimumResultsForSearch: 0, // Mostrar buscador para que el usuario reconozca que es Select2
            width: '100%'
        });

        // Manejar el cambio usando jQuery debido a Select2
        $('#especialidad').on('change', (e) => {
            handleEspecialidadChange(e.target.value);
        });
    } else {
        // Fallback si no carga Select2
        const especialidadSelect = document.getElementById('especialidad');
        especialidadSelect?.addEventListener('change', (e) => {
            handleEspecialidadChange(e.target.value);
        });
    }

    function handleEspecialidadChange(selectedValue) {
        // Ocultar todas las secciones primero
        dynamicSections.forEach(section => {
            section.style.display = 'none';
            section.classList.remove('active');
            
            // Deshabilitar los inputs de las secciones ocultas para que FormData no las envíe
            const inputs = section.querySelectorAll('input, select, textarea');
            inputs.forEach(input => input.disabled = true);
        });

        // Mostrar solo la sección seleccionada si existe
        if (selectedValue) {
            const activeSection = document.getElementById(`dynamic-${selectedValue}`);
            if (activeSection) {
                activeSection.style.animation = 'fadeIn 0.4s ease';
                activeSection.style.display = 'block';
                activeSection.classList.add('active');
                
                // Rehabilitar los inputs de la sección activa
                const inputs = activeSection.querySelectorAll('input, select, textarea');
                inputs.forEach(input => input.disabled = false);

                // Forzar que el select2 se dibuje correctamente ahora que es visible
                if (typeof jQuery !== 'undefined' && $.fn.select2) {
                    const selects = activeSection.querySelectorAll('select');
                    $(selects).each(function() {
                        if ($(this).hasClass('select2-hidden-accessible')) {
                            $(this).select2('destroy');
                        }
                        $(this).select2({ minimumResultsForSearch: 0, width: '100%' });
                    });
                }
            }
        }
    }

    // Deshabilitar inputs de secciones ocultas al cargar la página
    dynamicSections.forEach(section => {
        section.style.display = 'none';
        const inputs = section.querySelectorAll('input, select, textarea');
        inputs.forEach(input => input.disabled = true);
    });

    const logoInput = document.getElementById('logo_input');
    const logoFilename = document.getElementById('logo-filename');
    const logoIcon = document.getElementById('logo-icon');
    if (logoInput && logoFilename) {
        logoInput.addEventListener('change', function() {
            if (this.files && this.files[0]) {
                logoFilename.textContent = this.files[0].name;
                logoFilename.style.color = '#3b82f6';
                if (logoIcon) logoIcon.style.color = '#3b82f6';
            } else {
                logoFilename.textContent = 'Haz clic para subir tu logo o arrástralo aquí';
                logoFilename.style.color = '#475569';
                if (logoIcon) logoIcon.style.color = '#64748b';
            }
        });
    }

    // Manejar envío del formulario
    form?.addEventListener('submit', async (e) => {
        e.preventDefault();
        
        // 1. Validation
        if (!logoInput || !logoInput.files || logoInput.files.length === 0) return showError('Debes subir el logo de tu clínica.', 'logo-dropzone');

        const moneda = document.querySelector('select[name="moneda"]')?.value;
        const zonaHoraria = document.getElementById('zona_horaria')?.value;
        const departamento = document.getElementById('departamento')?.value;
        const provincia = document.getElementById('provincia')?.value;
        const distrito = document.getElementById('distrito')?.value;
        const tamanoEquipo = document.getElementById('tamano_equipo')?.value;
        const especialidad = document.getElementById('especialidad')?.value;

        if (!moneda) return showError('Debes seleccionar una moneda base.', 'moneda');
        if (!zonaHoraria) return showError('Debes seleccionar una zona horaria.', 'zona_horaria');
        if (!departamento) return showError('Debes seleccionar el departamento.', 'departamento');
        if (!provincia) return showError('Debes seleccionar la provincia.', 'provincia');
        if (!distrito) return showError('Debes seleccionar el distrito.', 'distrito');
        if (!tamanoEquipo) return showError('Debes seleccionar el tamaño de tu equipo.', 'tamano_equipo');
        if (!especialidad) return showError('Debes seleccionar la especialidad principal.', 'especialidad');
        
        if (especialidad === 'odontologia') {
            const sillones = document.getElementById('sillones')?.value;
            if (!sillones) return showError('Debes indicar la cantidad de sillones odontológicos.', 'sillones');
        }

        const btn = form.querySelector('.btn-submit');
        let originalText = '';
        if (btn) {
            originalText = btn.innerHTML;
            btn.innerHTML = '<i data-lucide="loader-2" class="w-[18px] h-[18px] animate-spin"></i> Guardando...';
            btn.disabled = true;
            if (typeof lucide !== 'undefined') lucide.createIcons();
        }
        
        try {
            const formData = new FormData(form);
            const response = await fetch(form.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });
            
            const data = await response.json();
            
            if (data.success) {
                // Ocultar formulario, mostrar éxito
                const setupForm = document.getElementById('setupForm');
                const successContent = document.getElementById('setup-success-content');
                if (setupForm) setupForm.style.display = 'none';
                if (successContent) {
                    successContent.style.display = 'flex';
                }

                // Actualizar barra de progreso
                const progressBar = document.getElementById('setup-progress-bar');
                const progressText = document.getElementById('setup-progress-text');
                if (progressBar) progressBar.style.width = '100%';
                if (progressText) progressText.textContent = '100%';

                // Actualizar Paso 2 (Completado)
                const step2 = document.getElementById('step2-indicator');
                if (step2) {
                    step2.style.background = 'transparent';
                    step2.style.padding = '0';
                    step2.style.margin = '0';
                    step2.innerHTML = `
                        <div style="width: 20px; height: 20px; border-radius: 50%; background: #1e3a8a; display: flex; align-items: center; justify-content: center; color: white;">
                            <i data-lucide="check" style="width: 12px; height: 12px; stroke-width: 3;"></i>
                        </div>
                        <span style="font-size: 13px; font-weight: 700; color: #0f172a;">2. Especialidades</span>
                    `;
                }

                // Actualizar Paso 3 (Activo)
                const step3 = document.getElementById('step3-indicator');
                if (step3) {
                    step3.style.background = '#eff6ff';
                    step3.style.padding = '8px 12px';
                    step3.style.margin = '-8px -12px';
                    step3.style.borderRadius = '8px';
                    step3.innerHTML = `
                        <div style="width: 20px; height: 20px; border-radius: 50%; border: 2px solid #1e3a8a; display: flex; align-items: center; justify-content: center;">
                            <div style="width: 8px; height: 8px; border-radius: 50%; background: #1e3a8a;"></div>
                        </div>
                        <span style="font-size: 13px; font-weight: 700; color: #0f172a;">3. Finalizar</span>
                    `;
                }
                
                if (typeof lucide !== 'undefined') lucide.createIcons();

                // Esperar 2.5 segundos para que se aprecie la animación antes de redirigir
                setTimeout(() => {
                    window.location.href = data.redirect;
                }, 2500);
            } else {
                if (btn) {
                    btn.innerHTML = originalText;
                    btn.disabled = false;
                }
                showError(data.error || 'Ocurrió un error al guardar la configuración.');
            }
        } catch (error) {
            if (btn) {
                btn.innerHTML = originalText;
                btn.disabled = false;
            }
            showError('Error de conexión con el servidor.');
        }
    });
});
