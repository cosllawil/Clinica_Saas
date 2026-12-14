<?php
$accessFlash = !isset($accessAlert) ? AccessResponse::pullAlert() : null;
$accessAlert = $accessAlert ?? $accessFlash;
$accessStandalone = isset($accessAlert) && $accessFlash === null;
?>
    <div id="validation-modal" class="validation-modal<?= isset($accessAlert) ? ' is-visible' : '' ?>" <?= $accessFlash !== null ? 'data-access-alert="true"' : '' ?> role="dialog" aria-modal="true" aria-labelledby="validation-modal-title" aria-describedby="validation-modal-message">
        <div class="validation-modal__dialog">
            <div class="validation-modal__body">
                <div class="validation-modal__icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" focusable="false">
                        <path d="M10.3 3.7 2.2 18a2 2 0 0 0 1.7 3h16.2a2 2 0 0 0 1.7-3L13.7 3.7a2 2 0 0 0-3.4 0Z" />
                        <path class="validation-modal__icon-mark" d="M12 9v4.5M12 17h.01" />
                    </svg>
                </div>
                <div class="validation-modal__content">
                    <h2 id="validation-modal-title"><?= htmlspecialchars($accessAlert['title'] ?? 'Validación', ENT_QUOTES, 'UTF-8') ?></h2>
                    <p id="validation-modal-message"><?= htmlspecialchars($accessAlert['message'] ?? '', ENT_QUOTES, 'UTF-8') ?></p>
                </div>
            </div>
            <div class="validation-modal__footer">
                <button type="<?= $accessStandalone ? 'submit' : 'button' ?>" id="validation-modal-close"<?= $accessStandalone ? ' form="access-alert-return" autofocus' : '' ?>>✓&nbsp; Entendido</button>
            </div>
        </div>
    </div>
