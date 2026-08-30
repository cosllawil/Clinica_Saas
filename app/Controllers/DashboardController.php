<?php

declare(strict_types=1);

final class DashboardController
{
    public function __construct()
    {
        // Require active session to access any dashboard route
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        if (empty($_SESSION['usuario_id'])) {
            header('Location: /Clinica_Saas/');
            exit;
        }
    }

    public function index(): void
    {
        require_once __DIR__ . '/../Core/Database.php';
        $userStatement = Database::connection()->prepare('SELECT email, apellidos FROM usuarios WHERE id_usuario = ? LIMIT 1');
        $userStatement->execute([(int) $_SESSION['usuario_id']]);
        if ($userData = $userStatement->fetch()) {
            $_SESSION['email'] = $userData['email'] ?? '';
            $_SESSION['apellidos'] = $userData['apellidos'] ?? '';
        }
        $showTrialBanner = false;
        $trialDaysLeft = 0;
        $hideWelcomeBanner = false;
        $bannerType = 'trial'; // 'trial' o 'expiring' o 'expired'
        $isExpired = false;
        $daysExpired = 0;
        
        if (($_SESSION['tipo_usuario'] ?? '') !== 'SUPERADMIN' && !empty($_SESSION['clinica_id'])) {
            $db = Database::connection();
            
            // 1. Verificar tabla de suscripciones
            $stmtSusc = $db->prepare("SELECT estado, trial_ends_at, ends_at FROM suscripciones WHERE clinica_id = ? ORDER BY id_suscripcion DESC LIMIT 1");
            $stmtSusc->execute([(int)$_SESSION['clinica_id']]);
            $susc = $stmtSusc->fetch(PDO::FETCH_ASSOC);
            
            $now = new DateTime();

            if ($susc) {
                if ($susc['estado'] === 'TRIAL' && !empty($susc['trial_ends_at'])) {
                    $endDate = new DateTime($susc['trial_ends_at']);
                    
                    // Cálculo de diferencia en días considerando signo
                    $interval = $now->diff($endDate);
                    $daysLeft = $interval->invert ? -$interval->days : $interval->days;
                    
                    $trialDaysLeft = $daysLeft;
                    
                    if ($daysLeft < 0) {
                        $isExpired = true;
                        $daysExpired = abs($daysLeft);
                        $showTrialBanner = true;
                        $hideWelcomeBanner = true;
                        $bannerType = 'expired';
                    } else {
                        $showTrialBanner = true;
                        $hideWelcomeBanner = true;
                        $bannerType = 'trial';
                    }
                } elseif ($susc['estado'] === 'ACTIVE' && !empty($susc['ends_at'])) {
                    $endDate = new DateTime($susc['ends_at']);
                    
                    $interval = $now->diff($endDate);
                    $daysLeft = $interval->invert ? -$interval->days : $interval->days;
                    
                    if ($daysLeft < 0) {
                        $isExpired = true;
                        $daysExpired = abs($daysLeft);
                        $trialDaysLeft = $daysLeft;
                        $showTrialBanner = true;
                        $hideWelcomeBanner = true;
                        $bannerType = 'expired';
                    } elseif ($daysLeft <= 2) {
                        $trialDaysLeft = $daysLeft;
                        $showTrialBanner = true;
                        $hideWelcomeBanner = true;
                        $bannerType = 'expiring';
                    }
                }
            } else {
                // 2. Fallback: usar la fecha de creación de la clínica + 15 días
                $stmtClin = $db->prepare("SELECT created_at FROM clinicas WHERE id_clinica = ? LIMIT 1");
                $stmtClin->execute([(int)$_SESSION['clinica_id']]);
                $clinica = $stmtClin->fetch(PDO::FETCH_ASSOC);
                
                if ($clinica) {
                    $createdAt = new DateTime($clinica['created_at']);
                    $endDate = (clone $createdAt)->modify('+15 days');
                    
                    $interval = $now->diff($endDate);
                    $daysLeft = $interval->invert ? -$interval->days : $interval->days;
                    
                    $trialDaysLeft = $daysLeft;
                    
                    if ($daysLeft < 0) {
                        $isExpired = true;
                        $daysExpired = abs($daysLeft);
                        $showTrialBanner = true;
                        $hideWelcomeBanner = true;
                        $bannerType = 'expired';
                    } else {
                        $showTrialBanner = true;
                        $hideWelcomeBanner = true;
                        $bannerType = 'trial';
                    }
                }
            }
            
            // Guardar en sesión para el Router (Hard Lockout global)
            $_SESSION['suscripcion_expirada'] = $isExpired;
            $_SESSION['dias_vencidos'] = $daysExpired;
            
            // Si está en Fase 2 (Bloqueo Duro), redirigir inmediatamente sin renderizar el dashboard
            if ($isExpired && $daysExpired > 7) {
                header('Location: /Clinica_Saas/suscripcion');
                exit;
            }
        }

        // La vista index.php decidirá si muestra el asistente o el dashboard.
        $db = Database::connection();
        $isSuperadmin = ($_SESSION['tipo_usuario'] ?? '') === 'SUPERADMIN';
        
        if ($isSuperadmin) {
            // METRICAS SAAS
            $stmtClinicas = $db->query("SELECT COUNT(*) FROM clinicas WHERE estado = 'ACTIVA'");
            $total_clinicas = $stmtClinicas->fetchColumn();

            $stmtNuevos = $db->query("SELECT COUNT(*) FROM clinicas WHERE MONTH(created_at) = MONTH(CURRENT_DATE()) AND YEAR(created_at) = YEAR(CURRENT_DATE())");
            $nuevos_registros = $stmtNuevos->fetchColumn();

            // Tasa de abandono (clínicas suspendidas o canceladas)
            $stmtAbandono = $db->query("SELECT COUNT(*) FROM clinicas WHERE estado IN ('SUSPENDIDA', 'CANCELADA')");
            $clinicas_baja = $stmtAbandono->fetchColumn();
            $tasa_abandono = ($total_clinicas + $clinicas_baja > 0) ? round(($clinicas_baja / ($total_clinicas + $clinicas_baja)) * 100, 1) : 0;

            // MRR Estimado (asumimos un ticket promedio de S/ 150 por clínica activa)
            $mrr_estimado = $total_clinicas * 150;

            // Clínicas por vencer (Top 5)
            $stmtVencer = $db->query("
                SELECT c.nombre_comercial, s.estado, s.ends_at, s.trial_ends_at 
                FROM suscripciones s 
                JOIN clinicas c ON s.clinica_id = c.id_clinica 
                WHERE s.estado IN ('TRIAL', 'ACTIVE') 
                ORDER BY LEAST(COALESCE(s.ends_at, '9999-12-31'), COALESCE(s.trial_ends_at, '9999-12-31')) ASC 
                LIMIT 5
            ");
            $clinicas_por_vencer = $stmtVencer->fetchAll(PDO::FETCH_ASSOC);

        } elseif (!empty($_SESSION['clinica_id'])) {
            // METRICAS CLINICA TENANT
            $c_id = (int) $_SESSION['clinica_id'];
            
            $stmtPac = $db->prepare("SELECT COUNT(*) FROM pacientes WHERE clinica_id = ?");
            $stmtPac->execute([$c_id]);
            $total_pacientes = $stmtPac->fetchColumn();

            $stmtCitasM = $db->prepare("SELECT COUNT(*) FROM citas WHERE clinica_id = ? AND MONTH(fecha_cita) = MONTH(CURRENT_DATE()) AND YEAR(fecha_cita) = YEAR(CURRENT_DATE())");
            $stmtCitasM->execute([$c_id]);
            $citas_mes = $stmtCitasM->fetchColumn();

            $stmtIng = $db->prepare("SELECT COALESCE(SUM(total), 0) FROM comprobantes WHERE clinica_id = ? AND estado = 'EMITIDO' AND MONTH(fecha) = MONTH(CURRENT_DATE()) AND YEAR(fecha) = YEAR(CURRENT_DATE())");
            $stmtIng->execute([$c_id]);
            $ingresos_mes = $stmtIng->fetchColumn();

            // Proximas citas de hoy
            $stmtProx = $db->prepare("
                SELECT c.hora_cita, c.estado, p.nombres, p.apellido_paterno, p.apellido_materno
                FROM citas c
                JOIN pacientes p ON c.paciente_id = p.id_paciente
                WHERE c.clinica_id = ? AND c.fecha_cita = CURRENT_DATE() AND c.estado IN ('RESERVADA', 'CONFIRMADA')
                ORDER BY c.hora_cita ASC
                LIMIT 5
            ");
            $stmtProx->execute([$c_id]);
            $proximas_citas = $stmtProx->fetchAll(PDO::FETCH_ASSOC);
        }

        // Clinic is ACTIVO, load the main TailAdmin dashboard
        require __DIR__ . '/../Views/dashboard/index.php';
    }
    
    // El método setup() fue eliminado porque el Wizard ahora vive dentro de index()
    
    public function perfil(): void
    {
        require_once __DIR__ . '/../Core/Database.php';
        $db = Database::connection();
        $stmt = $db->prepare('SELECT nombres, apellidos, email, sexo, dni, foto FROM usuarios WHERE id_usuario = ? LIMIT 1');
        $stmt->execute([(int) $_SESSION['usuario_id']]);
        $userData = $stmt->fetch(PDO::FETCH_ASSOC);

        $activeView = 'perfil';
        $hideWelcomeBanner = true;
        require __DIR__ . '/../Views/dashboard/index.php';
    }

    public function updatePerfil(): void
    {
        require_once __DIR__ . '/../Core/Database.php';
        $db = Database::connection();
        
        $nombres = trim($_POST['nombres'] ?? '');
        $apellidos = trim($_POST['apellidos'] ?? '');
        $sexo = $_POST['sexo'] ?? 'M';
        $dni = trim($_POST['dni'] ?? '');

        $isAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest';

        if (empty($nombres) || empty($dni) || strlen($dni) !== 8) {
            if ($isAjax) {
                header('Content-Type: application/json');
                echo json_encode(['success' => false, 'message' => 'Por favor, completa todos los campos requeridos, incluyendo tu DNI válido de 8 dígitos.']);
                exit;
            }
            header('Location: /Clinica_Saas/perfil?error=1');
            exit;
        }

        // Manejo de la foto
        $fotoPath = null;
        $uploadDir = __DIR__ . '/../../public/uploads/avatars/';
        
        if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
            // Opción A: Subida manual de archivo
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            $fileInfo = pathinfo($_FILES['foto']['name']);
            $ext = strtolower($fileInfo['extension']);
            if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])) {
                $newFilename = 'avatar_' . $_SESSION['usuario_id'] . '_' . time() . '.' . $ext;
                if (move_uploaded_file($_FILES['foto']['tmp_name'], $uploadDir . $newFilename)) {
                    $fotoPath = $newFilename;
                }
            }
        } elseif (!empty($_POST['foto_base64'])) {
            // Opción B: Foto traída de RENIEC en formato base64
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            $base64Data = $_POST['foto_base64'];
            // Limpiar la cadena por si incluye el prefijo 'data:image/jpeg;base64,'
            if (strpos($base64Data, 'data:image') === 0) {
                $parts = explode(',', $base64Data);
                if (count($parts) === 2) {
                    $base64Data = $parts[1];
                }
            }
            
            $imageData = base64_decode($base64Data);
            if ($imageData !== false) {
                // Forzamos la extensión .jpg ya que RENIEC suele devolver JPGs
                $newFilename = 'avatar_reniec_' . $_SESSION['usuario_id'] . '_' . time() . '.jpg';
                if (file_put_contents($uploadDir . $newFilename, $imageData)) {
                    $fotoPath = $newFilename;
                }
            }
        }

        if ($fotoPath) {
            $stmt = $db->prepare('UPDATE usuarios SET nombres = ?, apellidos = ?, sexo = ?, dni = ?, foto = ? WHERE id_usuario = ?');
            $stmt->execute([$nombres, $apellidos, $sexo, $dni, $fotoPath, (int)$_SESSION['usuario_id']]);
            $_SESSION['foto'] = $fotoPath;
        } else {
            $stmt = $db->prepare('UPDATE usuarios SET nombres = ?, apellidos = ?, sexo = ?, dni = ? WHERE id_usuario = ?');
            $stmt->execute([$nombres, $apellidos, $sexo, $dni, (int)$_SESSION['usuario_id']]);
        }

        $_SESSION['nombres'] = $nombres;
        $_SESSION['apellidos'] = $apellidos;
        $_SESSION['sexo'] = $sexo;
        $_SESSION['dni'] = $dni;
        $_SESSION['perfil_completado'] = true;

        if ($isAjax) {
            header('Content-Type: application/json');
            echo json_encode(['success' => true, 'message' => 'Tus datos se actualizaron correctamente.']);
            exit;
        }

        header('Location: /Clinica_Saas/perfil?success=1');
        exit;
    }

    public function saveSetup(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit;
        }
        
        // Ensure they are pending
        if (!empty($_SESSION['clinica_configurada']) && $_SESSION['clinica_configurada'] === true) {
            echo json_encode(['success' => false, 'error' => 'La clínica ya está configurada.']);
            exit;
        }
        
        $clinicaId = $_SESSION['clinica_id'] ?? null;
        if (!$clinicaId) {
            echo json_encode(['success' => false, 'error' => 'No se encontró la clínica en sesión.']);
            exit;
        }
        
        // Retrieve basic data
        $moneda = $_POST['moneda'] ?? 'PEN';
        $zonaHoraria = $_POST['zona_horaria'] ?? 'America/Lima';
        $departamento = $_POST['departamento'] ?? '';
        $provincia = $_POST['provincia'] ?? '';
        $distrito = $_POST['distrito'] ?? '';
        
        // Handle logo upload
        $logoPath = null;
        if (isset($_FILES['logo']) && $_FILES['logo']['error'] === UPLOAD_ERR_OK) {
            $tmpName = $_FILES['logo']['tmp_name'];
            $name = basename($_FILES['logo']['name']);
            $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
            if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])) {
                $uploadDir = __DIR__ . '/../../public/uploads/logos/';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0755, true);
                }
                $newFileName = 'logo_' . $clinicaId . '_' . time() . '.' . $ext;
                if (move_uploaded_file($tmpName, $uploadDir . $newFileName)) {
                    $logoPath = '/Clinica_Saas/public/uploads/logos/' . $newFileName;
                }
            }
        }
        
        require_once __DIR__ . '/../Core/Database.php';
        $db = Database::connection();
        
        try {
            $db->beginTransaction();
            
            // 1. Update clinicas (moneda, timezone, logo_path, estado = 'ACTIVA')
            if ($logoPath) {
                $stmt = $db->prepare("UPDATE clinicas SET moneda = ?, timezone = ?, logo_path = ?, estado = 'ACTIVA' WHERE id_clinica = ?");
                $stmt->execute([$moneda, $zonaHoraria, $logoPath, $clinicaId]);
            } else {
                $stmt = $db->prepare("UPDATE clinicas SET moneda = ?, timezone = ?, estado = 'ACTIVA' WHERE id_clinica = ?");
                $stmt->execute([$moneda, $zonaHoraria, $clinicaId]);
            }
            
            // 2. Insert into clinica_configuracion (dynamic fields, including location)
            $excludedFields = ['moneda', 'zona_horaria'];
            
            $stmtConfig = $db->prepare("INSERT INTO clinica_configuracion (clinica_id, clave, valor, tipo) VALUES (?, ?, ?, ?) ON DUPLICATE KEY UPDATE valor = VALUES(valor), tipo = VALUES(tipo)");
            
            foreach ($_POST as $key => $value) {
                if (!in_array($key, $excludedFields)) {
                    // Determine type (simple inference)
                    $tipo = 'STRING';
                    if (is_numeric($value)) {
                        $tipo = (strpos((string)$value, '.') !== false) ? 'DECIMAL' : 'INT';
                    }
                    if (is_bool($value) || $value === 'true' || $value === 'false') {
                        $tipo = 'BOOL';
                    }
                    if (is_array($value)) {
                        $tipo = 'JSON';
                        $value = json_encode($value);
                    }
                    
                    $stmtConfig->execute([$clinicaId, $key, (string)$value, $tipo]);
                }
            }
            
            $db->commit();
            
            // Update session
            $_SESSION['clinica_configurada'] = true;
            
            header('Content-Type: application/json');
            echo json_encode(['success' => true, 'redirect' => '/Clinica_Saas/dashboard']);
        } catch (\PDOException $e) {
            $db->rollBack();
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'error' => 'Error al guardar la configuración: ' . $e->getMessage()]);
        }
        exit;
    }
    
    public function suscripcion(): void
    {
        // Require active session to access any dashboard route
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        if (empty($_SESSION['usuario_id'])) {
            header('Location: /Clinica_Saas/');
            exit;
        }

        require __DIR__ . '/../Views/dashboard/suscripcion.php';
    }

    public function consultaDNI(): void
    {
        header('Content-Type: application/json');
        
        $input = json_decode(file_get_contents('php://input'), true);
        $dni = $input['dni'] ?? '';
        
        if (strlen($dni) !== 8) {
            echo json_encode(['success' => false, 'message' => 'DNI inválido']);
            return;
        }

        require_once __DIR__ . '/../Core/Database.php';
        $db = Database::connection();

        // 1. Consultar la caché local primero
        $stmt = $db->prepare("SELECT raw_json FROM reniec_cache WHERE dni = ? LIMIT 1");
        $stmt->execute([$dni]);
        if ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            // Si existe en caché, retornamos el JSON guardado directamente
            echo $row['raw_json'];
            return;
        }

        // 2. Si no existe, llamar a la API externa
        $url = 'https://api.masitaprex.com/v3/consulta/dni';
        $data = array('dni' => $dni);
        
        $apiKey = $_ENV['RENIEC_API_KEY'] ?? '';
        $headers = array(
            'x-api-key: ' . $apiKey,
            'Content-Type: application/json'
        );

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

        $response = curl_exec($ch);
        curl_close($ch);
        
        if ($response) {
            $responseData = json_decode($response, true);
            // 3. Si la respuesta es exitosa y contiene data, guardar en caché
            if (isset($responseData['success']) && $responseData['success'] === true && !empty($responseData['data']['result'])) {
                $stmtInsert = $db->prepare("INSERT IGNORE INTO reniec_cache (dni, raw_json) VALUES (?, ?)");
                $stmtInsert->execute([$dni, $response]);
            }
            
            // Retornamos la respuesta de la API al cliente
            echo $response;
        } else {
            echo json_encode(['success' => false, 'message' => 'Error de conexión con la API externa.']);
        }
    }
}
