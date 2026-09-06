document.addEventListener('DOMContentLoaded', () => {
    const dynamicSections = document.querySelectorAll('.dynamic-section, [id^="dynamic-"]');
    const form = document.getElementById('setupForm');
    const sloganInput = document.getElementById('slogan');
    const profileSection = document.querySelector('.setup-section-card');
    const continueButton = form?.querySelector('.btn-submit');
    const backButton = form?.querySelector('.btn-back');
    let profileStepActive = false;

    backButton?.addEventListener('click', () => {
        if (!profileStepActive) return;
        profileStepActive = false;
        form.querySelectorAll('.setup-identity-card, .setup-regional-card, .setup-section-card:not(.setup-profile-card), [id^="dynamic-"]').forEach((section) => {
            section.style.display = '';
        });
        const profileCard = document.querySelector('.setup-profile-card');
        if (profileCard) profileCard.style.display = 'none';
        if (continueButton) continueButton.innerHTML = 'Continuar <span>→</span>';
        const progressBar = document.getElementById('setup-progress-bar');
        const progressText = document.getElementById('setup-progress-text');
        if (progressBar) progressBar.style.width = '65%';
        if (progressText) progressText.textContent = '65%';
        const step2 = document.getElementById('step2-indicator');
        const step3 = document.getElementById('step3-indicator');
        if (step2) {
            step2.classList.add('is-active');
            step2.style.background = '#eff6ff';
            step2.style.padding = '8px 12px';
            step2.style.margin = '-8px -12px';
            step2.style.borderRadius = '8px';
            const step2Text = step2.querySelector('span');
            if (step2Text) {
                step2Text.style.color = '#0f172a';
                step2Text.style.fontWeight = '700';
            }
        }
        if (step3) {
            step3.classList.remove('is-active');
            step3.style.background = 'transparent';
            step3.style.padding = '0';
            step3.style.margin = '0';
            const circle = step3.querySelector('div');
            if (circle) {
                circle.setAttribute('style', 'width: 20px; height: 20px; border-radius: 50%; border: 2px solid #cbd5e1;');
                circle.innerHTML = '';
            }
            const text = step3.querySelector('span');
            if (text) text.style.color = '#94a3b8';
        }
        backButton.disabled = true;
        backButton.classList.add('opacity-50', 'cursor-not-allowed');
    });

    if (profileSection) {
        const profileCard = document.createElement('div');
        profileCard.className = 'setup-profile-card';
        profileCard.style.cssText = 'display:none; margin-top:20px;';
        const profileTitle = document.getElementById('setup-profile-title');
        const profileFields = document.getElementById('setup-profile-fields');
        if (profileTitle && profileFields) {
            profileCard.append(profileTitle, profileFields);
            profileCard.querySelector('#foto_perfil_input')?.addEventListener('change', function () {
                const name = profileCard.querySelector('#file_name_display');
                if (this.files[0] && name) name.textContent = this.files[0].name;
            });
            profileSection.parentNode.insertBefore(profileCard, profileSection.nextSibling);
        }
    }

    sloganInput?.addEventListener('input', () => {
        sloganInput.value = sloganInput.value.replace(/[^\p{L}\s]/gu, '');
        if (sloganInput.value.length > 0) {
            sloganInput.value = sloganInput.value.charAt(0).toUpperCase() + sloganInput.value.slice(1);
        }
    });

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
    window.showSetupError = showError;


    if (typeof jQuery !== 'undefined' && $.fn.select2) {
        $('#especialidad, #moneda, #zona_horaria, #departamento, #provincia, #distrito, #tamano_equipo, #select2-prefijo').select2({
            minimumResultsForSearch: 0,
            width: '100%'
        });
        $('#oftalmologia_optotipo').select2({
            minimumResultsForSearch: 0,
            width: '100%'
        });


        $('#especialidad').on('change', (e) => {
            handleEspecialidadChange(e.target.value);
        });
    } else {

        const especialidadSelect = document.getElementById('especialidad');
        especialidadSelect?.addEventListener('change', (e) => {
            handleEspecialidadChange(e.target.value);
        });
    }

    const cargarUbicacion = async (url, parametro, valor, selector) => {
        const select = document.getElementById(selector);
        if (!select) return;
        select.innerHTML = '<option value="">Seleccione...</option>';
        if (!valor) return;
        const response = await fetch(url, {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: `${parametro}=${encodeURIComponent(valor)}`
        });
        const opciones = await response.json();
        opciones.forEach(item => select.add(new Option(item.nombre, item.id)));
        if (typeof jQuery !== 'undefined' && $(select).hasClass('select2-hidden-accessible')) {
            $(select).trigger('change.select2');
        }
    };

    $('#departamento').on('change', function () {
        cargarUbicacion('/Clinica_Saas/api/get-provincias', 'departamento_id', this.value, 'provincia');
        cargarUbicacion('/Clinica_Saas/api/get-distritos', 'provincia_id', '', 'distrito');
    });
    $('#provincia').on('change', function () {
        cargarUbicacion('/Clinica_Saas/api/get-distritos', 'provincia_id', this.value, 'distrito');
    });

    function handleEspecialidadChange(selectedValue) {

        dynamicSections.forEach(section => {
            section.style.display = 'none';
            section.classList.remove('active');


            const inputs = section.querySelectorAll('input, select, textarea');
            inputs.forEach(input => input.disabled = true);
        });


        if (selectedValue) {
            const activeSection = document.getElementById(`dynamic-${selectedValue}`);
            if (activeSection) {
                activeSection.style.animation = 'fadeIn 0.4s ease';
                activeSection.style.display = 'block';
                activeSection.classList.add('active');


                const inputs = activeSection.querySelectorAll('input, select, textarea');
                inputs.forEach(input => input.disabled = false);


                if (typeof jQuery !== 'undefined' && $.fn.select2) {
                    const selects = activeSection.querySelectorAll('select');
                    $(selects).each(function () {
                        if ($(this).hasClass('select2-hidden-accessible')) {
                            $(this).select2('destroy');
                        }
                        $(this).select2({ minimumResultsForSearch: 0, width: '100%' });
                    });
                }
            }
        }
    }


    dynamicSections.forEach(section => {
        section.style.display = 'none';
        const inputs = section.querySelectorAll('input, select, textarea');
        inputs.forEach(input => input.disabled = true);
    });

    const logoInput = document.getElementById('logo_input');
    const logoFilename = document.getElementById('logo-filename');
    const logoIcon = document.getElementById('logo-icon');
    if (logoInput && logoFilename) {
        logoInput.addEventListener('change', function () {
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

    const clinicPhotoInput = document.getElementById('clinic_photo_input');
    const clinicPhotoFilename = document.getElementById('clinic-photo-filename');
    const clinicPhotoIcon = document.getElementById('clinic-photo-icon');
    clinicPhotoInput?.addEventListener('change', function () {
        if (this.files && this.files[0]) {
            clinicPhotoFilename.textContent = this.files[0].name;
            clinicPhotoFilename.style.color = '#3b82f6';
            if (clinicPhotoIcon) clinicPhotoIcon.style.color = '#3b82f6';
        }
    });


    form?.addEventListener('submit', async (e) => {
        e.preventDefault();

        if (!profileStepActive) {
            // Validar la configuración inicial antes de pasar al paso Perfil.
            if (!logoInput?.files?.length) return showError('Debes subir el logo de tu clínica.', 'logo-dropzone');
            const firstStepChecks = [
                ['slogan', 'Debes ingresar el slogan de tu clínica.', 'slogan'],
                ['moneda', 'Debes seleccionar una moneda base.', 'moneda'],
                ['zona_horaria', 'Debes seleccionar una zona horaria.', 'zona_horaria'],
                ['departamento', 'Debes seleccionar el departamento.', 'departamento'],
                ['provincia', 'Debes seleccionar la provincia.', 'provincia'],
                ['distrito', 'Debes seleccionar el distrito.', 'distrito'],
                ['tamano_equipo', 'Debes seleccionar el tamaño de tu equipo.', 'tamano_equipo'],
                ['especialidad', 'Debes seleccionar la especialidad principal.', 'especialidad']
            ];
            for (const [field, error, focusField] of firstStepChecks) {
                const value = document.getElementById(field)?.value?.trim();
                if (!value) return showError(error, focusField);
            }
            profileStepActive = true;
            if (backButton) {
                backButton.disabled = false;
                backButton.classList.remove('opacity-50', 'cursor-not-allowed');
            }

            const mainTitle = document.getElementById('setup-main-title');
            const mainSubtitle = document.getElementById('setup-main-subtitle');
            if (mainTitle) mainTitle.textContent = 'Información Personal';
            if (mainSubtitle) mainSubtitle.textContent = 'Actualice los datos básicos de identificación para su perfil de usuario.';
            form.querySelectorAll('.setup-identity-card, .setup-regional-card, .setup-section-card:not(.setup-profile-card), [id^="dynamic-"]').forEach((section) => {
                section.style.display = 'none';
            });
            const profileCard = document.querySelector('.setup-profile-card');
            if (profileCard) {
                profileCard.style.display = 'block';
                profileCard.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
            if (continueButton) continueButton.innerHTML = 'Finalizar <span>→</span>';
            const progressBar = document.getElementById('setup-progress-bar');
            const progressText = document.getElementById('setup-progress-text');
            if (progressBar) progressBar.style.width = '80%';
            if (progressText) progressText.textContent = '80%';
            const step2 = document.getElementById('step2-indicator');
            const step3 = document.getElementById('step3-indicator');
            if (step2) {
                step2.style.background = 'transparent';
                step2.style.padding = '0';
                step2.style.margin = '0';
            }
            if (step3) {
                step3.classList.add('is-active');
                step3.style.background = '#eff6ff';
                step3.style.padding = '8px 12px';
                step3.style.margin = '-8px -12px';
                step3.style.borderRadius = '8px';
                const step3Circle = step3.querySelector('div');
                if (step3Circle) {
                    step3Circle.setAttribute('style', 'width: 20px; height: 20px; min-width: 20px; border: 2px solid #1e3a8a; border-radius: 50%; display: flex; align-items: center; justify-content: center; box-sizing: border-box;');
                    step3Circle.innerHTML = '<div style="width: 8px; height: 8px; border-radius: 50%; background: #1e3a8a;"></div>';
                }
                const step3Text = step3.querySelector('span');
                if (step3Text) {
                    step3Text.style.color = '#0f172a';
                    step3Text.style.fontWeight = '700';
                }
            }
            return;
        }


        if (!logoInput || !logoInput.files || logoInput.files.length === 0) return showError('Debes subir el logo de tu clínica.', 'logo-dropzone');

        const slogan = document.getElementById('slogan')?.value.trim();
        if (!slogan) return showError('Debes ingresar el slogan de tu clínica.', 'slogan');

        if (!clinicPhotoInput || !clinicPhotoInput.files || clinicPhotoInput.files.length === 0) {
            return showError('Debes subir la foto de tu clínica.', 'clinic-photo-dropzone');
        }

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

                const setupForm = document.getElementById('setupForm');
                const successContent = document.getElementById('setup-success-content');
                if (setupForm) setupForm.style.display = 'none';
                if (successContent) {
                    successContent.style.display = 'flex';
                }


                const progressBar = document.getElementById('setup-progress-bar');
                const progressText = document.getElementById('setup-progress-text');
                if (progressBar) progressBar.style.width = '100%';
                if (progressText) progressText.textContent = '100%';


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


                const step3 = document.getElementById('step4-indicator');
                if (step3) {
                    step3.classList.add('is-active');
                    step3.style.background = '#eff6ff';
                    step3.style.padding = '8px 12px';
                    step3.style.margin = '-8px -12px';
                    step3.style.borderRadius = '8px';
                    step3.innerHTML = `
                        <div style="width: 20px; height: 20px; border-radius: 50%; border: 2px solid #1e3a8a; display: flex; align-items: center; justify-content: center;">
                            <div style="width: 8px; height: 8px; border-radius: 50%; background: #1e3a8a;"></div>
                        </div>
                        <span style="font-size: 13px; font-weight: 700; color: #0f172a;">4. Finalizar</span>
                    `;
                }

                if (typeof lucide !== 'undefined') lucide.createIcons();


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

window.validarDNIBuscar = function () {
    const dniInput = document.querySelector('input[name="dni"]');
    if (!dniInput) return;

    const dniValue = dniInput.value.trim();

    if (dniValue === '') {
        if (typeof window.showSetupError === 'function') {
            window.showSetupError('Ingresa el DNI para buscar sus datos correspondientes.', 'dni');
        } else {
            alert('Ingresa el DNI para buscar sus datos correspondientes.');
        }
        return;
    }

    if (dniValue.length !== 8) {
        if (typeof window.showSetupError === 'function') {
            window.showSetupError('El DNI debe contener exactamente 8 dígitos.', 'dni');
        } else {
            alert('El DNI debe contener exactamente 8 dígitos.');
        }
        return;
    }

    const btn = document.querySelector('button[onclick*="validarDNIBuscar"]');
    let originalContent = '';
    if (btn) {
        originalContent = btn.innerHTML;
        btn.innerHTML = '<i data-lucide="loader" class="w-3.5 h-3.5 mr-1.5 animate-spin"></i>Buscando';
        btn.disabled = true;
    }

    const loadingOverlay = document.getElementById('perfil-loading-overlay');
    if (loadingOverlay) {
        if (loadingOverlay.parentElement !== document.body) document.body.appendChild(loadingOverlay);
        loadingOverlay.classList.remove('hidden');
        loadingOverlay.classList.add('flex');
    }

    fetch('/Clinica_Saas/api/consulta-dni', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ dni: dniValue })
    })
        .then(response => response.json())
        .then(data => {
            if (data.success && data.data && data.data.result) {
                const result = data.data.result;
                const nombresInput = document.querySelector('input[name="nombres"]');
                const apellidosInput = document.querySelector('input[name="apellidos"]');

                const capitalize = (str) => str.toLowerCase().replace(/(?:^|\s)\S/g, a => a.toUpperCase());

                if (nombresInput) nombresInput.value = capitalize(result.preNombres || '');

                const apellidos = `${result.apePaterno || ''} ${result.apeMaterno || ''}`.trim();
                if (apellidosInput) apellidosInput.value = capitalize(apellidos);

                if (result.sexo) {
                    const sexoSelect = $('#select2-prefijo');
                    if (sexoSelect.length > 0) {
                        if (result.sexo.toUpperCase() === 'FEMENINO') {
                            sexoSelect.val('F').trigger('change');
                        } else if (result.sexo.toUpperCase() === 'MASCULINO') {
                            sexoSelect.val('M').trigger('change');
                        }
                    }
                }

                if (result.imagenes && result.imagenes.foto) {
                    const img = document.getElementById('avatar-preview-img');
                    const icon = document.getElementById('avatar-placeholder-icon');
                    if (img) {
                        img.src = 'data:image/jpeg;base64,' + result.imagenes.foto;
                        img.style.display = 'block';
                    }
                    if (icon) icon.style.display = 'none';

                    let hiddenInput = document.getElementById('foto_base64_input');
                    if (!hiddenInput) {
                        hiddenInput = document.createElement('input');
                        hiddenInput.type = 'hidden';
                        hiddenInput.name = 'foto_base64';
                        hiddenInput.id = 'foto_base64_input';
                        document.getElementById('setupForm')?.appendChild(hiddenInput);
                    }
                    hiddenInput.value = result.imagenes.foto;
                }

            } else {
                if (typeof window.showSetupError === 'function') {
                    window.showSetupError(data.message || 'No se encontraron resultados para el DNI ingresado.');
                } else {
                    alert(data.message || 'No se encontraron resultados para el DNI ingresado.');
                }
            }
        })
        .catch(error => {
            console.error('Error fetching DNI:', error);
            if (typeof window.showSetupError === 'function') {
                window.showSetupError('Hubo un error al conectar con el servidor. Inténtalo de nuevo.');
            } else {
                alert('Hubo un error al conectar con el servidor. Inténtalo de nuevo.');
            }
        })
        .finally(() => {
            if (btn) {
                btn.innerHTML = originalContent;
                btn.disabled = false;
            }
            if (typeof lucide !== 'undefined') lucide.createIcons();

            if (loadingOverlay) {
                loadingOverlay.classList.remove('flex');
                loadingOverlay.classList.add('hidden');
            }
        });
};

window.previewProfileImage = function (input) {
    if (input.files && input.files[0]) {
        const fileDisplay = document.getElementById('file_name_display');
        if (fileDisplay) fileDisplay.textContent = input.files[0].name;
        var reader = new FileReader();
        reader.onload = function (e) {
            var img = document.getElementById('avatar-preview-img');
            var icon = document.getElementById('avatar-placeholder-icon');
            if (img) {
                img.src = e.target.result;
                img.style.display = 'block';
            }
            if (icon) icon.style.display = 'none';
        }
        reader.readAsDataURL(input.files[0]);
    } else {
        const fileDisplay = document.getElementById('file_name_display');
        if (fileDisplay) fileDisplay.textContent = 'Ningún archivo seleccionado';
    }
};
