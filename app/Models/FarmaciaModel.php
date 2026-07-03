<?php

class FarmaciaModel {
    private $pdo;

    public function __construct() {
        require_once __DIR__ . '/../Core/Env.php';
        Env::load(__DIR__ . '/../../.env');

        $host = getenv('SQLSRV_HOST');
        $user = getenv('SQLSRV_USER');
        $pass = getenv('SQLSRV_PASS');
        $db   = getenv('SQLSRV_NAME');
        $encrypt = getenv('SQLSRV_ENCRYPT') === '1' ? 'true' : 'false';
        $trust = getenv('SQLSRV_TRUST_CERT') === '1' ? 'true' : 'false';

        try {
            $dsn = "sqlsrv:Server=$host;Database=$db;TrustServerCertificate=$trust;Encrypt=$encrypt";
            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
            ];
            $this->pdo = new PDO($dsn, $user, $pass, $options);
        } catch (PDOException $e) {
            header('Content-Type: application/json');
            echo json_encode(['status' => 'error', 'message' => "Error de conexión SQL Server: " . $e->getMessage()]);
            exit;
        }
    }

    public function buscarMedicamentos($query, $page = 1, $limit = 20) {
        $offset = ($page - 1) * $limit;
        
        $sql = "
            SELECT
                s.IdProducto,
                s.Codigo,
                f.Nombre as nombre,
                ISNULL(f.NombreComercial, '') AS NombreComercial,
                ISNULL(f.Concentracion, '') AS concentracion,
                ISNULL(f.FormaFarmaceutica, '') AS FormaFarmaceutica,
                ISNULL(f.Presentacion, '') AS presentacion,
            
                CASE
                    WHEN s.Stock <= 0 THEN 'AGOTADO'
                    WHEN s.Stock <= 20 THEN 'POCAS_UNIDADES'
                    ELSE 'DISPONIBLE'
                END AS stock_status,
            
                s.Stock as stock,
                s.FechaVencimiento,
            
                DATEDIFF(DAY, GETDATE(), s.FechaVencimiento) AS DiasParaVencer,
            
                CASE
                    WHEN s.FechaVencimiento < CAST(GETDATE() AS DATE) THEN 'VENCIDO'
                    WHEN s.FechaVencimiento <= DATEADD(MONTH, 3, CAST(GETDATE() AS DATE)) THEN 'PROXIMO_A_VENCER'
                    ELSE 'VIGENTE'
                END AS EstadoVencimiento,
            
                GETDATE() AS FechaActualizacion
            FROM Vista_Stock s
            INNER JOIN FactCatalogoBienesInsumos f
                ON s.IdProducto = f.IdProducto
            WHERE s.Stock > 0
        ";

        $params = [];
        if (!empty($query)) {
            // Reemplazar espacios por % para que coincida ignorando dobles espacios del DB
            $searchPattern = "%" . str_replace(' ', '%', trim($query)) . "%";
            
            $sql .= " AND (f.Nombre LIKE :query1 OR ISNULL(f.Concentracion, '') LIKE :query2)";
            $params[':query1'] = $searchPattern;
            $params[':query2'] = $searchPattern;
        }

        // SQL Server Pagination requires ORDER BY
        $sql .= " ORDER BY f.Nombre ASC OFFSET :offset ROWS FETCH NEXT :limit ROWS ONLY";

        try {
            $stmt = $this->pdo->prepare($sql);
            if (!empty($query)) {
                $stmt->bindValue(':query1', $params[':query1'], PDO::PARAM_STR);
                $stmt->bindValue(':query2', $params[':query2'], PDO::PARAM_STR);
            }
            $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
            $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
            $stmt->execute();
            $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

            // Clean up trailing spaces from SQL Server CHAR padding
            foreach ($data as &$row) {
                foreach ($row as $key => $val) {
                    if (is_string($val)) {
                        $row[$key] = trim($val);
                    }
                }
            }
            unset($row);

            // Get total for pagination
            $countSql = "
                SELECT COUNT(*) 
                FROM Vista_Stock s
                INNER JOIN FactCatalogoBienesInsumos f ON s.IdProducto = f.IdProducto
                WHERE s.Stock > 0
            ";
            if (!empty($query)) {
                $countSql .= " AND (f.Nombre LIKE :count_query1 OR ISNULL(f.Concentracion, '') LIKE :count_query2)";
            }
            
            $countStmt = $this->pdo->prepare($countSql);
            if (!empty($query)) {
                $countStmt->bindValue(':count_query1', $searchPattern, PDO::PARAM_STR);
                $countStmt->bindValue(':count_query2', $searchPattern, PDO::PARAM_STR);
            }
            $countStmt->execute();
            $total = $countStmt->fetchColumn();

            return [
                'status' => 'success',
                'data' => $data,
                'total' => (int)$total,
                'page' => (int)$page,
                'limit' => (int)$limit
            ];

        } catch (PDOException $e) {
            return [
                'status' => 'error',
                'message' => $e->getMessage()
            ];
        }
    }
}
