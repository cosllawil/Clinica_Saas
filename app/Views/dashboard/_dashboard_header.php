            <header class="dash-header">
                <button id="btn-nav-hamburger" class="nav-hamburger" type="button" aria-label="Abrir menú">☰</button>
                <?php if (!empty($isBranchSelectionPage) && !$isSuperAdmin && empty($needsSetup)): ?>
                    <?php $branchCount = count($sedes ?? $clinicBranches ?? []); ?>
                    <div class="branch-switcher branch-count-control" aria-label="<?= $branchCount ?> <?= $branchCount === 1 ? 'sede activa' : 'sedes activas' ?>">
                        <i data-lucide="building-2" aria-hidden="true"></i>
                        <span><?= $branchCount ?> <?= $branchCount === 1 ? 'sede' : 'sedes' ?></span>
                    </div>
                <?php elseif (!$isSuperAdmin && $clinicBranches && empty($needsSetup) && !empty($_SESSION['sede_elegida'])): ?>
                    <?php $activeBranch = null;
                    foreach ($clinicBranches as $branchOption) {
                        if ((int)$branchOption['id_sede'] === $currentBranchId) {
                            $activeBranch = $branchOption;
                            break;
                        }
                    }
                    $activeBranch = $activeBranch ?: ($clinicBranches[0] ?? null); ?>
                    <div class="branch-switcher branch-count-control branch-name-control" aria-label="Sede activa">
                        <i data-lucide="building-2" aria-hidden="true"></i>
                        <span title="<?= htmlspecialchars((string)($activeBranch['nombre'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars((string)($activeBranch['nombre'] ?? ''), ENT_QUOTES, 'UTF-8') ?></span>
                    </div>
                <?php endif; ?>
                <div class="dash-mobile-brand">Clini<span>SaaS</span></div>
                <div class="dash-search"><span>⌕</span><input id="input-global-search" type="search" placeholder="Buscar paciente, cita..." aria-label="Buscar"></div>
                <div class="dash-header-actions"><button id="btn-notifications" type="button" class="header-action" aria-label="Notificaciones" aria-expanded="false" <?php if (!$isSuperAdmin && empty($needsSetup) && empty($isBranchSelectionPage) && !empty($_SESSION['sede_elegida']) && !empty($_SESSION['clinica_id']) && !empty($_SESSION['sede_id']) && !empty($_SESSION['usuario_id'])): ?>data-farmacia-context="<?= (int)$_SESSION['clinica_id'] ?>:<?= (int)$_SESSION['sede_id'] ?>:<?= (int)$_SESSION['usuario_id'] ?>"<?php endif; ?>>♧<b>0</b></button><span class="header-divider"></span>
                    <div id="dropdown-user-profile" class="dash-user" data-name="<?= htmlspecialchars($loggedName, ENT_QUOTES, 'UTF-8') ?>" data-email="<?= htmlspecialchars((string)($_SESSION['correo'] ?? $_SESSION['email'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" data-needs-setup="<?= $needsSetup ? 'true' : 'false' ?>"><span class="user-avatar" <?= $avatarStyle ?>><?= $avatarHtml ?></span><span><strong><?= htmlspecialchars($shortName, ENT_QUOTES, 'UTF-8') ?></strong><small><?= htmlspecialchars($userRoleLabel, ENT_QUOTES, 'UTF-8') ?></small></span></div>
                </div>
            </header>
