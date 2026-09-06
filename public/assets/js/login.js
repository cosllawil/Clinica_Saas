document.querySelector('.toggle-password')?.addEventListener('click', (event) => {
    const input = document.querySelector('#password');
    const button = event.currentTarget;
    input.type = input.type === 'password' ? 'text' : 'password';
    button.setAttribute('aria-label', input.type === 'password' ? 'Mostrar contraseña' : 'Ocultar contraseña');
});


const disableContextMenu = (event) => {
    event.preventDefault();
    event.stopPropagation();
    return false;
};
window.addEventListener('contextmenu', disableContextMenu, true);

document.querySelector('#username')?.focus();
const form = document.querySelector('.auth-form');
const usernameInput = document.querySelector('#username');
const passwordInput = document.querySelector('#password');
const submitButton = document.querySelector('.submit');
const modal = document.querySelector('#validation-modal');
const message = document.querySelector('#validation-modal-message');
const closeBtn = document.querySelector('#validation-modal-close');

closeBtn?.addEventListener('click', () => {
    modal?.classList.remove('is-visible');
});

const showError = (text, field) => {
    if (message) message.textContent = text;
    modal?.classList.add('is-visible');
    document.querySelector(`#${field}`)?.focus();
};

form?.addEventListener('submit', async (event) => {
    event.preventDefault();
    event.stopImmediatePropagation();

    const username = usernameInput?.value.trim() || '';
    const password = passwordInput?.value.trim() || '';

    if (username === '') {
        showError('Por favor, ingresa tu correo electrónico.', 'username');
        return;
    }

    if (password === '') {
        showError('Por favor, ingresa el campo de contraseña.', 'password');
        return;
    }


    const loader = document.querySelector('#login-loader');
    if (loader) {
        loader.style.display = 'flex';

        loader.offsetHeight;
        loader.classList.add('is-visible');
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

        let progress = 0;
        const progressBar = document.querySelector('#progress-bar');
        const progressText = document.querySelector('#progress-text');
        const spinnerPath = document.querySelector('.spinner-path');

        const interval = setInterval(() => {
            progress += 1;
            if (progress > 100) progress = 100;

            if (progressBar) {
                progressBar.style.width = `${progress}%`;
            }
            if (progressText) {
                progressText.textContent = `${progress}%`;
            }
            if (spinnerPath) {
                const circumference = 289;
                const filled = (progress / 100) * circumference;
                spinnerPath.setAttribute('stroke-dasharray', `${filled} ${circumference}`);
            }


            if (progress > 2 && progressBar) {


                progressBar.classList.add('is-moving');
            }

            if (progress === 100) {
                clearInterval(interval);

                if (data.success) {
                    const statusSection = document.querySelector('#status-section');
                    if (statusSection) {
                        statusSection.classList.add('is-visible');
                    }

                    setTimeout(() => {
                        window.location.href = data.redirect;
                    }, 1200);
                } else {
                    if (loader) {
                        loader.classList.remove('is-visible');
                        setTimeout(() => {
                            loader.style.display = 'none';
                            progressBar?.classList.remove('is-moving');
                            showError(data.error || 'Usuario o contraseña no existen.', 'username');
                        }, 300);
                    }
                }
            }
        }, 20);

    } catch (error) {
        if (loader) {
            loader.classList.remove('is-visible');
            setTimeout(() => {
                loader.style.display = 'none';
                showError('Error de conexión con el servidor.', 'username');
            }, 300);
        }
    }
});

usernameInput?.addEventListener('keydown', (event) => {
    if (event.key === 'Enter') {
        event.preventDefault();
        passwordInput?.focus();
    }
});

passwordInput?.addEventListener('keydown', (event) => {
    if (event.key === 'Enter') {
        event.preventDefault();
        submitButton?.focus();
    }
});
