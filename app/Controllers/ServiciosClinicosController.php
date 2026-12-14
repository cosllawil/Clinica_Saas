<?php

declare(strict_types=1);

require_once __DIR__ . '/AuthenticatedDashboardController.php';
require_once __DIR__ . '/../Services/CatalogoCodigoService.php';
require_once __DIR__.'/SunatAssignmentControllerTrait.php';

final class ServiciosClinicosController extends AuthenticatedDashboardController
{
    use SunatAssignmentControllerTrait;
    protected function sunatModule(): string { return 'servicios'; }

    public function servicios(): void
    {
        if ($this->renderSunatAssignment()) return;
        $sunatNavigationToken = $this->issueAssignmentToken('assignment');
        require_once __DIR__ . '/../Core/Database.php';
        $db = Database::connection();
        $clinicaId = (int)($_SESSION['clinica_id'] ?? 0);
        $sedeId = (int)($_SESSION['sede_id'] ?? 0);
        $search = trim($_GET['search'] ?? '');
        $page = max(1, (int)($_GET['page'] ?? 1));
        $limit = 10;
        $offset = ($page - 1) * $limit;
        $where = 's.clinica_id=:clinica_id AND s.sede_id=:sede_id AND s.deleted_at IS NULL';
        $params = [':clinica_id' => $clinicaId, ':sede_id' => $sedeId];
        if ($search !== '') {
            $where .= ' AND (s.codigo LIKE :q1 OR s.nombre LIKE :q2 OR s.tipo LIKE :q3 OR s.codigo_sunat LIKE :q4)';
            $q = '%' . $search . '%';
            $params[':q1'] = $q;
            $params[':q2'] = $q;
            $params[':q3'] = $q;
            $params[':q4'] = $q;
        }
        $st = $db->prepare("SELECT COUNT(*) FROM servicios s WHERE $where");
        foreach ($params as $k => $v) $st->bindValue($k, $v);
        $st->execute();
        $totalRegistros = (int)$st->fetchColumn();
        $totalPaginas = max(1, (int)ceil($totalRegistros / $limit));
        $st = $db->prepare("SELECT s.*,a.nombre area_nombre,c.nombre_comercial clinica_nombre FROM servicios s LEFT JOIN areas a ON s.area_id=a.id_area LEFT JOIN clinicas c ON s.clinica_id=c.id_clinica WHERE $where ORDER BY s.nombre LIMIT :limit OFFSET :offset");
        foreach ($params as $k => $v) $st->bindValue($k, $v);
        $st->bindValue(':limit', $limit, PDO::PARAM_INT);
        $st->bindValue(':offset', $offset, PDO::PARAM_INT);
        $st->execute();
        $servicios = $st->fetchAll(PDO::FETCH_ASSOC);
        $activeView = 'servicios';
        $hideWelcomeBanner = true;
        $this->renderDashboard(get_defined_vars());
    }

    public function nuevoServicio(): void
    {
        require_once __DIR__ . '/../Core/Database.php';
        $db = Database::connection();
        $clinicaId = (int)($_SESSION['clinica_id'] ?? 0);
        $sedeId = (int)($_SESSION['sede_id'] ?? 0);
        $servicioData = null;
        if (!empty($_GET['uuid'])) {
            $st = $db->prepare('SELECT * FROM servicios WHERE uuid=? AND clinica_id=? AND sede_id=? AND deleted_at IS NULL');
            $st->execute([trim($_GET['uuid']), $clinicaId, $sedeId]);
            $servicioData = $st->fetch(PDO::FETCH_ASSOC);
        }
        $st = $db->prepare('SELECT id_area,nombre FROM areas WHERE clinica_id=? AND sede_id=? AND estado=1 AND deleted_at IS NULL ORDER BY nombre');
        $st->execute([$clinicaId, $sedeId]);
        $areas = $st->fetchAll(PDO::FETCH_ASSOC);
        $st = $db->prepare('SELECT id_especialidad,nombre FROM especialidades WHERE clinica_id=? AND estado=1 AND deleted_at IS NULL ORDER BY nombre');
        $st->execute([$clinicaId]);
        $especialidadesServicio = $st->fetchAll(PDO::FETCH_ASSOC);
        $tiposServicio = $db->query('SELECT codigo,nombre FROM tipos_servicio WHERE estado=1 ORDER BY orden,nombre')->fetchAll(PDO::FETCH_ASSOC);
        $formulariosAtencion = $db->query('SELECT codigo,nombre FROM formularios_atencion WHERE estado=1 ORDER BY orden,nombre')->fetchAll(PDO::FETCH_ASSOC);
        $estadosServicio = $db->query('SELECT valor,nombre FROM estado ORDER BY id_estado')->fetchAll(PDO::FETCH_ASSOC);
        $codigoNuevo = $servicioData ? '' : CatalogoCodigoService::siguiente($db, 'servicios', $clinicaId, $sedeId);
        $activeView = 'nuevo_servicio';
        $hideWelcomeBanner = true;
        $this->renderDashboard(get_defined_vars());
    }

