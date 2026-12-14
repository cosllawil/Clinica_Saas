<?php
declare(strict_types=1);
require_once __DIR__.'/CajaAdministracionService.php';
require_once __DIR__.'/NotaImportes.php';
require_once __DIR__.'/TributosElectronicos.php';
final class FacturacionTenantService {
 public function __construct(private PDO $db,private int $c,private int $s,private int $u) {}
 private function query(string $sql,array $p=[]):PDOStatement{$q=$this->db->prepare($sql);$q->execute($p);return $q;}
 public static function allowed(PDO $db,int $c,int $s,int $u,string $permission):bool {
  if(!$c||!$s||!$u||!CajaAdministracionService::hasSede($db,$c,$s,$u))return false;
  if(CajaAdministracionService::isAdmin($db,$c,$u))return true;
  $q=$db->prepare("SELECT 1 FROM usuario_rol ur JOIN roles r ON r.id_rol=ur.rol_id AND r.estado=1 JOIN rol_permiso rp ON rp.rol_id=r.id_rol JOIN permisos p ON p.id_permiso=rp.permiso_id AND p.estado=1 WHERE ur.clinica_id=? AND ur.usuario_id=? AND p.codigo=? LIMIT 1");$q->execute([$c,$u,$permission]);return (bool)$q->fetchColumn();
 }
 public function entitled():bool {
  return (bool)$this->query("SELECT 1 FROM suscripciones s JOIN planes p ON p.id_plan=s.plan_id AND p.estado=1 JOIN plan_modulos pm ON pm.id_plan=p.id_plan AND pm.habilitado=1 JOIN modulos_saas m ON m.id_modulo=pm.id_modulo AND m.codigo='FACTURACION' AND m.estado=1 LEFT JOIN clinica_modulos cm ON cm.clinica_id=s.clinica_id AND cm.modulo_id=m.id_modulo WHERE s.clinica_id=? AND s.estado IN ('ACTIVE','TRIAL') AND (s.ends_at IS NULL OR s.ends_at>=NOW()) AND (s.estado<>'TRIAL' OR s.trial_ends_at IS NULL OR s.trial_ends_at>=NOW()) AND COALESCE(cm.habilitado,1)=1 LIMIT 1",[$this->c])->fetchColumn();
 }
 public function billingMode():string {return (string)($this->query('SELECT modalidad FROM sede_facturacion_modalidad WHERE clinica_id=? AND sede_id=?',[$this->c,$this->s])->fetchColumn()?:'INTERNA');}
 public function integrationEnabled():bool {return $this->entitled() && $this->billingMode()==='INTEGRADA';}
 private function requireIntegration():void {if(!$this->integrationEnabled())throw new DomainException('La integración electrónica no está habilitada para esta sucursal.');}
 public function sandboxEnabled():bool {return $this->integrationEnabled() && (bool)$this->query('SELECT sandbox_activo FROM sede_facturacion_modalidad WHERE clinica_id=? AND sede_id=?',[$this->c,$this->s])->fetchColumn();}
 public function saveBillingMode(string $mode):void {
  if(!in_array($mode,['INTERNA','EXTERNA','INTEGRADA'],true))throw new DomainException('Seleccione una modalidad válida.');
  if($mode==='INTEGRADA'&&!$this->entitled())throw new DomainException('El plan no habilita facturación electrónica.');
  $this->db->beginTransaction();try {
   $this->query('SELECT id_clinica FROM clinicas WHERE id_clinica=? FOR UPDATE',[$this->c]);
   $old=$this->billingMode();
   $this->query('INSERT INTO sede_facturacion_modalidad(clinica_id,sede_id,modalidad,sandbox_activo) VALUES(?,?,?,0) ON DUPLICATE KEY UPDATE modalidad=VALUES(modalidad)',[$this->c,$this->s,$mode]);
   $this->audit('MODALIDAD_FACTURACION',0,['anterior'=>$old,'nuevo'=>$mode]);$this->db->commit();
  }catch(Throwable $e){$this->db->rollBack();throw $e;}
 }
 public function config(string $mode):array {return $this->query('SELECT * FROM clinica_facturacion_config WHERE clinica_id=? AND modo=?',[$this->c,$mode])->fetch(PDO::FETCH_ASSOC)?:[];}
 public function publicConfig(string $mode):array {$r=$this->config($mode);$r['estado']=$mode==='BETA' && $this->sandboxEnabled()?1:0;return array_intersect_key($r,array_flip(['ruc','razon_social','direccion_fiscal','ubigeo','serie_factura','serie_boleta','serie_nc','serie_nd','estado']))+['certificado'=>!empty($r['certificado_encrypted']),'credenciales'=>!empty($r['credenciales_encrypted'])];}
 private function key():string {
  // Preserve the existing process key; otherwise use the values loaded by Env::load().
  $configured=getenv('FACTURACION_KEY');
  if($configured===false||trim($configured)===''){
   $configured=$_ENV['FACTURACION_KEY']??'';
   if(!is_string($configured)||trim($configured)==='')$configured=$_SERVER['FACTURACION_KEY']??'';
  }
  $key=is_string($configured)?base64_decode(trim($configured),true):false;
  if($key===false||strlen($key)!==32)throw new DomainException('Configure FACTURACION_KEY de 32 bytes en el archivo .env del sistema o en el servidor.');
  return $key;
 }
 private function encrypt(string $plain,string $mode,string $field):string {$iv=random_bytes(12);$tag='';$cipher=openssl_encrypt($plain,'aes-256-gcm',$this->key(),OPENSSL_RAW_DATA,$iv,$tag,$this->c.':'.$mode.':'.$field,16);if($cipher===false)throw new RuntimeException('No se pudo cifrar.');return base64_encode($iv.$tag.$cipher);}
 private function decrypt(string $stored,string $mode,string $field):string {$raw=base64_decode($stored,true);if($raw===false||strlen($raw)<28)throw new DomainException('Datos cifrados inválidos.');$plain=openssl_decrypt(substr($raw,28),'aes-256-gcm',$this->key(),OPENSSL_RAW_DATA,substr($raw,0,12),substr($raw,12,16),$this->c.':'.$mode.':'.$field);if($plain===false)throw new DomainException('No se pudo abrir la configuración protegida.');return $plain;}
 private function audit(string $action,int $id,array $data,string $entity='CONFIGURACION'):void{$this->query('INSERT INTO audit_logs(clinica_id,sede_id,user_id,action,module,entity,entity_id,new_values) VALUES(?,?,?,?,?,?,?,?)',[$this->c,$this->s,$this->u,$action,'FACTURACION',$entity, $id,json_encode($data,JSON_THROW_ON_ERROR)]);}
 private const BETA_ENDPOINT='https://e-beta.sunat.gob.pe/ol-ti-itcpfegem-beta/billService';
 private static function opensslConfig():string {
  // Use only server configuration, never paths supplied by a tenant or form.
  $ini=php_ini_loaded_file();
  $roots=array_filter([defined('PHP_BINDIR')?PHP_BINDIR:null,$ini?dirname($ini):null,PHP_OS_FAMILY==='Windows'?'C:/www/php8':null]);
  $paths=[getenv('OPENSSL_CONF'),getenv('OPENSSL_CONF',true)];
  foreach($roots as $root){$paths[]=$root.'/extras/ssl/openssl.cnf';$paths[]=$root.'/ssl/openssl.cnf';$paths[]=$root.'/openssl.cnf';}
  $paths[]='/etc/ssl/openssl.cnf';$paths[]='/etc/pki/tls/openssl.cnf';
  foreach($paths as $path){if(is_string($path)&&$path!==''&&is_file($path)&&is_readable($path)){return realpath($path)?:$path;}}
  error_log('[Facturacion Sandbox] openssl.cnf no encontrado o no legible; SAPI='.PHP_SAPI);
  throw new DomainException('No se encontró el archivo openssl.cnf accesible para PHP. Revise OPENSSL_CONF y los permisos de Apache.');
 }
 private static function opensslFailure(string $stage):DomainException {
  $errors=[];while(($error=openssl_error_string())!==false){$errors[]=$error;}
  error_log('[Facturacion Sandbox] OpenSSL '.$stage.'; SAPI='.PHP_SAPI.'; '.implode(' | ',$errors));
  return new DomainException('No se pudo completar '.$stage.' del certificado de prueba. Consulte el registro de errores de PHP/Apache.');
 }
 private static function generateBetaPem(string $ruc):string {
  if(!extension_loaded('openssl'))throw new DomainException('Habilite la extensión OpenSSL de PHP.');
  $options=['config'=>self::opensslConfig(),'private_key_type'=>OPENSSL_KEYTYPE_RSA,'private_key_bits'=>2048,'digest_alg'=>'sha256'];
  while(openssl_error_string()!==false){}
  $key=openssl_pkey_new($options);
  if(!$key)throw self::opensslFailure('la generación de la clave RSA');
  $csr=openssl_csr_new(['countryName'=>'PE','organizationName'=>'CLINICA SAAS SANDBOX','commonName'=>'PRUEBA SIN VALIDEZ TRIBUTARIA '.$ruc],$key,$options);
  if(!$csr)throw self::opensslFailure('la solicitud de certificado');
  $cert=openssl_csr_sign($csr,null,$key,365,$options,random_int(1,2147483647));
  if(!$cert||!openssl_x509_check_private_key($cert,$key)||!openssl_x509_export($cert,$certificate)||!openssl_pkey_export($key,$privateKey,null,$options))throw self::opensslFailure('la firma o exportación');
  return $certificate."\n".$privateKey;
 }
 public function probeBeta():void {
  $this->requireIntegration();
  if(!function_exists('curl_init'))throw new DomainException('Habilite la extensión cURL de PHP para comprobar la conexión.');
  $ch=curl_init(self::BETA_ENDPOINT.'?wsdl');
  if(!$ch)throw new DomainException('No se pudo iniciar la comprobación.');
  try {
   $body='';curl_setopt_array($ch,[CURLOPT_SSLVERSION=>CURL_SSLVERSION_TLSv1_2 | CURL_SSLVERSION_MAX_TLSv1_2,CURLOPT_CONNECTTIMEOUT=>10,CURLOPT_TIMEOUT=>30,CURLOPT_FOLLOWLOCATION=>false,CURLOPT_SSL_VERIFYPEER=>true,CURLOPT_SSL_VERIFYHOST=>2,CURLOPT_WRITEFUNCTION=>static function($ch,$chunk)use(&$body){if(strlen($body)+strlen($chunk)>1048576)return 0;$body.=$chunk;return strlen($chunk);}]);
   $ok=curl_exec($ch);$status=(int)curl_getinfo($ch,CURLINFO_HTTP_CODE);
   if($ok===false){$errno=curl_errno($ch);error_log('[Facturacion Sandbox] cURL '.$errno.': '.curl_error($ch));throw new DomainException('SUNAT BETA: error de conexión cURL '.$errno.' (TLS 1.2). '.match($errno){35,56=>'La conexión TLS fue interrumpida.',60,77=>'Revise los certificados de confianza CA de PHP.',28=>'Tiempo de espera agotado.',6=>'No se pudo resolver el dominio.',7=>'No se pudo establecer la conexión.',default=>'Consulte el registro de PHP/Apache.'});}
   if($status!==200)throw new DomainException('SUNAT BETA respondió HTTP '.$status.'.');
   if(!preg_match('/<(?:[\w.-]+:)?definitions(?:\s|>)/',$body)||!str_contains($body,'sendBill'))throw new DomainException('SUNAT BETA no devolvió un WSDL válido.');
  }finally{curl_close($ch);}
 }
 public const SERIES_FIELDS=['serie_factura'=>['Factura electrónica','F001','F','file-text'],'serie_boleta'=>['Boleta electrónica','B001','B','receipt'],'serie_nc'=>['Nota de crédito de factura','FC01','F','file-minus'],'serie_nd'=>['Nota de débito de factura','FD01','F','file-plus'],'serie_nc_boleta'=>['Nota de crédito de boleta','BC01','B','file-minus'],'serie_nd_boleta'=>['Nota de débito de boleta','BD01','B','file-plus'],'recibo_caja'=>['Recibo de caja','GEN001','GEN','receipt'],'recibo_farmacia'=>['Recibo de farmacia','FAR001','FAR','receipt']];
 public function seriesBranches():array {
  return $this->query('SELECT id_sede,nombre,codigo FROM sedes WHERE clinica_id=? AND id_sede=? AND estado=1 AND deleted_at IS NULL ORDER BY nombre,id_sede',[$this->c,$this->s])->fetchAll(PDO::FETCH_ASSOC);
 }
 public function seriesCatalog():array {
  $rows=$this->query('SELECT f.*,s.nombre AS sucursal,s.codigo AS codigo_sede FROM facturacion_series f JOIN sedes s ON s.id_sede=f.sede_id AND s.clinica_id=f.clinica_id WHERE f.clinica_id=? AND f.sede_id=? ORDER BY f.modo,f.sede_id,f.tipo,f.id_serie',[$this->c,$this->s])->fetchAll(PDO::FETCH_ASSOC);
  foreach($rows as &$r){$r['label']=self::SERIES_FIELDS[$r['tipo']][0];$r['used']=$this->lastSeriesNumber($r['modo'],$r['serie']);$r['last']=max($r['used'],(int)$r['inicio']-1);$r['next']=$r['last']+1;}unset($r);return $rows;
 }
 public function saveSeries(array $d):void {
  $action=$d['action']??'';if(!in_array($action,['create','edit','toggle'],true))throw new DomainException('Operación inválida.');
  $this->db->beginTransaction();try{
   $this->query('SELECT id_clinica FROM clinicas WHERE id_clinica=? FOR UPDATE',[$this->c]);
   $id=(int)($d['id']??0);$old=$action==='create'?[]:($this->query('SELECT * FROM facturacion_series WHERE clinica_id=? AND sede_id=? AND id_serie=? FOR UPDATE',[$this->c,$this->s,$id])->fetch(PDO::FETCH_ASSOC)?:[]);
   if($action!=='create'&&!$old)throw new DomainException('Serie no encontrada.');
   if($action==='toggle'){$v=$old;$v['estado']=1-(int)$old['estado'];}
   else {if(isset($d['sede_id']) && (string)$d['sede_id'] !== (string)$this->s)throw new DomainException('La sucursal debe coincidir con la sede activa.');$v=['sede_id'=>$this->s,'modo'=>$d['modo']??'','tipo'=>$d['tipo']??'','serie'=>strtoupper(trim((string)($d['serie']??''))),'inicio'=>filter_var($d['inicio']??null,FILTER_VALIDATE_INT),'estado'=>($d['estado']??'')==='1'?1:0];}
    $internal=in_array($v['tipo'],['recibo_caja','recibo_farmacia'],true);
   if(!$internal || ($old && $old['modo']!=='INTERNO'))$this->requireIntegration();
   if(!in_array($v['modo'],$internal?['INTERNO']:['BETA','PRODUCCION'],true)||!isset(self::SERIES_FIELDS[$v['tipo']])||!preg_match('/^'.self::SERIES_FIELDS[$v['tipo']][2].($internal?'[0-9]{3,7}':'[A-Z0-9]{3}').'$/D',$v['serie'])||$v['inicio']<1||$v['inicio']>99999999)throw new DomainException('Revise la serie, tipo, ambiente y correlativo inicial.');
   if(!$this->query('SELECT 1 FROM sedes WHERE clinica_id=? AND id_sede=? AND estado=1 AND deleted_at IS NULL',[$this->c,$v['sede_id']])->fetchColumn())throw new DomainException('Sucursal inválida.');
   if($old&&($old['modo']==='INTERNO'?(int)$old['ultimo_interno']:$this->lastSeriesNumber($old['modo'],$old['serie']))>0){foreach(['sede_id','modo','tipo','serie','inicio'] as $k)if((string)$old[$k] !== (string)$v[$k])throw new DomainException('Una serie utilizada solo admite cambios de estado.');}
   if($this->query('SELECT 1 FROM facturacion_series WHERE clinica_id=? AND modo=? AND serie=? AND id_serie<>?',[$this->c,$v['modo'],$v['serie'],$id])->fetchColumn())throw new DomainException('La serie ya existe en este ambiente.');
   if((!$old||$old['serie']!==$v['serie']||$old['modo']!==$v['modo'])&&$this->lastSeriesNumber($v['modo'],$v['serie'])>0)throw new DomainException('La serie tiene numeración histórica y no puede reasignarse.');
   if($v['estado']&&$this->query('SELECT 1 FROM facturacion_series WHERE clinica_id=? AND sede_id=? AND modo=? AND tipo=? AND estado=1 AND id_serie<>?',[$this->c,$v['sede_id'],$v['modo'],$v['tipo'],$id])->fetchColumn())throw new DomainException('Desactive primero la serie activa de este tipo, ambiente y sucursal.');
   $values=[$v['sede_id'],$v['modo'],$v['tipo'],$v['serie'],$v['inicio'],$v['estado']];
   if($action==='create'){$this->query('INSERT INTO facturacion_series(sede_id,modo,tipo,serie,inicio,estado,clinica_id) VALUES(?,?,?,?,?,?,?)',array_merge($values,[$this->c]));$id=(int)$this->db->lastInsertId();}
   else $this->query('UPDATE facturacion_series SET sede_id=?,modo=?,tipo=?,serie=?,inicio=?,estado=? WHERE clinica_id=? AND sede_id=? AND id_serie=?',array_merge($values,[$this->c,$this->s,$id]));
   $this->audit('GESTIONAR_SERIE',$id,['accion'=>$action,'anterior'=>$old,'nuevo'=>$v]);$this->db->commit();
  }catch(Throwable $e){$this->db->rollBack();throw $e;}
 }
 private function activeSeries(string $mode,string $type):array {
  $r=$this->query('SELECT * FROM facturacion_series WHERE clinica_id=? AND sede_id=? AND modo=? AND tipo=? AND estado=1',[$this->c,$this->s,$mode,$type])->fetch(PDO::FETCH_ASSOC);
  if(!$r)throw new DomainException('Configure una serie activa para este comprobante y sucursal.');return $r;
 }
 private function lastSeriesNumber(string $mode,string $series):int {
  if($series==='')return 0;
  if($mode==='INTERNO')return (int)$this->query("SELECT COALESCE(MAX(ultimo_interno),0) FROM facturacion_series WHERE clinica_id=? AND modo='INTERNO' AND serie=?",[$this->c,$series])->fetchColumn();
  if($mode==='BETA')return max((int)$this->query('SELECT COALESCE(MAX(numero),0) FROM facturacion_pruebas_beta WHERE clinica_id=? AND serie=?',[$this->c,$series])->fetchColumn(),(int)$this->query('SELECT COALESCE(MAX(numero),0) FROM facturacion_resumen_beta_detalle WHERE clinica_id=? AND serie=?',[$this->c,$series])->fetchColumn());
  return (int)$this->query("SELECT COALESCE(MAX(CAST(numero AS UNSIGNED)),0) FROM comprobantes WHERE clinica_id=? AND serie=? AND tipo_comprobante<>'RECIBO' AND numero REGEXP '^[0-9]+$'",[$this->c,$series])->fetchColumn();
 }
 public function save(array $d,array $file):void {
  $this->requireIntegration();
  $mode=($d['modo']??'')==='PRODUCCION'?'PRODUCCION':'BETA';$enable=($d['estado']??'')==='1';
  if($mode==='PRODUCCION'&&$enable)throw new DomainException('Producción bloqueada hasta validar el flujo tributario integral.');
  $get=static fn($k)=>trim(is_string($d[$k]??null)?$d[$k]:'');
  $ruc=$get('ruc');$razon=$get('razon_social');$dir=$get('direccion_fiscal');$ubi=$get('ubigeo');
  if(!preg_match('/^\d{11}$/D',$ruc)||$razon===''||mb_strlen($razon)>200||$dir===''||mb_strlen($dir)>250||!preg_match('/^\d{6}$/D',$ubi))throw new DomainException('Revise los datos fiscales y ubigeo.');
  $this->db->beginTransaction();try{
   $this->query('SELECT id_clinica FROM clinicas WHERE id_clinica=? FOR UPDATE',[$this->c]);
   $this->requireIntegration();
   $old=$this->config($mode);
   [$f,$b,$nc,$nd]=array_map(static fn($k)=>$old[$k]??null,array_keys(self::SERIES_FIELDS));
   $cert=$old['certificado_encrypted']??null;$creds=$old['credenciales_encrypted']??null;
   if(($d['generate_cert']??'')==='1'){
    if($mode!=='BETA')throw new DomainException('La generación de certificados solo está permitida en Sandbox.');
    if($cert)throw new DomainException('Ya existe un certificado guardado. No se reemplazará automáticamente.');
    if(($file['error']??UPLOAD_ERR_NO_FILE)!==UPLOAD_ERR_NO_FILE)throw new DomainException('Retire el archivo seleccionado antes de generar un certificado.');
    $cert=$this->encrypt(self::generateBetaPem($ruc),'BETA','cert');
   }
   if(($file['error']??UPLOAD_ERR_NO_FILE)!==UPLOAD_ERR_NO_FILE){if($file['error']!==UPLOAD_ERR_OK||!is_uploaded_file($file['tmp_name'])||$file['size']>1048576)throw new DomainException('Certificado inválido (máximo 1 MB).');$raw=file_get_contents($file['tmp_name']);$parts=[];if(!openssl_pkcs12_read($raw,$parts,$get('cert_password'))||empty($parts['cert'])||empty($parts['pkey'])||!openssl_x509_check_private_key($parts['cert'],$parts['pkey']))throw new DomainException('Certificado o contraseña incorrectos.');$info=openssl_x509_parse($parts['cert']);if(!$info||$info['validTo_time_t']<=time()||$info['validFrom_time_t']>time())throw new DomainException('Certificado fuera de vigencia.');$cert=$this->encrypt($parts['cert']."\n".$parts['pkey'],$mode,'cert');}
   if($mode==='PRODUCCION'&&($get('sol_user')!==''||$get('sol_password')!=='')){if($get('sol_user')===''||$get('sol_password')==='')throw new DomainException('Ingrese usuario y contraseña SOL.');$creds=$this->encrypt(json_encode([$get('sol_user'),$get('sol_password')],JSON_THROW_ON_ERROR),$mode,'sol');}
   if($enable&&!$cert)throw new DomainException('Cargue un certificado de prueba antes de activar Sandbox.');
   // Las credenciales siguen siendo comunes al emisor; la activación es por sede.
   if($mode==='BETA')$this->query('UPDATE sede_facturacion_modalidad SET sandbox_activo=? WHERE clinica_id=? AND sede_id=? AND modalidad=\'INTEGRADA\'',[(int)$enable,$this->c,$this->s]);
   $this->query("INSERT INTO clinica_facturacion_config(clinica_id,ruc,razon_social,direccion_fiscal,ubigeo,serie_factura,serie_boleta,serie_nc,serie_nd,proveedor,modo,estado,credenciales_encrypted,certificado_encrypted) VALUES(?,?,?,?,?,?,?,?,?,'SUNAT',?,?,?,?) ON DUPLICATE KEY UPDATE ruc=VALUES(ruc),razon_social=VALUES(razon_social),direccion_fiscal=VALUES(direccion_fiscal),ubigeo=VALUES(ubigeo),estado=VALUES(estado),credenciales_encrypted=VALUES(credenciales_encrypted),certificado_encrypted=VALUES(certificado_encrypted)",[$this->c,$ruc,$razon,$dir,$ubi,$f,$b,$nc,$nd,$mode,(int)($mode==='BETA' && ($enable||!empty($old['estado']))),$creds,$cert]);
   $this->audit('CONFIGURAR_FACTURACION',(int)$this->config($mode)['id_config'],['modo'=>$mode,'estado'=>$enable]);$this->db->commit();
  }catch(Throwable $e){$this->db->rollBack();throw $e;}
 }
 public function disable():void {$this->saveBillingMode('INTERNA');}
 public function betaTests():array{$rows=$this->query('SELECT id_prueba,serie,numero,estado,codigo,mensaje,fecha,xml,xml IS NOT NULL tiene_xml,cdr IS NOT NULL tiene_cdr FROM facturacion_pruebas_beta WHERE clinica_id=? AND sede_id=? ORDER BY id_prueba DESC LIMIT 50',[$this->c,$this->s])->fetchAll(PDO::FETCH_ASSOC);foreach($rows as &$r){$r['es_factura']=false;$r['es_referencia']=false;$r['tipo_documento']='Comprobante electrónico';if(!empty($r['xml']))try{require_once __DIR__.'/SandboxPdfService.php';$doc=new DOMDocument();if($doc->loadXML($r['xml'],LIBXML_NONET|LIBXML_NOERROR|LIBXML_NOWARNING)&&!$doc->doctype){$r['tipo_documento']=SandboxPdfService::documentType($doc);$r['es_factura']=$r['tipo_documento']==='Factura electrónica';$r['es_referencia']=in_array($r['tipo_documento'],['Factura electrónica','Boleta electrónica'],true);}}catch(DomainException $e){}unset($r['xml']);}unset($r);return $rows;}
 public function artifact(int $id,string $kind):?string {$field=$kind==='cdr'?'cdr':'xml';$r=$this->query("SELECT $field FROM facturacion_pruebas_beta WHERE id_prueba=? AND clinica_id=? AND sede_id=?",[$id,$this->c,$this->s])->fetchColumn();return is_string($r)?$r:null;}
 public function testRow(int $id):array {return $this->query('SELECT * FROM facturacion_pruebas_beta WHERE id_prueba=? AND clinica_id=? AND sede_id=?',[$id,$this->c,$this->s])->fetch(PDO::FETCH_ASSOC)?:[];}
 private function xmlValue(string $xml,string $path):string { $doc=new DOMDocument();if(!$doc->loadXML($xml,LIBXML_NONET|LIBXML_NOERROR|LIBXML_NOWARNING)||$doc->doctype)throw new DomainException('XML no válido.');return (string)(new DOMXPath($doc))->evaluate('string('.$path.')'); }
 private function issuer(string $xml):string {return $this->xmlValue($xml,'/*/*[local-name()="AccountingSupplierParty"]//*[local-name()="PartyIdentification"]/*[local-name()="ID"]');}
 private function clientForTest(array $cfg,string $type):object {return (new \Greenter\Model\Client\Client())->setTipoDoc($type==='03'?'1':'6')->setNumDoc($type==='03'?'00000000':$cfg['ruc'])->setRznSocial('CLIENTE FICTICIO DE PRUEBA');}
 private function see(array $cfg):object {if(!is_file(__DIR__.'/../../vendor/autoload.php'))throw new DomainException('Instale Greenter mediante Composer.');require_once __DIR__.'/../../vendor/autoload.php';if(!class_exists(\Greenter\See::class))throw new DomainException('Instale Greenter mediante Composer.');$see=new \Greenter\See();$see->setService(self::BETA_ENDPOINT);$see->setCertificate($this->decrypt($cfg['certificado_encrypted'],'BETA','cert'));$see->setClaveSOL($cfg['ruc'],'MODDATOS','moddatos');return $see;}
 private function betaSoap(string $ruc):\Greenter\Ws\Services\SoapClient {
  $context=stream_context_create(['ssl'=>['crypto_method'=>STREAM_CRYPTO_METHOD_TLSv1_2_CLIENT,'verify_peer'=>true,'verify_peer_name'=>true,'allow_self_signed'=>false],'http'=>['timeout'=>30]]);
  $soap=new \Greenter\Ws\Services\SoapClient('', ['stream_context'=>$context,'connection_timeout'=>10,'keep_alive'=>false]);
  $soap->setService(self::BETA_ENDPOINT);$soap->setCredentials($ruc.'MODDATOS','moddatos');return $soap;
 }
 private static function testCompany(array $cfg):\Greenter\Model\Company\Company {
  return (new \Greenter\Model\Company\Company())->setRuc($cfg['ruc'])->setRazonSocial($cfg['razon_social'])->setNombreComercial($cfg['razon_social'])->setAddress((new \Greenter\Model\Company\Address())->setUbigueo($cfg['ubigeo'])->setDireccion($cfg['direccion_fiscal'])->setCodLocal('0000'));
 }
 private function testInvoice(array $cfg,string $type,string $series,int $num,DateTime $date,string $profile,mixed $productCode=null):\Greenter\Model\Sale\Invoice {
  $tot=$profile==='discount'?TributosElectronicos::discountedFixture():TributosElectronicos::fixture($profile==='mixed');$items=[];
  require_once __DIR__.'/SunatProductCatalog.php';$catalog=new SunatProductCatalog($this->db);
  foreach($tot['lines'] as $i=>$line){$item=TributosElectronicos::detail($line);if($i===0){$catalog->apply($item,$productCode);if($productCode!==null&&$productCode!=='')$item->setDescripcion($catalog->description($productCode).' — PRUEBA SIN VALIDEZ TRIBUTARIA');}$items[]=$item;}
  $invoice=(new \Greenter\Model\Sale\Invoice())->setUblVersion('2.1')->setTipoOperacion('0101')->setTipoDoc($type)->setSerie($series)->setCorrelativo((string)$num)->setFechaEmision($date)->setFormaPago(new \Greenter\Model\Sale\FormaPagos\FormaPagoContado())->setTipoMoneda('PEN')->setCompany(self::testCompany($cfg))->setClient($this->clientForTest($cfg,$type))->setDetails($items)->setLegends([(new \Greenter\Model\Sale\Legend())->setCode('1000')->setValue(match($profile){'mixed'=>'CIENTO SESENTA Y OCHO CON 00/100 SOLES','discount'=>'CIENTO SEIS CON 20/100 SOLES',default=>'CIENTO DIECIOCHO CON 00/100 SOLES'})]);
  TributosElectronicos::applyTotals($invoice,$tot);return $invoice;
 }
 public function summaryRows():array {
  return $this->query('SELECT r.id,r.identificador,r.fecha,r.estado,r.ticket,r.codigo,r.mensaje,r.xml IS NOT NULL AND OCTET_LENGTH(r.xml)>0 tiene_xml,r.cdr IS NOT NULL AND OCTET_LENGTH(r.cdr)>0 tiene_cdr,(SELECT GROUP_CONCAT(CONCAT(d.serie,\'-\',LPAD(d.numero,8,\'0\')) ORDER BY d.numero SEPARATOR \', \') FROM facturacion_resumen_beta_detalle d WHERE d.resumen_id=r.id AND d.clinica_id=r.clinica_id AND d.sede_id=r.sede_id) documentos FROM facturacion_resumen_beta r WHERE r.clinica_id=? AND r.sede_id=? ORDER BY r.id DESC LIMIT 20',[$this->c,$this->s])->fetchAll(PDO::FETCH_ASSOC);
 }
 public function summaryArtifact(int $id,string $kind):?string {
  if(!in_array($kind,['xml','cdr'],true))return null;
  $v=$this->query('SELECT '.$kind.' FROM facturacion_resumen_beta WHERE id=? AND clinica_id=? AND sede_id=?',[$id,$this->c,$this->s])->fetchColumn();return is_string($v)?$v:null;
 }
 /** Creates two new fictional boletas for the summary route only. No individual sends. */
 public function sendSummaryTest(string $request):void {
  if(!preg_match('/^[a-f0-9]{32}$/D',$request))throw new DomainException('Solicitud de resumen inválida.');
  $this->requireIntegration();if(!$this->sandboxEnabled())throw new DomainException('Active Sandbox.');
  require_once __DIR__.'/ResumenBetaModel.php';
  $this->db->beginTransaction();try{
   $this->query('SELECT id_clinica FROM clinicas WHERE id_clinica=? FOR UPDATE',[$this->c]);
   $cfg=$this->config('BETA');if(!$this->sandboxEnabled()||empty($cfg['certificado_encrypted']))throw new DomainException('Configure el certificado y active Sandbox.');
   if($this->query('SELECT id FROM facturacion_resumen_beta WHERE clinica_id=? AND sede_id=? AND solicitud=?',[$this->c,$this->s,$request])->fetchColumn())throw new DomainException('Esta solicitud ya fue registrada. Consulte el historial.');
   $date=new DateTime('now',new DateTimeZone('America/Lima'));$day=$date->format('Y-m-d');
   $seq=(int)$this->query('SELECT COALESCE(MAX(correlativo),0) FROM facturacion_resumen_beta WHERE clinica_id=? AND fecha=?',[$this->c,$day])->fetchColumn()+1;
   $active=$this->activeSeries('BETA','serie_boleta');$series=$active['serie'];$num=max((int)$active['inicio'],$this->lastSeriesNumber('BETA',$series)+1);
   if($num+1>99999999)throw new DomainException('Serie de boletas agotada.');
   $see=$this->see($cfg);$docs=[];$details=[];
   foreach(['simple','mixed'] as $i=>$profile){$tot=TributosElectronicos::fixture($profile==='mixed');$n=$num+$i;$invoice=$this->testInvoice($cfg,'03',$series,$n,$date,$profile);$xml=$see->getXmlSigned($invoice);if(!is_string($xml)||$xml===''||$this->issuer($xml)!==$cfg['ruc'])throw new DomainException('No se pudo firmar la boleta de prueba.');$docs[]=[$n,$tot['total'],$xml];$details[]=ResumenBetaModel::detail($series,$n,$tot);}
   $summary=ResumenBetaModel::build(self::testCompany($cfg),$date,$seq,$details);$xml=$see->getXmlSigned($summary);if(!is_string($xml)||$xml==='')throw new DomainException('No se pudo firmar el resumen.');
   $identifier=$summary->getXmlId();if($this->xmlValue($xml,'/*/*[local-name()="ID"]')!==$identifier||$this->xmlValue($xml,'/*/*[local-name()="AccountingSupplierParty"]/*[local-name()="CustomerAssignedAccountID"]')!==$cfg['ruc'])throw new DomainException('Resumen firmado inconsistente.');
   $this->query("INSERT INTO facturacion_resumen_beta(clinica_id,sede_id,usuario_id,ruc,fecha,correlativo,identificador,solicitud,estado,xml) VALUES(?,?,?,?,?,?,?,?,'ENVIANDO',?)",[$this->c,$this->s,$this->u,$cfg['ruc'],$day,$seq,$identifier,$request,$xml]);$id=(int)$this->db->lastInsertId();
   foreach($docs as [$n,$total,$doc])$this->query('INSERT INTO facturacion_resumen_beta_detalle(resumen_id,clinica_id,sede_id,serie,numero,total,xml) VALUES(?,?,?,?,?,?,?)',[$id,$this->c,$this->s,$series,$n,$total,$doc]);
   $this->audit('CREAR_RESUMEN_BETA',$id,['identificador'=>$identifier,'cantidad'=>count($docs)],'RESUMEN_ELECTRONICO');$this->db->commit();
  }catch(Throwable $e){if($this->db->inTransaction())$this->db->rollBack();throw $e;}
  try{
   $sender=new \Greenter\Ws\Services\SummarySender();$sender->setClient($this->betaSoap($cfg['ruc']));$result=$sender->send($summary->getName(),$xml);$ticket=$result?->isSuccess()?(string)$result->getTicket():'';
   if($ticket===''||strlen($ticket)>80)throw new DomainException('No se obtuvo un ticket válido. No reenvíe sin comprobar el estado.');
   $this->query("UPDATE facturacion_resumen_beta SET estado='PENDIENTE',ticket=?,mensaje='Ticket registrado. Consulte el estado para recuperar el CDR.' WHERE id=? AND clinica_id=? AND sede_id=? AND estado='ENVIANDO'",[$ticket,$id,$this->c,$this->s]);
  }catch(Throwable $e){$this->query("UPDATE facturacion_resumen_beta SET estado='ERROR',mensaje='Envío indeterminado sin ticket registrado. No repetir automáticamente.' WHERE id=? AND clinica_id=? AND sede_id=? AND estado='ENVIANDO'",[$id,$this->c,$this->s]);throw new DomainException('No se pudo confirmar el ticket del resumen. Consulte el historial.');}
 }
 public function pollSummary(int $id):void {
  $this->requireIntegration();if(!$this->sandboxEnabled())throw new DomainException('Active Sandbox.');
  $row=$this->query('SELECT * FROM facturacion_resumen_beta WHERE id=? AND clinica_id=? AND sede_id=?',[$id,$this->c,$this->s])->fetch(PDO::FETCH_ASSOC);
  $cfg=$this->config('BETA');if(!$row||$row['estado']!=='PENDIENTE'||empty($row['ticket'])||$row['ruc']!==($cfg['ruc']??null))throw new DomainException('El resumen no tiene un ticket pendiente de esta sede y emisor.');
  require_once __DIR__.'/../../vendor/autoload.php';require_once __DIR__.'/ResumenBetaModel.php';
  try{$ext=new \Greenter\Ws\Services\ExtService();$ext->setClient($this->betaSoap($row['ruc']));$result=ResumenBetaModel::result($ext->getStatus($row['ticket']),$row['identificador']);}
  catch(Throwable $e){throw new DomainException('No se pudo consultar el ticket. Se conserva el estado pendiente.');}
  $this->query("UPDATE facturacion_resumen_beta SET estado=?,codigo=?,mensaje=?,cdr=? WHERE id=? AND clinica_id=? AND sede_id=? AND estado='PENDIENTE'",[$result['estado'],mb_substr($result['codigo'],0,50),mb_substr($result['mensaje'],0,500),$result['cdr'],$id,$this->c,$this->s]);
 }
 public function retryTest(int $id):void {
  $this->requireIntegration();$cfg=$this->config('BETA');if(!$this->sandboxEnabled()||empty($cfg['certificado_encrypted']))throw new DomainException('Active Sandbox.');$see=$this->see($cfg);$r=$this->testRow($id);if(!$r||$r['estado']!=='ERROR'||empty($r['xml'])||!empty($r['cdr'])||$this->issuer($r['xml'])!==$cfg['ruc'])throw new DomainException('La prueba no admite reenvío.');
  $q=$this->query("UPDATE facturacion_pruebas_beta SET estado='ENVIANDO' WHERE id_prueba=? AND clinica_id=? AND sede_id=? AND estado='ERROR' AND cdr IS NULL",[$id,$this->c,$this->s]);if($q->rowCount()!==1)throw new DomainException('La prueba ya está siendo procesada.');$this->transmit($r['xml'],$id);
 }
 /** Validate the one-document rule before storing or transmitting a note. */
 public static function validateNoteXml(string $xml,?array $reference=null):void {
  $doc=new DOMDocument();
  if(!$doc->loadXML($xml,LIBXML_NONET|LIBXML_NOERROR|LIBXML_NOWARNING)||$doc->doctype)throw new DomainException('XML de nota inválido.');
  $xp=new DOMXPath($doc);
  $v=static fn(string $p):string=>trim((string)$xp->evaluate('string('.$p.')'));
  $path='/*/*[local-name()="BillingReference"]/*[local-name()="InvoiceDocumentReference"]';
  $dis='/*/*[local-name()="DiscrepancyResponse"]';
  if(!in_array($doc->documentElement->localName,['CreditNote','DebitNote'],true)||$xp->query('/*/*[local-name()="BillingReference"]')->length!==1||$xp->query($path)->length!==1||$xp->query($dis)->length!==1||$xp->query($path.'/*[local-name()="ID"]')->length!==1||$xp->query($path.'/*[local-name()="DocumentTypeCode"]')->length!==1)throw new DomainException('Cada nota debe modificar un único comprobante.');
  $id=$v($path.'/*[local-name()="ID"]');$type=$v($path.'/*[local-name()="DocumentTypeCode"]');$noteId=$v('/*/*[local-name()="ID"]');
  if(!in_array($type,['01','03'],true)||!preg_match('/^'.($type==='01'?'F':'B').'[A-Z0-9]{3}-[0-9]{1,8}$/D',$id)||$v($dis.'/*[local-name()="ReferenceID"]')!==$id||!preg_match('/^'.($type==='01'?'F':'B').'[A-Z0-9]{3}-[0-9]{1,8}$/D',$noteId))throw new DomainException('La referencia o serie de la nota no coincide con el comprobante afectado.');
  if($reference!==null&&($id!==$reference['xml_id']||$type!==$reference['document_type']))throw new DomainException('La nota no coincide con el comprobante original.');
 }
 private function transmit(string $xml,int $id):void {try {
   $row=$this->testRow($id);$cfg=$this->config('BETA');$issuer=$this->issuer($xml);
   $type=$this->xmlValue($xml,'/*/*[local-name()="InvoiceTypeCode"]');
   if($type===''){$root=$this->xmlValue($xml,'local-name(/*)');$type=match($root){'CreditNote'=>'07','DebitNote'=>'08',default=>''};}
   if(!$row||$issuer!==$cfg['ruc']||!in_array($type,['01','03','07','08'],true))throw new DomainException('Documento de prueba inválido para envío.');
   if(in_array($type,['07','08'],true))self::validateNoteXml($xml);
   $soap=$this->betaSoap($issuer);
   $sender=new \Greenter\Ws\Services\BillSender();$sender->setClient($soap);
   $documentId=$this->xmlValue($xml,'/*/*[local-name()="ID"]');
   if(!preg_match('/^[FB][A-Z0-9]{3}-[0-9]+$/D',$documentId)||($type==='01'&&$documentId[0]!=='F')||($type==='03'&&$documentId[0]!=='B'))throw new DomainException('Identificador del comprobante inválido.');
   $result=$sender->send($issuer.'-'.$type.'-'.$documentId,$xml);$cdr=null;$code='';$message='';$state='ERROR';
   if($result->isSuccess()&&$result->getCdrResponse()){$response=$result->getCdrResponse();$code=(string)$response->getCode();$message=$response->getDescription();$cdr=$result->getCdrZip();$state=$code==='0'?'ACEPTADO':'RECHAZADO';if($state==='ACEPTADO'&&$response->getNotes())$state='OBSERVADO';}else{$error=$result->getError();$code=(string)$error->getCode();$message=$error->getMessage();}
   $this->query('UPDATE facturacion_pruebas_beta SET estado=?,cdr=?,codigo=?,mensaje=? WHERE id_prueba=? AND clinica_id=? AND sede_id=?',[$state,$cdr,mb_substr($code,0,50),mb_substr($message,0,500),$id,$this->c,$this->s]);
  }catch(Throwable $e){$this->query("UPDATE facturacion_pruebas_beta SET estado='ERROR',mensaje='Respuesta indeterminada. Verifique antes de reenviar.' WHERE id_prueba=? AND clinica_id=? AND sede_id=?",[$id,$this->c,$this->s]);throw new DomainException('No se completó la prueba. Consulte el historial de Sandbox.');}}

