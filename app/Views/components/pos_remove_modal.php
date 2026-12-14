    <div id="fp-remove-modal" class="fixed inset-0 z-[9999] hidden items-center justify-center backdrop-blur-sm transition-opacity duration-300 opacity-0">
        <div class="bg-white dark:bg-[#122442] rounded-2xl shadow-2xl w-full max-w-[460px] p-6 transform transition-all duration-300 scale-95 opacity-0 dark:border dark:border-[#274365]" id="fp-remove-content" role="alertdialog" aria-modal="true" aria-labelledby="fp-remove-title" aria-describedby="fp-remove-description fp-remove-note">
            <div class="flex items-start gap-4 mb-5">
                <div class="flex-shrink-0 flex items-center justify-center w-14 h-14 rounded-full border border-amber-200 bg-amber-50 dark:bg-amber-500/10 dark:border-amber-500/30 text-amber-500">
                    <i data-lucide="trash-2" class="w-6 h-6"></i>
                </div>
                <div class="pt-1">
                    <h3 id="fp-remove-title" class="text-xl font-bold text-gray-900 dark:text-white"><?= $removeIsCaja ? '¿Retirar prestación?' : '¿Retirar medicamento?' ?></h3>
                    <p id="fp-remove-description" class="text-gray-500 dark:text-gray-400 mt-1.5 text-[15px]"><?= $removeIsCaja ? '¿Desea retirar la siguiente prestación del detalle del cobro?' : '¿Desea retirar el siguiente medicamento del detalle de la venta?' ?></p>
                    
                </div>
            </div>
            <div class="flex gap-3 bg-[#fff8eb] border border-[#fde5b9] dark:bg-amber-500/10 dark:border-amber-500/30 rounded-xl p-4 mb-6 text-[#b57c15] dark:text-amber-400">
                <i data-lucide="lightbulb" class="w-5 h-5 flex-shrink-0 mt-0.5"></i>
                <p id="fp-remove-note" class="text-[14.5px] font-medium leading-snug"><?= $removeIsCaja ? 'Solo se retirará del detalle de este cobro.' : 'Solo se retirará del detalle de esta venta.' ?></p>
            </div>
            <div class="flex items-center justify-end gap-4">
                <button type="button" id="fp-remove-cancel" class="flex items-center gap-2 px-6 py-2 rounded-lg font-medium text-white bg-[#0e5bc5] hover:bg-blue-700 transition-colors">
                    <i data-lucide="x" class="w-[18px] h-[18px]"></i> <span id="fp-remove-cancel-label">Cancelar</span>
                </button>
                <button type="button" id="fp-remove-confirm" class="flex items-center gap-2 px-6 py-2 rounded-lg font-medium text-white bg-[#d1242f] hover:bg-red-700 transition-colors">
                    <i data-lucide="trash-2" class="w-[18px] h-[18px]"></i> <span id="fp-remove-label">Retirar</span>
                </button>
            </div>
        </div>
    </div>
