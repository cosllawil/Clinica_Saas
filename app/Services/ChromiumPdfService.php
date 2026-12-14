<?php
declare(strict_types=1);
/** Renderiza el HTML de impresión original con el motor del navegador. */
final class ChromiumPdfService
{
    private static function executable(): string
    {
        $configured = trim((string)($_ENV['PDF_BROWSER_PATH'] ?? $_SERVER['PDF_BROWSER_PATH'] ?? getenv('PDF_BROWSER_PATH')));
        $candidates = $configured !== '' ? [$configured] : [];
        if ($configured === '') {
            foreach (['ProgramFiles','ProgramFiles(x86)','LOCALAPPDATA'] as $key) {
                $base=getenv($key);
                if ($base) {
                    $candidates[]=$base.'/Google/Chrome/Application/chrome.exe';
                    $candidates[]=$base.'/Microsoft/Edge/Application/msedge.exe';
                }
            }
            if (PHP_OS_FAMILY==='Windows') {
                foreach (['C:/Program Files','C:/Program Files (x86)'] as $base) {
                    $candidates[]=$base.'/Google/Chrome/Application/chrome.exe';
                    $candidates[]=$base.'/Microsoft/Edge/Application/msedge.exe';
                }
            } else {
                array_push($candidates,'/usr/bin/chromium','/usr/bin/google-chrome','/usr/bin/chromium-browser');
            }
        }
        foreach ($candidates as $path) if (is_file($path) && (PHP_OS_FAMILY==='Windows'||is_executable($path))) return $path;
        throw new DomainException('No se encontró Chrome o Edge en el servidor. Configure PDF_BROWSER_PATH en el archivo .env.');
    }
    public static function render(string $html): string
    {
        $browser=self::executable();
        if (!function_exists('proc_open')) throw new DomainException('Habilite proc_open en PHP para generar el PDF A4 con el navegador.');
        $dir=rtrim(sys_get_temp_dir(),'/\\').DIRECTORY_SEPARATOR.'clinisaas-pdf-'.bin2hex(random_bytes(16));
        if (!mkdir($dir,0700)) throw new DomainException('No se pudo crear el directorio temporal del PDF.');
        $process=null;
        try {
            $input=$dir.'/document.html';$output=$dir.'/document.pdf';$log=$dir.'/browser.log';
            if(file_put_contents($input,$html,LOCK_EX)!==strlen($html)) throw new DomainException('No se pudo preparar el documento A4.');
            $path=str_replace('\\','/',$input);
            $url='file://'.(str_starts_with($path,'/')?'':'/').implode('/',array_map(static fn($part)=>preg_match('/^[A-Za-z]:$/D',$part)?$part:rawurlencode($part),explode('/',$path)));
            $args=[$browser,'--headless','--disable-gpu','--disable-background-networking','--disable-extensions','--no-first-run','--no-default-browser-check','--no-pdf-header-footer','--print-to-pdf-no-header','--user-data-dir='.$dir.'/profile','--print-to-pdf='.$output,'--timeout=15000',$url];
            $process=proc_open($args,[0=>['pipe','r'],1=>['file',$log,'a'],2=>['file',$log,'a']],$pipes,null,null,['bypass_shell'=>true]);
            if (!is_resource($process)) throw new DomainException('No se pudo iniciar el navegador del servidor.');
            fclose($pipes[0]);$deadline=microtime(true)+35;
            do { $status=proc_get_status($process); if(!$status['running'])break; usleep(100000); } while(microtime(true)<$deadline);
            if($status['running']){proc_terminate($process);throw new DomainException('Se agotó el tiempo de generación del PDF A4.');}
            proc_close($process);$process=null;
            $pdf=is_file($output)?file_get_contents($output):false;
            if($pdf===false||!str_starts_with($pdf,'%PDF-')) throw new DomainException('Chrome o Edge no pudo generar el PDF A4. Revise los permisos del navegador en Apache.');
            return $pdf;
        } finally {
            if(is_resource($process)){proc_terminate($process);proc_close($process);}
            self::clean($dir);
        }
    }
    private static function clean(string $dir): void
    {
        foreach(new FilesystemIterator($dir,FilesystemIterator::SKIP_DOTS) as $file){
            $path=$file->getPathname();
            if($file->isDir()&&!$file->isLink())self::clean($path);else @unlink($path);
        }
        @rmdir($dir);
    }
}
