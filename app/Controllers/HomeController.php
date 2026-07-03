<?php

class HomeController
{
    public function index()
    {
        $medicosProgramados = [];
        $imagenesServicios = [];
        try {
            // Obtener las imágenes de MySQL usando el modelo
            require_once '../app/Models/ServiciosModel.php';
            $serviciosModel = new ServiciosModel();
            $imagenesServicios = $serviciosModel->getAllImages();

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

            $primerDiaMes = date('Y-m-01');
            $ultimoDiaMes = date('Y-m-t');

            if ($conn !== false) {
                $sql = "WITH CTE AS (
                            SELECT c.IdProgramacion, c.Fecha as fecha, e.ApellidoPaterno, e.ApellidoMaterno, e.Nombres, s.nombre as servicio, s.IdServicio, t.Descripcion as turno, 
                            pm.TiempoPromedioAtencion as Tiempo,
                            ROW_NUMBER() OVER(PARTITION BY s.nombre ORDER BY c.Fecha DESC) as rn,
                            SUM(CASE WHEN c.Fecha >= '$primerDiaMes' THEN 1 ELSE 0 END) OVER(PARTITION BY s.nombre) as turnos_mes
                            FROM citas as c 
                            INNER JOIN ProgramacionMedica as pm on pm.IdProgramacion=c.IdProgramacion 
                            JOIN Servicios as s on pm.IdServicio=s.IdServicio 
                            INNER JOIN Medicos as m on m.IdMedico=c.IdMedico
                            INNER JOIN Empleados as e on e.IdEmpleado=m.IdEmpleado 
                            INNER JOIN Turnos as t on t.IdTurno=pm.IdTurno
                            WHERE c.Fecha BETWEEN '$primerDiaMes' AND '$ultimoDiaMes' AND s.IdTipoServicio=1 
                            GROUP BY c.IdProgramacion, c.Fecha, e.ApellidoPaterno, e.ApellidoMaterno, e.Nombres, s.Nombre, s.IdServicio, t.Descripcion, PM.HoraInicio, PM.HoraFin, pm.TiempoPromedioAtencion
                        )
                        SELECT * FROM CTE WHERE rn = 1 ORDER BY servicio ASC";
                
                $stmt = sqlsrv_query($conn, $sql);

                if ($stmt !== false) {
                    while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
                        $medicosProgramados[] = $row;
                    }
                    sqlsrv_free_stmt($stmt);
                }

                // ==========================================
                // Consulta para las tarjetas del Dashboard
                // ==========================================
                $dashboardStats = [
                    'MedicosProgramados' => 0,
                    'EspecialidadesActivas' => 0,
                    'CitasProgramadas' => 0,
                    'CuposDisponibles' => 0
                ];

                $inicioMes = date('Y-m-01');
                $finMes = date('Y-m-t');

                $sqlStats = "
                DECLARE @FechaInicio DATE = '$inicioMes';
                DECLARE @FechaFin DATE = '$finMes';
                DECLARE @FechaInicioAyer DATE = DATEADD(month, -1, @FechaInicio);
                DECLARE @FechaFinAyer DATE = DATEADD(day, -1, @FechaInicio); -- Hasta el último día del mes pasado

                SELECT
                    -- Médicos programados
                    (
                        SELECT COUNT(DISTINCT PM.IdMedico)
                        FROM ProgramacionMedica PM
                        INNER JOIN Servicios S
                            ON PM.IdServicio = S.IdServicio
                        WHERE CONVERT(DATE, PM.Fecha) BETWEEN @FechaInicio AND @FechaFin
                          AND S.IdTipoServicio = 1
                    ) AS MedicosProgramados,

                    -- Especialidades activas
                    (
                        SELECT COUNT(DISTINCT PM.IdEspecialidad)
                        FROM ProgramacionMedica PM
                        INNER JOIN Servicios S
                            ON PM.IdServicio = S.IdServicio
                        WHERE CONVERT(DATE, PM.Fecha) BETWEEN @FechaInicio AND @FechaFin
                          AND S.IdTipoServicio = 1
                    ) AS EspecialidadesActivas,

                    -- Citas programadas
                    (
                        SELECT COUNT(*)
                        FROM Citas C
                        INNER JOIN ProgramacionMedica PM
                            ON C.IdProgramacion = PM.IdProgramacion
                        INNER JOIN Servicios S
                            ON PM.IdServicio = S.IdServicio
                        WHERE CONVERT(DATE, C.Fecha) BETWEEN @FechaInicio AND @FechaFin
                          AND S.IdTipoServicio = 1
                    ) AS CitasProgramadas,

                    -- Cupos disponibles
                    (
                        SELECT ISNULL(SUM(CuposLibres), 0)
                        FROM
                        (
                            SELECT
                                (
                                    DATEDIFF(MINUTE, PM.HoraInicio, PM.HoraFin)
                                    / NULLIF(PM.TiempoPromedioAtencion, 0)
                                )
                                - COUNT(C.IdPaciente) AS CuposLibres
                            FROM ProgramacionMedica PM
                            INNER JOIN Servicios S
                                ON PM.IdServicio = S.IdServicio
                            LEFT JOIN Citas C
                                ON PM.IdProgramacion = C.IdProgramacion
                               AND CONVERT(DATE, C.Fecha) BETWEEN @FechaInicio AND @FechaFin
                            WHERE CONVERT(DATE, PM.Fecha) BETWEEN @FechaInicio AND @FechaFin
                              AND S.IdTipoServicio = 1
                            GROUP BY
                                PM.IdProgramacion,
                                PM.HoraInicio,
                                PM.HoraFin,
                                PM.TiempoPromedioAtencion
                        ) X
                    ) AS CuposDisponibles,

                    -- Médicos programados AYER
                    (
                        SELECT COUNT(DISTINCT PM.IdMedico)
                        FROM ProgramacionMedica PM
                        INNER JOIN Servicios S
                            ON PM.IdServicio = S.IdServicio
                        WHERE CONVERT(DATE, PM.Fecha) BETWEEN @FechaInicioAyer AND @FechaFinAyer
                          AND S.IdTipoServicio = 1
                    ) AS MedicosAyer,

                    -- Especialidades activas AYER
                    (
                        SELECT COUNT(DISTINCT PM.IdEspecialidad)
                        FROM ProgramacionMedica PM
                        INNER JOIN Servicios S
                            ON PM.IdServicio = S.IdServicio
                        WHERE CONVERT(DATE, PM.Fecha) BETWEEN @FechaInicioAyer AND @FechaFinAyer
                          AND S.IdTipoServicio = 1
                    ) AS EspecialidadesAyer,

                    -- Citas programadas AYER
                    (
                        SELECT COUNT(*)
                        FROM Citas C
                        INNER JOIN ProgramacionMedica PM
                            ON C.IdProgramacion = PM.IdProgramacion
                        INNER JOIN Servicios S
                            ON PM.IdServicio = S.IdServicio
                        WHERE CONVERT(DATE, C.Fecha) BETWEEN @FechaInicioAyer AND @FechaFinAyer
                          AND S.IdTipoServicio = 1
                    ) AS CitasAyer,

                    -- Cupos disponibles AYER
                    (
                        SELECT ISNULL(SUM(CuposLibres), 0)
                        FROM
                        (
                            SELECT
                                (
                                    DATEDIFF(MINUTE, PM.HoraInicio, PM.HoraFin)
                                    / NULLIF(PM.TiempoPromedioAtencion, 0)
                                )
                                - COUNT(C.IdPaciente) AS CuposLibres
                            FROM ProgramacionMedica PM
                            INNER JOIN Servicios S
                                ON PM.IdServicio = S.IdServicio
                            LEFT JOIN Citas C
                                ON PM.IdProgramacion = C.IdProgramacion
                               AND CONVERT(DATE, C.Fecha) BETWEEN @FechaInicioAyer AND @FechaFinAyer
                            WHERE CONVERT(DATE, PM.Fecha) BETWEEN @FechaInicioAyer AND @FechaFinAyer
                              AND S.IdTipoServicio = 1
                            GROUP BY
                                PM.IdProgramacion,
                                PM.HoraInicio,
                                PM.HoraFin,
                                PM.TiempoPromedioAtencion
                        ) Y
                    ) AS CuposAyer;
                ";
                
                $stmtStats = sqlsrv_query($conn, $sqlStats);
                if ($stmtStats !== false) {
                    $resultStats = sqlsrv_fetch_array($stmtStats, SQLSRV_FETCH_ASSOC);
                    if ($resultStats) {
                        $dashboardStats = $resultStats;
                        
                        // Calculate percentage differences
                        $calcDiff = function($today, $yesterday) {
                            if ($yesterday == 0) {
                                return $today > 0 ? 100 : 0;
                            }
                            return round((($today - $yesterday) / $yesterday) * 100);
                        };

                        $dashboardStats['DiffMedicos'] = $calcDiff($dashboardStats['MedicosProgramados'], $dashboardStats['MedicosAyer']);
                        $dashboardStats['DiffEspecialidades'] = $calcDiff($dashboardStats['EspecialidadesActivas'], $dashboardStats['EspecialidadesAyer']);
                        $dashboardStats['DiffCitas'] = $calcDiff($dashboardStats['CitasProgramadas'], $dashboardStats['CitasAyer']);
                        $dashboardStats['DiffCupos'] = $calcDiff($dashboardStats['CuposDisponibles'], $dashboardStats['CuposAyer']);
                    }
                    sqlsrv_free_stmt($stmtStats);
                } else {
                    error_log('Error SQL stats: ' . print_r(sqlsrv_errors(), true));
                }

                sqlsrv_close($conn);
            }
        } catch (Exception $e) {
            error_log("Excepcion al obtener medicos programados: " . $e->getMessage());
        }

        require_once '../app/Views/home.php';
    }
}
