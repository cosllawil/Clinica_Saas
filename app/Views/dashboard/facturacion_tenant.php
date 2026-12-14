<?php
require_once __DIR__.'/../components/form_components.php';
require_once __DIR__.'/../../Core/VisibleText.php';
$e=static fn($v)=>htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');
$csrf=$e(Csrf::token());
$url='/Clinica_Saas/configuracion/facturacion';
$active=$integrationEnabled&&!empty($beta['estado']);
$sectionClass='border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#0f172a] shadow-sm overflow-hidden';
$headerClass='card-header-bg border-b border-slate-200 dark:border-slate-700 px-5 py-4';
$headingClass='text-[13.5px] font-semibold text-[#1e293b] dark:text-white';
$helpClass='text-[13.5px] text-slate-500 dark:text-slate-400';
$saveClass='bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium py-2.5 px-5 rounded-lg shadow-sm transition-colors inline-flex items-center disabled:opacity-50';
$cancelClass='btn-rojo text-sm font-medium py-2.5 px-5 rounded-lg shadow-sm transition-colors inline-flex items-center';
$field=static function($cfg,$label,$name,$icon,$placeholder,$max,$default='',$extra='')use($e){return renderInput($label,$name,$icon,$placeholder,'text','required maxlength="'.$max.'" value="'.$e($cfg[$name]??$default).'" aria-label="'.$e($label).'" '.$extra);};
?>
<?php foreach(['perfil','historia','paciente','farmacia_inventario','farmacia_operaciones','gestion_pagos','farmacia_pos','administracion_cajas','farmacia_vencimientos','farmacia_productos'] as $css): ?>
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/<?= $css ?>.css?v=<?= assetVersion('public/assets/css/'.$css.'.css') ?>">
<?php endforeach; ?>
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/facturacion_correo.css?v=<?= assetVersion('public/assets/css/facturacion_correo.css') ?>">
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/historia_clinica.css?v=<?= assetVersion('public/assets/css/historia_clinica.css') ?>">
<div class="historia-page space-y-6" id="fi-root" data-mode="facturacion">
    <div class="perfil-page-banner">
        <div class="perfil-page-banner__pattern" aria-hidden="true"></div>
        <div class="perfil-page-banner__content"><i data-lucide="settings"></i><div>
            <h2>Configuración de Facturación Electrónica</h2>
            <p>Administre los datos tributarios y el ambiente de emisión de su clínica.</p>
        </div></div>
        <a href="/Clinica_Saas/dashboard" class="perfil-page-banner__back"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5"/><path d="m12 19-7-7 7-7"/></svg>Volver al Inicio</a>
    </div>
    <?php if($message!==''): ?>
    <div id="fe-flash" hidden data-tone="<?= $success?'success':'error' ?>" data-message="<?= $e($message) ?>"></div>
    <?php endif; ?>
    <?php if($admin): ?>
    <div class="historia-card hc-module" id="fe-config" data-mode="<?= $e($selectedMode) ?>">
        <div class="historia-section-title"><h3 class="text-lg font-semibold text-slate-800 dark:text-white">Configuración tributaria</h3><p class="<?= $helpClass ?>">Seleccione la modalidad o el ambiente que desea configurar. Los datos fiscales y certificados se comparten por clínica y ambiente; la activación de Sandbox es independiente por sucursal.</p></div>
        <div class="hc-tabs mb-6" role="tablist" aria-label="Configuración de facturación">
            <?php foreach(['MODALIDAD'=>['settings','Modalidad de facturación'],'BETA'=>['flask-conical','Sandbox — Pruebas'],'PRODUCCION'=>['shield-check','Producción'],'HISTORY'=>['history','Historial de pruebas'],'SUMMARY'=>['file-stack','Resumen diario de boletas']] as $mode=>[$icon,$label]): ?>
            <?php if(!$integrationEnabled && !in_array($mode,['MODALIDAD','HISTORY'],true)) continue; ?>
            <button type="button" data-fe-mode="<?= $mode ?>" role="tab" id="fe-tab-<?= $mode ?>" aria-controls="fe-panel-<?= $mode ?>" aria-selected="<?= $selectedMode===$mode?'true':'false' ?>" tabindex="<?= $selectedMode===$mode?'0':'-1' ?>"><i data-lucide="<?= $icon ?>" class="w-4 h-4 mr-2"></i><?= $label ?></button>
            <?php endforeach; ?>
        </div>
        <div data-fe-panel="MODALIDAD" role="tabpanel" id="fe-panel-MODALIDAD" aria-labelledby="fe-tab-MODALIDAD" class="<?= $selectedMode==='MODALIDAD'?'':'hidden' ?>" <?= $selectedMode==='MODALIDAD'?'':'hidden' ?>>
    <section class="<?= $sectionClass ?>">
        <div class="<?= $headerClass ?>"><h3 class="<?= $headingClass ?>">Modalidad de facturación de la sucursal</h3></div>
        <form method="post" action="<?= $url ?>" class="p-5 historia-fields" novalidate>
            <input type="hidden" name="_csrf" value="<?= $csrf ?>"><input type="hidden" name="action" value="billing_mode">
            <div class="historia-grid two"><?php $modeOptions='';foreach(['INTERNA'=>'Gestión interna','EXTERNA'=>'Facturación externa','INTEGRADA'=>'Facturación electrónica integrada'] as $key=>$label){$modeOptions.='<option value="'.$e($key).'"'.($billingMode===$key?' selected':'').($key==='INTEGRADA'&&!$entitled?' disabled':'').'>'.$e($label).'</option>';} echo renderSelect('Modalidad','billing_mode','receipt',$modeOptions,'aria-label="Modalidad de facturación"'); ?></div>
            <p class="<?= $helpClass ?>"><?= $integrationEnabled?'Integración habilitada para esta sede. Producción permanece bloqueada.':'Caja y Farmacia conservan sus recibos internos. No se emitirán comprobantes electrónicos desde esta sede.' ?></p>
            <p class="<?= $helpClass ?>">Los recibos internos no sustituyen los comprobantes tributarios. En facturación externa, emita el documento en el sistema correspondiente sin duplicar ingresos.</p>
            <div class="historia-actions"><button type="submit" class="<?= $saveClass ?>"><i data-lucide="save" class="w-4 h-4 mr-2"></i>Guardar Cambios</button></div>
        </form>
    </section>
        </div>
        <?php if($integrationEnabled): ?>
        <?php foreach(['BETA'=>$beta,'PRODUCCION'=>$production] as $mode=>$cfg): $isBeta=$mode==='BETA'; ?>
        <form method="post" enctype="multipart/form-data" action="<?= $url ?>" autocomplete="off" novalidate data-fe-form="<?= $mode ?>" role="tabpanel" id="fe-panel-<?= $mode ?>" aria-labelledby="fe-tab-<?= $mode ?>" class="<?= $selectedMode===$mode?'':'hidden' ?>" <?= $selectedMode===$mode?'':'hidden' ?>>
            <input type="hidden" name="_csrf" value="<?= $csrf ?>"><input type="hidden" name="modo" value="<?= $mode ?>"><input type="hidden" name="action" value="save">
            <div class="historia-fields">
            <section class="<?= $sectionClass ?>">
                <div class="<?= $headerClass ?>"><h4 class="<?= $headingClass ?>">Datos tributarios</h4></div>
                <div class="p-5 historia-fields">
                    <p class="<?= $helpClass ?>"><?= $isBeta?'Utilice una identidad ficticia de prueba y un certificado de prueba.':'Ingrese los datos fiscales reales cuando estén disponibles. Guardarlos no habilita la emisión.' ?></p>
                    <div class="historia-grid two">
                        <div class="min-w-0">
                            <label for="fe-ruc-<?= $mode ?>" class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-300 mb-1.5 transition-colors">RUC</label>
                            <div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] pl-[12px] bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">
                                <span class="text-[#647892] dark:text-slate-400 w-[24px] shrink-0 flex items-center justify-center transition-colors"><i data-lucide="id-card" class="w-[18px] h-[18px]"></i></span>
                                <input id="fe-ruc-<?= $mode ?>" name="ruc" value="<?= $e($cfg['ruc']??'') ?>" placeholder="Ingrese 11 dígitos" required maxlength="11" inputmode="numeric" pattern="[0-9]{11}" aria-label="RUC" class="flex-1 min-w-0 w-full h-full border-0 outline-none focus:ring-0 p-0 text-sm text-[#243b5e] dark:text-slate-200 placeholder:text-[#7487a0] dark:placeholder:text-slate-500 bg-transparent ml-1 transition-colors">
                                <button type="button" data-fe-ruc-search class="h-full px-3 shrink-0 text-[#526783] dark:text-slate-300 bg-slate-50 dark:bg-slate-800 border-l-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-r-md font-medium hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors flex items-center text-sm disabled:opacity-50"><i data-lucide="search" class="w-3.5 h-3.5 mr-1.5"></i><span>Buscar</span></button>
                            </div>
                        </div>
                        <?= $field($cfg,'Razón social','razon_social','building','Ingrese razón social',200) ?>
                        <?= $field($cfg,'Dirección fiscal','direccion_fiscal','map-pin','Ingrese dirección fiscal',250) ?>
                        <?= $field($cfg,'Ubigeo','ubigeo','map','Ingrese 6 dígitos',6,'','inputmode="numeric" pattern="[0-9]{6}"') ?>
                    </div>
                </div>
            </section>
            <section class="<?= $sectionClass ?>">
                <div class="<?= $headerClass ?>"><h4 class="<?= $headingClass ?>">Credenciales SUNAT</h4></div>
                <div class="p-5 historia-fields">
                    <div class="historia-grid two">
                    <?php if($isBeta): ?>
                        <?= renderInput('Usuario SOL de prueba','beta_user','user','','text','readonly value="MODDATOS"') ?>
                        <?= renderInput('Contraseña SOL de prueba','beta_password','lock','','password','readonly value="moddatos"') ?>
                    <?php else: ?>
                        <?= renderInput('Usuario SOL','sol_user','user','Ingrese usuario SOL','text','autocomplete="off" maxlength="100" aria-label="Usuario SOL"') ?>
                        <?= renderInput('Contraseña SOL','sol_password','lock','Ingrese contraseña SOL','password','autocomplete="new-password" aria-label="Contraseña SOL"') ?>
                    <?php endif; ?>
                    </div>
                    <p class="<?= $helpClass ?>"><?= $isBeta?'Credenciales de prueba predefinidas por SUNAT.':(!empty($cfg['credenciales'])?'Credenciales almacenadas. Deje ambos campos vacíos para conservarlas.':'Las credenciales se almacenarán cifradas.') ?></p>
                </div>
            </section>
            <section class="<?= $sectionClass ?>">
                <div class="<?= $headerClass ?>"><h4 class="<?= $headingClass ?>">Certificado digital</h4></div>
                <div class="p-5 historia-fields">
                    <div class="historia-grid two">
                        <div class="min-w-0">
                            <label for="fe-cert-<?= $mode ?>" class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-300 mb-1.5">Certificado digital (.pfx / .p12)</label>
                            <div class="flex items-center gap-2 border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a]">
                                <i data-lucide="file-key" class="w-[18px] h-[18px] shrink-0 text-[#647892]"></i>
                                <span class="text-sm text-slate-500 dark:text-slate-400 flex-1 min-w-0 truncate" data-fe-filename>Ningún archivo seleccionado</span>
                                <button type="button" data-fe-file-button class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium py-1.5 px-3 rounded-lg inline-flex items-center shrink-0"><i data-lucide="upload" class="w-4 h-4 mr-1"></i>Seleccionar</button>
                                <input type="file" name="certificado" id="fe-cert-<?= $mode ?>" accept=".pfx,.p12" class="hidden" data-fe-file>
                            </div>
                        </div>
                        <?= renderInput('Contraseña del certificado','cert_password','lock','Ingrese contraseña','password','autocomplete="new-password" aria-label="Contraseña del certificado"') ?>
                    </div>
                    <?php if($isBeta): ?>
                    <div class="ft-toolbar flex flex-wrap items-center gap-3">
                        <button type="submit" name="generate_cert" value="1" class="ft-btn op-purple" <?= !empty($cfg['certificado'])?'disabled':'' ?>><i data-lucide="file-key"></i>Generar certificado de prueba</button>
                        <button type="submit" name="probe_beta" value="1" class="ft-btn ca-green"><i data-lucide="wifi"></i>Probar conexión</button>
                    </div>
                    <p class="<?= $helpClass ?>">Generar guarda también la configuración actual. El certificado es autofirmado, exclusivo de Sandbox y válido por un año. La prueba de conexión consulta el servicio BETA sin emitir documentos.</p>
                    <?php endif; ?>
                    <p class="<?= $helpClass ?>"><?= !empty($cfg['certificado'])?'Certificado almacenado de forma cifrada. Solo seleccione otro archivo para reemplazarlo.':'No hay certificado guardado.' ?></p>
                </div>
            </section>
            <section class="<?= $sectionClass ?>">
                <div class="<?= $headerClass ?>"><h4 class="<?= $headingClass ?>">Estado de emisión</h4></div>
                <div class="p-5 historia-fields">
                    <?php if($isBeta): ?>
                    <div class="historia-grid two"><?php $catalogEstado=$cfg['estado']??0;$catalogEstadoId='fe-beta-estado';require __DIR__.'/_catalog_estado.php'; ?></div>
                    <p class="<?= $helpClass ?>">Para activar Sandbox debe contar con un certificado de prueba guardado o seleccionado.</p>
                    <?php else: ?>
                    <input type="hidden" name="estado" value="0"><p class="<?= $helpClass ?>">Producción bloqueada hasta validar la emisión integral.</p>
                    <?php endif; ?>
                </div>
            </section>
            <div class="historia-actions"><a href="/Clinica_Saas/dashboard" class="<?= $cancelClass ?>"><i data-lucide="x" class="w-4 h-4 mr-2"></i>Cancelar</a><button type="submit" class="<?= $saveClass ?>"><i data-lucide="save" class="w-4 h-4 mr-2"></i>Guardar Cambios</button></div>
            </div>
        </form>
        <?php endforeach; ?>
        <?php endif; ?>
    <div data-fe-panel="HISTORY" role="tabpanel" id="fe-panel-HISTORY" aria-labelledby="fe-tab-HISTORY" class="<?= $selectedMode==='HISTORY'?'':'hidden' ?>" <?= $selectedMode==='HISTORY'?'':'hidden' ?>>
        <div class="historia-section-title"><h3 class="text-lg font-semibold text-slate-800 dark:text-white">Historial de pruebas Sandbox</h3><p class="<?= $helpClass ?>">Últimas 50 pruebas de la sede. Documentos ficticios; no utiliza datos de pacientes.</p></div>
        <div id="fe-test-list" class="historia-fields">
            <div class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#0f172a] p-4 min-w-0">
