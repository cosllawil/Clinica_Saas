<?php

declare(strict_types=1);

require_once __DIR__ . '/ConsultaExternaBaseController.php';

final class ImpresionClinicaController extends ConsultaExternaBaseController
{
    public function ticketAtencion(): void
    {
        $this->requireAuthenticated(false);
        header('Cache-Control: private, no-store');
        header('Referrer-Policy: no-referrer');
        header('X-Content-Type-Options: nosniff');
        header('Content-Type: text/html; charset=UTF-8');
        $clinic = $this->clinicId(); $branch = $this->branchId();
        $user = (int) ($_SESSION['usuario_id'] ?? 0);
        $uuid = (string) ($_GET['uuid'] ?? '');
        $kind = (string) ($_GET['tipo'] ?? '');
        $formato = (string) ($_GET['formato'] ?? 'ticket');
        if (!in_array($formato, ['ticket','a4','a5'], true)) {
            http_response_code(400); exit('Formato de impresión inválido.');
        }
        if ($formato==='a4') $formato='a5';
        if (!preg_match('/^[a-f0-9-]{36}$/iD', $uuid) || !in_array($kind, ['receta','orden','insumos','interconsulta','hospitalizacion'], true)) {
            http_response_code(400); exit('Solicitud inválida.');
        }
        $q = $this->db->prepare("SELECT a.*, a.fecha_ingreso AS fecha, p.historia_clinica,p.numero_documento,
            ps.firma_digital_path AS receta_firma_path, e.sexo AS receta_medico_sexo, ps.numero_colegiatura AS receta_medico_colegiatura,
            CONCAT_WS(' ',p.nombres,p.apellido_paterno,p.apellido_materno) AS paciente,
            CONCAT_WS(' ',e.nombres,e.apellido_paterno,e.apellido_materno) AS medico,
            sv.nombre AS servicio,c.nombre_comercial AS clinica,c.direccion AS clinica_direccion,
            c.correo AS clinica_correo,c.telefono AS clinica_telefono,s.direccion AS sede_direccion,
            s.telefono AS sede_telefono,s.correo AS sede_correo
            FROM atenciones a JOIN pacientes p ON p.id_paciente=a.paciente_id AND p.clinica_id=a.clinica_id
            JOIN clinicas c ON c.id_clinica=a.clinica_id JOIN sedes s ON s.id_sede=a.sede_id AND s.clinica_id=a.clinica_id
            LEFT JOIN profesionales_salud ps ON ps.id_profesional=a.profesional_id AND ps.clinica_id=a.clinica_id
            LEFT JOIN empleados e ON e.id_empleado=ps.empleado_id AND e.clinica_id=a.clinica_id
            LEFT JOIN servicios sv ON sv.id_servicio=a.servicio_id AND sv.clinica_id=a.clinica_id
            WHERE a.uuid=? AND a.clinica_id=? AND a.sede_id=? AND a.tipo_atencion='CONSULTA_EXTERNA' LIMIT 1");
        $q->execute([$uuid,$clinic,$branch]); $header=$q->fetch(PDO::FETCH_ASSOC);
        if (!$header) { AccessResponse::deny(404, 'Atención no encontrada.'); }
        $clinical=new AtencionEspecializadaService($this->db);
        $roles=$clinical->access($clinic,$branch,$user);
        if (!$roles || (!$clinical->professional($clinic,$branch,$user,(int)$header['profesional_id']) && !in_array('ADMIN_CLINICA',$roles,true))) {
            AccessResponse::deny(403, 'Acceso restringido.');
        }
        $attention=(int)$header['id_atencion'];
        if ($kind==='receta') {
            $q=$this->db->prepare("SELECT r.id_receta,r.fecha,r.estado,r.profesional_id AS receta_profesional_id, ps.firma_digital_path AS receta_firma_path, e.sexo AS receta_medico_sexo, ps.numero_colegiatura AS receta_medico_colegiatura, CONCAT_WS(' ',e.nombres,e.apellido_paterno,e.apellido_materno) AS medico
                FROM recetas r LEFT JOIN profesionales_salud ps ON ps.id_profesional=r.profesional_id AND ps.clinica_id=r.clinica_id
                LEFT JOIN empleados e ON e.id_empleado=ps.empleado_id AND e.clinica_id=r.clinica_id
                WHERE r.atencion_id=? AND r.clinica_id=? AND r.sede_id=? AND r.paciente_id=? AND r.estado<>'ANULADA' ORDER BY r.id_receta DESC LIMIT 1");
            $q->execute([$attention,$clinic,$branch,$header['paciente_id']]); $recipe=$q->fetch(PDO::FETCH_ASSOC);
            if (!$recipe) { AccessResponse::deny(404, 'No hay receta guardada.'); }
            $receta=array_replace($header,$recipe);
            $q=$this->db->prepare('SELECT rd.cantidad,rd.dosis,rd.frecuencia,rd.via_administracion,rd.duracion,rd.indicaciones,m.med_Nombre,m.med_Concen,m.med_FormaFarmaceutica FROM receta_detalle rd JOIN medicamentos m ON m.id_medicamento=rd.medicamento_id AND m.clinica_id=rd.clinica_id WHERE rd.clinica_id=? AND rd.receta_id=? ORDER BY rd.id_receta_detalle');
            $q->execute([$clinic,$recipe['id_receta']]); $medicamentos=$q->fetchAll(PDO::FETCH_ASSOC);
            if (!$medicamentos) { AccessResponse::deny(404, 'No hay medicamentos guardados.'); }

        } else {
            $receta=$header;
            if ($kind==='orden') {
                $q=$this->db->prepare('SELECT ap.cantidad,ap.observacion,pr.codigo,pr.nombre FROM atencion_procedimiento ap JOIN procedimientos pr ON pr.id_procedimiento=ap.procedimiento_id AND pr.clinica_id=ap.clinica_id WHERE ap.clinica_id=? AND ap.atencion_id=? ORDER BY ap.id_atencion_procedimiento');
                $q->execute([$clinic,$attention]); $ticketRows=$q->fetchAll(PDO::FETCH_ASSOC);
            } elseif ($kind==='hospitalizacion') {
                require_once __DIR__.'/../Services/HospitalizacionOrdenService.php';
                $order=(new HospitalizacionOrdenService($this->db))->load($clinic,$branch,$attention);
                $ticketRows=$order?[$order]:[];
                if ($order) {
                    $q=$this->db->prepare("SELECT ci.codigo_cita AS cuenta, f.nombre AS seguro, CONCAT_WS(' ',u.nombres,u.apellidos) AS usuario_registro, CONCAT_WS(' ',em.nombres,em.apellido_paterno,em.apellido_materno) AS medico_orden, em.sexo AS sexo_orden, ps.numero_colegiatura AS colegiatura_orden
                        FROM atenciones a
                        LEFT JOIN citas ci ON ci.id_cita=a.cita_id AND ci.clinica_id=a.clinica_id AND ci.sede_id=a.sede_id AND ci.paciente_id=a.paciente_id
                        LEFT JOIN financiadores f ON f.id_financiador=COALESCE(a.financiador_id,ci.financiador_id) AND f.clinica_id=a.clinica_id
                        LEFT JOIN usuarios u ON u.id_usuario=? AND u.clinica_id=a.clinica_id
                        LEFT JOIN profesionales_salud ps ON ps.id_profesional=? AND ps.clinica_id=a.clinica_id
                        LEFT JOIN empleados em ON em.id_empleado=ps.empleado_id AND em.clinica_id=a.clinica_id
                        WHERE a.id_atencion=? AND a.clinica_id=? AND a.sede_id=?");
                    $q->execute([(int)$order['usuario_id'],(int)$order['profesional_id'],$attention,$clinic,$branch]);
                    $extra=$q->fetch(PDO::FETCH_ASSOC)?:[];
                    $hospitalPrint=array_merge($order,$extra);
                    $receta['medico']=trim((string)($extra['medico_orden']??'')) ?: 'No registrado';
                    $receta['receta_medico_sexo']=$extra['sexo_orden']??'';
                    $receta['receta_medico_colegiatura']=$extra['colegiatura_orden']??'';
                }
            } elseif ($kind==='interconsulta') {
                $q=$this->db->prepare("SELECT i.id_interconsulta,i.fecha_solicitud,i.motivo,i.resumen_clinico,i.estado,e.nombre AS especialidad_nombre,p.nombre AS prioridad_nombre,i.medico_solicitante_id,ps.numero_colegiatura AS solicitante_colegiatura,em.sexo AS solicitante_sexo,CONCAT_WS(' ',em.nombres,em.apellido_paterno,em.apellido_materno) AS solicitante FROM interconsultas i JOIN especialidades e ON e.id_especialidad=i.especialidad_solicitada_id AND e.clinica_id=i.clinica_id LEFT JOIN prioridades_atencion p ON p.id_prioridad=i.prioridad_id LEFT JOIN profesionales_salud ps ON ps.id_profesional=i.medico_solicitante_id AND ps.clinica_id=i.clinica_id LEFT JOIN empleados em ON em.id_empleado=ps.empleado_id AND em.clinica_id=i.clinica_id WHERE i.clinica_id=? AND i.atencion_id=? AND i.estado<>'CANCELADA' ORDER BY i.id_interconsulta");
                $q->execute([$clinic,$attention]); $ticketRows=$q->fetchAll(PDO::FETCH_ASSOC);
                $q=$this->db->prepare("SELECT ci.codigo_cita AS cuenta, f.nombre AS seguro FROM atenciones a
                    LEFT JOIN citas ci ON ci.id_cita=a.cita_id AND ci.clinica_id=a.clinica_id AND ci.sede_id=a.sede_id AND ci.paciente_id=a.paciente_id
                    LEFT JOIN financiadores f ON f.id_financiador=COALESCE(a.financiador_id,ci.financiador_id) AND f.clinica_id=a.clinica_id
                    WHERE a.id_atencion=? AND a.clinica_id=? AND a.sede_id=?");
                $q->execute([$attention,$clinic,$branch]); $interPrint=$q->fetch(PDO::FETCH_ASSOC)?:[];
                if ($ticketRows) {
                    $sameDoctor=count(array_unique(array_column($ticketRows,'medico_solicitante_id')))===1;
                    $receta['medico']=$sameDoctor?($ticketRows[0]['solicitante']??''):'';
                    $receta['receta_medico_sexo']=$sameDoctor?($ticketRows[0]['solicitante_sexo']??''):'';
                    $receta['receta_medico_colegiatura']=$sameDoctor?($ticketRows[0]['solicitante_colegiatura']??''):'';
                }
            } else {
                $ticketRows=(new AtencionInsumosService($this->db))->load($clinic,$branch,$attention);
            }
            if (!$ticketRows) { AccessResponse::deny(404, 'No hay registros guardados para imprimir.'); }
        }
        if (in_array($formato,['a4','a5'],true)) {
            // Misma configuración institucional que la ficha de afiliación.
            require_once __DIR__.'/../Services/PrintBrandService.php';
            $marcaReceta=PrintBrandService::forClinic($this->db,(int)$clinic);
            $firmaReceta='';
            $prescriptor=(int)($receta['receta_profesional_id'] ?? $header['profesional_id']);
            if (!in_array($kind,['interconsulta','hospitalizacion'],true) && $prescriptor && $clinical->professional($clinic,$branch,$user,$prescriptor)) {
                $firmaReceta=(string)($receta['receta_firma_path'] ?? '');
            }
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
