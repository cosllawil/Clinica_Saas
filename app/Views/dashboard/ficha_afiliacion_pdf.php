<?php
function imageToBase64($path)
{
    if (empty($path)) return '';
    $data = false;
    $type = 'png';
    if (filter_var($path, FILTER_VALIDATE_URL)) {
        $data = @file_get_contents($path);
        if (strpos($path, 'barcode.ashx') !== false) {
            $type = 'gif';
        } else {
            $type = pathinfo(parse_url($path, PHP_URL_PATH), PATHINFO_EXTENSION) ?: 'png';
        }
    } else {
        $docRoot = $_SERVER['DOCUMENT_ROOT'] ?? 'c:/www/Apache24/htdocs';
        $cleanPath = str_replace('\\\\', '/', $path);
        $fullPath = $docRoot . $cleanPath;
        if (file_exists($fullPath)) {
            $type = pathinfo($fullPath, PATHINFO_EXTENSION);
            $data = @file_get_contents($fullPath);
        }
    }
    if (!$data) {
        return 'data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7';
    }
    return 'data:image/' . $type . ';base64,' . base64_encode($data);
}
$logoPath = !empty($clinica['logo_path']) ? $clinica['logo_path'] : '/Clinica_Saas/public/assets/img/LogoLogin.png';
$logoB64 = imageToBase64($logoPath);
$fotoPath = !empty($paciente['foto']) ? '/Clinica_Saas/' . $paciente['foto'] : '';
$fotoB64 = imageToBase64($fotoPath);
$clinicaNombre = htmlspecialchars($clinica['nombre_comercial'] ?? 'Clínica', ENT_QUOTES, 'UTF-8');
$clinicaDireccion = htmlspecialchars(trim($ubicacionClinica . ($distritoClinica ? ' - ' . $distritoClinica : '')), ENT_QUOTES, 'UTF-8');
$clinicaSlogan = htmlspecialchars($sloganClinica ?? '', ENT_QUOTES, 'UTF-8');
$nombreMarca = html_entity_decode($clinicaNombre, ENT_QUOTES, 'UTF-8');
$partesMarca = preg_split('/\s+/', trim($nombreMarca));
$palabrasDestacadas = count($partesMarca) >= 4 ? 2 : 1;
$marcaUltimaLinea = htmlspecialchars(implode(' ', array_splice($partesMarca, -$palabrasDestacadas)), ENT_QUOTES, 'UTF-8');
$marcaPrimeraLinea = htmlspecialchars(implode(' ', $partesMarca), ENT_QUOTES, 'UTF-8');
$nombres = htmlspecialchars($paciente['nombres'] ?? '', ENT_QUOTES, 'UTF-8');
$apellidos = htmlspecialchars(($paciente['apellido_paterno'] ?? '') . ' ' . ($paciente['apellido_materno'] ?? ''), ENT_QUOTES, 'UTF-8');
$parseBirth = static function ($value): ?DateTimeImmutable {
    if (!is_string($value) || $value === '') return null;
    $date = DateTimeImmutable::createFromFormat('!Y-m-d', $value);
    return $date && $date->format('Y-m-d') === $value && $date <= new DateTimeImmutable('today') ? $date : null;
};
$dob = $parseBirth($paciente['fecha_nacimiento'] ?? null);
$edadNumero = $dob ? $dob->diff(new DateTimeImmutable('today'))->y : null;
$fechaNacimiento = $dob ? $dob->format('d/m/Y') : '';
$edad = $edadNumero !== null ? $edadNumero . ' años' : '';
$esMenor = $edadNumero !== null && $edadNumero < 18;
$tutorDob = $parseBirth($paciente['tutor_fecha_nacimiento'] ?? null);
$tutorEdad = $tutorDob ? $tutorDob->diff(new DateTimeImmutable('today'))->y . ' años' : '';
$tutorFecha = $tutorDob ? $tutorDob->format('d/m/Y') : '';
$esc = static fn($value) => htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
$sexo = htmlspecialchars($paciente['sexo'] ?? '', ENT_QUOTES, 'UTF-8');
if ($sexo == 'M') $sexo = 'Masculino';
if ($sexo == 'F') $sexo = 'Femenino';
$tipoDoc = htmlspecialchars($paciente['tipo_documento'] ?? '', ENT_QUOTES, 'UTF-8');
$nacionalidad = strtoupper(trim($tipoDoc)) === 'DNI' ? 'Peruano (a)' : 'Extranjero';
$numDoc = htmlspecialchars($paciente['numero_documento'] ?? '', ENT_QUOTES, 'UTF-8');
$estCivil = htmlspecialchars($paciente['estado_civil'] ?? '', ENT_QUOTES, 'UTF-8');
$direccion = htmlspecialchars($paciente['direccion'] ?? '', ENT_QUOTES, 'UTF-8');
$departamento = htmlspecialchars($paciente['departamento_nombre'] ?? $paciente['departamento'] ?? '', ENT_QUOTES, 'UTF-8');
$provincia = htmlspecialchars($paciente['provincia_nombre'] ?? $paciente['provincia'] ?? '', ENT_QUOTES, 'UTF-8');
$distrito = htmlspecialchars($paciente['distrito_nombre'] ?? $paciente['distrito'] ?? '', ENT_QUOTES, 'UTF-8');
$telfijo = htmlspecialchars($paciente['telefono'] ?? '', ENT_QUOTES, 'UTF-8');
$celular = htmlspecialchars($paciente['celular'] ?? '', ENT_QUOTES, 'UTF-8');
$correo = htmlspecialchars($paciente['correo'] ?? '', ENT_QUOTES, 'UTF-8');
$numHistoria = htmlspecialchars($paciente['historia_clinica'] ?? $numDoc, ENT_QUOTES, 'UTF-8');
$fechaRegistro = !empty($paciente['created_at']) ? date('d/m/Y', strtotime($paciente['created_at'])) : date('d/m/Y');
$mesesEspanol = ['01' => 'Enero', '02' => 'Febrero', '03' => 'Marzo', '04' => 'Abril', '05' => 'Mayo', '06' => 'Junio', '07' => 'Julio', '08' => 'Agosto', '09' => 'Setiembre', '10' => 'Octubre', '11' => 'Noviembre', '12' => 'Diciembre'];
$fechaFooter = date('d') . ' de ' . ($mesesEspanol[date('m')] ?? date('F')) . ' de ' . date('Y');
$grupoSanguineo = htmlspecialchars($paciente['grupo_sanguineo_nombre'] ?? $paciente['grupo_sanguineo'] ?? '', ENT_QUOTES, 'UTF-8');
$factorRh = htmlspecialchars($paciente['factor_rh'] ?? '', ENT_QUOTES, 'UTF-8');
if ($factorRh === '+') $factorRh = 'Positivo (+)';
if ($factorRh === '-') $factorRh = 'Negativo (-)';
$idPacientePad = str_pad((string)($paciente['numero_afiliacion'] ?? '0'), 8, '0', STR_PAD_LEFT);
// El código de barras visible utiliza Libre Barcode 39; no enviar historias clínicas a servicios externos.
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Historia Clínica - Hoja de Afiliación</title>
    <link href="https://fonts.googleapis.com/css2?family=Libre+Barcode+39&family=Montserrat:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/Clinica_Saas/public/assets/css/ficha_afiliacion.css?v=<?= assetVersion('public/assets/css/ficha_afiliacion.css') ?>">
