<div id="ticket-modal" oncontextmenu="return false;" class="fixed inset-0 z-[9999] hidden items-center justify-center bg-slate-900/60 dark:bg-slate-900/80 backdrop-blur-sm opacity-0 transition-opacity duration-300">
    <div class="bg-white dark:bg-slate-800 rounded-xl shadow-2xl overflow-hidden max-w-[460px] w-full mx-4 h-[90vh] flex flex-col relative transform transition-all border border-slate-200 dark:border-slate-500" onclick="event.stopPropagation()">
        <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100 dark:border-slate-700 bg-white dark:bg-slate-800 shrink-0 transition-colors">
            <div class="flex items-center gap-2.5">
                <i data-lucide="file-text" class="w-5 h-5 text-slate-800 dark:text-white transition-colors"></i>
                <h3 class="text-lg font-bold text-slate-800 dark:text-white transition-colors"><?= htmlspecialchars($ticketModalTitle ?? "Ticket de Cita", ENT_QUOTES, "UTF-8") ?></h3>
            </div>
            <button type="button" class="btn-close-ticket flex items-center justify-center w-8 h-8 rounded-full border border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-700 text-slate-500 dark:text-slate-300 hover:text-slate-700 dark:hover:text-white hover:bg-slate-50 dark:hover:bg-slate-600 transition-colors shadow-sm">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>
        <div id="ticket-modal-body" class="flex-1 flex flex-col bg-[#525659] dark:bg-[#1e293b] overflow-hidden relative transition-colors">
            <div id="ticket-loading" class="absolute inset-0 z-10 flex flex-col items-center justify-center bg-[#323639] dark:bg-[#1e293b]">
                <div class="bg-white dark:bg-slate-800 px-6 py-4 rounded-xl shadow-lg border border-slate-100 dark:border-slate-700 flex items-center gap-3 transition-colors">
                    <i data-lucide="loader-2" class="w-6 h-6 text-blue-500 animate-spin"></i>
                    <span class="text-slate-700 dark:text-white font-medium text-[15px] transition-colors">Cargando...</span>
                </div>
            </div>
            <div id="ticket-content-container" class="flex-1 overflow-y-auto w-full"></div>
        </div>
        <div class="flex items-center justify-end px-6 py-4 border-t border-slate-100 dark:border-slate-700 bg-white dark:bg-slate-800 shrink-0 transition-colors gap-3">
            <button type="button" id="btn-print-ticket" class="btn-print-custom flex items-center gap-2 px-5 py-2.5 text-white font-medium text-sm rounded-lg transition-colors shadow-sm">
                <i data-lucide="printer" class="w-4 h-4"></i>
                Imprimir
            </button>
            <button type="button" class="btn-close-ticket flex items-center gap-2 px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-medium text-sm rounded-lg transition-colors shadow-sm">
                <i data-lucide="check" class="w-4 h-4"></i>
                Cerrar
            </button>
        </div>
    </div>
</div>


<script src="/Clinica_Saas/public/assets/js/recipe_pdf_viewer.js?v=<?= assetVersion('public/assets/js/recipe_pdf_viewer.js') ?>"></script>