 /** Accepted Sandbox invoice, read from the existing electronic-document history. */
 public function cajaBetaReference(int $id,bool $lock=false):array {
  $row=$this->query("SELECT * FROM facturacion_pruebas_beta WHERE id_prueba=? AND clinica_id=? AND sede_id=? AND estado IN ('ACEPTADO','OBSERVADO') AND codigo='0' AND xml IS NOT NULL AND cdr IS NOT NULL".($lock?' FOR UPDATE':''),[$id,$this->c,$this->s])->fetch(PDO::FETCH_ASSOC);
  if(!$row)throw new DomainException('Seleccione una factura o boleta electrónica aceptada en Sandbox de esta sede.');
  $doc=new DOMDocument();if(!$doc->loadXML($row['xml'],LIBXML_NONET|LIBXML_NOERROR|LIBXML_NOWARNING)||$doc->doctype||$doc->documentElement->localName!=='Invoice')throw new DomainException('El documento de referencia no es una factura o boleta electrónica válida.');
  $xp=new DOMXPath($doc);$v=static fn(string $p):string=>trim((string)$xp->evaluate('string('.$p.')'));
   $documentType=$v('/*/*[local-name()="InvoiceTypeCode"]');if(!in_array($documentType,['01','03'],true))throw new DomainException('Seleccione una factura o boleta electrónica.');
  $customer='/*/*[local-name()="AccountingCustomerParty"]//*[local-name()="PartyIdentification"]/*[local-name()="ID"]';
  $patient=$v('/*/*[local-name()="AccountingCustomerParty"]//*[local-name()="RegistrationName"]');
  $idXml=$v('/*/*[local-name()="ID"]');
  if(!preg_match('/^([A-Z0-9]{4})-([0-9]{1,8})$/D',$idXml,$parts)||$parts[1][0]!==($documentType==='01'?'F':'B')||$parts[1]!==$row['serie']||(int)$parts[2]!==(int)$row['numero'])throw new DomainException('La numeración de la referencia no coincide con su XML.');
  $total=$v('/*/*[local-name()="LegalMonetaryTotal"]/*[local-name()="PayableAmount"]');
  $tax=$v('/*/*[local-name()="TaxTotal"]/*[local-name()="TaxAmount"]');
  $base=$v('/*/*[local-name()="LegalMonetaryTotal"]/*[local-name()="LineExtensionAmount"]');
  $items=[];
  foreach($xp->query('/*/*[local-name()="InvoiceLine"]') as $line){
   $get=static fn(string $p):string=>trim((string)$xp->evaluate('string('.$p.')',$line));
   $items[]=['concepto'=>$get('./*[local-name()="Item"]/*[local-name()="Description"]'),'cantidad'=>$get('./*[local-name()="InvoicedQuantity"]'),'unidad'=>$get('./*[local-name()="InvoicedQuantity"]/@unitCode'),'precio_unitario'=>$get('./*[local-name()="PricingReference"]/*[local-name()="AlternativeConditionPrice"]/*[local-name()="PriceAmount"]'),'subtotal'=>$get('./*[local-name()="LineExtensionAmount"]'),'codigo_sunat'=>$get('./*[local-name()="Item"]/*[local-name()="CommodityClassification"]/*[local-name()="ItemClassificationCode"]'),'codigo_interno'=>$get('./*[local-name()="Item"]/*[local-name()="SellersItemIdentification"]/*[local-name()="ID"]'),'igv'=>$get('./*[local-name()="TaxTotal"]/*[local-name()="TaxAmount"]'),'tasa'=>$get('./*[local-name()="TaxTotal"]/*[local-name()="TaxSubtotal"]/*[local-name()="TaxCategory"]/*[local-name()="Percent"]'),'afectacion'=>$get('./*[local-name()="TaxTotal"]/*[local-name()="TaxSubtotal"]/*[local-name()="TaxCategory"]/*[local-name()="TaxExemptionReasonCode"]'),'tax_scheme'=>$get('./*[local-name()="TaxTotal"]/*[local-name()="TaxSubtotal"]/*[local-name()="TaxCategory"]/*[local-name()="TaxScheme"]/*[local-name()="ID"]'),'tax_count'=>(int)$xp->evaluate('count(./*[local-name()="TaxTotal"]/*[local-name()="TaxSubtotal"])',$line),'tax_base'=>$get('./*[local-name()="TaxTotal"]/*[local-name()="TaxSubtotal"]/*[local-name()="TaxableAmount"]'),'unit_net'=>$get('./*[local-name()="Price"]/*[local-name()="PriceAmount"]')];
  }
  if(!is_numeric($total)||!is_numeric($tax)||!is_numeric($base)||(float)$total<=0||!$items)throw new DomainException('El comprobante de referencia no contiene importes válidos.');
  return ['id_comprobante'=>-$id,'serie'=>$row['serie'],'numero'=>str_pad((string)$row['numero'],8,'0',STR_PAD_LEFT),'fecha'=>$row['fecha'],'paciente'=>$patient,'tipo_comprobante'=>$documentType==='01'?'FACTURA':'BOLETA','document_type'=>$documentType,'moneda'=>$v('/*/*[local-name()="DocumentCurrencyCode"]'),'total'=>$total,'subtotal'=>$base,'igv'=>$tax,'items'=>$items,'xml_id'=>$idXml,'ruc'=>$this->issuer($row['xml']),'cliente_tipo'=>$v($customer.'/@schemeID'),'cliente_numero'=>$v($customer),'has_adjustments'=>(int)$xp->evaluate('count(//*[local-name()="AllowanceCharge" or local-name()="PrepaidPayment" or local-name()="WithholdingTaxTotal"])')>0,'tax_count'=>(int)$xp->evaluate('count(/*/*[local-name()="TaxTotal"]/*[local-name()="TaxSubtotal"])'),'legend1000'=>$v('/*/*[local-name()="Note"][@languageLocaleID="1000"]')];
 }
 public static function validNoteCustomer(array $ref):bool {
  if(trim($ref['paciente'])==='')return false;
  $type=$ref['cliente_tipo'];$number=$ref['cliente_numero'];
  if($ref['document_type']==='01')return $type==='6'&&preg_match('/^\d{11}$/D',$number)===1;
  return match($type){'1'=>preg_match('/^\d{8}$/D',$number)===1,'6'=>preg_match('/^\d{11}$/D',$number)===1,'0','4','7'=>preg_match('/^[A-Za-z0-9]{1,15}$/D',$number)===1,default=>false};
 }
 /** Integer cents for supported Sandbox adjustments; mixed partial notes require explicit items. */
 public static function cajaBetaAmounts(array $ref,string $type,string $reason,string $amount,array $selection=[]):array {
  return TributosElectronicos::note($ref,$type,$reason,$amount,$selection);
 }
 /** Called under the clinic/reference lock; count drafts and historical signed credits once. */
 public function validateNoteBalance(array $ref,string $type,string $reason,int $amount,?int $exclude=null,array $selection=[]):void {
  if(!$this->db->inTransaction())throw new LogicException('Se requiere una transacción para reservar el importe.');
  $history=$this->noteHistory($ref,true,$exclude);
  NotaImportes::validate(NotaImportes::cents((string)$ref['total']),$type,$reason,$amount,$history);
  if($reason!=='01'&&!$selection&&count($ref['items'])===1)$selection=[0=>number_format($amount/100,2,'.','')];
  TributosElectronicos::validateSelection($ref,$type,$selection,$history);
 }
 private function noteHistory(array $ref,bool $lock=false,?int $exclude=null):array {
  $credits=$this->query("SELECT n.id,n.tipo,n.motivo,n.importe,n.partidas_json,'RESERVA' estado FROM caja_nota_borradores n WHERE n.clinica_id=? AND n.sede_id=? AND n.beta_reference_id=? AND n.beta_emision_id IS NULL AND n.id<>?".($lock?' FOR UPDATE':''),[$this->c,$this->s,-(int)$ref['id_comprobante'],$exclude??0])->fetchAll(PDO::FETCH_ASSOC);
  $history=$this->query("SELECT f.xml,f.estado,f.serie,f.numero,(SELECT n.partidas_json FROM caja_nota_borradores n WHERE n.beta_emision_id=f.id_prueba AND n.clinica_id=f.clinica_id AND n.sede_id=f.sede_id LIMIT 1) partidas_json FROM facturacion_pruebas_beta f WHERE f.clinica_id=? AND f.sede_id=? AND (estado<>'RECHAZADO' OR cdr IS NULL) AND xml IS NOT NULL AND (serie LIKE 'F%' OR serie LIKE 'B%')".($lock?' FOR UPDATE':''),[$this->c,$this->s])->fetchAll(PDO::FETCH_ASSOC);
  foreach($history as $row){$xml=$row['xml'];
   $root=$this->xmlValue($xml,'local-name(/*)');if(!in_array($root,['CreditNote','DebitNote'],true))continue;
   if($this->issuer($xml)!==$ref['ruc'])continue;
   $path='/*/*[local-name()="BillingReference"]/*[local-name()="InvoiceDocumentReference"]';
   $target=$this->xmlValue($xml,$path.'/*[local-name()="ID"]');
   if(!preg_match('/^([A-Z0-9]{4})-([0-9]{1,8})$/D',$target,$m)||$m[1]!==$ref['serie']||(int)$m[2]!== (int)$ref['numero'])continue;
   $credits[]=['partidas_json'=>$row['partidas_json'],'estado'=>$row['estado'],'documento'=>$row['serie'].'-'.str_pad((string)$row['numero'],8,'0',STR_PAD_LEFT),'tipo'=>$root==='CreditNote'?'07':'08','motivo'=>$this->xmlValue($xml,'/*/*[local-name()="DiscrepancyResponse"]/*[local-name()="ResponseCode"]'),'importe'=>$this->xmlValue($xml,'/*/*[local-name()="'.($root==='CreditNote'?'LegalMonetaryTotal':'RequestedMonetaryTotal').'"]/*[local-name()="PayableAmount"]')];
  }
  foreach($credits as &$credit){$credit['partidas']=json_decode($credit['partidas_json']??'[]',true,512,JSON_THROW_ON_ERROR);unset($credit['partidas_json']);}unset($credit);
  return $credits;
 }
 public function notePreview(int $reference,string $type):array {
  if(!$this->sandboxEnabled()||!in_array($type,['07','08'],true))throw new DomainException('Seleccione una nota en Sandbox activo.');
  $ref=$this->cajaBetaReference($reference);
  if($ref['ruc']!==($this->config('BETA')['ruc']??'')||!self::validNoteCustomer($ref))throw new DomainException('Referencia no elegible.');
  require_once __DIR__.'/CajaNotasService.php';
  $motives=(new CajaNotasService($this->db,$this->c,$this->s,$this->u,$type))->motives();
  if($ref['moneda']!=='PEN'||$ref['has_adjustments'])throw new DomainException('Esta referencia no está soportada: se requieren soles y operaciones sin descuentos ni otros ajustes.');
  $motives=array_intersect_key($motives,array_flip(TributosElectronicos::noteReasons($type,count($ref['items'])!==1)));
  $history=$this->noteHistory($ref);$balance=NotaImportes::summary(NotaImportes::cents((string)$ref['total']),$history);
  $series='';$warning='';try{$series=$this->activeSeries('BETA',self::noteSeriesType($type,$ref['document_type']))['serie'];}catch(DomainException $e){$warning=$e->getMessage();}
  if($history)unset($motives['01']);
  $partidas=[];if(count($ref['items'])>1){$balances=TributosElectronicos::lineBalances($ref,$history);foreach($ref['items'] as $i=>$line){$l=TributosElectronicos::line($line);$partidas[]=['id'=>$i,'concepto'=>$l['concepto'],'afectacion'=>$l['afectacion'],'total'=>number_format(($l['net']+$l['tax'])/100,2,'.',''),'saldo'=>number_format($balances[$i]/100,2,'.','')];}}
  if($type==='07'&&$balance['available']===0)$motives=[];
  if($balance['cancelled'])$warning='Existe una anulación registrada o reservada. Revise las notas de Caja; no elimine documentos enviados.';
  elseif($warning===''&&!$motives)$warning='No hay motivos disponibles para este comprobante o su saldo. Revise las partidas y los créditos anteriores.';
  return ['partidas'=>$partidas,'total'=>$ref['total'],'moneda'=>$ref['moneda'],'serie'=>$series,'motivos'=>$motives,'historial'=>$history,'saldo'=>number_format($balance['available']/100,2,'.',''),'bloqueado'=>$balance['cancelled']||$series===''||!$motives,'aviso'=>$warning];
 }
 private static function noteSeriesType(string $type,string $affected):string {return ($type==='07'?'serie_nc':'serie_nd').($affected==='03'?'_boleta':'');}
 /** Shared Greenter Note model, used by both the existing test screen and Caja. */
 private static function noteDocument(string $type,string $reference,string $reason,string $support,string $series,int $num,DateTime $date,string $currency,object $company,object $client,array $items,array $totals,array $legends=[],string $affectedType='01'):\Greenter\Model\Sale\Note {
  $doc=(new \Greenter\Model\Sale\Note())->setUblVersion('2.1')->setTipoDoc($type)->setTipDocAfectado($affectedType)->setNumDocfectado($reference)->setCodMotivo($reason)->setDesMotivo($support)->setSerie($series)->setCorrelativo((string)$num)->setFechaEmision($date)->setTipoMoneda($currency)->setCompany($company)->setClient($client)->setDetails($items)->setLegends($legends);
  TributosElectronicos::applyTotals($doc,$totals);return $doc;
 }
 /** Reuses the same certificate, series, historical storage and transport as Facturación. */
 public function emitCajaBetaNote(int $noteId,string $type):void {
  $this->requireIntegration();if(!$this->sandboxEnabled())throw new DomainException('Active Sandbox en Facturación.');
  $this->db->beginTransaction();
  try {
   $this->query('SELECT id_clinica FROM clinicas WHERE id_clinica=? FOR UPDATE',[$this->c]);
   $cfg=$this->config('BETA');if(!$this->sandboxEnabled()||empty($cfg['certificado_encrypted']))throw new DomainException('Configure el certificado y active Sandbox.');
   $note=$this->query('SELECT * FROM caja_nota_borradores WHERE id=? AND clinica_id=? AND sede_id=? AND tipo=? FOR UPDATE',[$noteId,$this->c,$this->s,$type])->fetch(PDO::FETCH_ASSOC);
   if(!$note||empty($note['beta_reference_id'])||!empty($note['beta_emision_id'])||$note['comprobante_id']!==null)throw new DomainException('La nota no admite una nueva emisión.');
   $ref=$this->cajaBetaReference((int)$note['beta_reference_id'],true);
   if($ref['ruc']!==$cfg['ruc']||!self::validNoteCustomer($ref))throw new DomainException('El comprobante no pertenece al emisor Sandbox configurado o su cliente no es válido.');
   $selection=json_decode($note['partidas_json']??'[]',true,512,JSON_THROW_ON_ERROR);
   $tot=self::cajaBetaAmounts($ref,$type,$note['motivo'],(string)$note['importe'],$selection);
   $this->validateNoteBalance($ref,$type,$note['motivo'],NotaImportes::cents((string)$note['importe']),$noteId,$selection);
   $seriesType=self::noteSeriesType($type,$ref['document_type']);$active=$this->activeSeries('BETA',$seriesType);$series=$active['serie'];$num=max((int)$active['inicio'],$this->lastSeriesNumber('BETA',$series)+1);
   if(!preg_match('/^'.($ref['document_type']==='03'?'B':'F').'[A-Z0-9]{3}$/D',$series)||$num>99999999)throw new DomainException('Configure una serie de notas válida.');
   $see=$this->see($cfg);
   $company=self::testCompany($cfg);
   $client=(new \Greenter\Model\Client\Client())->setTipoDoc($ref['cliente_tipo'])->setNumDoc($ref['cliente_numero'])->setRznSocial($ref['paciente']);
   require_once __DIR__.'/SunatProductCatalog.php';$catalog=new SunatProductCatalog($this->db);$items=[];
   foreach($tot['lines'] as $line){$item=TributosElectronicos::detail($line);$catalog->apply($item,$line['codigo_sunat']?:null);$items[]=$item;}
   $date=new DateTime('now',new DateTimeZone('America/Lima'));$legends=[];
   if((float)$ref['total']===$tot['total']&&$ref['legend1000']!=='')$legends[]=(new \Greenter\Model\Sale\Legend())->setCode('1000')->setValue($ref['legend1000']);
   $document=self::noteDocument($type,$ref['xml_id'],$note['motivo'],$note['sustento'],$series,$num,$date,$ref['moneda'],$company,$client,$items,$tot,$legends,$ref['document_type']);
   // Sign before reserving and linking the document. No call to SUNAT inside the transaction.
   $xml=$see->getXmlSigned($document);
   if(!is_string($xml)||$xml===''||$this->issuer($xml)!==$cfg['ruc'])throw new DomainException('El XML firmado no coincide con el emisor.');
   self::validateNoteXml($xml,$ref);
   $this->query("INSERT INTO facturacion_pruebas_beta(clinica_id,sede_id,usuario_id,serie,numero,estado,xml,fecha) VALUES(?,?,?,?,?,'ENVIANDO',?,?)",[$this->c,$this->s,$this->u,$series,$num,$xml,$date->format('Y-m-d H:i:s')]);$id=(int)$this->db->lastInsertId();
   $this->query('UPDATE caja_nota_borradores SET beta_emision_id=? WHERE id=? AND clinica_id=? AND sede_id=? AND tipo=? AND beta_emision_id IS NULL',[$id,$noteId,$this->c,$this->s,$type]);
   $this->audit('EMITIR_NOTA_CAJA_BETA',$id,['nota_id'=>$noteId,'referencia_id'=>(int)$note['beta_reference_id'],'tipo'=>$type,'serie'=>$series,'numero'=>$num],'NOTA_ELECTRONICA');
   $this->db->commit();
  }catch(Throwable $e){if($this->db->inTransaction())$this->db->rollBack();throw $e;}
  // Existing transport stores the genuine response and CDR, including ambiguous errors.
  $this->transmit($xml,$id);
 }
 public function sendTest(string $type='01',int $reference=0,mixed $productCode=null,string $profile='simple',array $noteData=[]):void {
  if(!in_array($profile,['simple','mixed','discount'],true))throw new DomainException('Escenario de prueba inválido.');
  require_once __DIR__.'/SunatProductCatalog.php';
  $catalog=new SunatProductCatalog($this->db);
  try {$productCode=$catalog->validate($productCode);}catch(InvalidArgumentException $e){throw new DomainException($e->getMessage());}
  if(!in_array($type,['01','03','07','08'],true))throw new DomainException('Tipo de comprobante inválido.');
  $this->requireIntegration();
  if(in_array($type,['07','08'],true)){
   require_once __DIR__.'/CajaNotasService.php';
   if(!$this->sandboxEnabled())throw new DomainException('Active Sandbox.');
   $ref=$this->cajaBetaReference($reference);
   $notes=new CajaNotasService($this->db,$this->c,$this->s,$this->u,$type);
   $this->activeSeries('BETA',self::noteSeriesType($type,$ref['document_type']));
   $id=$notes->save(-$reference,$noteData,null,true);
   try{$notes->emitBeta($id);}catch(Throwable $e){
    // A linked electronic record is never deleted, even if the response is uncertain.
    try{$notes->discardUnissuedTest($id,-$reference,$noteData);}catch(Throwable $cleanup){error_log('Sandbox: no se pudo liberar borrador '.$id.' ('.get_class($cleanup).')');}
    throw $e;
   }return;
  }
  if(!is_file(__DIR__.'/../../vendor/autoload.php'))throw new DomainException('Instale Greenter mediante Composer.');require_once __DIR__.'/../../vendor/autoload.php';if(!class_exists(\Greenter\See::class))throw new DomainException('Instale Greenter mediante Composer antes de realizar pruebas.');
  $this->db->beginTransaction();try{
   $this->query('SELECT id_clinica FROM clinicas WHERE id_clinica=? FOR UPDATE',[$this->c]);$cfg=$this->config('BETA');if(!$this->sandboxEnabled()||empty($cfg['certificado_encrypted']))throw new DomainException('Active Sandbox y configure su certificado.');
   $pem=$this->decrypt($cfg['certificado_encrypted'],'BETA','cert');$active=$this->activeSeries('BETA',$type==='01'?'serie_factura':'serie_boleta');$series=$active['serie'];$num=max((int)$active['inicio'],$this->lastSeriesNumber('BETA',$series)+1);if($num>99999999)throw new DomainException('Serie agotada.');
   $this->query("INSERT INTO facturacion_pruebas_beta(clinica_id,sede_id,usuario_id,serie,numero,estado) VALUES(?,?,?,?,?,'PENDIENTE')",[$this->c,$this->s,$this->u,$series,$num]);$id=(int)$this->db->lastInsertId();$this->db->commit();
  }catch(Throwable $e){$this->db->rollBack();throw $e;}
  try {
   $see=new \Greenter\See();$see->setService(self::BETA_ENDPOINT);$see->setCertificate($pem);$see->setClaveSOL($cfg['ruc'],'MODDATOS','moddatos');
   $invoice=$this->testInvoice($cfg,$type,$series,$num,new DateTime('now',new DateTimeZone('America/Lima')),$profile,$productCode);

   $xml=$see->getXmlSigned($invoice);$this->query("UPDATE facturacion_pruebas_beta SET xml=?,estado='ENVIANDO' WHERE id_prueba=? AND clinica_id=? AND sede_id=?",[$xml,$id,$this->c,$this->s]);
   $this->transmit($xml,$id);
  }catch(Throwable $e){$this->query("UPDATE facturacion_pruebas_beta SET estado='ERROR',mensaje='Fallo local o respuesta indeterminada. Revise la configuración; no reenviar automáticamente.' WHERE id_prueba=? AND clinica_id=? AND sede_id=?",[$id,$this->c,$this->s]);throw new DomainException('No se completó la prueba. Consulte el historial de Sandbox.');}
 }
}
