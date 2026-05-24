<?php
// Configuración de cabeceras para permitir que React (puerto 3000) se conecte sin bloqueos
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Content-Type: application/json; charset=UTF-8");

// Si es una petición de control (OPTIONS), respondemos OK y cortamos ejecución
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Datos de tu servidor local de XAMPP
$servidor = "localhost";
$usuario = "root";
$password = "";
$base_datos = "definitivo_pet_care"; // Tu nombre de base de datos exacto

try {
    // Conexión usando PDO (más seguro y profesional)
    $conexion = new PDO("mysql:host=$servidor;dbname=$base_datos;charset=utf8", $usuario, $password);
    
    // Configurar para que lance excepciones en caso de errores de SQL
    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
} catch (PDOException $error) {
    // Si falla la conexión, devuelve el error en formato JSON para saber qué pasó
    echo json_encode([
        "error" => "No se pudo conectar a la base de datos",
        "detalles" => $error->getMessage()
    ]);
    exit();
}
?>