</head>

<body>
    <div class="document-page">
        <div class="main-wrapper">
            <div class="top-header-row">
                <div class="header-left-col">
                    <div class="brand-container">
                        <div class="brand-logo-circle">
                            <?php if (!empty($logoB64)): ?><img src="<?= $logoB64 ?>" alt="Logo" class="brand-logo-img"><?php endif; ?>
                            <svg viewBox="0 0 24 24">
                                <path d="M12 2C8 2 4 4 4 8c0 3.5 2 7.5 3.5 11 .7 1.6 2.5 3 4.5 3s3.8-1.4 4.5-3C18 15.5 20 11.5 20 8c0-4-4-6-8-6z" />
                                <path d="M8.5 7.5c1.5 1.5 2 1.5 3.5 0 1.5 1.5 2 1.5 3.5 0" />
                            </svg>
                        </div>
                        <div class="brand-titles">
                            <h1><?= $marcaPrimeraLinea ?></h1>
                            <h2><?= $marcaUltimaLinea ?></h2>
                            <div class="subtitle"><?= htmlspecialchars(trim($ubicacionClinica . ($distritoClinica ? ' - ' . $distritoClinica : '')), ENT_QUOTES, 'UTF-8') ?></div>
                            <div class="slogan"><?= $clinicaSlogan ?></div>
                        </div>
                    </div>
                    <div class="title-banner">
                        <h2>HISTORIA CLÍNICA</h2>
                        <p>HOJA DE AFILIACIÓN</p>
                    </div>
                </div>
                <div class="header-right-col">
                    <div class="sede-tag"><?= htmlspecialchars($sedeNombre ?? 'SEDE PRINCIPAL', ENT_QUOTES, 'UTF-8') ?></div>
                    <div class="meta-box-card">
                        <div class="meta-box-inner">
                            <div class="meta-row">
                                <span class="label">N.º de Afiliación:</span>
                                <span class="val"><?= $idPacientePad ?></span>
                            </div>
                            <div class="meta-row">
                                <span class="label">N.º de Historia Clínica:</span>
                                <span class="val"><?= $numHistoria ?></span>
                            </div>
                            <div class="meta-row">
                                <span class="label">Fecha de Registro:</span>
                                <span class="val"><?= $fechaRegistro ?></span>
                            </div>
                            <div class="barcode-wrapper">
                                <div class="barcode">*<?= $numHistoria ?>*</div>
                                <div class="barcode-digits"><?= $numHistoria ?></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="section-bar">
                <div class="section-title">DATOS DEL PACIENTE</div>
            </div>
            <div class="patient-layout">
                <div class="patient-grid">
                    <div class="data-row">
                        <div class="col-label w-145">Apellidos:</div>
                        <div class="col-value"><?= $apellidos ?></div>
                    </div>
                    <div class="data-row">
                        <div class="col-label w-145">Nombres:</div>
                        <div class="col-value"><?= $nombres ?></div>
                    </div>
                    <div class="data-row patient-birth-row">
                        <div class="col-label">F. Nacimiento:</div>
                        <div class="col-value"><?= $fechaNacimiento ?></div>
                        <div class="col-label border-l-blue">Edad:</div>
                        <div class="col-value"><?= $edad ?></div>
                        <div class="col-label border-l-blue">Sexo:</div>
                        <div class="col-value"><?= $sexo ?></div>
                    </div>
                    <div class="data-row">
                        <div class="col-label w-145">Tipo Doc.:</div>
                        <div class="col-value w-105-fixed"><?= $tipoDoc ?></div>
                        <div class="col-label w-140 border-l-blue">N.º Documento:</div>
                        <div class="col-value"><?= $numDoc ?></div>
                    </div>
                    <div class="data-row">
                        <div class="col-label w-145">Estado Civil:</div>
                        <div class="col-value"><?= $estCivil ?></div>
                        <div class="col-label w-85 border-l-blue">Religión:</div>
                        <div class="col-value"><?= $esc($paciente['religion_nombre'] ?? '') ?></div>
                    </div>
                    <div class="data-row">
                        <div class="col-label w-145">Nacionalidad:</div>
                        <div class="col-value"><?= $nacionalidad ?></div>
                        <div class="col-label w-85 border-l-blue">Etnia:</div>
                        <div class="col-value"><?= $esc($paciente['etnia_nombre'] ?? '') ?></div>
                    </div>
                    <div class="data-row">
                        <div class="col-label w-145">Estatura</div>
                        <div class="col-value"><?= htmlspecialchars($estaturaReniec ?? '', ENT_QUOTES, 'UTF-8') ?></div>
                        <div class="col-label w-85 border-l-blue">Idioma:</div>
                        <div class="col-value w-140-fixed"><?= $esc($paciente['idioma_nombre'] ?? '') ?></div>
                    </div>
                </div>
                <div class="photo-wrapper">
                    <div class="photo-frame">
                        <?php if (strlen($fotoB64) > 100): ?><img src="<?= $fotoB64 ?>" alt="Foto del paciente"><?php endif; ?>
                    </div>
                    <div class="photo-caption">Foto del paciente</div>
                </div>
            </div>
            <div class="section-bar">
                <div class="section-title">DATOS DEL DOMICILIO</div>
            </div>
            <div class="unified-box">
                <div class="data-row">
                    <div class="col-label w-145">Dirección:</div>
                    <div class="col-value"><?= $direccion ?></div>
                </div>
                <div class="data-row">
                    <div class="col-label w-145">Departamento:</div>
                    <div class="col-value"><?= $departamento ?></div>
                    <div class="col-label w-130 border-l-blue">Provincia:</div>
                    <div class="col-value"><?= $provincia ?></div>
                </div>
                <div class="data-row">
                    <div class="col-label w-145">Distrito:</div>
                    <div class="col-value"><?= $distrito ?></div>
                    <div class="col-label w-130 border-l-blue">Teléfono Fijo:</div>
                    <div class="col-value"><?= $telfijo ?></div>
                </div>
                <div class="data-row">
                    <div class="col-label w-145">Celular:</div>
                    <div class="col-value"><?= $celular ?></div>
                    <div class="col-label w-130 border-l-blue">Correo:</div>
                    <div class="col-value"><?= $correo ?></div>
                </div>
            </div>
            <div class="section-bar">
                <div class="section-title">INFORMACIÓN ADICIONAL</div>
            </div>
            <div class="unified-box">
                <div class="data-row">
                    <div class="col-label w-170">Grupo Sanguíneo:</div>
                    <div class="col-value w-180-fixed"><?= $grupoSanguineo ?></div>
                    <div class="col-label w-130 border-l-blue">Factor Rh:</div>
                    <div class="col-value"><?= $factorRh ?></div>
                </div>
            </div>
            <?php if ($esMenor): ?>
            <div class="section-bar">
                <div class="section-title">DATOS DE LA MADRE O TUTOR</div>
            </div>
            <div class="unified-box">
                <div class="data-row">
                    <div class="col-label w-145">Apellidos:</div>
                    <div class="col-value"><?= $esc(trim(($paciente['tutor_apellido_paterno'] ?? '') . ' ' . ($paciente['tutor_apellido_materno'] ?? ''))) ?></div>
                </div>
                <div class="data-row">
                    <div class="col-label w-145">Nombres:</div>
                    <div class="col-value"><?= $esc($paciente['tutor_nombres'] ?? '') ?></div>
                </div>
                <div class="data-row">
                    <div class="col-label w-145">Tipo Doc.:</div>
                    <div class="col-value"><?= $esc($tutorTipoNombre ?? '') ?></div>
                    <div class="col-label w-130 border-l-blue">N.º Documento:</div>
                    <div class="col-value"><?= $esc($paciente['tutor_numero_documento'] ?? '') ?></div>
                </div>
                <div class="data-row">
                    <div class="col-label w-145">F. Nacimiento:</div>
                    <div class="col-value"><?= $tutorFecha ?></div>
                    <div class="col-label w-130 border-l-blue">Edad:</div>
                    <div class="col-value"><?= $tutorEdad ?></div>
                </div>
            </div>
            <?php endif; ?>
            <div class="bottom-section">
                <div class="legal-alert">
                    <p>La información registrada en esta ficha es verídica y se encuentra sujeta a la normativa vigente sobre protección de datos personales.</p>
                </div>
                <div class="signature-area">
                    <div class="sig-date <?= !empty($firmaReniec) ? 'has-firma' : '' ?>"><?= htmlspecialchars($ubicacionClinica, ENT_QUOTES, 'UTF-8') ?>, <?= $fechaFooter ?></div>
                    <?php if (!empty($firmaReniec)): ?><img src="data:image/png;base64,<?= htmlspecialchars($firmaReniec, ENT_QUOTES, 'UTF-8') ?>" alt="Firma" class="sig-img"><?php endif; ?>
                    <div class="sig-line"></div>
                    <div class="sig-name"><?= $nombres . ' ' . $apellidos ?></div>
                    <div class="sig-title">Firma del paciente o responsable</div>
                </div>
                <div class="fingerprint-box">
                    <div class="fingerprint-frame"><?php if (!empty($huellaDerechaReniec)): ?><img src="data:image/jpeg;base64,<?= htmlspecialchars($huellaDerechaReniec, ENT_QUOTES, 'UTF-8') ?>" alt="Huella" class="fingerprint-img"><?php endif; ?></div>
                    <div class="fingerprint-text">Huella Digital</div>
                </div>
            </div>
        </div>
        <div class="footer-section">
            <div class="footer-left-info">
                <div><?= htmlspecialchars($clinica['direccion'] ?? '', ENT_QUOTES, 'UTF-8') ?></div>
                <div><?= htmlspecialchars($clinica['telefono'] ?? '', ENT_QUOTES, 'UTF-8') ?></div>
                <div><?= htmlspecialchars($clinica['correo'] ?? '', ENT_QUOTES, 'UTF-8') ?></div>
            </div>
            <div class="footer-curve-right">
                <div class="brand-line-1"><?= $clinicaNombre ?></div>
                <div class="brand-line-2"><?= $clinicaSlogan ?></div>
                <div class="brand-line-dynamic-1"><?= $clinicaNombre ?></div>
                <div class="brand-line-dynamic-2"><?= $clinicaSlogan ?></div>
            </div>
        </div>
    </div>
    <script src="/Clinica_Saas/public/assets/js/ficha_afiliacion.js?v=<?= assetVersion('public/assets/js/ficha_afiliacion.js') ?>"></script>
</body>

</html>