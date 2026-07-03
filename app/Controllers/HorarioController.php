<?php
require_once __DIR__ . '/../Models/HorarioModel.php';

class HorarioController
{
    public function getActivo()
    {
        header('Content-Type: application/json');

        $model = new HorarioModel();
        $imagen = $model->getActivo();

        if ($imagen) {
            echo json_encode([
                'success' => true,
                'imagen_url' => '/Nueva_Pagina_HCaleta_2026/public/assets/img/Horario_Atencion/' . $imagen
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'No hay horario de atención disponible.'
            ]);
        }
    }
}
