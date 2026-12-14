<?php

declare(strict_types=1); ?>
<?php
$step = $view['step'];
$data = $view['data'];
$errors = $view['errors'];
$complete = $view['complete'];
?>
<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CliniSaaS | Sistema Clínico</title>
    <link rel="icon" href="/Clinica_Saas/public/assets/img/favicon.png">
    <link rel="stylesheet" href="/Clinica_Saas/public/assets/css/login.css?v=<?= assetVersion('public/assets/css/login.css') ?>">
    <link rel="stylesheet" href="/Clinica_Saas/public/assets/css/icons.css?v=<?= assetVersion('public/assets/css/icons.css') ?>">
    <link rel="stylesheet" href="/Clinica_Saas/public/assets/css/particles.css?v=<?= assetVersion('public/assets/css/particles.css') ?>">
    <link rel="stylesheet" href="/Clinica_Saas/public/assets/css/register-wizard.css?v=<?= assetVersion('public/assets/css/register-wizard.css') ?>">
    <link rel="stylesheet" href="/Clinica_Saas/public/assets/css/auth-form.css?v=<?= assetVersion('public/assets/css/auth-form.css') ?>">
    <link rel="stylesheet" href="/Clinica_Saas/public/assets/css/register-layout-fix.css?v=<?= assetVersion('public/assets/css/register-layout-fix.css') ?>">
    <link rel="stylesheet" href="/Clinica_Saas/public/assets/css/page-loader.css?v=<?= assetVersion('public/assets/css/page-loader.css') ?>">
    <link rel="stylesheet" href="/Clinica_Saas/public/assets/css/ruc-lookup.css?v=<?= assetVersion('public/assets/css/ruc-lookup.css') ?>">
    <link rel="stylesheet" href="/Clinica_Saas/public/assets/css/validation-modal.css?v=<?= assetVersion('public/assets/css/validation-modal.css') ?>">
    <link rel="stylesheet" href="/Clinica_Saas/public/assets/css/autofill-fix.css?v=<?= assetVersion('public/assets/css/autofill-fix.css') ?>">
    <link rel="stylesheet" href="/Clinica_Saas/public/assets/css/app.css?v=<?= assetVersion('public/assets/css/app.css') ?>">
    <script defer src="/Clinica_Saas/public/assets/js/register-wizard.js?v=<?= assetVersion('public/assets/js/register-wizard.js') ?>"></script>
</head>

