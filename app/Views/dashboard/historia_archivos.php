<?php
$files = $hcFiles ?? [];
$actionUrl = $url(['paciente' => $patient['uuid']]);
$csrf = $_SESSION['hc_files_csrf'] ?? '';
$buttonClass = 'inline-flex items-center justify-center gap-2 bg-blue-600 hover:bg-blue-700 text-white text-[14.5px] font-bold py-2 px-4 rounded-lg transition-all';
$attentionOptions = static function (bool $order) use ($files, $h, $attention): void {
  foreach ($files['attentions'] ?? [] as $a) {
    if (!empty($attention) && (int)$a['id_atencion'] !== (int)$attention['id_atencion']) continue;
    if ($order && ((int)$a['profesional_id'] !== (int)$files['professional'] || !in_array($a['estado'], ['ABIERTA', 'EN_ATENCION'], true))) continue; ?><option value="<?= (int)$a['id_atencion'] ?>" <?= !empty($attention) ? 'selected' : '' ?>><?= $h($a['numero_atencion'] . ' — ' . $a['estado']) ?></option><?php }
                                                                                                                                                                                                                                                                                                              };
                                                                                                                                                                                                                                                                                                              $forms = [];
                                                                                                                                                                                                                                                                                                              $allowed = [];
                                                                                                                                                                                                                                                                                                              if ($name === 'Documentos') {
                                                                                                                                                                                                                                                                                                                $forms['documento'] = ['Adjuntar documento', 'upload'];
                                                                                                                                                                                                                                                                                                                $allowed['documento'] = !empty($files['write']);
                                                                                                                                                                                                                                                                                                              } elseif ($name === 'Imágenes') {
                                                                                                                                                                                                                                                                                                                $forms = ['orden' => ['Solicitar estudio', 'plus-circle'], 'informe' => ['Registrar informe', 'file-text'], 'catalogo' => ['Agregar estudio al catálogo', 'settings']];
                                                                                                                                                                                                                                                                                                                $allowed = ['orden' => !empty($files['write']) && !empty($files['professional']), 'informe' => !empty($files['report']), 'catalogo' => !empty($files['catalog'])];
                                                                                                                                                                                                                                                                                                              }
                                                                                                                                                                                                                                                                                                                  ?>
<div class="table-action-toolbar mb-6 flex flex-wrap items-center gap-3 hc-file-actions">
  <?php foreach ($forms as $key => [$title, $icon]): ?>
    <button type="button" class="<?= $buttonClass ?> hc-file-action hc-file-action-<?= $h($key) ?>" <?php if ($allowed[$key]): ?>data-hc-dialog="hc-dialog-<?= $key ?>" <?php else: ?>disabled<?php endif; ?>><i data-lucide="<?= $icon ?>" class="w-[18px] h-[18px]"></i><?= $title ?></button>
  <?php endforeach; ?>
  <?php if ($name === 'Documentos'): ?>
    <?php foreach (['ver'=>['Ver Documento','eye'],'descargar'=>['Descargar Documento','download'],'eliminar'=>['Eliminar Documento','trash-2']] as $key=>[$title,$icon]): ?>
      <button type="button" class="<?= $buttonClass ?> hc-file-action hc-file-action-<?= $key ?>" data-hc-doc-action="<?= $key ?>" disabled><i data-lucide="<?= $icon ?>" class="w-[18px] h-[18px]"></i><?= $title ?></button>
    <?php endforeach; ?>
  <?php endif; ?>
</div>
<?php if ($name === 'Documentos' && !empty($files['write'])): ?>
<dialog class="hc-document-confirm" id="hc-delete-document" aria-labelledby="hc-delete-document-title">
  <form action="<?= $h($actionUrl) ?>" method="post" class="bg-white dark:bg-[#122442] rounded-2xl shadow-2xl w-full p-6 dark:border dark:border-[#274365]">
    <input type="hidden" name="csrf" value="<?= $h($csrf) ?>">
    <input type="hidden" name="hc_action" value="eliminar_documento">
    <input type="hidden" name="documento_id" value="">
    <div class="flex items-start gap-4 mb-5">
      <div class="flex-shrink-0 flex items-center justify-center w-14 h-14 rounded-full border border-amber-200 bg-amber-50 dark:bg-amber-500/10 dark:border-amber-500/30 text-amber-500">
        <i data-lucide="trash-2" class="w-6 h-6"></i>
      </div>
      <div class="pt-1 min-w-0">
        <h3 id="hc-delete-document-title" class="text-xl font-bold text-gray-900 dark:text-white">¿Eliminar documento?</h3>
        <p class="text-gray-500 dark:text-gray-400 mt-1.5 text-[15px]">¿Desea eliminar el siguiente documento de la historia clínica?</p>
        <p class="text-gray-500 dark:text-gray-400 mt-4 text-[15px] font-semibold leading-relaxed hc-document-confirm-name" data-hc-delete-name></p>
      </div>
    </div>
    <div class="flex gap-3 bg-[#fff8eb] border border-[#fde5b9] dark:bg-amber-500/10 dark:border-amber-500/30 rounded-xl p-4 mb-6 text-[#b57c15] dark:text-amber-400">
      <i data-lucide="lightbulb" class="w-5 h-5 flex-shrink-0 mt-0.5"></i>
      <p class="text-[14.5px] font-medium leading-snug">Solo se permite eliminar documentos propios durante las primeras 10 horas. Se conservará un registro de auditoría.</p>
    </div>
    <div class="flex items-center justify-end gap-4 flex-wrap">
      <button type="button" class="flex items-center gap-2 px-6 py-2 rounded-lg font-medium text-white bg-[#0e5bc5] hover:bg-blue-700 transition-colors" data-hc-dialog-close autofocus><i data-lucide="x" class="w-[18px] h-[18px]"></i>Cancelar</button>
      <button type="submit" class="flex items-center gap-2 px-6 py-2 rounded-lg font-medium text-white bg-[#d1242f] hover:bg-red-700 transition-colors"><i data-lucide="trash-2" class="w-[18px] h-[18px]"></i>Eliminar Documento</button>
    </div>
  </form>
