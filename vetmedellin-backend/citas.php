<?php
require_once 'conexion.php';

$tabla = 'citas';
$metodo = $_SERVER['REQUEST_METHOD'];

switch ($metodo) {
    case 'GET':
        try {
            if (isset($_GET['id'])) {
                // Obtener una sola cita por ID incluyendo los nombres relacionados
                $sql = "SELECT c.*, 
                               m.nombre AS mascota_nombre, 
                               med.nombre AS medico_nombre, 
                               med.apellido AS medico_apellido,
                               CONCAT(d.nombre, ' ', d.apellido) AS dueno_nombre
                        FROM citas c
                        LEFT JOIN mascotas m ON c.mascota_id = m.id
                        LEFT JOIN medicos med ON c.medico_id = med.id
                        LEFT JOIN duenos d ON m.dueno_id = d.id
                        WHERE c.id = :id";
                
                $stmt = $conexion->prepare($sql);
                $stmt->execute(['id' => $_GET['id']]);
                echo json_encode($stmt->fetch(PDO::FETCH_ASSOC));
            } else {
                // Obtener todas las citas ordenadas con sus JOINs correspondientes
                $sql = "SELECT c.*, 
                               m.nombre AS mascota_nombre, 
                               med.nombre AS medico_nombre, 
                               med.apellido AS medico_apellido,
                               CONCAT(d.nombre, ' ', d.apellido) AS dueno_nombre
                        FROM citas c
                        LEFT JOIN mascotas m ON c.mascota_id = m.id
                        LEFT JOIN medicos med ON c.medico_id = med.id
                        LEFT JOIN duenos d ON m.dueno_id = d.id
                        ORDER BY c.id DESC";
                
                $stmt = $conexion->query($sql);
                echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
            }
        } catch (PDOException $e) {
            http_response_code(500);
            echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
        }
        break;

    case 'POST':
        $data = json_decode(file_get_contents("php://input"), true);
        if ($data) {
            unset($data['id']);
            // Limpieza preventiva por si el frontend envía campos calculados
            unset($data['mascota_nombre']);
            unset($data['dueno_nombre']);
            unset($data['medico_nombre']);
            unset($data['medico_apellido']);

            $columns = implode(', ', array_keys($data));
            $placeholders = ':' . implode(', :', array_keys($data));
            
            try {
                $stmt = $conexion->prepare("INSERT INTO $tabla ($columns) VALUES ($placeholders)");
                $stmt->execute($data);
                echo json_encode(['status' => 'success', 'message' => 'Registro creado', 'id' => $conexion->lastInsertId()]);
            } catch (PDOException $e) {
                http_response_code(400);
                echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
            }
        } else {
            http_response_code(400);
            echo json_encode(['status' => 'error', 'message' => 'Datos no proporcionados']);
        }
        break;

    case 'PUT':
        if (isset($_GET['id'])) {
            $id = $_GET['id'];
            $data = json_decode(file_get_contents("php://input"), true);
            
            if (!$data) {
                http_response_code(400);
                echo json_encode(['status' => 'error', 'message' => 'Datos no proporcionados para actualizar']);
                break;
            }
            
            unset($data['id']);
            // SUPER CRÍTICO: Quita los campos calculados para que no fallen en el UPDATE de la BD
            unset($data['mascota_nombre']);
            unset($data['dueno_nombre']);
            unset($data['medico_nombre']);
            unset($data['medico_apellido']);

            $setParts = [];
            foreach (array_keys($data) as $key) {
                $setParts[] = "$key = :$key";
            }
            $setSql = implode(', ', $setParts);
            
            try {
                $stmt = $conexion->prepare("UPDATE $tabla SET $setSql WHERE id = :id");
                $data['id'] = $id;
                $stmt->execute($data);
                echo json_encode(['status' => 'success', 'message' => 'Registro actualizado']);
            } catch (PDOException $e) {
                http_response_code(400);
                echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
            }
        } else {
            http_response_code(400);
            echo json_encode(['status' => 'error', 'message' => 'ID requerido para actualizar']);
        }
        break;

    case 'DELETE':
        if (isset($_GET['id'])) {
            try {
                $stmt = $conexion->prepare("DELETE FROM $tabla WHERE id = :id");
                $stmt->execute(['id' => $_GET['id']]);
                echo json_encode(['status' => 'success', 'message' => 'Registro eliminado']);
            } catch (PDOException $e) {
                http_response_code(400);
                echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
            }
        } else {
            http_response_code(400);
            echo json_encode(['status' => 'error', 'message' => 'ID no proporcionado']);
        }
        break;
    
    default:
        http_response_code(405);
        echo json_encode(['status' => 'error', 'message' => 'Método no permitido']);
        break;
}
?>