<?php

require_once __DIR__ . '/../Models/ResolucionesModel.php';

class ResolucionesController
{
    private $model;

    public function __construct()
    {
        $this->model = new ResolucionesModel();
    }

    public function index()
    {
        $anios = $this->model->getAnios();
        
        // Render the view
        require_once '../app/Views/resoluciones.php';
    }

    public function buscar()
    {
        header('Content-Type: application/json');
        
        $tipodocumento = $_GET['tipo'] ?? 'Resolución';
        $anio = $_GET['anio'] ?? '';
        $mes = $_GET['mes'] ?? '';
        $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        
        $offset = ($page - 1) * $limit;
        
        try {
            $resultados = $this->model->buscar($tipodocumento, $anio, $mes, $limit, $offset);
            $total = $this->model->contar($tipodocumento, $anio, $mes);
            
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
