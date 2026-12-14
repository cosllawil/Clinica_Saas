<?php
declare(strict_types=1);
require_once __DIR__.'/../Core/BaseController.php';
require_once __DIR__.'/../Core/Csrf.php';
final class BaseDatosController extends BaseController
{
    public function dispatch(): void
    {
        header('Cache-Control: private, no-store');
        if (($_SESSION['tipo_usuario'] ?? '') !== 'SUPERADMIN' || empty($_SESSION['usuario_id'])) AccessResponse::deny(403, 'Solo el Super Administrador puede gestionar esta configuración.');
        $db = Database::connection();
        $check = $db->prepare("SELECT 1 FROM usuarios WHERE id_usuario=? AND tipo_usuario='SUPERADMIN' AND deleted_at IS NULL");
        $check->execute([(int)$_SESSION['usuario_id']]);
        if (!$check->fetchColumn()) AccessResponse::deny(403, 'Acceso no autorizado.');
        $current = Database::settings();
        $cfg = array_diff_key($current, ['password'=>true]);
        $cfg['keep_password'] = (string)($_ENV['DB_KEEP_PASSWORD'] ?? $_SERVER['DB_KEEP_PASSWORD'] ?? getenv('DB_KEEP_PASSWORD')) === '1';
        $message=''; $success=false;
        if(!empty($_SESSION['db_config_saved'])){unset($_SESSION['db_config_saved']);$message='Configuración guardada correctamente.';$success=true;}
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                Csrf::verify(is_string($_POST['_csrf']??null)?$_POST['_csrf']:'');
                $last=(int)($_SESSION['db_probe_at']??0);
                if(time()-$last<5) throw new DomainException('Espere unos segundos antes de realizar otra prueba.');
                $_SESSION['db_probe_at']=time();
                $action=$_POST['action']??'';
                if(!in_array($action,['probe','save'],true)) throw new DomainException('Operación no válida.');
                foreach (['host','port','database','username'] as $key) {
                    $cfg[$key]=is_string($_POST[$key]??null)?trim($_POST[$key]):'';
                }
                foreach (['host'=>'Servidor MySQL','port'=>'Puerto','database'=>'Base de datos','username'=>'Usuario MySQL'] as $key=>$label) {
                    if($cfg[$key]==='') throw new DomainException('Por favor, ingrese '.$label.'.');
                }
                if(!preg_match('/^[a-zA-Z0-9][a-zA-Z0-9.-]{0,252}$/D',$cfg['host']) || !ctype_digit($cfg['port']) || (int)$cfg['port']<1 || (int)$cfg['port']>65535 || !preg_match('/^[a-zA-Z0-9_-]{1,64}$/D',$cfg['database']) || !preg_match('/^[a-zA-Z0-9_.@-]{1,128}$/D',$cfg['username'])) throw new DomainException('Revise el servidor, puerto, nombre de base de datos y usuario.');
                $password=is_string($_POST['password']??null)?$_POST['password']:'';
                $keep=($_POST['keep_password']??'')==='1';
                $cfg['keep_password']=$keep;
                if(!$keep && trim($password)==='') throw new DomainException('Por favor, ingrese la contraseña MySQL o seleccione conservar contraseña actual.');
                if($keep){
                    foreach(['host','port','database','username'] as $key) if($cfg[$key]!==$current[$key]) throw new DomainException('Para una conexión diferente, ingrese su contraseña y desmarque conservar contraseña.');
                    $password=$current['password'];
                }
                if(strlen($password)>1024 || preg_match('/[\x00-\x1f\x7f]/',$password) || trim($password)!==$password) throw new DomainException('La contraseña contiene caracteres incompatibles con el archivo de configuración actual.');
                $candidate=$cfg+['password'=>$password];
                $probe=Database::connect($candidate);
                foreach(['usuarios','clinicas','sedes'] as $table) $probe->query('SELECT 1 FROM '.$table.' LIMIT 1');
                if($action==='save'){
                    // Do not activate a database that cannot identify the same administrator.
                    $sql="SELECT uuid,password_hash FROM usuarios WHERE id_usuario=? AND tipo_usuario='SUPERADMIN' AND estado='ACTIVO' AND deleted_at IS NULL";
                    $old=$db->prepare($sql);$old->execute([(int)$_SESSION['usuario_id']]);$identity=$old->fetch();
                    $new=$probe->prepare($sql);$new->execute([(int)$_SESSION['usuario_id']]);$target=$new->fetch();
                    if(!$identity||!$target||$identity!==$target) throw new DomainException('La base de destino no contiene la misma cuenta activa de Super Administrador.');
                    $this->saveEnv($current,$candidate,$keep);
                    $_SESSION['db_config_saved']=true;
                    header('Location: /Clinica_Saas/configuracion/base-datos',true,303);return;
                }
                $message='Conexión MySQL correcta. Se encontraron las tablas básicas de Clínica SaaS. La conexión principal no ha cambiado.'; $success=true;
            } catch(DomainException $e){$message=$e->getMessage();}
            catch(Throwable $e){error_log('Prueba base de datos: '.get_class($e));$message='No se pudo conectar o consultar las tablas básicas. Revise los datos y permisos de MySQL.';}
        }
        $activeView='base_datos';$hideWelcomeBanner=true;
        $this->renderDashboard(compact('activeView','hideWelcomeBanner','cfg','message','success'));
    }
    private function saveEnv(array $current,array $candidate,bool $keep): void
    {
        $root=dirname(__DIR__,2);$path=$root.'/.env';
        if(!is_file($path)||is_link($path)||!is_writable($path)||!is_writable($root)) throw new DomainException('El servidor no permite actualizar el archivo .env. Revise sus permisos.');
        $lock=fopen($root.'/.ht-db-config.lock','c');
        if(!$lock) throw new DomainException('No se pudo bloquear la configuración.');
        $tmp=null;
        try{
            if(!flock($lock,LOCK_EX)) throw new DomainException('No se pudo bloquear la configuración.');
            $raw=file_get_contents($path);
            if($raw===false) throw new DomainException('No se pudo leer el archivo .env.');
            $map=['DB_HOST'=>'host','DB_PORT'=>'port','DB_DATABASE'=>'database','DB_USERNAME'=>'username','DB_PASSWORD'=>'password'];
            $updated=$raw;
            foreach($map as $env=>$key){
                $pattern='/^[ \t]*'.preg_quote($env,'/').'[ \t]*=([^\r\n]*)/m';
                $count=preg_match_all($pattern,$raw,$matches);
                if($count===false||$count>1) throw new DomainException('Revise las variables duplicadas de conexión en .env.');
                if($count===1 && trim($matches[1][0])!==$current[$key]) throw new DomainException('La configuración activa difiere del archivo .env. Revise las variables del servidor antes de guardar.');
                if($count===0 && ($env!=='DB_PORT'||$current[$key]!=='3306')) throw new DomainException('Falta una variable de conexión en .env. Revise la configuración del servidor.');
                if($count===1) $updated=preg_replace_callback($pattern,static fn()=> $env.'='.$candidate[$key],$updated,1);
                else $updated=rtrim($updated,"\r\n").(str_contains($raw,"\r\n")?"\r\n":"\n").$env.'='.$candidate[$key].(str_contains($raw,"\r\n")?"\r\n":"\n");
                if(!is_string($updated)) throw new DomainException('No se pudo preparar la configuración.');
            }
            // Persistir únicamente la preferencia, junto con la configuración validada.
            $pattern='/^[ \t]*DB_KEEP_PASSWORD[ \t]*=[^\r\n]*/m';
            $count=preg_match_all($pattern,$updated);
            if($count===false||$count>1) throw new DomainException('Revise la variable DB_KEEP_PASSWORD duplicada en .env.');
            $line='DB_KEEP_PASSWORD='.($keep?'1':'0');
            $newline=str_contains($raw,"\r\n")?"\r\n":"\n";
            $updated=$count===1?preg_replace_callback($pattern,static fn()=>$line,$updated,1):rtrim($updated,"\r\n").$newline.$line.$newline;
            if(!is_string($updated)) throw new DomainException('No se pudo preparar la configuración.');
            if($updated===$raw)return;
            $tmp=$root.'/.ht-db-config-'.bin2hex(random_bytes(16));
            $handle=fopen($tmp,'xb');
            if(!$handle) throw new DomainException('No se pudo crear el archivo temporal.');
            try{chmod($tmp,0600);if(fwrite($handle,$updated)!==strlen($updated)||!fflush($handle))throw new DomainException('No se pudo guardar la configuración completa.');}finally{fclose($handle);}
            if(file_get_contents($path)!==$raw) throw new DomainException('El archivo .env cambió durante la operación. Vuelva a intentarlo.');
            if(!rename($tmp,$path)) throw new DomainException('No se pudo reemplazar el archivo .env. La configuración anterior se conserva.');
            $tmp=null;
        }finally{if($tmp!==null&&is_file($tmp))unlink($tmp);flock($lock,LOCK_UN);fclose($lock);}
    }
}
