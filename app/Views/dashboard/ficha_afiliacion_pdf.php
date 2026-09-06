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
        $cleanPath = str_replace('\\', '/', $path);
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

$logoPath = !empty($clinica['logo_path']) ? $clinica['logo_path'] : '/Clinica_Saas/public/assets/images/logo-placeholder.png';
$logoB64 = imageToBase64($logoPath);

$fotoPath = !empty($paciente['foto']) ? '/Clinica_Saas/' . $paciente['foto'] : '';
$fotoB64 = imageToBase64($fotoPath);

$clinicaNombre = htmlspecialchars($clinica['nombre_comercial'] ?? 'ClÃƒÂ­nica', ENT_QUOTES, 'UTF-8');
$clinicaDireccion = htmlspecialchars(trim($ubicacionClinica . ($distritoClinica ? ' - ' . $distritoClinica : '')), ENT_QUOTES, 'UTF-8');
$clinicaSlogan = htmlspecialchars($sloganClinica ?? '', ENT_QUOTES, 'UTF-8');
$nombreMarca = html_entity_decode($clinicaNombre, ENT_QUOTES, 'UTF-8');
$partesMarca = preg_split('/\s+/', trim($nombreMarca));
$palabrasDestacadas = count($partesMarca) >= 4 ? 2 : 1;
$marcaUltimaLinea = htmlspecialchars(implode(' ', array_splice($partesMarca, -$palabrasDestacadas)), ENT_QUOTES, 'UTF-8');
$marcaPrimeraLinea = htmlspecialchars(implode(' ', $partesMarca), ENT_QUOTES, 'UTF-8');
$nombres = htmlspecialchars($paciente['nombres'] ?? '', ENT_QUOTES, 'UTF-8');
$apellidos = htmlspecialchars(($paciente['apellido_paterno'] ?? '') . ' ' . ($paciente['apellido_materno'] ?? ''), ENT_QUOTES, 'UTF-8');
$fechaNacimiento = !empty($paciente['fecha_nacimiento']) ? date('d/m/Y', strtotime($paciente['fecha_nacimiento'])) : '';

$edad = '';
if (!empty($paciente['fecha_nacimiento'])) {
    $dob = new DateTime($paciente['fecha_nacimiento']);
    $now = new DateTime();
    $edad = $now->diff($dob)->y . ' aÃƒÂ±os';
}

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

$barcodeUrl = "https://barcode.tec-it.com/barcode.ashx?data=" . urlencode($numHistoria) . "&code=Code128&translate-esc=on&hidehrt=True";
$barcodeB64 = imageToBase64($barcodeUrl);


