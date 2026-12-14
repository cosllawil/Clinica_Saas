<?php

declare(strict_types=1);

require_once __DIR__ . '/../app/Core/Env.php';
Env::load(__DIR__ . '/../.env');
require_once __DIR__ . '/../app/Core/Asset.php';
require_once __DIR__ . '/../app/Core/AccessResponse.php';

require_once __DIR__ . '/../app/Controllers/AuthController.php';
require_once __DIR__ . '/../app/Controllers/FarmaciaPosController.php';
require_once __DIR__ . '/../app/Controllers/CajaAdministracionController.php';
require_once __DIR__ . '/../app/Controllers/FarmaciaInventarioController.php';
require_once __DIR__ . '/../app/Controllers/DashboardController.php';
require_once __DIR__ . '/../app/Controllers/HistoriaClinicaController.php';
require_once __DIR__ . '/../app/Controllers/SignosVitalesController.php';
require_once __DIR__ . '/../app/Controllers/CitasController.php';
require_once __DIR__ . '/../app/Controllers/ConsultaExternaController.php';
require_once __DIR__ . '/../app/Controllers/AreasController.php';
require_once __DIR__ . '/../app/Controllers/CargosController.php';
require_once __DIR__ . '/../app/Controllers/CatalogoDiagnosticosController.php';
require_once __DIR__ . '/../app/Controllers/CatalogoInsumosController.php';
require_once __DIR__ . '/../app/Controllers/CatalogoMedicamentosController.php';
require_once __DIR__ . '/../app/Controllers/CatalogoProcedimientosController.php';
require_once __DIR__ . '/../app/Controllers/ConfiguracionClinicaController.php';
require_once __DIR__ . '/../app/Controllers/ConsultaExternaCatalogosController.php';
require_once __DIR__ . '/../app/Controllers/ConsultoriosController.php';
require_once __DIR__ . '/../app/Controllers/EmpleadosController.php';
require_once __DIR__ . '/../app/Controllers/EspecialidadesController.php';
require_once __DIR__ . '/../app/Controllers/ImpresionClinicaController.php';
require_once __DIR__ . '/../app/Controllers/PacientesController.php';
require_once __DIR__ . '/../app/Controllers/PerfilUsuarioController.php';
require_once __DIR__ . '/../app/Controllers/ProgramacionMedicaController.php';
require_once __DIR__ . '/../app/Controllers/RolesPermisosController.php';
require_once __DIR__ . '/../app/Controllers/SedeController.php';
require_once __DIR__ . '/../app/Controllers/ServiciosClinicosController.php';
require_once __DIR__ . '/../app/Controllers/SuscripcionController.php';
require_once __DIR__ . '/../app/Controllers/TarifasController.php';
require_once __DIR__ . '/../app/Controllers/TurnosController.php';
require_once __DIR__ . '/../app/Controllers/UsuariosController.php';
require_once __DIR__ . '/../app/Controllers/RecetasMedicasController.php';
require_once __DIR__ . '/../app/Controllers/InterconsultasController.php';
require_once __DIR__ . '/../app/Controllers/MedicosController.php';
require_once __DIR__ . '/../app/Controllers/RegisterController.php';
require_once __DIR__ . '/../app/Core/Csrf.php';

session_set_cookie_params([
    'httponly' => true,
    'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    'samesite' => 'Lax',
    'path' => '/Clinica_Saas',
]);
session_start();

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$path = str_replace('/Clinica_Saas', '', $uri);

