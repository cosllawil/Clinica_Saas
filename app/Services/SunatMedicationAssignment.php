<?php
declare(strict_types=1);

/** Conservative exact-name suggestions, never fuzzy assignments. */
final class SunatMedicationAssignment
{
    public function __construct(private PDO $db, private int $clinic, private string $module = 'medicamentos', private int $sede = 0) {}

    private function config(): array
    {
        return match ($this->module) {
            'medicamentos' => ['medicamentos', 'med_CodMed', 'med_Nombre', 'med_Concen', 'id_medicamento', ' AND deleted_at IS NULL', '51'],
            'insumos' => ['insumos', 'ins_CodIns', 'ins_Nombre', 'ins_Concen', 'id_insumo', '', '42'],
            'procedimientos' => ['procedimientos', 'codigo', 'nombre', null, 'id_procedimiento', '', '85'],
            'especialidades' => ['especialidades', 'codigo', 'nombre', null, 'id_especialidad', ' AND deleted_at IS NULL AND estado=1', '85'],
            'servicios' => ['servicios', 'codigo', 'nombre', null, 'id_servicio', " AND deleted_at IS NULL AND estado=1 AND tipo IN ('CONSULTA_EXTERNA','EMERGENCIA','HOSPITALIZACION','OTRO') AND sede_id=?", '85'],
            default => throw new InvalidArgumentException('Catálogo inválido.'),
        };
    }

    private function scopeParams(): array
    {
        if ($this->module !== 'servicios') return [];
        if ($this->sede <= 0) throw new InvalidArgumentException('Selecciona una sede activa.');
        return [$this->sede];
    }

    private function matchKey(string $name): string
    {
        if ($this->module === 'medicamentos') return self::normalize($name);
        return trim(preg_replace('/\s+/u', ' ', strtr(mb_strtolower($name, 'UTF-8'), ['á'=>'a','é'=>'e','í'=>'i','ó'=>'o','ú'=>'u','ü'=>'u'])));
    }

    /** Authorization for preview and mutation; independent of button visibility. */
    public static function canManage(array $session): bool
    {
        $user = (int)($session['usuario_id'] ?? 0);
        $clinic = (int)($session['clinica_id'] ?? 0);
        if ($user <= 0 || $clinic <= 0 || ($session['tipo_usuario'] ?? '') === 'SUPERADMIN') return false;
        $db = Database::connection();
        // Reuse the same administrative role check used by the existing dashboard.
        require_once __DIR__.'/CajaAdministracionService.php';
        if (CajaAdministracionService::isAdmin($db, $clinic, $user)) return true;
        // Resolve ownership from the database instead of relying on a stale session flag.
        $q = $db->prepare("SELECT 1 FROM usuarios_clinicas uc JOIN usuarios u ON u.id_usuario=uc.usuario_id WHERE uc.usuario_id=? AND uc.clinica_id=? AND uc.estado='ACTIVO' AND uc.es_propietario=1 AND u.estado='ACTIVO' AND u.deleted_at IS NULL AND u.tipo_usuario<>'SUPERADMIN' LIMIT 1");
        $q->execute([$user, $clinic]);
        return (bool)$q->fetchColumn();
    }


    public static function normalize(string $name): string
    {
        $name = mb_strtolower(trim($name), 'UTF-8');
        $name = strtr($name, ['á'=>'a','é'=>'e','í'=>'i','ó'=>'o','ú'=>'u','ü'=>'u']);
        // Strip only trailing strength/form, never additional active ingredients.
        $name = preg_replace('/\s*\((?:tab|tableta|jbe|jarabe|cap|capsula|solucion)\)\s*$/u', '', $name);
        $name = preg_replace('/\s+\d+(?:[.,]\d+)?\s*(?:mg|mcg|ug|g|ml|ui|%)\s*(?:\/\s*\d*\s*(?:ml|mg|g))?\s*(?:tab|tableta|jbe|jarabe|cap|capsula|solucion)?\s*$/u', '', $name);
        // Preserve all active ingredients and salts; normalize equivalent spelling only.
        $name = preg_replace('/\s*\(como (sulfato|clorhidrato|fosfato|acetato|citrato|maleato|tartrato)\)/u', ' $1', $name);
        $name = preg_replace('/\s*\+\s*/u', ' + ', $name);
        $name = trim(preg_replace('/\s+/u', ' ', $name));
        return $name === 'paracetamol' ? 'acetaminofen' : $name;
    }

