<?php

class ConsultacitaController
{
    public function index()
    {
        // View rendering
        require_once '../app/Views/consultacita.php';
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

        $sql = "SELECT c.Fecha as fecha,
                       c.HoraInicio as horacita,
                       s.Nombre as servicio,
                       e.ApellidoPaterno+' ' + e.ApellidoMaterno+' ' + e.Nombres as medico,
                       tpd.Descripcion as tipodoc,
                       p.NroDocumento as numerodoc,
                       p.ApellidoPaterno+' ' +p.ApellidoMaterno+' ' +p.PrimerNombre as paciente,
                       a.IdCuentaAtencion as cuenta,
                       ff.Descripcion as financiamiento,
                       tpc.Descripcion as estado
                FROM Pacientes as p 
                INNER JOIN Atenciones as a on p.IdPaciente=a.IdPaciente 
                INNER JOIN Servicios as s on a.IdServicioIngreso=s.IdServicio
                INNER JOIN TiposServicio as tp on tp.IdTipoServicio=s.IdTipoServicio 
                INNER JOIN Citas as c on c.IdAtencion=a.IdAtencion 
                INNER JOIN TiposDocIdentidad as tpd on tpd.IdDocIdentidad=p.IdDocIdentidad 
                INNER JOIN FuentesFinanciamiento as ff on ff.IdFuenteFinanciamiento=a.idFuenteFinanciamiento
                INNER JOIN Medicos as m on m.IdMedico=c.IdMedico 
                INNER JOIN Empleados as e on e.IdEmpleado=m.IdEmpleado 
                INNER JOIN TiposEstadosCita as tpc on tpc.IdEstadoCita=c.IdEstadoCita
                WHERE s.IdTipoServicio = 1 AND tpc.IdEstadoCita in ('1','4','9') 
                AND c.Fecha >= CONVERT(date, GETDATE()) 
                AND c.Fecha <= EOMONTH(GETDATE()) ";

        $params = [];

        if ($searchType === 'dni') {
            $sql .= "AND p.NroDocumento = ? AND CONVERT(date, p.FechaNacimiento) = ? ";
            $params = [$dni, $fechaNac];
        } elseif ($searchType === 'apellidos') {
            $sql .= "AND p.ApellidoPaterno LIKE ? AND p.ApellidoMaterno LIKE ? AND CONVERT(date, p.FechaNacimiento) = ? ";
            $params = [$paterno . '%', $materno . '%', $fechaNac];
        } else {
            echo json_encode(['success' => false, 'message' => 'Tipo de búsqueda inválido.']);
            return;
        }

        $sql .= "ORDER BY c.Fecha ASC";

        $stmt = sqlsrv_query($conn, $sql, $params);

        if ($stmt === false) {
            echo json_encode(['success' => false, 'message' => 'Error ejecutando la consulta en la base de datos.', 'errors' => sqlsrv_errors()]);
            return;
        }

        $resultados = [];
        while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
            // Formatear fechas si vienen como objeto DateTime
            if (isset($row['fecha']) && $row['fecha'] instanceof DateTime) {
                $row['fecha'] = $row['fecha']->format('d/m/Y');
            }
            if (isset($row['horacita']) && $row['horacita'] instanceof DateTime) {
                $row['horacita'] = $row['horacita']->format('H:i');
            }
            // Limpieza de espacios extra
            if (isset($row['paciente'])) $row['paciente'] = preg_replace('/\s+/', ' ', trim($row['paciente']));
            if (isset($row['medico'])) $row['medico'] = preg_replace('/\s+/', ' ', trim($row['medico']));
            if (isset($row['servicio'])) $row['servicio'] = trim($row['servicio']);

            $resultados[] = $row;
        }

        sqlsrv_free_stmt($stmt);
        sqlsrv_close($conn);

