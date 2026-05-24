<?php
// 1. Headers obligatorios de CORS para que tu Frontend en Next.js se conecte sin bloqueos
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Content-Type: application/json; charset=UTF-8");

// Manejar las peticiones de verificación (Preflight OPTIONS) que hacen los navegadores
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

require_once 'conexion.php';

$tabla = 'facturas';
$metodo = $_SERVER['REQUEST_METHOD'];

switch ($metodo) {
    case 'GET':
        try {
            if (isset($_GET['id'])) {
                // Consulta con un JOIN para traer los datos de la factura junto al nombre del dueño
                $stmt = $conexion->prepare("SELECT f.*, d.nombre AS nombre_dueno 
                                            FROM $tabla f 
                                            INNER JOIN duenos d ON f.dueno_id = d.id 
                                            WHERE f.id = :id");
                $stmt->execute(['id' => $_GET['id']]);
                $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
                echo json_encode($resultado ? $resultado : []);
            } else {
                // Trae todas las facturas ordenadas uniendo la tabla dueños para saber el nombre
                $stmt = $conexion->query("SELECT f.*, d.nombre AS nombre_dueno 
                                          FROM $tabla f 
                                          INNER JOIN duenos d ON f.dueno_id = d.id 
                                          ORDER BY f.id DESC");
                echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
            }
        } catch (PDOException $e) {
            http_response_code(500);
            echo json_encode(['status' => 'error', 'message' => 'Error de Base de Datos: ' . $e->getMessage()]);
        }
        break;

    case 'POST':
        $data = json_decode(file_get_contents("php://input"), true);
        if ($data) {
            unset($data['id']);
            unset($data['nombre_dueno']); // Limpiamos campos relacionales antes de guardar
            
            $columns = implode(', ', array_keys($data));
            $placeholders = ':' . implode(', :', array_keys($data));
            
            try {
                $stmt = $conexion->prepare("INSERT INTO $tabla ($columns) VALUES ($placeholders)");
                $stmt->execute($data);
                echo json_encode(['status' => 'success', 'message' => 'Factura creada con éxito', 'id' => $conexion->lastInsertId()]);
            } catch (PDOException $e) {
                http_response_code(400);
                echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
            }
        } else {
            http_response_code(400);
            echo json_encode(['status' => 'error', 'message' => 'Datos no proporcionados o inválidos']);
        }
        break;

    case 'PUT':
        $data = json_decode(file_get_contents("php://input"), true);
        if (isset($data['id'])) {
            $id = $data['id'];
            unset($data['id']);
            unset($data['nombre_dueno']); // Evitar actualizar campos que pertenecen a otra tabla
            
            $setParts = [];
            foreach (array_keys($data) as $key) {
                $setParts[] = "$key = :$key";
            }
            $setSql = implode(', ', $setParts);
            
            try {
                $stmt = $conexion->prepare("UPDATE $tabla SET $setSql WHERE id = :id");
                $data['id'] = $id;
                $stmt->execute($data);
                echo json_encode(['status' => 'success', 'message' => 'Factura actualizada']);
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
                echo json_encode(['status' => 'success', 'message' => 'Factura eliminada']);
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
        echo json_encode(['status' => 'error', 'message' => 'Método no soportado']);
        break;
}