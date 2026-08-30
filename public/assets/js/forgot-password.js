// Deshabilita el clic derecho y el menú contextual del navegador.
const disableContextMenu = (event) => {
    event.preventDefault();
    event.stopPropagation();
    return false;
};
window.addEventListener('contextmenu', disableContextMenu, true);
document.addEventListener('contextmenu', disableContextMenu, true);

document.querySelector('#username')?.focus();
const form = document.querySelector('.auth-form');
const usernameInput = document.querySelector('#username');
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
    
    if (username === '') {
        showError('Por favor, ingresa tu correo electrónico.', 'username');
        return;
    }
    
    if (!username.includes('@')) {
        showError('Por favor, ingresa un correo electrónico válido (debe contener "@").', 'username');
        return;
    }
    
    // Show loading overlay
    const loader = document.querySelector('#login-loader');
    if (loader) {
        loader.style.display = 'flex';
        // force reflow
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
                        // After success, we might want to redirect to login or show a success message
                        window.location.href = data.redirect || '/Clinica_Saas/';
                    }, 2000); // Wait longer so user can read the success message
                } else {
                    if (loader) {
                        loader.classList.remove('is-visible');
                        setTimeout(() => {
                            loader.style.display = 'none';
                            progressBar?.classList.remove('is-moving');
                            showError(data.error || 'Ocurrió un error al procesar tu solicitud.', 'username');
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
        submitButton?.focus();
    }
});
