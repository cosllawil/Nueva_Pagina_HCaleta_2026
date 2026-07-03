<?php

class ReclamacionesController
{
    public function index()
    {
        require_once '../app/Core/Database.php';
        $db = Database::getConnection();
        $servicios = [];
        if ($db) {
            $stmt = $db->query("SELECT nombre FROM servicio WHERE estado = 1 ORDER BY id ASC");
            $servicios = $stmt->fetchAll(PDO::FETCH_ASSOC);
        }

        require_once '../app/Views/reclamaciones.php';
    }

    public function guardar()
    {
        header('Content-Type: application/json');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            require_once '../app/Models/ReclamacionesModel.php';
            $model = new ReclamacionesModel();

            // Collect Data
            $data = [
                'nombres' => $_POST['nombres'] ?? '',
                'tipo_documento' => $_POST['tipo_documento'] ?? '',
                'numero_documento' => $_POST['numero_documento'] ?? '',
                'domicilio' => $_POST['domicilio'] ?? '',
                'telefono' => $_POST['telefono'] ?? '',
                'correo' => $_POST['correo'] ?? '',
                'menor_edad' => isset($_POST['menor_edad']) && $_POST['menor_edad'] === '1' ? 1 : 0,
                'tutor_nombres' => $_POST['tutor_nombres'] ?? null,
                'tutor_tipo_documento' => $_POST['tutor_tipo_documento'] ?? null,
                'tutor_numero_documento' => $_POST['tutor_numero_documento'] ?? null,
                'tutor_correo' => $_POST['tutor_correo'] ?? null,
                'tutor_telefono' => $_POST['tutor_telefono'] ?? null,
                'tutor_domicilio' => $_POST['tutor_domicilio'] ?? null,
                'area_servicio' => $_POST['area_servicio'] ?? '',
                'fecha_inconveniente' => $_POST['fecha_inconveniente'] ?? '',
                'personal_involucrado' => $_POST['personal_involucrado'] ?? null,
                'tipo_disconformidad' => $_POST['tipo_disconformidad'] ?? '',
                'detalle_hechos' => $_POST['detalle_hechos'] ?? '',
                'pedido_solicitud' => $_POST['pedido_solicitud'] ?? '',
                'autoriza_correo' => isset($_POST['autoriza_correo']) && $_POST['autoriza_correo'] === 'si' ? 1 : 0
            ];

            // Basic Validation
            if (empty($data['nombres']) || empty($data['numero_documento']) || empty($data['detalle_hechos'])) {
                echo json_encode(["success" => false, "message" => "Faltan datos obligatorios."]);
                return;
            }

            $result = $model->guardar($data);
            
            if ($result['success'] && !empty($data['correo'])) {
                $mail = new \PHPMailer\PHPMailer\PHPMailer(true);
                try {
                    $mail->isSMTP();
                    $mail->Host       = getenv('SMTP_HOST');
                    $mail->SMTPAuth   = true;
                    $mail->Username   = getenv('SMTP_USER');
                    $mail->Password   = getenv('SMTP_PASS');
                    $mail->SMTPSecure = getenv('SMTP_SECURE');
                    $mail->Port       = getenv('SMTP_PORT');
                    $mail->CharSet    = 'UTF-8';

                    $mail->setFrom(getenv('SMTP_USER'), 'Hospital La Caleta');
                    $mail->addAddress($data['correo']);

                    $logoPath = realpath(__DIR__ . '/../../public/assets/img/logos/logo_caleta_nuevo.png');
                    if ($logoPath) {
                        $mail->AddEmbeddedImage($logoPath, 'logo_hospital');
                    }

                    $mail->isHTML(true);
                    $mail->Subject = 'Constancia de Reclamación - Hospital La Caleta';

                    $htmlBody = '
                    <div style="font-family: Arial, sans-serif; color: #333; max-width: 600px; margin: 0 auto; border: 1px solid #ddd; border-radius: 8px; overflow: hidden;">
                        <div style="background-color: #0d6efd; padding: 25px; text-align: center;">
                            <h1 style="color: #ffffff; margin: 0; font-size: 24px;">Constancia Registrada</h1>
                        </div>
                        <div style="padding: 30px; line-height: 1.6; background-color: #ffffff;">
                            <div style="text-align: left; margin-bottom: 25px;">
                                <img src="cid:logo_hospital" alt="Hospital La Caleta" style="max-height: 85px; width: auto;">
                            </div>
                            <p>Estimado(a) <strong>' . htmlspecialchars($data['nombres']) . '</strong>,</p>
                            <p>Le confirmamos que su ' . htmlspecialchars(strtolower($data['tipo_disconformidad'])) . ' ha sido ingresado a nuestro sistema correctamente.</p>
                            <div style="background: #f8fafc; border: 1px dashed #cbd5e1; border-radius: 8px; padding: 20px; margin-top: 20px;">
                                <p style="margin: 0 0 10px 0;"><strong>Código de Seguimiento:</strong> <span style="color:#0d6efd; font-size: 18px; font-weight: bold;">' . $result['codigo'] . '</span></p>
                                <p style="margin: 0 0 10px 0;"><strong>Fecha y Hora:</strong> ' . $result['fecha'] . '</p>
                                <p style="margin: 0 0 10px 0;"><strong>Tipo:</strong> ' . htmlspecialchars($data['tipo_disconformidad']) . '</p>
                                <p style="margin: 0;">Puede consultar el estado de su reclamación a través de nuestra plataforma web ingresando este código y su número de documento.</p>
                            </div>
                            <br>
                            <p>Atentamente,<br><strong>Oficina de Atención al Usuario<br>Hospital La Caleta</strong></p>
                        </div>
                        <div style="background-color: #f8f9fa; padding: 15px; text-align: center; font-size: 12px; color: #6c757d;">
                            Este es un correo automático. Por favor, no responda a este mensaje.
                        </div>
                    </div>';

                    $mail->Body    = $htmlBody;
                    $mail->send();
                } catch (\Exception $e) {
                    error_log("Error enviando correo de reclamación SMTP: {$mail->ErrorInfo}");
                }
            }

            echo json_encode($result);
        } else {
            echo json_encode(["success" => false, "message" => "Método no permitido."]);
        }
    }

    public function consultar()
    {
        header('Content-Type: application/json');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            require_once '../app/Models/ReclamacionesModel.php';
            $model = new ReclamacionesModel();
            
            $codigo = $_POST['codigo'] ?? '';
            $documento = $_POST['documento'] ?? '';

            if (empty($codigo) || empty($documento)) {
                echo json_encode(["success" => false, "message" => "Debe ingresar el código y su documento."]);
                return;
            }

            $result = $model->consultar($codigo, $documento);
            echo json_encode($result);
        } else {
            echo json_encode(["success" => false, "message" => "Método no permitido."]);
        }
    }
}