?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Historia Clínica - Hoja de Afiliación</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Libre+Barcode+39&family=Montserrat:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-navy: #0e4c82;
            --secondary-blue: #1c75bc;
            --light-blue-bg: #e1f0fa;
            --subtle-blue: #f2f8fc;
            --border-blue: #c0daf0;
            --text-dark: #1b2e40;
            --text-muted: #536b82;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            background-color: #525659;
            font-family: 'Montserrat', sans-serif;
            color: var(--text-dark);
            display: flex;
            justify-content: center;
            padding: 20px 0;
        }

        .document-page {
            width: 820px;
            background-color: #ffffff;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            position: relative;
            overflow: hidden;
        }

        .main-wrapper {
            padding: 24px 34px 10px 34px;
        }

        .top-header-row {
            display: flex;
            justify-content: space-between;
            align-items: stretch;
            gap: 16px;
            margin-top: -24px;
            margin-left: -34px;
            margin-right: -34px;
            padding-left: 34px;
            margin-bottom: 12px;
        }

        .header-left-col {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding-top: 24px;
        }

        .brand-container {
            display: flex;
            align-items: center;
            gap: 16px;
            margin-bottom: 18px;
        }

        .brand-logo-circle {
            width: 80px;
            height: 80px;
            border: none;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .brand-logo-circle svg {
            display: none;
            width: 44px;
            height: 44px;
            fill: none;
            stroke: var(--secondary-blue);
            stroke-width: 2.8;
        }

        .brand-titles h1 {
            width: 260px;
            font-size: 19px;
            font-weight: 800;
            text-transform: uppercase;
            color: var(--primary-navy);
            letter-spacing: 0.5px;
            line-height: 1.1;
        }

        .brand-titles h2 {
            display: block;
            font-size: 29px;
            font-weight: 900;
            text-transform: uppercase;
            color: var(--primary-navy);
            letter-spacing: 1.2px;
            line-height: 1.1;
        }

        .brand-titles .subtitle {
            font-size: 11px;
            font-weight: 700;
            color: var(--secondary-blue);
            margin-top: 3px;
            letter-spacing: 0.8px;
        }

        .brand-titles .slogan {
            font-size: 12px;
            font-style: italic;
            color: var(--secondary-blue);
            margin-top: 2px;
        }

        .title-banner {
            background-color: var(--primary-navy);
            border-radius: 8px;
            color: #ffffff;
            padding: 10px 18px;
        }

        .title-banner h2 {
            font-size: 27px;
            font-weight: 800;
            letter-spacing: 1.5px;
            line-height: 1.1;
        }

        .title-banner p {
            font-size: 11.5px;
            letter-spacing: 5px;
            font-weight: 500;
            margin-top: 2px;
        }

        .header-right-col {
            width: 330px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            align-items: flex-end;
            flex-shrink: 0;
            padding-top: 24px;
            padding-right: 34px;
        }

        .sede-tag {
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 1.2px;
            color: #0b1d33;
            text-transform: uppercase;
            padding-right: 12px;
            margin-bottom: 12px;
        }

        .meta-box-card {
            width: 100%;
        }

        .meta-box-inner {
            background-color: #e4f2fb;
            border-radius: 10px;
            padding: 10px 14px 6px 14px;
        }

        .meta-row {
            display: flex;
            justify-content: space-between;
            font-size: 11.5px;
            margin-bottom: 4px;
            color: var(--primary-navy);
        }

        .meta-row .label {
            font-weight: 600;
        }

        .meta-row .val {
            font-weight: 700;
        }

        .barcode-wrapper {
            text-align: center;
            margin-top: 8px;
        }

        .barcode {
            font-family: 'Libre Barcode 39', cursive;
            font-size: 46px;
            line-height: 0.85;
            color: #000;
        }

        .barcode-digits {
            font-size: 13px;
            font-weight: 700;
            letter-spacing: 2px;
            color: #000;
        }

        .section-bar {
            background-color: var(--light-blue-bg);
            border-radius: 18px;
            height: 32px;
            display: flex;
            align-items: center;
            margin-top: 14px;
            margin-bottom: 10px;
        }

        .section-number {
            width: 32px;
            height: 32px;
            background-color: var(--primary-navy);
            color: #ffffff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            font-weight: 800;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.15);
        }

        .section-title {
            font-size: 13.5px;
            font-weight: 800;
            color: var(--primary-navy);
            letter-spacing: 0.8px;
            margin-left: 14px;
        }

        .patient-layout {
            display: flex;
            gap: 12px;
        }

        .patient-grid {
            flex: 1;
            display: flex;
            flex-direction: column;
            border: 1px solid var(--border-blue);
        }

        .data-row {
            display: flex;
            border-bottom: 1px solid var(--border-blue);
            min-height: 28px;
        }

        .data-row:last-child {
            border-bottom: none;
        }

        .col-label {
            background-color: var(--subtle-blue);
            font-size: 11px;
            font-weight: 700;
            color: var(--primary-navy);
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 0 10px;
            border-right: 1px solid var(--border-blue);
            flex-shrink: 0;
        }

        .col-label i {
            font-size: 12px;
            color: var(--secondary-blue);
            width: 14px;
            text-align: center;
        }

        .col-value {
            flex: 1;
            background-color: #ffffff;
            font-size: 11.5px;
            color: var(--text-dark);
            font-weight: 600;
            display: flex;
            align-items: center;
            padding: 0 10px;
        }

        .photo-wrapper {
            width: 140px;
            background-color: #eaf4fb;
            border-radius: 6px;
            padding: 8px;
            display: flex;
            flex-direction: column;
            align-items: center;
            flex-shrink: 0;
        }

        .photo-frame {
            width: 100%;
            height: 155px;
            background-color: #ffffff;
            border-radius: 4px;
            overflow: hidden;
            box-shadow: 0 1px 4px rgba(0, 0, 0, 0.1);
        }

        .photo-frame img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .photo-caption {
            margin-top: 8px;
            font-size: 11px;
            font-weight: 700;
            color: var(--primary-navy);
            text-align: center;
        }

        .unified-box {
            border: 1px solid var(--border-blue);
            display: flex;
            flex-direction: column;
        }

        .bottom-section {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            margin-top: 20px;
            margin-bottom: 24px;
            padding-top: 4px;
        }

        .legal-alert {
            width: 380px;
            background-color: var(--light-blue-bg);
            border-radius: 8px;
            padding: 12px;
            display: flex;
            gap: 10px;
            align-items: center;
        }

        .legal-alert i {
            font-size: 20px;
            color: var(--primary-navy);
            flex-shrink: 0;
        }

        .legal-alert p {
            font-size: 10.5px;
            line-height: 1.35;
            font-weight: 600;
            color: var(--primary-navy);
        }

        .signature-area {
            display: flex;
            flex-direction: column;
            align-items: center;
            width: 200px;
        }

        .sig-date {
            font-size: 11px;
            font-weight: 700;
            color: var(--primary-navy);
            margin-bottom: 60px;
            text-align: center;
        }

        .sig-line {
            width: 100%;
            border-top: 1.5px solid #222;
            margin-bottom: 4px;
        }

        .sig-name {
            font-size: 10.5px;
            font-weight: 800;
            color: #000;
        }

        .sig-title {
            font-size: 10px;
            color: var(--text-muted);
            font-weight: 600;
        }

        .fingerprint-box {
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .fingerprint-frame {
            width: 90px;
            height: 100px;
            border: 1px solid #9bb5cc;
            border-radius: 12px;
            background: #ffffff;
        }

        .fingerprint-text {
            font-size: 10.5px;
            font-weight: 700;
            color: var(--text-muted);
            margin-top: 6px;
        }

        .footer-section {
            background-color: var(--primary-navy);
            color: #ffffff;
            height: 60px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: relative;
            padding: 0 24px;
        }

        .footer-left-info {
            display: flex;
            align-items: center;
            gap: 14px;
            font-size: 10.5px;
            font-weight: 500;
        }

        .footer-left-info i {
            margin-right: 5px;
        }

        .footer-curve-right {
            position: absolute;
            right: 0;
            top: 0;
            bottom: 0;
            background-color: #eaf4fa;
            width: 220px;
            border-top-left-radius: 36px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding-left: 24px;
        }

        .footer-curve-right .brand-line-1 {
            color: var(--primary-navy);
            font-weight: 800;
            font-size: 10.5px;
            letter-spacing: 0.2px;
        }

        .footer-curve-right .brand-line-2 {
            color: var(--secondary-blue);
            font-weight: 600;
            font-size: 10px;
        }

        .footer-curve-right .brand-line-1,
        .footer-curve-right .brand-line-2 {
            display: none;
        }

        .footer-curve-right .brand-line-dynamic-1 {
            color: var(--primary-navy);
            font-weight: 800;
            font-size: 10.5px;
        }

        .footer-curve-right .brand-line-dynamic-2 {
            color: var(--secondary-blue);
            font-weight: 600;
            font-size: 10px;
        }

        .footer-social-icons {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-right: 215px;
            font-size: 15px;
        }

        .footer-divider {
            width: 1px;
            height: 18px;
            background-color: rgba(255, 255, 255, 0.4);
            margin-right: 12px;
        }

        @media print {
            @page {
                size: A4 portrait;
                margin: 10mm 0.5mm 10mm 0;
            }

            body {
                background-color: #ffffff;
                padding: 0;
            }

            .document-page {
                width: 100%;
                box-shadow: none;
            }
        }
    </style>
</head>

<body>

    <div class="document-page">
        <div class="main-wrapper">

            <div class="top-header-row">

                <div class="header-left-col">
                    <div class="brand-container">
                        <div class="brand-logo-circle">
                            <?php if (!empty($logoB64)): ?><img src="<?= $logoB64 ?>" alt="Logo" style="width:70px;height:70px;object-fit:contain;"><?php endif; ?>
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
                <div class="section-number">1</div>
                <div class="section-title">DATOS DEL PACIENTE</div>
            </div>

            <div class="patient-layout">
                <div class="patient-grid">
                    <div class="data-row">
                        <div class="col-label" style="width: 145px;"><i class="fa-solid fa-user"></i> Apellidos:</div>
                        <div class="col-value"><?= $apellidos ?></div>
                    </div>
                    <div class="data-row">
                        <div class="col-label" style="width: 145px;"><i class="fa-solid fa-user"></i> Nombres:</div>
                        <div class="col-value"><?= $nombres ?></div>
                    </div>
                    <div class="data-row">
                        <div class="col-label" style="width: 145px;"><i class="fa-solid fa-calendar-days"></i> F. Nacimiento:</div>
                        <div class="col-value" style="width: 105px; flex: none;"><?= $fechaNacimiento ?></div>
                        <div class="col-label" style="width: 55px; border-left: 1px solid var(--border-blue);">Edad:</div>
                        <div class="col-value" style="width: 80px; flex: none;"><?= $edad ?></div>
                        <div class="col-label" style="width: 75px; border-left: 1px solid var(--border-blue);"><i class="fa-solid fa-venus-mars"></i> Sexo:</div>
                        <div class="col-value"><?= $sexo ?></div>
                    </div>
                    <div class="data-row">
                        <div class="col-label" style="width: 145px;"><i class="fa-solid fa-id-card"></i> Tipo Doc.:</div>
                        <div class="col-value" style="width: 105px; flex: none;"><?= $tipoDoc ?></div>
                        <div class="col-label" style="width: 140px; border-left: 1px solid var(--border-blue);">N.º Documento:</div>
                        <div class="col-value"><?= $numDoc ?></div>
                    </div>
                    <div class="data-row">
                        <div class="col-label" style="width: 145px;"><i class="fa-solid fa-ring"></i> Estado Civil:</div>
                        <div class="col-value"><?= $estCivil ?></div>
                    </div>
                    <div class="data-row">
                        <div class="col-label" style="width: 145px;"><i class="fa-solid fa-globe"></i> Nacionalidad:</div>
                        <div class="col-value"><?= $nacionalidad ?></div>
                    </div>
                    <div class="data-row">
                        <div class="col-label" style="width: 145px;"><i class="fa-solid fa-location-dot"></i> Estatura</div>
                        <div class="col-value"><?= htmlspecialchars($estaturaReniec ?? '', ENT_QUOTES, 'UTF-8') ?></div>
                        <div class="col-label" style="width: 85px; border-left: 1px solid var(--border-blue);"><i class="fa-solid fa-comment-dots"></i> Idioma:</div>
                        <div class="col-value" style="width: 140px; flex: none;">Español</div>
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
                <div class="section-number">2</div>
                <div class="section-title">DATOS DE CONTACTO</div>
            </div>

            <div class="unified-box">
                <div class="data-row">
                    <div class="col-label" style="width: 145px;"><i class="fa-solid fa-house"></i> DirecciÃƒÂ³n:</div>
                    <div class="col-value"><?= $direccion ?></div>
                </div>
                <div class="data-row">
                    <div class="col-label" style="width: 145px;"><i class="fa-solid fa-location-dot"></i> Departamento:</div>
                    <div class="col-value" style="width: 155px; flex: none;"><?= $departamento ?></div>
                    <div class="col-label" style="width: 85px; border-left: 1px solid var(--border-blue);">Provincia:</div>
                    <div class="col-value" style="width: 150px; flex: none;"><?= $provincia ?></div>
                    <div class="col-label" style="width: 80px; border-left: 1px solid var(--border-blue);">Distrito:</div>
                    <div class="col-value"><?= $distrito ?></div>
                </div>
                <div class="data-row">
                    <div class="col-label" style="width: 145px;"><i class="fa-solid fa-phone"></i> TelÃƒÂ©fono Fijo:</div>
                    <div class="col-value" style="width: 155px; flex: none;"><?= $telfijo ?></div>
                    <div class="col-label" style="width: 85px; border-left: 1px solid var(--border-blue);"><i class="fa-solid fa-mobile-screen"></i> Celular:</div>
                    <div class="col-value" style="width: 90px; flex: none;"><?= $celular ?></div>
                    <div class="col-label" style="width: 80px; border-left: 1px solid var(--border-blue);"><i class="fa-solid fa-envelope"></i> Correo:</div>
                    <div class="col-value"><?= $correo ?></div>
                </div>
            </div>

            <div class="section-bar">
                <div class="section-number">3</div>
                <div class="section-title">INFORMACIÓN ADICIONAL</div>
            </div>

            <div class="unified-box">
                <div class="data-row">
                    <div class="col-label" style="width: 170px;"><i class="fa-solid fa-droplet"></i> Grupo Sanguíneo:</div>
                    <div class="col-value" style="width: 180px; flex: none;"><?= $grupoSanguineo ?></div>
                    <div class="col-label" style="width: 130px; border-left: 1px solid var(--border-blue);"><i class="fa-solid fa-flask"></i> Factor Rh:</div>
                    <div class="col-value"><?= $factorRh ?></div>
                </div>
            </div>

            <div class="bottom-section">
                <div class="legal-alert">
                    <i class="fa-solid fa-circle-info"></i>
                    <p>La información registrada en esta ficha es verídica y se encuentra sujeta a la normativa vigente sobre protección de datos personales.</p>
                </div>

                <div class="signature-area">
                    <div class="sig-date"><?= htmlspecialchars($ubicacionClinica, ENT_QUOTES, 'UTF-8') ?>, <?= $fechaFooter ?></div>
                    <?php if (!empty($firmaReniec)): ?><img src="data:image/png;base64,<?= htmlspecialchars($firmaReniec, ENT_QUOTES, 'UTF-8') ?>" alt="Firma" style="max-width:180px;height:45px;object-fit:contain;"><?php endif; ?>
                    <div class="sig-line"></div>
                    <div class="sig-name"><?= $nombres . ' ' . $apellidos ?></div>
                    <div class="sig-title">Firma del paciente o responsable</div>
                </div>

                <div class="fingerprint-box">
                    <div class="fingerprint-frame"><?php if (!empty($huellaDerechaReniec)): ?><img src="data:image/jpeg;base64,<?= htmlspecialchars($huellaDerechaReniec, ENT_QUOTES, 'UTF-8') ?>" alt="Huella" style="width:100%;height:100%;object-fit:contain;"><?php endif; ?></div>
                    <div class="fingerprint-text">Huella Digital</div>
                </div>
            </div>

        </div>

        <div class="footer-section">
            <div class="footer-left-info">
                <div><i class="fa-solid fa-location-dot"></i> <?= htmlspecialchars($clinica['direccion'] ?? '', ENT_QUOTES, 'UTF-8') ?></div>
                <div><i class="fa-solid fa-phone"></i> <?= htmlspecialchars($clinica['telefono'] ?? '', ENT_QUOTES, 'UTF-8') ?></div>
                <div><i class="fa-solid fa-envelope"></i> <?= htmlspecialchars($clinica['correo'] ?? '', ENT_QUOTES, 'UTF-8') ?></div>
            </div>

            <div style="display: flex; align-items: center;">
                <div class="footer-divider"></div>
                <div class="footer-social-icons">
                    <i class="fa-brands fa-facebook"></i>
                    <i class="fa-brands fa-instagram"></i>
                </div>
            </div>

            <div class="footer-curve-right">
                <div class="brand-line-dynamic-1"><?= $clinicaNombre ?></div>
                <div class="brand-line-dynamic-2"><?= $clinicaSlogan ?></div>
            </div>
        </div>

    </div>

    <script>
        document.addEventListener('contextmenu', function(event) {
            event.preventDefault();
        });
    </script>
</body>

</html>