<?php

require_once __DIR__ . '/../Models/ControlInternoModel.php';

class ControlInternoController
{
    private $model;

    public function __construct()
    {
        $this->model = new ControlInternoModel();
    }

    public function index()
    {
        $estadisticas = $this->model->getEstadisticas();
        $anios = $this->model->getAnios();
        require_once __DIR__ . '/../Views/controlinterno.php';
    }

    public function buscar()
    {
        header('Content-Type: application/json');
        
        $texto = $_GET['texto'] ?? '';
        $anio = $_GET['anio'] ?? '';
        $mes = $_GET['mes'] ?? '';
        $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        
        $offset = ($page - 1) * $limit;
        
        try {
            $resultados = $this->model->buscar($texto, $anio, $mes, $limit, $offset);
            $total = $this->model->contar($texto, $anio, $mes);
            
            echo json_encode([
                'status' => 'success',
                'data' => $resultados,
                'total' => $total,
                'page' => $page,
                'limit' => $limit
            ]);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
        }
    }
}
