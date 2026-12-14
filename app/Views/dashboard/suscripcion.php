<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/png" href="/Clinica_Saas/public/assets/img/favicon.png">
    <title>Acceso Suspendido | CliniSaaS</title>
    <link rel="stylesheet" href="/Clinica_Saas/public/assets/css/auth-bundle.css?v=<?= assetVersion('public/assets/css/auth-bundle.css') ?>">
    <link rel="stylesheet" href="/Clinica_Saas/public/assets/css/icons.css?v=<?= assetVersion('public/assets/css/icons.css') ?>">
    <link rel="stylesheet" href="/Clinica_Saas/public/assets/css/security-card.css?v=<?= assetVersion('public/assets/css/security-card.css') ?>">
    <link rel="stylesheet" href="/Clinica_Saas/public/assets/css/font-sizes.css?v=<?= assetVersion('public/assets/css/font-sizes.css') ?>">
    <link rel="stylesheet" href="/Clinica_Saas/public/assets/css/particles.css?v=<?= assetVersion('public/assets/css/particles.css') ?>">
    <link rel="stylesheet" href="/Clinica_Saas/public/assets/css/brand-link.css?v=<?= assetVersion('public/assets/css/brand-link.css') ?>">
    <link rel="stylesheet" href="/Clinica_Saas/public/assets/css/register-prompt.css?v=<?= assetVersion('public/assets/css/register-prompt.css') ?>">
    <link rel="stylesheet" href="/Clinica_Saas/public/assets/css/page-loader.css?v=<?= assetVersion('public/assets/css/page-loader.css') ?>">
    <link rel="stylesheet" href="/Clinica_Saas/public/assets/css/validation-modal.css?v=<?= assetVersion('public/assets/css/validation-modal.css') ?>">
    <link rel="stylesheet" href="/Clinica_Saas/public/assets/css/app.css?v=<?= assetVersion('public/assets/css/app.css') ?>">
    <link rel="stylesheet" href="/Clinica_Saas/public/assets/css/suscripcion.css?v=<?= assetVersion('public/assets/css/suscripcion.css') ?>">
    <script src="https://unpkg.com/lucide@latest"></script>
</head>

<body oncontextmenu="return false;">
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
        <section class="login-card suscripcion-card" aria-labelledby="login-title">
            <header class="brand">
                <img class="login-logo" src="/Clinica_Saas/public/assets/img/LogoLogin.png" alt="CliniSaaS - Sistema Clínico">
            </header>
            <div class="intro suscripcion-intro">
                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-red-50 text-red-600 text-[11px] font-semibold mb-3 border border-red-100 suscripcion-badge">
                    <i data-lucide="clock" class="w-3 h-3"></i> Período de gracia finalizado
                </span>
                <h1 class="text-2xl font-bold text-slate-900 tracking-tight suscripcion-title">Acceso suspendido</h1>
                <p class="login-subtitle suscripcion-subtitle">El período de gracia de tu suscripción ha finalizado. Para continuar usando CliniSaaS y acceder a todas las funcionalidades, regulariza tu pago.</p>
            </div>
            <div class="auth-form suscripcion-form">
                <button class="submit w-full btn-suscripcion-renew" type="button">Renovar Suscripción Ahora <span>→</span></button>
                <button id="btn-suscripcion-logout" class="submit secondary-btn w-full btn-suscripcion-logout" type="button">
                    <i data-lucide="log-out" class="w-4 h-4"></i> Cerrar sesión
                </button>
            </div>
        </section>
        <footer>
            <small>Copyright © <?= date('Y') ?> | Desarrollado por <a href="https://wcoscol.com/" target="_blank" rel="noopener noreferrer">wcoscol</a></small>
        </footer>
    </main>
    <script src="/Clinica_Saas/public/assets/js/particles.js?v=<?= assetVersion('public/assets/js/particles.js') ?>"></script>
    <script src="/Clinica_Saas/public/assets/js/page-loader.js?v=<?= assetVersion('public/assets/js/page-loader.js') ?>"></script>
    <script src="/Clinica_Saas/public/assets/js/suscripcion.js?v=<?= assetVersion('public/assets/js/suscripcion.js') ?>"></script>
    <?php require __DIR__ . '/../components/validation_modal.php'; ?>
    <script defer src="/Clinica_Saas/public/assets/js/access-response.js?v=<?= assetVersion('public/assets/js/access-response.js') ?>"></script>
</body>

</html>