<div class="table-action-toolbar ft-toolbar flex flex-wrap items-center gap-3">
                <button type="button" class="ft-btn ft-blue" id="fe-new" <?= $active?'':'disabled' ?>><i data-lucide="send"></i>Nueva prueba</button>
                <button type="button" class="ft-btn op-purple" id="fe-test-detail" disabled><i data-lucide="eye"></i>Ver detalle</button>
                <button type="button" class="ft-btn ca-green" id="fe-test-print" disabled><i data-lucide="printer"></i>Imprimir</button>
                <button type="button" class="ft-btn ca-gray" id="fe-xml" disabled><i data-lucide="file-code"></i>Descargar XML</button>
                <button type="button" class="ft-btn ft-red" id="fe-cdr" disabled><i data-lucide="download"></i>Descargar CDR</button>
                <button type="button" class="ft-btn fe-mail-color" id="fe-mail" disabled><i data-lucide="mail"></i>Enviar correo</button>
                <button type="button" class="ft-btn fp-amber" id="fe-retry" data-active="<?= (int)$active ?>" disabled><i data-lucide="refresh-cw"></i>Reintentar envío</button>
            </div>
            <article class="dash-panel paciente-panel hc-section">
                <div class="panel-heading paciente-panel-heading"><h2 class="panel-title-custom paciente-panel-title">Resultados de la Búsqueda</h2><div class="paciente-search-wrapper"><div class="search-form"><i data-lucide="search" class="search-icon"></i><input id="fe-test-search" data-hc-filter class="search-input" placeholder="Buscar por comprobante, estado o respuesta..." aria-label="Buscar pruebas Sandbox" autocomplete="off"></div></div></div>
                <div class="table-container op-scroll gp-table"><table class="pacientes-table"><thead><tr class="table-header-row"><?php foreach(['Fecha / Hora','Comprobante','Estado','Código','Respuesta'] as $h): ?><th scope="col" class="table-header-cell"><?= $e($h) ?></th><?php endforeach; ?></tr></thead><tbody>
                <?php foreach($tests as $testIndex=>$r): ?><tr data-hc-record <?= $testIndex>=10?'hidden':'' ?> class="paciente-item" tabindex="0" aria-selected="false" data-tipo="<?= $e($r['tipo_documento']??'Comprobante electrónico') ?>" data-test="<?= (int)$r['id_prueba'] ?>" data-state="<?= $e($r['estado']) ?>" data-xml="<?= (int)$r['tiene_xml'] ?>" data-cdr="<?= (int)$r['tiene_cdr'] ?>"><?php foreach([date('d/m/Y h:i A',strtotime($r['fecha'])),VisibleText::comprobante($r['serie'], $r['numero']),VisibleText::format($r['estado']),$r['codigo']??'—',$r['mensaje']??'—'] as $v): ?><td class="table-cell"><?= $e($v) ?></td><?php endforeach; ?></tr><?php endforeach; ?>
                <tr id="fe-test-empty" data-hc-empty <?= $tests?'hidden':'' ?>><td colspan="5" class="empty-state-cell"><?php require __DIR__.'/../components/gestion_pagos_empty.php'; ?></td></tr></tbody></table></div>
