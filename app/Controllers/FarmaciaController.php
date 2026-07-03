<?php

require_once __DIR__ . '/../Models/FarmaciaModel.php';

class FarmaciaController {
    private $farmaciaModel;

    public function __construct() {
        $this->farmaciaModel = new FarmaciaModel();
    }

    public function index() {
        require __DIR__ . '/../Views/farmacia.php';
    }

    public function buscar() {
        header('Content-Type: application/json');

        $query = isset($_GET['query']) ? trim($_GET['query']) : '';
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 20;

        if ($page < 1) $page = 1;
        if ($limit < 1 || $limit > 100) $limit = 20;

        $resultados = $this->farmaciaModel->buscarMedicamentos($query, $page, $limit);

        echo json_encode($resultados);
        exit;
    }
}
