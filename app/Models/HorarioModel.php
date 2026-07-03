<?php
require_once __DIR__ . '/../Core/Database.php';

class HorarioModel
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function getActivo()
    {
        if (!$this->db) return null;
        
        try {
            $stmt = $this->db->prepare("SELECT imagen_nombre FROM horario_atencion ORDER BY id DESC LIMIT 1");
            $stmt->execute();
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return $result ? $result['imagen_nombre'] : null;
        } catch (PDOException $e) {
            error_log("Error al obtener horario de atención: " . $e->getMessage());
            return null;
        }
    }
}