    public function guardarServicio(): void
    {
        if (isset($_POST['sunat_assignment'])) { $this->sunatAssignment(); return; }
        header('Content-Type: application/json');
        if (empty($_SESSION['clinica_id']) || empty($_SESSION['sede_id'])) {
            echo json_encode(['success' => false, 'message' => 'Sesion no valida.']);
            return;
        }
        require_once __DIR__ . '/../Core/Database.php';
        $db = Database::connection();
        $cid = (int)$_SESSION['clinica_id'];
        $sid = (int)$_SESSION['sede_id'];
        $id = (int)($_POST['id_servicio'] ?? 0);
        $codigo = strtoupper(trim($_POST['codigo'] ?? ''));
        $nombre = trim($_POST['nombre'] ?? '');
        $tipo = trim($_POST['tipo'] ?? '');
        $form = trim($_POST['tipo_formulario_atencion'] ?? '');
        $area = (int)($_POST['area_id'] ?? 0);
        $especialidad = (int)($_POST['especialidad_id'] ?? 0);
        $estado = ((int)($_POST['estado'] ?? 1) === 1) ? 1 : 0;
        if (($id > 0 && $codigo === '') || $nombre === '' || $area <= 0 || $tipo === '' || $form === '') {
            echo json_encode(['success' => false, 'message' => 'Complete los campos obligatorios.']);
            return;
        }
        try {
            $validArea = $db->prepare('SELECT 1 FROM areas WHERE id_area=? AND clinica_id=? AND sede_id=? AND estado=1 AND deleted_at IS NULL');
            $validArea->execute([$area,$cid,$sid]);
            if (!$validArea->fetchColumn()) throw new InvalidArgumentException('El área no pertenece a la sede activa.');
            if ($especialidad > 0) {
                $validEspecialidad = $db->prepare('SELECT 1 FROM especialidades WHERE id_especialidad=? AND clinica_id=? AND estado=1 AND deleted_at IS NULL');
                $validEspecialidad->execute([$especialidad,$cid]);
                if (!$validEspecialidad->fetchColumn()) throw new InvalidArgumentException('Especialidad asistencial no válida.');
            }
            $updateSunat=BillingPresentation::acceptsSunat($_POST);
            require_once __DIR__.'/../Services/AfectacionFiscal.php';
            [$updateTax,$tax]=AfectacionFiscal::input($_POST,BillingPresentation::showsSunat());
            if ($updateTax) {
                $db->beginTransaction();
                AfectacionFiscal::lockClinic($db,$cid);
                $conflict=AfectacionFiscal::conflict($db,$cid,$sid,'atencion',$id,$tax);
                if($conflict!==null) { echo json_encode($conflict); return; }
            }
            $sunat=$updateSunat?(new SunatProductCatalog($db))->validate($_POST['codigo_sunat']??null):null;
            $validTipo = $db->prepare('SELECT 1 FROM tipos_servicio WHERE codigo=? AND estado=1');
            $validTipo->execute([$tipo]);
            $validForm = $db->prepare('SELECT 1 FROM formularios_atencion WHERE codigo=? AND estado=1');
            $validForm->execute([$form]);
            if (!$validTipo->fetch() || !$validForm->fetch()) {
                echo json_encode(['success' => false, 'message' => 'Tipo o formulario no válido.']);
                return;
            }
            if ($id > 0) {
                $q = 'SELECT id_servicio FROM servicios WHERE codigo=? AND clinica_id=? AND sede_id=?';
                $p = [$codigo, $cid, $sid];
                $q .= ' AND id_servicio<>?';
                $p[] = $id;
                $st = $db->prepare($q);
                $st->execute($p);
                if ($st->fetch()) {
                    echo json_encode(['success' => false, 'message' => 'Ya existe un servicio con este codigo.']);
                    return;
                }
            }

            if ($id) {
                $st = $db->prepare('UPDATE servicios SET area_id=?,especialidad_id=CASE WHEN ?=1 THEN ? ELSE especialidad_id END,codigo=?,nombre=?,tipo=?,tipo_formulario_atencion=?,estado=?,codigo_sunat=CASE WHEN ?=1 THEN ? ELSE codigo_sunat END,afectacion_igv=CASE WHEN ?=1 THEN ? ELSE afectacion_igv END WHERE id_servicio=? AND clinica_id=? AND sede_id=? AND deleted_at IS NULL');
                $st->execute([$area, (int)array_key_exists('especialidad_id',$_POST), $especialidad ?: null, $codigo, $nombre, $tipo, $form, $estado, (int)$updateSunat, $sunat,$updateTax,$tax, $id, $cid, $sid]);
            } else {
                $st = $db->prepare('INSERT INTO servicios (clinica_id,sede_id,uuid,area_id,especialidad_id,codigo,nombre,tipo,tipo_formulario_atencion,estado,codigo_sunat,afectacion_igv) VALUES (?,?,UUID(),?,?,?,?,?,?,?,?,?)');
                $codigo = CatalogoCodigoService::insertar($db, 'servicios', $cid, $sid,
                    static fn(string $nuevo) => $st->execute([$cid, $sid, $area, $especialidad ?: null, $nuevo, $nombre, $tipo, $form, $estado, $sunat,$tax]));
            }
            if ($db->inTransaction()) $db->commit();
            echo json_encode(['success' => true, 'codigo' => $codigo]);
        } catch (InvalidArgumentException $e) {
            echo json_encode(['success'=>false,'message'=>$e->getMessage()]);
        } catch (\PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Error de base de datos.']);
        } finally {
            if ($db->inTransaction()) $db->rollBack();
        }
    }

