<?php
include_once 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'] ?? '';
    $categoria = $_POST['categoria'] ?? '';
    $cantidad = $_POST['cantidad'] ?? 0;

    if (!empty($nombre) && $cantidad > 0) {
        try {
            $sql = "INSERT INTO productos (nombre, categoria, cantidad) VALUES (:nombre, :categoria, :cantidad)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':nombre' => $nombre,
                ':categoria' => $categoria,
                ':cantidad' => $cantidad
            ]);
            header("Location: ../index.php?success=1");
            exit;
        } catch (PDOException $e) {
            echo "Error al registrar el producto: " . $e->getMessage();
        }
    } else {
        echo "Por favor completa todos los campos obligatorios.";
    }
}
?>
