<?php

class ProcedimientoModel
{
    private $pdo;

    public function __construct()
    {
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

    public function buscarProcedimientos($query, $page = 1, $limit = 20)
    {
        $offset = ($page - 1) * $limit;

        $sql = "
            SELECT 
                Codigo, 
                Procedimiento, 
                PrecioParticular
            FROM Vista_TarifarioProcedimientos
            WHERE PrecioParticular IS NOT NULL AND ISNUMERIC(PrecioParticular) = 1 AND CAST(PrecioParticular AS FLOAT) > 0
        ";

        $params = [];
        if (!empty($query)) {
            $searchPattern = "%" . str_replace(' ', '%', trim($query)) . "%";
            $sql .= " AND Procedimiento LIKE :query";
            $params[':query'] = $searchPattern;
        }

        // SQL Server Pagination requires ORDER BY
        $sql .= " ORDER BY Procedimiento ASC OFFSET :offset ROWS FETCH NEXT :limit ROWS ONLY";

        try {
            $stmt = $this->pdo->prepare($sql);
            if (!empty($query)) {
                $stmt->bindValue(':query', $params[':query'], PDO::PARAM_STR);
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
                FROM Vista_TarifarioProcedimientos
                WHERE PrecioParticular IS NOT NULL AND ISNUMERIC(PrecioParticular) = 1 AND CAST(PrecioParticular AS FLOAT) > 0
            ";
            if (!empty($query)) {
                $countSql .= " AND Procedimiento LIKE :count_query";
            }

            $countStmt = $this->pdo->prepare($countSql);
            if (!empty($query)) {
                $countStmt->bindValue(':count_query', $searchPattern, PDO::PARAM_STR);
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
