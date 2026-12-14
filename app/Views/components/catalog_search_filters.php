            <form action="/Clinica_Saas/<?= htmlspecialchars($catalogFilterModule, ENT_QUOTES, 'UTF-8') ?>" method="GET" id="filter-<?= $catalogFilterModule ?>-form" autocomplete="off" novalidate class="border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-[#0f172a] shadow-sm overflow-hidden">
                <div class="card-header-bg border-b border-slate-200 dark:border-slate-700 px-5 py-4">
                    <h4 class="text-[13.5px] font-semibold text-[#1e293b] dark:text-white">Búsqueda de <?= htmlspecialchars($catalogFilterTitle, ENT_QUOTES, 'UTF-8') ?></h4>
                </div>
                <div class="p-5 flex gap-4" style="flex-direction:row; flex-wrap:wrap; align-items:flex-end; justify-content:flex-start;">
                    <div class="min-w-0" style="flex:0 1 180px; max-width:100%;"><?= renderInput('Código', 'codigo', 'hash', 'Ingrese código', 'text', 'aria-label="Código" value="' . htmlspecialchars($filters['codigo'] ?? '', ENT_QUOTES, 'UTF-8') . '"') ?></div>
                    <div class="min-w-0" style="flex:0 1 360px; max-width:100%;"><?= renderInput('Descripción', 'descripcion', 'file-text', 'Ingrese descripción', 'text', 'aria-label="Descripción" value="' . htmlspecialchars($filters['descripcion'] ?? '', ENT_QUOTES, 'UTF-8') . '"') ?></div>
                    <div class="paciente-filter-actions flex items-center gap-3" style="flex:0 0 auto; align-self:flex-end; max-width:100%; flex-wrap:wrap;">
                        <button type="submit" class="flex items-center justify-center gap-2 px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-medium text-sm rounded-lg transition-colors shadow-sm"><i data-lucide="search" class="w-[18px] h-[18px]" aria-hidden="true"></i> Buscar</button>
                        <button type="button" id="btn-limpiar-<?= $catalogFilterModule ?>" class="flex items-center justify-center gap-2 px-5 py-2.5 bg-red-600 hover:bg-red-700 text-white font-medium text-sm rounded-lg transition-colors shadow-sm"><i data-lucide="rotate-ccw" class="w-4 h-4" aria-hidden="true"></i> Limpiar</button>
                    </div>
                </div>
            </form>