    private function index(): array
    {
        $index = [];
        $segment = $this->config()[6];
        $rows = $this->db->prepare("SELECT codigo, descripcion FROM sunat_productos WHERE LEFT(codigo,2)=? AND RIGHT(codigo,2)<>'00' AND SUBSTRING(codigo,5,2)<>'00'");
        $rows->execute([$segment]);
        foreach ($rows as $row) {
            $key = $this->matchKey($row['descripcion']);
            if ($key === '') continue;
            if (array_key_exists($key, $index)) $index[$key] = null;
            else $index[$key] = $row;
        }
        if (!$index) throw new InvalidArgumentException('Importa primero el catálogo SUNAT correspondiente.');
        return $index;
    }

    public function preview(): array
    {
        $index = $this->index();
        [$table,$code,$name,$strength,$id,$scope] = $this->config();
        // Use the primary key: legacy records may lack a unique UUID.
        $strength = $strength ?? "NULL";
        $q = $this->db->prepare("SELECT $id AS record_id,$code AS internal_code,$name AS item_name,$strength AS strength,codigo_sunat FROM $table WHERE clinica_id=?$scope ORDER BY $name,$id");
        $q->execute([$this->clinic,...$this->scopeParams()]);
        $rows = []; $assigned = 0; $matches = 0;
        foreach ($q as $row) {
            if ($row['codigo_sunat'] !== null && $row['codigo_sunat'] !== '') { $assigned++; continue; }
            $match = $index[$this->matchKey($row['item_name'])] ?? null;
            if ($match) $matches++;
            $rows[] = ['record_key'=>'id:'.$row['record_id'],'internal'=>$row['internal_code'],'name'=>$row['item_name'],'strength'=>$row['strength'],'code'=>$match['codigo']??null,'description'=>$match['descripcion']??null];
        }
        return ['rows'=>$rows,'total'=>count($rows)+$assigned,'assigned'=>$assigned,'matches'=>$matches,'pending'=>count($rows)-$matches];
    }

    public function apply(array $selected, array $manual = []): int
    {
        if ((!$selected && !$manual) || count($selected)+count($manual)>20000 || array_intersect_key($selected,$manual)) throw new InvalidArgumentException('Selecciona entre 1 y 20 000 registros sin duplicarlos.');
        $assignments = $selected + $manual;
        $index = $this->index();
        [$table,,$name,,$id,$scope] = $this->config();
        $find = $this->db->prepare("SELECT $name AS item_name,codigo_sunat FROM $table WHERE $id=? AND clinica_id=?$scope FOR UPDATE");
        $update = $this->db->prepare("UPDATE $table SET codigo_sunat=? WHERE $id=? AND clinica_id=?$scope AND (codigo_sunat IS NULL OR codigo_sunat='')");
        $catalog = new SunatProductCatalog($this->db);
        $count=0;
        $this->db->beginTransaction();
        try {
            ksort($assignments);
            foreach ($assignments as $key=>$code) {
                if (!is_string($key) || !preg_match('/^id:([1-9][0-9]{0,19})$/D',$key,$parts) || !is_string($code) || !preg_match('/^[0-9]{8}$/D',$code)) throw new InvalidArgumentException('Selección inválida. Actualiza el listado.');
                $recordId = $parts[1];
                $find->execute([$recordId,$this->clinic,...$this->scopeParams()]); $row=$find->fetch(PDO::FETCH_ASSOC);
                if (!$row || ($row['codigo_sunat'] !== null && $row['codigo_sunat'] !== '')) continue;
                $match=$index[$this->matchKey($row['item_name'])]??null;
                if (array_key_exists($key,$manual)) {
                    if ($match) throw new InvalidArgumentException('El registro tiene una coincidencia automática. Actualiza el listado antes de continuar.');
                } elseif (!$match || $match['codigo']!==$code) {
                    throw new InvalidArgumentException('Las coincidencias cambiaron. Vuelve a analizar el catálogo.');
                }
                $update->execute([$catalog->validate($code),$recordId,$this->clinic,...$this->scopeParams()]); $count += $update->rowCount();
            }
            $this->db->commit(); return $count;
        } catch (Throwable $e) { $this->db->rollBack(); throw $e; }
    }
}
