<?php
declare(strict_types=1);
final class SunatProductCatalog {
    public function __construct(private PDO $db) {}
    public function validate(mixed $value): ?string {
        if ($value === null || $value === '') return null;
        if (!is_string($value) || !preg_match('/^[0-9]{8}$/D', $value)) throw new InvalidArgumentException('Código SUNAT inválido: debe tener ocho dígitos.');
        if (substr($value,4,2)==='00') throw new InvalidArgumentException('Seleccione un código SUNAT de clase o producto.');
        if (!$this->description($value)) throw new InvalidArgumentException('El código no existe en el catálogo SUNAT importado.');
        return $value;
    }
    public function description(string $code): ?string {
        $q=$this->db->prepare('SELECT descripcion FROM sunat_productos WHERE codigo=?');$q->execute([$code]);$v=$q->fetchColumn();return $v===false?null:(string)$v;
    }
    public function search(string $term,int $page): array {
        $term=trim($term);if(strlen($term)<2||strlen($term)>400)return ['results'=>[],'pagination'=>['more'=>false]];
        $page=max(1,min(1000,$page));$offset=($page-1)*25;
        $term=str_replace(['!','%','_'],['!!','!%','!_'],$term);
        $q=$this->db->prepare("SELECT codigo,descripcion FROM sunat_productos WHERE SUBSTRING(codigo,5,2)<>'00' AND (codigo LIKE ? ESCAPE '!' OR descripcion LIKE ? ESCAPE '!') ORDER BY codigo LIMIT 26 OFFSET $offset");$q->execute([$term.'%','%'.$term.'%']);$rows=$q->fetchAll(PDO::FETCH_ASSOC);
        return ['results'=>array_map(static fn($r)=>['id'=>$r['codigo'],'text'=>$r['codigo'].' — '.$r['descripcion']],array_slice($rows,0,25)),'pagination'=>['more'=>count($rows)>25]];
    }
    public function apply(object $detail,mixed $code): void { $detail->setCodProdSunat($this->validate($code)); }
}
