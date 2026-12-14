<?php
declare(strict_types=1);
require_once __DIR__.'/FacturacionTenantService.php';
require_once __DIR__.'/../Core/Database.php';
/** Presentation policy for the selected branch; never changes stored fiscal data. */
final class BillingPresentation {
    public static function showsSunat(): bool {
        $c=(int)($_SESSION['clinica_id']??0); $s=(int)($_SESSION['sede_id']??0); $u=(int)($_SESSION['usuario_id']??0);
        if (!$c || !$s || !$u) return false;
        static $cache=[];
        $key="$c:$s:$u";
        if (!array_key_exists($key,$cache)) {
            $service=new FacturacionTenantService(Database::connection(),$c,$s,$u);
            $cache[$key]=$service->integrationEnabled();
        }
        return $cache[$key];
    }
    public static function acceptsSunat(array $input): bool {
        return self::showsSunat() && array_key_exists('codigo_sunat',$input);
    }
}
