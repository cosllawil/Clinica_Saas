<?php
require_once __DIR__.'/../components/form_components.php';
$e=static fn($v)=>htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');
$url='/Clinica_Saas/configuracion/correo';
$sectionClass='border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#0f172a] shadow-sm overflow-hidden';
$headerClass='card-header-bg border-b border-slate-200 dark:border-slate-700 px-5 py-4';
$headingClass='text-[13.5px] font-semibold text-[#1e293b] dark:text-white';
$helpClass='text-[13.5px] text-slate-500 dark:text-slate-400';
$field=static fn($label,$name,$icon,$placeholder,$type='text',$max=254)=>renderInput($label,$name,$icon,$placeholder,$type,'required maxlength="'.$max.'" value="'.$e($cfg[$name]??'').'" aria-label="'.$e($label).'"');
$options=static function(array $values,$selected)use($e){$html='';foreach($values as $key=>$label)$html.='<option value="'.$e($key).'" '.((string)$key===(string)$selected?'selected':'').'>'.$e($label).'</option>';return $html;};
$bool = static fn(string $key): bool => !empty($cfg[$key]);
?>
<?php foreach(['perfil','historia','paciente','farmacia_inventario','farmacia_operaciones','gestion_pagos','farmacia_pos','administracion_cajas','farmacia_vencimientos','farmacia_productos','historia_clinica'] as $css): ?>
<link rel="stylesheet" href="/Clinica_Saas/public/assets/css/<?= $css ?>.css?v=<?= assetVersion('public/assets/css/'.$css.'.css') ?>">
<?php endforeach; ?>
<style>
#smtp-root .smtp-check-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px;margin-top:14px}
#smtp-root .smtp-check-card{position:relative;display:flex;align-items:flex-start;gap:12px;padding:16px 18px;border:1px solid #d9e3f0;border-radius:14px;background:#fff;cursor:pointer;transition:border-color .2s ease,box-shadow .2s ease,background-color .2s ease}
#smtp-root .smtp-check-card:hover{border-color:#93c5fd;box-shadow:0 10px 24px rgba(37,99,235,.08)}
#smtp-root .smtp-check-card.is-checked{border-color:#2563eb;background:#f8fbff;box-shadow:0 12px 30px rgba(37,99,235,.10)}
#smtp-root .smtp-check-input{position:absolute;opacity:0;pointer-events:none}
#smtp-root .smtp-check-box{width:22px;height:22px;border-radius:7px;border:1.8px solid #94a3b8;background:#fff;display:inline-flex;align-items:center;justify-content:center;flex:0 0 22px;margin-top:2px;transition:all .2s ease}
#smtp-root .smtp-check-box::after{content:"";width:11px;height:7px;border-left:2.4px solid #fff;border-bottom:2.4px solid #fff;transform:rotate(-45deg) scale(.8);opacity:0;transition:all .2s ease;margin-top:-1px}
#smtp-root .smtp-check-card.is-checked .smtp-check-box{background:#2563eb;border-color:#2563eb;box-shadow:0 0 0 3px rgba(37,99,235,.14)}
#smtp-root .smtp-check-card.is-checked .smtp-check-box::after{opacity:1;transform:rotate(-45deg) scale(1)}
#smtp-root .smtp-check-copy{display:flex;flex-direction:column;gap:2px;min-width:0}
#smtp-root .smtp-check-title{font-size:15px;font-weight:700;line-height:1.3;color:#1e293b}
#smtp-root .smtp-check-help{font-size:13px;line-height:1.45;color:#64748b}
#smtp-root .smtp-check-card:focus-within{outline:none;border-color:#2563eb;box-shadow:0 0 0 4px rgba(37,99,235,.12)}
#smtp-root .smtp-actions{display:flex;justify-content:flex-end;gap:16px;flex-wrap:wrap;margin-top:32px}
#smtp-root .smtp-btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;min-height:44px;padding:10px 20px;border-radius:10px;border:1px solid transparent;font-size:14.5px;font-weight:700;line-height:1.1;text-decoration:none;transition:background-color .2s ease,border-color .2s ease,box-shadow .2s ease,transform .2s ease;color:#fff;box-shadow:0 8px 18px rgba(15,23,42,.10)}
#smtp-root .smtp-btn svg{width:18px;height:18px;flex:none}
#smtp-root .smtp-btn:hover{transform:translateY(-1px)}
#smtp-root .smtp-btn:disabled{opacity:.55;cursor:not-allowed;transform:none;box-shadow:none}
#smtp-root .smtp-btn--probe{background:#475569;border-color:#475569}
#smtp-root .smtp-btn--probe:hover{background:#334155;border-color:#334155}
#smtp-root .smtp-btn--cancel{background:#ef4444;border-color:#ef4444}
#smtp-root .smtp-btn--cancel:hover{background:#dc2626;border-color:#dc2626}
#smtp-root .smtp-btn--save{background:#2563eb;border-color:#2563eb}
#smtp-root .smtp-btn--save:hover{background:#1d4ed8;border-color:#1d4ed8}
:is(.dark,.dark-mode) #smtp-root .smtp-check-card{background:#0f172a;border-color:#334155}
:is(.dark,.dark-mode) #smtp-root .smtp-check-card:hover{border-color:#60a5fa;box-shadow:0 10px 24px rgba(2,6,23,.35)}
:is(.dark,.dark-mode) #smtp-root .smtp-check-card.is-checked{background:#132340;border-color:#3b82f6}
:is(.dark,.dark-mode) #smtp-root .smtp-check-box{background:#0f172a;border-color:#475569}
:is(.dark,.dark-mode) #smtp-root .smtp-check-title{color:#f8fafc}
:is(.dark,.dark-mode) #smtp-root .smtp-check-help{color:#94a3b8}
@media (max-width: 900px){#smtp-root .smtp-check-grid{grid-template-columns:1fr}}
@media (max-width: 640px){#smtp-root .smtp-actions{justify-content:stretch}#smtp-root .smtp-btn{width:100%}}
</style>
<div class="historia-page space-y-6" id="smtp-root">
 <div class="perfil-page-banner">
  <div class="perfil-page-banner__pattern" aria-hidden="true"></div>
  <div class="perfil-page-banner__content"><i data-lucide="mail"></i><div><h2>Configuración de Correo Electrónico</h2><p>Administre el correo institucional y las preferencias de envío de su sede.</p></div></div>
  <a href="/Clinica_Saas/dashboard" class="perfil-page-banner__back"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5"/><path d="m12 19-7-7 7-7"/></svg>Volver al Inicio</a>
 </div>
 <?php if($message!==''): ?><div id="smtp-flash" hidden data-tone="<?= $success?'success':'error' ?>" data-message="<?= $e($message) ?>"></div><?php endif; ?>
 <div class="historia-card hc-module">
  <div class="historia-section-title"><h3 class="text-lg font-semibold text-slate-800 dark:text-white">Configuración SMTP</h3><p class="<?= $helpClass ?>">Los datos se guardan independientemente por clínica y sede.</p></div>
  <form method="post" action="<?= $url ?>" id="smtp-form" autocomplete="off" novalidate>
   <input type="hidden" name="_csrf" value="<?= $e(Csrf::token()) ?>">
   <div class="historia-fields">
    <section class="<?= $sectionClass ?>">
     <div class="<?= $headerClass ?>"><h4 class="<?= $headingClass ?> flex items-center gap-2"><i data-lucide="server" class="w-4 h-4"></i>Servidor SMTP</h4></div>
     <div class="p-5 historia-grid two">
      <?= $field('Servidor SMTP','host','server','Ej. smtp.gmail.com','text',253) ?>
      <?= renderSelect('Puerto SMTP','puerto','network',$options([587=>'587',465=>'465'],$cfg['puerto'])) ?>
      <?= renderSelect('Seguridad','seguridad','shield-check',$options(['tls'=>'STARTTLS','ssl'=>'SSL/TLS'],$cfg['seguridad'])) ?>
      <?php $catalogEstado=$cfg['estado'];$catalogEstadoId='smtp-estado';require __DIR__.'/_catalog_estado.php'; ?>
     </div>
    </section>
    <section class="<?= $sectionClass ?>">
     <div class="<?= $headerClass ?>"><h4 class="<?= $headingClass ?> flex items-center gap-2"><i data-lucide="lock" class="w-4 h-4"></i>Credenciales SMTP</h4></div>
     <div class="p-5 historia-fields"><div class="historia-grid two">
      <?= renderInput('Usuario SMTP','smtp_user','user','Ingrese usuario SMTP','text','maxlength="254" aria-label="Usuario SMTP" autocomplete="off"') ?>
      <?= renderInput('Contraseña SMTP','smtp_pass','lock','Ingrese contraseña SMTP','password','maxlength="1024" aria-label="Contraseña SMTP" autocomplete="new-password"') ?>
     </div><p class="<?= $helpClass ?>"><?= $cfg['tiene_credenciales']?'Credenciales almacenadas. Deje ambos campos vacíos para conservarlas.':'Las credenciales se almacenarán cifradas.' ?></p></div>
    </section>
    <section class="<?= $sectionClass ?>">
     <div class="<?= $headerClass ?>"><h4 class="<?= $headingClass ?> flex items-center gap-2"><i data-lucide="mail" class="w-4 h-4"></i>Datos del remitente</h4></div>
     <div class="p-5 historia-grid two">
      <?= $field('Nombre del remitente','remitente_nombre','building','Ingrese nombre del remitente','text',180) ?>
      <?= $field('Correo del remitente','remitente_email','mail','Ej. facturacion@miclinica.com','email') ?>
     </div>
    </section>
    <section class="<?= $sectionClass ?>">
     <div class="<?= $headerClass ?>"><h4 class="<?= $headingClass ?> flex items-center gap-2"><i data-lucide="receipt" class="w-4 h-4"></i>Envío de comprobantes electrónicos</h4></div>
     <div class="p-5 historia-fields">
      <label class="smtp-check-card<?= $bool('envio_automatico')?' is-checked':'' ?>">
        <input class="smtp-check-input" type="checkbox" name="envio_automatico" value="1" <?= $bool('envio_automatico')?'checked':'' ?>>
        <span class="smtp-check-box" aria-hidden="true"></span>
        <span class="smtp-check-copy"><span class="smtp-check-title">Enviar automáticamente al cliente</span><span class="smtp-check-help">Envía el comprobante electrónico al correo del paciente después del proceso de emisión.</span></span>
      </label>
      <div class="border-t border-slate-200 dark:border-slate-700 pt-4">
        <p class="<?= $headingClass ?> mb-3">Archivos adjuntos</p>
        <div class="smtp-check-grid">
          <label class="smtp-check-card<?= $bool('adjuntar_pdf')?' is-checked':'' ?>">
            <input class="smtp-check-input" type="checkbox" name="adjuntar_pdf" value="1" <?= $bool('adjuntar_pdf')?'checked':'' ?>>
            <span class="smtp-check-box" aria-hidden="true"></span>
            <span class="smtp-check-copy"><span class="smtp-check-title">Comprobante PDF</span><span class="smtp-check-help">Adjunta la representación impresa del comprobante.</span></span>
          </label>
          <label class="smtp-check-card<?= $bool('adjuntar_xml')?' is-checked':'' ?>">
            <input class="smtp-check-input" type="checkbox" name="adjuntar_xml" value="1" <?= $bool('adjuntar_xml')?'checked':'' ?>>
            <span class="smtp-check-box" aria-hidden="true"></span>
            <span class="smtp-check-copy"><span class="smtp-check-title">Archivo XML firmado</span><span class="smtp-check-help">Adjunta el XML firmado generado para SUNAT.</span></span>
          </label>
          <label class="smtp-check-card<?= $bool('adjuntar_cdr')?' is-checked':'' ?>">
            <input class="smtp-check-input" type="checkbox" name="adjuntar_cdr" value="1" <?= $bool('adjuntar_cdr')?'checked':'' ?>>
            <span class="smtp-check-box" aria-hidden="true"></span>
            <span class="smtp-check-copy"><span class="smtp-check-title">Constancia CDR (ZIP)</span><span class="smtp-check-help">Adjunta la constancia de respuesta emitida por SUNAT.</span></span>
          </label>
        </div>
      </div>
      <p class="<?= $helpClass ?>">Preferencias guardadas para la integración de envío de comprobantes; el envío automático todavía no está habilitado.</p>
     </div>
    </section>
    <div class="smtp-actions">
      <button type="submit" name="action" value="probe" class="smtp-btn smtp-btn--probe" <?= $cfg['tiene_credenciales']?'':'disabled' ?>><i data-lucide="mail-check"></i>Probar conexión</button>
      <a href="/Clinica_Saas/dashboard" class="smtp-btn smtp-btn--cancel"><i data-lucide="x"></i>Cancelar</a>
      <button type="submit" name="action" value="save" class="smtp-btn smtp-btn--save"><i data-lucide="save"></i>Guardar Cambios</button>
    </div>
   </div>
  </form>
 </div>
</div>
<script src="/Clinica_Saas/public/assets/js/historia_clinica.js?v=<?= assetVersion('public/assets/js/historia_clinica.js') ?>" defer></script>
<script src="/Clinica_Saas/public/assets/js/correo_tenant.js?v=<?= assetVersion('public/assets/js/correo_tenant.js') ?>" defer></script>
