<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class NewsletterController
{

    public function subscribe()
    {
        header('Content-Type: application/json');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Método no permitido.']);
            return;
        }

        // Leer datos JSON
        $input = json_decode(file_get_contents('php://input'), true);
        $email = isset($input['email']) ? filter_var(trim($input['email']), FILTER_SANITIZE_EMAIL) : '';

        // Validar formato de correo
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            echo json_encode(['success' => false, 'message' => 'El formato del correo no es válido.']);
            return;
        }

        // 1. Guardar en Base de Datos
        require_once '../app/Core/Database.php';
        $db = Database::getConnection();

        if ($db) {
            try {
                // Verificar si ya existe
                $stmt = $db->prepare("SELECT id FROM suscriptores WHERE correo = :correo");
                $stmt->execute([':correo' => $email]);

                if ($stmt->rowCount() > 0) {
                    echo json_encode(['success' => false, 'message' => 'Este correo ya se encuentra suscrito a nuestro boletín.']);
                    return;
                }

                // Insertar nuevo suscriptor
                $insert = $db->prepare("INSERT INTO suscriptores (correo) VALUES (:correo)");
                $insert->execute([':correo' => $email]);
            } catch (PDOException $e) {
                // Para no mostrar errores de SQL en producción, registramos el error y mostramos un mensaje genérico.
                error_log("Error BD Newsletter: " . $e->getMessage());
                // Si la tabla no existe aún, podemos fallar con un mensaje amable
                echo json_encode(['success' => false, 'message' => 'Ocurrió un error en el servidor de base de datos. Asegúrate de haber importado el archivo suscriptores.sql']);
                return;
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'Error de conexión a la base de datos. Verifica el archivo .env']);
            return;
        }

        // 2. Enviar correo de bienvenida por SMTP
        $mail = new PHPMailer(true);

        try {
            // Configuración del servidor SMTP
            $mail->isSMTP();
            $mail->Host       = getenv('SMTP_HOST');
            $mail->SMTPAuth   = true;
            $mail->Username   = getenv('SMTP_USER');
            $mail->Password   = getenv('SMTP_PASS');
            $mail->SMTPSecure = getenv('SMTP_SECURE'); // 'ssl' o 'tls'
            $mail->Port       = getenv('SMTP_PORT');

            $mail->CharSet = 'UTF-8';

            // Remitente y destinatario
            $mail->setFrom(getenv('SMTP_USER'), 'Hospital La Caleta');
            $mail->addAddress($email);

            // Embed logo for email
            $logoPath = realpath(__DIR__ . '/../../public/assets/img/logos/logo_caleta_nuevo.png');
            if ($logoPath) {
                $mail->AddEmbeddedImage($logoPath, 'logo_hospital');
            }

            // Contenido
            $mail->isHTML(true);
            $mail->Subject = '¡Bienvenido al Boletín del Hospital La Caleta!';

            $htmlBody = '
            <div style="font-family: Arial, sans-serif; color: #333; max-width: 600px; margin: 0 auto; border: 1px solid #ddd; border-radius: 8px; overflow: hidden;">
                <div style="background-color: #0d6efd; padding: 25px; text-align: center;">
                    <h1 style="color: #ffffff; margin: 0; font-size: 26px;">¡Gracias por suscribirte!</h1>
                </div>
                <div style="padding: 30px; line-height: 1.6; background-color: #ffffff;">
                    <div style="text-align: left; margin-bottom: 25px;">
                        <img src="cid:logo_hospital" alt="Hospital La Caleta" style="max-height: 85px; width: auto;">
                    </div>
                    <p>Hola,</p>
                    <p>Te confirmamos que tu correo <strong>' . htmlspecialchars($email) . '</strong> ha sido registrado exitosamente en nuestro boletín de noticias.</p>
                    <p>A partir de ahora recibirás nuestras novedades, campañas de salud y avisos importantes directamente en tu bandeja de entrada.</p>
                    <br>
                    <p>Atentamente,<br><strong>El equipo del Hospital La Caleta</strong></p>
                </div>
                <div style="background-color: #f8f9fa; padding: 15px; text-align: center; font-size: 12px; color: #6c757d;">
                    Este es un correo automático. Por favor, no respondas a este mensaje.
                </div>
            </div>';

            $mail->Body    = $htmlBody;
            $mail->AltBody = '¡Gracias por suscribirte! Te confirmamos que tu correo ha sido registrado exitosamente en nuestro boletín de noticias. Atentamente, El equipo del Hospital La Caleta.';

            $mail->send();

            echo json_encode(['success' => true, 'message' => '¡Suscripción exitosa! Te hemos enviado un correo. (Si usas Hotmail, revisa tu SPAM)']);
        } catch (Exception $e) {
            error_log("Error enviando correo SMTP: {$mail->ErrorInfo}");
            // Incluso si el correo falla en el SMTP, guardamos en BD silenciosamente (Opción A)
            echo json_encode(['success' => true, 'message' => '¡Suscripción Exitosa! Te hemos enviado un correo (Nota: si usas Hotmail/Outlook, recuerda revisar tu bandeja de SPAM)']);
        }
    }
}
