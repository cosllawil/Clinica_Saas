<?php
declare(strict_types=1);
use PHPMailer\PHPMailer\PHPMailer;

/** SMTP de la sede; no modifica el correo global de autenticación. */
final class CorreoTenantService {
    public function __construct(private PDO $db, private int $c, private int $s, private int $u) {}
    private function query(string $sql,array $args): PDOStatement { $q=$this->db->prepare($sql);$q->execute($args);return $q; }
    private function row(): array { return $this->query('SELECT * FROM clinica_correo_config WHERE clinica_id=? AND sede_id=?',[$this->c,$this->s])->fetch(PDO::FETCH_ASSOC)?:[]; }
    private function key(): string {
        $key=base64_decode((string)(getenv('FACTURACION_KEY')?:($_ENV['FACTURACION_KEY']??$_SERVER['FACTURACION_KEY']??'')),true);
        if($key===false||strlen($key)!==32)throw new DomainException('Configure la clave de cifrado del servidor antes de guardar.');
        return $key;
    }
    private function context(): string {return 'correo-smtp:v1:'.$this->c.':'.$this->s;}
    private function seal(array $credentials): string {
        $iv=random_bytes(12);$tag='';$cipher=openssl_encrypt(json_encode($credentials,JSON_THROW_ON_ERROR),'aes-256-gcm',$this->key(),OPENSSL_RAW_DATA,$iv,$tag,$this->context(),16);
        if($cipher===false)throw new RuntimeException('Cifrado SMTP fallido');return base64_encode($iv.$tag.$cipher);
    }
    private function open(string $value): array {
        $raw=base64_decode($value,true);if($raw===false||strlen($raw)<28)throw new DomainException('Credenciales almacenadas inválidas.');
        $plain=openssl_decrypt(substr($raw,28),'aes-256-gcm',$this->key(),OPENSSL_RAW_DATA,substr($raw,0,12),substr($raw,12,16),$this->context());
        if($plain===false)throw new DomainException('No se pudieron descifrar las credenciales SMTP.');return json_decode($plain,true,512,JSON_THROW_ON_ERROR);
    }
    public function config(): array {
        $row=$this->row();$credentials= !empty($row['credenciales_encrypted']);unset($row['credenciales_encrypted']);
        // No exponer contraseñas ni cuentas del .env a administradores de clínicas.
        return $row+['host'=>'','puerto'=>587,'seguridad'=>'tls','remitente_email'=>'','remitente_nombre'=>'','estado'=>0,'envio_automatico'=>0,'adjuntar_pdf'=>1,'adjuntar_xml'=>1,'adjuntar_cdr'=>1,'tiene_credenciales'=>$credentials];
    }
    public function save(array $data): void {
        $get=static fn($n)=>is_string($data[$n]??null)?trim($data[$n]):'';
        $host=strtolower($get('host'));$port=$get('puerto');$security=$get('seguridad');$from=$get('remitente_email');$name=$get('remitente_nombre');$user=$get('smtp_user');$pass=is_string($data['smtp_pass']??null)?$data['smtp_pass']:'';
        if(strlen($host)>253||!preg_match('/^(?=.{1,253}$)(?:[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?\.)+[a-z](?:[a-z0-9-]{0,61}[a-z0-9])?$/D',$host))throw new DomainException('Ingrese un servidor SMTP público válido.');
        if(!in_array([$port,$security],[['587','tls'],['465','ssl']],true))throw new DomainException('Seleccione puerto 587 con STARTTLS o puerto 465 con SSL/TLS.');
        if(!filter_var($from,FILTER_VALIDATE_EMAIL)||strlen($from)>254||$name===''||mb_strlen($name)>180||preg_match('/[\r\n]/',$name))throw new DomainException('Revise los datos del remitente.');
        if(($user==='')!==($pass==='')||strlen($user)>254||strlen($pass)>1024||preg_match('/[\r\n]/',$user))throw new DomainException('Ingrese usuario y contraseña SMTP o deje ambos vacíos para conservarlos.');
        $this->db->beginTransaction();try{
            $this->query('SELECT id_clinica FROM clinicas WHERE id_clinica=? FOR UPDATE',[$this->c]);$old=$this->row();$encrypted=$old['credenciales_encrypted']??'';
            if($user!=='')$encrypted=$this->seal([$user,$pass]);
            if($encrypted==='')throw new DomainException('Ingrese las credenciales SMTP.');
            if($user===''&&isset($old['host'])&&($old['host']!==$host||(int)$old['puerto']!==(int)$port||$old['seguridad']!==$security))throw new DomainException('Ingrese nuevamente las credenciales al cambiar el servidor o la seguridad.');
            $flag=static fn($n)=>(int)(($data[$n]??'')==='1');
            $this->query('INSERT INTO clinica_correo_config (clinica_id,sede_id,host,puerto,seguridad,credenciales_encrypted,remitente_email,remitente_nombre,estado,envio_automatico,adjuntar_pdf,adjuntar_xml,adjuntar_cdr) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?) ON DUPLICATE KEY UPDATE host=VALUES(host),puerto=VALUES(puerto),seguridad=VALUES(seguridad),credenciales_encrypted=VALUES(credenciales_encrypted),remitente_email=VALUES(remitente_email),remitente_nombre=VALUES(remitente_nombre),estado=VALUES(estado),envio_automatico=VALUES(envio_automatico),adjuntar_pdf=VALUES(adjuntar_pdf),adjuntar_xml=VALUES(adjuntar_xml),adjuntar_cdr=VALUES(adjuntar_cdr)',[$this->c,$this->s,$host,(int)$port,$security,$encrypted,$from,$name,$flag('estado'),$flag('envio_automatico'),$flag('adjuntar_pdf'),$flag('adjuntar_xml'),$flag('adjuntar_cdr')]);
            $this->query('INSERT INTO audit_logs(clinica_id,sede_id,user_id,action,module,entity,entity_id,new_values) VALUES(?,?,?,?,?,?,?,?)',[$this->c,$this->s,$this->u,'CONFIGURAR_CORREO','CORREO','clinica_correo_config',$this->s,json_encode(['estado'=>$flag('estado')],JSON_THROW_ON_ERROR)]);$this->db->commit();
        }catch(Throwable $e){$this->db->rollBack();throw $e;}
    }
    private function mailer(array $cfg): PHPMailer {
        // Resolver y fijar IP pública: impedir conexiones a redes internas y DNS rebinding.
        $ips=gethostbynamel($cfg['host']);if(!$ips)throw new DomainException('No se pudo resolver el servidor SMTP.');
        foreach($ips as $ip)if(!filter_var($ip,FILTER_VALIDATE_IP,FILTER_FLAG_IPV4|FILTER_FLAG_GLOBAL_RANGE))throw new DomainException('El servidor SMTP debe tener una dirección pública.');
        [$user,$pass]=$this->open($cfg['credenciales_encrypted']);
        require_once __DIR__.'/../../vendor/autoload.php';$mail=new PHPMailer(true);
        $mail->isSMTP();$mail->Host=$ips[0];$mail->Port=(int)$cfg['puerto'];$mail->SMTPAuth=true;$mail->Username=$user;$mail->Password=$pass;$mail->SMTPSecure=$cfg['seguridad']==='ssl'?PHPMailer::ENCRYPTION_SMTPS:PHPMailer::ENCRYPTION_STARTTLS;$mail->Timeout=10;$mail->SMTPDebug=0;
        $mail->SMTPOptions=['ssl'=>['verify_peer'=>true,'verify_peer_name'=>true,'allow_self_signed'=>false,'peer_name'=>$cfg['host'],'SNI_enabled'=>true]];
        return $mail;
    }
    public function probe(): void {
        $cfg=$this->row();if(!$cfg)throw new DomainException('Guarde la configuración SMTP antes de probar la conexión.');
        $mail=$this->mailer($cfg);
        try{if(!$mail->smtpConnect())throw new RuntimeException('SMTP no disponible');}catch(Throwable $e){throw new DomainException('No se pudo autenticar con SMTP. Revise el servidor, puerto, credenciales y certificado TLS.');}finally{$mail->smtpClose();}
    }
    public function sendSandbox(array $test,string $recipient): void {
        $cfg=$this->row();
        if(!$cfg||empty($cfg['estado']))throw new DomainException('Active y guarde el correo SMTP de la sede.');
        if(!filter_var($cfg['remitente_email'],FILTER_VALIDATE_EMAIL))throw new DomainException('Configure un correo institucional válido.');
        if(!in_array($test['estado']??'', ['ACEPTADO','OBSERVADO'],true)||empty($test['xml'])||empty($test['cdr']))throw new DomainException('Seleccione una prueba aceptada con XML y CDR disponibles.');
        $number=$test['serie'].'-'.$test['numero'];
        if(!preg_match('/^[A-Z0-9]{4}-[0-9]+$/D',$number))throw new DomainException('Número de comprobante inválido.');
        if(strlen($recipient)>254||!filter_var($recipient,FILTER_VALIDATE_EMAIL))throw new DomainException('Ingrese un correo electrónico del destinatario válido.');
        $mail=$this->mailer($cfg);
        try {
            $mail->CharSet='UTF-8';
            $mail->setFrom($cfg['remitente_email'],$cfg['remitente_nombre']);
            $mail->addAddress($recipient);
            require_once __DIR__.'/../Core/VisibleText.php';
            $mail->Subject='SANDBOX - Comprobante de prueba '.VisibleText::comprobante($test['serie'], $test['numero']);
            require_once __DIR__.'/SandboxPdfService.php';
            $brand=SandboxPdfService::brand($this->db,$this->c,$this->s);
            $summary=SandboxPdfService::summary($test);
            $pdf=SandboxPdfService::pdf($test,$brand);
            $embeddedLogo='';
            if(!empty($brand['image'])&&!empty($brand['mime'])){
                $mail->addStringEmbeddedImage($brand['image'],'clinic-logo','logo','base64',$brand['mime']);
                $embeddedLogo='cid:clinic-logo';
            }
            foreach (['envelope','location-dot','phone'] as $iconName) {
                $mail->addEmbeddedImage(__DIR__.'/../../public/assets/img/a4-contact/'.$iconName.'.png','a4-'.$iconName,$iconName.'.png','base64','image/png');
            }
            $mail->isHTML(true);
            $mail->Body=$this->sandboxTemplate($cfg,$brand,$summary,$embeddedLogo);
            $mail->AltBody=$this->sandboxAltBody($brand,$summary);
            $mail->addStringAttachment($pdf,$number.'.pdf','base64','application/pdf');
            $mail->addStringAttachment($test['xml'],$number.'.xml','base64','application/xml');
            $mail->addStringAttachment($test['cdr'],'R-'.$number.'.zip','base64','application/zip');
            if(!$mail->send())throw new RuntimeException('SMTP no disponible');
        }catch(DomainException $e){throw $e;}catch(Throwable $e){
            throw new DomainException('No se pudo confirmar el envío SMTP. Revise la configuración antes de reintentar.');
        }finally{$mail->smtpClose();}
    }

