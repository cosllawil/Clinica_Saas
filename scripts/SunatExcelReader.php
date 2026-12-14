<?php
declare(strict_types=1);
final class SunatExcelReader {
 public static function rows(string $file,int $sheet,string $codeCol,string $descCol,int $first): Generator {
  if(!class_exists('ZipArchive')||!function_exists('simplexml_load_string'))throw new RuntimeException('Habilite ZIP y SimpleXML de PHP.');
  if($sheet<1||$first<1||!preg_match('/^[A-Z]{1,3}$/D',$codeCol)||!preg_match('/^[A-Z]{1,3}$/D',$descCol)||$codeCol===$descCol)throw new RuntimeException('Hoja, columnas o fila inicial inválidas.');
  $z=new ZipArchive();if($z->open($file)!==true)throw new RuntimeException('Excel inválido.');
  $ns='http://schemas.openxmlformats.org/spreadsheetml/2006/main';
  $load=static function(string $name,bool $optional=false)use($z,$ns){$st=$z->statName($name);if(!$st&&$optional)return null;if(!$st||$st['size']>150*1024*1024)throw new RuntimeException('Hoja o datos Excel no disponibles: '.$name);$raw=$z->getFromName($name);if($raw===false||stripos($raw,'<!DOCTYPE')!==false)throw new RuntimeException('XML de Excel inválido.');$x=simplexml_load_string($raw,'SimpleXMLElement',LIBXML_NONET);if(!$x)throw new RuntimeException('XML de Excel inválido.');$x->registerXPathNamespace('x',$ns);return $x;};
  try {
   $shared=[];$strings=$load('xl/sharedStrings.xml',true);if($strings)foreach($strings->xpath('//x:si')?:[] as $si){$si->registerXPathNamespace('x',$ns);$shared[]=implode('',array_map('strval',$si->xpath('.//x:t')?:[]));}
   $xml=$load('xl/worksheets/sheet'.$sheet.'.xml');
   foreach($xml->xpath('//x:sheetData/x:row')?:[] as $r){if((int)$r['r']<$first)continue;$r->registerXPathNamespace('x',$ns);$v=[];foreach($r->xpath('./x:c')?:[] as $c){if(!preg_match('/^([A-Z]+)[0-9]+$/D',(string)$c['r'],$m)||!in_array($m[1],[$codeCol,$descCol],true))continue;$c->registerXPathNamespace('x',$ns);$t=(string)$c['t'];$raw=(string)($c->xpath('./x:v')[0]??'');$v[$m[1]]=$t==='s'?($shared[(int)$raw]??''):($t==='inlineStr'?implode('',array_map('strval',$c->xpath('.//x:t')?:[])):$raw);}
    $code=trim($v[$codeCol]??'');$desc=trim($v[$descCol]??'');if($code===''&&$desc==='')continue;yield [$code,$desc];}
  }finally{$z->close();}
 }
}
