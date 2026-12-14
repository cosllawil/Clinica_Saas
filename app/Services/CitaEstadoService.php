<?php

declare(strict_types=1);

final class CitaEstadoService
{
    public function __construct(private readonly PDO $db) {}

    // Fuente única del estado económico de la cita para listado y consulta externa.
    public function estadoPagoCita(array $cita, int $clinicaId, int $sedeId, bool $lock = false): string
    {
        $sql = "SELECT id_cargo, estado, importe_paciente, comprobante_id FROM cargos_atencion
                WHERE clinica_id=? AND sede_id=? AND cita_id=? AND paciente_id=?
                  AND financiador_id=? AND origen='CITA' AND origen_id=?";
        $stmt = $this->db->prepare($sql . ($lock ? ' FOR UPDATE' : ''));
        $stmt->execute([$clinicaId, $sedeId, $cita['id_cita'], $cita['paciente_id'], $cita['financiador_id'], $cita['id_cita']]);
        $cargos = $stmt->fetchAll(PDO::FETCH_ASSOC);
        if (!$cargos) return 'SIN_CARGO';
        $pagado = false;
        foreach ($cargos as $cargo) {
            $importe = (float) $cargo['importe_paciente'];
            if ($cargo['estado'] === 'SIN_COBRO' && $importe === 0.0) continue;
            if ($cargo['estado'] !== 'PAGADO' || $importe <= 0 || !$cargo['comprobante_id']) return 'PENDIENTE';
            $stmt = $this->db->prepare("SELECT id_comprobante, estado FROM comprobantes WHERE id_comprobante=? AND clinica_id=? AND sede_id=? AND paciente_id=?" . ($lock ? ' FOR UPDATE' : ''));
            $stmt->execute([$cargo['comprobante_id'], $clinicaId, $sedeId, $cita['paciente_id']]);
            $comprobante = $stmt->fetch(PDO::FETCH_ASSOC);
            if (!$comprobante || $comprobante['estado'] !== 'EMITIDO') return 'PENDIENTE';
            $stmt = $this->db->prepare('SELECT monto FROM pagos WHERE clinica_id=? AND comprobante_id=?' . ($lock ? ' FOR UPDATE' : ''));
            $stmt->execute([$clinicaId, $cargo['comprobante_id']]);
            $pagos = array_sum(array_map(static fn($m) => (int) round((float) $m * 100), $stmt->fetchAll(PDO::FETCH_COLUMN)));
            if ($pagos < (int) round($importe * 100)) return 'PENDIENTE';
            $pagado = true;
        }
        return $pagado ? 'PAGADO' : 'SIN_COBRO';
    }

    public function evaluar(array $cita, int $clinica, int $sede, bool $lock = false): array
    {
        $id = (int)$cita['id_cita'];
        $q = $this->db->prepare('SELECT c.paciente_id,c.financiador_id,c.fecha_cita,c.estado,f.tipo AS financiador_tipo,f.estado AS financiador_estado FROM citas c LEFT JOIN financiadores f ON f.id_financiador=c.financiador_id AND f.clinica_id=c.clinica_id WHERE c.id_cita=? AND c.clinica_id=? AND c.sede_id=?' . ($lock ? ' FOR UPDATE' : ''));
        $q->execute([$id,$clinica,$sede]);
        $r=$q->fetch(PDO::FETCH_ASSOC);
        if (!$r) throw new DomainException('Cita no disponible en esta sede.');
        $r['id_cita']=$id;
        $pago=$this->estadoPagoCita($r,$clinica,$sede,$lock);
        $seguro='NO_APLICA';
        if ((int)$r['financiador_estado'] !== 1 || !$r['financiador_id']) {
            $seguro='POR REVISAR';
        } elseif ($r['financiador_tipo'] !== 'PARTICULAR') {
            $q=$this->db->prepare("SELECT activo,fecha_inicio,fecha_fin FROM paciente_seguro WHERE clinica_id=? AND paciente_id=? AND financiador_id=? ORDER BY activo DESC,id_paciente_seguro DESC" . ($lock ? ' FOR UPDATE' : ''));
            $q->execute([$clinica,$r['paciente_id'],$r['financiador_id']]);
            $seguro='POR REVISAR';
            foreach ($q->fetchAll(PDO::FETCH_ASSOC) as $a) {
                if (!(int)$a['activo']) continue;
                if (($a['fecha_inicio'] && $a['fecha_inicio'] > $r['fecha_cita']) || ($a['fecha_fin'] && $a['fecha_fin'] < $r['fecha_cita'])) { $seguro='NO VIGENTE'; continue; }
                $seguro='VIGENTE'; break;
            }
        }
        // Una cobertura no particular debe estar vigente para la fecha de cita.
        $particular=$r['financiador_tipo']==='PARTICULAR';
        $habilitada=(int)$r['financiador_estado']===1 && in_array($pago,['PAGADO','SIN_COBRO'],true) && ($particular || $seguro==='VIGENTE');
        $estado=$r['estado'];
        if (in_array($estado,['RESERVADA','CONFIRMADA','ATENDIDA'],true)) {
            $q=$this->db->prepare("SELECT estado FROM atenciones WHERE clinica_id=? AND sede_id=? AND cita_id=? AND tipo_atencion='CONSULTA_EXTERNA' AND estado<>'CANCELADA' ORDER BY id_atencion DESC LIMIT 1");
            $q->execute([$clinica,$sede,$id]);
            $atencion=$q->fetchColumn();
            $estado=match ($atencion) {
                'FINALIZADA'=>'ATENDIDA', 'EN_ATENCION'=>'EN_ATENCION', 'ABIERTA'=>($estado==='ATENDIDA'?'ATENDIDA':($habilitada?'CONFIRMADA':'RESERVADA')),
                default=>$estado==='ATENDIDA'?'ATENDIDA':($habilitada?'CONFIRMADA':'RESERVADA')
            };
        }
        return ['estado_pago'=>$pago,'seguro_estado_texto'=>$seguro,'habilitada'=>$habilitada,'estado_visible'=>$estado,'estado_cita'=>$r['estado']];
    }

