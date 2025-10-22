<?php
include_once 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? 0;
    $nombre = $_POST['nombre'] ?? '';
    $categoria = $_POST['categoria'] ?? '';
    $cantidad = $_POST['cantidad'] ?? 0;

    if ($id && !empty($nombre) && $cantidad > 0) {
        try {
            $sql = "UPDATE productos 
                    SET nombre = :nombre, categoria = :categoria, cantidad = :cantidad 
                    WHERE id = :id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':nombre' => $nombre,
                ':categoria' => $categoria,
                ':cantidad' => $cantidad,
                ':id' => $id
            ]);
            header("Location: ../index.php?updated=1");
            exit;
        } catch (PDOException $e) {
            echo "Error al actualizar el producto: " . $e->getMessage();
        }
    } else {
        echo "Por favor completa todos los campos correctamente.";
    }
} else if (isset($_GET['id'])) {
    $id = (int) $_GET['id'];
    $stmt = $pdo->prepare("SELECT * FROM productos WHERE id = :id");
    $stmt->execute([':id' => $id]);
    $producto = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($producto):
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Producto</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="card p-4">
            <h3 class="mb-3">Editar Producto</h3>
            <form action="editar_producto.php" method="POST">
                <input type="hidden" name="id" value="<?= $producto['id'] ?>">
                <div class="mb-3">
                    <label class="form-label">Nombre</label>
                    <input type="text" name="nombre" value="<?= $producto['nombre'] ?>" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Categoría</label>
                    <input type="text" name="categoria" value="<?= $producto['categoria'] ?>" class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label">Cantidad</label>
                    <input type="number" name="cantidad" value="<?= $producto['cantidad'] ?>" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-primary">Guardar cambios</button>
                <a href="../index.php" class="btn btn-secondary">Cancelar</a>
            </form>
        </div>
    </div>
</body>
</html>
<?php
    else:
        echo "Producto no encontrado.";
    endif;
}
?>