<div class="table-footer-pagination" data-hc-pagination>
                        <span class="pagination-info" aria-live="polite">Mostrando <?= $tests?1:0 ?> a <?= min(10,count($tests)) ?> de <?= count($tests) ?></span>
                        <div class="pagination-controls">
                            <button type="button" class="btn-page btn-page-disabled" data-hc-prev disabled><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>Anterior</button>
                            <div class="page-current">1</div>
                            <button type="button" class="btn-page <?= count($tests)>10?'btn-page-link':'btn-page-disabled' ?>" data-hc-next <?= count($tests)>10?'':'disabled' ?>>Siguiente<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg></button>
                        </div>
                    </div>
            </article>
</div>
        </div>
    </div>
    <?php if($integrationEnabled): ?>
    <div data-fe-panel="SUMMARY" role="tabpanel" id="fe-panel-SUMMARY" aria-labelledby="fe-tab-SUMMARY" class="<?= $selectedMode==='SUMMARY'?'':'hidden' ?>" <?= $selectedMode==='SUMMARY'?'':'hidden' ?>>
      <div class="historia-section-title"><h3 class="text-lg font-semibold text-slate-800 dark:text-white">Resumen diario de boletas — Sandbox</h3><p class="<?= $helpClass ?>">Últimos 20 resúmenes de la sede. Cada prueba genera dos boletas ficticias nuevas (S/ 118.00 y S/ 168.00), sin modificar Caja ni reenviar documentos del historial.</p></div>
      <div id="fe-summary-panel" class="historia-fields">
        <div class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#0f172a] p-4 min-w-0">