$csrfProtectedPaths = [
    '/caja/comprobantes',
    '/caja/notas-credito',
    '/caja/notas-debito',
    '/configuracion/facturacion',
    '/configuracion/series-correlativos',
    '/configuracion/correo',
    '/configuracion/base-datos',
    '/caja/pagos',
    '/caja/pagos/exportar',
    '/login',
    '/forgot-password',
    '/reset-password',
    '/register',
    '/dashboard/setup/save',
    '/api/seleccionar-sede',
    '/api/guardar-empleado',
    '/empleados/toggle-estado',
    '/api/guardar-area',
    '/areas/toggle-estado',
    '/api/guardar-especialidad',
    '/especialidades/toggle-estado',
    '/api/guardar-cargo',
    '/cargos/toggle-estado',
    '/api/guardar-servicio',
    '/servicios/toggle-estado',
    '/api/guardar-procedimiento',
    '/procedimientos/toggle-estado',
    '/procedimientos/importar',
    '/api/guardar-medicamento',
    '/medicamentos/toggle-estado',
    '/medicamentos/importar',
    '/insumos/importar',
    '/api/guardar-insumo',
    '/insumos/toggle-estado',
    '/api/guardar-consultorio',
    '/consultorios/toggle-estado',
    '/api/guardar-tarifa',
    '/api/guardar-tipo-prestacion',
    '/tarifas/toggle-estado',
    '/api/guardar-diagnostico',
    '/diagnosticos/toggle-estado',
    '/diagnosticos/importar',
    '/guardar-permisos',
    '/usuarios/toggle-estado',
    '/api/guardar-rol',
    '/roles/toggle-estado',
    '/api/guardar-turno',
    '/turnos/toggle-estado',
    '/api/guardar-turnopersonal',
    '/turnospersonal/toggle-estado',
    '/api/guardar-programacion-medica',
    '/programacion-medica/cambiar-estado',
    '/api/buscar-empleado-local',
    '/medicos/toggle-estado',
    '/perfil',
    '/sedes/crear',
    '/sedes/actualizar',
    '/sedes/toggle-estado',
    '/api/guardar-historia',
    '/citas',
    '/cita',
    '/citas/actualizar',
    '/citas/eliminar',
    '/api/paciente-detalle',
    '/consulta-externa/preparar',
    '/consulta-externa/asumir',
    '/consulta-externa/guardar',
    '/api/signos-vitales/preparar',
    '/api/signos-vitales/guardar',
    '/citas/guardar',
    '/api/consulta-dni',
    '/api/consulta-ruc',
    '/api/get-provincias',
    '/api/get-distritos',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && in_array($path, $csrfProtectedPaths, true)) {
    $csrfToken = (string) ($_POST['_csrf'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');

    if ($csrfToken === '' || !hash_equals(Csrf::token(), $csrfToken)) {
        http_response_code(419);
        $expectsJson = str_starts_with($path, '/api/')
            || ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'XMLHttpRequest';

        if ($expectsJson) {
            header('Content-Type: application/json; charset=UTF-8');
            echo json_encode(['success' => false, 'message' => 'La sesión expiró. Recarga la página e inténtalo nuevamente.']);
        } else {
            AccessResponse::deny(419, 'La sesión expiró. Recarga la página e inténtalo nuevamente.', 'login');
        }
        exit;
    }
}

$isExpired = $_SESSION['suscripcion_expirada'] ?? false;
$daysExpired = $_SESSION['dias_vencidos'] ?? 0;
$clinicaSessionId = (int) ($_SESSION['clinica_id'] ?? 0);
if ($clinicaSessionId > 0) {
    require_once __DIR__ . '/../app/Services/PlanLimitsService.php';
    $daysExpired = PlanLimitsService::getSubscriptionDaysExpired($clinicaSessionId);
    $isExpired = $daysExpired > 0;
    $_SESSION['suscripcion_expirada'] = $isExpired;
    $_SESSION['dias_vencidos'] = $daysExpired;
}
$allowedPaths = ['/', '/login', '/logout', '/forgot-password', '/reset-password', '/suscripcion'];

if ($isExpired && $daysExpired > 7 && !in_array($path, $allowedPaths)) {
    AccessResponse::deny(402, 'Tu suscripción ha vencido. Revisa tu plan para continuar.', 'plan');
}

$isSuperadmin = ($_SESSION['tipo_usuario'] ?? '') === 'SUPERADMIN';
$isLoggedIn = !empty($_SESSION['usuario_id']);
$isClinicConfigured = !empty($_SESSION['clinica_configurada']) && $_SESSION['clinica_configurada'] === true;
$isProfileCompleted = !empty($_SESSION['perfil_completado']) && $_SESSION['perfil_completado'] === true;
$allowedProfilePaths = ['/perfil', '/api/consulta-dni', '/logout', '/login', '/', ''];

if ($isLoggedIn && !$isSuperadmin && $isClinicConfigured && !$isProfileCompleted) {
    if (!in_array($path, $allowedProfilePaths)) {
        header('Location: /Clinica_Saas/perfil');
        exit;
    }
}

if ($path === '/integraciones/apis' && in_array($_SERVER['REQUEST_METHOD'], ['GET','POST'], true)) {
    require_once __DIR__.'/../app/Controllers/ReniecAdminController.php';
    (new ReniecAdminController())->dispatch();
} elseif ($path === '/api/sunat-productos' && $_SERVER['REQUEST_METHOD']==='GET') {
    require_once __DIR__.'/../app/Controllers/SunatProductController.php';
    (new SunatProductController())->search();
} elseif ($path === '' || $path === '/') {
    (new AuthController())->login();
} elseif ($path === '/login' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    (new AuthController())->authenticate();
} elseif ($path === '/forgot-password' && $_SERVER['REQUEST_METHOD'] === 'GET') {
    (new AuthController())->forgotPassword();
} elseif ($path === '/forgot-password' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    (new AuthController())->sendResetLink();
} elseif ($path === '/reset-password' && $_SERVER['REQUEST_METHOD'] === 'GET') {
    (new AuthController())->resetPasswordForm();
} elseif ($path === '/reset-password' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    (new AuthController())->updatePassword();
} elseif ($path === '/dashboard/setup/save' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    (new ConfiguracionClinicaController())->saveSetup();
} elseif ($path === '/dashboard' || $path === '/dashboard/') {
    (new DashboardController())->index();
} elseif ($path === '/elegirsede' && $_SERVER['REQUEST_METHOD'] === 'GET') {
    (new SedeController())->elegirSede();
} elseif ($path === '/dashboard/sucursales' && $_SERVER['REQUEST_METHOD'] === 'GET') {
    (new SedeController())->mostrarSucursales();
} elseif ($path === '/api/seleccionar-sede' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    (new SedeController())->guardarSedeSeleccionada();
} elseif ($path === '/dashboard/getAtencionesPorDia') {
    (new DashboardController())->getAtencionesPorDia();
} elseif ($path === '/dashboard/getPacientesPorConsultorio') {
    (new DashboardController())->getPacientesPorConsultorio();
} elseif ($path === '/dashboard/getNotificaciones') {
    (new DashboardController())->getNotificaciones();
} elseif ($path === '/empleados') {
    (new EmpleadosController())->empleados();
} elseif ($path === '/nuevo-empleado') {
    (new EmpleadosController())->nuevoEmpleado();
} elseif ($path === '/nuevo-empleado/editar') {
    (new EmpleadosController())->nuevoEmpleado();
} elseif ($path === '/api/guardar-empleado' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    (new EmpleadosController())->guardarEmpleado();
} elseif ($path === '/empleados/toggle-estado' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    (new EmpleadosController())->toggleEstadoEmpleado();
} elseif ($path === '/areas') {
    (new AreasController())->areas();
} elseif ($path === '/nueva-area') {
    (new AreasController())->nuevaArea();
} elseif ($path === '/nueva-area/editar') {
    (new AreasController())->nuevaArea();
} elseif ($path === '/api/guardar-area' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    (new AreasController())->guardarArea();
} elseif ($path === '/areas/toggle-estado' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    (new AreasController())->toggleEstadoArea();
} elseif ($path === '/especialidades') {
    (new EspecialidadesController())->especialidades();
} elseif ($path === '/nueva-especialidad') {
    (new EspecialidadesController())->nuevaEspecialidad();
} elseif ($path === '/nueva-especialidad/editar') {
    (new EspecialidadesController())->nuevaEspecialidad();
} elseif ($path === '/api/guardar-especialidad' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    (new EspecialidadesController())->guardarEspecialidad();
} elseif ($path === '/especialidades/toggle-estado' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    (new EspecialidadesController())->toggleEstadoEspecialidad();
} elseif ($path === '/cargos') {
    (new CargosController())->cargos();
} elseif ($path === '/roles') {
    (new RolesPermisosController())->roles();
} elseif ($path === '/permisos') {
    (new RolesPermisosController())->permisos();
} elseif ($path === '/api/obtener-permisos-rol') {
    (new RolesPermisosController())->apiObtenerPermisosRol();
} elseif ($path === '/guardar-permisos' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    (new RolesPermisosController())->guardarPermisos();
} elseif ($path === '/usuarios') {
    (new UsuariosController())->usuarios();
} elseif ($path === '/nuevo-usuario') {
    (new UsuariosController())->nuevoUsuario();
} elseif ($path === '/nuevo-usuario/editar') {
    (new UsuariosController())->nuevoUsuario();
} elseif ($path === '/usuarios/toggle-estado' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    (new UsuariosController())->toggleEstadoUsuario();
} elseif ($path === '/nuevo-rol') {
    (new RolesPermisosController())->nuevoRol();
} elseif ($path === '/nuevo-rol/editar') {
    (new RolesPermisosController())->nuevoRol();
} elseif ($path === '/api/guardar-rol' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    (new RolesPermisosController())->guardarRol();
} elseif ($path === '/roles/toggle-estado' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    (new RolesPermisosController())->toggleEstadoRol();
} elseif ($path === '/nuevo-cargo') {
    (new CargosController())->nuevoCargo();
} elseif ($path === '/nuevo-cargo/editar') {
    (new CargosController())->nuevoCargo();
} elseif ($path === '/api/guardar-cargo' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    (new CargosController())->guardarCargo();
} elseif ($path === '/cargos/toggle-estado' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    (new CargosController())->toggleEstadoCargo();
} elseif ($path === '/servicios') {
    (new ServiciosClinicosController())->servicios();
} elseif ($path === '/nuevo-servicio') {
    (new ServiciosClinicosController())->nuevoServicio();
} elseif ($path === '/nuevo-servicioeditar') {
    (new ServiciosClinicosController())->nuevoServicio();
} elseif ($path === '/api/guardar-servicio' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    (new ServiciosClinicosController())->guardarServicio();
} elseif ($path === '/servicios/toggle-estado' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    (new ServiciosClinicosController())->toggleEstadoServicio();
} elseif ($path === '/signos-vitales' && $_SERVER['REQUEST_METHOD'] === 'GET') {
    (new SignosVitalesController())->index();
} elseif ($path === '/api/signos-vitales/preparar' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    (new SignosVitalesController())->prepare();
} elseif ($path === '/api/signos-vitales/guardar' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    (new SignosVitalesController())->save();
} elseif ($path === '/historia-clinica' && in_array($_SERVER['REQUEST_METHOD'], ['GET','POST'], true)) {
    (new HistoriaClinicaController())->index();
} elseif ($path === '/procedimientos') {
    (new CatalogoProcedimientosController())->procedimientos();
} elseif ($path === '/medicamentos') {
    (new CatalogoMedicamentosController())->medicamentos();
} elseif (in_array($path, ['/nuevo-medicamento', '/nuevo-medicamento/editar'], true) && $_SERVER['REQUEST_METHOD'] === 'GET') {
    (new CatalogoMedicamentosController())->nuevoMedicamento();
} elseif ($path === '/api/guardar-medicamento' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    (new CatalogoMedicamentosController())->guardarMedicamento();
} elseif ($path === '/medicamentos/toggle-estado' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    (new CatalogoMedicamentosController())->toggleEstadoMedicamento();
} elseif ($path === '/medicamentos/importar' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    (new CatalogoMedicamentosController())->importarMedicamentos();
} elseif ($path === '/insumos') {
    (new CatalogoInsumosController())->insumos();
} elseif ($path === '/insumos/importar' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    (new CatalogoInsumosController())->importarInsumos();
} elseif ($path === '/nuevo-insumo') {
    (new CatalogoInsumosController())->nuevoInsumo();
} elseif ($path === '/nuevo-insumo/editar') {
    (new CatalogoInsumosController())->nuevoInsumo();
} elseif ($path === '/api/guardar-insumo' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    (new CatalogoInsumosController())->guardarInsumo();
} elseif ($path === '/insumos/toggle-estado' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    (new CatalogoInsumosController())->toggleEstadoInsumo();
} elseif ($path === '/insumos/meta' && $_SERVER['REQUEST_METHOD'] === 'GET') {
    (new CatalogoInsumosController())->metaInsumo();
} elseif ($path === '/nuevo-procedimiento') {
    (new CatalogoProcedimientosController())->nuevoProcedimiento();
} elseif ($path === '/nuevo-procedimiento/editar') {
    (new CatalogoProcedimientosController())->nuevoProcedimiento();
} elseif ($path === '/api/guardar-procedimiento' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    (new CatalogoProcedimientosController())->guardarProcedimiento();
} elseif ($path === '/procedimientos/toggle-estado' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    (new CatalogoProcedimientosController())->toggleEstadoProcedimiento();
} elseif ($path === '/procedimientos/importar' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    (new CatalogoProcedimientosController())->importarProcedimientosConPrecio();
} elseif ($path === '/consultorios') {
    (new ConsultoriosController())->consultorios();
} elseif ($path === '/nuevo-consultorio') {
    (new ConsultoriosController())->nuevoConsultorio();
} elseif ($path === '/nuevo-consultorio/editar') {
    (new ConsultoriosController())->nuevoConsultorio();
} elseif ($path === '/api/guardar-consultorio' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    (new ConsultoriosController())->guardarConsultorio();
} elseif ($path === '/consultorios/toggle-estado' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    (new ConsultoriosController())->toggleEstadoConsultorio();
} elseif ($path === '/tarifas') {
    (new TarifasController())->tarifas();
} elseif ($path === '/tipos-prestacion' && $_SERVER['REQUEST_METHOD'] === 'GET') {
    (new TarifasController())->tiposPrestacion();
} elseif ($path === '/api/guardar-tipo-prestacion' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    (new TarifasController())->guardarTipoPrestacion();
} elseif ($path === '/nueva-tarifa') {
    (new TarifasController())->nuevaTarifa();
} elseif ($path === '/nueva-tarifa/editar') {
    (new TarifasController())->nuevaTarifa();
} elseif ($path === '/api/guardar-tarifa' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    (new TarifasController())->guardarTarifa();
} elseif ($path === '/tarifas/toggle-estado' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    (new TarifasController())->toggleEstadoTarifa();
} elseif ($path === '/diagnosticos') {
    (new CatalogoDiagnosticosController())->diagnosticos();
} elseif ($path === '/nuevo-diagnostico') {
    (new CatalogoDiagnosticosController())->nuevoDiagnostico();
} elseif ($path === '/nuevo-diagnostico/editar') {
    (new CatalogoDiagnosticosController())->nuevoDiagnostico();
} elseif ($path === '/api/guardar-diagnostico' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    (new CatalogoDiagnosticosController())->guardarDiagnostico();
} elseif ($path === '/diagnosticos/toggle-estado' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    (new CatalogoDiagnosticosController())->toggleEstadoDiagnostico();
} elseif ($path === '/diagnosticos/importar' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    (new CatalogoDiagnosticosController())->importarDiagnosticos();
} elseif ($path === '/suscripcion') {
    (new SuscripcionController())->suscripcion();
} elseif ($path === '/mis-planes') {
    (new SuscripcionController())->misPlanes();
} elseif ($path === '/historial-pagos') {
    (new SuscripcionController())->historialPagos();
} elseif ($path === '/medicos') {
    (new MedicosController())->index($_GET, $_POST, $_SESSION);
} elseif ($path === '/turnos' && $_SERVER['REQUEST_METHOD'] === 'GET') {
    (new TurnosController())->turnos();
} elseif (($path === '/nuevo-turno' || $path === '/nuevo-turno/editar') && $_SERVER['REQUEST_METHOD'] === 'GET') {
    (new TurnosController())->nuevoTurno();
} elseif ($path === '/api/guardar-turno' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    (new TurnosController())->guardarTurno();
} elseif ($path === '/turnos/toggle-estado' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    (new TurnosController())->toggleEstadoTurno();
} elseif ($path === '/turnospersonal' && $_SERVER['REQUEST_METHOD'] === 'GET') {
    (new TurnosController())->turnospersonal();
} elseif (($path === '/nuevo-turnopersonal' || $path === '/nuevo-turnopersonal/editar') && $_SERVER['REQUEST_METHOD'] === 'GET') {
    (new TurnosController())->nuevoTurnoPersonal();
} elseif ($path === '/api/guardar-turnopersonal' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    (new TurnosController())->guardarTurnoPersonal();
} elseif ($path === '/turnospersonal/toggle-estado' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    (new TurnosController())->toggleEstadoTurnoPersonal();
} elseif ($path === '/programacion-medica' && $_SERVER['REQUEST_METHOD'] === 'GET') {
    (new ProgramacionMedicaController())->programacionMedica();
} elseif (($path === '/nueva-programacion-medica' || $path === '/nueva-programacion-medica/editar') && $_SERVER['REQUEST_METHOD'] === 'GET') {
    (new ProgramacionMedicaController())->nuevaProgramacionMedica();
} elseif ($path === '/api/guardar-programacion-medica' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    (new ProgramacionMedicaController())->guardarProgramacionMedica();
} elseif ($path === '/programacion-medica/cambiar-estado' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    (new ProgramacionMedicaController())->cambiarEstadoProgramacionMedica();
} elseif ($path === '/api/actualizar-foto-empleado') {
    (new DashboardController())->actualizarFotoEmpleado();
} elseif ($path === '/api/buscar-empleado-local' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    (new MedicosController())->buscarEmpleadoAjax($_POST, $_SESSION);
} elseif ($path === '/nuevo-medico') {
    (new MedicosController())->create($_GET, $_POST, $_SESSION);
} elseif ($path === '/editar-medico/editar') {
    (new MedicosController())->edit($_GET, $_POST, $_SESSION);
} elseif ($path === '/medicos/toggle-estado' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    (new MedicosController())->toggleEstado($_POST, $_SESSION);
} elseif ($path === '/perfil' && $_SERVER['REQUEST_METHOD'] === 'GET') {
    (new PerfilUsuarioController())->perfil();
} elseif ($path === '/perfil' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    (new PerfilUsuarioController())->updatePerfil();
} elseif (($path === '/pacientes' || $path === '/paciente') && $_SERVER['REQUEST_METHOD'] === 'GET') {
    (new PacientesController())->pacientes();
} elseif (in_array($path, ['/administracion/cajas','/administracion/cajas-farmacia','/administracion/cajas-principales'], true) && $_SERVER['REQUEST_METHOD'] === 'GET') {
    (new CajaAdministracionController($path === '/administracion/cajas-principales' ? 'GEN' : 'FAR'))->page();
} elseif (in_array($path, ['/api/administracion-cajas','/api/cajas-farmacia','/api/cajas-principales'], true)) {
    (new CajaAdministracionController($path === '/api/cajas-principales' ? 'GEN' : 'FAR'))->api();
} elseif (preg_match('~^/farmacia/(kardex|transferencias|ajustes|fisico|fisico-historial|historial|devoluciones|devoluciones-historial|bajas|bajas-historial)$~D', $path, $opMatch) && $_SERVER['REQUEST_METHOD'] === 'GET') {
    (new FarmaciaInventarioController())->operations($opMatch[1]);
} elseif (preg_match('~^/farmacia/(transferencias|ajustes|fisico|bajas)/registrar$~D', $path, $formMatch) && $_SERVER['REQUEST_METHOD'] === 'GET') {
    (new FarmaciaInventarioController())->transferForm($formMatch[1]);
} elseif ($path === '/api/farmacia-operaciones') {
    (new FarmaciaInventarioController())->operationsApi();
} elseif ($path === '/farmacia/historial/ticket' && $_SERVER['REQUEST_METHOD'] === 'GET') {
    (new FarmaciaInventarioController())->historyTicket();
} elseif ($path === '/farmacia/almacenes' && $_SERVER['REQUEST_METHOD'] === 'GET') {
    (new FarmaciaInventarioController())->page(false);
} elseif ($path === '/farmacia/productos' && $_SERVER['REQUEST_METHOD'] === 'GET') {
    (new FarmaciaInventarioController())->productsPage();
} elseif ($path === '/farmacia/vencimientos' && $_SERVER['REQUEST_METHOD'] === 'GET') {
    (new FarmaciaInventarioController())->expiryPage();
} elseif ($path === '/farmacia/lotes' && $_SERVER['REQUEST_METHOD'] === 'GET') {
    (new FarmaciaInventarioController())->page(true);
} elseif ($path === '/farmacia/reportes' && $_SERVER['REQUEST_METHOD'] === 'GET') {
    require_once __DIR__ . '/../app/Controllers/FarmaciaReportesController.php';
    (new FarmaciaReportesController())->page();
} elseif ($path === '/api/farmacia-reportes' && $_SERVER['REQUEST_METHOD'] === 'GET') {
    require_once __DIR__ . '/../app/Controllers/FarmaciaReportesController.php';
    (new FarmaciaReportesController())->api();
} elseif ($path === '/api/farmacia-alertas' && $_SERVER['REQUEST_METHOD'] === 'GET') {
    require_once __DIR__ . '/../app/Controllers/FarmaciaAlertasController.php';
    (new FarmaciaAlertasController())->resumen();
} elseif ($path === '/api/farmacia-inventario') {
    (new FarmaciaInventarioController())->api();
} elseif ($path === '/farmacia/dispensacion' && $_SERVER['REQUEST_METHOD'] === 'GET') {
    (new FarmaciaPosController())->dispensationPage();
} elseif ($path === '/farmacia/dispensacion/detalle' && $_SERVER['REQUEST_METHOD'] === 'GET') {
    (new FarmaciaPosController())->dispensationDetail();
} elseif ($path === '/farmacia/dispensacion/ticket' && $_SERVER['REQUEST_METHOD'] === 'GET') {
    (new FarmaciaPosController())->dispensationTicket();
} elseif ($path === '/farmacia/recetas' && $_SERVER['REQUEST_METHOD'] === 'GET') {
    (new FarmaciaPosController())->pendingPage();
} elseif ($path === '/farmacia/recetas/ticket' && $_SERVER['REQUEST_METHOD'] === 'GET') {
    (new FarmaciaPosController())->pendingTicket();
} elseif ($path === '/farmacia/ventas' && $_SERVER['REQUEST_METHOD'] === 'GET') {
    (new FarmaciaPosController())->page(false);
} elseif (in_array($path, ['/caja','/caja/cobros'], true) && $_SERVER['REQUEST_METHOD'] === 'GET') {
    require_once __DIR__.'/../app/Controllers/CajaCobrosController.php';
    (new CajaCobrosController())->page();
} elseif ($path === '/configuracion/base-datos' && in_array($_SERVER['REQUEST_METHOD'], ['GET','POST'], true)) {
    require_once __DIR__.'/../app/Controllers/BaseDatosController.php';
    (new BaseDatosController())->dispatch();
} elseif ($path === '/configuracion/series-correlativos' && in_array($_SERVER['REQUEST_METHOD'], ['GET','POST'], true)) {
    require_once __DIR__.'/../app/Controllers/FacturacionTenantController.php';
    (new FacturacionTenantController())->dispatch($path);
} elseif ($path === '/configuracion/correo' && in_array($_SERVER['REQUEST_METHOD'], ['GET','POST'], true)) {
    require_once __DIR__.'/../app/Controllers/CorreoTenantController.php';
    (new CorreoTenantController())->dispatch();
} elseif (in_array($path, ['/caja/notas-credito','/caja/notas-debito'], true) && in_array($_SERVER['REQUEST_METHOD'], ['GET','POST'], true)) {
    require_once __DIR__.'/../app/Controllers/CajaNotasController.php';
    (new CajaNotasController())->dispatch($path);
} elseif ((in_array($path, ['/caja/comprobantes','/caja/comprobantes/detalle','/caja/comprobantes/ticket','/configuracion/facturacion/archivo','/configuracion/facturacion'], true) && $_SERVER['REQUEST_METHOD']==='GET') || (in_array($path,['/caja/comprobantes','/configuracion/facturacion'],true) && $_SERVER['REQUEST_METHOD']==='POST')) {
    require_once __DIR__.'/../app/Controllers/FacturacionTenantController.php';
    (new FacturacionTenantController())->dispatch($path);
} elseif ((in_array($path, ['/caja/pagos','/caja/pagos/detalle','/caja/pagos/ticket'], true) && $_SERVER['REQUEST_METHOD'] === 'GET') || (in_array($path, ['/caja/pagos','/caja/pagos/exportar'], true) && $_SERVER['REQUEST_METHOD'] === 'POST')) {
    require_once __DIR__.'/../app/Controllers/GestionPagosController.php';
    (new GestionPagosController())->dispatch($path);
} elseif ($path === '/caja/ticket' && $_SERVER['REQUEST_METHOD'] === 'GET') {
    require_once __DIR__.'/../app/Controllers/CajaCobrosController.php';
    (new CajaCobrosController())->ticket();
} elseif ($path === '/api/caja-cobros' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once __DIR__.'/../app/Controllers/CajaCobrosController.php';
    (new CajaCobrosController())->api();
} elseif ($path === '/caja/apertura-cierre' && $_SERVER['REQUEST_METHOD'] === 'GET') {
    require_once __DIR__.'/../app/Controllers/CajaGeneralController.php';
    (new CajaGeneralController())->page();
} elseif ($path === '/api/caja-general') {
    require_once __DIR__.'/../app/Controllers/CajaGeneralController.php';
    (new CajaGeneralController())->api();
} elseif ($path === '/farmacia/caja' && $_SERVER['REQUEST_METHOD'] === 'GET') {
    (new FarmaciaPosController())->page(true);
} elseif ($path === '/farmacia/tarifario' && $_SERVER['REQUEST_METHOD'] === 'GET') {
    (new FarmaciaPosController())->tariffPage();
} elseif ($path === '/api/farmacia-pos') {
    (new FarmaciaPosController())->api();
} elseif ($path === '/farmacia/ticket' && $_SERVER['REQUEST_METHOD'] === 'GET') {
    (new FarmaciaPosController())->ticket();
} elseif ($path === '/interconsultas' && $_SERVER['REQUEST_METHOD'] === 'GET') {
    (new InterconsultasController())->index();
} elseif ($path === '/interconsultas/diagnosticos' && $_SERVER['REQUEST_METHOD'] === 'GET') {
    (new InterconsultasController())->diagnoses();
} elseif ($path === '/interconsultas/ticket' && $_SERVER['REQUEST_METHOD'] === 'GET') {
    (new InterconsultasController())->ticket();
} elseif ($path === '/interconsultas/accion' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    (new InterconsultasController())->action();
} elseif ($path === '/recetas-medicas' && $_SERVER['REQUEST_METHOD'] === 'GET') {
    (new RecetasMedicasController())->index();
} elseif ($path === '/recetas-medicas/ticket' && $_SERVER['REQUEST_METHOD'] === 'GET') {
    (new RecetasMedicasController())->ticket();
} elseif ($path === '/consulta-externa' && $_SERVER['REQUEST_METHOD'] === 'GET') {
    (new ConsultaExternaController())->index();
} elseif ($path === '/consulta-externa/preparar' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    (new ConsultaExternaController())->prepararAtencion();
} elseif ($path === '/consulta-externa/atender' && $_SERVER['REQUEST_METHOD'] === 'GET') {
    (new ConsultaExternaController())->atender('start');
} elseif ($path === '/consulta-externa/editar' && $_SERVER['REQUEST_METHOD'] === 'GET') {
    (new ConsultaExternaController())->atender('edit');
} elseif (in_array($path, ['/consulta-externa/ver', '/consulta-externa/atencion'], true) && $_SERVER['REQUEST_METHOD'] === 'GET') {
    (new ConsultaExternaController())->atender('view');
} elseif ($path === '/consulta-externa/ticket' && $_SERVER['REQUEST_METHOD'] === 'GET') {
    (new ImpresionClinicaController())->ticketAtencion();
} elseif ($path === '/consulta-externa/detalle' && $_SERVER['REQUEST_METHOD'] === 'GET') {
    (new ConsultaExternaController())->atencionDetalle();
} elseif ($path === '/consulta-externa/asumir' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    (new ConsultaExternaController())->asumirAtencion();
} elseif ($path === '/consulta-externa/guardar' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    (new ConsultaExternaController())->guardarAtencion();
} elseif ($path === '/consulta-externa/buscar-cie10' && $_SERVER['REQUEST_METHOD'] === 'GET') {
    (new ConsultaExternaCatalogosController())->buscarDiagnosticos();
} elseif ($path === '/consulta-externa/buscar-medicamentos' && $_SERVER['REQUEST_METHOD'] === 'GET') {
    (new ConsultaExternaCatalogosController())->buscarMedicamentos();
} elseif ($path === '/consulta-externa/buscar-dosis' && $_SERVER['REQUEST_METHOD'] === 'GET') {
    (new ConsultaExternaCatalogosController())->buscarDosis();
} elseif ($path === '/consulta-externa/buscar-frecuencias' && $_SERVER['REQUEST_METHOD'] === 'GET') {
    (new ConsultaExternaCatalogosController())->buscarFrecuencias();
} elseif ($path === '/consulta-externa/buscar-duraciones' && $_SERVER['REQUEST_METHOD'] === 'GET') {
    (new ConsultaExternaCatalogosController())->buscarDuraciones();
} elseif ($path === '/consulta-externa/buscar-insumos' && $_SERVER['REQUEST_METHOD'] === 'GET') {
    (new ConsultaExternaCatalogosController())->buscarInsumos();
} elseif ($path === '/consulta-externa/buscar-procedimientos' && $_SERVER['REQUEST_METHOD'] === 'GET') {
    (new ConsultaExternaCatalogosController())->buscarProcedimientos();
} elseif (($path === '/citas/nueva' || $path === '/cita/nueva') && $_SERVER['REQUEST_METHOD'] === 'GET') {
    (new CitasController())->nueva_cita();
} elseif ($path === '/citas/consultar' && $_SERVER['REQUEST_METHOD'] === 'GET') {
    (new CitasController())->consultar_cita();
} elseif ($path === '/citas/editar' && $_SERVER['REQUEST_METHOD'] === 'GET') {
    (new CitasController())->editar_cita();
} elseif ($path === '/citas/interconsultas' && $_SERVER['REQUEST_METHOD'] === 'GET') {
    (new CitasController())->interconsultasCita();
} elseif ($path === '/citas/ticket-pdf' && $_SERVER['REQUEST_METHOD'] === 'GET') {
    (new CitasController())->ticketPdf();
} elseif (($path === '/citas' || $path === '/cita') && $_SERVER['REQUEST_METHOD'] === 'GET') {
    (new CitasController())->citas();
} elseif ($path === '/citas/guardar' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    (new CitasController())->guardarCita();
} elseif ($path === '/citas/actualizar' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    (new CitasController())->actualizar_cita();
} elseif ($path === '/citas/eliminar' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    (new CitasController())->eliminarCita();
} elseif (($path === '/citas' || $path === '/cita') && $_SERVER['REQUEST_METHOD'] === 'POST') {
    (new CitasController())->navegarCalendarioCitas();
} elseif (($path === '/sedes' || $path === '/sede') && $_SERVER['REQUEST_METHOD'] === 'GET') {
    (new SedeController())->sedes();
} elseif ($path === '/sedes/crear-nueva' && $_SERVER['REQUEST_METHOD'] === 'GET') {
    (new SedeController())->nuevaSede();
} elseif ($path === '/sedes/crear' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    (new SedeController())->saveSede();
} elseif ($path === '/sedes/editar' && $_SERVER['REQUEST_METHOD'] === 'GET') {
    (new SedeController())->editarSede();
} elseif ($path === '/sedes/actualizar' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    (new SedeController())->updateSede();
} elseif ($path === '/sedes/toggle-estado' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    (new SedeController())->toggleEstadoSede();
} elseif (($path === '/historia' || $path === '/historia/editar') && $_SERVER['REQUEST_METHOD'] === 'GET') {
    (new PacientesController())->historia();
} elseif ($path === '/api/consulta-dni' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    (new PacientesController())->consultaDNI();
} elseif ($path === '/api/guardar-historia' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    (new PacientesController())->guardarHistoria();
} elseif ($path === '/api/paciente-detalle' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    (new PacientesController())->apiGetPacienteDetalle();
} elseif ($path === '/api/ficha-afiliacion' && $_SERVER['REQUEST_METHOD'] === 'GET') {
    (new PacientesController())->fichaAfiliacionAjax();
} elseif ($path === '/register') {
    $view = (new RegisterController())->handle($_GET, $_POST, $_SESSION);
    require __DIR__ . '/../app/Views/register/index.php';
} elseif ($path === '/api/consulta-ruc' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    (new RegisterController())->consultaRUC();
} elseif ($path === '/api/dashboard/ingresos-chart') {
    (new DashboardController())->getIngresosChart();
} elseif ($path === '/api/get-provincias' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    (new ConfiguracionClinicaController())->getProvincias();
} elseif ($path === '/api/get-distritos' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    (new ConfiguracionClinicaController())->getDistritos();
} elseif ($path === '/logout') {
    (new AuthController())->logout();
} else {
    AccessResponse::deny(404, 'La página solicitada no está disponible.');
}
