<div id="receta-format-modal" class="validation-modal" role="dialog" aria-modal="true" aria-labelledby="receta-format-title" aria-describedby="receta-format-description">
    <div class="validation-modal__dialog relative">
        <button type="button" id="receta-format-cancel" aria-label="Cerrar" title="Cerrar" class="absolute top-3 right-3 flex items-center justify-center w-8 h-8 rounded-full border border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-700 text-slate-500 dark:text-slate-300 hover:text-slate-700 dark:hover:text-white hover:bg-slate-50 dark:hover:bg-slate-600 transition-colors shadow-sm">
            <i data-lucide="x" class="w-4 h-4"></i>
        </button>
        <div class="validation-modal__body validation-modal--success">
            <div class="validation-modal__icon" aria-hidden="true"><i data-lucide="printer"></i></div>
            <div class="validation-modal__content pr-8">
                <h2 id="receta-format-title"><?= htmlspecialchars($printFormatTitle ?? 'Imprimir receta médica', ENT_QUOTES, 'UTF-8') ?></h2>
                <p id="receta-format-description"><?= htmlspecialchars($printFormatDescription ?? 'Seleccione el formato en el que desea imprimir la receta médica.', ENT_QUOTES, 'UTF-8') ?></p>
            </div>
        </div>
        <div class="flex flex-wrap justify-center gap-3 px-6 pb-6">
            <button type="button" data-receta-format="ticket" class="btn-azul bg-blue-600 hover:bg-blue-700 shrink-0 py-1.5 px-3 text-white text-sm font-semibold rounded-lg shadow-sm flex items-center justify-center gap-1.5"><i data-lucide="receipt" class="w-4 h-4"></i> Imprimir Ticket</button>
            <button type="button" data-receta-format="a5" data-page-format class="btn-verde bg-green-600 hover:bg-green-700 shrink-0 py-1.5 px-3 text-white text-sm font-semibold rounded-lg shadow-sm flex items-center justify-center gap-1.5"><i data-lucide="file-text" class="w-4 h-4"></i> <span data-page-format-label>Imprimir A5</span></button>
        </div>
    </div>
</div>
