<?php
require_once __DIR__ . '/app/Core/Env.php';
Env::load(__DIR__ . '/.env');
require 'app/Core/Database.php';

$sidebarGroups = [
    'Gestión Clínica' => ['Pacientes', 'Agenda y Citas', 'Admisión', 'Sala de Espera', 'Historia Clínica', 'Signos Vitales', 'Diagnósticos', 'Procedimientos', 'Recetas Médicas', 'Interconsultas'],
    'Servicios Médicos' => ['Consulta Externa', 'Emergencia', 'Hospitalización', 'Laboratorio', 'Imágenes / Radiología', 'Centro Quirúrgico', 'Banco de Sangre', 'Anatomía Patológica', 'Nutrición', 'Obstetricia'],
    'Enfermería' => ['Notas de Enfermería', 'Programación', 'Cambios de Turno', 'Seguimiento'],
    'Médicos' => ['Médicos', 'Especialidades', 'Programación Médica', 'Turnos', 'Consultorios'],
    'Farmacia' => ['Productos', 'Recetas Pendientes', 'Dispensación', 'Lotes', 'Vencimientos'],
    'Inventario' => ['Almacenes', 'Stock', 'Kardex', 'Movimientos', 'Transferencias', 'Stock Bajo', 'Próximos a Vencer'],
    'Compras' => ['Proveedores', 'Órdenes de Compra', 'Recepciones', 'Compras'],
    'Caja y Facturación' => ['Caja', 'Apertura / Cierre', 'Cobros', 'Pagos', 'Comprobantes', 'Facturación Electrónica', 'Notas de Crédito', 'Notas de Débito'],
    'Contabilidad' => ['Plan Contable', 'Asientos Contables', 'Libro Diario', 'Ingresos', 'Gastos'],
    'Seguros' => ['Financiadores', 'SIS', 'EPS', 'SOAT', 'Seguros Privados'],
    'Referencias' => ['Referencias', 'Contrarreferencias', 'Seguimiento'],
    'Documentos' => ['Documentos Clínicos', 'Consentimientos', 'Archivos del Paciente'],
    'Gestión' => ['Documentos', 'Recepción', 'Derivaciones', 'Seguimiento', 'Archivo'],
    'Biomédicos' => ['Equipos', 'Mantenimiento', 'Calibraciones', 'Incidentes'],
    'Personal' => ['Empleados', 'Cargos', 'Roles', 'Permisos', 'Turnos del Personal'],
    'Reportes' => ['Reporte 1', 'Reporte 2'],
    'Notificaciones' => ['Todas'],
    'Administración' => ['Usuarios', 'Configuración Clínica', 'Sedes'],
    'Seguridad' => ['Roles', 'Permisos'],
    'Configuración' => ['Configuración Clínica']
];

$db = Database::connection();
$stmtCheck = $db->prepare("SELECT COUNT(*) FROM permisos WHERE codigo = ?");
$stmtInsert = $db->prepare("INSERT INTO permisos (codigo, modulo, nombre, descripcion) VALUES (?, ?, ?, ?)");
$count = 0;
foreach ($sidebarGroups as $group => $items) {
    foreach ($items as $item) {
        $codigo = 'VER_' . strtoupper(preg_replace('/[^A-Z0-9]+/', '_', iconv('UTF-8', 'ASCII//TRANSLIT', $item)));

        $stmtCheck->execute([$codigo]);
        if ($stmtCheck->fetchColumn() == 0) {
            $stmtInsert->execute([
                $codigo,
                mb_strtoupper($group),
                'Ver ' . $item,
                'Permite visualizar el módulo de ' . $item . ' en ' . $group
            ]);
            $count++;
        }
    }
}
echo "Se agregaron $count nuevos permisos a la base de datos.";
