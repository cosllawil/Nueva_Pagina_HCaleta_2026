<?php
require_once __DIR__ . '/../Core/Database.php';

class SliderModel
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function getSlides()
    {
        if (!$this->db) return [];
        try {
            $stmt = $this->db->prepare("SELECT imagen_nombre, titulo, descripcion FROM slider_imagenes ORDER BY orden ASC");
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error fetch slider: " . $e->getMessage());
            return [];
        }
    }
}
