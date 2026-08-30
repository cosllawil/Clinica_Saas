<?php

declare(strict_types=1);

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Require Composer autoloader
require_once __DIR__ . '/../../vendor/autoload.php';

final class MailService
{
    public function sendVerificationCode(string $email, string $code): bool
    {
        error_log("=== CODIGO DE VERIFICACION PARA $email: $code ===");
        $pass = getenv('SMTP_PASS') ?: '';
        if (empty($pass) || $pass === 'tu_contraseña_de_aplicacion') {
            error_log("Credenciales SMTP no configuradas. Saltando envio de email.");
            return true;
        }

        // Check SMTP connection quickly before initializing PHPMailer to prevent 30-second hangs on Windows
        $host = getenv('SMTP_HOST') ?: 'smtp.gmail.com';
        $port = (int) (getenv('SMTP_PORT') ?: 587);
        $conn = @fsockopen($host, $port, $errno, $errstr, 2.0);
        if (!$conn) {
            error_log("SMTP Port blocked or unreachable ($host:$port). Skipping email send to avoid hanging the page.");
            return true; // Simulate success so the user can continue and use the code from the log
        }
        fclose($conn);

        $mail = new PHPMailer(true);

        try {
            // Server settings
            $mail->isSMTP();
            $mail->Host       = $host;
            $mail->SMTPAuth   = true;
            $mail->Username   = getenv('SMTP_USER') ?: '';
            $mail->Password   = getenv('SMTP_PASS') ?: '';
            $mail->Port       = $port;
            
            if ($port === 465) {
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
            } else {
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            }
            
            // Fail fast if connection hangs (common in local XAMPP setups)
            $mail->Timeout = 5;
            
            // Bypass SSL verification issues on local Windows environments
            $mail->SMTPOptions = array(
                'ssl' => array(
                    'verify_peer' => false,
                    'verify_peer_name' => false,
                    'allow_self_signed' => true
                )
            );

            // Recipients
            $fromEmail = getenv('SMTP_FROM_EMAIL') ?: 'no-reply@clinisaas.com';
            $fromName = getenv('SMTP_FROM_NAME') ?: 'CliniSaaS';
            $mail->setFrom($fromEmail, $fromName);
            $mail->addAddress($email);

            // Añadir logo embebido
            $logoPath = __DIR__ . '/../../public/assets/img/LogoLogin.png';
            if (file_exists($logoPath)) {
                $mail->addEmbeddedImage($logoPath, 'logo_clinisaas');
            }

            // Content
            $mail->isHTML(true);
            $mail->CharSet = 'UTF-8';
            $mail->Subject = 'Tu código de verificación de CliniSaaS';
            $mail->Body    = "
            <html>
            <head>
              <title>Verificación de Correo</title>
            </head>
            <body style='margin: 0; padding: 40px 20px; font-family: Arial, sans-serif; background-color: #f5f7fb;'>
              
              <table width='100%' cellpadding='0' cellspacing='0' style='background-color: #f5f7fb;'>
                <tr>
                  <td align='center'>
                    
                    <table width='600' cellpadding='0' cellspacing='0' style='background-color: #ffffff; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); overflow: hidden; margin: 0 auto; text-align: left;'>
                      <tr>
                        <td style='padding: 40px;'>
                          
                          <!-- Logo -->
                          <div style='text-align: center; margin-bottom: 20px;'>
                            " . (file_exists($logoPath) ? "<img src='cid:logo_clinisaas' alt='CliniSaaS Logo' style='max-width: 280px; height: auto;'>" : "<h2 style='color: #0c2143;'>CliniSaaS</h2>") . "
                          </div>
                          
                          <hr style='border: 0; height: 2px; background-color: #0d6efd; margin: 20px 0 30px 0;'>
                          
                          <h2 style='color: #0c2143; font-size: 22px; font-weight: 700; text-align: center; margin-bottom: 25px;'>Código de Verificación</h2>
                          
                          <p style='font-size: 15px; color: #0c2143; font-weight: bold; margin-bottom: 15px;'>¡Hola! Bienvenido a CliniSaaS,</p>
                          
                          <p style='color: #4b5563; font-size: 15px; line-height: 1.6; margin-bottom: 15px;'>Gracias por registrarte. Para continuar con el proceso, necesitamos verificar tu dirección de correo electrónico.</p>
                          
                          <p style='color: #4b5563; font-size: 15px; line-height: 1.6; margin-bottom: 25px;'>Ingresa el siguiente código de verificación en la pantalla de registro:</p>
                          
                          <!-- Código -->
                          <div style='background-color: #f1f5f9; padding: 20px; text-align: center; font-size: 32px; font-weight: bold; letter-spacing: 12px; color: #0d6efd; border-radius: 8px; margin-bottom: 25px;'>
                            {$code}
                          </div>
                          
                          <!-- Expiración -->
                          <div style='background-color: #eef2fb; border: 1px solid #dbe4f4; border-radius: 8px; padding: 15px; text-align: center; margin-bottom: 25px; width: 80%; margin-left: auto; margin-right: auto;'>
                            <img src='https://img.icons8.com/ios-filled/20/0d6efd/time.png' alt='Clock' style='vertical-align: middle; margin-right: 8px; width: 18px; height: 18px; margin-top: -2px;'>
                            <span style='color: #0c2143; font-weight: 600; font-size: 14px; vertical-align: middle;'>Este código expirará en 10 minutos.</span>
                          </div>
                          
                          <!-- Bloque de seguridad -->
                          <table width='100%' cellpadding='0' cellspacing='0' style='background-color: #f1f5f9; border-radius: 8px;'>
                            <tr>
                              <td style='padding: 20px;' valign='middle'>
                                <table width='100%' cellpadding='0' cellspacing='0'>
                                  <tr>
                                    <td width='55' valign='middle'>
                                      <div style='width: 40px; height: 40px; background-color: #0d6efd; border-radius: 50%; text-align: center; line-height: 40px;'>
                                        <img src='https://img.icons8.com/ios-filled/20/ffffff/shield.png' alt='Shield' style='vertical-align: middle; width: 20px; height: 20px;'>
                                      </div>
                                    </td>
                                    <td valign='middle'>
                                      <h4 style='margin: 0 0 5px 0; color: #0c2143; font-size: 15px; font-weight: 600;'>Por tu seguridad</h4>
                                      <p style='margin: 0; color: #4b5563; font-size: 14px; line-height: 1.5;'>CliniSaaS nunca te pedirá tu contraseña u otra información sensible por correo electrónico.</p>
                                    </td>
                                  </tr>
                                </table>
                              </td>
                            </tr>
                          </table>
                          
                          <hr style='border: 0; height: 2px; background-color: #0d6efd; margin: 30px 0 20px 0;'>
                          
                          <!-- Footer -->
                          <div style='text-align: center; margin-bottom: 15px;'>
                            <a href='#' style='text-decoration: none; margin: 0 5px; display: inline-block;'><img src='https://img.icons8.com/ios-filled/24/0c2143/domain.png' width='24' height='24'></a>
                            <a href='#' style='text-decoration: none; margin: 0 5px; display: inline-block;'><img src='https://img.icons8.com/ios-filled/24/0c2143/facebook-new.png' width='24' height='24'></a>
                            <a href='#' style='text-decoration: none; margin: 0 5px; display: inline-block;'><img src='https://img.icons8.com/ios-filled/24/0c2143/linkedin.png' width='24' height='24'></a>
                            <a href='#' style='text-decoration: none; margin: 0 5px; display: inline-block;'><img src='https://img.icons8.com/ios-filled/24/0c2143/new-post.png' width='24' height='24'></a>
                          </div>
                          
                          <p style='text-align: center; color: #0d6efd; font-size: 14px; font-weight: 600; margin: 0 0 5px 0;'>CliniSaaS - Sistema Clínico</p>
                          <p style='text-align: center; color: #4b5563; font-size: 13px; margin: 0;'>&copy; " . date('Y') . " Todos los derechos reservados.</p>
                          
                        </td>
                      </tr>
                    </table>
                    
                  </td>
                </tr>
              </table>
              
            </body>
            </html>
            ";

            if (empty($mail->Username) || empty($mail->Password)) {
                // If credentials are not set in .env, just log it and simulate success
                error_log("No SMTP credentials found in .env, skipping real email send.");
                return true;
            }

            $mail->send();
            return true;
        } catch (Exception $e) {
            error_log("Message could not be sent. Mailer Error: {$mail->ErrorInfo}");
            return false;
        }
    }
    public function sendPasswordResetLink(string $email, string $name, string $resetUrl): bool
    {
        error_log("=== RESET PASSWORD LINK PARA $email: $resetUrl ===");
        $pass = getenv('SMTP_PASS') ?: '';
        if (empty($pass) || $pass === 'tu_contraseña_de_aplicacion') {
            error_log("Credenciales SMTP no configuradas. Saltando envio de email.");
            return true;
        }

        $host = getenv('SMTP_HOST') ?: 'smtp.gmail.com';
        $port = (int) (getenv('SMTP_PORT') ?: 587);
        $conn = @fsockopen($host, $port, $errno, $errstr, 2.0);
        if (!$conn) {
            error_log("SMTP Port blocked or unreachable ($host:$port). Skipping email send to avoid hanging the page.");
            return true;
        }
        fclose($conn);

        $mail = new PHPMailer(true);

        try {
            $mail->isSMTP();
            $mail->Host       = $host;
            $mail->SMTPAuth   = true;
            $mail->Username   = getenv('SMTP_USER') ?: '';
            $mail->Password   = getenv('SMTP_PASS') ?: '';
            $mail->Port       = $port;
            
            if ($port === 465) {
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
            } else {
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            }
            
            $mail->Timeout = 5;
            
            $mail->SMTPOptions = array(
                'ssl' => array(
                    'verify_peer' => false,
                    'verify_peer_name' => false,
                    'allow_self_signed' => true
                )
            );

            $fromEmail = getenv('SMTP_FROM_EMAIL') ?: 'no-reply@clinisaas.com';
            $fromName = getenv('SMTP_FROM_NAME') ?: 'CliniSaaS';
            $mail->setFrom($fromEmail, $fromName);
            $mail->addAddress($email);

            // Añadir logo embebido
            $logoPath = __DIR__ . '/../../public/assets/img/LogoLogin.png';
            if (file_exists($logoPath)) {
                $mail->addEmbeddedImage($logoPath, 'logo_clinisaas');
            }

            $mail->isHTML(true);
            $mail->CharSet = 'UTF-8';
            $mail->Subject = 'Recuperación de Contraseña - CliniSaaS';
            $mail->Body    = "
            <html>
            <head>
              <title>Recuperación de Contraseña</title>
            </head>
            <body style='margin: 0; padding: 40px 20px; font-family: Arial, sans-serif; background-color: #f5f7fb;'>
              
              <table width='100%' cellpadding='0' cellspacing='0' style='background-color: #f5f7fb;'>
                <tr>
                  <td align='center'>
                    
                    <table width='600' cellpadding='0' cellspacing='0' style='background-color: #ffffff; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); overflow: hidden; margin: 0 auto; text-align: left;'>
                      <tr>
                        <td style='padding: 40px;'>
                          
                          <!-- Logo -->
                          <div style='text-align: center; margin-bottom: 20px;'>
                            " . (file_exists($logoPath) ? "<img src='cid:logo_clinisaas' alt='CliniSaaS Logo' style='max-width: 280px; height: auto;'>" : "<h2 style='color: #0c2143;'>CliniSaaS</h2>") . "
                          </div>
                          
                          <hr style='border: 0; height: 2px; background-color: #0d6efd; margin: 20px 0 30px 0;'>
                          
                          <h2 style='color: #0c2143; font-size: 22px; font-weight: 700; text-align: center; margin-bottom: 25px;'>Solicitud de recuperación de contraseña</h2>
                          
                          <p style='font-size: 15px; color: #0c2143; font-weight: bold; margin-bottom: 15px;'>Hola, " . htmlspecialchars($name, ENT_QUOTES, 'UTF-8') . ":</p>
                          
                          <p style='color: #4b5563; font-size: 15px; line-height: 1.6; margin-bottom: 15px;'>Hemos recibido una solicitud para restablecer la contraseña de tu cuenta en CliniSaaS.</p>
                          
                          <p style='color: #4b5563; font-size: 15px; line-height: 1.6; margin-bottom: 25px;'>Para crear una nueva contraseña, haz clic en el siguiente botón:</p>
                          
                          <!-- Botón -->
                          <div style='text-align: center; margin-bottom: 20px;'>
                            <a href='{$resetUrl}' style='background-color: #0d6efd; color: #ffffff; padding: 14px 28px; text-decoration: none; border-radius: 8px; font-weight: 600; font-size: 16px; display: inline-block;'>
                              <img src='https://img.icons8.com/ios-filled/24/ffffff/lock.png' alt='Lock' style='vertical-align: middle; margin-right: 8px; width: 18px; height: 18px; margin-top: -2px;'>
                              <span style='vertical-align: middle;'>Recuperar mi contraseña</span>
                            </a>
                          </div>
                          
                          <!-- Expiración -->
                          <div style='background-color: #eef2fb; border: 1px solid #dbe4f4; border-radius: 8px; padding: 15px; text-align: center; margin-bottom: 25px; width: 80%; margin-left: auto; margin-right: auto;'>
                            <img src='https://img.icons8.com/ios-filled/20/0d6efd/time.png' alt='Clock' style='vertical-align: middle; margin-right: 8px; width: 18px; height: 18px; margin-top: -2px;'>
                            <span style='color: #0c2143; font-weight: 600; font-size: 14px; vertical-align: middle;'>Este enlace expirará en 1 hora.</span>
                          </div>
                          
                          <p style='color: #8c9bb4; font-size: 14px; text-align: center; margin-bottom: 30px;'>Si no fuiste tú quien solicitó este cambio, puedes ignorar este correo de forma segura.</p>
                          
                          <!-- Bloque de seguridad -->
                          <table width='100%' cellpadding='0' cellspacing='0' style='background-color: #f1f5f9; border-radius: 8px;'>
                            <tr>
                              <td style='padding: 20px;' valign='middle'>
                                <table width='100%' cellpadding='0' cellspacing='0'>
                                  <tr>
                                    <td width='55' valign='middle'>
                                      <div style='width: 40px; height: 40px; background-color: #0d6efd; border-radius: 50%; text-align: center; line-height: 40px;'>
                                        <img src='https://img.icons8.com/ios-filled/20/ffffff/shield.png' alt='Shield' style='vertical-align: middle; width: 20px; height: 20px;'>
                                      </div>
                                    </td>
                                    <td valign='middle'>
                                      <h4 style='margin: 0 0 5px 0; color: #0c2143; font-size: 15px; font-weight: 600;'>Por tu seguridad</h4>
                                      <p style='margin: 0; color: #4b5563; font-size: 14px; line-height: 1.5;'>CliniSaaS nunca te pedirá tu contraseña, códigos de verificación o información sensible por correo electrónico.</p>
                                    </td>
                                  </tr>
                                </table>
                              </td>
                            </tr>
                          </table>
                          
                          <hr style='border: 0; height: 2px; background-color: #0d6efd; margin: 30px 0 20px 0;'>
                          
                          <!-- Footer -->
                          <div style='text-align: center; margin-bottom: 15px;'>
                            <a href='#' style='text-decoration: none; margin: 0 5px; display: inline-block;'><img src='https://img.icons8.com/ios-filled/24/0c2143/domain.png' width='24' height='24'></a>
                            <a href='#' style='text-decoration: none; margin: 0 5px; display: inline-block;'><img src='https://img.icons8.com/ios-filled/24/0c2143/facebook-new.png' width='24' height='24'></a>
                            <a href='#' style='text-decoration: none; margin: 0 5px; display: inline-block;'><img src='https://img.icons8.com/ios-filled/24/0c2143/linkedin.png' width='24' height='24'></a>
                            <a href='#' style='text-decoration: none; margin: 0 5px; display: inline-block;'><img src='https://img.icons8.com/ios-filled/24/0c2143/new-post.png' width='24' height='24'></a>
                          </div>
                          
                          <p style='text-align: center; color: #0d6efd; font-size: 14px; font-weight: 600; margin: 0 0 5px 0;'>CliniSaaS - Sistema Clínico</p>
                          <p style='text-align: center; color: #4b5563; font-size: 13px; margin: 0;'>&copy; " . date('Y') . " Todos los derechos reservados.</p>
                          
                        </td>
                      </tr>
                    </table>
                    
                  </td>
                </tr>
              </table>
              
            </body>
            </html>
            ";

            if (empty($mail->Username) || empty($mail->Password)) {
                error_log("No SMTP credentials found in .env, skipping real email send.");
                return true;
            }

            $mail->send();
            return true;
        } catch (Exception $e) {
            error_log("Message could not be sent. Mailer Error: {$mail->ErrorInfo}");
            return false;
        }
    }
}
