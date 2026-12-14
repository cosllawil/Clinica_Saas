<?php

declare(strict_types=1);

/** Catalogs for the agenda. External IDs are never used as internal IDs. */
final class ProgramacionAgendaRepository
{
    public function __construct(private PDO $db, private int $clinicaId, private int $sedeId = 0) {}

    private function rows(string $sql, array $params = []): array
    {
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function camposExtendidos(PDO $db): bool
    {
        return (int)$db->query("SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='programacion_medica' AND COLUMN_NAME IN ('tipo_programacion','descripcion')")->fetchColumn() === 2;
    }

    /** Catálogo global existente; los servicios se limitan a clínica y sede. */
    public function tiposServicio(): array
    {
        return $this->rows('SELECT codigo, nombre FROM tipos_servicio WHERE estado = 1 ORDER BY orden, nombre');
    }

    public function catalogos(): array
    {
        $internas = $this->rows('SELECT id_especialidad AS id, nombre FROM especialidades WHERE clinica_id = ? AND estado = 1 AND deleted_at IS NULL ORDER BY nombre', [$this->clinicaId]);
        $medicos = $this->rows("SELECT ps.id_profesional AS id, CONCAT_WS(' ', emp.apellido_paterno, emp.apellido_materno, emp.nombres) AS nombre FROM profesionales_salud ps JOIN empleados emp ON emp.id_empleado=ps.empleado_id AND emp.clinica_id=ps.clinica_id WHERE ps.clinica_id=? AND ps.estado=1 AND emp.estado='ACTIVO' AND emp.deleted_at IS NULL " . ($this->sedeId > 0 ? " AND emp.sede_id=?" : "") . " ORDER BY nombre", $this->sedeId > 0 ? [$this->clinicaId, $this->sedeId] : [$this->clinicaId]);
        $rel = $this->rows('SELECT pe.profesional_id, pe.especialidad_id FROM profesional_especialidad pe WHERE pe.clinica_id=?', [$this->clinicaId]);
        $result = ['internas'=>$internas, 'medicos'=>$medicos, 'rel'=>$rel, 'departamentos'=>[], 'externas'=>[], 'externos'=>[], 'relExternas'=>[], 'mapEspecialidad'=>[], 'mapMedico'=>[]];
        // Optional migration: the internal agenda remains usable without SIGH catalogs.
        $tables = $this->rows("SELECT TABLE_NAME FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME IN ('departamentos_hospital_sis','especialidades_sis','medicos_sis','medicos_especialidad_sis','programacion_sigh_especialidad','programacion_sigh_medico')");
        if (count($tables) !== 6) return $result;
        $columns = $this->rows("SELECT COLUMN_NAME FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND ((TABLE_NAME='especialidades_sis' AND COLUMN_NAME='id_departamento') OR (TABLE_NAME='medicos_sis' AND COLUMN_NAME='nombre_completo'))");
        if (count($columns) !== 2) return $result;
        // SIGH names are only visible to clinics explicitly enabled by an administrator.
        $enabled = $this->rows("SELECT 1 FROM integraciones WHERE clinica_id=? AND codigo='SIGH_PROGRAMACION' AND estado=1 LIMIT 1", [$this->clinicaId]);
        if (!$enabled) return $result;
        $result['departamentos'] = $this->rows('SELECT id_departamento AS id, nombre FROM departamentos_hospital_sis ORDER BY nombre');
        $result['externas'] = $this->rows('SELECT id_especialidad AS id, id_departamento, nombre FROM especialidades_sis WHERE id_departamento IS NOT NULL ORDER BY nombre');
        $result['externos'] = $this->rows('SELECT id_medico AS id, nombre_completo AS nombre FROM medicos_sis ORDER BY nombre_completo');
        $result['relExternas'] = $this->rows('SELECT id_medico, id_especialidad FROM medicos_especialidad_sis');
        $result['mapEspecialidad'] = $this->rows('SELECT m.id_especialidad_sigh AS externo, m.especialidad_id AS interno FROM programacion_sigh_especialidad m JOIN especialidades e ON e.id_especialidad=m.especialidad_id AND e.clinica_id=m.clinica_id WHERE m.clinica_id=? AND e.estado=1 AND e.deleted_at IS NULL', [$this->clinicaId]);
        $result['mapMedico'] = $this->rows("SELECT m.id_medico_sigh AS externo, m.profesional_id AS interno FROM programacion_sigh_medico m JOIN profesionales_salud p ON p.id_profesional=m.profesional_id AND p.clinica_id=m.clinica_id JOIN empleados e ON e.id_empleado=p.empleado_id AND e.clinica_id=p.clinica_id WHERE m.clinica_id=? AND p.estado=1 AND e.estado='ACTIVO' AND e.deleted_at IS NULL", [$this->clinicaId]);
        $activos = array_fill_keys(array_column($result['medicos'], 'id'), true);
        $result['mapMedico'] = array_values(array_filter($result['mapMedico'], static fn($r) => isset($activos[$r['interno']])));
        $medMap = array_column($result['mapMedico'], 'interno', 'externo');
        $espMap = array_column($result['mapEspecialidad'], 'interno', 'externo');
        $pairs = [];
        foreach ($result['rel'] as $r) $pairs[$r['profesional_id'].':'.$r['especialidad_id']] = true;
        $result['relExternas'] = array_values(array_filter($result['relExternas'], static function($r) use ($medMap,$espMap,$pairs) {
            $p=$medMap[$r['id_medico']]??null; $e=$espMap[$r['id_especialidad']]??null;
            return $p && $e && isset($pairs[$p.':'.$e]);
        }));
        $valid = array_fill_keys(array_column($result['relExternas'],'id_medico'),true);
        $result['externos'] = array_values(array_filter($result['externos'], static fn($r)=>isset($valid[$r['id']])));
        return $result;
    }

    /** Return local ID sets; empty sets deliberately match nothing, null means no filter. */
    public static function resolver(array $c, int $dep, int $esp, int $med): array
    {
        $ids = static fn(array $items): array => array_map('intval', array_column($items, 'id'));
        if (!$dep) {
            $especialidades = $esp ? (in_array($esp, $ids($c['internas']), true) ? [$esp] : []) : null;
            $medicos = $med ? (in_array($med, $ids($c['medicos']), true) ? [$med] : []) : null;
            if ($esp && $med) {
                $ok = false;
                foreach ($c['rel'] as $r) if ((int)$r['especialidad_id'] === $esp && (int)$r['profesional_id'] === $med) $ok = true;
                if (!$ok) $medicos = [];
            }
            return [$especialidades, $medicos];
        }
        if ($med && !$esp) return [[], []];
        $externalSpecs = array_values(array_filter($c['externas'], static fn($r)=> (int)$r['id_departamento']===$dep && (!$esp || (int)$r['id']===$esp)));
        $externalIds = $ids($externalSpecs);
        $especialidades = [];
        foreach ($c['mapEspecialidad'] as $r) if (in_array((int)$r['externo'], $externalIds, true)) $especialidades[] = (int)$r['interno'];
        $medicos = null;
        if ($med) {
            $medicos = [];
            // The doctor selector always sends the internal professional ID.
            // SIGH is used only to resolve the department/specialty equivalence.
            if (in_array($med, $ids($c['medicos']), true)) {
                foreach ($c['rel'] as $link) {
                    if ((int)$link['profesional_id'] === $med && in_array((int)$link['especialidad_id'], $especialidades, true)) {
                        $medicos[] = $med;
                        break;
                    }
                }
            }
        }
        return [array_values(array_unique($especialidades)), $medicos === null ? null : array_values(array_unique($medicos))];
    }

    /** Must be called inside the transaction before any agenda reads or writes. */
    public function bloquearClinica(): void
    {
        $stmt = $this->db->prepare('SELECT id_clinica FROM clinicas WHERE id_clinica=? FOR UPDATE');
        $stmt->execute([$this->clinicaId]);
        if (!$stmt->fetchColumn()) throw new RuntimeException('Clínica no válida.');
    }

    public function validarCruces(int $sedeId, int $id, int $profesionalId, int $consultorioId, string $fecha, string $inicio, string $fin): void
    {
        // Preserve the original per-clinic/per-branch conflict policy.
        $base = 'SELECT 1 FROM programacion_medica WHERE clinica_id=? AND sede_id=? AND fecha=? AND estado_id<>4 AND id_programacion<>? AND hora_inicio<? AND hora_fin>?';
        $params = [$this->clinicaId,$sedeId,$fecha,$id,$fin,$inicio];
        $stmt = $this->db->prepare($base.' AND profesional_id=? LIMIT 1');
        $stmt->execute([...$params,$profesionalId]);
        if ($stmt->fetchColumn()) throw new RuntimeException('El profesional ya tiene una programación que se cruza con este horario: '.$fecha.'. No se guardaron cambios.');
        if ($consultorioId > 0) {
            $stmt = $this->db->prepare($base.' AND consultorio_id=? LIMIT 1');
            $stmt->execute([...$params,$consultorioId]);
            if ($stmt->fetchColumn()) throw new RuntimeException('El consultorio ya está ocupado en ese intervalo: '.$fecha.'. No se guardaron cambios.');
        }
    }

    public static function agregarFiltro(string &$where, array &$params, string $column, string $prefix, ?array $ids): void
    {
        if ($ids === null) return;
        if (!$ids) { $where .= ' AND 1=0'; return; }
        $markers = [];
        foreach ($ids as $i=>$id) { $key = ':'.$prefix.$i; $markers[]=$key; $params[$key]=$id; }
        $where .= ' AND '.$column.' IN ('.implode(',', $markers).')';
    }
}
