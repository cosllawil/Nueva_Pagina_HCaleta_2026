<?php

require_once __DIR__ . '/../Core/Database.php';

class ResolucionesModel
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function getAnios()
    {
        $query = "SELECT Anio FROM anios ORDER BY Anio DESC";
        $stmt = $this->db->query($query);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function buscar($tipodocumento, $anio = '', $mes = '', $limit = 10, $offset = 0)
    {
        $query = "SELECT * FROM resoluciones WHERE estado = 1 AND tipodocumento = ?";
        $params = [$tipodocumento];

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
        
        $paramIndex = 1;
        foreach ($params as $param) {
            $stmt->bindValue($paramIndex++, $param);
        }
        $stmt->bindValue($paramIndex++, (int)$limit, PDO::PARAM_INT);
        $stmt->bindValue($paramIndex, (int)$offset, PDO::PARAM_INT);
        
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function contar($tipodocumento, $anio = '', $mes = '')
    {
        $query = "SELECT COUNT(*) as total FROM resoluciones WHERE estado = 1 AND tipodocumento = ?";
        $params = [$tipodocumento];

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
}
