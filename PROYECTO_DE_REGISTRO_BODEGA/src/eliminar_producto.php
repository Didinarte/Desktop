<?php
include_once 'conexion.php';

if (isset($_GET['id'])) {
    $id = (int) $_GET['id'];

    try {
        $sql = "DELETE FROM productos WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':id' => $id]);
        header("Location: ../index.php?deleted=1");
        exit;
    } catch (PDOException $e) {
        echo "Error al eliminar el producto: " . $e->getMessage();
    }
} else {
    echo "ID de producto no especificado.";
}
?>
