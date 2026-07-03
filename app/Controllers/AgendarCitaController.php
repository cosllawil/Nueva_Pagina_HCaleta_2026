<?php

class AgendarCitaController
{
    private function getDbConnection()
    {
        $serverName = getenv('SQLSRV_HOST') ?: 'localhost\SQLEXPRESS01';
        $database = getenv('SQLSRV_NAME') ?: 'SIGH';
        $uid = getenv('SQLSRV_USER') ?: 'sa';
        $pwd = getenv('SQLSRV_PASS') ?: '';
        $encrypt = getenv('SQLSRV_ENCRYPT') === "1" ? true : false;
        $trustServerCertificate = getenv('SQLSRV_TRUST_CERT') === "1" ? true : false;

        $connectionInfo = [
            "Database" => $database,
            "UID" => $uid,
            "PWD" => $pwd,
            "CharacterSet" => "UTF-8"
        ];
        if ($encrypt) {
            $connectionInfo["Encrypt"] = 1;
        }
        if ($trustServerCertificate) {
            $connectionInfo["TrustServerCertificate"] = 1;
        }

        return @sqlsrv_connect($serverName, $connectionInfo);
    }

    private function getMySqlConnection()
    {
        $host = getenv('DB_HOST') ?: '127.0.0.1';
        $db   = getenv('DB_NAME') ?: 'hcaleta_landing_db';
        $user = getenv('DB_USER') ?: 'root';
        $pass = getenv('DB_PASS') ?: '';

        try {
            $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            return $pdo;
        } catch (PDOException $e) {
            return false;
        }
    }

    public function index()
    {
        require_once '../app/Views/agendarcita.php';
    }

    public function getEspecialidades()
    {
        header('Content-Type: application/json');
        $conn = $this->getDbConnection();
        if ($conn === false) {
            // Mock data fallback if no DB connection
            echo json_encode(['success' => true, 'data' => [
                ['IdServicio' => 1, 'Nombre' => 'CARDIOLOGIA'],
                ['IdServicio' => 2, 'Nombre' => 'PEDIATRIA'],
                ['IdServicio' => 3, 'Nombre' => 'GINECOLOGIA']
            ]]);
            return;
        }

        $sql = "SELECT DISTINCT S.IdServicio, S.Nombre 
                FROM Citas AS C
                INNER JOIN ProgramacionMedica AS PM ON PM.IdProgramacion = C.IdProgramacion
                INNER JOIN Servicios AS S ON PM.IdServicio = S.IdServicio
                WHERE YEAR(C.Fecha) = YEAR(GETDATE())
                  AND MONTH(C.Fecha) = MONTH(GETDATE())
                  AND S.IdTipoServicio = 1
                ORDER BY S.Nombre";
        $stmt = sqlsrv_query($conn, $sql);
        
        $data = [];
        if ($stmt) {
            while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
                $data[] = ['IdServicio' => $row['IdServicio'], 'Nombre' => trim($row['Nombre'])];
            }
        }
        sqlsrv_close($conn);

