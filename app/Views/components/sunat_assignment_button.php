<?php require_once __DIR__.'/../../Services/BillingPresentation.php'; if (BillingPresentation::showsSunat() && SunatMedicationAssignment::canManage($_SESSION)): ?>
<a href="/Clinica_Saas/<?= $activeView ?>?token=<?= htmlspecialchars($sunatNavigationToken, ENT_QUOTES, 'UTF-8') ?>" id="btn-asignar-sunat" class="inline-flex items-center justify-center gap-2 bg-[#0891b2] text-white text-[14.5px] font-bold py-2 px-4 rounded-lg"><i data-lucide="tags" class="w-[18px] h-[18px]"></i>Asignar códigos SUNAT</a>
<?php endif; ?>
