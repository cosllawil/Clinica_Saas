<?php
require_once __DIR__ . '/../components/form_components.php';
$escape = static fn($value): string => htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
$clinics = [];
foreach ($branches as $branch) $clinics[$branch['id_clinica']] = $branch['nombre_comercial'];
$clinicOptions = '<option value="">Seleccione clínica...</option>';
foreach ($clinics as $id => $name) $clinicOptions .= '<option value="'.(int)$id.'">'.$escape($name).'</option>';
$providerOptions = '';
foreach (ReniecService::PROVIDERS as $key => $label) {
    $available = $key === 'NINGUNO' || ReniecService::available($key);
    $providerOptions .= '<option value="'.$escape($key).'"'.($available ? '' : ' disabled').'>'.$escape($label).'</option>';
}
$monthOptions = '';
$monthNames = ['Enero','Febrero','Marzo','Abril','Mayo','Junio','Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre'];
$cursor = new DateTimeImmutable(date('Y-m-01'));
$oldest = new DateTimeImmutable('2020-01-01');
while ($cursor >= $oldest) {
    $value = $cursor->format('Y-m');
    $label = $monthNames[(int)$cursor->format('n') - 1].' '.$cursor->format('Y');
    $monthOptions .= '<option value="'.$escape($value).'"'.($value === $month ? ' selected' : '').'>'.$escape($label).'</option>';
    $cursor = $cursor->modify('-1 month');
}
$buttonClass = 'inline-flex items-center justify-center gap-2 text-white text-[14.5px] font-bold py-2 px-4 rounded-lg transition-all';
?>
<div class="paciente-wrapper" id="reniec-admin">
    <div class="perfil-page-banner">
        <div class="perfil-page-banner__pattern" aria-hidden="true"></div>
        <div class="perfil-page-banner__content"><i data-lucide="plug"></i><div><h2>Configuración de APIs RENIEC</h2><p>Gestiona los proveedores y su asignación por clínica y sede.</p></div></div>
        <a href="/Clinica_Saas/dashboard" class="perfil-page-banner__back">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M19 12H5" />
                <path d="m12 19-7-7 7-7" />
            </svg>
            Volver al Inicio</a>
    </div>
    <div class="bg-white dark:bg-[#122442] rounded-xl shadow-sm dark:shadow-lg border border-slate-200 dark:border-[#274365] overflow-hidden w-full relative transition-colors">
        <div class="p-6 md:p-8 space-y-6">
            <div class="border-b border-slate-200 dark:border-slate-700/50 mb-6 mb-6-custom"><h3 class="text-lg font-semibold text-slate-800 dark:text-white">Gestión de integraciones</h3><p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Administra el acceso a las consultas de identidad por sucursal.</p></div>
            <section class="border border-slate-200 dark:border-slate-700 rounded-xl overflow-hidden">
                <div class="card-header-bg border-b border-slate-200 dark:border-slate-700 px-5 py-4"><h3 class="font-semibold text-slate-800 dark:text-white">Configuración de proveedores</h3></div>
                <div class="p-5 space-y-4">
                    <?php foreach (ReniecService::PROVIDERS as $key => $label): if ($key === 'NINGUNO') continue; $available = ReniecService::available($key); ?>
                    <div class="flex flex-wrap items-center gap-3">
                        <i data-lucide="server" class="w-5 h-5 text-slate-500"></i>
                        <div class="flex-1">
                            <div class="patient-name"><?= $escape($label) ?></div>
                            <p class="text-sm text-slate-500 dark:text-slate-400"><?= match ($key) { 'MASITAPREX' => 'RENIEC Full – Biometría facial', 'VESALIO' => 'Consulta de datos básicos de identidad', default => 'Consulta de datos personales y fotografía' } ?></p>
                        </div>
                        <?php if ($key === 'MASITAPREX' && $available): ?>
                            <div class="text-right" aria-label="Último saldo confirmado de MasitaPrex">
                                <?php if (($masitaPrexBalance['tipo'] ?? null) === 'creditos' && is_int($masitaPrexBalance['creditosRestantes'] ?? null)): ?>
                                    <?php $credits=$masitaPrexBalance['creditosRestantes']; $cost=ReniecService::MASITAPREX_CREDIT_COST; ?>
                                    <div class="font-semibold <?= $credits < $cost ? 'text-red-600' : ($credits <= 15 ? 'text-amber-600' : 'text-green-600') ?>"><?= $credits ?> créditos</div>
                                    <p class="text-sm text-slate-500 dark:text-slate-400"><?= intdiv($credits,$cost) ?> consultas disponibles</p>
                                <?php elseif (($masitaPrexBalance['tipo'] ?? null) === 'dedicado'): ?>
                                    <div class="patient-name"><?= (int)$masitaPrexBalance['consultasRestantes'] ?> consultas restantes</div>
                                <?php elseif (($masitaPrexBalance['tipo'] ?? null) === 'ilimitado'): ?>
                                    <div class="patient-name">Plan ilimitado</div>
                                <?php else: ?>
                                    <div class="patient-name">Saldo sin confirmar</div>
                                <?php endif; ?>
                                <p class="text-sm text-slate-500 dark:text-slate-400"><?= $masitaPrexBalance ? 'Último saldo: '.$escape(date('d/m/Y H:i',strtotime($masitaPrexBalance['created_at']))) : 'Disponible tras una consulta externa exitosa' ?></p>
                            </div>
                        <?php endif; ?>
                        <span class="badge <?= $available ? 'badge-masculino' : 'badge-na' ?>"><?= $available ? 'DISPONIBLE' : 'NO DISPONIBLE' ?></span>
                    </div>
                    <?php endforeach; ?>
                </div>
            </section>
            <section class="border border-slate-200 dark:border-slate-700 rounded-xl overflow-hidden">
                <div class="card-header-bg border-b border-slate-200 dark:border-slate-700 px-5 py-4"><h3 class="font-semibold text-slate-800 dark:text-white">Asignación de API por clínica y sede</h3></div>
                <form id="reniec-admin-form" action="/Clinica_Saas/integraciones/apis" method="post" class="p-5 space-y-4" autocomplete="off">
                    <input type="hidden" name="_csrf" value="<?= $escape(Csrf::token()) ?>">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        <?= renderSelect('Clínica', 'reniec_clinica', 'hospital', $clinicOptions) ?>
                        <?= renderSelect('Sucursal', 'sede_id', 'building-2', '<option value="">Seleccione sede...</option>', 'disabled') ?>
                        <?= renderSelect('Proveedor API', 'proveedor', 'server', $providerOptions, 'disabled') ?>
                    </div>
                </form>
            </section>
            <div class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#0f172a] p-4 min-w-0">
