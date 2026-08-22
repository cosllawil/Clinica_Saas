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
document.querySelector('form[data-visual-only]')?.addEventListener('submit', (event) => {
    event.preventDefault();
});

const usernameInput = document.querySelector('#username');
const passwordInput = document.querySelector('#password');
const submitButton = document.querySelector('.submit');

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
