<?php

declare(strict_types=1);

require_once __DIR__ . '/../Core/BaseController.php';

final class RecetasMedicasController extends BaseController
{
    private PDO $db;
    private int $clinicaId;
    private int $sedeId;

    public function __construct(string $permissionCode = 'VER_RECETAS_MEDICAS')
    {
        if (session_status() !== PHP_SESSION_ACTIVE) session_start();
        if (empty($_SESSION['usuario_id']) || empty($_SESSION['clinica_id'])) {
            AccessResponse::deny(401, 'Inicie sesión para continuar.', 'login');
        }
        $this->clinicaId = (int) $_SESSION['clinica_id'];
        $this->sedeId = (int) ($_SESSION['sede_id'] ?? 0);
        if ($this->sedeId <= 0) { AccessResponse::deny(403, 'Seleccione una sede.', 'sede'); }
        $this->db = Database::connection();
        $role = (string)($_SESSION['tipo_usuario'] ?? '');
        if (!in_array($role, ['SUPERADMIN', 'TENANT', 'ADMIN_CLINICA'], true)) {
            $permission = $this->db->prepare("SELECT 1 FROM usuario_rol ur JOIN rol_permiso rp ON rp.rol_id=ur.rol_id JOIN permisos pm ON pm.id_permiso=rp.permiso_id WHERE ur.usuario_id=? AND pm.codigo=? AND pm.estado=1 AND (ur.clinica_id=? OR ur.clinica_id IS NULL) LIMIT 1");
            $permission->execute([(int)$_SESSION['usuario_id'],$permissionCode,$this->clinicaId]);
            if (!$permission->fetchColumn() && !($permissionCode === 'VER_RECETAS_PENDIENTES' && $this->isClinicAdmin())) { AccessResponse::deny(403, 'No tiene permiso para visualizar recetas médicas.'); }
        }
    }

    private function isClinicAdmin(): bool
    {
        $q=$this->db->prepare("SELECT 1 FROM usuario_rol ur JOIN roles r ON r.id_rol=ur.rol_id WHERE ur.usuario_id=? AND (ur.clinica_id=? OR ur.clinica_id IS NULL) AND r.codigo='ADMIN_CLINICA' AND r.estado=1 LIMIT 1");
        $q->execute([(int)$_SESSION['usuario_id'],$this->clinicaId]);return (bool)$q->fetchColumn();
    }

    private function baseQuery(): string
    {
        return " FROM recetas r
          INNER JOIN pacientes p ON p.id_paciente=r.paciente_id AND p.clinica_id=r.clinica_id
          INNER JOIN atenciones a ON a.id_atencion=r.atencion_id AND a.clinica_id=r.clinica_id AND a.sede_id=r.sede_id
          LEFT JOIN profesionales_salud ps ON ps.id_profesional=r.profesional_id AND ps.clinica_id=r.clinica_id
          LEFT JOIN empleados e ON e.id_empleado=ps.empleado_id AND e.clinica_id=r.clinica_id
          LEFT JOIN servicios sv ON sv.id_servicio=a.servicio_id AND sv.clinica_id=r.clinica_id
          WHERE r.clinica_id=:clinica AND r.sede_id=:sede AND r.estado<>'ANULADA' ";
    }

    public function index(): void
    {
        $filters = [];
        foreach (['dni', 'apellido_paterno', 'apellido_materno'] as $key) {
            $value = $_GET[$key] ?? '';
            $filters[$key] = is_string($value) ? trim($value) : '';
        }
        $hasCriteria = implode('', $filters) !== '';
        $search = $hasCriteria && is_string($_GET['search'] ?? '') ? trim($_GET['search'] ?? '') : '';
        $page = max(1, (int)($_GET['page'] ?? 1));
        $args = [':clinica'=>$this->clinicaId, ':sede'=>$this->sedeId];
        $where = $this->baseQuery();
        if ($hasCriteria) {
            foreach (['dni' => 'numero_documento', 'apellido_paterno' => 'apellido_paterno', 'apellido_materno' => 'apellido_materno'] as $key => $column) {
                if ($filters[$key] === '') continue;
                $where .= $key === 'dni' ? " AND p.$column = :$key" : " AND p.$column LIKE :$key";
                $args[':' . $key] = $key === 'dni' ? $filters[$key] : '%' . $filters[$key] . '%';
            }
        }
        if ($search !== '') {
            $where .= " AND (p.nombres LIKE :q1 OR p.apellido_paterno LIKE :q2 OR p.numero_documento LIKE :q3 OR p.historia_clinica LIKE :q4 OR a.numero_atencion LIKE :q5 OR p.apellido_materno LIKE :q6 OR CONCAT_WS(' ',p.nombres,p.apellido_paterno,p.apellido_materno) LIKE :q7)";
            foreach (range(1,7) as $i) $args[':q'.$i] = '%'.$search.'%';
        }
        $total=0; $pages=1; $recetas=[];
        if ($hasCriteria) {
        $count=$this->db->prepare('SELECT COUNT(*)'.$where);
        $count->execute($args); $total=(int)$count->fetchColumn();
        $pages=max(1,(int)ceil($total/10)); $page=min($page,$pages);
        $stmt=$this->db->prepare("SELECT r.id_receta,r.fecha,r.estado,p.historia_clinica,p.numero_documento,CONCAT_WS(' ',p.nombres,p.apellido_paterno,p.apellido_materno) AS paciente,CONCAT_WS(' ',e.nombres,e.apellido_paterno,e.apellido_materno) AS medico,a.numero_atencion,(SELECT COUNT(*) FROM receta_detalle rd WHERE rd.receta_id=r.id_receta AND rd.clinica_id=r.clinica_id) AS items".$where." ORDER BY r.fecha DESC,r.id_receta DESC LIMIT 10 OFFSET ".(($page-1)*10));
        $stmt->execute($args); $recetas=$stmt->fetchAll(PDO::FETCH_ASSOC);
        } else { $page=1; }
        $activeView='recetas_medicas'; $hideWelcomeBanner=true;
        $this->renderDashboard(get_defined_vars());
    }

