<?php

require_once __DIR__ . '/../Models/ProcedimientoModel.php';

class ProcedimientoController {
    private $procedimientoModel;

    public function __construct() {
        $this->procedimientoModel = new ProcedimientoModel();
    }

    public function index() {
        require __DIR__ . '/../Views/procedimiento.php';
    }

    public function buscar() {
        header('Content-Type: application/json');

        $query = isset($_GET['query']) ? trim($_GET['query']) : '';
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 20;

        if ($page < 1) $page = 1;
        if ($limit < 1 || $limit > 100) $limit = 20;

        $resultados = $this->procedimientoModel->buscarProcedimientos($query, $page, $limit);

        echo json_encode($resultados);
        exit;
    }
}
