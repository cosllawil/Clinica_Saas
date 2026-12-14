<?php
declare(strict_types=1);

use BaconQrCode\Common\ErrorCorrectionLevel;
use BaconQrCode\Encoder\Encoder;

final class ElectronicDocumentQr
{
    public static function fromXml(DOMDocument $doc): string
    {
        $xp = new DOMXPath($doc);
        $value = static fn(string $path): string => trim((string)$xp->evaluate('string('.$path.')'));
        $root = $doc->documentElement->localName;
        $type = match ($root) {
            'CreditNote' => '07', 'DebitNote' => '08',
            'Invoice' => $value('/*/*[local-name()="InvoiceTypeCode"]'),
            default => throw new DomainException('Tipo de documento no compatible con QR.'),
        };
        $id = $value('/*/*[local-name()="ID"]');
        $ruc = $value('/*/*[local-name()="AccountingSupplierParty"]//*[local-name()="PartyIdentification"]/*[local-name()="ID"]');
        $date = $value('/*/*[local-name()="IssueDate"]');
        $total = $value('/*/*[local-name()="LegalMonetaryTotal" or local-name()="RequestedMonetaryTotal"]/*[local-name()="PayableAmount"]');
        $igvPath = '/*/*[local-name()="TaxTotal"]/*[local-name()="TaxSubtotal"][*[local-name()="TaxCategory"]/*[local-name()="TaxScheme"]/*[local-name()="ID"]="1000"]/*[local-name()="TaxAmount"]';
        $igv = $xp->evaluate('count('.$igvPath.')') > 0 ? number_format((float)$xp->evaluate('sum('.$igvPath.')'), 2, '.', '') : '';
        $customer = '(/*/*[local-name()="AccountingCustomerParty"]//*[local-name()="PartyIdentification"]/*[local-name()="ID"])[1]';
        $digest = $value('(//*[local-name()="Signature" and namespace-uri()="http://www.w3.org/2000/09/xmldsig#"]/*[local-name()="SignedInfo"]/*[local-name()="Reference"][@URI=""]/*[local-name()="DigestValue"])[1]');
        if ($digest === '') $digest = $value('(//*[local-name()="Signature" and namespace-uri()="http://www.w3.org/2000/09/xmldsig#"]/*[local-name()="SignedInfo"]/*[local-name()="Reference"]/*[local-name()="DigestValue"])[1]');
        if (!in_array($type, ['01','03','07','08'], true) || !preg_match('/^([A-Z0-9]{4})-([0-9]{1,8})$/D', $id, $parts) || !preg_match('/^\d{11}$/D', $ruc) || !preg_match('/^\d{4}-\d{2}-\d{2}$/D', $date) || !is_numeric($total) || $digest === '') {
            throw new DomainException('El XML firmado no contiene los datos necesarios para generar el QR.');
        }
        return self::dataUri(implode('|', [$ruc,$type,$parts[1],$parts[2],$igv,$total,$date,$value($customer.'/@schemeID'),$value($customer),$digest]));
    }

    public static function dataUri(string $payload): string
    {
        require_once __DIR__.'/../../vendor/autoload.php';
        $matrix = Encoder::encode($payload, ErrorCorrectionLevel::M(), 'ISO-8859-1')->getMatrix();
        $size = $matrix->getWidth();
        $path = '';
        for ($y=0; $y<$size; $y++) {
            for ($x=0; $x<$size; $x++) {
                if ($matrix->get($x,$y) === 1) $path .= 'M'.($x+4).' '.($y+4).'h1v1h-1z';
            }
        }
        $side = $size+8;
        $svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 '.$side.' '.$side.'" shape-rendering="crispEdges"><rect width="100%" height="100%" fill="white"/><path fill="black" d="'.$path.'"/></svg>';
        return 'data:image/svg+xml;base64,'.base64_encode($svg);
    }
}
