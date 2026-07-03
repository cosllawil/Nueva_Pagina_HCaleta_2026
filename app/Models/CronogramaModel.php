<?php

require_once __DIR__ . '/../Core/Database.php';

class CronogramaModel
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function getActivo()
    {
        if (!$this->db) {
            return null;
        }

        try {
            $stmt = $this->db->query("SELECT imagen_nombre FROM cronograma ORDER BY id DESC LIMIT 1");
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error fetch cronograma: " . $e->getMessage());
            return null;
        }
    }
}