    public function ticket(): void
    {
        $id=filter_input(INPUT_GET,'id',FILTER_VALIDATE_INT);
        $uuid=trim((string)($_GET['atencion'] ?? ''));
        if (!$id && preg_match('/^[a-f0-9-]{36}$/i',$uuid)) {
            $byAttention=$this->db->prepare("SELECT r.id_receta FROM recetas r INNER JOIN atenciones a ON a.id_atencion=r.atencion_id AND a.clinica_id=r.clinica_id AND a.sede_id=r.sede_id WHERE r.clinica_id=? AND r.sede_id=? AND a.uuid=? AND r.estado<>'ANULADA' ORDER BY r.id_receta DESC LIMIT 1");
            $byAttention->execute([$this->clinicaId,$this->sedeId,$uuid]);
            $id=(int)$byAttention->fetchColumn();
        }
        if (!$id || $id<=0) { http_response_code(400); exit('Receta inválida.'); }
        $sql="SELECT r.*,p.historia_clinica,p.numero_documento,CONCAT_WS(' ',p.nombres,p.apellido_paterno,p.apellido_materno) AS paciente,CONCAT_WS(' ',e.nombres,e.apellido_paterno,e.apellido_materno) AS medico,ps.numero_colegiatura,sv.nombre AS servicio,a.numero_atencion,c.nombre_comercial AS clinica,c.direccion AS clinica_direccion,c.correo AS clinica_correo,c.telefono AS clinica_telefono,s.direccion AS sede_direccion,s.telefono AS sede_telefono,s.correo AS sede_correo".$this->baseQuery()." AND r.id_receta=:id LIMIT 1";
        // La cabecera incorpora datos institucionales sin depender de otra tabla de configuración.
        $sql=str_replace(' FROM recetas r',' FROM recetas r INNER JOIN clinicas c ON c.id_clinica=r.clinica_id INNER JOIN sedes s ON s.id_sede=r.sede_id AND s.clinica_id=r.clinica_id',$sql);
        $stmt=$this->db->prepare($sql);
        $stmt->execute([':clinica'=>$this->clinicaId,':sede'=>$this->sedeId,':id'=>$id]);
        $receta=$stmt->fetch(PDO::FETCH_ASSOC);
        if (!$receta) { AccessResponse::deny(404, 'No se encontró la receta.'); }
        $detalle=$this->db->prepare('SELECT rd.cantidad,rd.dosis,rd.frecuencia,rd.via_administracion,rd.duracion,rd.indicaciones,m.med_Nombre,m.med_Concen,m.med_FormaFarmaceutica FROM receta_detalle rd INNER JOIN medicamentos m ON m.id_medicamento=rd.medicamento_id AND m.clinica_id=rd.clinica_id WHERE rd.clinica_id=? AND rd.receta_id=? ORDER BY rd.id_receta_detalle');
        $detalle->execute([$this->clinicaId,$id]); $medicamentos=$detalle->fetchAll(PDO::FETCH_ASSOC);
        header('Content-Type: text/html; charset=UTF-8');
        header('Cache-Control: private, no-store');
        header('X-Content-Type-Options: nosniff');
        $requestedFormat=(string)($_GET['formato'] ?? 'ticket');
        $formato=in_array($requestedFormat,['a4','a5'],true)?'a5':'ticket';
        if (in_array($formato,['a4','a5'],true)) {
            require_once __DIR__.'/../Services/PrintBrandService.php';
            $marcaReceta=PrintBrandService::forClinic($this->db,$this->clinicaId);
        }
        if (($_GET['pdf'] ?? '') === '1') {
            require_once __DIR__.'/../Services/RecipePdfService.php';
            ob_start();
            try { require __DIR__.'/../Views/dashboard/receta_ticket.php'; $html=(string)ob_get_contents(); }
            finally { ob_end_clean(); }
            RecipePdfService::respond($html,$formato);
            return;
        }
        require __DIR__.'/../Views/dashboard/receta_ticket.php';
    }
}
