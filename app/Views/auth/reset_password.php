<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/png" href="/Clinica_Saas/public/assets/img/favicon.png">
    <title>Nueva Contraseña | CliniSaaS</title>
    <link rel="stylesheet" href="/Clinica_Saas/public/assets/css/login.css?v=48">
    <link rel="stylesheet" href="/Clinica_Saas/public/assets/css/icons.css?v=3">
    <link rel="stylesheet" href="/Clinica_Saas/public/assets/css/login-icon-match.css?v=2">
    <link rel="stylesheet" href="/Clinica_Saas/public/assets/css/security-card.css?v=8">
    <link rel="stylesheet" href="/Clinica_Saas/public/assets/css/font-sizes.css">
    <link rel="stylesheet" href="/Clinica_Saas/public/assets/css/goodhope-style.css">
    <link rel="stylesheet" href="/Clinica_Saas/public/assets/css/reference-compact.css">
    <link rel="stylesheet" href="/Clinica_Saas/public/assets/css/particles.css">
    <link rel="stylesheet" href="/Clinica_Saas/public/assets/css/brand-link.css">
    <link rel="stylesheet" href="/Clinica_Saas/public/assets/css/auth-form.css?v=4">
    <link rel="stylesheet" href="/Clinica_Saas/public/assets/css/login-focus.css?v=2">
    <link rel="stylesheet" href="/Clinica_Saas/public/assets/css/register-prompt.css">
    <link rel="stylesheet" href="/Clinica_Saas/public/assets/css/page-loader.css">
    <link rel="stylesheet" href="/Clinica_Saas/public/assets/css/validation-modal.css?v=1">
    <link rel="stylesheet" href="/Clinica_Saas/public/assets/css/app.css?v=2.0">
</head>

