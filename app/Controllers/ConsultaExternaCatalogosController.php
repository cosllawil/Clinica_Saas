<?php

declare(strict_types=1);

require_once __DIR__ . '/ConsultaExternaBaseController.php';

final class ConsultaExternaCatalogosController extends ConsultaExternaBaseController
{
    public function buscarDiagnosticos(): void
    {
        $this->requireAuthenticated(true);
        $q = trim((string) ($_GET['q'] ?? $_GET['term'] ?? ''));

        if ($q === '') {
            $stmt = $this->db->prepare("
                SELECT id_diagnostico, codigo, descripcion
                FROM diagnosticos_cie10
                WHERE estado = 1
                ORDER BY codigo ASC
                LIMIT 30
            ");
            $stmt->execute();
        } else {
            $stmt = $this->db->prepare("
                SELECT id_diagnostico, codigo, descripcion
                FROM diagnosticos_cie10
                WHERE estado = 1 AND (codigo LIKE :q OR descripcion LIKE :q)
                ORDER BY 
                    CASE 
                        WHEN codigo LIKE :q_start THEN 1 
                        WHEN descripcion LIKE :q_start THEN 2 
                        ELSE 3 
                    END,
                    codigo ASC
                LIMIT 35
            ");
            $stmt->execute([
                ':q' => '%' . $q . '%',
                ':q_start' => $q . '%'
            ]);
        }
        $diagnosticos = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $results = array_map(static function ($d) {
            return [
                'id' => (string) $d['id_diagnostico'],
                'codigo' => (string) $d['codigo'],
                'descripcion' => (string) $d['descripcion'],
                'text' => $d['codigo'] . ' - ' . $d['descripcion']
            ];
        }, $diagnosticos);

        $this->json([
            'success' => true,
            'data' => $diagnosticos,
            'results' => $results
        ]);
    }

    public function buscarMedicamentos(): void
    {
        $this->requireAuthenticated(true);
        $clinicaId = $this->clinicId();
        $q = trim((string) ($_GET['q'] ?? $_GET['term'] ?? ''));

        $sql = "
            SELECT id_medicamento AS id_producto, med_CodMed AS codigo, med_Nombre AS nombre, NULL AS nombre_generico, med_Concen AS concentracion, med_FormaFarmaceutica AS forma_farmaceutica, med_Presen AS presentacion
            FROM medicamentos
            WHERE estado = 1 AND deleted_at IS NULL
        ";
        $params = [];

        if ($clinicaId > 0) {
            $sql .= " AND (clinica_id = :clinica_id OR clinica_id = 0)";
            $params[':clinica_id'] = $clinicaId;
        }

        if ($q !== '') {
            $sql .= " AND (med_CodMed LIKE :q1 OR med_Nombre LIKE :q2 OR med_Concen LIKE :q3)";
            $params[':q1'] = '%' . $q . '%';
            $params[':q2'] = '%' . $q . '%';
            $params[':q3'] = '%' . $q . '%';
            $sql .= " ORDER BY 
                CASE 
                    WHEN codigo LIKE :q_start1 THEN 1 
                    WHEN nombre LIKE :q_start2 THEN 2 
                    ELSE 3 
                END,
                nombre ASC
            ";
            $params[':q_start1'] = $q . '%';
            $params[':q_start2'] = $q . '%';
        } else {
            $sql .= " ORDER BY nombre ASC";
        }
        $sql .= " LIMIT 35";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $productos = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $results = array_map(static function ($p) {
            return [
                'id' => (string) $p['id_producto'],
                'codigo' => (string) $p['codigo'],
                'nombre' => (string) $p['nombre'],
                'concentracion' => (string) ($p['concentracion'] ?? ''),
                'forma_farmaceutica' => (string) ($p['forma_farmaceutica'] ?? ''),
                'presentacion' => (string) ($p['presentacion'] ?? ''),
                'text' => $p['codigo'] . ' - ' . $p['nombre']
            ];
        }, $productos);

        $this->json([
            'success' => true,
            'data' => $productos,
            'results' => $results
        ]);
    }

    public function buscarDosis(): void
    {
        $this->requireAuthenticated(true);
        $q = trim((string) ($_GET['q'] ?? $_GET['term'] ?? ''));

        $sql = "SELECT id_via, nombre FROM vias_administracion WHERE 1=1";
        $params = [];

        if ($q !== '') {
            $sql .= " AND nombre LIKE :q ORDER BY CASE WHEN nombre LIKE :q_start THEN 1 ELSE 2 END, nombre ASC";
            $params[':q'] = '%' . $q . '%';
            $params[':q_start'] = $q . '%';
        } else {
            $sql .= " ORDER BY nombre ASC";
        }
        $sql .= " LIMIT 35";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $resultados = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $results = array_map(static function ($r) {
            return [
                'id' => (string) $r['id_via'],
                'nombre' => (string) $r['nombre'],
                'text' => (string) $r['nombre']
            ];
        }, $resultados);

        $this->json(['success' => true, 'data' => $resultados, 'results' => $results]);
    }

    public function buscarFrecuencias(): void
    {
        $this->requireAuthenticated(true);
        $q = trim((string) ($_GET['q'] ?? $_GET['term'] ?? ''));

        $sql = "SELECT id_frecuencia, nombre FROM frecuencias_medicacion WHERE 1=1";
        $params = [];

        if ($q !== '') {
            $sql .= " AND nombre LIKE :q ORDER BY CASE WHEN nombre LIKE :q_start THEN 1 ELSE 2 END, nombre ASC";
            $params[':q'] = '%' . $q . '%';
            $params[':q_start'] = $q . '%';
        } else {
            $sql .= " ORDER BY nombre ASC";
        }
        $sql .= " LIMIT 35";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $resultados = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $results = array_map(static function ($r) {
            return [
                'id' => (string) $r['id_frecuencia'],
                'nombre' => (string) $r['nombre'],
                'text' => (string) $r['nombre']
            ];
        }, $resultados);

        $this->json(['success' => true, 'data' => $resultados, 'results' => $results]);
    }

    public function buscarDuraciones(): void
    {
        $this->requireAuthenticated(true);
        $q = trim((string) ($_GET['q'] ?? $_GET['term'] ?? ''));

        $sql = "SELECT id_duracion, nombre FROM duraciones_tratamiento WHERE 1=1";
        $params = [];

        if ($q !== '') {
            $sql .= " AND nombre LIKE :q ORDER BY CASE WHEN nombre LIKE :q_start THEN 1 ELSE 2 END, nombre ASC";
            $params[':q'] = '%' . $q . '%';
            $params[':q_start'] = $q . '%';
        } else {
            $sql .= " ORDER BY nombre ASC";
        }
        $sql .= " LIMIT 35";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $resultados = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $results = array_map(static function ($r) {
            return [
                'id' => (string) $r['id_duracion'],
                'nombre' => (string) $r['nombre'],
                'text' => (string) $r['nombre']
            ];
        }, $resultados);

        $this->json(['success' => true, 'data' => $resultados, 'results' => $results]);
    }

    public function buscarInsumos(): void
    {
        $this->requireAuthenticated(true);
        header('Cache-Control: no-store, private');
        $items = (new AtencionInsumosService($this->db))->search($this->clinicId(), trim((string)($_GET['q'] ?? '')));
        $this->json(['success'=>true,'data'=>$items]);
    }

    public function buscarProcedimientos(): void
    {
        $this->requireAuthenticated(true);
        $clinicaId = $this->clinicId();
        $q = trim((string) ($_GET['q'] ?? ''));

        $sql = "
            SELECT id_procedimiento, codigo, nombre
            FROM procedimientos
            WHERE clinica_id = :clinica_id AND estado = 1
        ";
        if (strlen($q) >= 2) {
            $sql .= " AND (codigo LIKE :q OR nombre LIKE :q)";
        }
        $sql .= " ORDER BY nombre ASC LIMIT 25";

        $stmt = $this->db->prepare($sql);
        $params = [':clinica_id' => $clinicaId];
        if (strlen($q) >= 2) {
            $params[':q'] = '%' . $q . '%';
        }
        $stmt->execute($params);
        $procedimientos = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $this->json(['success' => true, 'data' => $procedimientos]);
    }
}