    private function sandboxTemplate(array $cfg,array $brand,array $summary,string $embeddedLogo): string {
        $e=static fn($v)=>htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');
        [$nameTop,$nameBottom]=$this->splitBrandName((string)($brand['nombre_comercial']??$cfg['remitente_nombre']));
        $location=implode(' - ',array_filter([
            trim((string)($brand['departamento']??'')),
            trim((string)($brand['distrito']??'')),
        ],static fn(string $value): bool => $value!==''));
        if($location==='')$location=trim((string)($brand['sede']??''));
        $contactEmail=trim((string)($brand['sede_correo']??''))?:trim((string)($brand['clinica_correo']??''))?:trim((string)($cfg['remitente_email']??''));
        $contactPhone=trim((string)($brand['sede_telefono']??''))?:trim((string)($brand['clinica_telefono']??''));
        $contactAddress=trim((string)($brand['sede_direccion']??''))?:trim((string)($brand['clinica_direccion']??''));
        $logoHtml=$embeddedLogo!==''?'<img src="'.$e($embeddedLogo).'" alt="Logo institucional" width="72" style="display:block;width:72px;max-width:72px;height:auto;border:0">':'';
        $docType=mb_strtoupper((string)$summary['type']);
        $number=(string)$summary['number'];
        return '<div style="margin:0;padding:24px;background:#eef3f8;font-family:Arial,Helvetica,sans-serif;color:#17324d">'
            .'<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:720px;margin:0 auto;background:#ffffff;border-radius:18px;overflow:hidden;border:1px solid #d9e4ef">'
            .'<tr><td style="padding:26px 28px 20px 28px">'
            .'<table role="presentation" width="100%" cellpadding="0" cellspacing="0"><tr>'
            .'<td style="width:86px;vertical-align:top">'.$logoHtml.'</td>'
            .'<td style="vertical-align:top;padding-left:14px">'
            .'<div style="font-size:18px;line-height:1.05;font-weight:800;text-transform:uppercase;color:#075486">'.$e($nameTop).'</div>'
            .($nameBottom!==''?'<div style="font-size:31px;line-height:1.02;font-weight:900;text-transform:uppercase;color:#075486">'.$e($nameBottom).'</div>':'')
            .($location!==''?'<div style="margin-top:7px;font-size:13px;font-weight:700;text-transform:uppercase;color:#187bbd">'.$e($location).'</div>':'')
            .(!empty($brand['slogan'])?'<div style="margin-top:5px;font-size:13px;font-style:italic;color:#187bbd">'.$e($brand['slogan']).'</div>':'')
            .'</td>'
            .'<td style="width:210px;vertical-align:top;border-left:1px solid #bfd4e6;padding-left:18px">'
            .($contactEmail!==''?'<div style="font-size:14px;line-height:1.5;color:#17324d;margin-bottom:6px"><img src="cid:a4-envelope" width="16" height="16" alt="" style="vertical-align:middle;margin-right:7px;border:0"> '.$e($contactEmail).'</div>':'')
            .($contactAddress!==''?'<div style="font-size:14px;line-height:1.5;color:#17324d;margin-bottom:6px"><img src="cid:a4-location-dot" width="16" height="16" alt="" style="vertical-align:middle;margin-right:7px;border:0"> '.$e($contactAddress).'</div>':'')
            .($contactPhone!==''?'<div style="font-size:14px;line-height:1.5;color:#17324d"><img src="cid:a4-phone" width="16" height="16" alt="" style="vertical-align:middle;margin-right:7px;border:0"> '.$e($contactPhone).'</div>':'')
            .'</td>'
            .'</tr></table>'
            .'</td></tr>'
            .'<tr><td style="padding:0 28px"><div style="height:1px;background:#dbe5f0"></div></td></tr>'
            .'<tr><td style="padding:24px 28px 12px 28px">'
            .'<div style="font-size:15px;color:#5b6b7e;margin-bottom:6px">Tu comprobante electrónico</div>'
            .'<div style="font-size:22px;line-height:1.25;font-weight:900;color:#10233e;white-space:nowrap">'.$e($docType).' <span style="color:#2563eb">- '.$e($number).'</span></div>'
            .'<div style="margin-top:14px;font-size:15px;line-height:1.65;color:#334155">Adjuntamos tu comprobante de prueba junto con el archivo PDF, el XML firmado y la constancia CDR.</div>'
            .'<div style="margin-top:16px;padding:14px 16px;border-radius:12px;background:#fff4dc;color:#8a5a10;font-size:14px;line-height:1.5"><strong>SIN VALIDEZ TRIBUTARIA</strong> · Ambiente Sandbox. Documento emitido solo para pruebas de integración. No registra un pago.</div>'
            .'</td></tr>'
            .'<tr><td style="padding:8px 28px 28px 28px">'
            .'<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border:1px solid #d9e7f2;border-radius:12px;overflow:hidden">'
            .'<tr><td style="padding:12px 14px;background:#f8fbff;font-size:13px;color:#075486;font-weight:700;width:34%">Estado</td><td style="padding:12px 14px;font-size:13px;color:#17324d">'.$e((string)$summary['status']).'</td></tr>'
            .'<tr><td style="padding:12px 14px;background:#f8fbff;font-size:13px;color:#075486;font-weight:700">Fecha de emisión</td><td style="padding:12px 14px;font-size:13px;color:#17324d">'.$e((string)($summary['date']!==''?$summary['date']:'—')).'</td></tr>'
            .'<tr><td style="padding:12px 14px;background:#f8fbff;font-size:13px;color:#075486;font-weight:700">Importe total</td><td style="padding:12px 14px;font-size:13px;color:#17324d">S/ '.$e(number_format((float)$summary['total'],2)).'</td></tr>'
            .'</table>'
            .'<div style="margin-top:16px;font-size:14px;line-height:1.65;color:#334155">Gracias por tu confianza.</div>'
            .'</td></tr>'
            .'<tr><td style="padding:16px 28px;background:#eef5ff;color:#4b5e74;font-size:12px">Mensaje automático de facturación electrónica. Si tienes dudas, comunícate con la sede correspondiente.</td></tr>'
            .'</table>'
            .'</div>';
    }

    private function sandboxAltBody(array $brand,array $summary): string {
        $lines=[];
        $lines[]=(string)($brand['nombre_comercial']??'Clínica');
        $lines[]='Tu comprobante electrónico';
        $lines[]=(string)$summary['type'].' '.$summary['number'];
        $lines[]='Estado: '.(string)$summary['status'];
        $lines[]='Fecha: '.((string)$summary['date']!==''?(string)$summary['date']:'—');
        $lines[]='Total: S/ '.number_format((float)$summary['total'],2);
        $lines[]='SIN VALIDEZ TRIBUTARIA. Ambiente Sandbox. No registra un pago.';
        $lines[]='Archivos adjuntos: PDF, XML firmado y constancia CDR.';
        return implode("\n",$lines);
    }

    private function splitBrandName(string $name): array {
        $name=trim(preg_replace('/\s+/u',' ',$name));
        if($name==='')return ['CLÍNICA',''];
        $parts=preg_split('/\s+/u',mb_strtoupper($name),-1,PREG_SPLIT_NO_EMPTY);
        if(!$parts)return [mb_strtoupper($name),''];
        if(count($parts)===1)return [$parts[0],''];
        $last=(string)array_pop($parts);
        return [implode(' ',$parts),$last];
    }

}
