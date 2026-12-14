<?php

declare(strict_types=1);

require_once __DIR__ . '/AuthenticatedDashboardController.php';
require_once __DIR__ . '/../Services/CatalogoCodigoService.php';

final class CargosController extends AuthenticatedDashboardController
{
    public function cargos(): void
    {
        require_once __DIR__ . '/../Core/Database.php';
        $db = Database::connection();
        $cid = (int)($_SESSION['clinica_id'] ?? 0);
        $search = trim($_GET['search'] ?? '');
        $page = max(1, (int)($_GET['page'] ?? 1));
        $limit = 10;
        $offset = ($page - 1) * $limit;
        $where = 'clinica_id=:cid';
        $p = [':cid' => $cid];
        if ($search !== '') {
            $where .= ' AND (codigo LIKE :q1 OR nombre LIKE :q2)';
            $p[':q1'] = '%' . $search . '%';
            $p[':q2'] = '%' . $search . '%';
        }
        $st = $db->prepare("SELECT COUNT(*) FROM cargos WHERE $where");
        foreach ($p as $k => $v) $st->bindValue($k, $v);
        $st->execute();
        $totalRegistros = (int)$st->fetchColumn();
        $totalPaginas = max(1, (int)ceil($totalRegistros / $limit));
        $st = $db->prepare("SELECT c.*,cl.nombre_comercial clinica_nombre FROM cargos c LEFT JOIN clinicas cl ON c.clinica_id=cl.id_clinica WHERE c.$where ORDER BY c.nombre LIMIT :l OFFSET :o");
        foreach ($p as $k => $v) $st->bindValue($k, $v);
        $st->bindValue(':l', $limit, PDO::PARAM_INT);
        $st->bindValue(':o', $offset, PDO::PARAM_INT);
        $st->execute();
        $cargos = $st->fetchAll(PDO::FETCH_ASSOC);
        $activeView = 'cargos';
        $hideWelcomeBanner = true;
        $this->renderDashboard(get_defined_vars());
    }

    public function nuevoCargo(): void
    {
        require_once __DIR__ . '/../Core/Database.php';
        $db = Database::connection();
        $cargoData = null;
        if (!empty($_GET['uuid'])) {
            $st = $db->prepare('SELECT * FROM cargos WHERE uuid=? AND clinica_id=?');
            $st->execute([trim($_GET['uuid']), (int)$_SESSION['clinica_id']]);
            $cargoData = $st->fetch(PDO::FETCH_ASSOC);
        }
        $estadosCargo = $db->query('SELECT valor,nombre FROM estado ORDER BY id_estado')->fetchAll(PDO::FETCH_ASSOC);
        $codigoNuevo = $cargoData ? '' : CatalogoCodigoService::siguiente($db, 'cargos', (int)($_SESSION['clinica_id'] ?? 0), null);
        $activeView = 'nuevo_cargo';
        $hideWelcomeBanner = true;
        $this->renderDashboard(get_defined_vars());
    }

    public function guardarCargo(): void
    {
        header('Content-Type: application/json');
        try {
            require_once __DIR__ . '/../Core/Database.php';
            $db = Database::connection();
            $cid = (int)($_SESSION['clinica_id'] ?? 0);
            $id = (int)($_POST['id_cargo'] ?? 0);
            $codigo = strtoupper(trim($_POST['codigo'] ?? ''));
            $nombre = trim($_POST['nombre'] ?? '');
            $estado = ((int)($_POST['estado'] ?? 1) === 1) ? 1 : 0;
            if (!$cid || ($id > 0 && $codigo === '') || $nombre === '') {
                echo json_encode(['success' => false, 'message' => 'Complete los campos obligatorios.']);
                return;
            }
            if ($id > 0) {
                $q = 'SELECT id_cargo FROM cargos WHERE clinica_id=? AND codigo=?';
                $p = [$cid, $codigo];
                $q .= ' AND id_cargo<>?';
                $p[] = $id;
                $st = $db->prepare($q);
                $st->execute($p);
                if ($st->fetch()) {
                    echo json_encode(['success' => false, 'message' => 'Ya existe un cargo con este código.']);
                    return;
                }
            }

            if ($id) {
                $st = $db->prepare('UPDATE cargos SET codigo=?,nombre=?,estado=? WHERE id_cargo=? AND clinica_id=?');
                $st->execute([$codigo, $nombre, $estado, $id, $cid]);
            } else {
                $st = $db->prepare('INSERT INTO cargos (clinica_id,uuid,codigo,nombre,estado) VALUES (?,UUID(),?,?,?)');
                $codigo = CatalogoCodigoService::insertar($db, 'cargos', $cid, null,
                    static fn(string $nuevo) => $st->execute([$cid, $nuevo, $nombre, $estado]));
            }
            echo json_encode(['success' => true, 'codigo' => $codigo]);
        } catch (\Throwable $e) {
            error_log('Error al guardar cargo: ' . $e->getMessage());
            echo json_encode(['success' => false, 'message' => 'Error de base de datos al guardar el cargo.']);
        }
    }

    public function toggleEstadoCargo(): void
    {
        header('Content-Type: application/json');
        require_once __DIR__ . '/../Core/Database.php';
        $uuid = trim($_POST['uuid'] ?? '');
        if ($uuid === '') {
            echo json_encode(['success' => false, 'error' => 'Cargo no válido.']);
            return;
        }
        $st = Database::connection()->prepare('UPDATE cargos SET estado=? WHERE uuid=? AND clinica_id=?');
        $st->execute([((int)($_POST['nuevo_estado'] ?? 0) === 1) ? 1 : 0, $uuid, (int)$_SESSION['clinica_id']]);
        echo json_encode(['success' => true]);
    }
}
