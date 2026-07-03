<?php

require_once __DIR__ . '/../Core/Database.php';

class ControlInternoModel
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function buscar($texto = '', $anio = '', $mes = '', $limit = 10, $offset = 0)
    {
        $query = "SELECT * FROM controlinterno WHERE estado = 1";
        $params = [];

        if (!empty($texto)) {
            $query .= " AND descripcion LIKE ?";
            $params[] = '%' . $texto . '%';
        }

        if (!empty($anio)) {
            $query .= " AND YEAR(fecha) = ?";
            $params[] = $anio;
        }

        if (!empty($mes)) {
            $query .= " AND MONTH(fecha) = ?";
            $params[] = $mes;
        }

        $query .= " ORDER BY fecha DESC LIMIT ? OFFSET ?";
        
        $stmt = $this->db->prepare($query);
        
        // Bind params manually due to LIMIT/OFFSET needing integers
        $paramIndex = 1;
        foreach ($params as $param) {
            $stmt->bindValue($paramIndex++, $param);
        }
        $stmt->bindValue($paramIndex++, (int)$limit, PDO::PARAM_INT);
        $stmt->bindValue($paramIndex, (int)$offset, PDO::PARAM_INT);
        
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function contar($texto = '', $anio = '', $mes = '')
    {
        $query = "SELECT COUNT(*) as total FROM controlinterno WHERE estado = 1";
        $params = [];

        if (!empty($texto)) {
            $query .= " AND descripcion LIKE ?";
            $params[] = '%' . $texto . '%';
        }

        if (!empty($anio)) {
            $query .= " AND YEAR(fecha) = ?";
            $params[] = $anio;
        }

        if (!empty($mes)) {
            $query .= " AND MONTH(fecha) = ?";
            $params[] = $mes;
        }

        $stmt = $this->db->prepare($query);
        $stmt->execute($params);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        
        return $row['total'];
    }

    public function getEstadisticas()
    {
        $anioActual = date('Y');
        
        $queryAnio = "SELECT COUNT(*) as total FROM controlinterno WHERE estado = 1 AND YEAR(fecha) = ?";
        $stmtAnio = $this->db->prepare($queryAnio);
        $stmtAnio->execute([$anioActual]);
        $totalAnio = $stmtAnio->fetch(PDO::FETCH_ASSOC)['total'];

        $queryTotal = "SELECT COUNT(*) as total FROM controlinterno WHERE estado = 1";
        $stmtTotal = $this->db->query($queryTotal);
        $totalAbsoluto = $stmtTotal->fetch(PDO::FETCH_ASSOC)['total'];

        return [
            'anio' => $anioActual,
            'total_anio' => $totalAnio,
            'total_absoluto' => $totalAbsoluto
        ];
    }

    public function getAnios()
    {
        $query = "SELECT Anio FROM Anios ORDER BY Anio DESC";
        $stmt = $this->db->query($query);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
