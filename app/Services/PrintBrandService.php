<?php
declare(strict_types=1);
final class PrintBrandService {
    public static function forClinic(PDO $db, int $clinic): array {
            $q=$db->prepare("SELECT c.logo_path, (SELECT valor FROM clinica_configuracion WHERE clinica_id=c.id_clinica AND clave='slogan' LIMIT 1) AS slogan,
                (SELECT COALESCE(d.nombre, cc.valor) FROM clinica_configuracion cc LEFT JOIN departamentos d ON d.id = CAST(cc.valor AS UNSIGNED) WHERE cc.clinica_id=c.id_clinica AND cc.clave='departamento' LIMIT 1) AS departamento,
                (SELECT COALESCE(di.nombre, cc.valor) FROM clinica_configuracion cc LEFT JOIN distritos di ON di.id = CAST(cc.valor AS UNSIGNED) WHERE cc.clinica_id=c.id_clinica AND cc.clave='distrito' LIMIT 1) AS distrito
                FROM clinicas c WHERE c.id_clinica=?");
            $q->execute([$clinic]); return $q->fetch(PDO::FETCH_ASSOC) ?: [];
    }
}
