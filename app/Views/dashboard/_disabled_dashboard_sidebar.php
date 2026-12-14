        <aside class="dash-sidebar">
            <a class="dash-brand" href="/Clinica_Saas/dashboard"><img src="/Clinica_Saas/public/assets/img/logodashboard.png" alt="CliniSaaS"></a>
            <?php
            $repairSidebarText = static function (string $text): string {
                for ($i = 0; $i < 2; $i++) {
                    $fixed = @mb_convert_encoding($text, 'UTF-8', 'Windows-1252');
                    if ($fixed === $text || !str_contains($fixed, 'Ã')) break;
                    $text = $fixed;
                }
                return $text;
            };
            require __DIR__ . '/_sidebar_submenu_icon.php';
            $sidebarIcons = ['GestiÃƒÂ³n ClÃƒÂ­nica' => 'users-round', 'Servicios MÃƒÂ©dicos' => 'heart-pulse', 'EnfermerÃƒÂ­a' => 'syringe', 'MÃƒÂ©dicos' => 'stethoscope', 'Farmacia' => 'pill', 'Inventario' => 'boxes', 'Compras' => 'shopping-cart', 'Caja y FacturaciÃƒÂ³n' => 'wallet-cards', 'Contabilidad' => 'calculator', 'Seguros' => 'shield-check', 'Referencias' => 'share-2', 'Documentos' => 'file-text', 'GestiÃƒÂ³n' => 'folder-open', 'BiomÃƒÂ©dicos' => 'activity', 'Personal' => 'users', 'Reportes' => 'chart-no-axes-combined', 'Notificaciones' => 'bell', 'AdministraciÃƒÂ³n' => 'building-2', 'Seguridad' => 'user-cog', 'Integraciones' => 'plug', 'ConfiguraciÃƒÂ³n' => 'settings', 'Mis Planes' => 'credit-card'];
            $sidebarGroups = [
                'GestiÃƒÂ³n ClÃƒÂ­nica' => ['Pacientes', 'Agenda y Citas', 'Historia ClÃƒÂ­nica', 'Signos Vitales', 'DiagnÃƒÂ³sticos', 'Procedimientos', 'Recetas MÃƒÂ©dicas', 'Interconsultas'],
                'Servicios MÃƒÂ©dicos' => ['Consulta Externa', 'Emergencia', 'HospitalizaciÃƒÂ³n', 'Laboratorio', 'ImÃƒÂ¡genes / RadiologÃƒÂ­a', 'Centro QuirÃƒÂºrgico', 'Banco de Sangre', 'AnatomÃƒÂ­a PatolÃƒÂ³gica', 'NutriciÃƒÂ³n', 'Obstetricia'],
                'EnfermerÃƒÂ­a' => ['Notas de EnfermerÃƒÂ­a', 'ProgramaciÃƒÂ³n', 'Cambios de Turno', 'Seguimiento'],
                'MÃƒÂ©dicos' => ['MÃƒÂ©dicos', 'Especialidades', 'ProgramaciÃƒÂ³n MÃƒÂ©dica', 'Turnos', 'Consultorios'],
                'Farmacia' => ['Productos', 'Recetas Pendientes', 'DispensaciÃƒÂ³n', 'Lotes', 'Vencimientos'],
                'Inventario' => ['Almacenes', 'Stock', 'Kardex', 'Movimientos', 'Transferencias', 'Stock Bajo', 'PrÃƒÂ³ximos a Vencer'],
                'Compras' => ['Proveedores', 'Ãƒâ€œrdenes de Compra', 'Recepciones', 'Compras'],
                'Caja y FacturaciÃƒÂ³n' => ['Caja', 'Apertura / Cierre', 'Cobros', 'Pagos', 'Comprobantes', 'FacturaciÃƒÂ³n ElectrÃƒÂ³nica', 'Notas de CrÃƒÂ©dito', 'Notas de DÃƒÂ©bito'],
                'Contabilidad' => ['Plan Contable', 'Asientos Contables', 'Libro Diario', 'Ingresos', 'Gastos'],
                'Seguros' => ['Financiadores', 'SIS', 'EPS', 'SOAT', 'Seguros Privados'],
                'Referencias' => ['Referencias', 'Contrarreferencias', 'Seguimiento'],
                'Documentos' => ['Documentos ClÃƒÂ­nicos', 'Consentimientos', 'Archivos del Paciente'],
                'GestiÃƒÂ³n' => ['Documentos', 'RecepciÃƒÂ³n', 'Derivaciones', 'Seguimiento', 'Archivo'],
                'BiomÃƒÂ©dicos' => ['Equipos', 'Mantenimiento', 'Calibraciones', 'Incidentes'],
                'Personal' => ['Empleados', 'Cargos', 'ÃƒÂreas', 'Turnos del Personal'],
                'Reportes' => ['Reportes ClÃƒÂ­nicos', 'Reportes MÃƒÂ©dicos', 'Reportes de Citas', 'Reportes de Farmacia', 'Reportes de Inventario', 'Reportes Financieros', 'Indicadores'],
                'Notificaciones' => ['Notificaciones Internas', 'Email', 'SMS', 'WhatsApp'],
                'AdministraciÃƒÂ³n' => ['Sedes', 'ÃƒÂreas', 'Servicios', 'Consultorios', 'Tarifario', 'ConfiguraciÃƒÂ³n ClÃƒÂ­nica'],
                'Seguridad' => ['Usuarios', 'Roles', 'Permisos', 'Sesiones', 'AuditorÃƒÂ­a'],
                'Integraciones' => ['APIs', 'SQL Server', 'SISGALEN', 'REFCON', 'Servicios Externos'],
                'ConfiguraciÃƒÂ³n' => ['Datos de la ClÃƒÂ­nica', 'Datos Tributarios', 'FacturaciÃƒÂ³n', 'Series y Correlativos', 'Logo', 'Plantillas', 'Correo', 'Notificaciones', 'Seguridad'],
                'Mis Planes' => ['Mis Planes', 'Historial de Pagos']
            ];
            $menuDisabled = 'pointer-events: none; opacity: 0.6;';
            ?>
            <nav class="clinical-menu" style="<?= $menuDisabled ?>">
                <a class="dash-nav-link clinical-home active" href="/Clinica_Saas/dashboard"><i data-lucide="house" class="nav-icon"></i>Dashboard</a>
                <?php

                $cleanGroups = ['Consulta externa', 'Servicios M&eacute;dicos', 'Enfermer&iacute;a', 'M&eacute;dicos', 'Farmacia', 'Inventario', 'Compras', 'Caja y Facturaci&oacute;n', 'Contabilidad', 'Seguros', 'Referencias', 'Documentos', 'Gesti&oacute;n', 'Biom&eacute;dicos', 'Personal', 'Reportes', 'Notificaciones', 'Administraci&oacute;n', 'Seguridad', 'Integraciones', 'Configuraci&oacute;n', 'Mis Planes'];


                $cleanGroupIndex = 0;
                foreach ($sidebarGroups as $group => $items):


                    $allowedItems = [];
                    foreach ($items as $item) {
                        $codigoItem = 'VER_' . preg_replace('/[^A-Z0-9]+/', '_', strtoupper(iconv('UTF-8', 'ASCII//TRANSLIT', $item)));
                        if (true) {
                            $allowedItems[] = $item;
                        }
                    }

                    if (empty($allowedItems)) continue;

                    ?>
                    <div class="menu-group">
                        <button id="menu-toggle-<?= md5($group) ?>" class="menu-group-toggle" type="button" aria-expanded="false"><i data-lucide="<?= $sidebarIcons[$group] ?>" class="nav-icon"></i><span><?= $cleanGroups[$cleanGroupIndex++] ?? $group ?></span><i data-lucide="chevron-right" class="menu-chevron"></i></button>
                        <div class="submenu"><div class="submenu-items">
                            <?php
                            $menuLinks = [
                                'Pacientes' => '/Clinica_Saas/pacientes',
                                'Agenda y Citas' => '/Clinica_Saas/citas',
                                'Consulta Externa' => '/Clinica_Saas/consulta-externa',
                                'Sedes' => '/Clinica_Saas/sedes',
                                'MÃƒÂ©dicos' => '/Clinica_Saas/medicos',
                                'Especialidades' => '/Clinica_Saas/especialidades',
                                'ProgramaciÃƒÂ³n MÃƒÂ©dica' => '/Clinica_Saas/programacion-medica',
                                'Turnos' => '/Clinica_Saas/turnos',
                                'Consultorios' => '/Clinica_Saas/consultorios',
                                'ÃƒÂreas' => '/Clinica_Saas/areas',
                                'Servicios' => '/Clinica_Saas/servicios',
                                'Tarifario' => '/Clinica_Saas/tarifas',
                                'DiagnÃƒÂ³sticos' => '/Clinica_Saas/diagnosticos',
                                'Empleados' => '/Clinica_Saas/empleados',
                                'Cargos' => '/Clinica_Saas/cargos',
                                'Roles' => '/Clinica_Saas/roles',
                                'Permisos' => '/Clinica_Saas/permisos',
                                'Turnos del Personal' => '/Clinica_Saas/turnospersonal',
                                'Procedimientos' => '/Clinica_Saas/procedimientos',
                                'Usuarios' => '/Clinica_Saas/usuarios',
                                'ConfiguraciÃƒÂ³n ClÃƒÂ­nica' => '/Clinica_Saas/configuracion',
                                'Mis Planes' => '/Clinica_Saas/mis-planes',
                                'Historial de Pagos' => '/Clinica_Saas/historial-pagos',
                            ];
                            foreach ($allowedItems as $item):
                                $url = isset($menuLinks[$item]) ? $menuLinks[$item] : '#';
                            ?>
                                <a href="<?= $url ?>"><i data-lucide="<?= htmlspecialchars($submenuIcons[substr($url, strlen('/Clinica_Saas/'))] ?? 'file-text', ENT_QUOTES, 'UTF-8') ?>" class="submenu-icon" aria-hidden="true"></i><span><?= htmlspecialchars(match ($item) { 'Pacientes' => 'Paciente', 'Agenda y Citas' => 'Citas y Admisión', 'Signos Vitales' => 'Registro de Triaje', default => $item }, ENT_QUOTES, 'UTF-8') ?></span></a>
                            <?php endforeach; ?>
                        </div></div>
                    </div>
                <?php endforeach; ?>
            </nav>
            <div class="model-sidebar-menu legacy-model-menu">
                <a class="dash-nav-link active" href="/Clinica_Saas/dashboard"><span class="nav-icon">Ã¢Å’â€š</span>Dashboard</a>
                <p class="dash-section-label">MÃƒâ€œDULOS</p>
                <a class="dash-nav-link" href="#"><span class="nav-icon">Ã¢â„¢â„¢</span>AdmisiÃƒÂ³n</a>
                <a class="dash-nav-link" href="#"><span class="nav-icon">Ã¢â„¢Â§</span>Consultorios</a>
                <a class="dash-nav-link" href="#"><span class="nav-icon">Ã¢Å¡â„¢</span>Emergencia</a>
                <a class="dash-nav-link" href="#"><span class="nav-icon">Ã¢â„¢Â§</span>Laboratorio</a>
                <a class="dash-nav-link" href="#"><span class="nav-icon">Ã¢Å’â€¢</span>Farmacia</a>
                <a class="dash-nav-link" href="#"><span class="nav-icon">Ã¢â€“Â¤</span>HospitalizaciÃƒÂ³n</a>
                <a class="dash-nav-link" href="#"><span class="nav-icon">Ã¢â€“Â£</span>Caja</a>
                <a class="dash-nav-link" href="#"><span class="nav-icon">Ã¢â€“Â¤</span>Historia ClÃƒÂ­nica</a>
                <a class="dash-nav-link" href="#"><span class="nav-icon">Ã¢â„¢Â§</span>Contabilidad</a>
                <a class="dash-nav-link" href="#"><span class="nav-icon">Ã¢â€“Â¤</span>Reportes</a>
                <p class="dash-section-label second">CONFIGURACIÃƒâ€œN</p>
                <a class="dash-nav-link" href="#"><span class="nav-icon">Ã¢â„¢â„¢</span>Usuarios</a>
                <a class="dash-nav-link" href="#"><span class="nav-icon">Ã¢â„¢Â¢</span>Roles y Permisos</a>
                <a class="dash-nav-link" href="#"><span class="nav-icon">Ã¢Å¡â„¢</span>ConfiguraciÃƒÂ³n</a>
                <a class="dash-nav-link" href="#"><span class="nav-icon">Ã¢Å’Â</span>AuditorÃƒÂ­a</a>
            </div>
            <p class="dash-section-label legacy-menu-title">MENÃƒÅ¡ PRINCIPAL</p>
            <nav class="dash-nav">
                <a class="dash-nav-link active" href="/Clinica_Saas/dashboard"><span class="nav-icon">Ã¢Å’â€š</span>Inicio</a>
                <a class="dash-nav-link" href="/Clinica_Saas/pacientes"><span class="nav-icon">Ã¢â„¢â„¢</span>Pacientes</a>
                <a class="dash-nav-link" href="#"><span class="nav-icon">Ã¢â€“Â£</span>Citas mÃƒÂ©dicas</a>
                <a class="dash-nav-link" href="#"><span class="nav-icon">Ã¢â€“Â¤</span>Historias clÃƒÂ­nicas</a>
                <a class="dash-nav-link" href="#"><span class="nav-icon">Ã¢â€”Ë†</span>Especialistas</a>
                <a class="dash-nav-link" href="#"><span class="nav-icon">Ã¢â€”Â«</span>Reportes</a>
            </nav>
            <p class="dash-section-label second">GESTIÃƒâ€œN</p>
            <nav class="dash-nav">
                <a class="dash-nav-link" href="/Clinica_Saas/sedes"><span class="nav-icon">Ã°Å¸ÂÂ¢</span>Sedes</a>
                <a class="dash-nav-link" href="#"><span class="nav-icon">Ã¢Å¡â„¢</span>ConfiguraciÃƒÂ³n</a>
                <a class="dash-nav-link" href="#"><span class="nav-icon">?</span>Centro de ayuda</a>
            </nav>
            <div class="dash-sidebar-bottom">
                <a class="dash-profile" href="/Clinica_Saas/logout"><span class="profile-avatar" <?= $avatarStyle ?>><?= $avatarHtml ?></span><span><strong><?= htmlspecialchars($shortName, ENT_QUOTES, 'UTF-8') ?></strong><small><?= htmlspecialchars($userRoleLabel, ENT_QUOTES, 'UTF-8') ?></small></span><i data-lucide="log-out" class="profile-logout-icon"></i></a>
                <a class="dash-logout" href="/Clinica_Saas/logout"><span>Ã¢â€ Âª</span> Cerrar sesiÃƒÂ³n</a>
            </div>
        </aside>
