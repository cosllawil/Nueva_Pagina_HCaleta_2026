<?php

if (!class_exists('PDF_Rounded')) {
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

        function Polygon($points, $style='D') {
            if($style=='F') $op = 'f';
            elseif($style=='FD' || $style=='DF') $op = 'B';
            else $op = 'S';
            $h = $this->h;
            $k = $this->k;
            $points_string = '';
            for($i=0; $i<count($points); $i+=2){
                $points_string .= sprintf('%.2F %.2F', $points[$i]*$k, ($h-$points[$i+1])*$k);
                if($i==0) $points_string .= ' m ';
                else $points_string .= ' l ';
            }
            $this->_out($points_string . ' h ' . $op);
        }

        function Circle($x, $y, $r, $style='D') {
            $this->Ellipse($x, $y, $r, $r, $style);
        }

        function Ellipse($x, $y, $rx, $ry, $style='D') {
            if($style=='F') $op='f';
            elseif($style=='FD' || $style=='DF') $op='B';
            else $op='S';
            $lx=4/3*(sqrt(2)-1)*$rx;
            $ly=4/3*(sqrt(2)-1)*$ry;
            $k=$this->k;
            $h=$this->h;
            $this->_out(sprintf('%.2F %.2F m %.2F %.2F %.2F %.2F %.2F %.2F c',
                ($x+$rx)*$k,($h-$y)*$k,
                ($x+$rx)*$k,($h-($y-$ly))*$k,
                ($x+$lx)*$k,($h-($y-$ry))*$k,
                $x*$k,($h-($y-$ry))*$k));
            $this->_out(sprintf('%.2F %.2F %.2F %.2F %.2F %.2F c',
                ($x-$lx)*$k,($h-($y-$ry))*$k,
                ($x-$rx)*$k,($h-($y-$ly))*$k,
                ($x-$rx)*$k,($h-$y)*$k));
            $this->_out(sprintf('%.2F %.2F %.2F %.2F %.2F %.2F c',
                ($x-$rx)*$k,($h-($y+$ly))*$k,
                ($x-$lx)*$k,($h-($y+$ry))*$k,
                $x*$k,($h-($y+$ry))*$k));
            $this->_out(sprintf('%.2F %.2F %.2F %.2F %.2F %.2F c %s',
                ($x+$lx)*$k,($h-($y+$ry))*$k,
                ($x+$rx)*$k,($h-($y+$ly))*$k,
                ($x+$rx)*$k,($h-$y)*$k,
                $op));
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
            $code = '*'.strtoupper((string)$code).'*';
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
}

class HistorialPacienteController
{
    public function index()
    {
        require_once '../app/Views/historialpaciente.php';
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
                    P.NroDocumento AS DNI,
                    P.NroHistoriaClinica AS HistoriaClinica,

                    P.ApellidoPaterno + ' ' + P.ApellidoMaterno + ' ' + P.PrimerNombre AS Paciente,

                    CONVERT(VARCHAR(10), P.FechaNacimiento, 103) AS FechaNacimiento,

                    FF.Descripcion AS Aseguramiento,

                    COUNT(A.IdCuentaAtencion) AS TotalAtenciones,

                    CONVERT(VARCHAR(10), MAX(A.FechaIngreso), 103) AS UltimaAtencion

                FROM Pacientes P
                INNER JOIN Atenciones A ON P.IdPaciente = A.IdPaciente
                LEFT JOIN FuentesFinanciamiento FF ON A.IdFuenteFinanciamiento = FF.IdFuenteFinanciamiento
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

        $sql .= "GROUP BY
                    P.NroDocumento,
                    P.NroHistoriaClinica,
                    P.ApellidoPaterno,
                    P.ApellidoMaterno,
                    P.PrimerNombre,
                    P.FechaNacimiento,
                    FF.Descripcion
                 ORDER BY MAX(A.FechaIngreso) DESC";

        // Ejecutar query de paciente
        $stmt = sqlsrv_query($conn, $sql, $params);

        if ($stmt === false) {
            echo json_encode(['success' => false, 'message' => 'Error ejecutando la consulta en la base de datos.', 'errors' => sqlsrv_errors()]);
            return;
        }

        $paciente = null;
        if ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
            if (isset($row['Paciente'])) {
                $row['Paciente'] = preg_replace('/\s+/', ' ', trim($row['Paciente']));
            }
            $paciente = $row;
        }
        sqlsrv_free_stmt($stmt);

        // Fetch table records
        $resultados = [];
        if ($paciente) {
            $sqlHistory = "SELECT
                CONVERT(VARCHAR(10), A.FechaIngreso, 103) AS Fecha,
                S.Nombre AS Servicio,
                E.ApellidoPaterno + ' ' + E.ApellidoMaterno + ' ' + E.Nombres AS Medico,
                FF.Descripcion AS Aseguramiento,
                A.IdCuentaAtencion
            FROM Pacientes P
            INNER JOIN Atenciones A ON P.IdPaciente = A.IdPaciente
            LEFT JOIN Servicios S ON A.IdServicioIngreso = S.IdServicio
            LEFT JOIN Medicos M ON A.IdMedicoIngreso = M.IdMedico
            LEFT JOIN Empleados E ON M.IdEmpleado = E.IdEmpleado
            LEFT JOIN FuentesFinanciamiento FF ON A.IdFuenteFinanciamiento = FF.IdFuenteFinanciamiento
            ";

            if ($searchType === 'dni') {
                $sqlHistory .= "WHERE P.NroDocumento = ? AND CONVERT(date, P.FechaNacimiento) = ? ";
            } elseif ($searchType === 'apellidos') {
                $sqlHistory .= "WHERE P.ApellidoPaterno LIKE ? AND P.ApellidoMaterno LIKE ? AND CONVERT(date, P.FechaNacimiento) = ? ";
            }

            $sqlHistory .= "ORDER BY A.FechaIngreso DESC";

            $stmtHist = sqlsrv_query($conn, $sqlHistory, $params);
            if ($stmtHist !== false) {
                while ($row = sqlsrv_fetch_array($stmtHist, SQLSRV_FETCH_ASSOC)) {
                    if (isset($row['Medico'])) {
                        $row['Medico'] = preg_replace('/\s+/', ' ', trim($row['Medico']));
                    }
                    $resultados[] = $row;
                }
                sqlsrv_free_stmt($stmtHist);
            }
        }

        sqlsrv_close($conn);

        echo json_encode(['success' => true, 'paciente' => $paciente, 'resultados' => $resultados]);
    }

    public function generarPdfDetalle()
    {
        require_once '../vendor/autoload.php';

        $idCuentaAtencion = trim($_GET['idCuentaAtencion'] ?? '');
        $dni = trim($_GET['dni'] ?? '');
        $fechaNac = trim($_GET['fechaNac'] ?? '');

        if (!$idCuentaAtencion || !$dni || !$fechaNac) {
            die('Error: Faltan parámetros requeridos.');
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
            P.NroDocumento AS DNI,
            P.NroHistoriaClinica AS HistoriaClinica,
            P.ApellidoPaterno + ' ' + P.ApellidoMaterno + ' ' + P.PrimerNombre AS Paciente,
            CONVERT(VARCHAR(10), P.FechaNacimiento, 103) AS FechaNacimiento,
            FF.Descripcion AS Aseguramiento,
            A.IdCuentaAtencion,
            CONVERT(VARCHAR(10), A.FechaIngreso, 103) AS FechaAtencion,
            FORMAT(A.FechaIngreso, 'hh:mm tt') AS Hora,
            TS.Descripcion AS TipoAtencion,
            S.Nombre AS Servicio,
            E.ApellidoPaterno + ' ' + E.ApellidoMaterno + ' ' + E.Nombres AS Medico,
            D.CodigoCIE10,
            D.Descripcion AS Diagnostico
        FROM Pacientes P
        INNER JOIN Atenciones A ON P.IdPaciente = A.IdPaciente
        LEFT JOIN FuentesFinanciamiento FF ON A.IdFuenteFinanciamiento = FF.IdFuenteFinanciamiento
        LEFT JOIN TiposServicio TS ON A.IdTipoServicio = TS.IdTipoServicio
        LEFT JOIN Servicios S ON A.IdServicioIngreso = S.IdServicio
        LEFT JOIN Medicos M ON A.IdMedicoIngreso = M.IdMedico
        LEFT JOIN Empleados E ON M.IdEmpleado = E.IdEmpleado
        LEFT JOIN AtencionesDiagnosticos AD ON A.IdAtencion = AD.IdAtencion
        LEFT JOIN Diagnosticos D ON AD.IdDiagnostico = D.IdDiagnostico
        WHERE P.NroDocumento = ?
          AND CONVERT(DATE, P.FechaNacimiento) = ?
          AND A.IdCuentaAtencion = ?
        ORDER BY A.FechaIngreso DESC";

        $params = [$dni, $fechaNac, $idCuentaAtencion];
        $stmt = sqlsrv_query($conn, $sql, $params);

        if ($stmt === false) {
            die('Error ejecutando la consulta en la base de datos.');
        }

        $atencion = null;
        $diagnosticos = [];

        while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
            if (!$atencion) {
                // Remove extra spaces in names
                $row['Paciente'] = preg_replace('/\s+/', ' ', trim($row['Paciente'] ?? ''));
                $row['Medico'] = preg_replace('/\s+/', ' ', trim($row['Medico'] ?? ''));
                $atencion = $row;
            }
            if (!empty($row['CodigoCIE10'])) {
                // Evitar duplicados
                $exists = false;
                foreach($diagnosticos as $d) {
                    if($d['CodigoCIE10'] === $row['CodigoCIE10']) {
                        $exists = true; break;
                    }
                }
                if(!$exists) {
                    $diagnosticos[] = [
                        'CodigoCIE10' => trim((string)$row['CodigoCIE10']),
                        'Diagnostico' => trim((string)$row['Diagnostico'])
                    ];
                }
            }
        }
        sqlsrv_free_stmt($stmt);
        sqlsrv_close($conn);

        if (!$atencion) {
            die('No se encontró información de la atención.');
        }

        $decode = function ($str) {
            return mb_convert_encoding($str ?? '', 'ISO-8859-1', 'UTF-8');
        };

        $pdf = new PDF_Rounded('P', 'mm', 'A4');
        $pdf->SetAutoPageBreak(true, 25);
        $pdf->AddPage();
        
        // Header con Logo
        $logoPath = '../public/assets/img/logos/logo_caleta.png';
        if (file_exists($logoPath)) {
            $pdf->Image($logoPath, 12, 10, 28); // X=12, Y=10, Ancho=28mm
        }
        
        // Título Central
        $pdf->SetY(18);
        $pdf->SetX(0); // Centrado en la página
        $pdf->SetFont('Arial', 'B', 16); 
        $pdf->SetTextColor(10, 30, 80); // Navy Blue
        $pdf->Cell(210, 8, $decode('DETALLE DE ATENCIÓN'), 0, 0, 'C');
        
        // We want the barcode to always be exactly 46mm wide (like the 6-digit ones)
        $idStr = (string)$idCuentaAtencion;
        $barcodeChars = strlen($idStr) + 2; 
        
        // Calculate relative width ratio (narrow = baseline/2.5, wide = baseline)
        // Per char: 3 wide + 6 narrow = 3 + 2.4 = 5.4 units
        // Gaps: chars - 1 gaps of 1 narrow (1/2.5 = 0.4)
        $relativeWidth = ($barcodeChars * 5.4) + (($barcodeChars - 1) * 0.4);
        
        $targetWidth = 46;
        $baseline = $targetWidth / $relativeWidth; // Stretch factor
        
        $barcodeX = 200 - $targetWidth;
        
        // Código de Barras (Usamos idCuentaAtencion)
        $pdf->Code39($barcodeX, 13, $idCuentaAtencion, $baseline, 16); 
        
        $pdf->SetY(30); 
        $pdf->SetX($barcodeX);
        $pdf->SetFont('Arial', 'B', 9);
        $pdf->SetTextColor(10, 30, 80); 
        $pdf->Cell($targetWidth, 6, $decode('N° Atención: ') . $idCuentaAtencion, 0, 1, 'C');
        
        
        // Section 1: DATOS DEL PACIENTE
        $pdf->SetY(38);
        
        // Tab (angled edge, softer)
        $pdf->SetDrawColor(4, 30, 66);
        $pdf->SetFillColor(4, 30, 66);
        $pdf->Polygon([25, 38, 75, 38, 78, 45, 25, 45], 'F');
        $pdf->SetTextColor(255, 255, 255);
        $pdf->SetFont('Arial', 'B', 9);
        $pdf->SetXY(30, 38);
        $pdf->Cell(50, 7, '1. DATOS DEL PACIENTE', 0, 1, 'L');
        
        // Circle overlapping tab
        $pdf->SetFillColor(4, 30, 66);
        $pdf->SetDrawColor(220, 230, 245); // light blue outline
        $pdf->SetLineWidth(0.8);
        $pdf->Circle(20, 41.5, 6, 'DF');
        $pdf->SetLineWidth(0.2);
        // Simple User icon inside tab circle (more contoured)
        $userPath = '../public/assets/img/iconos/user_icon_white.png';
        if (file_exists($userPath)) {
            $pdf->Image($userPath, 14, 35.5, 12);
        } else {
            $pdf->SetFillColor(255, 255, 255);
            $pdf->Circle(20, 39.5, 2.2, 'F'); // head
            $pdf->Ellipse(20, 45, 4, 3, 'F'); // body
        }
        
        // Card content
        $pdf->SetDrawColor(200, 215, 235); // Light blue border
        $pdf->SetFillColor(255, 255, 255);
        $pdf->RoundedRect(10, 47, 190, 42, 3, '1234', 'DF');
        
        // Big user silhouette (left)
        $pdf->SetFillColor(4, 30, 66);
        $pdf->SetDrawColor(220, 230, 245); // Light blue outline
        $pdf->SetLineWidth(1.5);
        $pdf->Circle(35, 68, 16, 'DF');
        $pdf->SetLineWidth(0.2);
        
        if (file_exists($userPath)) {
            $pdf->Image($userPath, 19, 52, 32);
        } else {
            $pdf->SetFillColor(255, 255, 255);
            $pdf->Circle(35, 61, 5.5, 'F'); // head
            $pdf->Ellipse(35, 77, 12, 8, 'F'); // body
        }
        
        // Texts
        $pdf->SetTextColor(80, 90, 100); // grayish text
        $pdf->SetFont('Arial', '', 10);
        $pdf->SetXY(60, 51);
        $pdf->Cell(60, 5, 'Paciente:', 0, 1, 'L');
        $pdf->SetTextColor(10, 20, 30);
        $pdf->SetXY(60, 56);
        $pdf->SetFont('Arial', 'B', 12);
        $pdf->Cell(100, 6, $decode($atencion['Paciente']), 0, 1, 'L');
        
        // DNI Icon & Text
        $pdf->SetDrawColor(4, 30, 66);
        $pdf->SetLineWidth(0.4);
        $pdf->RoundedRect(60, 70, 7, 5, 1, '1234', 'D'); // badge body
        $pdf->Circle(62, 72.5, 1.2, 'D'); // head
        $pdf->Line(64, 71, 66, 71);
        $pdf->Line(64, 73, 66, 73);
        $pdf->SetLineWidth(0.2); // reset
        
        $pdf->SetTextColor(80, 90, 100);
        $pdf->SetFont('Arial', '', 9);
        $pdf->SetXY(73, 67);
        $pdf->Cell(40, 5, 'DNI:', 0, 0, 'L');
        $pdf->SetTextColor(10, 20, 30);
        $pdf->SetXY(73, 72);
        $pdf->SetFont('Arial', 'B', 11);
        $pdf->Cell(40, 5, $atencion['DNI'], 0, 1, 'L');
        
        // Historia Clinica Icon & Text
        $pdf->SetDrawColor(4, 30, 66);
        $pdf->SetLineWidth(0.4);
        $pdf->RoundedRect(60, 81, 7, 5, 0.5, '1234', 'D'); // folder body
        $pdf->Line(60, 82.5, 67, 82.5); // flap line
        $pdf->Rect(61, 80.5, 2.5, 0.5, 'DF'); // top tab
        $pdf->SetLineWidth(0.2);
        
        $pdf->SetTextColor(80, 90, 100);
        $pdf->SetFont('Arial', '', 9);
        $pdf->SetXY(73, 78);
        $pdf->Cell(40, 5, $decode('Historia Clínica:'), 0, 0, 'L');
        $pdf->SetTextColor(10, 20, 30);
        $pdf->SetXY(73, 83);
        $pdf->SetFont('Arial', 'B', 11);
        $pdf->Cell(40, 5, $atencion['HistoriaClinica'], 0, 1, 'L');
        
        // Divider line
        $pdf->SetDrawColor(220, 225, 235);
        $pdf->Line(135, 51, 135, 85);
        
        // Fecha Nacimiento Icon & Text
        $pdf->SetDrawColor(4, 30, 66);
        $pdf->SetLineWidth(0.4);
        $pdf->RoundedRect(140, 57, 7, 6, 0.5, '1234', 'D');
        $pdf->Line(140, 59.5, 147, 59.5);
        $pdf->Line(142, 56, 142, 58);
        $pdf->Line(145, 56, 145, 58);
        $pdf->SetFillColor(4, 30, 66);
        $pdf->Rect(141.5, 60.5, 1, 1, 'F');
        $pdf->Rect(144.5, 60.5, 1, 1, 'F');
        $pdf->SetLineWidth(0.2);
        
        $pdf->SetTextColor(80, 90, 100);
        $pdf->SetFont('Arial', '', 9);
        $pdf->SetXY(153, 54);
        $pdf->Cell(40, 5, 'Fecha Nacimiento:', 0, 1, 'L');
        $pdf->SetTextColor(10, 20, 30);
        $pdf->SetXY(153, 59);
        $pdf->SetFont('Arial', 'B', 11);
        $pdf->Cell(40, 5, $atencion['FechaNacimiento'], 0, 1, 'L');
        
        // Aseguramiento Icon & Text
        $pdf->SetDrawColor(4, 30, 66);
        $pdf->SetLineWidth(0.4);
        $pdf->Polygon([140, 70, 147, 70, 147, 73, 143.5, 76, 140, 73], 'D');
        $pdf->Line(142, 73, 143, 74); // check mark
        $pdf->Line(143, 74, 145, 71);
        $pdf->SetLineWidth(0.2);
        
        $pdf->SetTextColor(80, 90, 100);
        $pdf->SetFont('Arial', '', 9);
        $pdf->SetXY(153, 67);
        $pdf->Cell(40, 5, 'Aseguramiento:', 0, 1, 'L');
        
        // Green badge
        $pdf->SetFillColor(230, 255, 238);
        $pdf->SetDrawColor(160, 240, 190);
        $pdf->SetLineWidth(0.3);
        $pdf->RoundedRect(153, 73, 25, 6, 3, '1234', 'DF');
        $pdf->SetLineWidth(0.2);
        $pdf->SetTextColor(30, 130, 70);
        $pdf->SetXY(153, 73);
        $pdf->SetFont('Arial', 'B', 9);
        $pdf->Cell(25, 6, $decode($atencion['Aseguramiento'] ?? 'NINGUNO'), 0, 1, 'C');
        
        
        // Section 2: DATOS DE LA ATENCIÓN
        $pdf->SetY(95);
        
        // Tab (angled edge, softer)
        $pdf->SetDrawColor(4, 30, 66);
        $pdf->SetFillColor(4, 30, 66);
        $pdf->Polygon([25, 95, 80, 95, 83, 103, 25, 103], 'F');
        $pdf->SetTextColor(255, 255, 255);
        $pdf->SetFont('Arial', 'B', 9);
        $pdf->SetXY(30, 95);
        $pdf->Cell(50, 7, $decode('2. DATOS DE LA ATENCIÓN'), 0, 1, 'L');
        
        // Circle overlapping tab
        $pdf->SetFillColor(4, 30, 66);
        $pdf->SetDrawColor(220, 230, 245); // light blue outline
        $pdf->SetLineWidth(0.8);
        $pdf->Circle(20, 99, 6, 'DF');
        $pdf->SetLineWidth(0.2);
        
        // Calendar icon in the tab (white)
        $pdf->SetDrawColor(255, 255, 255);
        $pdf->SetLineWidth(0.4);
        $pdf->RoundedRect(17, 96.5, 6, 5, 0.5, '1234', 'D');
        $pdf->Line(17, 98.5, 23, 98.5);
        $pdf->Line(18.5, 95.5, 18.5, 97.5);
        $pdf->Line(21.5, 95.5, 21.5, 97.5);
        $pdf->SetFillColor(255, 255, 255);
        $pdf->Rect(18.5, 99.5, 1, 1, 'F');
        $pdf->Rect(20.5, 99.5, 1, 1, 'F');
        $pdf->SetLineWidth(0.2);
        
        // Card content
        $pdf->SetDrawColor(200, 215, 235); // Light blue border
        $pdf->SetFillColor(255, 255, 255);
        $pdf->RoundedRect(10, 105, 190, 48, 3, '1234', 'DF');
        
        // Horizontal Separators (Left)
        $pdf->SetDrawColor(230, 235, 245);
        $pdf->SetLineWidth(0.3);
        $pdf->Line(35, 117.5, 115, 117.5);
        $pdf->Line(35, 127.5, 115, 127.5);
        $pdf->Line(35, 137.5, 115, 137.5);
        
        // Horizontal Separator (Right)
        $pdf->Line(131, 127.5, 200, 127.5);
        
        // Vertical Divider
        $pdf->SetDrawColor(220, 225, 235);
        $pdf->Line(118, 110, 118, 148);
        $pdf->SetLineWidth(0.2);
        
        // Left Column Icons & Text
        
        // 1. N de Atencion
        $pdf->SetDrawColor(4, 30, 66);
        $pdf->SetLineWidth(0.4);
        $pdf->RoundedRect(22, 110.5, 6, 4.5, 0.5, '1234', 'D'); // badge
        $pdf->Circle(23.5, 112.5, 1, 'D'); // head
        $pdf->Line(25.5, 111.5, 27, 111.5);
        $pdf->Line(25.5, 113.5, 27, 113.5);
        $pdf->SetLineWidth(0.2);
        
        $pdf->SetTextColor(80, 90, 100);
        $pdf->SetFont('Arial', '', 10);
        $pdf->SetXY(35, 110);
        $pdf->Cell(35, 5, $decode('N° de Atención:'), 0, 0, 'L');
        $pdf->SetTextColor(10, 20, 30);
        $pdf->SetFont('Arial', 'B', 11);
        $pdf->Cell(45, 5, $atencion['IdCuentaAtencion'], 0, 1, 'L');
        
        // 2. Fecha de Atencion
        $pdf->SetDrawColor(4, 30, 66);
        $pdf->SetLineWidth(0.4);
        $pdf->RoundedRect(22, 120, 6, 5, 0.5, '1234', 'D');
        $pdf->Line(22, 122, 28, 122);
        $pdf->Line(23.5, 119, 23.5, 120.5);
        $pdf->Line(26.5, 119, 26.5, 120.5);
        $pdf->SetFillColor(4, 30, 66);
        $pdf->Rect(23.5, 123, 1, 1, 'F');
        $pdf->Rect(25.5, 123, 1, 1, 'F');
        $pdf->SetLineWidth(0.2);
        
        $pdf->SetTextColor(80, 90, 100);
        $pdf->SetFont('Arial', '', 10);
        $pdf->SetXY(35, 120);
        $pdf->Cell(35, 5, $decode('Fecha de Atención:'), 0, 0, 'L');
        $pdf->SetTextColor(10, 20, 30);
        $pdf->SetFont('Arial', 'B', 11);
        $pdf->Cell(45, 5, $atencion['FechaAtencion'], 0, 1, 'L');
        
        // 3. Hora
        $pdf->SetDrawColor(4, 30, 66);
        $pdf->SetLineWidth(0.4);
        $pdf->Circle(25, 132.5, 3.5, 'D'); // clock face
        $pdf->Line(25, 132.5, 25, 130.5); // minute hand
        $pdf->Line(25, 132.5, 26.5, 133.5); // hour hand
        $pdf->SetLineWidth(0.2);
        
        $pdf->SetTextColor(80, 90, 100);
        $pdf->SetFont('Arial', '', 10);
        $pdf->SetXY(35, 130);
        $pdf->Cell(35, 5, 'Hora:', 0, 0, 'L');
        $pdf->SetTextColor(10, 20, 30);
        $pdf->SetFont('Arial', 'B', 11);
        $pdf->Cell(45, 5, $atencion['Hora'], 0, 1, 'L');
        
        // 4. Tipo de Atencion
        $pdf->SetDrawColor(4, 30, 66);
        $pdf->SetLineWidth(0.4);
        $x = 25; $y = 142.5;
        $pdf->Circle($x, $y-1.5, 1.8, 'D'); // Head
        $pdf->Polygon([$x-3, $y+3, $x-2.5, $y+1.5, $x-1.5, $y+0.5, $x+1.5, $y+0.5, $x+2.5, $y+1.5, $x+3, $y+3], 'D'); // Body
        $pdf->SetLineWidth(0.2);
        
        $pdf->SetTextColor(80, 90, 100);
        $pdf->SetFont('Arial', '', 10);
        $pdf->SetXY(35, 140);
        $pdf->Cell(35, 5, $decode('Tipo de Atención:'), 0, 0, 'L');
        $pdf->SetTextColor(10, 20, 30);
        $pdf->SetFont('Arial', 'B', 11);
        $pdf->SetXY(70, 140);
        $pdf->MultiCell(45, 4.5, $decode($atencion['TipoAtencion'] ?? 'Consultorios Externos'), 0, 'L');
        
        // Right Column Icons & Text
        
        // 5. Servicio / Especialidad (Stethoscope)
        $pdf->SetDrawColor(4, 30, 66);
        $pdf->SetLineWidth(0.4);
        $pdf->Line(126.5, 113.5, 126.5, 115.5); // left earpiece tube
        $pdf->Line(129.5, 113.5, 129.5, 115.5); // right earpiece tube
        $pdf->Ellipse(128, 115.5, 1.5, 2, 'D'); // Y junction
        $pdf->Line(128, 117.5, 128, 119.5); // main tube
        $pdf->Circle(128, 120.5, 1, 'D'); // chest piece
        $pdf->SetFillColor(4, 30, 66);
        $pdf->Circle(126.5, 113.5, 0.5, 'DF'); // left ear tip
        $pdf->Circle(129.5, 113.5, 0.5, 'DF'); // right ear tip
        $pdf->SetLineWidth(0.2);
        
        $pdf->SetTextColor(80, 90, 100);
        $pdf->SetFont('Arial', '', 10);
        $pdf->SetXY(138, 112);
        $pdf->Cell(58, 5, 'Servicio / Especialidad:', 0, 1, 'L');
        $pdf->SetXY(138, 117);
        $pdf->SetTextColor(10, 20, 30);
        $pdf->SetFont('Arial', 'B', 11);
        $pdf->MultiCell(58, 5, $decode($atencion['Servicio'] ?? '-'), 0, 'L');
        
        // 6. Medico
        $pdf->SetDrawColor(4, 30, 66);
        $pdf->SetLineWidth(0.4);
        $x = 128; $y = 136;
        $pdf->Circle($x, $y-1.5, 1.8, 'D'); // Head
        $pdf->Polygon([$x-3, $y+3, $x-2.5, $y+1.5, $x-1.5, $y+0.5, $x+1.5, $y+0.5, $x+2.5, $y+1.5, $x+3, $y+3], 'D'); // Body
        $pdf->SetLineWidth(0.2);
        
        $pdf->SetTextColor(80, 90, 100);
        $pdf->SetFont('Arial', '', 10);
        $pdf->SetXY(138, 131);
        $pdf->Cell(58, 5, $decode('Médico:'), 0, 1, 'L');
        $pdf->SetXY(138, 136);
        $pdf->SetTextColor(10, 20, 30);
        $pdf->SetFont('Arial', 'B', 11);
        $pdf->MultiCell(58, 5, $decode($atencion['Medico'] ?? '-'), 0, 'L');
        
        
        // Section 3: DIAGNOSTICOS
        $pdf->SetY(159); // 160 (End of Card 2) + 6 (Gap) = 166
        
        // Tab (angled edge, softer)
        $pdf->SetDrawColor(4, 30, 66);
        $pdf->SetFillColor(4, 30, 66);
        $pdf->Polygon([25, 159, 80, 159, 83, 167, 25, 167], 'F');
        $pdf->SetTextColor(255, 255, 255);
        $pdf->SetFont('Arial', 'B', 9);
        $pdf->SetXY(30, 159);
        $pdf->Cell(50, 7, $decode('3. DIAGNÓSTICOS'), 0, 1, 'L');
        
        // Circle overlapping tab
        $pdf->SetFillColor(4, 30, 66);
        $pdf->SetDrawColor(220, 230, 245); // light blue outline
        $pdf->SetLineWidth(0.8);
        $pdf->Circle(20, 163, 6, 'DF');
        $pdf->SetLineWidth(0.2);
        
        // Stethoscope icon in the tab (white)
        $pdf->SetDrawColor(255, 255, 255);
        $pdf->SetLineWidth(0.4);
        $pdf->Line(18.5, 160, 18.5, 162); // left earpiece tube
        $pdf->Line(21.5, 160, 21.5, 162); // right earpiece tube
        $pdf->Ellipse(20, 162, 1.5, 2, 'D'); // Y junction
        $pdf->Line(20, 164, 20, 166); // main tube
        $pdf->Circle(20, 167, 1, 'D'); // chest piece
        $pdf->SetFillColor(255, 255, 255);
        $pdf->Circle(18.5, 160, 0.5, 'DF'); // left ear tip
        $pdf->Circle(21.5, 160, 0.5, 'DF'); // right ear tip
        $pdf->SetLineWidth(0.2);
        
        // Table Header
        $rowHeight = 8;
        $rowCount = count($diagnosticos) > 0 ? count($diagnosticos) : 1;
        $totalHeight = $rowHeight + ($rowCount * $rowHeight);
        
        $pdf->SetDrawColor(220, 230, 245); // Light gray-blue borders
        $pdf->SetLineWidth(0.3);
        
        $pdf->SetY(169);
        $pdf->SetX(10);
        // Header background with top rounded corners
        $pdf->SetFillColor(4, 30, 66);
        $pdf->RoundedRect(10, 169, 190, $rowHeight, 2, '12', 'F');
        
        $pdf->SetTextColor(255, 255, 255);
        $pdf->SetFont('Arial', 'B', 9);
        $pdf->Cell(25, $rowHeight, $decode('N°'), 0, 0, 'C');
        $pdf->Cell(45, $rowHeight, $decode('CÓDIGO CIE10'), 0, 0, 'C');
        $pdf->Cell(120, $rowHeight, $decode('DESCRIPCIÓN'), 0, 1, 'C');
        
        // Table Rows
        $pdf->SetTextColor(4, 30, 66);
        $currentY = 169 + $rowHeight;
        
        if (count($diagnosticos) > 0) {
            $num = 1;
            foreach ($diagnosticos as $diag) {
                $pdf->SetXY(10, $currentY);
                $pdf->SetFont('Arial', 'B', 9);
                $pdf->Cell(25, $rowHeight, $num, 0, 0, 'C');
                $pdf->Cell(45, $rowHeight, $decode($diag['CodigoCIE10']), 0, 0, 'C');
                
                // Truncate description if too long
                $desc = $decode($diag['Diagnostico']);
                if(strlen($desc) > 65) $desc = substr($desc, 0, 62).'...';
                
                // Description should be normal font, not bold
                $pdf->SetFont('Arial', '', 9);
                // Set X a bit past the vertical line at 80 for breathing room
                $pdf->SetX(82);
                $pdf->Cell(118, $rowHeight, $desc, 0, 1, 'L');
                
                if ($num < count($diagnosticos)) {
                    $pdf->Line(10, $currentY + $rowHeight, 200, $currentY + $rowHeight);
                }
                
                $currentY += $rowHeight;
                $num++;
            }
        } else {
            $pdf->SetXY(10, $currentY);
            $pdf->SetFont('Arial', '', 9);
            $pdf->Cell(25, $rowHeight, '', 0, 0, 'C');
            $pdf->Cell(45, $rowHeight, '', 0, 0, 'C');
            $pdf->SetX(82);
            $pdf->Cell(118, $rowHeight, $decode('Sin diagnósticos registrados.'), 0, 1, 'L');
        }
        
        // Draw Vertical lines
        $pdf->Line(35, 169, 35, 169 + $totalHeight);
        $pdf->Line(80, 169, 80, 169 + $totalHeight);
        
        // Draw Outer Rounded Border
        $pdf->RoundedRect(10, 169, 190, $totalHeight, 2, '1234', 'D');
        // Check page break for Section 4
        // Explicitly Set Y to the bottom of the table so GetY() knows where we are
        $pdf->SetY(169 + $totalHeight);
        
        if ($pdf->GetY() + 40 > 275) {
            $pdf->AddPage();
        }
        
        // Section 4: OBSERVACIONES
        $currentY = $pdf->GetY() + 6; // Set consistent gap of 6 points
        
        // Tab (angled edge)
        $pdf->SetDrawColor(4, 30, 66);
        $pdf->SetFillColor(4, 30, 66);
        $pdf->Polygon([25, $currentY,  80, $currentY,  83, $currentY + 8,  25, $currentY + 8], 'F');
        
        $pdf->SetTextColor(255, 255, 255);
        $pdf->SetFont('Arial', 'B', 9);
        $pdf->SetXY(30, $currentY);
        $pdf->Cell(50, 7, '4. OBSERVACIONES', 0, 1, 'L');
        
        // Circle overlapping tab
        $pdf->SetFillColor(4, 30, 66);
        $pdf->SetDrawColor(220, 230, 245); // light blue outline
        $pdf->SetLineWidth(0.8);
        $pdf->Circle(20, $currentY + 4, 6, 'DF');
        $pdf->SetLineWidth(0.2);
        
        // Chat bubble icon in the tab (white)
        // Back bubble
        $pdf->SetDrawColor(255, 255, 255);
        $pdf->SetLineWidth(0.4);
        $pdf->Ellipse(21.5, $currentY + 4, 2, 1.5, 'D'); 
        $pdf->Polygon([22.5, $currentY + 4.5, 24, $currentY + 6, 23, $currentY + 5], 'D'); 
        
        // Front bubble (filled dark blue so it overlaps)
        $pdf->SetFillColor(4, 30, 66);
        $pdf->Ellipse(19.5, $currentY + 3.5, 2.5, 2, 'DF'); 
        $pdf->Polygon([18, $currentY + 4.5, 17, $currentY + 6, 19, $currentY + 5], 'DF');
        $pdf->SetLineWidth(0.2);
        
        // Container box
        $pdf->SetDrawColor(220, 230, 245); // Light gray-blue borders
        $pdf->SetFillColor(255, 255, 255);
        $pdf->SetLineWidth(0.3);
        $pdf->RoundedRect(10, $currentY + 8, 190, 18, 2, '1234', 'D'); // No fill, just border
        
        $pdf->SetTextColor(4, 30, 66);
        $pdf->SetFont('Arial', '', 9);
        $pdf->SetXY(20, $currentY + 12);
        $pdf->MultiCell(180, 6, 'Sin observaciones registradas.', 0, 'L');
        
        // Footer Importance
        // Ensure enough space for the 30-unit high footer plus some padding
        if ($currentY + 65 > 275) {
            $pdf->AddPage();
            $footerY = $pdf->GetY() + 10;
        } else {
            $footerY = $currentY + 32; // 26 (Height of Section 4) + 6 (Gap) = 32
        }
        
        $pdf->SetDrawColor(220, 230, 245);
        $pdf->SetFillColor(252, 254, 255); // Very light background
        $pdf->SetLineWidth(0.3);
        $pdf->RoundedRect(10, $footerY, 190, 34, 2, '1234', 'DF');
        
        // Left Icon Circle
        $pdf->SetFillColor(235, 243, 252);
        $pdf->SetDrawColor(235, 243, 252);
        $pdf->Circle(28, $footerY + 17, 7, 'DF');
        
        // Shield Icon
        $pdf->SetDrawColor(4, 30, 66);
        $pdf->SetLineWidth(0.6);
        $x = 28; $y = $footerY + 17;
        $pdf->Polygon([$x-3, $y-3, $x+3, $y-3, $x+3, $y+1, $x, $y+4, $x-3, $y+1], 'D');
        $pdf->SetLineWidth(0.4);
        $pdf->Line($x-1.5, $y+0.5, $x-0.5, $y+1.5);
        $pdf->Line($x-0.5, $y+1.5, $x+1.5, $y-1);
        
        // Vertical Divider
        $pdf->SetDrawColor(220, 230, 245);
        $pdf->SetLineWidth(0.3);
        $pdf->Line(105, $footerY + 5, 105, $footerY + 29);
        
        // Right Icon Circle
        $pdf->SetFillColor(235, 243, 252);
        $pdf->SetDrawColor(235, 243, 252);
        $pdf->Circle(120, $footerY + 17, 7, 'DF');
        
        // Document Icon
        $pdf->SetDrawColor(4, 30, 66);
        $pdf->SetLineWidth(0.5);
        $x = 120; $y = $footerY + 17;
        $pdf->Polygon([$x-2.5, $y-3.5, $x+1, $y-3.5, $x+3.5, $y-1, $x+3.5, $y+3.5, $x-2.5, $y+3.5], 'D');
        $pdf->Line($x+1, $y-3.5, $x+1, $y-1); // fold vertical
        $pdf->Line($x+1, $y-1, $x+3.5, $y-1); // fold horizontal
        $pdf->SetLineWidth(0.3);
        $pdf->Line($x-1, $y, $x+2, $y);
        $pdf->Line($x-1, $y+1.5, $x+2, $y+1.5);
        $pdf->Line($x-1, $y+2.5, $x+1, $y+2.5);
        
        // Left Text
        $pdf->SetTextColor(4, 30, 66);
        $pdf->SetFont('Arial', 'B', 9);
        $pdf->SetXY(40, $footerY + 5);
        $pdf->Cell(60, 5, 'IMPORTANTE', 0, 1, 'L');
        
        $pdf->SetFont('Arial', '', 8);
        
        // Bullet 1
        $pdf->SetFillColor(4, 30, 66);
        $pdf->Circle(42, $footerY + 12.5, 0.6, 'F');
        $pdf->SetXY(45, $footerY + 11);
        $pdf->MultiCell(55, 3.5, $decode('Los diagnósticos mostrados corresponden a la información registrada por el personal de salud.'), 0, 'L');
        
        // Bullet 2
        $nextY = $pdf->GetY() + 0.5;
        $pdf->Circle(42, $nextY + 1.5, 0.6, 'F');
        $pdf->SetXY(45, $nextY);
        $pdf->MultiCell(55, 3.5, $decode('Si encuentra algún dato que considere incorrecto, comuníquese con el hospital.'), 0, 'L');
        
        // Right Text
        $pdf->SetTextColor(4, 30, 66);
        $pdf->SetFont('Arial', 'B', 9);
        $pdf->SetXY(135, $footerY + 10);
        $pdf->Cell(50, 5, 'Documento generado desde', 0, 1, 'L');
        $pdf->SetX(135);
        $pdf->Cell(50, 5, 'el Portal del Paciente', 0, 1, 'L');
        
        $pdf->SetTextColor(30, 100, 180);
        $pdf->SetFont('Arial', '', 9);
        $pdf->SetXY(135, $footerY + 22);
        $pdf->Cell(50, 5, 'Gracias por confiar en nosotros', 0, 1, 'L');
        


        // Output PDF
        $pdf->Output('I', 'Detalle_Atencion_' . $idCuentaAtencion . '.pdf');
    }
}

