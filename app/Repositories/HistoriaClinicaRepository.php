<?php
declare(strict_types=1);

final class HistoriaClinicaRepository
{
    public function __construct(private PDO $db, private int $clinic, private int $branch) {}
    private function rows(string $sql, array $params): array
    {
        $stmt = $this->db->prepare($sql); $stmt->execute($params); return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function patients(string $search, int $page, array $filters = []): array
    {
        $where = 'p.clinica_id=? AND p.sede_id=? AND p.deleted_at IS NULL';
        $args = [$this->clinic,$this->branch];
        $pattern=static fn(string $value): string => '%'.strtr($value,['!'=>'!!','%'=>'!%','_'=>'!_']).'%';
        $hasCriteria=false;
        foreach (['dni'=>'numero_documento','apellido_paterno'=>'apellido_paterno','apellido_materno'=>'apellido_materno'] as $key=>$column) {
            $value=$filters[$key]??'';
            if ($value==='') continue;
            $hasCriteria=true;
            $where .= " AND p.$column LIKE ? ESCAPE '!'";
            $args[]=$pattern($value);
        }
        if (!$hasCriteria) return [[],0,1];
        if ($search !== '') {
            $where .= " AND (p.historia_clinica LIKE ? ESCAPE '!' OR p.numero_documento LIKE ? ESCAPE '!' OR CONCAT_WS(' ',p.nombres,p.apellido_paterno,p.apellido_materno) LIKE ? ESCAPE '!' OR CONCAT_WS(' ',p.apellido_paterno,p.apellido_materno,p.nombres) LIKE ? ESCAPE '!')";
            $args=array_merge($args,array_fill(0,4,$pattern($search)));
        }
        $total = (int)$this->rows("SELECT COUNT(*) AS total FROM pacientes p WHERE $where",$args)[0]['total'];
        $page = max(1,min($page,(int)ceil($total/10))); $offset=($page-1)*10;
        $rows=$this->rows("SELECT p.uuid,p.historia_clinica,p.numero_documento,p.nombres,p.apellido_paterno,p.apellido_materno,p.estado,(SELECT COUNT(*) FROM atenciones a WHERE a.paciente_id=p.id_paciente AND a.clinica_id=p.clinica_id AND a.sede_id=p.sede_id) AS atenciones FROM pacientes p WHERE $where ORDER BY p.apellido_paterno,p.apellido_materno,p.nombres,p.id_paciente LIMIT 10 OFFSET $offset",$args);
        return [$rows,$total,$page];
    }
    public function patient(string $uuid): ?array
    {
        return $this->rows('SELECT id_paciente,uuid,historia_clinica,tipo_documento,foto,numero_documento,nombres,apellido_paterno,apellido_materno,fecha_nacimiento,sexo,grupo_sanguineo,factor_rh,estado FROM pacientes WHERE clinica_id=? AND sede_id=? AND uuid=? AND deleted_at IS NULL',[$this->clinic,$this->branch,$uuid])[0]??null;
    }
    public function sections(int $id, ?int $attentionId = null): array
    {
        $scope='a.clinica_id=? AND a.sede_id=? AND a.paciente_id=?';
        $args=[$this->clinic,$this->branch,$id];
        if ($attentionId !== null) { $scope .= " AND a.id_atencion=?"; $args[]=$attentionId; }
        $definitions=[
          'Atenciones'=>['a.numero_atencion AS `Cuenta`,a.fecha_ingreso AS `Fecha`,s.nombre AS `Servicio`,a.tipo_atencion AS `Tipo`,a.estado AS `Estado`','LEFT JOIN servicios s ON s.id_servicio=a.servicio_id AND s.clinica_id=a.clinica_id','a.fecha_ingreso DESC'],
          'Consultas'=>['a.numero_atencion AS `Cuenta`,t.fecha_consulta AS `Fecha`,t.motivo_consulta AS `Motivo`,t.tiempo_enfermedad AS `Tiempo de enfermedad`,t.enfermedad_actual AS `Enfermedad actual`,t.antecedentes_relevantes AS `Antecedentes`,t.examen_fisico AS `Examen físico`,t.impresion_clinica AS `Impresión clínica`,t.plan_trabajo AS `Plan`,t.indicaciones AS `Indicaciones`','JOIN consultas_medicas t ON t.atencion_id=a.id_atencion AND t.clinica_id=a.clinica_id AND t.sede_id=a.sede_id','t.fecha_consulta DESC'],
          'Signos vitales'=>['a.numero_atencion AS `Cuenta`,t.fecha_registro AS `Fecha`,t.peso AS `Peso`,t.talla AS `Talla`,t.imc AS `IMC`,t.temperatura AS `Temperatura`,CONCAT_WS(\'/\',t.presion_sistolica,t.presion_diastolica) AS `Presión`,t.frecuencia_cardiaca AS `FC`,t.frecuencia_respiratoria AS `FR`,t.saturacion_oxigeno AS `SpO2`,t.glucosa AS `Glucosa`,t.dolor_escala AS `Dolor`,REPLACE(t.gestante,\'_\',\' \') AS `Gestante`,t.gestacion_semanas AS `Semanas de gestación`,t.gestacion_dias AS `Días de gestación`,t.gestacion_fecha_evaluacion AS `Fecha de evaluación obstétrica`,t.fecha_probable_parto AS `Fecha probable de parto (estimada)`','JOIN signos_vitales t ON t.atencion_id=a.id_atencion AND t.clinica_id=a.clinica_id AND t.sede_id=a.sede_id','t.fecha_registro DESC'],
          'Diagnósticos'=>['a.numero_atencion AS `Cuenta`,a.fecha_ingreso AS `Fecha`,d.codigo AS `Código`,d.descripcion AS `Diagnóstico`,t.tipo AS `Tipo`,t.observacion AS `Observación`','JOIN atencion_diagnostico t ON t.atencion_id=a.id_atencion AND t.clinica_id=a.clinica_id LEFT JOIN diagnosticos_cie10 d ON d.id_diagnostico=t.diagnostico_id AND (d.clinica_id=a.clinica_id OR d.clinica_id IS NULL)','a.fecha_ingreso DESC'],
          'Procedimientos'=>['a.numero_atencion AS `Cuenta`,t.fecha AS `Fecha`,d.codigo AS `Código`,d.nombre AS `Procedimiento`,t.cantidad AS `Cantidad`,t.precio AS `Precio`,t.observacion AS `Observación`','JOIN atencion_procedimiento t ON t.atencion_id=a.id_atencion AND t.clinica_id=a.clinica_id LEFT JOIN procedimientos d ON d.id_procedimiento=t.procedimiento_id AND d.clinica_id=a.clinica_id','t.fecha DESC'],
          'Evoluciones'=>['a.numero_atencion AS `Cuenta`,t.fecha AS `Fecha`,t.subjetivo AS `Subjetivo`,t.objetivo AS `Objetivo`,t.evaluacion AS `Evaluación`,t.plan AS `Plan`','JOIN evoluciones_medicas t ON t.atencion_id=a.id_atencion AND t.clinica_id=a.clinica_id','t.fecha DESC'],
          'Laboratorio'=>['a.numero_atencion AS `Cuenta`,r.fecha_resultado AS `Fecha`,p.nombre AS `Parámetro`,COALESCE(r.valor_texto,CAST(r.valor_numerico AS CHAR)) AS `Resultado`,p.unidad AS `Unidad`,r.flag AS `Indicador`,r.fecha_validacion AS `Validado`','JOIN laboratorio_ordenes o ON o.atencion_id=a.id_atencion AND o.clinica_id=a.clinica_id AND o.sede_id=a.sede_id JOIN laboratorio_orden_detalle d ON d.orden_id=o.id_orden AND d.clinica_id=a.clinica_id JOIN laboratorio_resultados r ON r.detalle_id=d.id_detalle AND r.clinica_id=a.clinica_id LEFT JOIN laboratorio_parametros p ON p.id_parametro=r.parametro_id AND p.clinica_id=a.clinica_id','r.fecha_resultado DESC'],
          'Imágenes'=>['a.numero_atencion AS `Cuenta`,o.numero_orden AS `Orden`,o.fecha_orden AS `Fecha`,e.nombre AS `Estudio`,o.prioridad AS `Prioridad`,d.estado AS `Estado`,r.informe AS `Informe`,r.conclusion AS `Conclusión`,IF(r.archivo_url IS NOT NULL,r.id_resultado,NULL) AS `Archivo`','JOIN imagen_ordenes o ON o.atencion_id=a.id_atencion AND o.clinica_id=a.clinica_id AND o.sede_id=a.sede_id JOIN imagen_orden_detalle d ON d.orden_id=o.id_orden AND d.clinica_id=a.clinica_id JOIN estudios_imagenes e ON e.id_estudio=d.estudio_id AND e.clinica_id=d.clinica_id LEFT JOIN imagen_resultados r ON r.detalle_id=d.id_detalle AND r.clinica_id=a.clinica_id','o.fecha_orden DESC'],
          'Interconsultas'=>['a.numero_atencion AS `Cuenta`,t.fecha_solicitud AS `Fecha`,t.motivo AS `Motivo`,t.resumen_clinico AS `Resumen`,t.respuesta AS `Respuesta`,t.fecha_respuesta AS `Fecha respuesta`,CASE WHEN t.estado=\'PENDIENTE\' AND t.medico_responde_id IS NOT NULL THEN \'En Atención\' WHEN t.estado=\'PENDIENTE\' THEN \'Pendiente\' WHEN t.estado=\'RESPONDIDA\' THEN \'Atendida\' WHEN t.estado=\'CANCELADA\' THEN \'Anulada\' ELSE t.estado END AS `Estado`','JOIN interconsultas t ON t.atencion_id=a.id_atencion AND t.clinica_id=a.clinica_id','t.fecha_solicitud DESC'],
        ];
        // El respaldo y el controlador de consulta externa difieren en la FK de receta_detalle.
        $cols=$this->db->query('SHOW COLUMNS FROM receta_detalle')->fetchAll(PDO::FETCH_COLUMN);
        $med=in_array('medicamento_id',$cols,true);
        $definitions['Recetas']=['a.numero_atencion AS `Cuenta`,r.fecha AS `Fecha`,'.($med?'m.med_Nombre':'m.nombre').' AS `Medicamento`,d.cantidad AS `Cantidad`,d.dosis AS `Dosis`,d.frecuencia AS `Frecuencia`,d.via_administracion AS `Vía`,d.duracion AS `Duración`,d.indicaciones AS `Indicaciones`,r.estado AS `Estado`','JOIN recetas r ON r.atencion_id=a.id_atencion AND r.clinica_id=a.clinica_id AND r.sede_id=a.sede_id AND r.paciente_id=a.paciente_id LEFT JOIN receta_detalle d ON d.receta_id=r.id_receta AND d.clinica_id=a.clinica_id LEFT JOIN '.($med?'medicamentos m ON m.id_medicamento=d.medicamento_id':'productos m ON m.id_producto=d.producto_id').' AND m.clinica_id=a.clinica_id','r.fecha DESC'];
        $out=[];
        foreach($definitions as $label=>[$fields,$joins,$order]) { $out[$label]=$this->rows("SELECT $fields FROM atenciones a $joins WHERE $scope ORDER BY $order",$args); }
        if ($attentionId !== null) return $out;
        $personal=[
          'Antecedentes'=>"SELECT c.nombre AS `Antecedente`,t.descripcion AS `Descripción`,t.fecha_inicio AS `Inicio`,IF(t.activo=1,'Activo','Inactivo') AS `Estado` FROM paciente_antecedentes t LEFT JOIN antecedentes_catalogo c ON c.id_antecedente=t.antecedente_id AND c.clinica_id=t.clinica_id",
          'Alergias'=>"SELECT c.nombre AS `Alergia`,t.reaccion AS `Reacción`,t.severidad AS `Severidad`,IF(t.activo=1,'Activa','Inactiva') AS `Estado` FROM paciente_alergias t LEFT JOIN alergias_catalogo c ON c.id_alergia=t.alergia_id AND c.clinica_id=t.clinica_id",
          'Vacunas'=>"SELECT c.nombre AS `Vacuna`,t.dosis_numero AS `Dosis`,t.fecha_aplicacion AS `Fecha`,t.lote AS `Lote`,t.observacion AS `Observación` FROM paciente_vacunas t LEFT JOIN vacunas_catalogo c ON c.id_vacuna=t.vacuna_id AND c.clinica_id=t.clinica_id",
          'Documentos'=>"SELECT t.fecha AS `Fecha`,t.tipo_documento AS `Tipo`,t.nombre_archivo AS `Documento`,t.descripcion AS `Descripción`,t.id_documento AS `Archivo` FROM documentos_paciente t LEFT JOIN atenciones a ON a.id_atencion=t.atencion_id AND a.clinica_id=t.clinica_id AND a.paciente_id=t.paciente_id",
        ];
        foreach($personal as $label=>$sql) { $params=[$this->clinic,$id]; $extra=''; if($label==='Documentos'){ $extra=' AND (t.atencion_id IS NULL OR a.sede_id=?) AND t.deleted_at IS NULL'; $params[]=$this->branch; } $out[$label]=$this->rows($sql.' WHERE t.clinica_id=? AND t.paciente_id=?'.$extra,$params); }
        return $out;
    }
    public function attention(int $patientId, string $account): ?array
    {
        return $this->rows("SELECT a.id_atencion,a.numero_atencion,a.estado,a.fecha_ingreso,a.fecha_egreso,a.tipo_atencion,s.nombre AS servicio,CONCAT_WS(' ',e.nombres,e.apellido_paterno,e.apellido_materno) AS profesional,ps.numero_colegiatura,c.nombre_comercial AS clinica,b.nombre AS sede FROM atenciones a JOIN clinicas c ON c.id_clinica=a.clinica_id JOIN sedes b ON b.id_sede=a.sede_id AND b.clinica_id=a.clinica_id LEFT JOIN servicios s ON s.id_servicio=a.servicio_id AND s.clinica_id=a.clinica_id LEFT JOIN profesionales_salud ps ON ps.id_profesional=a.profesional_id AND ps.clinica_id=a.clinica_id LEFT JOIN empleados e ON e.id_empleado=ps.empleado_id AND e.clinica_id=a.clinica_id WHERE a.clinica_id=? AND a.sede_id=? AND a.paciente_id=? AND a.numero_atencion=? LIMIT 1",[$this->clinic,$this->branch,$patientId,$account])[0]??null;
    }
    public function log(int $user,int $patient,string $action, ?int $attentionId = null): void
    {
        $st=$this->db->prepare('INSERT INTO clinical_access_logs (clinica_id,sede_id,user_id,paciente_id,atencion_id,action,ip,user_agent) VALUES (?,?,?,?,?,?,?,?)');
        $st->execute([$this->clinic,$this->branch,$user,$patient,$attentionId,$action,substr($_SERVER['REMOTE_ADDR']??'',0,45),substr($_SERVER['HTTP_USER_AGENT']??'',0,1000)]);
    }
}
