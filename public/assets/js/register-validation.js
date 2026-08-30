(function () {
    'use strict';

    const labels = {
        nombres: 'nombres',
        apellidos: 'apellidos',
        email: 'correo electrónico',
        telefono: 'teléfono',
        password: 'contraseña',
        password_confirmation: 'confirmar contraseña',
        ruc: 'RUC',
        razon_social: 'razón social',
        nombre_comercial: 'nombre comercial',
        clinica_telefono: 'teléfono',
        clinica_email: 'correo institucional',
        direccion: 'dirección',
    };

    const form = document.querySelector('.auth-form');
    const modal = document.querySelector('#validation-modal');
    const message = document.querySelector('#validation-modal-message');
    const button = form?.querySelector('.wizard-button');
    if (!form || !button) return;

    const showError = (text, field) => {
        if (message) message.textContent = text;
        modal?.classList.add('is-visible');
        form.querySelector(`[name="${field}"]`)?.focus();
    };

    const value = (name) => form.querySelector(`[name="${name}"]`)?.value.trim() || '';

    button.addEventListener('click', (event) => {
        event.preventDefault();
        event.stopImmediatePropagation();

        const step = Number(form.querySelector('[name="step"]')?.value || 1);
        const order = step === 3
            ? ['ruc', 'razon_social', 'nombre_comercial', 'clinica_telefono', 'clinica_email', 'direccion']
            : step === 1
                ? ['nombres', 'apellidos', 'email', 'telefono', 'password', 'password_confirmation']
                : ['verification_code'];

        const empty = order.find((field) => value(field) === '');
        if (empty) {
            showError(`Por favor, ingresa el campo de ${labels[empty]}.`, empty);
            return;
        }

        if (step === 1) {
            if (!/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(value('email'))) {
                showError('Por favor, ingresa un correo electrónico válido.', 'email');
                return;
            }
            if (!/^\d{9}$/.test(value('telefono'))) {
                showError('Por favor, ingresa un teléfono de 9 dígitos.', 'telefono');
                return;
            }
            
            const passwordRegex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)[A-Za-z\d@$!%*?&]{8,}$/;
            if (!passwordRegex.test(value('password'))) {
                showError('La contraseña debe tener al menos 8 caracteres, una mayúscula, una minúscula y un número.', 'password');
                return;
            }
            
            if (value('password') !== value('password_confirmation')) {
                showError('Las contraseñas no coinciden.', 'password_confirmation');
                return;
            }
        }

        if (step === 2 && !/^\d{6}$/.test(value('verification_code'))) {
            showError('Por favor, ingresa el código de verificación de 6 dígitos.', 'verification_code');
            return;
        }

        if (step === 3) {
            if (!/^\d{11}$/.test(value('ruc'))) {
                showError('Por favor, ingresa un RUC válido de 11 dígitos.', 'ruc');
                return;
            }
            if (!/^\d{9}$/.test(value('clinica_telefono'))) {
                showError('Por favor, ingresa un teléfono de 9 dígitos.', 'clinica_telefono');
                return;
            }
            if (!/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(value('clinica_email'))) {
                showError('Por favor, ingresa un correo institucional válido.', 'clinica_email');
                return;
            }
        }

        const email = step === 1 ? value('email') : '';
        window.location.href = `/Clinica_Saas/register?step=${step + 1}${email ? `&email=${encodeURIComponent(email)}` : ''}`;
    }, true);
})();
