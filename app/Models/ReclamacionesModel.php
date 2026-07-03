<?php
require_once '../app/Core/Database.php';

class ReclamacionesModel
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function guardar($data)
    {
        if (!$this->db) {
            return ["success" => false, "message" => "Error de conexión a la base de datos."];
        }

        // Generate Correlative Code (e.g. HLC-2026-00001)
        $year = date('Y');
        $stmt = $this->db->query("SELECT COUNT(*) as count FROM reclamaciones WHERE YEAR(fecha_registro) = $year");
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        $count = $row['count'] + 1;
        $codigo = "HLC-$year-" . str_pad($count, 5, "0", STR_PAD_LEFT);

        $sql = "INSERT INTO reclamaciones (
            codigo, nombres, tipo_documento, numero_documento, domicilio, telefono, correo, 
            menor_edad, tutor_nombres, tutor_tipo_documento, tutor_numero_documento, tutor_correo, tutor_telefono, tutor_domicilio,
            area_servicio, fecha_inconveniente, personal_involucrado, tipo_disconformidad, detalle_hechos, pedido_solicitud, autoriza_correo
        ) VALUES (
            :codigo, :nombres, :tipo_documento, :numero_documento, :domicilio, :telefono, :correo,
            :menor_edad, :tutor_nombres, :tutor_tipo_documento, :tutor_numero_documento, :tutor_correo, :tutor_telefono, :tutor_domicilio,
            :area_servicio, :fecha_inconveniente, :personal_involucrado, :tipo_disconformidad, :detalle_hechos, :pedido_solicitud, :autoriza_correo
        )";

        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                ':codigo' => $codigo,
                ':nombres' => $data['nombres'],
                ':tipo_documento' => $data['tipo_documento'],
                ':numero_documento' => $data['numero_documento'],
                ':domicilio' => $data['domicilio'],
                ':telefono' => $data['telefono'],
                ':correo' => $data['correo'],
                ':menor_edad' => $data['menor_edad'],
                ':tutor_nombres' => $data['tutor_nombres'] ?? null,
                ':tutor_tipo_documento' => $data['tutor_tipo_documento'] ?? null,
                ':tutor_numero_documento' => $data['tutor_numero_documento'] ?? null,
                ':tutor_correo' => $data['tutor_correo'] ?? null,
                ':tutor_telefono' => $data['tutor_telefono'] ?? null,
                ':tutor_domicilio' => $data['tutor_domicilio'] ?? null,
                ':area_servicio' => $data['area_servicio'],
                ':fecha_inconveniente' => $data['fecha_inconveniente'],
                ':personal_involucrado' => $data['personal_involucrado'] ?? null,
                ':tipo_disconformidad' => $data['tipo_disconformidad'],
                ':detalle_hechos' => $data['detalle_hechos'],
                ':pedido_solicitud' => $data['pedido_solicitud'],
                ':autoriza_correo' => $data['autoriza_correo']
            ]);

            return [
                "success" => true,
                "codigo" => $codigo,
                "fecha" => date('d/m/Y H:i:s'),
                "tipo" => $data['tipo_disconformidad'],
                "nombres" => $data['nombres'],
                "numero_documento" => $data['numero_documento'],
                "correo" => $data['correo']
            ];
        } catch (PDOException $e) {
            return ["success" => false, "message" => "Error al guardar: " . $e->getMessage()];
        }
    }

    public function consultar($codigo, $documento)
    {
        if (!$this->db) {
            return ["success" => false, "message" => "Error de conexión a la base de datos."];
        }

        $stmt = $this->db->prepare("SELECT * FROM reclamaciones WHERE codigo = :codigo AND numero_documento = :documento");
        $stmt->execute([':codigo' => $codigo, ':documento' => $documento]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($result) {
            return [
                "success" => true,
                "data" => [
                    "codigo" => $result['codigo'],
                    "fecha_registro" => date('d/m/Y H:i:s', strtotime($result['fecha_registro'])),
                    "fecha_revision" => $result['fecha_revision'] ? date('d/m/Y H:i:s', strtotime($result['fecha_revision'])) : null,
                    "fecha_evaluacion" => $result['fecha_evaluacion'] ? date('d/m/Y H:i:s', strtotime($result['fecha_evaluacion'])) : null,
                    "fecha_resolucion" => $result['fecha_resolucion'] ? date('d/m/Y H:i:s', strtotime($result['fecha_resolucion'])) : null,
                    "respuesta_resolucion" => $result['respuesta_resolucion'],
                    "ruta_pdf_resolucion" => $result['ruta_pdf_resolucion'],
                    "tipo_disconformidad" => $result['tipo_disconformidad'],
                    "area_servicio" => $result['area_servicio'],
                    "detalle_hechos" => $result['detalle_hechos'],
                    "pedido_solicitud" => $result['pedido_solicitud'],
                    "estado" => isset($result['estado']) ? $result['estado'] : "REGISTRADA",
                    "nombres" => $result['nombres']
                ]
            ];
        } else {
            return ["success" => false, "message" => "No se encontró ninguna reclamación con esos datos."];
        }
    }
}
