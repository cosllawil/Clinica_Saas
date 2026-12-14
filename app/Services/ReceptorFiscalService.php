<?php
declare(strict_types=1);
require_once __DIR__.'/FacturacionTenantService.php';
/** Validación compartida del receptor; nunca realiza emisiones ni consultas externas. */
final class ReceptorFiscalService {
    public function __construct(private PDO $db, private int $c, private int $s, private int $u) {}
    public static function required(bool $sandbox, int $patientCents): bool { return $sandbox && $patientCents > 0; }
    public function prepare(int $patient, mixed $input, int $patientCents): ?array {
        if (!self::required((new FacturacionTenantService($this->db,$this->c,$this->s,$this->u))->sandboxEnabled(), $patientCents)) return null;
        if (!is_array($input)) throw new DomainException('Seleccione el tipo de comprobante electrónico.');
        $q=$this->db->prepare('SELECT tipo_documento,numero_documento,nombres,apellido_paterno,apellido_materno FROM pacientes WHERE id_paciente=? AND clinica_id=? AND sede_id=? AND estado=1 AND deleted_at IS NULL');
        $q->execute([$patient,$this->c,$this->s]);
        $p=$q->fetch(PDO::FETCH_ASSOC);
        if (!$p) throw new DomainException('Paciente no disponible en esta sede.');
        return self::validate($p,$input);
    }
    public static function validate(array $patient,array $input): array {
        $type=$input['tipo']??null;
        if (!in_array($type,['01','03'],true)) throw new DomainException('Seleccione boleta o factura electrónica.');
        if ($type==='01') {
            foreach (['ruc','razon_social','direccion_fiscal'] as $k) if (isset($input[$k])&&!is_string($input[$k])) throw new DomainException('Datos fiscales inválidos.');
            $number=trim($input['ruc']??'');$name=trim($input['razon_social']??'');$address=trim($input['direccion_fiscal']??'');
            if (!self::validRuc($number)) throw new DomainException('Ingrese un RUC de 11 dígitos válido.');
            if ($name===''||self::length($name)>200||$address===''||self::length($address)>250) throw new DomainException('Ingrese razón social y dirección fiscal válidas.');
            $doc='6';
        } else {
            $doc=['DNI'=>'1','CE'=>'4','PASAPORTE'=>'7'][$patient['tipo_documento']??'']??'';
            $number=trim((string)($patient['numero_documento']??''));
            $name=trim(implode(' ',array_filter([$patient['nombres']??'',$patient['apellido_paterno']??'',$patient['apellido_materno']??''])));$address=null;
            if ($name===''||self::length($name)>280||!FacturacionTenantService::validNoteCustomer(['paciente'=>$name,'cliente_tipo'=>$doc,'cliente_numero'=>$number,'document_type'=>'03'])) throw new DomainException('El paciente debe contar con DNI, CE o pasaporte válido. Revise sus datos en Pacientes.');
        }
        return ['tipo_comprobante'=>$type,'tipo_documento'=>$doc,'numero_documento'=>$number,'razon_social'=>$name,'direccion_fiscal'=>$address];
    }
    private static function length(string $s): int { return preg_match_all('/./us',$s) ?: strlen($s); }
    public static function validRuc(string $number): bool {
        if (!preg_match('/^(?:10|15|16|17|20)\d{9}$/D',$number)) return false;
        $weights=[5,4,3,2,7,6,5,4,3,2];$sum=0;
        foreach($weights as $i=>$w)$sum+=(int)$number[$i]*$w;
        return (11-$sum%11)%10===(int)$number[10];
    }
}
