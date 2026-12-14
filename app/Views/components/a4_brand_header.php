<header class="rx-brand">
    <?php if($logo): ?><img class="rx-logo" src="<?= $e($logo) ?>" alt="Logo de la clínica"><?php endif; ?>
    <div class="rx-name"><div><?= $e($first) ?></div><?php if($last!==''): ?><strong><?= $e($last) ?></strong><?php endif; ?><?php if($ubicacionReceta !== ''): ?><div class="rx-location"><?= $e($ubicacionReceta) ?></div><?php endif; ?><?php if(!empty($marcaReceta['slogan'])): ?><em><?= $e($marcaReceta['slogan']) ?></em><?php endif; ?></div>
    <div class="rx-contact"><div><?= $icon('envelope') ?> <?= $e($receta['sede_correo']?:$receta['clinica_correo']) ?></div><div><?= $icon('location-dot') ?> <?= $e($receta['sede_direccion']?:$receta['clinica_direccion']) ?></div><div><?= $icon('phone') ?> <?= $e($receta['sede_telefono']?:$receta['clinica_telefono']) ?></div></div>
</header>
