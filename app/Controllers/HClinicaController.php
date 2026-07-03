<?php

class HClinicaController
{
    public function index()
    {
        // View rendering
        require_once '../app/Views/hclinica.php';
    }

    public function buscar()
    {
        header('Content-Type: application/json');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Método no permitido.']);
            return;
        }

        // Leer credenciales de .env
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

        // Suprimir warnings en la conexión para no dañar el JSON
        $conn = @sqlsrv_connect($serverName, $connectionInfo);

        if ($conn === false) {
            $errors = sqlsrv_errors();
            echo json_encode(['success' => false, 'message' => 'No se pudo conectar a la base de datos SIGH.', 'errors' => $errors]);
            return;
        }

        // Obtener datos POST
        $searchType = $_POST['search_type'] ?? '';
        $dni = trim($_POST['dni'] ?? '');
        $paterno = trim($_POST['paterno'] ?? '');
        $materno = trim($_POST['materno'] ?? '');
        $fechaNac = trim($_POST['fecha_nac'] ?? ''); // Formato YYYY-MM-DD

        $sql = "SELECT p.NroDocumento as Numero, 
                       p.ApellidoPaterno + ' ' + p.ApellidoMaterno + ' ' + p.PrimerNombre + ' ' + ISNULL(p.SegundoNombre, '') as Datos, 
                       ISNULL(CONVERT(varchar(10), p.FechaNacimiento, 103), '') as nacimiento, 
                       p.IdTipoSexo as sexo, 
                       ISNULL(p.Telefono, '') as Telefono, 
                       p.NroHistoriaClinica as hc, 
                       p.DireccionDomicilio as Direccion
                FROM Pacientes as p ";

        $params = [];

        if ($searchType === 'dni') {
            $sql .= "WHERE p.NroDocumento = ? AND CONVERT(date, p.FechaNacimiento) = ?";
            $params = [$dni, $fechaNac];
        } elseif ($searchType === 'apellidos') {
            $sql .= "WHERE p.ApellidoPaterno LIKE ? AND p.ApellidoMaterno LIKE ? AND CONVERT(date, p.FechaNacimiento) = ?";
            $params = [$paterno . '%', $materno . '%', $fechaNac];
        } else {
            echo json_encode(['success' => false, 'message' => 'Tipo de búsqueda inválido.']);
            return;
        }

        // Ejecutar query
        $stmt = sqlsrv_query($conn, $sql, $params);

        if ($stmt === false) {
            echo json_encode(['success' => false, 'message' => 'Error ejecutando la consulta en la base de datos.', 'errors' => sqlsrv_errors()]);
            return;
        }

        $resultados = [];
        while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
            // Limpieza de espacios extra
            if (isset($row['Datos'])) {
                $row['Datos'] = preg_replace('/\s+/', ' ', trim($row['Datos']));
            }
            $resultados[] = $row;
        }

        sqlsrv_free_stmt($stmt);
        sqlsrv_close($conn);

        echo json_encode(['success' => true, 'data' => $resultados]);
    }
}
