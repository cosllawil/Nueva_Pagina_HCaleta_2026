<?php
require_once __DIR__ . '/../Core/Database.php';

class LoginModel
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function getBackground()
    {
        if (!$this->db) return 'login-bg.png';
        try {
            $stmt = $this->db->prepare("SELECT imagen_nombre FROM login_imagenes LIMIT 1");
            $stmt->execute();
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return $result ? $result['imagen_nombre'] : 'login-bg.png';
        } catch (PDOException $e) {
            error_log("Error fetch login bg: " . $e->getMessage());
            return 'login-bg.png';
        }
    }
}
