<?php

declare(strict_types=1);

require_once __DIR__ . '/AuthenticatedDashboardController.php';
require_once __DIR__ . '/../Services/CatalogoCodigoService.php';

final class TurnosController extends AuthenticatedDashboardController
{
    public function turnos(): void
    {
        require_once __DIR__ . '/../Core/Database.php';
        $db = Database::connection();
        $clinicaId = (int) ($_SESSION['clinica_id'] ?? 0);
        $sedeId = (int) ($_SESSION['sede_id'] ?? 0);
        $turnosTienenUuid = $this->turnosTienenUuid($db);
        $search = trim((string) ($_GET['search'] ?? ''));
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $limit = 10;
        $offset = ($page - 1) * $limit;
        $where = 't.clinica_id = :clinica_id AND t.sede_id = :sede_id';
        $params = [':clinica_id' => $clinicaId, ':sede_id' => $sedeId];
        if ($search !== '') {
            $where .= ' AND (t.codigo LIKE :q1 OR t.descripcion LIKE :q2 OR t.hora_inicio LIKE :q3 OR t.hora_fin LIKE :q4)';
            $query = '%' . $search . '%';
            $params += [':q1' => $query, ':q2' => $query, ':q3' => $query, ':q4' => $query];
        }

        $stmt = $db->prepare("SELECT COUNT(*) FROM turnos t WHERE {$where}");
        foreach ($params as $key => $value) $stmt->bindValue($key, $value);
        $stmt->execute();
        $totalRegistros = (int) $stmt->fetchColumn();
        $totalPaginas = max(1, (int) ceil($totalRegistros / $limit));
        $stmt = $db->prepare("
            SELECT t.*, c.nombre_comercial AS clinica_nombre
            FROM turnos t
            LEFT JOIN clinicas c ON c.id_clinica = t.clinica_id
            WHERE {$where}
            ORDER BY t.hora_inicio, t.descripcion
            LIMIT :limit OFFSET :offset
        ");
        foreach ($params as $key => $value) $stmt->bindValue($key, $value);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        $turnos = $stmt->fetchAll(PDO::FETCH_ASSOC);
        foreach ($turnos as &$turno) {
            if (!$turnosTienenUuid || empty($turno['uuid'])) {
                $turno['uuid'] = $this->uuidCompatibleTurno((int) $turno['id_turno'], $clinicaId, $sedeId);
            }
        }
        unset($turno);
        $activeView = 'turnos';
        $hideWelcomeBanner = true;
        $this->renderDashboard(get_defined_vars());
    }

    public function nuevoTurno(): void
    {
        require_once __DIR__ . '/../Core/Database.php';
        $db = Database::connection();
        $turnoData = null;
        $uuid = trim((string) ($_GET['uuid'] ?? ''));
        $id = (int) ($_GET['id'] ?? 0);
        $clinicaId = (int) ($_SESSION['clinica_id'] ?? 0);
        $sedeId = (int) ($_SESSION['sede_id'] ?? 0);

        if ($uuid !== '' && preg_match('/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/i', $uuid)) {
            if ($this->turnosTienenUuid($db)) {
                $stmt = $db->prepare('SELECT * FROM turnos WHERE uuid = ? AND clinica_id = ? AND sede_id = ?');
                $stmt->execute([$uuid, $clinicaId, $sedeId]);
                $turnoData = $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
            }

            if ($turnoData === null) {
                $turnoData = $this->turnoPorUuidCompatible($db, $uuid, $clinicaId, $sedeId);
            }
        } elseif ($id > 0) {
            $stmt = $db->prepare('SELECT * FROM turnos WHERE id_turno = ? AND clinica_id = ? AND sede_id = ?');
            $stmt->execute([$id, $clinicaId, $sedeId]);
            $turnoData = $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
        }
        $codigoNuevo = $turnoData ? '' : CatalogoCodigoService::siguiente($db, 'turnos', $clinicaId, $sedeId);
        $estadosTurno = $db->query('SELECT valor, nombre FROM estado ORDER BY id_estado')->fetchAll(PDO::FETCH_ASSOC);
        $activeView = 'nuevo_turno';
        $hideWelcomeBanner = true;
        $this->renderDashboard(get_defined_vars());
    }

    public function guardarTurno(): void
    {
        header('Content-Type: application/json');
        if (empty($_SESSION['clinica_id']) || empty($_SESSION['sede_id'])) {
            echo json_encode(['success' => false, 'message' => 'Sesión no válida.']);
            return;
        }

        $id = (int) ($_POST['id_turno'] ?? 0);
        $codigo = strtoupper(trim((string) ($_POST['codigo'] ?? '')));
        $descripcion = trim((string) ($_POST['descripcion'] ?? ''));
        $horaInicio = trim((string) ($_POST['hora_inicio'] ?? ''));
        $horaFin = trim((string) ($_POST['hora_fin'] ?? ''));
        $estado = ((int) ($_POST['estado'] ?? 1) === 1) ? 1 : 0;

        if ($descripcion === '' || ($id > 0 && !preg_match('/^[A-ZÑ0-9_-]{1,20}$/u', $codigo)) || !preg_match('/^([01]\d|2[0-3]):[0-5]\d$/', $horaInicio) || !preg_match('/^([01]\d|2[0-3]):[0-5]\d$/', $horaFin)) {
            echo json_encode(['success' => false, 'message' => 'Complete correctamente el código, descripción y horario del turno.']);
            return;
        }
        if (strtotime($horaInicio) >= strtotime($horaFin)) {
            echo json_encode(['success' => false, 'message' => 'La hora de fin debe ser posterior a la hora de inicio.']);
            return;
        }

        require_once __DIR__ . '/../Core/Database.php';
        $db = Database::connection();
        $clinicaId = (int) $_SESSION['clinica_id'];
        $sedeId = (int) $_SESSION['sede_id'];

        try {
            if ($id > 0) {
                $stmt = $db->prepare('SELECT id_turno FROM turnos WHERE clinica_id = ? AND sede_id = ? AND codigo = ? AND id_turno <> ?');
                $stmt->execute([$clinicaId, $sedeId, $codigo, $id]);
                if ($stmt->fetch()) {
                    echo json_encode(['success' => false, 'message' => 'Ya existe un turno con este código.']);
                    return;
                }
                $stmt = $db->prepare('UPDATE turnos SET codigo = ?, descripcion = ?, hora_inicio = ?, hora_fin = ?, estado = ? WHERE id_turno = ? AND clinica_id = ? AND sede_id = ?');
                $stmt->execute([$codigo, $descripcion, $horaInicio, $horaFin, $estado, $id, $clinicaId, $sedeId]);
            } else {
                $sql = $this->turnosTienenUuid($db)
                    ? 'INSERT INTO turnos (uuid, clinica_id, sede_id, codigo, descripcion, hora_inicio, hora_fin, estado) VALUES (UUID(), ?, ?, ?, ?, ?, ?, ?)'
                    : 'INSERT INTO turnos (clinica_id, sede_id, codigo, descripcion, hora_inicio, hora_fin, estado) VALUES (?, ?, ?, ?, ?, ?, ?)';
                $stmt = $db->prepare($sql);
                $codigo = CatalogoCodigoService::insertar($db, 'turnos', $clinicaId, $sedeId,
                    static fn(string $nuevo) => $stmt->execute([$clinicaId, $sedeId, $nuevo, $descripcion, $horaInicio, $horaFin, $estado]));
            }
            echo json_encode(['success' => true, 'codigo' => $codigo]);
        } catch (PDOException $e) {
            error_log('Error al guardar turno: ' . $e->getMessage());
            echo json_encode(['success' => false, 'message' => 'No se pudo guardar el turno.']);
        }
    }

    private function turnosTienenUuid(PDO $db): bool
    {
        try {
            return (bool) $db->query("SHOW COLUMNS FROM turnos LIKE 'uuid'")->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return false;
        }
    }

    private function uuidCompatibleTurno(int $idTurno, int $clinicaId, int $sedeId): string
    {
        $hash = hash('sha256', "clinisaas:turno:{$clinicaId}:{$sedeId}:{$idTurno}");

        return substr($hash, 0, 8) . '-'
            . substr($hash, 8, 4) . '-5'
            . substr($hash, 13, 3) . '-'
            . dechex(8 + (hexdec($hash[16]) & 3))
            . substr($hash, 17, 3) . '-'
            . substr($hash, 20, 12);
    }

    private function turnoPorUuidCompatible(PDO $db, string $uuid, int $clinicaId, int $sedeId): ?array
    {
        $stmt = $db->prepare('SELECT * FROM turnos WHERE clinica_id = ? AND sede_id = ?');
        $stmt->execute([$clinicaId, $sedeId]);

        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $turno) {
            $uuidCompatible = $this->uuidCompatibleTurno((int) $turno['id_turno'], $clinicaId, $sedeId);
            if (hash_equals($uuidCompatible, strtolower($uuid))) {
                return $turno;
            }
        }

        return null;
    }