        echo json_encode(['success' => true, 'data' => $data]);
    }

    public function getMedicos()
    {
        header('Content-Type: application/json');
        $idServicio = $_GET['id_servicio'] ?? '';
        
        $conn = $this->getDbConnection();
        if ($conn === false) {
            echo json_encode(['success' => true, 'data' => [
                ['IdMedico' => 1, 'NombreCompleto' => 'Dr. Luis Vargas Salazar', 'CMP' => '12345']
            ]]);
            return;
        }

        $sql = "SELECT m.IdMedico, e.Nombres, e.ApellidoPaterno, e.ApellidoMaterno 
                FROM Medicos m 
                INNER JOIN Empleados e ON m.IdEmpleado = e.IdEmpleado";
        $stmt = sqlsrv_query($conn, $sql);
        
        $data = [];
        if ($stmt) {
            while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
                $nombreCompleto = trim($row['Nombres'] . ' ' . $row['ApellidoPaterno'] . ' ' . $row['ApellidoMaterno']);
                $data[] = ['IdMedico' => $row['IdMedico'], 'NombreCompleto' => 'Dr. ' . $nombreCompleto, 'CMP' => 'Pendiente'];
            }
        }
        sqlsrv_close($conn);

        echo json_encode(['success' => true, 'data' => $data]);
    }

    public function getFechas()
    {
        header('Content-Type: application/json');
        $data = [];
        for ($i=1; $i<=10; $i++) {
            $date = date('Y-m-d', strtotime("+$i days"));
            if (date('N', strtotime($date)) < 6) {
                $data[] = ['fecha' => $date];
            }
        }
        echo json_encode(['success' => true, 'data' => $data]);
    }

    public function getHorarios()
    {
        header('Content-Type: application/json');
        $data = [];
        $startTime = strtotime('08:00');
        $endTime = strtotime('13:00');
        
        while ($startTime < $endTime) {
            $data[] = ['hora' => date('h:i A', $startTime)];
            $startTime = strtotime('+20 minutes', $startTime);
        }
        echo json_encode(['success' => true, 'data' => $data]);
    }

    public function uploadReferencia()
    {
        header('Content-Type: application/json');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Método no permitido']);
            return;
        }

        if (!isset($_FILES['referencia_pdf']) || $_FILES['referencia_pdf']['error'] !== UPLOAD_ERR_OK) {
            if (isset($_FILES['referencia_pdf']) && $_FILES['referencia_pdf']['error'] === UPLOAD_ERR_INI_SIZE) {
                echo json_encode(['success' => false, 'message' => 'Error al subir el archivo por que supera el tamaño de 5 MB']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Error al subir el archivo']);
            }
            return;
        }

        $file = $_FILES['referencia_pdf'];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if ($ext !== 'pdf') {
            echo json_encode(['success' => false, 'message' => 'El archivo debe ser PDF']);
            return;
        }

        if ($file['size'] > 5 * 1024 * 1024) {
            echo json_encode(['success' => false, 'message' => 'El archivo no debe exceder 5MB']);
            return;
        }

        $pdo = $this->getMySqlConnection();
        if ($pdo) {
            $dni = $_POST['dni'] ?? '';
            $idEspecialidad = $_POST['id_especialidad'] ?? 0;
            $especialidadNombre = $_POST['especialidad_nombre'] ?? '';
            $fechaActual = date('Y-m-d');

            // 1. Validar que no repita la misma especialidad base hoy (ignorando números, HC, CE.)
            $nombreBaseActual = trim(preg_replace('/[0-9]+|\bHC\b|CE\./i', '', $especialidadNombre));
            $stmtAll = $pdo->prepare("SELECT especialidad_nombre FROM solicitudes_citas_web WHERE dni = ? AND DATE(fecha_registro) = CURDATE()");
            $stmtAll->execute([$dni]);
            $especialidadesHoy = $stmtAll->fetchAll(PDO::FETCH_COLUMN);

            foreach ($especialidadesHoy as $espHoy) {
                $baseHoy = trim(preg_replace('/[0-9]+|\bHC\b|CE\./i', '', $espHoy));
                if (strcasecmp($baseHoy, $nombreBaseActual) === 0) {
                    echo json_encode(['success' => false, 'message' => "Ya ha solicitado una cita para {$nombreBaseActual} el día de hoy."]);
                    return;
                }
            }

            // 2. Validar máximo 3 especialidades distintas hoy (Global: SIS y Particular)
            $stmtCount = $pdo->prepare("SELECT COUNT(DISTINCT id_especialidad) FROM solicitudes_citas_web WHERE dni = ? AND DATE(fecha_registro) = CURDATE()");
            $stmtCount->execute([$dni]);
            if ($stmtCount->fetchColumn() >= 3) {
                echo json_encode(['success' => false, 'message' => 'Ha superado el límite máximo de 3 especialidades diferentes por día.']);
                return;
            }
        }

        $uploadDir = '../public/uploads/referencias/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $fileName = 'REF_' . time() . '_' . rand(1000, 9999) . '.pdf';
        $destination = $uploadDir . $fileName;

        if (move_uploaded_file($file['tmp_name'], $destination)) {
            // Guardar en MySQL
            if ($pdo) {
                try {
                    $stmt = $pdo->prepare("INSERT INTO solicitudes_citas_web (codigo_solicitud, tipo_atencion, dni, historia_clinica, fecha_nacimiento, sexo, nombres_apellidos, tipo_seguro, numero_afiliacion, establecimiento, celular, correo, id_especialidad, especialidad_nombre, numero_referencia, ruta_pdf_referencia, estado) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'Pendiente')");
                    
                    $codigo_solicitud = 'SIS-2026-' . rand(1000, 9999);
                    
                    $stmt->execute([
                        $codigo_solicitud,
                        'sis',
                        $_POST['dni'] ?? '',
                        $_POST['historia_clinica'] ?? '',
                        $_POST['fecha_nac'] ?? '',
                        $_POST['sexo'] ?? '',
                        $_POST['nombres'] ?? '',
                        $_POST['tipo_seguro'] ?? '',
                        $_POST['numero_afiliacion'] ?? '',
                        $_POST['establecimiento'] ?? '',
                        $_POST['celular'] ?? '',
                        $_POST['correo'] ?? '',
                        $_POST['id_especialidad'] ?? 0,
                        $_POST['especialidad_nombre'] ?? '',
                        $_POST['num_referencia'] ?? '',
                        $fileName
                    ]);

                    echo json_encode(['success' => true, 'message' => 'Archivo subido y solicitud guardada', 'ticket' => $codigo_solicitud, 'estado' => 'PENDIENTE']);
                } catch (Exception $e) {
                    echo json_encode(['success' => false, 'message' => 'Error al guardar en base de datos: ' . $e->getMessage()]);
                }
            } else {
                echo json_encode(['success' => false, 'message' => 'No se pudo conectar a la base de datos MySQL']);
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'No se pudo guardar el archivo en el servidor']);
        }
    }

    public function registrarParticular()
    {
        header('Content-Type: application/json');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Método no permitido']);
            return;
        }

        $pdo = $this->getMySqlConnection();
        if ($pdo) {
            $dni = $_POST['dni'] ?? '';
            $idEspecialidad = $_POST['id_especialidad'] ?? 0;
            $especialidadNombre = $_POST['especialidad_nombre'] ?? '';
            $fechaActual = date('Y-m-d');

            // Validar que no repita la misma especialidad base hoy (ignorando números, HC, CE.)
            $nombreBaseActual = trim(preg_replace('/[0-9]+|\bHC\b|CE\./i', '', $especialidadNombre));
            $stmtAll = $pdo->prepare("SELECT especialidad_nombre FROM solicitudes_citas_web WHERE dni = ? AND DATE(fecha_registro) = CURDATE()");
            $stmtAll->execute([$dni]);
            $especialidadesHoy = $stmtAll->fetchAll(PDO::FETCH_COLUMN);

            foreach ($especialidadesHoy as $espHoy) {
                $baseHoy = trim(preg_replace('/[0-9]+|\bHC\b|CE\./i', '', $espHoy));
                if (strcasecmp($baseHoy, $nombreBaseActual) === 0) {
                    echo json_encode(['success' => false, 'message' => "Ya ha solicitado una cita para {$nombreBaseActual} el día de hoy."]);
                    return;
                }
            }

            // 2. Validar máximo 3 especialidades distintas hoy (Global: SIS y Particular)
            $stmtCount = $pdo->prepare("SELECT COUNT(DISTINCT id_especialidad) FROM solicitudes_citas_web WHERE dni = ? AND DATE(fecha_registro) = CURDATE()");
            $stmtCount->execute([$dni]);
            if ($stmtCount->fetchColumn() >= 3) {
                echo json_encode(['success' => false, 'message' => 'Ha superado el límite máximo de 3 especialidades diferentes por día.']);
                return;
            }

            try {
                $stmt = $pdo->prepare("INSERT INTO solicitudes_citas_web (codigo_solicitud, tipo_atencion, dni, historia_clinica, fecha_nacimiento, sexo, nombres_apellidos, tipo_seguro, numero_afiliacion, establecimiento, celular, correo, id_especialidad, especialidad_nombre, estado) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'Pendiente')");
                
                $codigo_solicitud = 'PAR-2026-' . rand(1000, 9999);
                
                $stmt->execute([
                    $codigo_solicitud,
                    'particular',
                    $_POST['dni'] ?? '',
                    $_POST['historia_clinica'] ?? '',
                    $_POST['fecha_nac'] ?? '',
                    $_POST['sexo'] ?? '',
                    $_POST['nombres'] ?? '',
                    $_POST['tipo_seguro'] ?? '',
                    $_POST['numero_afiliacion'] ?? '',
                    $_POST['establecimiento'] ?? '',
                    $_POST['celular'] ?? '',
                    $_POST['correo'] ?? '',
                    $_POST['id_especialidad'] ?? 0,
                    $_POST['especialidad_nombre'] ?? ''
                ]);

                echo json_encode(['success' => true, 'message' => 'Solicitud guardada correctamente', 'ticket' => $codigo_solicitud, 'estado' => 'PENDIENTE']);
            } catch (Exception $e) {
                echo json_encode(['success' => false, 'message' => 'Error al guardar en base de datos: ' . $e->getMessage()]);
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'No se pudo conectar a la base de datos MySQL']);
        }
    }
    public function consultarEstado()
    {
        header('Content-Type: application/json');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Método no permitido']);
            return;
        }

        $pdo = $this->getMySqlConnection();
        if ($pdo) {
            $numSolicitud = $_POST['num_solicitud'] ?? '';
            $dni = $_POST['dni'] ?? '';

            if (empty($numSolicitud) || empty($dni)) {
                echo json_encode(['success' => false, 'message' => 'Faltan datos obligatorios']);
                return;
            }

            try {
                $stmt = $pdo->prepare("SELECT codigo_solicitud, dni, nombres_apellidos, especialidad_nombre, medico_nombre, fecha_cita, hora_cita, fecha_registro, estado, observacion FROM solicitudes_citas_web WHERE codigo_solicitud = ? AND dni = ? LIMIT 1");
                $stmt->execute([$numSolicitud, $dni]);
                $solicitud = $stmt->fetch(PDO::FETCH_ASSOC);

                if ($solicitud) {
                    echo json_encode(['success' => true, 'data' => $solicitud]);
                } else {
                    echo json_encode(['success' => false, 'message' => 'No se encontró ninguna solicitud con esos datos.']);
                }
            } catch (Exception $e) {
                echo json_encode(['success' => false, 'message' => 'Error al consultar la base de datos: ' . $e->getMessage()]);
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'No se pudo conectar a la base de datos MySQL']);
        }
    }

    public function buscarSIGH()
    {
        header('Content-Type: application/json');
        $dni = $_POST['dni'] ?? '';
        
        if (empty($dni)) {
            echo json_encode(['success' => false, 'message' => 'Ingrese DNI']);
            return;
        }

        $conn = $this->getDbConnection();
        if ($conn === false) {
            echo json_encode(['success' => false, 'message' => 'Error de conexión a BD']);
            return;
        }

        $sql = "SELECT TOP (1)
            P.IdPaciente,
            P.NroHistoriaClinica AS HistoriaClinica,
            P.NroDocumento AS DNI,
            P.ApellidoPaterno + ' ' + P.ApellidoMaterno + ' ' + P.PrimerNombre AS Paciente,
            CONVERT(VARCHAR(10), P.FechaNacimiento, 23) AS FechaNacimiento,
            ISNULL(S.Descripcion, '') AS Sexo,
            ISNULL(P.Telefono, '') AS Celular,
            ISNULL(P.Email, '') AS CorreoElectronico
        FROM Pacientes P
        LEFT JOIN TiposSexo S
            ON S.IdTipoSexo = P.IdTipoSexo
        WHERE P.NroDocumento = ?";
        
        $params = array($dni);
        $stmt = sqlsrv_query($conn, $sql, $params);
        
        if ($stmt && $row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
            echo json_encode(['success' => true, 'data' => $row]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Paciente no encontrado']);
        }
        if($stmt) sqlsrv_free_stmt($stmt);
        sqlsrv_close($conn);
    }

    public function iniciarSIS()
    {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
        header("Content-Type: application/json; charset=utf-8");

        $dni = $_POST["dni"] ?? "";

        if (!preg_match('/^[0-9]{8}$/', $dni)) {
            echo json_encode(["ok" => false, "mensaje" => "DNI inválido"]);
            exit;
        }

        $cookieFile = sys_get_temp_dir() . "/cookie_sis_" . session_id() . ".txt";
        $url = "https://cel.sis.gob.pe/SisConsultaEnLinea";

        $ch = curl_init();

        curl_setopt_array($ch, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_COOKIEJAR => $cookieFile,
            CURLOPT_COOKIEFILE => $cookieFile,
            CURLOPT_ENCODING => "",
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_SSL_VERIFYHOST => false,
            CURLOPT_HTTPHEADER => [
                "User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36",
                "Accept: text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8"
            ]
        ]);

        $html = curl_exec($ch);
        $error = curl_error($ch);
        $http = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($html === false || $http != 200) {
            echo json_encode([
                "ok" => false,
                "mensaje" => "No se pudo abrir SIS. HTTP: $http - $error"
            ]);
            exit;
        }

        $token = "";

        if (preg_match('/id=["\']hdfToken["\'][^>]*value=["\']([^"\']+)["\']/i', $html, $m)) {
            $token = $m[1];
        }
        if ($token === "" && preg_match('/name=["\']hdfToken["\'][^>]*value=["\']([^"\']+)["\']/i', $html, $m)) {
            $token = $m[1];
        }
        if ($token === "" && preg_match('/value=["\']([^"\']+)["\'][^>]*(id|name)=["\']hdfToken["\']/i', $html, $m)) {
            $token = $m[1];
        }

        if ($token === "") {
            echo json_encode([
                "ok" => false,
                "mensaje" => "No se encontró el token de seguridad del SIS."
            ]);
            exit;
        }

        // Force create the cookie file if curl didn't write it (e.g. no cookies sent by SIS yet)
        if (!file_exists($cookieFile)) {
            file_put_contents($cookieFile, "");
        }

        $_SESSION["sis_dni"] = $dni;
        $_SESSION["sis_token"] = $token;
        $_SESSION["sis_cookie"] = $cookieFile;

        echo json_encode([
            "ok" => true,
            "token" => $token,
            "mensaje" => "Sesión SIS iniciada"
        ]);
        exit;
    }

    public function mostrarCaptchaSIS()
    {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
        $cookieFile = $_SESSION["sis_cookie"] ?? "";
        $token = $_SESSION["sis_token"] ?? "";

        if (!$cookieFile || !file_exists($cookieFile)) {
            http_response_code(400);
            exit("No hay sesión SIS");
        }

        $captchaUrl = "https://cel.sis.gob.pe/SisConsultaEnLinea/Consulta/crearCaptcha";

        $ch = curl_init();

        curl_setopt_array($ch, [
            CURLOPT_URL => $captchaUrl,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_COOKIEFILE => $cookieFile,
            CURLOPT_COOKIEJAR => $cookieFile,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_SSL_VERIFYHOST => false,
            CURLOPT_HTTPHEADER => [
                "Accept: */*",
                "Referer: https://cel.sis.gob.pe/SisConsultaEnLinea",
                "Token: " . $token,
                "User-Agent: Mozilla/5.0"
            ]
        ]);

        $img = curl_exec($ch);
        $contentType = curl_getinfo($ch, CURLINFO_CONTENT_TYPE);
        curl_close($ch);

        header("Content-Type: " . ($contentType ?: "image/png"));
        echo $img;
        exit;
    }

    private function cifrarDatos($d)
    {
        $b = "";
        for ($i = 0; $i < mb_strlen($d, "UTF-8"); $i++) {
            $char = mb_substr($d, $i, 1, "UTF-8");
            $a = class_exists('IntlChar') ? IntlChar::ord($char) : mb_ord($char, "UTF-8");
            $b .= class_exists('IntlChar') ? IntlChar::chr(($a < 255) ? $a + 1 : 0) : mb_chr(($a < 255) ? $a + 1 : 0, "UTF-8");
        }
        return $b;
    }

    private function decifrarDatos($d)
    {
        $b = "";
        for ($i = 0; $i < mb_strlen($d, "UTF-8"); $i++) {
            $char = mb_substr($d, $i, 1, "UTF-8");
            $a = class_exists('IntlChar') ? IntlChar::ord($char) : mb_ord($char, "UTF-8");
            $b .= class_exists('IntlChar') ? IntlChar::chr(($a == 0) ? 255 : $a - 1) : mb_chr(($a == 0) ? 255 : $a - 1, "UTF-8");
        }
        return $b;
    }

    public function validarSIS()
    {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
        header("Content-Type: application/json; charset=utf-8");

        $dni = $_POST["dni"] ?? "";
        $captcha = strtoupper(trim($_POST["captcha"] ?? ""));

        if (!preg_match('/^[0-9]{8}$/', $dni)) {
            echo json_encode(["ok"=>false,"activo"=>false,"mensaje"=>"DNI inválido"]);
            exit;
        }

        if ($captcha === "") {
            echo json_encode(["ok"=>false,"activo"=>false,"mensaje"=>"Ingrese captcha"]);
            exit;
        }

        $cookieFile = $_SESSION["sis_cookie"] ?? "";
        $token = $_SESSION["sis_token"] ?? "";

        if (!$cookieFile || !file_exists($cookieFile)) {
            echo json_encode(["ok"=>false,"activo"=>false,"mensaje"=>"Sesión SIS no iniciada"]);
            exit;
        }

        $urlPost = "https://cel.sis.gob.pe/SisConsultaEnLinea/Consulta/siguiente";
        $payload = $this->cifrarDatos("1¬1¬" . $dni . "¬¬¬¬" . $captcha);

        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => $urlPost,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => $payload,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_COOKIEFILE => $cookieFile,
            CURLOPT_COOKIEJAR => $cookieFile,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_SSL_VERIFYHOST => false,
            CURLOPT_HTTPHEADER => [
                "Host: cel.sis.gob.pe",
                "Origin: https://cel.sis.gob.pe",
                "Referer: https://cel.sis.gob.pe/SisConsultaEnLinea",
                "Content-Type: text/plain;charset=UTF-8",
                "Token: " . $token,
                "Usuario: null",
                "User-Agent: Mozilla/5.0"
            ]
        ]);

        $respuesta = curl_exec($ch);

        if ($respuesta === false) {
            echo json_encode(["ok"=>false,"activo"=>false,"mensaje"=>curl_error($ch)]);
            exit;
        }

        curl_close($ch);

        $dataDecifrada = $this->decifrarDatos($respuesta);

        if (trim($dataDecifrada) === "-1") {
            echo json_encode(["ok"=>false,"activo"=>false,"mensaje"=>"El captcha no coincide con la imagen."]);
            exit;
        }

        if (trim($dataDecifrada) === "-2") {
            echo json_encode(["ok"=>false,"activo"=>false,"mensaje"=>"El captcha expiró. Vuelva a generar otro."]);
            exit;
        }

        $a = explode("$", $dataDecifrada);

        $registros_array = [];
        if (isset($a[3])) {
            $registros_array = explode("|", $a[3]);
        }

        $activos = [];
        
        foreach ($registros_array as $reg) {
            if (trim($reg) === "") continue;
            
            $datos = explode("¬", $reg);
            
            $estado = $datos[7] ?? "";
            $activo = strtoupper(trim($estado)) === "ACTIVO";
            
            $seguro = [
                "nombres" => trim($datos[1] ?? ""),
                "tipoDocumento" => trim($datos[2] ?? "DNI"),
                "numeroDocumento" => trim($datos[3] ?? $dni),
                "numeroAfiliacion" => trim($datos[5] ?? ""),
                "tipoAsegurado" => trim($datos[6] ?? ""),
                "estado" => trim($estado),
                "tipoSeguro" => trim(str_replace("*", "", $datos[8] ?? "")),
                "tipoFormato" => trim($datos[10] ?? ""),
                "fechaAfiliacion" => trim($datos[11] ?? ""),
                "planBeneficio" => trim($datos[12] ?? ""),
                "establecimiento" => trim($datos[13] ?? "")
            ];
            
            if ($activo) {
                $activos[] = $seguro;
            }
        }

        if (count($activos) === 0) {
            echo json_encode([
                "ok" => true,
                "activo" => false,
                "mensaje" => "Paciente no tiene SIS activo"
            ]);
        } else if (count($activos) === 1) {
            $seguro = $activos[0];
            $seguro["ok"] = true;
            $seguro["activo"] = true;
            $seguro["multiples"] = false;
            $seguro["mensaje"] = "Paciente con SIS activo";
            echo json_encode($seguro);
        } else {
            echo json_encode([
                "ok" => true,
                "activo" => true,
                "multiples" => true,
                "seguros" => $activos,
                "mensaje" => "Múltiples seguros activos encontrados"
            ]);
        }
        exit;
        exit;
    }
}
