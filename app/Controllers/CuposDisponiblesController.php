<?php
require_once '../app/Core/Database.php';

class CuposDisponiblesController
{
    public function index()
    {
        $especialidades = [];
        $turnos = [];
        try {
            // Leer credenciales de .env para SQL Server (SIGH)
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

            if ($conn !== false) {
                // Ejecutamos el select para Especialidades
                $sqlEsp = "SELECT DISTINCT S.IdServicio, S.Nombre 
                           FROM Citas AS C
                           INNER JOIN ProgramacionMedica AS PM ON PM.IdProgramacion = C.IdProgramacion
                           INNER JOIN Servicios AS S ON PM.IdServicio = S.IdServicio
                           WHERE YEAR(C.Fecha) = YEAR(GETDATE())
                             AND MONTH(C.Fecha) = MONTH(GETDATE())
                             AND S.IdTipoServicio = 1
                           ORDER BY S.Nombre ASC";
                $stmtEsp = sqlsrv_query($conn, $sqlEsp);

                if ($stmtEsp !== false) {
                    while ($row = sqlsrv_fetch_array($stmtEsp, SQLSRV_FETCH_ASSOC)) {
                        $especialidades[] = $row;
                    }
                    sqlsrv_free_stmt($stmtEsp);
                } else {
                    error_log("Error en query Servicios: " . print_r(sqlsrv_errors(), true));
                }

                // Ejecutamos el select para Turnos
                $sqlTur = "SELECT Descripcion FROM Turnos ORDER BY Descripcion ASC";
                $stmtTur = sqlsrv_query($conn, $sqlTur);

                if ($stmtTur !== false) {
                    while ($row = sqlsrv_fetch_array($stmtTur, SQLSRV_FETCH_ASSOC)) {
                        $turnos[] = $row;
                    }
                    sqlsrv_free_stmt($stmtTur);
                } else {
                    error_log("Error en query Turnos: " . print_r(sqlsrv_errors(), true));
                }

                sqlsrv_close($conn);
            } else {
                error_log("Error conectando a SIGH: " . print_r(sqlsrv_errors(), true));
            }
        } catch (Exception $e) {
            error_log("Excepcion al obtener datos de SIGH: " . $e->getMessage());
        }

        require_once '../app/Views/cuposdisponibles.php';
    }

    public function buscar()
    {
        header('Content-Type: application/json; charset=utf-8');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Método no permitido.']);
            return;
        }

        $fecha = trim($_POST['fecha_cupo'] ?? '');
        $especialidad = trim($_POST['especialidad'] ?? '');
        $turno = trim($_POST['turno'] ?? '');

        if (empty($fecha)) {
            echo json_encode(['success' => false, 'message' => 'La fecha es obligatoria.']);
            return;
        }

        // Conexión a la base de datos SIGH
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
            echo json_encode(['success' => false, 'message' => 'Error de conexión a la base de datos SIGH.', 'errors' => sqlsrv_errors()]);
            return;
        }

        // Construir la consulta base
        $sql = "SELECT c.IdProgramacion,
                       c.Fecha as fecha,
                       e.ApellidoPaterno+' '+ e.ApellidoMaterno+' '+e.Nombres as nombre,
                       s.nombre as servicio,
                       t.Descripcion as turno, 
                       COUNT(c.IdPaciente) as totalCuposocupados,
                       DATEDIFF(minute, PM.HoraInicio, PM.HoraFin)/pm.TiempoPromedioAtencion as totalCuposProgra,
                       ((DATEDIFF(minute, PM.HoraInicio, PM.HoraFin)/pm.TiempoPromedioAtencion)-COUNT(c.IdPaciente)) as diferencia
                FROM citas as c 
                INNER JOIN ProgramacionMedica as pm on pm.IdProgramacion=c.IdProgramacion 
                JOIN Servicios as s on pm.IdServicio=s.IdServicio 
                INNER JOIN Medicos as m on m.IdMedico=c.IdMedico
                INNER JOIN Empleados as e on e.IdEmpleado=m.IdEmpleado 
                INNER JOIN Turnos as t on t.IdTurno=pm.IdTurno
                WHERE c.Fecha = ? AND s.IdTipoServicio=1 ";

        $params = [$fecha];

        // Filtro dinámico Especialidad
        if (!empty($especialidad) && $especialidad !== 'TODAS') {
            $sql .= " AND s.Nombre = ? ";
            $params[] = $especialidad;
        }

        // Filtro dinámico Turno
        if (!empty($turno)) {
            $sql .= " AND t.Descripcion = ? ";
            $params[] = $turno;
        }

        // Agrupación
        $sql .= " GROUP BY c.IdProgramacion, c.Fecha, e.ApellidoPaterno, e.ApellidoMaterno, e.Nombres, s.Nombre, t.Descripcion, PM.HoraInicio, PM.HoraFin, pm.TiempoPromedioAtencion
                  ORDER BY t.Descripcion ASC, s.Nombre ASC";

        $stmt = sqlsrv_query($conn, $sql, $params);

        if ($stmt === false) {
            echo json_encode(['success' => false, 'message' => 'Error ejecutando la consulta.', 'errors' => sqlsrv_errors()]);
            return;
        }

        $resultados = [];
        while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
            // Limpiar datos
            $medico = preg_replace('/\s+/', ' ', trim($row['nombre']));
            $servicio = trim($row['servicio']);
            $turnoDesc = strtoupper(trim($row['turno']));
            $cupos = intval($row['diferencia']);
            
            // Si la diferencia es negativa, mostrar 0
            if ($cupos < 0) {
                $cupos = 0;
            }

            // Solo enviar a la vista los médicos que tengan más de 0 cupos disponibles
            if ($cupos > 0) {
                $resultados[] = [
                    'servicio' => $servicio,
                    'medico' => $medico,
                    'turno' => $turnoDesc,
                    'cupos_libres' => $cupos
                ];
            }
        }

        sqlsrv_free_stmt($stmt);
        sqlsrv_close($conn);

        echo json_encode(['success' => true, 'data' => $resultados]);
    }
}
