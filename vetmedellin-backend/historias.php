<?php
require_once 'conexion.php';

$metodo = $_SERVER['REQUEST_METHOD'];

switch ($metodo) {
    case 'GET':
        $sql = "SELECT h.*, m.nombre as nombre_mascota, med.nombre as nombre_medico 
                FROM historias_clinicas h 
                LEFT JOIN mascotas m ON h.mascota_id = m.id
                LEFT JOIN medicos med ON h.medico_id = med.id";
        $stmt = $conexion->query($sql);
        echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
        break;

    case 'POST':
        $data = json_decode(file_get_contents("php://input"), true);
        if (!empty($data['mascota_id']) && !empty($data['diagnostico'])) {
            $stmt = $conexion->prepare("INSERT INTO historias_clinicas (mascota_id, medico_id, cita_id, fecha, diagnostico, tratamiento, observaciones) VALUES (:mascota_id, :medico_id, :cita_id, NOW(), :diagnostico, :tratamiento, :observaciones)");
            $stmt->execute([
                'mascota_id' => $data['mascota_id'],
                'medico_id' => $data['medico_id'] ?? null,
                'cita_id' => $data['cita_id'] ?? null,
                'diagnostico' => $data['diagnostico'],
                'tratamiento' => $data['tratamiento'] ?? null,
                'observaciones' => $data['observaciones'] ?? null
            ]);
            echo json_encode(["status" => "success", "message" => "Historial clínico añadido"]);
        } else {
            echo json_encode(["status" => "error", "message" => "Campos vacíos"]);
        }
        break;
}
?>