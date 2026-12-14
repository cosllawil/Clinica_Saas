<?php
declare(strict_types=1);
require_once __DIR__.'/../Repositories/ReniecRepository.php';
require_once __DIR__.'/CajaAdministracionService.php';
require_once __DIR__.'/../Core/Database.php';
final class ReniecService {
    public const PROVIDERS=['NINGUNO'=>'Sin API','MASITAPREX'=>'MasitaPrex','BASICA'=>'Hospital Santa Rosa','VESALIO'=>'Vesalio'];
    public static function available(string $provider): bool {
        return match($provider) {
            'MASITAPREX'=>trim((string)($_ENV['RENIEC_API_KEY']??''))!=='',
            // No se habilita un servicio de terceros sin autorización y configuración del operador.
            'BASICA'=>($_ENV['RENIEC_BASIC_AUTHORIZED']??'')==='1' && filter_var($_ENV['RENIEC_BASIC_URL']??'',FILTER_VALIDATE_URL)!==false && parse_url($_ENV['RENIEC_BASIC_URL'],PHP_URL_SCHEME)==='https',
            'VESALIO'=>($_ENV['RENIEC_VESALIO_AUTHORIZED']??'')==='1',
            default=>false
        };
    }
    private static function context(): array {
        return [(int)($_SESSION['clinica_id']??0),(int)($_SESSION['sede_id']??0),(int)($_SESSION['usuario_id']??0)];
    }
    public static function provider(): string {
        [$c,$s,$u]=self::context(); $db=Database::connection();
        if(!$c||!$s||!$u||!CajaAdministracionService::hasSede($db,$c,$s,$u)) return 'NINGUNO';
        try { $provider=(new ReniecRepository($db))->provider($c,$s); if ($provider==='BASICA' && !self::available($provider)) error_log('[RENIEC] BASICA: configuración no habilitada o URL inválida'); return self::available($provider)?$provider:'NINGUNO'; }
        catch(PDOException $e) { return 'NINGUNO'; }
    }
    private const FIELDS=['nuDni','preNombres','apePaterno','apeMaterno','feNacimiento','sexo','estadoCivil','desDireccion','depaDireccion','departamento','provDireccion','distDireccion','email','telefono','estatura','digitoVerificador','nombreCompleto','gradoInstruccion','feEmision','feCaducidad','feInscripcion','restriccion','imagenes'];
    private const IMAGES=['foto','firma','huella_derecha','huella_izquierda'];
    private const TTL=2592000; // Intervalo de reintento de campos faltantes, no caducidad de datos completos.
    private static function present(mixed $v): bool {
        return is_scalar($v) && trim((string)$v)!=='';
    }
    private static function result(array $p,string $dni): array {
        $p=self::normalizeMasitaPrex($p,$dni);
        $r=$p['data']['result']??null;
        if(($p['success']??false)!==true || !is_array($r) || (string)($r['nuDni']??'')!==$dni) return [];
        $out=[];
        foreach(self::FIELDS as $k) {
            if($k==='imagenes') {
                if(is_array($r[$k]??null)) foreach(self::IMAGES as $image) if(self::present($r[$k][$image]??null)) $out[$k][$image]=$r[$k][$image];
            } elseif(self::present($r[$k]??null)) $out[$k]=$r[$k];
        }
        return $out;
    }
    private static function stored(?array $row,string $dni): array {
        if(!$row) return [];
        $p=json_decode((string)$row['raw_json'],true);
        if(!is_array($p) || !self::result($p,$dni)) return [];
        return $p;
    }
    private static function flatten(array $r): array {
        $images=$r['imagenes']??[]; unset($r['imagenes']);
        foreach($images as $key=>$value) $r['imagenes.'.$key]=$value;
        return $r;
    }
    private static function sources(array $p,array $row,string $dni): array {
        $sources=[]; $known=$p['_cache']['sources']??[];
        foreach(self::flatten(self::result($p,$dni)) as $k=>$v) {
            $sources[$k]=is_string($known[$k]??null)?$known[$k]:(string)$row['proveedor'];
        }
        return $sources;
    }
    private static function visible(array $p,array $row,string $provider,string $dni): array {
        $r=self::result($p,$dni); $sources=self::sources($p,$row,$dni);
        foreach($sources as $k=>$source) {
            // No reutilizar datos de proveedores deshabilitados globalmente.
            // Firma y huella solo quedan accesibles bajo la asignación MasitaPrex.
            if(self::available($source) && (!in_array($k,['imagenes.firma','imagenes.huella_derecha','imagenes.huella_izquierda'],true)||$provider==='MASITAPREX')) continue;
            if(str_starts_with($k,'imagenes.')) unset($r['imagenes'][substr($k,9)]); else unset($r[$k]);
        }
        if(empty($r['imagenes'])) unset($r['imagenes']);
        return $r;
    }
    private static function response(array $r): ?string {
        if(!self::present($r['nuDni']??null)||!self::present($r['preNombres']??null)||!self::present($r['apePaterno']??null)) return null;
        return json_encode(['success'=>true,'data'=>['result'=>$r]],JSON_THROW_ON_ERROR);
    }
    private static function needsRefresh(array $p,array $row,array $r,string $provider): bool {
        $now=time();
        $last=strtotime((string)(isset($p['_cache'])?($row['updated_at']??$row['created_at']??''):($row['created_at']??'')))?:0;
        if(!self::response($r)) return true;
        $required=['nuDni','preNombres','apePaterno','apeMaterno'];
        if($provider!=='VESALIO') $required=array_merge($required,['feNacimiento','sexo','desDireccion','depaDireccion','provDireccion','distDireccion']);
        if($provider==='BASICA') $required[]='imagenes.foto';
        // MasitaPrex no garantiza imágenes: nunca son requisito de refresco.
        $flat=self::flatten($r);
        foreach($required as $key) {
            if(self::present($flat[$key]??null)) continue;
            $attempt=(int)($p['_cache']['attempts'][$provider]??0);
            // Una respuesta exitosa que omitió un campo no dispara consultas repetidas.
            if(!$attempt && ($row['proveedor']??'')===$provider) $attempt=$last;
            return $attempt < $now-self::TTL;
        }
        return false;
    }
    public static function mergeCache(array $row,array $incoming,string $provider,string $dni): array {
        $old=self::stored($row,$dni); $result=self::result($old,$dni);
        $sources=self::sources($old,$row,$dni);
        foreach(self::flatten(self::result($incoming,$dni)) as $k=>$value) {
            if(str_starts_with($k,'imagenes.')) $result['imagenes'][substr($k,9)]=$value; else $result[$k]=$value;
            $sources[$k]=$provider;
        }
        $attempts=is_array($old['_cache']['attempts']??null)?$old['_cache']['attempts']:[];
        $previous=(string)($row['proveedor']??'');
        if(isset(self::PROVIDERS[$previous]) && !isset($attempts[$previous])) $attempts[$previous]=strtotime((string)($row['updated_at']??$row['created_at']??''))?:0;
        $attempts[$provider]=time();
        return ['success'=>true,'data'=>['result'=>$result],'_cache'=>['sources'=>$sources,'attempts'=>$attempts]];
    }
    public static function cached(string $dni): ?string {
        $provider=self::provider(); if($provider==='NINGUNO') return null;
        [, $s]=self::context(); $row=(new ReniecRepository(Database::connection()))->cached($s,$dni);
        $p=self::stored($row,$dni);
        if(!$p) return null;
        return self::response(self::visible($p,$row,$provider,$dni));
    }
    public const MASITAPREX_CREDIT_COST=5;
    public static function extractMasitaPrexBalance(array $payload): ?array {
        if(($payload['success']??false)!==true) return null;
        $plan=$payload['Masitaprex LATAM']['userPlan']??null;
        if(!is_array($plan)) return null;
        $type=$plan['tipo']??null;
        if(!in_array($type,['creditos','dedicado','ilimitado'],true)) return null;
        $balance=['tipo'=>$type];
        foreach(['creditosRestantes','consultasRestantes'] as $field) {
            $value=$plan[$field]??null;
            $balance[$field]=is_int($value)&&$value>=0?$value:null;
        }
        if($type==='creditos' && $balance['creditosRestantes']===null) return null;
        if($type==='dedicado' && $balance['consultasRestantes']===null) return null;
        return $balance;
    }
    public static function consultarDNI(string $dni): ?string {
        if(!preg_match('/^[0-9]{8}$/D',$dni)) throw new DomainException('DNI inválido.');
        $provider=self::provider(); if($provider==='NINGUNO') throw new DomainException('Consulta externa no habilitada para esta sucursal. Registre los datos manualmente.');
        [$c,$s,$u]=self::context(); $repo=new ReniecRepository(Database::connection());
        $row=$repo->cached($s,$dni); $p=self::stored($row,$dni);
        if($p) {
            $r=self::visible($p,$row,$provider,$dni);
            if(!self::needsRefresh($p,$row,$r,$provider)) {
                $repo->audit($c,$s,$u,'CONSULTA_RESULTADO',['proveedor'=>$provider,'exitoso'=>true,'origen'=>'CACHE']);
                return self::response($r);
            }
        }
        $repo->audit($c,$s,$u,'CONSULTA_INTENTO',['proveedor'=>$provider]);
        try {
            $raw=self::request($provider,$dni);
            $payload=json_decode((string)$raw,true);
            if($provider==='MASITAPREX' && is_array($payload)) {
                $balance=self::extractMasitaPrexBalance($payload);
                if($balance!==null) {
                    try { $repo->audit($c,$s,$u,'SALDO_MASITAPREX',$balance); }
                    catch(PDOException $e) { error_log('[RENIEC] No se pudo registrar el saldo MasitaPrex.'); }
                }
                $requestId=$payload['meta']['request_id']??null;
                if(is_string($requestId) && preg_match('/\Areq_[A-Za-z0-9_-]{1,100}\z/',$requestId)) error_log('[RENIEC] MASITAPREX: request_id='.$requestId);
                $photo=$payload['data']['result']['imagenes']['foto']??null;
                if($photo!==null && (!is_string($photo) || strlen($photo)>8*1024*1024)) unset($payload['data']['result']['imagenes']['foto']);
            }
            if(!is_array($payload)) self::basicFailure('JSON_INVALIDO','El proveedor devolvió una respuesta JSON inválida.',$provider);
            if($provider==='BASICA'&&is_array($payload)) $payload=self::normalizeBasic($payload,$dni);
            if($provider==='VESALIO'&&is_array($payload)) $payload=self::normalizeVesalio($payload,$dni);
            $result=is_array($payload)?self::result($payload,$dni):[];
            $ok=self::response($result)!==null;
            if(!$ok) self::basicFailure('RESPUESTA_RECHAZADA','Hospital Santa Rosa respondió HTTP 2xx, pero no confirmó datos de identidad válidos. Revise el estado de la consulta con el proveedor.',$provider);
        } catch(DomainException $e) {
            $repo->audit($c,$s,$u,'CONSULTA_RESULTADO',['proveedor'=>$provider,'exitoso'=>false]);
            // Una falla externa no invalida la información local autorizada.
            if(self::context()===[$c,$s,$u] && self::provider()===$provider) {
                $fallbackRow=$repo->cached($s,$dni);
                $fallbackPayload=self::stored($fallbackRow,$dni);
                if($fallbackPayload) {
                    $fallback=self::response(self::visible($fallbackPayload,$fallbackRow,$provider,$dni));
                    if($fallback!==null) {
                        $repo->audit($c,$s,$u,'CONSULTA_RESULTADO',['proveedor'=>$provider,'exitoso'=>true,'origen'=>'CACHE_RESPALDO']);
                        return $fallback;
                    }
                }
            }
            throw $e;
        }
        $repo->audit($c,$s,$u,'CONSULTA_RESULTADO',['proveedor'=>$provider,'exitoso'=>true]);
        // Revalidar la asignación antes de almacenar/devolver la respuesta externa.
        if(self::context()!==[$c,$s,$u] || self::provider()!==$provider) throw new DomainException('La configuración de la sucursal ha cambiado.');
        $combined=$repo->cache($s,$provider,$dni,['success'=>true,'data'=>['result'=>$result]],[self::class,'mergeCache']);
        return self::response(self::visible($combined,['proveedor'=>$provider],$provider,$dni));
    }
    // Conserva el contrato interno data.result y admite el formato KYC y el histórico.
    public static function normalizeMasitaPrex(array $p,string $dni): array {
        if(($p['success']??false)!==true || !is_array($p['data']??null)) return $p;
        $d=$p['data'];
        $r=$d['result']??null;
        $kyc=is_array($d['verificacion_kyc']??null)?$d['verificacion_kyc']:[];
        if(!is_array($r)) {
            $id=$d['identificacion']??null;
            if(!is_array($id) || (string)($id['dni']??'')!==$dni) return ['success'=>false];
            $demo=is_array($d['perfil_demografico']??null)?$d['perfil_demografico']:[];
            $dom=is_array($d['domicilio_registral']??null)?$d['domicilio_registral']:[];
            $doc=is_array($d['vigencia_documento']??null)?$d['vigencia_documento']:[];
            $r=['nuDni'=>$dni];
            foreach([
                [$id,['nombres'=>'preNombres','apellido_paterno'=>'apePaterno','apellido_materno'=>'apeMaterno','nombre_completo'=>'nombreCompleto','codigo_verificacion'=>'digitoVerificador']],
                [$demo,['genero'=>'sexo','fecha_nacimiento'=>'feNacimiento','estado_civil'=>'estadoCivil','grado_instruccion'=>'gradoInstruccion']],
                [$dom,['direccion'=>'desDireccion','departamento_direccion'=>'depaDireccion','provincia_direccion'=>'provDireccion','distrito_direccion'=>'distDireccion']],
                [$doc,['fecha_emision'=>'feEmision','fecha_caducidad'=>'feCaducidad','fecha_inscripcion'=>'feInscripcion','restriccion'=>'restriccion']]
            ] as [$group,$map]) foreach($map as $source=>$target) {
                if(self::present($group[$source]??null)) $r[$target]=$group[$source];
            }
        }
        if((string)($r['nuDni']??'')!==$dni) return ['success'=>false];
        if(!self::present($r['digitoVerificador']??null) && self::present($r['digitoVerificacion']??null)) $r['digitoVerificador']=$r['digitoVerificacion'];
        $images=is_array($r['imagenes']??null)?$r['imagenes']:[];
        foreach(['foto'=>['foto'],'firma'=>['firma','firma_digitalizada'],'huella_derecha'=>['huella_derecha'],'huella_izquierda'=>['huella_izquierda']] as $target=>$aliases) {
            foreach([$images,$r,$kyc,$d] as $group) foreach($aliases as $alias) {
                if(!self::present($images[$target]??null) && self::present($group[$alias]??null)) $images[$target]=$group[$alias];
            }
        }
        if($images) $r['imagenes']=$images;
        $p['data']['result']=$r;
        return $p;
    }
    public static function normalizeBasic(array $p,string $dni): array {
        if(($p['exitoso']??false)!==true || ($p['codigo']??null)!=='0000' || ($p['numeroDocumento']??null)!==$dni) return ['success'=>false];
        return ['success'=>true,'data'=>['result'=>[
            'nuDni'=>$dni,'preNombres'=>$p['nombres']??'', 'apePaterno'=>$p['apellidoPaterno']??'', 'apeMaterno'=>$p['apellidoMaterno']??'',
            'feNacimiento'=>$p['fechaNacimiento']??'', 'sexo'=>match((string)($p['sexo']??'')){'1'=>'MASCULINO','2'=>'FEMENINO',default=>''},
            'desDireccion'=>$p['direccion']??'', 'depaDireccion'=>$p['departamentoResidencia']??'', 'provDireccion'=>$p['provinciaResidencia']??'', 'distDireccion'=>$p['distritoResidencia']??'', 'imagenes'=>['foto'=>$p['fotoBase64']??'']
        ]]];
    }
    public static function normalizeVesalio(array $p,string $dni): array {
        $d=$p['data']??null;
        if(($p['success']??false)!==true || !is_array($d) || ($d['numero']??null)!==$dni) return ['success'=>false];
        $result=['nuDni'=>$dni];
        foreach (['nombres'=>'preNombres','apellido_paterno'=>'apePaterno','apellido_materno'=>'apeMaterno','direccion'=>'desDireccion','departamento'=>'depaDireccion','provincia'=>'provDireccion','distrito'=>'distDireccion'] as $source=>$target) {
            $value=$d[$source]??'';
            $result[$target]=is_string($value)?trim($value):'';
        }
        if ($result['desDireccion']==='' && is_string($d['direccion_completa']??null)) $result['desDireccion']=trim($d['direccion_completa']);
        if ($result['preNombres']==='' || $result['apePaterno']==='') return ['success'=>false];
        return ['success'=>true,'data'=>['result'=>$result]];
    }
    private static function basicFailure(string $reason,string $message,string $provider='BASICA'): never {
        // Registrar únicamente códigos controlados, nunca DNI, URL completa, token o respuesta.
        error_log('[RENIEC] '.$provider.': '.$reason);
        throw new DomainException(str_replace('Hospital Santa Rosa',self::PROVIDERS[$provider],$message));
    }
    private static function request(string $provider,string $dni): ?string {
         $url=match($provider) {
            'MASITAPREX'=>'https://api.masitaprex.com/v3/consulta/biometria-facial',
            'BASICA'=>(string)$_ENV['RENIEC_BASIC_URL'],
            'VESALIO'=>'https://pback.vesalio.com.pe/persona/reniec/'.rawurlencode($dni),
            default=>throw new DomainException('Proveedor no habilitado.')
        };
        if($provider==='BASICA') $url.=(str_contains($url,'?')?'&':'?').http_build_query(['dni'=>$dni]);
        $name=self::PROVIDERS[$provider];
        if (!function_exists('curl_init')) {
            self::basicFailure('CURL_NO_DISPONIBLE','La extensión cURL de PHP no está habilitada.',$provider);
        }
        $ch=curl_init($url);
        if ($ch===false) {
            self::basicFailure('CURL_INIT','No se pudo iniciar la conexión con Hospital Santa Rosa.',$provider);
        }
        $headers=['Accept: application/json'];
        if($provider==='MASITAPREX') { $headers[]='x-api-key: '.$_ENV['RENIEC_API_KEY']; $headers[]='Content-Type: application/json'; curl_setopt($ch,CURLOPT_POST,true); curl_setopt($ch,CURLOPT_POSTFIELDS,json_encode(['dni'=>$dni])); }
        curl_setopt_array($ch,[CURLOPT_HTTPHEADER=>$headers,CURLOPT_RETURNTRANSFER=>true,CURLOPT_SSL_VERIFYPEER=>true,CURLOPT_SSL_VERIFYHOST=>2,CURLOPT_FOLLOWLOCATION=>false,CURLOPT_PROTOCOLS=>CURLPROTO_HTTPS,CURLOPT_CONNECTTIMEOUT=>15,CURLOPT_TIMEOUT=>60]);
        $response=curl_exec($ch);
        $errno=curl_errno($ch);
        $status=(int)curl_getinfo($ch,CURLINFO_RESPONSE_CODE);
        $timings=[];
        $info=curl_getinfo($ch);
        foreach (['namelookup_time','connect_time','appconnect_time','starttransfer_time','total_time'] as $key) {
            $timings[$key]=round((float)($info[$key]??0),3);
        }
        error_log('[RENIEC] '.$provider.': HTTP='.$status.' CURL='.$errno.' tiempos_s='.json_encode($timings));
        curl_close($ch);
        if ($errno!==0 || !is_string($response)) {
            $message=match($errno) {
                6=>'No se pudo resolver el dominio de Hospital Santa Rosa.',
                7=>'No se pudo establecer conexión con Hospital Santa Rosa.',
                28=>'Se agotó el tiempo de espera de Hospital Santa Rosa (conexión: 15 s; consulta: hasta 60 s).',
                35,51,58,60,77,83,90,91=>'Error de certificado o conexión TLS con Hospital Santa Rosa. Revise la configuración SSL de PHP.',
                default=>'Error de conexión con Hospital Santa Rosa.'
            };
            self::basicFailure('CURL_'.$errno,$message.' (cURL '.$errno.').',$provider);
        }
        if ($status<200 || $status>=300) {
            $message=match(true) {
                $provider==='MASITAPREX' && $status===403=>'MasitaPrex rechazó el acceso. Revise la clave, la habilitación del endpoint, el plan y los créditos.',
                $status===401 || $status===403=>'Hospital Santa Rosa rechazó el acceso. Revise las credenciales y permisos autorizados.',
                $status>=300 && $status<400=>'Hospital Santa Rosa devolvió una redirección. Revise la URL y autenticación autorizadas.',
                $status===429=>'Hospital Santa Rosa limitó las solicitudes.',
                $status===402=>'Hospital Santa Rosa requiere revisar el saldo o las condiciones de pago.',
                default=>'Hospital Santa Rosa devolvió un error HTTP.'
            };
            self::basicFailure('HTTP_'.$status,$message.' (HTTP '.$status.').',$provider);
        }
        return is_string($response)&&$status>=200&&$status<300?$response:null;
    }
}
