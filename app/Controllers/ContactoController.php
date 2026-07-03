<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/../Core/Env.php';
Env::load(__DIR__ . '/../../.env');

class ContactoController {
    public function index() {
        require __DIR__ . '/../Views/contacto.php';
    }

    public function enviar() {
        header('Content-Type: application/json');
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Método no permitido.']);
            return;
        }

        $nombres = trim($_POST['nombres'] ?? '');
        $apellidos = trim($_POST['apellidos'] ?? '');
        $correo = trim($_POST['correo'] ?? '');
        $telefono = trim($_POST['telefono'] ?? '');
        $mensajeText = trim($_POST['mensaje'] ?? '');

        if (empty($nombres) || empty($apellidos) || empty($correo) || empty($telefono) || empty($mensajeText)) {
            echo json_encode(['success' => false, 'message' => 'Todos los campos son obligatorios.']);
            return;
        }

        require_once __DIR__ . '/../../vendor/autoload.php';

        $mail = new PHPMailer(true);

        try {
            // Configuración del servidor SMTP
            $mail->isSMTP();
            $mail->Host       = $_ENV['SMTP_HOST'] ?? 'mail.wcoscol.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = $_ENV['SMTP_USER'] ?? 'hcaleta@wcoscol.com';
            $mail->Password   = $_ENV['SMTP_PASS'] ?? '';
            $mail->SMTPSecure = $_ENV['SMTP_SECURE'] ?? PHPMailer::ENCRYPTION_SMTPS;
            $mail->Port       = $_ENV['SMTP_PORT'] ?? 465;
            $mail->CharSet    = 'UTF-8';

            // Destinatarios
            $mail->setFrom($mail->Username, 'Hospital La Caleta - Web');
            $mail->addAddress($mail->Username); // Enviar al mismo correo administrativo
            $mail->addReplyTo($correo, "$nombres $apellidos"); // Responder al usuario que llenó el formulario

            // Adjuntar logotipo incrustado (PNG es 100% compatible con gestores de correo)
            $logoPath = __DIR__ . '/../../public/assets/img/logos/logo_caleta_nuevo.png';
            if (file_exists($logoPath)) {
                $mail->addEmbeddedImage($logoPath, 'logo_hospital');
            }

            // Contenido
            $mail->isHTML(true);
            $mensajeFormateado = nl2br(htmlspecialchars($mensajeText));
            $mail->Subject = "Nuevo mensaje web: $nombres $apellidos";
            $mail->Body = "
            <!DOCTYPE html>
            <html lang='es'>
            <head>
                <meta charset='UTF-8'>
                <style>
                    body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f1f5f9; margin: 0; padding: 40px 20px; color: #334155; }
                    .email-wrapper { max-width: 650px; margin: 0 auto; background-color: #ffffff; border-radius: 12px; overflow: hidden; box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.1); border: 1px solid #e2e8f0; }
                    .email-header { background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%); padding: 40px 30px; text-align: center; }
                    .email-header h2 { margin: 0; font-size: 26px; font-weight: 700; letter-spacing: 0.5px; color: #ffffff; }
                    .email-header p { margin: 10px 0 0 0; color: #e0f2fe; font-size: 16px; }
                    
                    .email-body { padding: 40px 40px 30px; }
                    .body-logo { max-width: 220px; height: auto; margin: 0 auto 30px auto; display: block; }
                    .greeting { font-size: 18px; margin-bottom: 25px; color: #0f172a; font-weight: 600; }
                    .intro-text { font-size: 16px; line-height: 1.6; color: #475569; margin-bottom: 30px; }
                    
                    .info-card { background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 25px; margin-bottom: 35px; }
                    .info-title { font-size: 13px; text-transform: uppercase; letter-spacing: 1px; color: #64748b; font-weight: 700; margin-bottom: 15px; border-bottom: 1px solid #e2e8f0; padding-bottom: 10px; }
                    .info-row { margin-bottom: 12px; font-size: 15px; display: table; width: 100%; }
                    .info-row:last-child { margin-bottom: 0; }
                    .info-label { font-weight: 600; color: #334155; display: table-cell; width: 120px; vertical-align: middle; }
                    .info-value { display: table-cell; color: #0f172a; vertical-align: middle; font-weight: 500; }
                    .info-value a { color: #0284c7; text-decoration: none; font-weight: 600; }
                    
                    .message-section { margin-bottom: 30px; }
                    .message-title { font-size: 16px; font-weight: 700; color: #0f172a; margin-bottom: 15px; display: flex; align-items: center; }
                    .message-box { background-color: #ffffff; border: 1px solid #cbd5e1; border-radius: 8px; padding: 25px; font-size: 16px; line-height: 1.7; color: #1e293b; font-style: italic; }
                    
                    .email-footer { background-color: #f1f5f9; padding: 30px; text-align: center; font-size: 13px; color: #64748b; border-top: 1px solid #e2e8f0; }
                    .footer-text { line-height: 1.6; }
                </style>
            </head>
            <body>
                <div class='email-wrapper'>
                    <div class='email-header'>
                        <h2>Nuevo Mensaje Web</h2>
                        <p>Has recibido una nueva consulta desde el portal</p>
                    </div>
                    <div class='email-body'>
                        <img src='cid:logo_hospital' alt='Hospital La Caleta' class='body-logo'>
                        <p class='greeting'>Estimado Equipo Administrativo,</p>
                        <p class='intro-text'>Un usuario ha completado el formulario de contacto en el sitio web oficial del <strong>Hospital La Caleta</strong>. A continuación, se detallan los datos enviados:</p>
                        
                        <div class='info-card'>
                            <div class='info-title'>Datos del Remitente</div>
                            <div class='info-row'>
                                <div class='info-label'>Nombre:</div>
                                <div class='info-value'>$nombres $apellidos</div>
                            </div>
                            <div class='info-row'>
                                <div class='info-label'>Correo:</div>
                                <div class='info-value'><a href='mailto:$correo'>$correo</a></div>
                            </div>
                            <div class='info-row'>
                                <div class='info-label'>Teléfono:</div>
                                <div class='info-value'>$telefono</div>
                            </div>
                        </div>
                        
                        <div class='message-section'>
                            <div class='message-title'>Mensaje del Usuario</div>
                            <div class='message-box'>
                                $mensajeFormateado
                            </div>
                        </div>
                    </div>
                    <div class='email-footer'>
                        <div class='footer-text'>
                            <strong>Hospital La Caleta - Chimbote</strong><br>
                            Este es un mensaje generado automáticamente por el sistema web.
                        </div>
                    </div>
                </div>
            </body>
            </html>
            ";
            $mail->AltBody = "Nuevo mensaje de contacto:\n\nNombres: $nombres\nApellidos: $apellidos\nCorreo: $correo\nTeléfono: $telefono\n\nMensaje:\n$mensajeText";

            $mail->send();
            
            echo json_encode([
                'success' => true, 
                'message' => '¡Tu mensaje ha sido enviado correctamente! Nos pondremos en contacto contigo a la brevedad.'
            ]);
        } catch (Exception $e) {
            echo json_encode([
                'success' => false, 
                'message' => "El mensaje no pudo ser enviado. Error del servidor: {$mail->ErrorInfo}"
            ]);
        }
    }
}
