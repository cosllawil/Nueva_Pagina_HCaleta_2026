<?php

class PDF_Rounded extends \FPDF {
    function RoundedRect($x, $y, $w, $h, $r, $corners = '1234', $style = '') {
        $k = $this->k;
        $hp = $this->h;
        if($style=='F')
            $op='f';
        elseif($style=='FD' || $style=='DF')
            $op='B';
        else
            $op='S';
        $MyArc = 4/3 * (sqrt(2) - 1);
        $this->_out(sprintf('%.2F %.2F m',($x+$r)*$k,($hp-$y)*$k ));

        $xc = $x+$w-$r;
        $yc = $y+$r;
        $this->_out(sprintf('%.2F %.2F l', $xc*$k,($hp-$y)*$k ));
        if (strpos($corners, '2')===false)
            $this->_out(sprintf('%.2F %.2F l', ($x+$w)*$k,($hp-$y)*$k ));
        else
            $this->_Arc($xc + $r*$MyArc, $yc - $r, $xc + $r, $yc - $r*$MyArc, $xc + $r, $yc);

        $xc = $x+$w-$r;
        $yc = $y+$h-$r;
        $this->_out(sprintf('%.2F %.2F l',($x+$w)*$k,($hp-$yc)*$k));
        if (strpos($corners, '3')===false)
            $this->_out(sprintf('%.2F %.2F l', ($x+$w)*$k,($hp-($y+$h))*$k ));
        else
            $this->_Arc($xc + $r, $yc + $r*$MyArc, $xc + $r*$MyArc, $yc + $r, $xc, $yc + $r);

        $xc = $x+$r;
        $yc = $y+$h-$r;
        $this->_out(sprintf('%.2F %.2F l',$xc*$k,($hp-($y+$h))*$k));
        if (strpos($corners, '4')===false)
            $this->_out(sprintf('%.2F %.2F l', ($x)*$k,($hp-($y+$h))*$k ));
        else
            $this->_Arc($xc - $r*$MyArc, $yc + $r, $xc - $r, $yc + $r*$MyArc, $xc - $r, $yc);

        $xc = $x+$r;
        $yc = $y+$r;
        $this->_out(sprintf('%.2F %.2F l',($x)*$k,($hp-$yc)*$k ));
        if (strpos($corners, '1')===false) {
            $this->_out(sprintf('%.2F %.2F l', ($x)*$k,($hp-$y)*$k ));
            $this->_out(sprintf('%.2F %.2F l', ($x+$r)*$k,($hp-$y)*$k ));
        } else
            $this->_Arc($xc - $r, $yc - $r*$MyArc, $xc - $r*$MyArc, $yc - $r, $xc, $yc - $r);
        $this->_out($op);
    }

    function _Arc($x1, $y1, $x2, $y2, $x3, $y3) {
        $h = $this->h;
        $this->_out(sprintf('%.2F %.2F %.2F %.2F %.2F %.2F c ', $x1*$this->k, ($h-$y1)*$this->k,
            $x2*$this->k, ($h-$y2)*$this->k, $x3*$this->k, ($h-$y3)*$this->k));
    }