<div id="fe-summary-toolbar" class="table-action-toolbar ft-toolbar flex flex-wrap items-center gap-3">
          <form method="post" action="<?= $url ?>" novalidate data-fe-summary-form>
            <input type="hidden" name="_csrf" value="<?= $csrf ?>">
            <input type="hidden" name="action" value="summary_send">
            <input type="hidden" name="solicitud" value="<?= $e(bin2hex(random_bytes(16))) ?>">
            <button type="submit" class="ft-btn ft-blue" <?= $active?'':'disabled' ?>><i data-lucide="send"></i>Nueva prueba de resumen</button>
          </form>
          <form id="fe-summary-status-form" method="post" action="<?= $url ?>" novalidate data-fe-summary-form>
            <input type="hidden" name="_csrf" value="<?= $csrf ?>"><input type="hidden" name="action" value="summary_status"><input type="hidden" name="id" value="">
            <button id="fe-summary-status" type="submit" class="ft-btn op-purple" data-active="<?= (int)$active ?>" disabled><i data-lucide="refresh-cw"></i>Consultar ticket</button>
          </form>
          <button id="fe-summary-xml" type="button" class="ft-btn ca-gray" disabled><i data-lucide="file-code"></i>Descargar XML</button>
          <button id="fe-summary-cdr" type="button" class="ft-btn ft-red" disabled><i data-lucide="download"></i>Descargar CDR</button>
        </div>
        <article class="dash-panel paciente-panel hc-section">
          <div class="panel-heading paciente-panel-heading"><h2 class="panel-title-custom paciente-panel-title">Resultados de la Búsqueda</h2><div class="paciente-search-wrapper"><div class="search-form"><i data-lucide="search" class="search-icon"></i><input id="fe-summary-search" data-hc-filter class="search-input" placeholder="Buscar resumen, boleta, estado o ticket..." aria-label="Buscar resúmenes Sandbox" autocomplete="off"></div></div></div>
          <div class="table-container op-scroll gp-table fe-summary-scroll" tabindex="0" role="region" aria-label="Tabla de resúmenes diarios"><table class="pacientes-table"><thead><tr class="table-header-row">
            <?php foreach(['Resumen','Boletas','Estado','Ticket','Respuesta'] as $h): ?><th scope="col" class="table-header-cell"><?= $e($h) ?></th><?php endforeach; ?>
          </tr></thead><tbody>
            <?php foreach($summaries as $summaryIndex=>$r): ?><tr data-hc-record <?= $summaryIndex>=10?'hidden':'' ?> class="paciente-item" tabindex="0" aria-selected="false" data-summary="<?= (int)$r['id'] ?>" data-state="<?= $e($r['estado']) ?>" data-ticket="<?= (int)!empty($r['ticket']) ?>" data-xml="<?= (int)$r['tiene_xml'] ?>" data-cdr="<?= (int)$r['tiene_cdr'] ?>">
              <?php foreach([$r['identificador'],$r['documentos']??'—',VisibleText::format($r['estado']),$r['ticket']??'—',trim(($r['codigo']??'').' '.($r['mensaje']??''))] as $v): ?><td class="table-cell"><?= $e($v) ?></td><?php endforeach; ?>
            </tr><?php endforeach; ?>
            <tr data-hc-empty <?= $summaries?'hidden':'' ?>><td colspan="5" class="empty-state-cell"><?php require __DIR__.'/../components/gestion_pagos_empty.php'; ?></td></tr>
          </tbody></table></div>