        echo json_encode(['success' => true, 'data' => $resultados]);
    }

    public function generarTicket()
    {
        require_once '../vendor/autoload.php';

        $cuenta = $_GET['cuenta'] ?? '';
        if (empty($cuenta)) {
            die('Error: No se proporcionó el número de cuenta.');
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

        $conn = @sqlsrv_connect($serverName, $connectionInfo);

        if ($conn === false) {
            die('Error de conexión a la base de datos.');
        }

        $sql = "SELECT c.Fecha as fecha,
                       c.HoraInicio as horacita,
                       s.Nombre as servicio,
                       e.ApellidoPaterno+' ' + e.ApellidoMaterno+' ' + e.Nombres as medico,
                       p.NroHistoriaClinica as historia,
                       p.ApellidoPaterno+' ' +p.ApellidoMaterno+' ' +p.PrimerNombre as paciente,
                       a.IdCuentaAtencion as cuenta,
                       ff.Descripcion as financiamiento
                FROM Pacientes as p 
                INNER JOIN Atenciones as a on p.IdPaciente=a.IdPaciente 
                INNER JOIN Servicios as s on a.IdServicioIngreso=s.IdServicio
                INNER JOIN Citas as c on c.IdAtencion=a.IdAtencion 
                INNER JOIN FuentesFinanciamiento as ff on ff.IdFuenteFinanciamiento=a.idFuenteFinanciamiento
                INNER JOIN Medicos as m on m.IdMedico=c.IdMedico 
                INNER JOIN Empleados as e on e.IdEmpleado=m.IdEmpleado 
                WHERE a.IdCuentaAtencion = ?";

        $stmt = sqlsrv_query($conn, $sql, [$cuenta]);

        if ($stmt === false || !($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC))) {
            die('Error: Ticket no encontrado.');
        }

        // Formatear datos
        $fechaCita = ($row['fecha'] instanceof DateTime) ? $row['fecha']->format('d/m/Y') : $row['fecha'];
        $horaCita = ($row['horacita'] instanceof DateTime) ? $row['horacita']->format('H:i') : $row['horacita'];

        // Limpieza de encoding si es necesario (usar mb_convert_encoding en lugar de utf8_decode)
        $decode = function ($str) {
            return mb_convert_encoding($str, 'ISO-8859-1', 'UTF-8');
        };

        $servicio = $decode(trim($row['servicio']));
        $medico = $decode(preg_replace('/\s+/', ' ', trim($row['medico'])));
        $paciente = $decode(preg_replace('/\s+/', ' ', trim($row['paciente'])));
        $historia = trim($row['historia']);
        $financiamiento = $decode(trim($row['financiamiento']));

        date_default_timezone_set('America/Lima');
        $fechaActual = date('d/m/Y');
        $horaActual = date('H:i');

        // Inicializar FPDF - Ticket size format
        // ancho 80mm
        $pdf = new \FPDF('P', 'mm', [80, 200]);
        $pdf->SetMargins(5, 5, 5);
        $pdf->SetAutoPageBreak(false);
        $pdf->AddPage();

        // Estilos
        $pdf->SetFont('Arial', 'B', 10);
        $pdf->Cell(70, 5, 'HOSPITAL LA CALETA', 0, 1, 'C');
        $pdf->SetFont('Arial', 'B', 9);
        $pdf->Cell(70, 5, 'www.hcaleta.gob.pe', 0, 1, 'C');
        $pdf->SetFont('Arial', '', 8);
        $pdf->Cell(70, 4, 'AV. MALECON GRAU S/N URB LA CALETA', 0, 1, 'C');
        $pdf->Cell(70, 4, $decode('Teléfono .: 043-201455'), 0, 1, 'C');

        $pdf->Ln(2);
        $pdf->SetFont('Arial', 'B', 9);
        $pdf->Cell(70, 5, 'TICKET DE CITA - ' . strtoupper($financiamiento), 0, 1, 'C');

        $pdf->Ln(3);
        $pdf->SetFont('Arial', 'B', 9);
        $pdf->Cell(70, 5, 'Fecha : ' . $fechaCita . '   Hora : ' . $horaCita, 0, 1, 'L');
        $pdf->MultiCell(70, 5, 'Servicio : ' . $servicio, 0, 'L');
        $pdf->SetFont('Arial', '', 9);
        $pdf->MultiCell(70, 5, $decode('Médico : ') . $medico, 0, 'L');

        $pdf->Cell(70, 2, '---------------------------------------------------------', 0, 1, 'C');

        $pdf->SetFont('Arial', 'B', 9);
        $pdf->Cell(70, 5, $decode('N° Historia : ') . $historia, 0, 1, 'L');
        $pdf->MultiCell(70, 5, 'Paciente : ' . $paciente, 0, 'L');
        $pdf->Cell(70, 5, $decode('N° Cuenta : ') . $cuenta, 0, 1, 'L');
        $pdf->SetFont('Arial', '', 9);
        $pdf->Cell(70, 5, $financiamiento, 0, 1, 'L');

        $pdf->Cell(40, 5, 'Interconsulta : Si ( )', 0, 0, 'L');
        $pdf->Cell(30, 5, 'No ( )', 0, 1, 'L');

        $pdf->Cell(70, 2, '---------------------------------------------------------', 0, 1, 'C');

        $pdf->SetFont('Arial', '', 8);
        $pdf->Cell(70, 4, 'Fec : ' . $fechaActual . '   ' . $horaActual, 0, 1, 'L');
        $pdf->Cell(70, 4, $decode('Usuario : Página Web'), 0, 1, 'L');

        $pdf->Ln(3);
        $pdf->SetFont('Arial', 'B', 8);
        $pdf->MultiCell(70, 4, $decode('IMPORTANTE: Debe presentarse con 30 minutos de anticipación pertinente al consultorio asignado para su atención.'), 0, 'L');

        $pdf->Ln(3);
        $pdf->SetFont('Arial', 'B', 9);
        $pdf->Cell(70, 5, 'Conserve su ticket', 0, 1, 'C');
        $pdf->SetFont('Arial', '', 7);
        $pdf->Cell(70, 4, $decode('Fecha y Hora de Impresión : ') . $fechaActual . ' ' . $horaActual, 0, 1, 'C');

        $pdf->Output('I', 'Ticket_' . $cuenta . '.pdf');
    }
}
