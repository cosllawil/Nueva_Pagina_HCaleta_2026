<?php

require_once __DIR__ . '/../Core/Database.php';

class LogoModel
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function getLogo($tipo)
    {
        if (!$this->db) {
            return null;
        }

        try {
            $stmt = $this->db->prepare("SELECT imagen_nombre FROM logos WHERE tipo = :tipo LIMIT 1");
            $stmt->bindParam(':tipo', $tipo);
            $stmt->execute();
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return $result ? $result['imagen_nombre'] : null;
        } catch (PDOException $e) {
            error_log("Error fetch logo: " . $e->getMessage());
            return null;
        }
    }
}