    public function toggleEstadoTurno(): void
    {
        header('Content-Type: application/json');
        $id = (int) ($_POST['id_turno'] ?? 0);
        if ($id <= 0 || empty($_SESSION['clinica_id']) || empty($_SESSION['sede_id'])) {
            echo json_encode(['success' => false, 'error' => 'Turno no válido.']);
            return;
        }
        require_once __DIR__ . '/../Core/Database.php';
        $estado = ((int) ($_POST['nuevo_estado'] ?? 0) === 1) ? 1 : 0;
        $stmt = Database::connection()->prepare('UPDATE turnos SET estado = ? WHERE id_turno = ? AND clinica_id = ? AND sede_id = ?');
        $stmt->execute([$estado, $id, (int) $_SESSION['clinica_id'], (int) $_SESSION['sede_id']]);
        echo json_encode(['success' => true]);
    }

    public function turnospersonal(): void
    {
        require_once __DIR__ . '/../Core/Database.php';
        $db = Database::connection();
        $clinicaId = (int) ($_SESSION['clinica_id'] ?? 0);
        $sedeId = (int) ($_SESSION['sede_id'] ?? 0);
        $turnosTienenUuid = $this->turnosPersonalTienenUuid($db);
        $search = trim((string) ($_GET['search'] ?? ''));
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $limit = 10;
        $offset = ($page - 1) * $limit;

        $where = 'tp.clinica_id = :clinica_id AND tp.sede_id = :sede_id';
        $params = [':clinica_id' => $clinicaId, ':sede_id' => $sedeId];
        if ($search !== '') {
            $where .= ' AND (tp.codigo LIKE :q1 OR tp.nombre LIKE :q2 OR tp.hora_inicio LIKE :q3 OR tp.hora_fin LIKE :q4)';
            $query = '%' . $search . '%';
            $params += [':q1' => $query, ':q2' => $query, ':q3' => $query, ':q4' => $query];
        }

        $stmt = $db->prepare("SELECT COUNT(*) FROM turnos_personal tp WHERE {$where}");
        foreach ($params as $key => $value) $stmt->bindValue($key, $value);
        $stmt->execute();
        $totalRegistros = (int) $stmt->fetchColumn();
        $totalPaginas = max(1, (int) ceil($totalRegistros / $limit));

        $stmt = $db->prepare("
            SELECT tp.*, c.nombre_comercial AS clinica_nombre
            FROM turnos_personal tp
            LEFT JOIN clinicas c ON c.id_clinica = tp.clinica_id
            WHERE {$where}
            ORDER BY tp.hora_inicio, tp.nombre
            LIMIT :limit OFFSET :offset
        ");
        foreach ($params as $key => $value) $stmt->bindValue($key, $value);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        $turnos = $stmt->fetchAll(PDO::FETCH_ASSOC);
        foreach ($turnos as &$turno) {
            if (!$turnosTienenUuid || empty($turno['uuid'])) {
                $turno['uuid'] = $this->uuidCompatibleTurnoPersonal((int) $turno['id_turno_personal'], $clinicaId, $sedeId);
            }
        }
        unset($turno);

        $activeView = 'turnospersonal';
        $hideWelcomeBanner = true;
        $this->renderDashboard(get_defined_vars());
    }

    public function nuevoTurnoPersonal(): void
    {
        require_once __DIR__ . '/../Core/Database.php';
        $db = Database::connection();
        $turnoData = null;
        $uuid = trim((string) ($_GET['uuid'] ?? ''));
        $id = (int) ($_GET['id'] ?? 0);
        $clinicaId = (int) ($_SESSION['clinica_id'] ?? 0);
        $sedeId = (int) ($_SESSION['sede_id'] ?? 0);

        if ($uuid !== '' && preg_match('/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/i', $uuid)) {
            if ($this->turnosPersonalTienenUuid($db)) {
                $stmt = $db->prepare('SELECT * FROM turnos_personal WHERE uuid = ? AND clinica_id = ? AND sede_id = ?');
                $stmt->execute([$uuid, $clinicaId, $sedeId]);
                $turnoData = $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
            }

            if ($turnoData === null) {
                $turnoData = $this->turnoPersonalPorUuidCompatible($db, $uuid, $clinicaId, $sedeId);
            }
        } elseif ($id > 0) {
            $stmt = $db->prepare('SELECT * FROM turnos_personal WHERE id_turno_personal = ? AND clinica_id = ? AND sede_id = ?');
            $stmt->execute([$id, $clinicaId, $sedeId]);
            $turnoData = $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
        }
        $estadosTurno = $db->query('SELECT valor, nombre FROM estado ORDER BY id_estado')->fetchAll(PDO::FETCH_ASSOC);

        $codigoNuevo = $turnoData ? '' : CatalogoCodigoService::siguiente($db, 'turnos_personal', $clinicaId, $sedeId);
        $activeView = 'nuevo_turnopersonal';
        $hideWelcomeBanner = true;
        $this->renderDashboard(get_defined_vars());
    }

    public function guardarTurnoPersonal(): void
    {
        header('Content-Type: application/json');
        if (empty($_SESSION['clinica_id']) || empty($_SESSION['sede_id'])) {
            echo json_encode(['success' => false, 'message' => 'Sesión no válida.']);
            return;
        }

        $id = (int) ($_POST['id_turno_personal'] ?? 0);
        $codigo = strtoupper(trim((string) ($_POST['codigo'] ?? '')));
        $nombre = trim((string) ($_POST['nombre'] ?? ''));
        $horaInicio = trim((string) ($_POST['hora_inicio'] ?? ''));
        $horaFin = trim((string) ($_POST['hora_fin'] ?? ''));
        $estado = ((int) ($_POST['estado'] ?? 1) === 1) ? 1 : 0;

        if (($id > 0 && !preg_match('/^[A-ZÑ0-9_-]{1,20}$/u', $codigo)) || $nombre === '' || !preg_match('/^([01]\\d|2[0-3]):[0-5]\\d$/', $horaInicio) || !preg_match('/^([01]\\d|2[0-3]):[0-5]\\d$/', $horaFin)) {
            echo json_encode(['success' => false, 'message' => 'Complete correctamente el código, nombre y horario del turno.']);
            return;
        }
        if (strtotime($horaInicio) >= strtotime($horaFin)) {
            echo json_encode(['success' => false, 'message' => 'La hora de fin debe ser posterior a la hora de inicio.']);
            return;
        }

        require_once __DIR__ . '/../Core/Database.php';
        $db = Database::connection();
        $clinicaId = (int) $_SESSION['clinica_id'];
        $sedeId = (int) $_SESSION['sede_id'];

        try {
            if ($id > 0) {
                $stmt = $db->prepare('SELECT id_turno_personal FROM turnos_personal WHERE clinica_id = ? AND sede_id = ? AND codigo = ? AND id_turno_personal <> ?');
                $stmt->execute([$clinicaId, $sedeId, $codigo, $id]);
                if ($stmt->fetch()) {
                    echo json_encode(['success' => false, 'message' => 'Ya existe un turno con este código.']);
                    return;
                }
                $stmt = $db->prepare('UPDATE turnos_personal SET codigo = ?, nombre = ?, hora_inicio = ?, hora_fin = ?, estado = ? WHERE id_turno_personal = ? AND clinica_id = ? AND sede_id = ?');
                $stmt->execute([$codigo, $nombre, $horaInicio, $horaFin, $estado, $id, $clinicaId, $sedeId]);
            } else {
                $sql = $this->turnosPersonalTienenUuid($db)
                    ? 'INSERT INTO turnos_personal (uuid, clinica_id, sede_id, codigo, nombre, hora_inicio, hora_fin, estado) VALUES (UUID(), ?, ?, ?, ?, ?, ?, ?)'
                    : 'INSERT INTO turnos_personal (clinica_id, sede_id, codigo, nombre, hora_inicio, hora_fin, estado) VALUES (?, ?, ?, ?, ?, ?, ?)';
                $stmt = $db->prepare($sql);
                CatalogoCodigoService::insertar($db, 'turnos_personal', $clinicaId, $sedeId,
                    static function (string $codigo) use ($stmt, $clinicaId, $sedeId, $nombre, $horaInicio, $horaFin, $estado): void {
                        $stmt->execute([$clinicaId, $sedeId, $codigo, $nombre, $horaInicio, $horaFin, $estado]);
                    });
            }
            echo json_encode(['success' => true]);
        } catch (PDOException $e) {
            error_log('Error al guardar turno personal: ' . $e->getMessage());
            echo json_encode(['success' => false, 'message' => 'No se pudo guardar el turno.']);
        }
    }

    private function turnosPersonalTienenUuid(PDO $db): bool
    {
        try {
            return (bool) $db->query("SHOW COLUMNS FROM turnos_personal LIKE 'uuid'")->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return false;
        }
    }

    private function uuidCompatibleTurnoPersonal(int $idTurnoPersonal, int $clinicaId, int $sedeId): string
    {
        $hash = hash('sha256', "clinisaas:turno_personal:{$clinicaId}:{$sedeId}:{$idTurnoPersonal}");

        return substr($hash, 0, 8) . '-'
            . substr($hash, 8, 4) . '-5'
            . substr($hash, 13, 3) . '-'
            . dechex(8 + (hexdec($hash[16]) & 3))
            . substr($hash, 17, 3) . '-'
            . substr($hash, 20, 12);
    }

    private function turnoPersonalPorUuidCompatible(PDO $db, string $uuid, int $clinicaId, int $sedeId): ?array
    {
        $stmt = $db->prepare('SELECT * FROM turnos_personal WHERE clinica_id = ? AND sede_id = ?');
        $stmt->execute([$clinicaId, $sedeId]);

        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $turno) {
            $uuidCompatible = $this->uuidCompatibleTurnoPersonal((int) $turno['id_turno_personal'], $clinicaId, $sedeId);
            if (hash_equals($uuidCompatible, strtolower($uuid))) {
                return $turno;
            }
        }

        return null;
    }

    public function toggleEstadoTurnoPersonal(): void
    {
        header('Content-Type: application/json');
        $id = (int) ($_POST['id_turno_personal'] ?? 0);
        if ($id <= 0 || empty($_SESSION['clinica_id']) || empty($_SESSION['sede_id'])) {
            echo json_encode(['success' => false, 'error' => 'Turno no válido.']);
            return;
        }
        require_once __DIR__ . '/../Core/Database.php';
        $estado = ((int) ($_POST['nuevo_estado'] ?? 0) === 1) ? 1 : 0;
        $stmt = Database::connection()->prepare('UPDATE turnos_personal SET estado = ? WHERE id_turno_personal = ? AND clinica_id = ? AND sede_id = ?');
        $stmt->execute([$estado, $id, (int) $_SESSION['clinica_id'], (int) $_SESSION['sede_id']]);
        echo json_encode(['success' => true]);
    }
}
