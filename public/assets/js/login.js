document.querySelector('.toggle-password')?.addEventListener('click', (event) => {
    const input = document.querySelector('#password');
    const button = event.currentTarget;
    input.type = input.type === 'password' ? 'text' : 'password';
    button.setAttribute('aria-label', input.type === 'password' ? 'Mostrar contraseña' : 'Ocultar contraseña');
});

// Deshabilita el clic derecho y el menú contextual del navegador.
const disableContextMenu = (event) => {
    event.preventDefault();
    event.stopPropagation();
    return false;
};
window.addEventListener('contextmenu', disableContextMenu, true);
document.addEventListener('contextmenu', disableContextMenu, true);

document.querySelector('#username')?.focus();
const form = document.querySelector('form[data-visual-only]');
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

form?.addEventListener('submit', (event) => {
    event.preventDefault();
    event.stopImmediatePropagation();
    
    const username = usernameInput?.value.trim() || '';
    const password = passwordInput?.value.trim() || '';
    
    if (username === '') {
        showError('Por favor, ingresa el campo de usuario.', 'username');
        return;
    }
    
    if (password === '') {
        showError('Por favor, ingresa el campo de contraseña.', 'password');
        return;
    }
    
    // Aquí puedes agregar la redirección o el envío AJAX del login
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
