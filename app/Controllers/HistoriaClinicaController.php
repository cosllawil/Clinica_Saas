<?php
declare(strict_types=1);
require_once __DIR__.'/../Core/BaseController.php';
require_once __DIR__.'/../Repositories/HistoriaClinicaRepository.php';
require_once __DIR__.'/../Services/HistoriaArchivosService.php';
final class HistoriaClinicaController extends BaseController
{
    public function index(): void
    {
        header('Cache-Control: no-store, private'); header('Referrer-Policy: no-referrer');
        $user=(int)($_SESSION['usuario_id']??0); $clinic=(int)($_SESSION['clinica_id']??0); $branch=(int)($_SESSION['sede_id']??0);
        if (!$user) { AccessResponse::deny(401, 'Tu sesión ha expirado o no está disponible. Inicia sesión para continuar.', 'login'); }
        $db=Database::connection();
        $st=$db->prepare("SELECT 1 FROM usuarios u JOIN usuario_rol ur ON ur.usuario_id=u.id_usuario AND ur.clinica_id=u.clinica_id JOIN roles r ON r.id_rol=ur.rol_id AND r.estado=1 JOIN rol_permiso rp ON rp.rol_id=r.id_rol JOIN permisos p ON p.id_permiso=rp.permiso_id AND p.estado=1 JOIN sedes s ON s.id_sede=? AND s.clinica_id=u.clinica_id AND s.estado=1 AND s.deleted_at IS NULL WHERE u.id_usuario=? AND u.clinica_id=? AND u.estado='ACTIVO' AND u.deleted_at IS NULL AND (u.sede_id IS NULL OR u.sede_id=s.id_sede) AND p.codigo='historia.ver' LIMIT 1");
        $st->execute([$branch,$user,$clinic]);
        if (!$clinic || !$branch || !$st->fetchColumn()) { AccessResponse::deny(403, 'No tienes autorización para acceder a la historia clínica.'); }
        $repo=new HistoriaClinicaRepository($db,$clinic,$branch);
        $filters=[];
        foreach (['dni','apellido_paterno','apellido_materno'] as $key) {
            $value=$_GET[$key]??'';
            $value=is_string($value)?trim($value):'';
            $filters[$key]=$key==='dni' ? substr(preg_replace('/[^0-9]/','',$value),0,8) : mb_substr(mb_strtoupper(trim(preg_replace("/[^\\p{L}\\p{M}\\s']/u", '', $value)??''),'UTF-8'),0,150,'UTF-8');
        }
        $hasCriteria=(bool)array_filter($filters,static fn($value)=>$value!=='');
        $search=$hasCriteria && is_string($_GET['search']??null)?mb_substr(trim($_GET['search']),0,150,'UTF-8'):''; $page=max(1,(int)($_GET['page']??1));
        $uuid=(string)($_GET['paciente']??''); $patient=null; $sections=[]; $hcFiles=[]; $hcNotice=null; $hcError=null; $attention=null; $rows=[]; $total=0;
        try {
            if ($uuid!=='') {
                $patient=$repo->patient($uuid);
                if (!$patient) { http_response_code(404); $hcError='Historia clínica no encontrada en la sede actual.'; }
                else {
                    $patientId=(int)$patient['id_paciente'];
                    $files=new HistoriaArchivosService($db,$clinic,$branch,$user,$patientId);
                    $_SESSION['hc_files_csrf'] ??= bin2hex(random_bytes(32));
                    if ($_SERVER['REQUEST_METHOD']==='POST') {
                        $action=(string)($_POST['hc_action']??'');
                        $tab=in_array($action,['documento','eliminar_documento'],true)?'Documentos':'Imágenes';
                        try {
                            if(!hash_equals($_SESSION['hc_files_csrf'],(string)($_POST['csrf']??''))) throw new DomainException('Sesión de formulario inválida.');
                            $files->save($action); $_SESSION['hc_files_notice']=['ok'=>true,'text'=>$action==='eliminar_documento'?'Documento eliminado correctamente.':'Registro guardado correctamente.'];
                        } catch(DomainException $e) { $_SESSION['hc_files_notice']=['ok'=>false,'text'=>$e->getMessage()]; }
                        catch(Throwable $e) { error_log('HCE archivos: '.$e->getMessage()); $_SESSION['hc_files_notice']=['ok'=>false,'text'=>'No se pudo guardar el registro. Revise la configuración o contacte al administrador.']; }
                        header('Location: /Clinica_Saas/historia-clinica?'.http_build_query(['paciente'=>$uuid,'tab'=>$tab]),true,303); return;
                    }
                    if(isset($_GET['archivo'])) { $files->download((string)$_GET['archivo'],(int)($_GET['id']??0),($_GET['descargar']??'')==='1'); return; }
                    if(isset($_SESSION['hc_files_notice'])) { $hcNotice=$_SESSION['hc_files_notice']; unset($_SESSION['hc_files_notice']); }
                    $hcFiles=$files->data();
                    $account=trim((string)($_GET['atencion']??''));
                    $pdf=($_GET['formato']??'')==='pdf';
                    if ($account !== '' || $pdf) {
                        $attention=$account!==''?$repo->attention($patientId,$account):null;
                        if (!$attention) { http_response_code(404); $hcError='Atención no encontrada.'; }
                        elseif ($pdf && $attention['estado']!=='FINALIZADA') { http_response_code(409); $hcError='Solo se pueden imprimir atenciones finalizadas.'; }
                        else {
                            $sections=$repo->sections($patientId,(int)$attention['id_atencion']);
                            if ($pdf) {
                                require_once dirname(__DIR__,2).'/vendor/autoload.php';
                                $options=new \Dompdf\Options(); $options->set('isRemoteEnabled',false); $options->set('isPhpEnabled',false);
                                $dompdf=new \Dompdf\Dompdf($options);
                                ob_start(); require __DIR__.'/../Views/reportes/atencion_clinica.php'; $html=ob_get_clean();
                                $dompdf->loadHtml($html,'UTF-8'); $dompdf->setPaper('A4'); $dompdf->render();
                                $repo->log($user,$patientId,'PRINT',(int)$attention['id_atencion']);
                                $dompdf->stream('atencion-'.preg_replace('/[^A-Za-z0-9-]/','',$account).'.pdf',['Attachment'=>false]); return;
                            }
                            $repo->log($user,$patientId,'VIEW',(int)$attention['id_atencion']);
                        }
                    } else { $repo->log($user,$patientId,'VIEW'); $sections=$repo->sections($patientId); }
                }
            } elseif ($hasCriteria) { [$rows,$total,$page]=$repo->patients($search,$page,$filters); } else { $page=1; }
        } catch(Throwable $e) { error_log('HCE: '.$e->getMessage()); http_response_code(500); $patient=null; $sections=[]; $hcError='No fue posible consultar la historia clínica. Contacte al administrador.'; }
        $this->renderDashboard(compact('filters','hasCriteria','search','page','patient','sections','rows','total','hcError','attention','hcFiles','hcNotice')+['activeView'=>'historia_clinica']);
    }
}
