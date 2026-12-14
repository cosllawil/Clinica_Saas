<?php
                    $estadosServicio = [['valor' => 1, 'nombre' => 'Activo'], ['valor' => 0, 'nombre' => 'Inactivo']];
                    $estadosOptions = array_map(fn($estado) => ['codigo' => (string)$estado['valor'], 'nombre' => $estado['nombre']], $estadosServicio);
                    ?>
                    <div>
                        <label for="<?= htmlspecialchars($catalogEstadoId, ENT_QUOTES, 'UTF-8') ?>" class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-300 mb-1.5">Estado</label>
                        <div data-select2-field class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a]">
                            <span class="text-[#647892] w-[24px] shrink-0 flex justify-center"><i data-lucide="shield-check" class="w-[18px] h-[18px]"></i></span>
                            <div class="flex-1 min-w-0 ml-1 relative flex items-center">
                                <select name="estado" id="<?= htmlspecialchars($catalogEstadoId, ENT_QUOTES, 'UTF-8') ?>" class="historia-select2 w-full bg-transparent outline-none">
                                    <?php foreach ($estadosOptions as $option): ?>
                                        <option value="<?= htmlspecialchars((string)$option['codigo']) ?>" <?= ((string)($catalogEstado) === (string)$option['codigo']) ? 'selected' : '' ?>><?= htmlspecialchars((string)$option['nombre']) ?></option>
                                    <?php endforeach ?>
                                </select>
                                <span class="pointer-events-none absolute right-[4px]"><i data-lucide="chevron-down" class="w-4 h-4"></i></span>
                            </div>
                        </div>
                    </div>
