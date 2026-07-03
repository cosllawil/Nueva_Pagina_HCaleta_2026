<?php

require_once '../app/Models/CronogramaModel.php';

class CronogramaController
{
    public function getActivo()
    {
        header('Content-Type: application/json');

        $model = new CronogramaModel();
        $cronograma = $model->getActivo();

        if ($cronograma && !empty($cronograma['imagen_nombre'])) {
            echo json_encode([
                'success' => true,
                'imagen' => $cronograma['imagen_nombre']
            ]);
        } else {
            // Fallback en caso no haya base de datos o esté vacío
            echo json_encode([
                'success' => false,
                'imagen' => 'default_cronograma.png',
                'message' => 'No se encontró un cronograma activo en la base de datos.'
            ]);
        }
    }
}