    /** Applies only to scheduled outpatient consultations, not emergency care. */
    public function assertConsultationReady(int $citaId, int $clinica, int $sede, bool $lock = false): void
    {
        $estado = $this->evaluar(['id_cita'=>$citaId], $clinica, $sede, $lock);
        if (!in_array($estado['estado_cita'], ['RESERVADA','CONFIRMADA'], true)) throw new DomainException('La cita ya no está disponible para iniciar la consulta.');
        if ($estado['habilitada']) return;
        if ($estado['seguro_estado_texto'] !== 'NO_APLICA' && $estado['seguro_estado_texto'] !== 'VIGENTE') {
            throw new DomainException('La cobertura del seguro no está vigente o requiere validación.');
        }
        if ($estado['estado_pago'] === 'SIN_CARGO') throw new DomainException('No se encontró el cargo de esta consulta. Verifica la cita en Caja.');
        throw new DomainException('El paciente tiene un pago pendiente por concepto de consulta médica. Debe regularizar el pago en Caja.');
    }

    // Resumen de agenda: mismos estados asistenciales y horarios que las tarjetas.
    public function resumenAgenda(int $clinica, int $sede, string $fecha, int $profesional, int $consultorio, bool $activo, array $estados = []): array
    {
        $resumen = ['total_citas_hoy'=>0, 'pendientes'=>0, 'atendidas'=>0, 'total_cupos'=>0, 'cupos_libres'=>0];
        if (!$activo || $clinica <= 0 || $sede <= 0) return $resumen;
        $zona = CupoCitaService::zona($this->db, $clinica);
        $dia = DateTimeImmutable::createFromFormat('!Y-m-d', $fecha, $zona);
        if (!$dia || $dia->format('Y-m-d') !== $fecha) return $resumen;
        $filtro = '';
        $params = [$clinica, $sede, $fecha];
        if ($profesional > 0) { $filtro .= ' AND pm.profesional_id=?'; $params[] = $profesional; }
        if ($consultorio > 0) { $filtro .= ' AND pm.consultorio_id=?'; $params[] = $consultorio; }
        $q = $this->db->prepare("SELECT c.id_cita,c.programacion_id,c.hora_cita,c.es_adicional,c.estado FROM citas c LEFT JOIN programacion_medica pm ON pm.id_programacion=c.programacion_id AND pm.clinica_id=c.clinica_id AND pm.sede_id=c.sede_id WHERE c.clinica_id=? AND c.sede_id=? AND c.fecha_cita=? AND c.estado NOT IN ('CANCELADA','CANCELADO','NO_ASISTIO','REPROGRAMADA')".$filtro);
        $q->execute($params);
        $ocupados = []; $extras = [];
        foreach ($q->fetchAll(PDO::FETCH_ASSOC) as $cita) {
            $estado = ($estados[(int)$cita['id_cita']] ?? $this->evaluar($cita,$clinica,$sede))['estado_visible'];
            $resumen['total_citas_hoy']++;
            if ($estado === 'ATENDIDA') $resumen['atendidas']++;
            if (in_array($estado, ['RESERVADA','CONFIRMADA'], true)) $resumen['pendientes']++;
            $id = (int)$cita['programacion_id'];
            if ((int)$cita['es_adicional'] === 1) $extras[$id] = ($extras[$id] ?? 0) + 1;
            else $ocupados[$id][$cita['hora_cita']] = true;
        }
        $q = $this->db->prepare('SELECT pm.* FROM programacion_medica pm WHERE pm.clinica_id=? AND pm.sede_id=? AND pm.fecha=? AND pm.estado_id=1'.$filtro);
        $q->execute($params);
        $ahora = time();
        foreach ($q->fetchAll(PDO::FETCH_ASSOC) as $prog) {
            $id = (int)$prog['id_programacion'];
            $intervalos = CupoCitaService::intervalos($prog,$zona);
            $adicionales = max(0,(int)$prog['cupos_adicionales']);
            $resumen['total_cupos'] += count($intervalos) + $adicionales;
            $vigente = false;
            foreach ($intervalos as $hora => $fin) {
                if ($fin <= $ahora) continue;
                $vigente = true;
                if (!isset($ocupados[$id][$hora])) $resumen['cupos_libres']++;
            }
            if ($vigente) $resumen['cupos_libres'] += max(0,$adicionales - ($extras[$id] ?? 0));
        }
        return $resumen;
    }

    public function sincronizar(int $id,int $clinica,int $sede): void
    {
        if (!$this->db->inTransaction()) throw new LogicException('Transacción requerida.');
        $e=$this->evaluar(['id_cita'=>$id],$clinica,$sede,true);
        if (!in_array($e['estado_visible'],['RESERVADA','CONFIRMADA'],true)) return;
        $q=$this->db->prepare("UPDATE citas SET estado=? WHERE id_cita=? AND clinica_id=? AND sede_id=? AND estado IN ('RESERVADA','CONFIRMADA')");
        $q->execute([$e['estado_visible'],$id,$clinica,$sede]);
    }
}