    function Code39($xpos, $ypos, $code, $baseline=0.8, $height=8){
        $wide = $baseline;
        $narrow = $baseline / 2.5; 
        $gap = $narrow;
        $barChar['0'] = 'nnnwwnwnn'; $barChar['1'] = 'wnnwnnnnw'; $barChar['2'] = 'nnwwnnnnw';
        $barChar['3'] = 'wnwwnnnnn'; $barChar['4'] = 'nnnwwnnnw'; $barChar['5'] = 'wnnwwnnnn';
        $barChar['6'] = 'nnwwwnnnn'; $barChar['7'] = 'nnnwnnwnw'; $barChar['8'] = 'wnnwnnwnn';
        $barChar['9'] = 'nnwwnnwnn'; $barChar['A'] = 'wnnnnwnnw'; $barChar['B'] = 'nnwnnwnnw';
        $barChar['C'] = 'wnwnnwnnn'; $barChar['D'] = 'nnnnwwnnw'; $barChar['E'] = 'wnnnwwnnn';
        $barChar['F'] = 'nnwnwwnnn'; $barChar['G'] = 'nnnnnwwnw'; $barChar['H'] = 'wnnnnwwnn';
        $barChar['I'] = 'nnwnnwwnn'; $barChar['J'] = 'nnnnwwwnn'; $barChar['K'] = 'wnnnnnnww';
        $barChar['L'] = 'nnwnnnnww'; $barChar['M'] = 'wnwnnnnwn'; $barChar['N'] = 'nnnnwnnww';
        $barChar['O'] = 'wnnnwnnwn'; $barChar['P'] = 'nnwnwnnwn'; $barChar['Q'] = 'nnnnnnwww';
        $barChar['R'] = 'wnnnnnwwn'; $barChar['S'] = 'nnwnnnwwn'; $barChar['T'] = 'nnnnwnwwn';
        $barChar['U'] = 'wwnnnnnnw'; $barChar['V'] = 'nwwnnnnnw'; $barChar['W'] = 'wwwnnnnnn';
        $barChar['X'] = 'nwnnwnnnw'; $barChar['Y'] = 'wwnnwnnnn'; $barChar['Z'] = 'nwwnwnnnn';
        $barChar['-'] = 'nwnnnnwnw'; $barChar['.'] = 'wwnnnnwnn'; $barChar[' '] = 'nwwnnnwnn';
        $barChar['*'] = 'nwnnwnwnn'; $barChar['$'] = 'nwnwnwnnn'; $barChar['/'] = 'nwnwnnnwn';
        $barChar['+'] = 'nwnnnwnwn'; $barChar['%'] = 'nnnwnwnwn';

        $this->SetFillColor(0);
        $code = '*'.strtoupper($code).'*';
        for($i=0; $i<strlen($code); $i++){
            $char = $code[$i];
            if(!isset($barChar[$char])){
                $this->Error('Invalid character in barcode: '.$char);
            }
            $seq = $barChar[$char];
            for($bar=0; $bar<9; $bar++){
                if($seq[$bar] == 'n'){
                    $lineWidth = $narrow;
                }else{
                    $lineWidth = $wide;
                }
                if($bar % 2 == 0){
                    $this->Rect($xpos, $ypos, $lineWidth, $height, 'F');
                }
                $xpos += $lineWidth;
            }
            $xpos += $gap;
        }
    }
}

class ResultadoLabController
{
    public function index()
    {
        require_once '../app/Views/resultadolab.php';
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

        // Conectar a la BD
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

        $sql = "SELECT TOP 1
                    P.IdPaciente,
                    P.NroDocumento AS DNI,
                    P.NroHistoriaClinica AS HistoriaClinica,
                    P.ApellidoPaterno + ' ' + P.ApellidoMaterno + ' ' + P.PrimerNombre AS Paciente,
                    CONVERT(VARCHAR(10), P.FechaNacimiento, 103) AS FechaNacimiento,
                    A.IdTipoServicio,
                    TS.Descripcion AS TipoAtencion,
                    LML.IdOrden,
                    LML.IdMovimiento,
                    CONVERT(VARCHAR(10), LM.Fecha, 103) AS UltimaAtencion
                FROM Pacientes P
                INNER JOIN Atenciones A ON P.IdPaciente = A.IdPaciente
                INNER JOIN TiposServicio TS ON A.IdTipoServicio = TS.IdTipoServicio
                INNER JOIN LabMovimientoLaboratorio LML ON LML.IdCuentaAtencion = A.IdCuentaAtencion
                INNER JOIN LabMovimiento LM ON LM.IdMovimiento = LML.IdMovimiento
                ";

        $params = [];

        if ($searchType === 'dni') {
            $sql .= "WHERE P.NroDocumento = ? AND CONVERT(date, P.FechaNacimiento) = ? ";
            $params = [$dni, $fechaNac];
        } elseif ($searchType === 'apellidos') {
            $sql .= "WHERE P.ApellidoPaterno LIKE ? AND P.ApellidoMaterno LIKE ? AND CONVERT(date, P.FechaNacimiento) = ? ";
            $params = [$paterno . '%', $materno . '%', $fechaNac];
        } else {
            echo json_encode(['success' => false, 'message' => 'Tipo de búsqueda inválido.']);
            return;
        }

        $sql .= "ORDER BY LM.Fecha DESC";

        // Ejecutar query de paciente
        $stmt = sqlsrv_query($conn, $sql, $params);

        if ($stmt === false) {
            echo json_encode(['success' => false, 'message' => 'Error ejecutando la consulta en la base de datos.', 'errors' => sqlsrv_errors()]);
            return;
        }

        $paciente = null;
        if ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
            // Limpieza de espacios extra en el nombre
            if (isset($row['Paciente'])) {
                $row['Paciente'] = preg_replace('/\s+/', ' ', trim($row['Paciente']));
            }
            $paciente = $row;
        }
        sqlsrv_free_stmt($stmt);

        if (!$paciente) {
            sqlsrv_close($conn);
            echo json_encode(['success' => true, 'paciente' => null]);
            return;
        }