</dialog>
<?php endif; ?>
<?php foreach ($forms as $key => [$title, $icon]): if (!$allowed[$key]) continue; ?>
  <dialog class="hc-file-dialog" id="hc-dialog-<?= $key ?>" aria-labelledby="hc-dialog-title-<?= $key ?>">
    <form action="<?= $h($actionUrl) ?>" method="post" enctype="multipart/form-data" <?= $key === 'documento' ? 'novalidate' : '' ?>>
      <div class="hc-file-dialog-header">
        <h2 id="hc-dialog-title-<?= $key ?>" class="flex items-center gap-2.5"><i data-lucide="<?= $icon ?>" class="w-5 h-5"></i><?= $title ?></h2><button type="button" data-hc-dialog-close aria-label="Cerrar"><i data-lucide="x"></i></button>
      </div>
      <div class="hc-file-dialog-body bg-slate-50 dark:bg-slate-900/50">
        <?php if ($key !== 'catalogo'): ?>
          <div class="hc-file-patient card-header-bg border border-slate-200 dark:border-slate-700 rounded-xl flex items-center shadow-sm">
            <div class="hc-file-avatar bg-blue-100 text-blue-600 rounded-full flex items-center justify-center shrink-0 overflow-hidden"><?php if (!empty($photoUrl)): ?><img src="<?= $h($photoUrl) ?>" alt="Foto del paciente"><?php else: ?><i data-lucide="user" class="w-6 h-6"></i><?php endif; ?></div>
            <div class="flex-1 min-w-0">
              <h4 class="font-bold text-slate-800 dark:text-white uppercase"><?= $h(trim($patient['nombres'] . ' ' . $patient['apellido_paterno'] . ' ' . $patient['apellido_materno'])) ?></h4>
              <div class="hc-file-demographics text-sm text-slate-500 dark:text-slate-400"><span><?= $h($patient['tipo_documento'] ?? 'DNI') ?>: <?= $h($patient['numero_documento']) ?></span><span>F. Nac: <?= $h($birthLabel) ?></span><span>Sexo: <?= $h($sex) ?></span></div>
            </div>
          </div>
        <?php endif; ?>
        <div class="hc-file-card border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#0f172a] shadow-sm">
          <div class="card-header-bg border-b border-slate-200 dark:border-slate-700 px-5 py-4">
            <h4 class="text-[13.5px] font-semibold text-[#1e293b] dark:text-white"><?= $h(['documento' => 'Información del Documento', 'orden' => 'Información del Estudio', 'informe' => 'Información del Informe', 'catalogo' => 'Información del Catálogo'][$key]) ?></h4>
          </div>
          <div class="hc-file-fields">
            <input type="hidden" name="csrf" value="<?= $h($csrf) ?>"><input type="hidden" name="hc_action" value="<?= $key ?>">
            <?php if ($key === 'documento'): ?>
              <div class="hc-select-field"><label>Tipo de documento</label>
                <div class="hc-select-shell" data-select2-field><i data-lucide="file-text" class="w-[18px] h-[18px]"></i><select name="tipo" required>
                    <option value="">Seleccione</option><?php foreach (['Consentimiento informado', 'Referencia', 'Contrarreferencia', 'Certificado médico', 'Informe externo', 'Resultado externo', 'Autorización', 'Otro'] as $type): ?><option><?= $h($type) ?></option><?php endforeach; ?>
                  </select><i data-lucide="chevron-down" class="hc-select-arrow w-4 h-4"></i></div>
              </div>
              <input type="hidden" name="atencion_id" value="<?= !empty($attention) ? (int)$attention['id_atencion'] : '' ?>">
              <label>Descripción<textarea name="descripcion" maxlength="500" rows="2" placeholder="Ingrese una descripción..."></textarea></label>
            <?php elseif ($key === 'orden'): ?>
              <div class="hc-select-field"><label>Atención</label>
                <div class="hc-select-shell" data-select2-field><i data-lucide="clipboard-list" class="w-[18px] h-[18px]"></i><select name="atencion_id" required>
                    <option value="">Seleccione una atención abierta asignada</option><?php $attentionOptions(true); ?>
                  </select><i data-lucide="chevron-down" class="hc-select-arrow w-4 h-4"></i></div>
              </div>
              <div class="hc-select-field"><label>Estudio</label>
                <div class="hc-select-shell" data-select2-field><i data-lucide="list" class="w-[18px] h-[18px]"></i><select name="estudio_id" required>
                    <option value="">Seleccione un estudio</option><?php foreach ($files['studies'] as $study): ?><option value="<?= (int)$study['id_estudio'] ?>"><?= $h($study['modalidad'] . ' — ' . $study['nombre']) ?></option><?php endforeach; ?>
                  </select><i data-lucide="chevron-down" class="hc-select-arrow w-4 h-4"></i></div>
              </div>
              <?php if (!$files['studies']): ?><p>No hay estudios activos. Solicite al administrador que configure el catálogo.</p><?php endif; ?>
              <div class="hc-select-field"><label>Prioridad</label>
                <div class="hc-select-shell" data-select2-field><i data-lucide="list" class="w-[18px] h-[18px]"></i><select name="prioridad">
                    <option>NORMAL</option>
                    <option>URGENTE</option>
                    <option>EMERGENCIA</option>
                  </select><i data-lucide="chevron-down" class="hc-select-arrow w-4 h-4"></i></div>
              </div>
              <label>Región anatómica<input name="region" maxlength="120"></label>
              <label>Observaciones<textarea name="descripcion" maxlength="500" rows="2" placeholder="Ingrese una descripción..."></textarea></label>
            <?php elseif ($key === 'informe'): ?>
              <div class="hc-select-field"><label>Estudio pendiente</label>
                <div class="hc-select-shell" data-select2-field><i data-lucide="list" class="w-[18px] h-[18px]"></i><select name="detalle_id" required>
                    <option value="">Seleccione</option><?php foreach ($files['pending'] as $d): ?><option value="<?= (int)$d['id_detalle'] ?>"><?= $h($d['numero_orden'] . ' — ' . $d['nombre']) ?></option><?php endforeach; ?>
                  </select><i data-lucide="chevron-down" class="hc-select-arrow w-4 h-4"></i></div>
              </div>
              <label>Informe<textarea name="informe" required maxlength="20000" rows="5"></textarea></label>
              <label>Conclusión<textarea name="conclusion" required maxlength="10000" rows="3"></textarea></label>
            <?php else: ?>
              <label>Código<input name="codigo" maxlength="30" required></label>
              <label>Nombre del estudio<input name="nombre" maxlength="180" required></label>
              <div class="hc-select-field"><label>Modalidad</label>
                <div class="hc-select-shell" data-select2-field><i data-lucide="list" class="w-[18px] h-[18px]"></i><select name="modalidad"><?php foreach (['RX', 'TAC', 'RM', 'ECO', 'MAMOGRAFIA', 'OTRO'] as $m): ?><option><?= $m ?></option><?php endforeach; ?></select><i data-lucide="chevron-down" class="hc-select-arrow w-4 h-4"></i></div>
              </div>
            <?php endif; ?>
            <?php if (in_array($key, ['documento', 'informe'], true)): ?><div class="hc-upload-field"><label for="hc-file-<?= $key ?>">Archivo <?= $key === 'informe' ? '(opcional)' : '' ?></label>
                <div class="hc-upload-zone"><i data-lucide="file-up" class="hc-upload-icon"></i><span class="hc-upload-name" data-hc-file-name>Seleccione un archivo</span><label for="hc-file-<?= $key ?>" class="hc-upload-choose"><i data-lucide="folder-open" class="w-4 h-4"></i> Seleccionar archivo</label><input id="hc-file-<?= $key ?>" class="hc-upload-input" type="file" name="archivo" accept="application/pdf,image/jpeg,image/png" <?= $key === 'documento' ? 'required' : '' ?>></div><small class="hc-upload-help">PDF, JPG o PNG · Máximo 20 MB</small>
              </div><?php endif; ?>
          </div>
        </div>
      </div>
      <div class="hc-file-dialog-footer"><button type="button" class="flex items-center gap-2 px-5 py-2.5 bg-red-600 hover:bg-red-700 text-white font-medium text-sm rounded-lg transition-colors shadow-sm" data-hc-dialog-close><i data-lucide="x" class="w-4 h-4"></i>Cancelar</button><button type="submit" class="flex items-center gap-2 px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-medium text-sm rounded-lg transition-colors shadow-sm"><i data-lucide="save" class="w-[18px] h-[18px]"></i>Guardar Cambios</button></div>
    </form>
  </dialog>
<?php endforeach; ?>