<body>
    <div id="page-loader" role="status" aria-live="polite" aria-label="Cargando página">
        <div class="page-loader-card">
            <svg class="page-loader-spinner" aria-hidden="true" viewBox="0 0 100 101" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path class="spinner-track" d="M100 50.5908C100 78.2051 77.6142 100.591 50 100.591C22.3858 100.591 0 78.2051 0 50.5908C0 22.9766 22.3858 0.59082 50 0.59082C77.6142 0.59082 100 22.9766 100 50.5908ZM9.08144 50.5908C9.08144 73.1895 27.4011 91.5091 50 91.5091C72.5989 91.5091 90.9186 73.1895 90.9186 50.5908C90.9186 27.9925 72.5989 9.67256 50 9.67256C27.4011 9.67256 9.08144 27.9925 9.08144 50.5908Z" />
                <path class="spinner-value" d="M93.9676 39.0409C96.393 38.4038 97.8624 35.9116 97.0079 33.5539C95.2932 28.8227 92.871 24.3692 89.8167 20.348C85.8452 15.1192 80.8828 10.7238 75.2124 7.41289C69.5422 4.10194 63.2754 1.94025 56.7698 1.05124C51.7666 0.367541 46.6976 0.446843 41.7345 1.27873C39.2613 1.69328 37.813 4.19778 38.4501 6.62326C39.0873 9.04874 41.5694 10.4717 44.0505 10.1071C47.8511 9.54855 51.7191 9.52689 55.5402 10.0491C60.8642 10.7766 65.9928 12.5457 70.6331 15.2552C75.2735 17.9648 79.3347 21.5619 82.5849 25.841C84.9175 28.9121 86.7997 32.2913 88.1811 35.8758C89.083 38.2158 91.5421 39.6781 93.9676 39.0409Z" />
            </svg>
            <span>Cargando...</span>
        </div>
    </div>
    <canvas id="particles-background" aria-hidden="true"></canvas>
    <main class="login-shell">
        <section class="login-card" aria-labelledby="login-title">
            <header class="brand">
                <img class="login-logo" src="/Clinica_Saas/public/assets/img/LogoLogin.png" alt="CliniSaaS - Sistema Clínico">
            </header>
            <div class="intro">
                <p class="login-subtitle">Ingresa tu nueva contraseña para acceder a tu cuenta.</p>
            </div>
            <form class="auth-form" action="/Clinica_Saas/reset-password" method="post" autocomplete="off" novalidate>
                <input type="hidden" name="token" value="<?= htmlspecialchars($token, ENT_QUOTES, 'UTF-8') ?>">
                <input type="hidden" name="usuario_id" value="<?= htmlspecialchars((string) $usuario_id, ENT_QUOTES, 'UTF-8') ?>">
                
                <!-- Hack para evitar autocompletado forzado de Chrome -->
                <input style="display:none" type="text" name="fakeusernameremembered">
                <input style="display:none" type="password" name="fakepasswordremembered">

                <label for="password">Nueva contraseña</label>
                <div class="input-wrap">
                    <span class="input-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" focusable="false">
                            <rect x="5" y="10" width="14" height="10" rx="2"></rect>
                            <path d="M8 10V7a4 4 0 0 1 8 0v3"></path>
                            <circle cx="12" cy="15" r="1"></circle>
                        </svg>
                    </span>
                    <input id="password" name="password" type="password" autocomplete="new-password" placeholder="Ingresa tu nueva contraseña" required>
                    <button class="toggle-password" type="button" aria-label="Mostrar contraseña">
                        <svg viewBox="0 0 24 24" focusable="false">
                            <path d="M2.5 12s3.4-5 9.5-5 9.5 5 9.5 5-3.4 5-9.5 5-9.5-5-9.5-5Z"></path>
                            <circle cx="12" cy="12" r="2.5"></circle>
                        </svg>
                    </button>
                </div>

                <label for="password_confirmation">Confirmar contraseña</label>
                <div class="input-wrap">
                    <span class="input-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" focusable="false">
                            <rect x="5" y="10" width="14" height="10" rx="2"></rect>
                            <path d="M8 10V7a4 4 0 0 1 8 0v3"></path>
                            <circle cx="12" cy="15" r="1"></circle>
                        </svg>
                    </span>
                    <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" placeholder="Confirma tu nueva contraseña" required>
                    <button class="toggle-password" type="button" aria-label="Mostrar contraseña">
                        <svg viewBox="0 0 24 24" focusable="false">
                            <path d="M2.5 12s3.4-5 9.5-5 9.5 5 9.5 5-3.4 5-9.5 5-9.5-5-9.5-5Z"></path>
                            <circle cx="12" cy="12" r="2.5"></circle>
                        </svg>
                    </button>
                </div>

                <button class="submit" type="submit" style="margin-top: 20px;">
                    Actualizar contraseña <span>→</span>
                </button>
            </form>
        </section>
        <footer>
            <small>Copyright © <?= date('Y') ?> | Desarrollado por <a href="https://wcoscol.com/" target="_blank" rel="noopener noreferrer">wcoscol</a></small>
        </footer>
    </main>
    <div id="validation-modal" class="validation-modal" role="dialog" aria-modal="true" aria-labelledby="validation-modal-title" aria-describedby="validation-modal-message">
        <div class="validation-modal__dialog">
            <div class="validation-modal__body">
                <div class="validation-modal__icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" focusable="false">
                        <path d="M10.3 3.7 2.2 18a2 2 0 0 0 1.7 3h16.2a2 2 0 0 0 1.7-3L13.7 3.7a2 2 0 0 0-3.4 0Z" />
                        <path class="validation-modal__icon-mark" d="M12 9v4.5M12 17h.01" />
                    </svg>
                </div>
                <div class="validation-modal__content">
                    <h2 id="validation-modal-title">Validación</h2>
                    <p id="validation-modal-message"></p>
                </div>
            </div>
            <div class="validation-modal__footer">
                <button type="button" id="validation-modal-close">✓&nbsp; Entendido</button>
            </div>
        </div>
    </div>

    <div id="login-loader" class="login-loader" style="display: none;">
        <div class="loader-card">
            <div class="loader-icon-container">
                <svg class="spinner-svg" viewBox="0 0 100 100">
                    <circle class="spinner-outer-ring" cx="50" cy="50" r="49" fill="none"></circle>
                    <circle cx="50" cy="50" r="46" fill="none" stroke="rgba(255, 255, 255, 0.15)" stroke-width="4"></circle>
                    <circle cx="50" cy="50" r="46" fill="none" stroke="#3b82f6" stroke-width="4" stroke-dasharray="0 289" stroke-linecap="round" class="spinner-path"></circle>
                </svg>
                <div class="shield-icon">
                    <!-- Icono de success (check) -->
                    <svg xmlns="http://www.w3.org/2000/svg" style="width: 32px; height: 32px; margin-top: 3px; fill: none !important; stroke: currentColor;" viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                        <polyline points="22 4 12 14.01 9 11.01"></polyline>
                    </svg>
                </div>
            </div>
            <h2 id="loader-title">Actualizando...</h2>
            <p id="loader-text">Por favor, espera un momento...</p>

            <div class="progress-wrapper">
                <div class="progress-track">
                    <div class="progress-fill" id="progress-bar">
                        <div class="progress-glow"></div>
                    </div>
                </div>
                <div class="progress-percentage" id="progress-text">0%</div>
            </div>

            <div class="status-section" id="status-section">
                <div class="status-content">
                    <div class="status-icon-success">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="20 6 9 17 4 12"></polyline>
                        </svg>
                    </div>
                    <div class="status-text-wrapper">
                        <h4>¡Contraseña lista!</h4>
                        <p>Redirigiendo al sistema...</p>
                    </div>
                    <div class="status-dots">
                        <span></span><span></span><span></span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="/Clinica_Saas/public/assets/js/reset-password.js?v=1"></script>
    <script src="/Clinica_Saas/public/assets/js/particles.js"></script>
    <script src="/Clinica_Saas/public/assets/js/page-loader.js"></script>
</body>

</html>