        // Segunda consulta para los Exámenes
        $sqlExamenes = "SELECT
            CONVERT(VARCHAR(10), LM.Fecha, 103) AS FechaAtencion,
            FORMAT(LM.Fecha, 'hh:mm tt', 'es-PE') AS HoraAtencion,
            TS.Descripcion AS Servicio,
            Catalogo.Nombre AS Examen,
            Movimiento.IdOrden,
            Movimiento.IdMovimiento,
            Lab.idProductoCPT,
            CASE 
                WHEN Items.FechaResultado IS NOT NULL THEN 'Disponible'
                ELSE 'En proceso'
            END AS Estado,
            ISNULL(
                FORMAT(Items.FechaResultado, 'dd/MM/yyyy hh:mm tt', 'es-PE'),
                '-'
            ) AS FechaResultado
        FROM Pacientes AS P
        INNER JOIN Atenciones AS A ON P.IdPaciente = A.IdPaciente
        INNER JOIN TiposServicio AS TS ON A.IdTipoServicio = TS.IdTipoServicio
        INNER JOIN LabMovimientoLaboratorio AS Movimiento ON Movimiento.IdCuentaAtencion = A.IdCuentaAtencion
        INNER JOIN LabMovimiento AS LM ON LM.IdMovimiento = Movimiento.IdMovimiento
        INNER JOIN LabMovimientoCPT AS Lab ON Lab.idMovimiento = Movimiento.IdMovimiento
        INNER JOIN FactCatalogoServicios AS Catalogo ON Catalogo.IdProducto = Lab.idProductoCPT
        OUTER APPLY (
            SELECT TOP 1 R.Fecha AS FechaResultado
            FROM LabResultadoPorItems AS R
            WHERE R.idOrden = Movimiento.IdOrden AND R.idProductoCpt = Lab.idProductoCPT
            ORDER BY R.Fecha DESC
        ) AS Items
        ";

        $paramsExamenes = [];

        if ($searchType === 'dni') {
            $sqlExamenes .= "WHERE P.NroDocumento = ? AND CONVERT(date, P.FechaNacimiento) = ? AND A.IdTipoServicio IN (1,2,3) ";
            $paramsExamenes = [$dni, $fechaNac];
        } elseif ($searchType === 'apellidos') {
            $sqlExamenes .= "WHERE P.ApellidoPaterno LIKE ? AND P.ApellidoMaterno LIKE ? AND CONVERT(date, P.FechaNacimiento) = ? AND A.IdTipoServicio IN (1,2,3) ";
            $paramsExamenes = [$paterno . '%', $materno . '%', $fechaNac];
        }

        $sqlExamenes .= "ORDER BY LM.Fecha DESC, Catalogo.Nombre ASC";

        $stmtExamenes = sqlsrv_query($conn, $sqlExamenes, $paramsExamenes);
        
        $examenes = [];
        if ($stmtExamenes !== false) {
            while ($row = sqlsrv_fetch_array($stmtExamenes, SQLSRV_FETCH_ASSOC)) {
                $examenes[] = $row;
            }
            sqlsrv_free_stmt($stmtExamenes);
        }

        sqlsrv_close($conn);

