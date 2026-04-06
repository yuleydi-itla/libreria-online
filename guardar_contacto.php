<?php
include 'conexion.php';

// Crear tabla contacto si no existe
$pdo->exec("CREATE TABLE IF NOT EXISTS contacto (
  id INT AUTO_INCREMENT PRIMARY KEY,
  fecha DATETIME NOT NULL,
  correo VARCHAR(100) NOT NULL,
  nombre VARCHAR(100) NOT NULL,
  asunto VARCHAR(150) NOT NULL,
  comentario TEXT NOT NULL
)");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre     = htmlspecialchars(trim($_POST['nombre']));
    $correo     = htmlspecialchars(trim($_POST['correo']));
    $asunto     = htmlspecialchars(trim($_POST['asunto']));
    $comentario = htmlspecialchars(trim($_POST['comentario']));
    $fecha      = date('Y-m-d H:i:s');

    $stmt = $pdo->prepare("INSERT INTO contacto (fecha, correo, nombre, asunto, comentario) 
                           VALUES (:fecha, :correo, :nombre, :asunto, :comentario)");
    $stmt->execute([
        ':fecha'      => $fecha,
        ':correo'     => $correo,
        ':nombre'     => $nombre,
        ':asunto'     => $asunto,
        ':comentario' => $comentario
    ]);

    header("Location: contacto.php?exito=1");
    exit;
}
?>