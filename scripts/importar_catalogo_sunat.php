<?php
declare(strict_types=1);
if(PHP_SAPI!=='cli'){http_response_code(404);exit;}
require_once __DIR__.'/../app/Core/Env.php';Env::load(__DIR__.'/../.env');
require_once __DIR__.'/../app/Core/Database.php';
require_once __DIR__.'/SunatExcelReader.php';
function csvSunat(string $file): Generator {
 $h=fopen($file,'rb');if(!$h)throw new RuntimeException('No se pudo abrir el CSV.');
 try{$line=fgets($h);if($line===false)throw new RuntimeException('Archivo vacío.');$line=preg_replace('/^\xEF\xBB\xBF/','',$line);$delimiter=substr_count($line,';')>substr_count($line,',')?';':',';
 $header=array_map(static fn($v)=>strtolower(trim($v)),str_getcsv($line,$delimiter,'"',''));
 if($header!==['codigo','descripcion'])throw new RuntimeException('Encabezado requerido: codigo,descripcion');
 while(($r=fgetcsv($h,0,$delimiter,'"',''))!==false){if($r!==[null])yield $r;}}finally{fclose($h);}
}
try {
 if($argc===2&&strtolower(pathinfo($argv[1],PATHINFO_EXTENSION))==='csv')$rows=csvSunat($argv[1]);
 elseif($argc===6&&in_array(strtolower(pathinfo($argv[1],PATHINFO_EXTENSION)),['xlsx','xlsm'],true))$rows=SunatExcelReader::rows($argv[1],(int)$argv[2],strtoupper($argv[3]),strtoupper($argv[4]),(int)$argv[5]);
 else throw new RuntimeException('Uso: php scripts/importar_catalogo_sunat.php catalogo.csv o catalogo.xlsm NUM_HOJA COL_CODIGO COL_DESCRIPCION FILA_INICIAL');
 $db=Database::connection();$db->beginTransaction();$q=$db->prepare('INSERT INTO sunat_productos(codigo,descripcion) VALUES(?,?) ON DUPLICATE KEY UPDATE descripcion=VALUES(descripcion)');$n=0;$skipped=0;
 foreach($rows as $r){if(count($r)!==2)throw new RuntimeException('Columnas incorrectas.');$code=trim($r[0]);$desc=trim($r[1]);if(!preg_match('/^[0-9]{8}$/D',$code)||$desc===''||!preg_match('//u',$desc)||preg_match_all('/./us',$desc)>500)throw new RuntimeException('Fila inválida cerca del registro '.($n+$skipped+1).': '.$code);if(substr($code,4,2)==='00'){$skipped++;continue;}$q->execute([$code,$desc]);$n++;}
 if(!$n)throw new RuntimeException('Catálogo vacío o sin clases/productos.');$db->commit();echo "Filas importadas: $n. Segmentos/familias omitidos: $skipped\n";
} catch(Throwable $e){if(isset($db)&&$db->inTransaction())$db->rollBack();fwrite(STDERR,$e->getMessage()."\n");exit(1);}