        echo json_encode(['success' => true, 'paciente' => $paciente, 'examenes' => $examenes]);
    }

    public function getDetalleExamen()
    {
        header('Content-Type: application/json');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Método no permitido.']);
            return;
        }

        $idOrden = trim($_POST['idOrden'] ?? '');
        $idProductoCpt = trim($_POST['idProductoCpt'] ?? '');

        if (!$idOrden || !$idProductoCpt) {
            echo json_encode(['success' => false, 'message' => 'Faltan parámetros de la orden o examen.']);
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

        // Conectar a la BD
        $conn = @sqlsrv_connect($serverName, $connectionInfo);

        if ($conn === false) {
            $errors = sqlsrv_errors();
            echo json_encode(['success' => false, 'message' => 'No se pudo conectar a la base de datos.', 'errors' => $errors]);
            return;
        }

        // Intento 1: Con Unidades
        $sql = "SELECT
            CAST(Items.Item AS VARCHAR(200)) AS Item,
            CAST(R.ValorTexto AS VARCHAR(200)) AS Resultado,
            CAST(I.ValorReferencial AS VARCHAR(200)) AS ValorReferencial,
            CAST(Items.Unidad AS VARCHAR(50)) AS Unidades
        FROM LabResultadoPorItems AS R
        INNER JOIN LabItemsCpt AS I
            ON R.idProductoCpt = I.idProductoCpt
            AND R.ordenXResultado = I.ordenXResultado
        LEFT JOIN LabItems AS Items
            ON I.idItem = Items.idItem
        WHERE R.idOrden = ?
        AND R.idProductoCpt = ?";

        $params = [$idOrden, $idProductoCpt];
        $stmt = @sqlsrv_query($conn, $sql, $params);
        
        $detalles = [];
        if ($stmt !== false) {
            while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
                $row['Unidades'] = isset($row['Unidades']) && trim((string)$row['Unidades']) !== '' ? trim((string)$row['Unidades']) : '-';
                $row['ValorReferencial'] = isset($row['ValorReferencial']) && trim((string)$row['ValorReferencial']) !== '' ? trim((string)$row['ValorReferencial']) : '-';
                $row['Resultado'] = isset($row['Resultado']) && trim((string)$row['Resultado']) !== '' ? trim((string)$row['Resultado']) : '-';
                $row['Item'] = isset($row['Item']) && trim((string)$row['Item']) !== '' ? trim((string)$row['Item']) : '-';
                $detalles[] = $row;
            }
            sqlsrv_free_stmt($stmt);
        } else {
            // Intento 2: Sin Unidades (Fallback)
            $sqlFallback = "SELECT
                CAST(Items.Item AS VARCHAR(200)) AS Item,
                CAST(R.ValorTexto AS VARCHAR(200)) AS Resultado,
                CAST(I.ValorReferencial AS VARCHAR(200)) AS ValorReferencial
            FROM LabResultadoPorItems AS R
            INNER JOIN LabItemsCpt AS I
                ON R.idProductoCpt = I.idProductoCpt
                AND R.ordenXResultado = I.ordenXResultado
            LEFT JOIN LabItems AS Items
                ON I.idItem = Items.idItem
            WHERE R.idOrden = ?
            AND R.idProductoCpt = ?";
            
            $stmtFallback = @sqlsrv_query($conn, $sqlFallback, $params);
            if ($stmtFallback !== false) {
                while ($row = sqlsrv_fetch_array($stmtFallback, SQLSRV_FETCH_ASSOC)) {
                    $row['Unidades'] = '-';
                    $row['ValorReferencial'] = isset($row['ValorReferencial']) && trim((string)$row['ValorReferencial']) !== '' ? trim((string)$row['ValorReferencial']) : '-';
                    $row['Resultado'] = isset($row['Resultado']) && trim((string)$row['Resultado']) !== '' ? trim((string)$row['Resultado']) : '-';
                    $row['Item'] = isset($row['Item']) && trim((string)$row['Item']) !== '' ? trim((string)$row['Item']) : '-';
                    $detalles[] = $row;
                }
                sqlsrv_free_stmt($stmtFallback);
            } else {
                $errors = sqlsrv_errors();
                sqlsrv_close($conn);
                echo json_encode(['success' => false, 'message' => 'Error ejecutando la consulta.', 'errors' => $errors]);
                return;
            }
        }

        sqlsrv_close($conn);
        echo json_encode(['success' => true, 'detalles' => $detalles]);
    }

    public function generarPdf()
    {
        require_once '../vendor/autoload.php';

        $idOrden = trim($_GET['idOrden'] ?? '');
        $idProductoCpt = trim($_GET['idProductoCpt'] ?? '');
        
        $paciente = trim($_GET['paciente'] ?? '');
        $dni = trim($_GET['dni'] ?? '');
        $fechaNac = trim($_GET['fechaNac'] ?? '');
        $hc = trim($_GET['hc'] ?? '');
        $fechaAtencion = trim($_GET['fechaAtencion'] ?? '');
        $tipoAtencion = trim($_GET['tipoAtencion'] ?? '');
        $examenNombre = trim($_GET['examenNombre'] ?? '');

        if (!$idOrden || !$idProductoCpt) {
            die('Error: Faltan parámetros de la orden o examen.');
        }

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

        $conn = @sqlsrv_connect($serverName, $connectionInfo);

        if ($conn === false) {
            die('Error de conexión a la base de datos.');
        }

        $sql = "SELECT
            CAST(Items.Item AS VARCHAR(200)) AS Item,
            CAST(R.ValorTexto AS VARCHAR(200)) AS Resultado,
            CAST(I.ValorReferencial AS VARCHAR(200)) AS ValorReferencial,
            CAST(Items.Unidad AS VARCHAR(50)) AS Unidades
        FROM LabResultadoPorItems AS R
        INNER JOIN LabItemsCpt AS I
            ON R.idProductoCpt = I.idProductoCpt
            AND R.ordenXResultado = I.ordenXResultado
        LEFT JOIN LabItems AS Items
            ON I.idItem = Items.idItem
        WHERE R.idOrden = ?
        AND R.idProductoCpt = ?";

        $params = [$idOrden, $idProductoCpt];
        $stmt = @sqlsrv_query($conn, $sql, $params);
        
        $detalles = [];
        if ($stmt !== false) {
            while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
                $row['Unidades'] = isset($row['Unidades']) && trim((string)$row['Unidades']) !== '' ? trim((string)$row['Unidades']) : '-';
                $row['ValorReferencial'] = isset($row['ValorReferencial']) && trim((string)$row['ValorReferencial']) !== '' ? trim((string)$row['ValorReferencial']) : '-';
                $row['Resultado'] = isset($row['Resultado']) && trim((string)$row['Resultado']) !== '' ? trim((string)$row['Resultado']) : '-';
                $row['Item'] = isset($row['Item']) && trim((string)$row['Item']) !== '' ? trim((string)$row['Item']) : '-';
                $detalles[] = $row;
            }
            sqlsrv_free_stmt($stmt);
        } else {
            $sqlFallback = "SELECT
                CAST(Items.Item AS VARCHAR(200)) AS Item,
                CAST(R.ValorTexto AS VARCHAR(200)) AS Resultado,
                CAST(I.ValorReferencial AS VARCHAR(200)) AS ValorReferencial
            FROM LabResultadoPorItems AS R
            INNER JOIN LabItemsCpt AS I
                ON R.idProductoCpt = I.idProductoCpt
                AND R.ordenXResultado = I.ordenXResultado
            LEFT JOIN LabItems AS Items
                ON I.idItem = Items.idItem
            WHERE R.idOrden = ?
            AND R.idProductoCpt = ?";
            
            $stmtFallback = @sqlsrv_query($conn, $sqlFallback, $params);
            if ($stmtFallback !== false) {
                while ($row = sqlsrv_fetch_array($stmtFallback, SQLSRV_FETCH_ASSOC)) {
                    $row['Unidades'] = '-';
                    $row['ValorReferencial'] = isset($row['ValorReferencial']) && trim((string)$row['ValorReferencial']) !== '' ? trim((string)$row['ValorReferencial']) : '-';
                    $row['Resultado'] = isset($row['Resultado']) && trim((string)$row['Resultado']) !== '' ? trim((string)$row['Resultado']) : '-';
                    $row['Item'] = isset($row['Item']) && trim((string)$row['Item']) !== '' ? trim((string)$row['Item']) : '-';
                    $detalles[] = $row;
                }
                sqlsrv_free_stmt($stmtFallback);
            }
        }
        sqlsrv_close($conn);

        $decode = function ($str) {
            return mb_convert_encoding($str, 'ISO-8859-1', 'UTF-8');
        };

        // Generar el PDF
        $pdf = new PDF_Rounded('P', 'mm', 'A4');
        $pdf->SetAutoPageBreak(true, 25);
        $pdf->AddPage();
        
        // Header con Logo
        $logoPath = '../public/assets/img/logos/logo_caleta.png';
        if (file_exists($logoPath)) {
            $pdf->Image($logoPath, 12, 10, 28); // X=12, Y=10, Ancho=28mm
        } else {
            // Fallback si no existe la imagen
            $pdf->SetFont('Arial', 'B', 16);
            $pdf->SetTextColor(2, 132, 199);
            $pdf->Cell(60, 8, 'HOSPITAL LA CALETA', 0, 0, 'L');
        }
        
        // Título Central
        $pdf->SetY(18);
        $pdf->SetX(0); // Centrado en la página
        $pdf->SetFont('Arial', 'B', 16); 
        $pdf->SetTextColor(10, 30, 80); // Navy Blue
        $pdf->Cell(210, 8, 'RESULTADO DE EXAMEN', 0, 0, 'C');
        
        // Calculate barcode width to align exactly to the right margin (X=200)
        $idStr = (string)$idOrden;
        $barcodeChars = strlen($idStr) + 2; // +2 for asterisks
        $charWidth = 3 * 1.0 + 6 * 0.4; // 5.4
        $barcodeWidth = ($barcodeChars * $charWidth) + (($barcodeChars - 1) * 0.4);
        
        // Target right edge is 200 (same as the cards: start 10 + width 190 = 200)
        $barcodeX = 200 - $barcodeWidth;
        
        // N° Orden y Código de Barras
        // Bajamos la posición Y a 13 para que la mitad del código alinee con el título central
        $pdf->Code39($barcodeX, 13, $idOrden, 1.0, 16); 
        
        $pdf->SetY(30); // Posición Y del texto justo debajo de las barras (13 + 16 + pequeño margen)
        $pdf->SetX($barcodeX);
        $pdf->SetFont('Arial', 'B', 9);
        $pdf->SetTextColor(10, 30, 80); // Navy Blue
        $pdf->Cell($barcodeWidth, 6, $decode('N° Orden: ') . $idOrden, 0, 1, 'C');
        
        // Explicitly set Y below the logo
        $pdf->SetY(42);
        
        // Remover la línea gruesa azul (no está en la imagen)
        // $pdf->SetDrawColor(2, 132, 199);
        // $pdf->SetLineWidth(0.6);
        // $pdf->Line(10, 40, 200, 40);
        
        $pdf->SetY(38);
        $pdf->SetLineWidth(0.2); // reset a normal
        
        // Clean weird characters from date
        // Remove ALL weird unicode spaces or accents and just leave standard date/time characters
        $fechaAtencion = preg_replace('/[^0-9a-zA-Z\/\:\. \-]/', '', $fechaAtencion);
        
        $boxBorderColor = [203, 213, 225]; // Gris/Azul suave border
        $darkBlue = [15, 23, 42]; // Slate 900 / Navy
        $lightText = [71, 85, 105]; // Slate 500
        
        // -------------------------
        // SECCIÓN PACIENTE
        // -------------------------
        $startY = $pdf->GetY();
        
        $pdf->SetDrawColor($boxBorderColor[0], $boxBorderColor[1], $boxBorderColor[2]);
        $pdf->RoundedRect(10, $startY, 190, 24, 2, '1234', 'D'); // Caja blanca con borde redondeado
        
        // Icono de Paciente (Imagen)
        $userIconPath = '../public/assets/img/iconos/user_icon.png';
        if (file_exists($userIconPath)) {
            $pdf->Image($userIconPath, 13, $startY + 2.5, 9); // X, Y, Ancho=9mm
        } else {
            // Fallback si falla
            $pdf->SetFillColor(224, 242, 254);
            $pdf->SetTextColor(3, 105, 161);
            $pdf->SetXY(13, $startY + 3);
            $pdf->SetFont('Arial', 'B', 14);
            $pdf->Cell(10, 10, 'P', 0, 0, 'C', true);
        }
        
        // Textos Superiores desplazados para dar espacio al icono
        $pdf->SetXY(26, $startY + 3);
        $pdf->SetFont('Arial', 'B', 8);
        $pdf->SetTextColor($darkBlue[0], $darkBlue[1], $darkBlue[2]);
        $pdf->Cell(160, 4, 'PACIENTE', 0, 1, 'L');
        
        $pdf->SetXY(26, $startY + 7);
        $pdf->SetFont('Arial', 'B', 11);
        $pdf->Cell(160, 5, strtoupper($decode($paciente)), 0, 1, 'L');
        
        // Línea separadora horizontal interna
        $pdf->SetDrawColor(226, 232, 240); // slate-200
        $pdf->Line(12, $startY + 13.5, 198, $startY + 13.5);
        
        // Columnas
        $pdf->SetXY(12, $startY + 15);
        $pdf->SetFont('Arial', 'B', 7);
        $pdf->SetTextColor($darkBlue[0], $darkBlue[1], $darkBlue[2]);
        $pdf->Cell(25, 4, 'DNI', 0, 0, 'L');
        
        $pdf->Cell(38, 4, 'FECHA DE NACIMIENTO', 0, 0, 'L');
        $pdf->Cell(35, 4, $decode('HISTORIA CLÍNICA'), 0, 0, 'L');
        $pdf->Cell(45, 4, $decode('FECHA DE ATENCIÓN'), 0, 0, 'L');
        $pdf->Cell(45, 4, $decode('TIPO DE ATENCIÓN'), 0, 1, 'L');
        
        $pdf->SetXY(12, $startY + 19);
        $pdf->SetFont('Arial', '', 9);
        $pdf->SetTextColor($darkBlue[0], $darkBlue[1], $darkBlue[2]);
        $pdf->Cell(25, 4, $dni, 0, 0, 'L');
        $pdf->Cell(38, 4, $fechaNac, 0, 0, 'L');
        $pdf->Cell(35, 4, $hc, 0, 0, 'L');
        $pdf->Cell(45, 4, $fechaAtencion, 0, 0, 'L');
        // El tipo de atención puede ser largo, acortar si es necesario
        $pdf->Cell(45, 4, $decode($tipoAtencion), 0, 1, 'L');
        
        // Líneas separadoras verticales internas
        $pdf->Line(37, $startY + 15, 37, $startY + 22);
        $pdf->Line(75, $startY + 15, 75, $startY + 22);
        $pdf->Line(110, $startY + 15, 110, $startY + 22);
        $pdf->Line(155, $startY + 15, 155, $startY + 22);
        
        $pdf->SetY($startY + 28);
        
        // -------------------------
        // SECCIÓN EXAMEN REALIZADO
        // -------------------------
        $startY2 = $pdf->GetY();
        $pdf->SetDrawColor($boxBorderColor[0], $boxBorderColor[1], $boxBorderColor[2]);
        $pdf->RoundedRect(10, $startY2, 190, 15, 2, '1234', 'D'); // Caja blanca con borde redondeado
        
        // Icono de Examen (Imagen)
        $flaskIconPath = '../public/assets/img/iconos/flask_icon.png';
        if (file_exists($flaskIconPath)) {
            $pdf->Image($flaskIconPath, 13, $startY2 + 2.5, 9);
        } else {
            $pdf->SetFillColor(224, 242, 254);
            $pdf->SetTextColor(3, 105, 161);
            $pdf->SetXY(13, $startY2 + 2.5);
            $pdf->SetFont('Arial', 'B', 14);
            $pdf->Cell(10, 10, 'E', 0, 0, 'C', true);
        }
        
        $pdf->SetXY(26, $startY2 + 3);
        $pdf->SetFont('Arial', 'B', 8);
        $pdf->SetTextColor($darkBlue[0], $darkBlue[1], $darkBlue[2]);
        $pdf->Cell(160, 4, 'EXAMEN REALIZADO', 0, 1, 'L');
        
        $pdf->SetXY(26, $startY2 + 8);
        $pdf->SetFont('Arial', 'B', 12);
        $pdf->Cell(160, 5, strtoupper($decode($examenNombre)), 0, 1, 'L');
        
        // -------------------------
        // SECCIÓN RESULTADOS (Título)
        // -------------------------
        $startY3 = $startY2 + 20;
        $pdf->SetDrawColor($boxBorderColor[0], $boxBorderColor[1], $boxBorderColor[2]);
        // Dibujamos solo las esquinas redondeadas de arriba (1 y 2) para el título
        $pdf->RoundedRect(10, $startY3, 190, 10, 2, '12', 'D');
        
        // Icono de Resultados (Clipboard)
        $clipboardIconPath = '../public/assets/img/iconos/clipboard_icon.png';
        if (file_exists($clipboardIconPath)) {
            $pdf->Image($clipboardIconPath, 13, $startY3 + 1.5, 7); // Ancho=7mm
        } else {
            $pdf->SetFillColor(224, 242, 254);
            $pdf->SetTextColor(3, 105, 161);
            $pdf->SetXY(13, $startY3 + 1.5);
            $pdf->SetFont('Arial', 'B', 12);
            $pdf->Cell(7, 7, 'R', 0, 0, 'C', true);
        }
        
        $pdf->SetXY(23, $startY3 + 2.5);
        $pdf->SetFont('Arial', 'B', 11);
        $pdf->SetTextColor($darkBlue[0], $darkBlue[1], $darkBlue[2]);
        $pdf->Cell(160, 5, 'RESULTADOS', 0, 1, 'L');
        
        $pdf->SetY($startY3 + 10);
        
        // Tabla de Resultados
        $pdf->SetFillColor(4, 73, 157); // Dark blue header
        $pdf->SetDrawColor(4, 73, 157); // Borde azul oscuro para alinear perfectamente sin que se vea hundido
        $pdf->SetTextColor(255, 255, 255);
        $pdf->SetFont('Arial', 'B', 9);
        $pdf->Cell(60, 8, $decode('PARÁMETRO'), 1, 0, 'C', true);
        $pdf->Cell(30, 8, 'RESULTADO', 1, 0, 'C', true);
        $pdf->Cell(70, 8, 'VALOR REFERENCIAL', 1, 0, 'C', true);
        $pdf->Cell(30, 8, 'UNIDADES', 1, 1, 'C', true);
        
        $pdf->SetDrawColor($boxBorderColor[0], $boxBorderColor[1], $boxBorderColor[2]); // Restaurar borde gris suave
        
        $pdf->SetTextColor(30, 41, 59);
        $pdf->SetFont('Arial', '', 8);
        
        if (count($detalles) === 0) {
            $pdf->Cell(190, 8, 'No hay detalles disponibles.', 1, 1, 'C');
        } else {
            $fill = false; // Alternating colors
            foreach ($detalles as $row) {
                // If it's a category/title row without result, highlight it
                if ($row['Resultado'] === '-' && $row['ValorReferencial'] === '-') {
                    // Check page break for category row
                    if ($pdf->GetY() + 7 > $pdf->GetPageHeight() - 30) {
                        $pdf->AddPage();
                    }
                    $pdf->SetFont('Arial', 'B', 8);
                    $pdf->SetFillColor(241, 245, 249); // slate-100
                    $pdf->Cell(190, 7, $decode($row['Item']), 1, 1, 'L', true);
                    $pdf->SetFont('Arial', '', 8);
                    $fill = false; // Reset fill pattern
                } else {
                    $pdf->SetFillColor(248, 250, 252); // slate-50
                    $x = $pdf->GetX();
                    $y = $pdf->GetY();
                    
                    $strItem = $decode($row['Item']);
                    $strRes = $decode($row['Resultado']);
                    $strVal = $decode($row['ValorReferencial']);
                    $strUni = $decode($row['Unidades']);

                    $wItem = 60; $wRes = 30; $wVal = 70; $wUni = 30;
                    
                    $pdf->SetFont('Arial', '', 8);
                    // Calculamos cuantas lineas ocupara cada celda aprox (10% margen de seguridad por envoltura de palabras)
                    $lItem = ceil(($pdf->GetStringWidth($strItem) * 1.1) / ($wItem - 2)) + substr_count($strItem, "\n");
                    $lVal = ceil(($pdf->GetStringWidth($strVal) * 1.1) / ($wVal - 2)) + substr_count($strVal, "\n");
                    $lRes = ceil(($pdf->GetStringWidth($strRes) * 1.1) / ($wRes - 2)) + substr_count($strRes, "\n");
                    $lUni = ceil(($pdf->GetStringWidth($strUni) * 1.1) / ($wUni - 2)) + substr_count($strUni, "\n");
                    
                    $maxLines = max($lItem, $lVal, $lRes, $lUni, 1);
                    $hLine = 4; // altura por linea de texto
                    $h = $maxLines * $hLine + 3; // +3 para padding top/bottom
                    if ($h < 8) $h = 8; // Altura minima
                    
                    // Comprobar salto de página con un margen mayor (30) para evitar que FPDF AutoPageBreak se dispare dentro del MultiCell
                    if ($y + $h > $pdf->GetPageHeight() - 30) {
                        $pdf->AddPage();
                        $y = $pdf->GetY();
                        $x = $pdf->GetX(); // por si acaso
                    }
                    
                    // Dibujar el fondo
                    if ($fill) {
                        $pdf->Rect($x, $y, 190, $h, 'F');
                    }
                    
                    // Dibujar las celdas (Bordes)
                    $pdf->Rect($x, $y, $wItem, $h);
                    $pdf->Rect($x + $wItem, $y, $wRes, $h);
                    $pdf->Rect($x + $wItem + $wRes, $y, $wVal, $h);
                    $pdf->Rect($x + $wItem + $wRes + $wVal, $y, $wUni, $h);
                    
                    // Imprimir los Textos
                    $pdf->SetXY($x, $y + 1.5);
                    $pdf->MultiCell($wItem, $hLine, $strItem, 0, 'L');
                    
                    $pdf->SetFont('Arial', 'B', 8);
                    $pdf->SetXY($x + $wItem, $y + 1.5);
                    $pdf->MultiCell($wRes, $hLine, $strRes, 0, 'C');
                    
                    $pdf->SetFont('Arial', '', 8);
                    $pdf->SetXY($x + $wItem + $wRes, $y + 1.5);
                    $pdf->MultiCell($wVal, $hLine, $strVal, 0, 'C');
                    
                    $pdf->SetXY($x + $wItem + $wRes + $wVal, $y + 1.5);
                    $pdf->MultiCell($wUni, $hLine, $strUni, 0, 'C');
                    
                    // Mover Y al final de esta fila
                    $pdf->SetY($y + $h);
                    
                    $fill = !$fill; // Toggle fill for next row
                }
            }
        }
        
        // Comprobar si hay suficiente espacio para la caja de la nota (aprox 25mm)
        if ($pdf->GetY() + 25 > $pdf->GetPageHeight() - 15) {
            $pdf->AddPage();
        }
        
        $pdf->SetY($pdf->GetY() + 5);
        $startYNote = $pdf->GetY();
        $pdf->SetDrawColor($boxBorderColor[0], $boxBorderColor[1], $boxBorderColor[2]);
        $pdf->RoundedRect(10, $startYNote, 190, 14, 2, '1234', 'D');
        
        $infoIconPath = '../public/assets/img/iconos/info_icon.png';
        if (file_exists($infoIconPath)) {
            $pdf->Image($infoIconPath, 14, $startYNote + 3, 8); // X=14, Y=startYNote+3, W=8mm
        }
        
        $pdf->SetXY(25, $startYNote + 2.5);
        $pdf->SetFont('Arial', 'B', 9);
        $pdf->SetTextColor(10, 30, 80); // Navy Blue para 'NOTA:'
        $pdf->Cell(13, 5, 'NOTA: ', 0, 0, 'L');
        
        $pdf->SetXY(38, $startYNote + 2.5);
        $pdf->SetFont('Arial', 'B', 8); // Texto de la nota un poco más resaltado como en la imagen
        $pdf->SetTextColor(30, 41, 59); // Dark slate
        $pdf->MultiCell(150, 5, $decode("Importante: Los resultados mostrados corresponden a exámenes de laboratorio. Ante cualquier duda, consulte con su médico tratante."), 0, 'L');
        
        // Generar salida
        $pdf->Output('I', 'Resultado_' . $idOrden . '.pdf');
    }
}
