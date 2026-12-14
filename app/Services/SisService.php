<?php
declare(strict_types=1);

/** Consulta interactiva al portal SIS: una sesión por operador y CAPTCHA manual. */
final class SisService
{
    private const BASE = 'https://cel.sis.gob.pe/SisConsultaEnLinea';
    private const KEY = 'citas_sis_challenge';

    public static function handle(PDO $db, int $clinic, int $branch, int $user): void
    {
        header('Content-Type: application/json; charset=UTF-8');
        header('Cache-Control: private, no-store');
        try {
            $permission = $db->prepare("SELECT 1 FROM usuarios u
                JOIN sedes s ON s.id_sede=? AND s.clinica_id=u.clinica_id AND s.estado=1 AND s.deleted_at IS NULL
                JOIN usuario_rol ur ON ur.usuario_id=u.id_usuario AND ur.clinica_id=u.clinica_id
                JOIN roles r ON r.id_rol=ur.rol_id AND r.estado=1
                WHERE u.id_usuario=? AND u.clinica_id=? AND u.estado='ACTIVO' AND u.deleted_at IS NULL
                AND (r.codigo='ADMIN_CLINICA' OR u.sede_id=s.id_sede OR EXISTS (
                    SELECT 1 FROM usuario_sedes us WHERE us.usuario_id=u.id_usuario AND us.clinica_id=u.clinica_id AND us.sede_id=s.id_sede AND us.estado=1
                )) AND (r.codigo IN ('ADMIN_CLINICA','RECEPCIONISTA') OR EXISTS (
                    SELECT 1 FROM rol_permiso rp JOIN permisos p ON p.id_permiso=rp.permiso_id AND p.estado=1
                    WHERE rp.rol_id=r.id_rol AND p.codigo='VER_AGENDA_Y_CITAS')) LIMIT 1");
            $permission->execute([$branch,$user,$clinic]);
            if (!$permission->fetchColumn()) { http_response_code(403); throw new DomainException('No tiene permiso para consultar el SIS.'); }
            $action = (string)($_POST['sis_action'] ?? '');
            $mode = (string)($_POST['modo'] ?? 'dni');
            if (!in_array($mode,['dni','ce','personal'],true)) throw new DomainException('Modalidad SIS inválida.');
            // El desafío pertenece al operador y sede, no a una historia clínica previa.
            $scope=[$clinic,$branch,$user];
            if (!extension_loaded('curl') || !extension_loaded('intl')) throw new DomainException('Habilite las extensiones PHP cURL e intl.');
            if ($action==='iniciar') {
                unset($_SESSION[self::KEY]);
                $page=self::request(self::BASE,[],['Accept: text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8']);
                $token=self::token($page['body']);
                $captcha=self::request(self::BASE.'/Consulta/crearCaptcha',$page['cookies'],self::headers($token));
                $mime=self::imageMime($captcha['body']);
                $_SESSION[self::KEY]=['scope'=>$scope,'token'=>$token,'cookies'=>$captcha['cookies'],'time'=>time(),'id'=>bin2hex(random_bytes(16))];
                self::json(['ok'=>true,'challenge'=>$_SESSION[self::KEY]['id'],'captcha'=>'data:'.$mime.';base64,'.base64_encode($captcha['body'])]);
                return;
            }
            if ($action!=='consultar') throw new DomainException('Operación SIS no válida.');
            $challenge=$_SESSION[self::KEY]??null;
            if (!$challenge || $challenge['scope']!==$scope || time()-$challenge['time']>600 || !hash_equals($challenge['id'],(string)($_POST['challenge']??''))) throw new DomainException('Actualice el código de seguridad del SIS.');
            $dni = $mode==='personal' ? '' : trim((string)($_POST['documento'] ?? ''));
            if ($mode==='dni' && !preg_match('/^[0-9]{8}$/D',$dni)) throw new DomainException('Ingrese un DNI válido de 8 dígitos.');
            if ($mode==='ce' && !preg_match('/^[0-9]{9}$/D',$dni)) throw new DomainException('Ingrese un carnet de extranjería válido de 9 dígitos.');
            $names = $mode==='personal' ? array_map(static fn($v)=>self::upper(trim(preg_replace('/\s+/u',' ',(string)$v) ?? '')), [$_POST['apellido_paterno']??'',$_POST['apellido_materno']??'',$_POST['nombres']??'']) : ['','',''];
            if ($mode==='personal') foreach($names as $i=>$name) {
                if (($i!==1 || $name!=='') && !preg_match("/^[A-ZÁÉÍÓÚÜÑ'´ ]{1,150}$/u",$name)) throw new DomainException('Revise los nombres y apellidos ingresados.');
            }
            $digit=trim((string)($_POST['digito_verificador']??''));
            $date=trim((string)($_POST['fecha_nacimiento']??''));
            $code=strtoupper(trim((string)($_POST['captcha']??'')));
            if ($mode==='dni' && !preg_match('/^[0-9]$/D',$digit)) throw new DomainException('Ingrese el dígito verificador del DNI.');
            if ($mode==='dni') {
                $weights=[3,2,7,6,5,4,3,2]; $sum=0;
                foreach($weights as $i=>$weight) $sum+=(int)$dni[$i]*$weight;
                $check=['6','7','8','9','0','1','1','2','3','4','5'][(11-$sum%11)%11];
                if ($digit!==$check) throw new DomainException('El dígito verificador no corresponde al DNI.');
            }
            $birth=DateTimeImmutable::createFromFormat('!Y-m-d',$date);
            if (!$birth || $birth->format('Y-m-d')!==$date || $birth>new DateTimeImmutable('today') || $date<'1920-01-01') throw new DomainException('Ingrese una fecha de nacimiento válida.');
            if (!preg_match('/^[A-Z0-9]{5}$/D',$code)) throw new DomainException('Ingrese los cinco caracteres de la imagen.');
            // Una sola solicitud por desafío; el operador debe renovar el CAPTCHA si falla.
            unset($_SESSION[self::KEY]);
            $trama=implode('¬',$mode==='personal'?['2','','','',$names[0],$names[1],$names[2],$date,$code]:['1',$mode==='dni'?'1':'3',$dni,$mode==='dni'?$digit:'','','','',$date,$code]);
            $response=self::request(self::BASE.'/Consulta/siguiente',$challenge['cookies'],array_merge(self::headers($challenge['token']),['Origin: https://cel.sis.gob.pe','Content-Type: text/plain;charset=UTF-8']),self::transform($trama,true));
            $data=self::parse(self::transform($response['body'],false),$dni,$mode,$names,true);
            // El catálogo es complementario: su ausencia no invalida la consulta SIS.
            try {
                $disas = $db->query('SELECT codigo, descripcion FROM disas')->fetchAll(PDO::FETCH_ASSOC);
            } catch (PDOException $e) {
                $disas = [];
                error_log('SIS: no se pudo leer el catálogo DISA.');
            }
            foreach ($data as &$afiliacion) {
                $afiliacion['codigoDisa'] = self::resolveDisa($afiliacion['departamento'], $disas);
                try {
                    $afiliacion['establecimientoReferencia'] = self::resolveEstablishment($db, $afiliacion);
                } catch (PDOException $e) {
                    $afiliacion['establecimientoReferencia'] = null;
                    error_log('SIS: no se pudo consultar el catálogo de establecimientos.');
                }
            }
            unset($afiliacion);
            // Solo permitir trasladar resultados a una historia activa e inequívoca de la sede.
            $patientId = null;
            $q=$db->prepare("SELECT id_paciente,numero_documento,tipo_documento,apellido_paterno,apellido_materno,nombres FROM pacientes WHERE clinica_id=? AND sede_id=? AND fecha_nacimiento=? AND estado=1 AND deleted_at IS NULL AND historia_clinica IS NOT NULL AND historia_clinica<>''" . ($mode==='personal' ? '' : ' AND numero_documento=?'));
            $q->execute($mode==='personal' ? [$clinic,$branch,$date] : [$clinic,$branch,$date,$dni]);
            $matches=[];
            foreach($q->fetchAll(PDO::FETCH_ASSOC) as $p) {
                $type=self::upper(trim((string)$p['tipo_documento']));
                $pn=array_map(static fn($v)=>self::upper(trim(preg_replace('/\s+/u',' ',(string)$v) ?? '')),[$p['apellido_paterno'],$p['apellido_materno'],$p['nombres']]);
                if ($mode==='personal' ? ($pn===$names && !array_filter($data, static fn($a)=>$a['_documento']!=='' && $a['_documento']!==(string)$p['numero_documento'])) : ($mode==='dni' ? in_array($type,['DNI','1','1 = DNI'],true) : in_array($type,['CE','C.E.','3','CARNET DE EXTRANJERÍA','CARNET DE EXTRANJERIA','CARNÉ DE EXTRANJERÍA','3 = CARNET DE EXTRANJERÍA'],true))) $matches[]=(string)$p['id_paciente'];
            }
            if(count($matches)===1) $patientId=$matches[0];
            foreach($data as &$item) unset($item['_documento']);
            unset($item);
            self::json(['ok'=>true,'afiliaciones'=>$data,'paciente_id'=>$patientId]);
        } catch (DomainException $e) {
            self::json(['ok'=>false,'mensaje'=>$e->getMessage()]);
        } catch (Throwable $e) {
            http_response_code(502);
            self::json(['ok'=>false,'mensaje'=>'No se pudo consultar el portal SIS. Verifique la conexión y actualice el código.']);
        }
    }

    private static function upper(string $value): string
    {
        return strtoupper(strtr($value,['á'=>'Á','é'=>'É','í'=>'Í','ó'=>'Ó','ú'=>'Ú','ü'=>'Ü','ñ'=>'Ñ']));
    }

    private static function headers(string $token): array
    {
        return ['Accept: */*','Referer: '.self::BASE,'Token: '.$token,'Usuario: null'];
    }

    private static function request(string $url,array $cookies,array $headers,?string $body=null,int $redirects=0): array
    {
        $parts=parse_url($url);
        if (!is_array($parts) || ($parts['scheme']??'')!=='https' || strtolower($parts['host']??'')!=='cel.sis.gob.pe' || isset($parts['user']) || isset($parts['pass']) || (isset($parts['port']) && $parts['port']!==443)) throw new DomainException('Redirección SIS no autorizada.');
        $ch=curl_init($url);
        if ($ch===false) throw new RuntimeException('cURL');
        $data='';
        try {
            curl_setopt_array($ch,[CURLOPT_RETURNTRANSFER=>false,CURLOPT_FOLLOWLOCATION=>false,CURLOPT_COOKIEFILE=>'',CURLOPT_ENCODING=>'',CURLOPT_CONNECTTIMEOUT=>15,CURLOPT_TIMEOUT=>40,CURLOPT_SSL_VERIFYPEER=>true,CURLOPT_SSL_VERIFYHOST=>2,CURLOPT_HTTPHEADER=>$headers,CURLOPT_USERAGENT=>'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36',CURLOPT_WRITEFUNCTION=>static function($handle,string $chunk) use (&$data):int { if(strlen($data)+strlen($chunk)>2*1024*1024)return 0; $data.=$chunk; return strlen($chunk); }]);
            // Confianza exclusiva en el certificado SIS exportado por el operador.
            // OpenSSL/cURL admite cadenas parciales con un certificado de confianza explícito.
            $sisCa = dirname(__DIR__, 2).'/storage/certificates/sis-ca.pem';
            if (!is_readable($sisCa) || !curl_setopt($ch, CURLOPT_CAINFO, $sisCa)) {
                throw new DomainException('No se encontró el certificado SIS incluido en el parche.');
            }
            foreach($cookies as $cookie) curl_setopt($ch,CURLOPT_COOKIELIST,$cookie);
            if($body!==null) curl_setopt_array($ch,[CURLOPT_POST=>true,CURLOPT_POSTFIELDS=>$body]);
            $ok=curl_exec($ch);
            // Reintentar una vez solo la lectura si falló la resolución DNS.
            // Nunca reenviar automáticamente una consulta de afiliación POST.
            if ($ok===false && curl_errno($ch)===6 && $body===null) {
                $data='';
                curl_setopt($ch, CURLOPT_DNS_CACHE_TIMEOUT, 0);
                $ok=curl_exec($ch);
            }
            $status=(int)curl_getinfo($ch,CURLINFO_HTTP_CODE);
            if ($ok===false && curl_errno($ch)===6) {
                throw new DomainException('No se pudo resolver cel.sis.gob.pe (cURL 6). Revise el DNS de Windows y la conexión del servidor Apache; después actualice el código de seguridad.');
            }
            if ($ok===false && curl_errno($ch)===60) {
                throw new DomainException('El certificado SIS no coincide con el certificado de confianza instalado o no es válido (cURL 60, SSL '.(int)curl_getinfo($ch,CURLINFO_SSL_VERIFYRESULT).').');
            }
            // Como en el original, seguir redirecciones de lectura, pero solo al mismo portal.
            if ($ok!==false && in_array($status,[301,302,303,307,308],true) && $body===null && $redirects<5) {
                $next=(string)curl_getinfo($ch,CURLINFO_REDIRECT_URL);
                if ($next!=='') return self::request($next,curl_getinfo($ch,CURLINFO_COOKIELIST)?:[],$headers,null,$redirects+1);
            }
            if ($ok===false || $status!==200) throw new DomainException('El portal SIS no respondió correctamente (HTTP '.$status.', cURL '.curl_errno($ch).').');
            return ['body'=>$data,'cookies'=>curl_getinfo($ch,CURLINFO_COOKIELIST)?:[]];
        } finally { curl_close($ch); }
    }

    public static function token(string $html): string
    {
        // Mismo campo hdfToken utilizado por el formulario original.
        if (!preg_match('/<input\b(?=[^>]*(?:id|name)=["\']hdfToken["\'])[^>]*\bvalue=["\']([^"\']+)["\'][^>]*>/i',$html,$m)) throw new DomainException('El portal SIS cambió su formulario o no está disponible.');
        $token=html_entity_decode($m[1],ENT_QUOTES,'UTF-8');
        if (preg_match('/[\r\n]/',$token)) throw new DomainException('Token SIS inválido.');
        return $token;
    }

    private static function imageMime(string $body): string
    {
        $info=@getimagesizefromstring($body);
        if (!$info || !in_array($info['mime'],['image/png','image/jpeg','image/gif'],true) || $info[0]>2000 || $info[1]>2000) throw new DomainException('No se recibió una imagen CAPTCHA válida.');
        return $info['mime'];
    }

    public static function transform(string $input,bool $encode): string
    {
        $chars=preg_split('//u',$input,-1,PREG_SPLIT_NO_EMPTY);
        if ($chars===false) throw new DomainException('Respuesta SIS inválida.');
        $out='';
        foreach($chars as $char){$n=IntlChar::ord($char);$out.=IntlChar::chr($encode?($n<255?$n+1:0):($n===0?255:$n-1));}
        return $out;
    }

    private static function normalizeDisa(string $value): string
    {
        $value = self::upper(trim($value));
        $value = strtr($value, ['Á'=>'A','É'=>'E','Í'=>'I','Ó'=>'O','Ú'=>'U','Ü'=>'U','Ñ'=>'N']);
        $value = preg_replace('/\p{Mn}+/u', '', $value) ?? $value;
        return trim(preg_replace('/\s+/u', ' ', $value) ?? $value);
    }

    private static function resolveDisa(string $department, array $rows): string
    {
        $key = self::normalizeDisa($department);
        if ($key === '') return '';
        $matches = [];
        foreach ($rows as $row) {
            $label = preg_replace('/^DISA\s+/u', '', self::normalizeDisa((string)$row['descripcion']));
            $code = (string)$row['codigo'];
            if ($label === $key && preg_match('/^[0-9]{3}$/D', $code)) $matches[$code] = $code;
        }
        return count($matches) === 1 ? (string)reset($matches) : '';
    }

    private static function extractDepartment(array $values, array $headers): string
    {
        // Ubicación compuesta: Dpto: ÁNCASH - Prov: ... - Dist: ...
        foreach ($values as $value) {
            if (preg_match('/(?:Dpto|Departamento)\s*:\s*(.+?)(?=\s*[-;,|]?\s*(?:Prov(?:incia)?|Dist(?:rito)?)\s*:|$)/iu', strip_tags($value), $m)) {
                return trim($m[1], " \t\n\r-;,|");
            }
        }
        foreach ($headers as $index => $header) {
            $label = self::normalizeDisa(explode('|', $header, 2)[0]);
            if (in_array(rtrim($label, ':'), ['DPTO', 'DEPARTAMENTO'], true)) {
                return trim(strip_tags($values[$index] ?? ''));
            }
        }
        return '';
    }

    private static function extractRenaes(array $values, array $headers): string
    {
        foreach ($values as $value) {
            $text = html_entity_decode(strip_tags($value), ENT_QUOTES, 'UTF-8');
            if (preg_match('/\bRENAES\s*[:=]\s*([0-9]{1,10})(?![0-9])/iu', $text, $m)) return $m[1];
        }
        foreach ($headers as $index => $header) {
            $label = self::normalizeDisa(explode('|', $header, 2)[0]);
            if (preg_match('/\bRENAES\b/u', $label)) {
                $value = trim(strip_tags($values[$index] ?? ''));
                if (preg_match('/^[0-9]{1,10}$/D', $value)) return $value;
            }
        }
        // Algunas respuestas incluyen el código junto al nombre del establecimiento.
        $text = trim(html_entity_decode(strip_tags($values[13] ?? ''), ENT_QUOTES, 'UTF-8'));
        if (preg_match('/^([0-9]{8,10})\s*(?:[-=:]\s*|\s+)/u', $text, $m)) return $m[1];
        return '';
    }

    private static function resolveEstablishment(PDO $db, array $afiliacion): ?array
    {
        $raw = (string)($afiliacion['renaes'] ?? '');
        if ($raw !== '') {
            $digits = ltrim($raw, '0');
            if ($digits === '' || strlen($digits) > 8 || !ctype_digit($digits)) return null;
            $code = str_pad($digits, 8, '0', STR_PAD_LEFT);
            $stmt = $db->prepare('SELECT renaes, establecimiento FROM establecimientos WHERE renaes = ? LIMIT 2');
            $stmt->execute([$code]);
        } else {
            $name = trim(html_entity_decode(strip_tags((string)($afiliacion['establecimiento'] ?? '')), ENT_QUOTES, 'UTF-8'));
            if ($name === '') return null;
            $stmt = $db->prepare('SELECT renaes, establecimiento FROM establecimientos WHERE establecimiento COLLATE utf8mb4_unicode_ci = ? LIMIT 2');
            $stmt->execute([$name]);
        }
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        if (count($rows) !== 1) return null;
        return ['id' => (string)$rows[0]['renaes'], 'nombre' => (string)$rows[0]['establecimiento']];
    }

    public static function parse(string $raw,string $dni,string $mode='dni',array $names=[],bool $includeDocument=false): array
    {
        $raw=trim($raw);
        if ($raw==='-1') throw new DomainException('El código de seguridad no coincide. Actualícelo.');
        if ($raw==='-2') throw new DomainException('El código de seguridad expiró. Actualícelo.');
        if (preg_match('/^-\d+$/D',$raw)) throw new DomainException('El SIS no pudo procesar la consulta ('.$raw.').');
        $blocks=explode('$',$raw);
        if (!isset($blocks[3])) throw new DomainException('El SIS no devolvió una respuesta de afiliación reconocida.');
        $headerParts=explode('_',$blocks[2]??'',2);
        $headers=explode('¬',$headerParts[1]??'');
        $out=[];
        foreach(explode('|',$blocks[3]) as $record){
            if(trim($record)==='')continue;
            $v=array_map(static fn($s)=>trim(preg_replace('/\s+/u',' ',(string)$s)??''),explode('¬',$record));
            $doc=$v[3]??''; $type=$v[2]??'';
            if($doc==='' && preg_match('/^(.+?)\s+([0-9]{8,9})$/u',$type,$m)){ $type=$m[1];$doc=$m[2]; }
            $norm=static fn($v)=>self::upper(trim(preg_replace('/\s+/u',' ',(string)$v)));
            if ($mode==='personal') {
                if ($doc!=='' && $dni!=='' && $doc!==$dni) continue;
                $expected=$norm(implode(' ',$names));
                if ($norm($v[1]??'')!==$expected) continue;
            } elseif ($doc!==$dni || ($mode==='dni' && !in_array($norm($type),['DNI','1'],true)) || ($mode==='ce' && !in_array($norm($type),['CE','C.E.','3','CARNET DE EXTRANJERÍA','CARNET DE EXTRANJERIA','CARNÉ DE EXTRANJERÍA'],true))) continue;
            $state=$v[7]??''; if($state==='')continue;
            $out[]=['numeroAfiliacion'=>$v[5]??'','estado'=>$state,'tipoSeguro'=>str_replace('*','',$v[8]??''),'tipoFormato'=>$v[10]??'','fechaAfiliacion'=>$v[11]??'','planBeneficio'=>$v[12]??'','establecimiento'=>$v[13]??'','departamento'=>self::extractDepartment($v,$headers),'renaes'=>self::extractRenaes($v,$headers)];
            if ($includeDocument) $out[count($out)-1]['_documento']=$doc;
        }
        return $out;
    }
    private static function json(array $data):void { echo json_encode($data,JSON_UNESCAPED_UNICODE|JSON_INVALID_UTF8_SUBSTITUTE); }
}