<div class="table-footer-pagination" data-hc-pagination>
                        <span class="pagination-info" aria-live="polite">Mostrando <?= $summaries?1:0 ?> a <?= min(10,count($summaries)) ?> de <?= count($summaries) ?></span>
                        <div class="pagination-controls">
                            <button type="button" class="btn-page btn-page-disabled" data-hc-prev disabled><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>Anterior</button>
                            <div class="page-current">1</div>
                            <button type="button" class="btn-page <?= count($summaries)>10?'btn-page-link':'btn-page-disabled' ?>" data-hc-next <?= count($summaries)>10?'':'disabled' ?>>Siguiente<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg></button>
                        </div>
                    </div>
        </article>
</div>
      </div>
    </div>
    <?php endif; ?>
    </div>
    <?php endif; ?>
</div>
<?php if($admin): ?>
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/catalog-confirm.css?v=<?= assetVersion('public/assets/css/catalog-confirm.css') ?>">
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/facturacion_modal.css?v=<?= assetVersion('public/assets/css/facturacion_modal.css') ?>-scroll4-summary">
<div id="fe-action-modal" class="fe-billing-scroll fixed inset-0 z-[9999] hidden items-center justify-center bg-slate-900/60 dark:bg-slate-900/80 backdrop-blur-sm p-4" role="dialog" aria-modal="true" aria-labelledby="fe-action-title">
 <div class="bg-white dark:bg-slate-800 rounded-xl shadow-2xl overflow-hidden w-full fe-form-dialog flex flex-col relative border border-slate-200 dark:border-slate-700">
  <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100 dark:border-slate-700 bg-white dark:bg-slate-800 shrink-0 transition-colors">
   <div class="flex items-center gap-2.5"><i data-lucide="file-text" class="w-5 h-5 text-slate-800 dark:text-white"></i><h3 id="fe-action-title" class="text-lg font-bold text-slate-800 dark:text-white">Nueva prueba</h3></div>
   <button type="button" id="fe-action-x" aria-label="Cerrar" class="flex items-center justify-center w-8 h-8 rounded-full border border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-700 text-slate-500 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-600 transition-colors shadow-sm"><i data-lucide="x" class="w-4 h-4"></i></button>
  </div>
  <form id="fe-action-form" novalidate method="post" action="<?= $url ?>" class="flex flex-col min-h-0">
   <div class="p-6 bg-slate-50 dark:bg-slate-900/50 flex flex-col gap-6 overflow-y-auto fe-form-body">
    <p id="fe-action-description" class="text-sm text-slate-500 dark:text-slate-400" hidden></p>
    <section class="<?= $sectionClass ?>"><div class="<?= $headerClass ?>"><h4 id="fe-action-section" class="<?= $headingClass ?>">Información del comprobante</h4></div><div class="p-5 historia-fields">
   <input type="hidden" name="_csrf" value="<?= $csrf ?>"><input type="hidden" name="action" value="test"><input type="hidden" name="id" value="">
   <div id="fe-new-fields" class="space-y-4">
    <div id="fe-document-row">
     <?= renderSelect('Tipo de comprobante','tipo','receipt','<option value="01">Factura electrónica</option><option value="03">Boleta electrónica</option><option value="07">Nota de crédito</option><option value="08">Nota de débito</option>') ?>
     <div id="fe-reference-field" hidden><?= renderSelect('Comprobante de referencia','referencia','file-text','<option value="">Seleccione comprobante</option>'.implode('',array_map(static fn($r)=>'<option value="'.(int)$r['id_prueba'].'">'.$e(VisibleText::comprobante($r['serie'], $r['numero'])).'</option>',array_filter($tests,static fn($r)=>in_array($r['estado'],['ACEPTADO','OBSERVADO'],true)&&!empty($r['es_referencia']))))) ?></div>
    </div>
   <div id="fe-scenario-field"><?= renderSelect('Escenario de prueba','escenario','flask-conical','<option value="simple">Un concepto gravado (S/ 118.00)</option><option value="mixed">Tres conceptos: gravado, exonerado e inafecto (S/ 168.00)</option><option value="discount">Un concepto con descuento del 10 % (S/ 106.20)</option>') ?></div>
   <div id="fe-product-field"><?php $sunatProductCode=''; $sunatProductOptional=true; require __DIR__.'/../components/sunat_product_field.php'; unset($sunatProductOptional); ?></div>
   <div id="fe-note-fields" hidden class="space-y-4">
    <p id="fe-note-status" class="text-sm text-slate-600 dark:text-slate-300" role="status"></p>
    <div class="historia-grid two">
     <?= renderInput('Importe original','nota_original','receipt','','text','readonly disabled') ?>
     <?= renderInput('Saldo disponible para créditos','nota_saldo','wallet','','text','readonly disabled') ?>
    </div>
    <?= renderInput('Serie aplicable','nota_serie','file-text','','text','readonly disabled') ?>
    <div id="fe-note-history" class="text-sm text-slate-600 dark:text-slate-300" aria-live="polite"></div>
    <div class="historia-grid two">
     <?= renderSelect('Motivo SUNAT','nota_motivo','list','<option value="">Seleccione motivo</option>','disabled') ?>
     <?= renderInput('Importe de la nota (S/)','nota_importe','coins','0.00','number','disabled min="0.01" step="0.01"') ?>
    </div>
    <div id="fe-note-lines" hidden class="space-y-2">
     <p class="text-sm font-semibold">Partidas afectadas</p>
     <p class="text-sm text-slate-600 dark:text-slate-300">Ingrese el importe total de ajuste por cada partida que corresponda. Deje las demás vacías.</p>
     <div id="fe-note-line-list" class="space-y-3"></div>
     <template id="fe-note-line-template">
      <div class="historia-grid two">
       <label class="text-sm text-slate-600 dark:text-slate-300 self-center"></label>
       <?= renderInput('Importe de ajuste','nota_partida_template','coins','0.00','number','min="0.01" step="0.01"') ?>
      </div>
     </template>
    </div>
    <div>
     <label for="fe-note-support" class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-300 mb-1.5 transition-colors">Sustento</label>
     <div class="flex items-start gap-2 border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg px-[12px] py-[10px] bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">
      <span class="text-[#647892] dark:text-slate-400 w-6 shrink-0 flex items-center justify-center" aria-hidden="true"><i data-lucide="file-text" class="w-[18px] h-[18px]"></i></span>
      <textarea id="fe-note-support" name="nota_sustento" rows="3" placeholder="Ingrese el sustento" disabled minlength="5" maxlength="250" class="w-full min-w-0 border-0 outline-none focus:ring-0 p-0 text-sm text-[#243b5e] dark:text-slate-200 placeholder:text-[#7487a0] dark:placeholder:text-slate-500 bg-transparent resize-y"></textarea>
     </div>
    </div>
   </div></div>
   <div id="fe-retry-fields" hidden><label class="fe-confirm-option"><input type="checkbox" class="fe-confirm-checkbox" name="confirm_retry" value="1"><span>He verificado el estado del envío anterior. Reenviar el mismo XML sin generar otro correlativo.</span></label></div>
   <div id="fe-mail-fields" hidden class="space-y-4">
    <div class="historia-grid two"><?= renderInput('Comprobante','correo_comprobante','file-text','','text','readonly') ?><?= renderInput('Tipo','correo_tipo','receipt','','text','readonly') ?></div>
    <?= renderInput('Correo electrónico del destinatario','correo_destino','mail','Ingrese correo electrónico','email','maxlength="254" autocomplete="email" disabled') ?>
    <p class="<?= $headingClass ?>">Archivos disponibles</p>
    <?php foreach(['pdf'=>['file-text','Documento PDF','Disponible','text-red-600'],'xml'=>['file-code','Archivo XML','Disponible','text-blue-600'],'cdr'=>['file-archive','Constancia CDR','Disponible','text-amber-600']] as $k=>$item): ?>
    <div class="flex items-center gap-3 text-sm text-slate-700 dark:text-slate-300"><i data-lucide="<?= $item[0] ?>" class="w-4 h-4 <?= $item[3] ?>"></i><span class="flex-1"><?= $e($item[1]) ?></span><a class="fe-file-ready" data-fe-file="<?= $e($k) ?>" href="#" download><i data-lucide="check"></i>Disponible</a></div>
    <?php endforeach; ?>
    <p class="<?= $helpClass ?>">Sandbox: ingrese un correo de prueba autorizado. Los documentos no tienen validez tributaria.</p>
   </div>
   <div id="fe-detail-fields" hidden class="space-y-4"><div class="service-status-note flex gap-3 border rounded-xl p-4"><i data-lucide="info" class="w-5 h-5 flex-shrink-0 mt-0.5"></i><p class="text-[14.5px] font-medium leading-snug">Detalle informativo de la prueba Sandbox. Para ver el documento, use el botón <b>Imprimir</b>.</p></div><div class="historia-grid two"><?= renderInput('Fecha / Hora','detalle_fecha','calendar-days','','text','readonly aria-readonly="true" tabindex="-1"') ?><?= renderInput('Comprobante','detalle_comprobante','file-text','','text','readonly aria-readonly="true" tabindex="-1"') ?><?= renderInput('Estado','detalle_estado','badge-check','','text','readonly aria-readonly="true" tabindex="-1"') ?><?= renderInput('Código','detalle_codigo','hash','','text','readonly aria-readonly="true" tabindex="-1"') ?></div><div><label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-300 mb-1.5 transition-colors">Respuesta</label><div class="border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg px-[12px] py-[10px] bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20"><textarea id="fe-detail-respuesta" name="detalle_respuesta" rows="4" readonly aria-readonly="true" tabindex="-1" class="w-full border-0 outline-none focus:ring-0 p-0 text-sm text-[#243b5e] dark:text-slate-200 bg-transparent resize-none"></textarea></div></div></div>

    </div></section>
   </div>
   <div class="flex items-center justify-end px-6 py-4 border-t border-slate-100 dark:border-slate-700 bg-white dark:bg-slate-800 shrink-0 transition-colors gap-3"><button type="button" id="fe-action-close" class="flex items-center gap-2 px-5 py-2.5 bg-red-600 hover:bg-red-700 text-white font-medium text-sm rounded-lg transition-colors shadow-sm"><i data-lucide="x" class="w-4 h-4"></i><span id="fe-action-close-label">Cancelar</span></button><div id="fe-action-submit-wrap"><button type="submit" id="fe-action-submit" class="flex items-center gap-2 px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-medium text-sm rounded-lg transition-colors shadow-sm disabled:opacity-50"><i data-lucide="send" class="w-4 h-4"></i><span id="fe-action-submit-label">Procesar</span></button></div></div>
  </form>
 </div>
</div>
<?php $ticketModalTitle='Comprobante de prueba';require __DIR__.'/../components/ticket_modal.php';$printFormatTitle='Imprimir comprobante de prueba';$printFormatDescription='Seleccione el formato de impresión.';require __DIR__.'/../components/print_format_modal.php'; ?>
<script src="/Clinica_Saas/public/assets/js/pos_ticket.js?v=<?= assetVersion('public/assets/js/pos_ticket.js') ?>" defer></script>
<?php endif; ?>
<script src="/Clinica_Saas/public/assets/js/historia_clinica.js?v=<?= assetVersion('public/assets/js/historia_clinica.js') ?>" defer></script>
<div id="fe-mail-loading" class="fe-mail-loading" hidden role="status" aria-live="polite"><div><span class="fe-mail-spinner"></span><strong id="fe-mail-loading-title">Enviando comprobante...</strong><small id="fe-mail-loading-description">Estamos preparando los archivos y enviando el correo.</small></div></div>
<script src="/Clinica_Saas/public/assets/js/facturacion_tenant.js?v=<?= assetVersion('public/assets/js/facturacion_tenant.js') ?>-etapa4-summary" defer></script>
