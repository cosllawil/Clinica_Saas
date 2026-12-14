<?php

declare(strict_types=1);

require_once __DIR__.'/../Core/VisibleText.php';

final class SandboxPdfService
{
    public static function brand(PDO $db, int $c, int $s): array
    {
        $sql = 'SELECT
                    c.nombre_comercial,
                    c.logo_path,
                    c.correo AS clinica_correo,
                    c.telefono AS clinica_telefono,
                    c.direccion AS clinica_direccion,
                    s.nombre AS sede,
                    s.correo AS sede_correo,
                    s.telefono AS sede_telefono,
                    s.direccion AS sede_direccion,
                    dep.nombre AS departamento,
                    dist.nombre AS distrito
                FROM clinicas c
                JOIN sedes s ON s.clinica_id = c.id_clinica AND s.id_sede = ?
                LEFT JOIN departamentos dep ON dep.id = s.departamento_id
                LEFT JOIN distritos dist ON dist.id = s.distrito_id
                WHERE c.id_clinica = ?';
        $q = $db->prepare($sql);
        $q->execute([$s, $c]);
        $brand = $q->fetch(PDO::FETCH_ASSOC) ?: [];

        foreach ([
            (string)($brand['logo_path'] ?? ''),
            '/Clinica_Saas/public/assets/img/LogoLogin.png',
        ] as $path) {
            $image = self::localImage($path);
            if ($image !== null) {
                $brand['image'] = $image['bytes'];
                $brand['mime'] = $image['mime'];
                break;
            }
        }

        if (!$brand) throw new DomainException('Clínica o sede no disponible.');
        require_once __DIR__.'/PrintBrandService.php';
        $brand['marcaReceta']=PrintBrandService::forClinic($db,$c);
        $brand['receta']=$brand + ['clinica'=>$brand['nombre_comercial']];
        $brand['slogan']=$brand['marcaReceta']['slogan']??'';
        return $brand;
    }

    public static function documentType(DOMDocument $doc): string
    {
        return match ($doc->documentElement->localName) {
            'CreditNote' => 'Nota de crédito',
            'DebitNote' => 'Nota de débito',
            'Invoice' => (new DOMXPath($doc))->evaluate('string(/*/*[local-name()="InvoiceTypeCode"])') === '03' ? 'Boleta electrónica' : 'Factura electrónica',
            default => throw new DomainException('Tipo de comprobante no válido.'),
        };
    }

    public static function summary(array $test): array
    {
        $doc = new DOMDocument();
        if (!$doc->loadXML((string)($test['xml'] ?? ''), LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING) || $doc->doctype) {
            throw new DomainException('XML no válido.');
        }

        $xp = new DOMXPath($doc);
        $value = static fn(string $path): string => trim((string)$xp->evaluate('string('.$path.')'));

        $type = self::documentType($doc);

        $total = (float)$value('/*/*[local-name()="LegalMonetaryTotal" or local-name()="RequestedMonetaryTotal"]/*[local-name()="PayableAmount"]');
        $tax = (float)$xp->evaluate('sum(/*/*[local-name()="TaxTotal"]/*[local-name()="TaxAmount"])');
        $subtotal = max(0, $total - $tax);

        return [
            'type' => $type,
            'number' => VisibleText::comprobante($test['serie'] ?? '', $test['numero'] ?? ''),
            'issuer' => $value('/*/*[local-name()="AccountingSupplierParty"]//*[local-name()="RegistrationName"]'),
            'ruc' => $value('/*/*[local-name()="AccountingSupplierParty"]//*[local-name()="PartyIdentification"]/*[local-name()="ID"]'),
            'total' => $total,
            'tax' => $tax,
            'subtotal' => $subtotal,
            'date' => trim((string)($test['fecha'] ?? '')),
            'status' => VisibleText::format((string)($test['estado'] ?? 'PENDIENTE')),
            'code' => trim((string)($test['codigo'] ?? '')),
            'message' => trim((string)($test['mensaje'] ?? '')),
        ];
    }

    public static function pdf(array $test, array $brand): string
    {
        require_once __DIR__.'/ChromiumPdfService.php';
        $testPrint=$test;
        $pdfBrand=$brand;
        $renderPdf=true;
        ob_start();
        try {
            require __DIR__.'/../Views/dashboard/facturacion_prueba_print.php';
            $html=(string)ob_get_contents();
        } finally { ob_end_clean(); }
        return ChromiumPdfService::render($html);
    }

    private static function localImage(string $path): ?array
    {
        $path = trim(str_replace('\\', '/', $path));
        if ($path === '' || preg_match('~[\x00-\x1F\x7F]~', $path) || str_contains($path, '://')) {
            return null;
        }

        $publicRoot = realpath(__DIR__.'/../../public');
        if (!$publicRoot) {
            return null;
        }

        $relative = ltrim($path, '/');
        foreach (['Clinica_Saas/public/', 'public/', 'Clinica_Saas/'] as $prefix) {
            if (str_starts_with($relative, $prefix)) {
                $relative = substr($relative, strlen($prefix));
                break;
            }
        }

        $file = realpath($publicRoot.'/'.$relative);
        if (!$file || !is_file($file) || !is_readable($file) || filesize($file) > 8 * 1024 * 1024) {
            return null;
        }

        $uploadsRoot = realpath($publicRoot.'/uploads');
        $assetsRoot = realpath($publicRoot.'/assets');
        $allowed = false;
        foreach ([$uploadsRoot, $assetsRoot] as $root) {
            if ($root && str_starts_with($file, $root.DIRECTORY_SEPARATOR)) {
                $allowed = true;
                break;
            }
        }
        if (!$allowed) {
            return null;
        }

        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file);
        if (!in_array($mime, ['image/png', 'image/jpeg', 'image/gif', 'image/webp'], true)) {
            return null;
        }

        $bytes = file_get_contents($file);
        if ($bytes === false) {
            return null;
        }

        return ['bytes' => $bytes, 'mime' => $mime];
    }
}