    public function toggleEstadoServicio(): void
    {
        header('Content-Type: application/json');
        if (empty($_SESSION['clinica_id']) || empty($_SESSION['sede_id'])) {
            echo json_encode(['success' => false, 'error' => 'Sesion no valida.']);
            return;
        }
        require_once __DIR__ . '/../Core/Database.php';
        $db = Database::connection();
        $uuid = trim((string)($_POST['uuid'] ?? ''));
        $id = (int)($_POST['id_servicio'] ?? 0);
        $estado = ((int)($_POST['nuevo_estado'] ?? 0) === 1) ? 1 : 0;
        if ($uuid !== '') {
            $st = $db->prepare('UPDATE servicios SET estado=? WHERE uuid=? AND clinica_id=? AND sede_id=? AND deleted_at IS NULL');
            $st->execute([$estado, $uuid, (int)$_SESSION['clinica_id'], (int)$_SESSION['sede_id']]);
        } elseif ($id > 0) {
            $st = $db->prepare('UPDATE servicios SET estado=? WHERE id_servicio=? AND clinica_id=? AND sede_id=? AND deleted_at IS NULL');
            $st->execute([$estado, $id, (int)$_SESSION['clinica_id'], (int)$_SESSION['sede_id']]);
        } else {
            echo json_encode(['success' => false, 'error' => 'Servicio no válido.']);
            return;
        }
        echo json_encode(['success' => true]);
    }
}
