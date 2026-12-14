<div id="<?= $statusPrefix ?>-modal" class="fixed inset-0 z-[9999] hidden items-center justify-center backdrop-blur-sm opacity-0" style="background:rgba(31,41,55,.50)">
    <div id="<?= $statusPrefix ?>-modal-content" class="bg-white dark:bg-[#122442] rounded-2xl shadow-2xl w-full max-w-[460px] p-6 scale-95 opacity-0 dark:border dark:border-[#274365]">
        <div class="flex items-start gap-4 mb-5">
            <div class="flex-shrink-0 flex items-center justify-center w-14 h-14 rounded-full border border-red-200 bg-red-50 dark:bg-red-500/10 dark:border-red-500/30 text-red-500">
                <i data-lucide="ban" class="w-6 h-6"></i>
            </div>
            <div class="pt-1">
                <h3 class="text-xl font-bold text-gray-900 dark:text-white"><?= htmlspecialchars($statusCopy['title'], ENT_QUOTES, 'UTF-8') ?></h3>
                <p class="text-gray-500 dark:text-gray-400 mt-1.5 text-[15px]"><?= htmlspecialchars($statusCopy['intro'], ENT_QUOTES, 'UTF-8') ?></p>
                <p class="text-gray-500 dark:text-gray-400 mt-2 text-[15px] leading-relaxed"><?= htmlspecialchars($statusCopy['description'], ENT_QUOTES, 'UTF-8') ?></p>
            </div>
        </div>
        <div class="flex gap-3 bg-[#fff8eb] border border-[#fde5b9] dark:bg-amber-500/10 dark:border-amber-500/30 rounded-xl p-4 mb-6 text-[#b57c15] dark:text-amber-400">
            <i data-lucide="lightbulb" class="w-5 h-5 flex-shrink-0 mt-0.5"></i>
            <p class="text-[14.5px] font-medium leading-snug"><?= htmlspecialchars($statusCopy['note'], ENT_QUOTES, 'UTF-8') ?></p>
        </div>
        <div class="flex items-center justify-end gap-4"><button id="btn-cancel-<?= $statusPrefix ?>" class="inline-flex items-center gap-2 px-6 py-2 rounded-lg text-white bg-[#0e5bc5]"><i data-lucide="x" class="w-[18px] h-[18px]"></i>Cancelar</button><button id="btn-confirm-<?= $statusPrefix ?>" class="inline-flex items-center gap-2 px-6 py-2 rounded-lg text-white bg-[#d1242f]"><i data-lucide="ban" class="w-[18px] h-[18px]"></i>Desactivar</button></div>
    </div>
</div>
