<?php
require_once __DIR__ . '/../Core/Database.php';

class ServiciosModel
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function getAllImages()
    {
        if (!$this->db) return [];
        try {
            $stmt = $this->db->prepare("SELECT clave_servicio, imagen_nombre FROM servicios_imagenes");
            $stmt->execute();
            $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

            $formatted = [];
            foreach ($result as $row) {
                $formatted[$row['clave_servicio']] = $row['imagen_nombre'];
            }
            return $formatted;
        } catch (PDOException $e) {
            error_log("Error fetch servicios: " . $e->getMessage());
            return [];
        }
    }
}