<body>
    <div id="page-loader" role="status" aria-live="polite" aria-label="Cargando página">
        <div class="page-loader-card">
            <svg class="page-loader-spinner" aria-hidden="true" viewBox="0 0 100 101" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path class="spinner-track" d="M100 50.5908C100 78.2051 77.6142 100.591 50 100.591C22.3858 100.591 0 78.2051 0 50.5908C0 22.9766 22.3858 0.59082 50 0.59082C77.6142 0.59082 100 22.9766 100 50.5908ZM9.08144 50.5908C9.08144 73.1895 27.4011 91.5091 50 91.5091C72.5989 91.5091 90.9186 73.1895 90.9186 50.5908C90.9186 27.9925 72.5989 9.67256 50 9.67256C27.4011 9.67256 9.08144 27.9925 9.08144 50.5908Z" />
                <path class="spinner-value" d="M93.9676 39.0409C96.393 38.4038 97.8624 35.9116 97.0079 33.5539C95.293 28.8227 92.871 24.3692 89.8167 20.348C85.8452 15.1192 80.8828 10.7238 75.2124 7.41289C69.5422 4.10194 63.2754 1.94025 56.7698 1.05124C51.7666 .367541 46.6976 .446843 41.7345 1.27873C39.2613 1.69328 37.813 4.19778 38.4501 6.62326C39.0873 9.04874 41.5694 10.4717 44.0505 10.1071C47.8511 9.54855 51.7191 9.52689 55.5402 10.0491C60.8642 10.7766 65.9928 12.5457 70.6331 15.2552C75.2735 17.9648 79.3347 21.5619 82.5849 25.841C84.9175 28.9121 86.7997 32.2913 88.1811 35.8758C89.083 38.2158 91.5421 39.6781 93.9676 39.0409Z" />
            </svg>
            <span>Cargando...</span>
        </div>
    </div>
    <canvas id="particles-background" aria-hidden="true"></canvas>
    <main class="login-shell wizard-shell">
        <section class="login-card wizard-card">
            <nav class="wizard-steps">
                <?php foreach (['Crear cuenta', 'Verificar correo', 'Registrar clínica', 'Activar Trial'] as $number => $label): ?>
                    <span class="<?= $step === $number + 1 ? 'active' : ($step > $number + 1 ? 'done' : '') ?>">
                        <b><?= $number + 1 ?></b>
                        <?= $label ?>
                    </span>
                <?php endforeach; ?>
            </nav>
            <?php if ($complete): ?>
                <div class="success-state" style="padding: 0; margin-top: -15px;">
                    <?php
                    $endDate = new \DateTime();
                    $endDate->modify('+15 days');
                    $months = ['January' => 'enero', 'February' => 'febrero', 'March' => 'marzo', 'April' => 'abril', 'May' => 'mayo', 'June' => 'junio', 'July' => 'julio', 'August' => 'agosto', 'September' => 'septiembre', 'October' => 'octubre', 'November' => 'noviembre', 'December' => 'diciembre'];
                    $monthStr = $months[$endDate->format('F')] ?? 'junio';
                    $formattedDate = $endDate->format('d') . ' de ' . $monthStr . ' de ' . $endDate->format('Y');
                    ?>
                    <h1 class="mb-1 font-semibold text-gray-800 text-title-xm dark:text-white/90 sm:text-title-md">¡Tu clínica ha sido creada <span style="color: #145a9e;">con éxito!</span></h1>
                    <p>Tu prueba gratuita de <span style="color: #0d9488; font-weight: 600;">15 días</span> ya está activa.</p>
                    <div style="display: flex; align-items: center; justify-content: center; gap: 16px; background-color: #f0fdfa; border: 1px solid #ccfbf1; border-radius: 12px; padding: 16px 24px; max-width: 480px; margin: 25px auto 15px auto;">
                        <div style="flex-shrink: 0; display: flex; align-items: center; justify-content: center; width: 44px; height: 44px; background-color: #ccfbf1; border-radius: 50%; color: #0d9488;">
                            <svg style="width: 24px; height: 24px;" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"></path>
                            </svg>
                        </div>
                        <div style="text-align: left; color: #63748e; font-size: 14px; line-height: 1.4;">
                            <p style="margin: 0; padding: 0; color: inherit; font-size: inherit;">Tu prueba finalizará el <strong style="color: #0d9488; font-weight: 600;"><?= $formattedDate ?>.</strong></p>
                            <p style="margin: 0; padding: 0; font-size: 13px; color: inherit;">Te avisaremos antes de que termine.</p>
                        </div>
                    </div>
                    <div class="auth-form" style="overflow: visible !important; padding-bottom: 10px;">
                        <button class="submit" type="button" onclick="window.location.href='/Clinica_Saas/'" style="width: 100%;">
                            Ingresar al Portal <span style="position: relative; top: -1px;">→</span>
                        </button>
                    </div>
                </div>
            <?php else: ?>
                <h1 class="mb-1 font-semibold text-gray-800 text-title-xm dark:text-white/90 sm:text-title-md"><?= ['Crear cuenta', 'Verifica tu correo electrónico', 'Registrar clínica', 'Activar Trial'][$step - 1] ?></h1>
                <p class="wizard-subtitle"><?= $step === 2 ? 'Hemos enviado un código de verificación de 6 dígitos a <strong>' . htmlspecialchars($data['email'] ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</strong>' : ['Comienza a gestionar tu clínica.', '', 'Completa los datos generales de tu clínica.', 'Confirma tu prueba gratuita de 15 días'][$step - 1] ?></p>
                <?php if ($errors): ?>
                    <script>
                        document.addEventListener('DOMContentLoaded', () => {
                            const validationModal = document.querySelector('#validation-modal');
                            const validationModalMessage = document.querySelector('#validation-modal-message');
                            if (validationModal && validationModalMessage) {
                                validationModalMessage.innerHTML = '<?= addslashes(htmlspecialchars(implode("<br>", $errors), ENT_QUOTES, "UTF-8")) ?>';
                                validationModal.classList.add('is-visible');
                            }
                        });
                    </script>
                <?php endif; ?>
                <form class="auth-form step-<?= $step ?>" method="post" autocomplete="off" data-register-form>
                    <input type="hidden" name="_csrf" value="<?= htmlspecialchars(Csrf::token(), ENT_QUOTES, 'UTF-8') ?>">
                    <input type="hidden" name="step" value="<?= $step ?>">
                    <?php if ($step === 1): ?>
                        <div class="wizard-grid">
                            <label>Nombres
                                <input name="nombres" value="<?= htmlspecialchars($data['nombres'] ?? '') ?>" placeholder="Ingresa tus nombres" required>
                            </label>
                            <label>Apellidos
                                <input name="apellidos" value="<?= htmlspecialchars($data['apellidos'] ?? '') ?>" placeholder="Ingresa tus apellidos" required>
                            </label>
                        </div>
                        <label>Correo electrónico
                            <input type="email" name="email" value="<?= htmlspecialchars($data['email'] ?? '') ?>" placeholder="Ingresa tu correo electrónico" required>
                        </label>
                        <label>Teléfono
                            <input type="tel" name="telefono" inputmode="numeric" maxlength="9" pattern="[0-9]{9}" value="<?= htmlspecialchars($data['telefono'] ?? '') ?>" placeholder="Ingresa tu teléfono" required>
                        </label>
                        <div class="wizard-grid">
                            <label>Contraseña
                                <input type="password" name="password" placeholder="Ingresa tu contraseña" required>
                            </label>
                            <label>Confirmar contraseña
                                <input type="password" name="password_confirmation" placeholder="Confirma tu contraseña" required>
                            </label>
                        </div>
                    <?php elseif ($step === 2): ?>
                        <div class="step-icon">✉</div>
                        <label>Código de verificación
                            <input class="code-input" name="verification_code" maxlength="6" inputmode="numeric" placeholder="000000" required>
                        </label>
                    <?php elseif ($step === 3): ?>
                        <label>RUC
                            <input name="ruc" value="<?= htmlspecialchars($data['ruc'] ?? '') ?>" placeholder="Ingresa el ruc" required>
                        </label>
                        <label>Razón social
                            <input name="razon_social" value="<?= htmlspecialchars($data['razon_social'] ?? '') ?>" placeholder="Ingresa la razón social" required>
                        </label>
                        <label>Nombre comercial
                            <input name="nombre_comercial" value="<?= htmlspecialchars($data['nombre_comercial'] ?? '') ?>" placeholder="Ingresa el nombre comercial" required>
                        </label>
                        <div class="wizard-grid">
                            <label>Teléfono
                                <input name="clinica_telefono" value="<?= htmlspecialchars($data['clinica_telefono'] ?? '') ?>" placeholder="Ingresa el teléfono" required>
                            </label>
                            <label>Correo institucional
                                <input type="email" name="clinica_email" value="<?= htmlspecialchars($data['clinica_email'] ?? '') ?>" placeholder="Ingresa el correo institucional" required>
                            </label>
                        </div>
                        <label>Dirección
                            <input name="direccion" value="<?= htmlspecialchars($data['direccion'] ?? '') ?>" placeholder="Ingresa la dirección" required>
                        </label>
                    <?php else: ?>
                        <h2>Activa tu prueba gratuita</h2>
                        <p class="trial-copy">Disfruta todas las funcionalidades de CLINEXA durante 15 días.</p>
                        <div class="trial-box">
                            <b>Plan Trial</b>
                            <span>Duración: <strong>15 días</strong></span>
                            <span>Módulos: <strong>Todos los módulos</strong></span>
                        </div>
                    <?php endif; ?>
                    <button class="wizard-button" type="submit">
                        <?= $step === 4 ? 'Activar prueba gratuita' : 'Continuar' ?>
                        <span><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"></path><path d="m12 5 7 7-7 7"></path></svg></span>
                    </button>
                </form>
            <?php endif; ?>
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
    <script src="/Clinica_Saas/public/assets/js/particles.js?v=<?= assetVersion('public/assets/js/particles.js') ?>"></script>
    <script src="/Clinica_Saas/public/assets/js/page-loader.js?v=<?= assetVersion('public/assets/js/page-loader.js') ?>"></script>
</body>

</html>