<div class="table-action-toolbar mb-6 flex flex-wrap items-center gap-3"><button type="submit" form="reniec-admin-form" id="reniec-admin-save" class="<?= $buttonClass ?> bg-blue-600 hover:bg-blue-700"><i data-lucide="save" class="w-[18px] h-[18px]"></i>Guardar Configuración</button><button type="button" id="reniec-admin-clear" class="<?= $buttonClass ?> bg-red-600 hover:bg-red-700"><i data-lucide="rotate-ccw" class="w-[18px] h-[18px]"></i>Limpiar</button></div>
            <article class="dash-panel paciente-panel">
                <div class="panel-heading paciente-panel-heading"><h2 class="panel-title-custom paciente-panel-title">Configuraciones registradas</h2><div class="paciente-search-wrapper reniec-table-tools"><div class="reniec-period-control"><?= renderSelect('', 'mes', 'calendar', $monthOptions, 'aria-label="Mes de consultas"') ?></div><div class="search-form"><i data-lucide="search" class="search-icon"></i><input type="text" id="reniec-admin-search" class="search-input" placeholder="Buscar clínica o sucursal..." autocomplete="off"></div></div></div>
                <div class="table-container paciente-results-scroll"><table class="pacientes-table"><thead><tr class="table-header-row">
                    <?php foreach (['Clínica','Sucursal','Proveedor API','Estado','MasitaPrex','Santa Rosa','Vesalio','Total'] as $heading): ?><th scope="col" class="table-header-cell whitespace-nowrap"><?= $heading ?></th><?php endforeach; ?>
                </tr></thead><tbody id="reniec-admin-list">
                <?php foreach ($branches as $branch): $provider = $branch['proveedor']; $enabled = $provider !== 'NINGUNO' && ReniecService::available($provider) && (int)$branch['estado'] === 1; ?>
                    <tr class="paciente-item !cursor-default" data-clinica="<?= (int)$branch['id_clinica'] ?>" data-sede="<?= (int)$branch['id_sede'] ?>" data-provider="<?= $escape($provider) ?>" data-enabled="<?= (int)$branch['estado'] ?>">
                        <td class="table-cell whitespace-nowrap"><?= $escape($branch['nombre_comercial']) ?></td><td class="table-cell whitespace-nowrap"><?= $escape($branch['nombre'] ?? 'Sin sucursales') ?></td><td class="table-cell whitespace-nowrap"><?= $escape(ReniecService::PROVIDERS[$provider] ?? $provider) ?></td><td class="table-cell whitespace-nowrap"><span class="badge <?= $enabled ? 'badge-masculino' : 'badge-na' ?>"><?= $enabled ? 'ACTIVO' : 'INACTIVO' ?></span></td>
                        <?php $counts=$consumption[(int)$branch['id_sede']]??[]; $total=0; foreach(['MASITAPREX','BASICA','VESALIO'] as $code): $count=(int)($counts[$code]??0); $total+=$count; ?>
                        <td class="table-cell whitespace-nowrap" data-consumption="<?= $escape($code) ?>"><?= $count ?></td>
                        <?php endforeach; ?><td class="table-cell whitespace-nowrap font-semibold" data-consumption="TOTAL"><?= $total ?></td>
                    </tr>
                <?php endforeach; ?>
                    <tr id="reniec-admin-empty" hidden><td colspan="8" class="empty-state-cell"><div class="empty-state-container"><svg width="68" height="68" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="empty-state-icon">
                                                <ellipse cx="12" cy="22" rx="9" ry="1.5" fill="#f1f5f9" />
                                                <path d="M4 7C4 5.34315 5.34315 4 7 4H9.5C10.3284 4 11.1213 4.32843 11.7071 4.91421L13.2929 6.5C13.8787 7.08579 14.6716 7.41421 15.5 7.41421H17C18.6569 7.41421 20 8.75736 20 10.4142V17C20 18.6569 18.6569 20 17 20H7C5.34315 20 4 18.6569 4 17V7Z" fill="#e2e8f0" />
                                                <path d="M2.5 12.5C2.5 11.6716 3.17157 11 4 11H20C20.8284 11 21.5 11.6716 21.5 12.5L20.4439 17.7806C20.129 19.3551 18.7547 20.5 17.1487 20.5H6.85127C5.24525 20.5 3.871 19.3551 3.55613 17.7806L2.5 12.5Z" fill="#cbd5e1" stroke="#fff" stroke-width="1" />
                                            </svg><span class="empty-state-text">No se encontraron configuraciones.</span></div></td></tr>
                </tbody></table></div>
                <div class="table-footer-pagination"><span class="pagination-info" id="reniec-admin-count"></span><div class="pagination-controls"><button type="button" class="btn-page" id="reniec-admin-prev"><i data-lucide="chevron-left" class="w-4 h-4"></i>Anterior</button><div class="page-current" id="reniec-admin-page">1</div><button type="button" class="btn-page" id="reniec-admin-next">Siguiente<i data-lucide="chevron-right" class="w-4 h-4"></i></button></div></div>
            </article>
</div>
        </div>
    </div>
</div>
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/perfil.css?v=<?= assetVersion('public/assets/css/perfil.css') ?>">
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/empleados.css?v=<?= assetVersion('public/assets/css/empleados.css') ?>">
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/paciente.css?v=<?= assetVersion('public/assets/css/paciente.css') ?>">
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/reniec_admin.css?v=<?= assetVersion('public/assets/css/reniec_admin.css') ?>">
<script defer src="/Clinica_Saas/public/assets/js/reniec_admin.js?v=<?= assetVersion('public/assets/js/reniec_admin.js') ?>"></script>
