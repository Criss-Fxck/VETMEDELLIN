<?php
require_once 'conexion.php';

try {
    // Crear tabla usuarios si no existe
    $sql = "CREATE TABLE IF NOT EXISTS usuarios (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) NOT NULL UNIQUE,
        password_hash VARCHAR(255) NOT NULL,
        rol VARCHAR(20) DEFAULT 'admin',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    $conexion->exec($sql);

    // Verificar si el admin ya existe
    $stmt = $conexion->prepare("SELECT COUNT(*) FROM usuarios WHERE username = 'admin'");
    $stmt->execute();
    if ($stmt->fetchColumn() == 0) {
        $hash = password_hash('123', PASSWORD_DEFAULT);
        $insert = $conexion->prepare("INSERT INTO usuarios (username, password_hash, rol) VALUES ('admin', :hash, 'admin')");
        $insert->execute(['hash' => $hash]);
        echo json_encode(["status" => "success", "message" => "Tabla usuarios creada y usuario admin por defecto insertado."]);
    } else {
        echo json_encode(["status" => "success", "message" => "La tabla usuarios ya existe y el admin ya está configurado."]);
    }
} catch(PDOException $e) {
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
?>
