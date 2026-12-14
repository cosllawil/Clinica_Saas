<?php require_once __DIR__ . "/form_components.php"; ?>
            <form action="<?= htmlspecialchars($patientFilterAction, ENT_QUOTES, 'UTF-8') ?>" method="GET" autocomplete="off" class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#0f172a] shadow-sm overflow-hidden" id="<?= htmlspecialchars($patientFilterId, ENT_QUOTES, 'UTF-8') ?>" novalidate>
                <div class="card-header-bg border-b border-slate-200 dark:border-slate-700 px-5 py-4">
                    <h4 class="text-[13.5px] font-semibold text-[#1e293b] dark:text-white"><?= htmlspecialchars($patientFilterTitle ?? "Búsqueda de Historias Clínicas", ENT_QUOTES, "UTF-8") ?></h4>
                </div>
                <div class="p-5">
                    <div class="paciente-filter-fields">
                        <?php foreach ([
                            'dni' => ['N.º DNI', 'credit-card', 'Ingrese DNI'],
                            'apellido_paterno' => ['Apellido Paterno', 'user', 'Apellido paterno'],
                            'apellido_materno' => ['Apellido Materno', 'user', 'Apellido materno'],
                        ] as $key => [$label, $icon, $placeholder]): ?>
                            <?= renderInput($label, $key, $icon, $placeholder, 'text', ($key === 'dni' ? 'inputmode="numeric" pattern="[0-9]*" maxlength="8" ' : '') . 'aria-label="' . htmlspecialchars($label, ENT_QUOTES, 'UTF-8') . '" autocomplete="off" value="' . htmlspecialchars($filters[$key] ?? '', ENT_QUOTES, 'UTF-8') . '"') ?>
                        <?php endforeach; ?>
                        <div class="paciente-filter-actions flex items-center gap-3">
                            <button type="submit" class="flex items-center justify-center gap-2 px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-medium text-sm rounded-lg transition-colors shadow-sm">
                                <i data-lucide="search" class="w-[18px] h-[18px]" aria-hidden="true"></i> Buscar
                            </button>
                            <button type="button" id="<?= htmlspecialchars($patientFilterClearId, ENT_QUOTES, 'UTF-8') ?>" class="flex items-center justify-center gap-2 px-5 py-2.5 bg-red-600 hover:bg-red-700 text-white font-medium text-sm rounded-lg transition-colors shadow-sm">
                                <i data-lucide="rotate-ccw" class="w-4 h-4" aria-hidden="true"></i> Limpiar
                            </button>
                        </div>
                    </div>
                </div>
            </form>
