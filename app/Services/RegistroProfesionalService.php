<?php
declare(strict_types=1);
require_once __DIR__.'/../Repositories/MedicoRepository.php';
require_once __DIR__.'/PlanLimitsService.php';

/** Shared writes; the caller owns the transaction. Never infer a SIGH ID from a name. */
final class RegistroProfesionalService
{
    public function __construct(private PDO $db) {}
    public function rows(string $sql, array $params=[]): array {
        $s=$this->db->prepare($sql); $s->execute($params); return $s->fetchAll(PDO::FETCH_ASSOC);
    }
    public function exec(string $sql, array $params=[]): void {
        $s=$this->db->prepare($sql); $s->execute($params);
    }
    public function lock(int $clinic, int $sede): void {
        if (!$this->db->inTransaction()) throw new LogicException('Se requiere una transacción.');
        if (!$this->rows('SELECT id_clinica FROM clinicas WHERE id_clinica=? AND deleted_at IS NULL FOR UPDATE',[$clinic]) || !$this->rows('SELECT id_sede FROM sedes WHERE id_sede=? AND clinica_id=? AND estado=1 AND deleted_at IS NULL',[$sede,$clinic])) throw new RuntimeException('Clínica o sede no válida.');
    }
    /** Códigos de cargos existentes, no IDs fijos de una clínica. */
    public static function tiposPorCargo(string $codigo): array
    {
        return match (strtoupper(trim($codigo))) {
            'MEDICO' => ['Médico', 'Psiquiatra'],
            'ENFERM' => ['Enfermero(a)'],
            'TECENF' => ['Técnico(a) en Enfermería'],
            'OBST' => ['Obstetra'],
            'PSIC' => ['Psicólogo(a)'],
            'ODONT' => ['Odontólogo'],
            'LAB' => ['Tecnólogo Médico'],
            default => [],
        };
    }

    public function empleadoParaPerfil(int $clinic, int $sede, string $dni, string $tipo): int
    {
        if (!$this->db->inTransaction()) throw new LogicException('Se requiere una transacción.');
        $rows = $this->rows("SELECT e.id_empleado, e.sede_id, e.estado, e.tipo_documento, c.codigo AS cargo_codigo
            FROM empleados e
            LEFT JOIN cargos c ON c.id_cargo=e.cargo_id AND c.clinica_id=e.clinica_id AND c.estado=1
            WHERE e.clinica_id=? AND e.numero_documento=? AND e.deleted_at IS NULL FOR UPDATE", [$clinic,$dni]);
        if (count($rows)!==1) throw new RuntimeException('Registra primero al empleado desde Empleados, asignando su Área y Cargo.');
        $e=$rows[0];
        if ((int)$e['sede_id']!==$sede || $e['estado']!=='ACTIVO' || $e['tipo_documento']!=='DNI') throw new RuntimeException('El empleado debe tener DNI y estar activo en esta sede.');
        $permitidos=self::tiposPorCargo((string)($e['cargo_codigo']??''));
        if (!$permitidos) throw new RuntimeException('El cargo asignado al empleado no está habilitado para el registro profesional. Revisa su Cargo en Empleados.');
        if (!in_array($tipo,$permitidos,true)) throw new RuntimeException('El tipo profesional no coincide con el Cargo registrado en Empleados.');
        $id=(int)$e['id_empleado'];
        if ($this->rows('SELECT 1 FROM profesionales_salud WHERE clinica_id=? AND empleado_id=?',[$clinic,$id])) throw new RuntimeException('El empleado ya tiene un perfil profesional. Edítalo desde Médicos.');
        return $id;
    }

    public function profile(int $clinic,int $sede,int $employee,array $data,array $specialties,bool $reuse=false): int {
        $this->lock($clinic,$sede);
        $emp=$this->rows('SELECT * FROM empleados WHERE id_empleado=? AND clinica_id=? AND sede_id=? AND deleted_at IS NULL FOR UPDATE',[$employee,$clinic,$sede]);
        if (count($emp)!==1 || $emp[0]['estado']!=='ACTIVO') throw new RuntimeException('El empleado debe estar activo en esta sede.');
        $type=trim((string)($data['tipo_profesional']??'')); $college=trim((string)($data['colegio_profesional']??'')); $number=trim((string)($data['numero_colegiatura']??''));
        if (!$this->rows('SELECT 1 FROM tipos_profesional WHERE nombre=? AND estado=1',[$type]) || $college==='' || $number==='' || preg_match('/^0+$/D',$number) || strlen($college)>50 || strlen($number)>30) throw new RuntimeException('Verifica el tipo profesional, colegio y colegiatura.');
        $specialties=array_values(array_unique(array_map('intval',$specialties)));
        if (!$specialties) throw new RuntimeException('Selecciona al menos una especialidad.');
        foreach($specialties as $id) if (!$this->rows('SELECT 1 FROM especialidades WHERE id_especialidad=? AND clinica_id=? AND estado=1 AND deleted_at IS NULL',[$id,$clinic])) throw new RuntimeException('Especialidad no válida para esta clínica.');
        $existing=$this->rows('SELECT * FROM profesionales_salud WHERE clinica_id=? AND empleado_id=? FOR UPDATE',[$clinic,$employee]);
        if ($existing) {
            if (!$reuse || count($existing)!==1) throw new RuntimeException('El empleado ya tiene un perfil profesional. Utiliza el módulo Médicos para editarlo.');
            $p=$existing[0];
            if ((int)$p['estado']!==1 || strcasecmp(trim($p['tipo_profesional']),$type)!==0 || strcasecmp(trim((string)$p['colegio_profesional']),$college)!==0 || ltrim(trim($p['numero_colegiatura']),'0')!==ltrim($number,'0')) throw new RuntimeException('Perfil existente con estado o credenciales diferentes; revisar manualmente.');
            $id=(int)$p['id_profesional'];
        } else {
            if (!PlanLimitsService::canAddProfesional($clinic)) throw new RuntimeException('Límite de profesionales del plan alcanzado.');
            if ($this->rows("SELECT 1 FROM profesionales_salud WHERE clinica_id=? AND colegio_profesional=? AND TRIM(LEADING '0' FROM TRIM(numero_colegiatura))=TRIM(LEADING '0' FROM ?) LIMIT 1",[$clinic,$college,$number])) throw new RuntimeException('La colegiatura ya está registrada.');
            $id=(new MedicoRepository($this->db))->create(array_merge($data,['clinica_id'=>$clinic,'empleado_id'=>$employee,'tipo_profesional'=>$type,'colegio_profesional'=>$college,'numero_colegiatura'=>$number,'estado'=>1]));
        }
        foreach($specialties as $esp) {
            if (!$this->rows('SELECT 1 FROM profesional_especialidad WHERE profesional_id=? AND especialidad_id=? AND clinica_id=?',[$id,$esp,$clinic])) $this->exec('INSERT INTO profesional_especialidad (clinica_id,profesional_id,especialidad_id) VALUES (?,?,?)',[$clinic,$id,$esp]);
        }
        return $id;
    }
}
