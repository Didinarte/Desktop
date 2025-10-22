<?php include_once './src/conexion.php'; ?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Registro de Bodega</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(135deg, #4f46e5, #06b6d4);
      color: #fff;
      min-height: 100vh;
    }
    .card {
      border: none;
      border-radius: 1rem;
      box-shadow: 0 4px 15px rgba(0,0,0,0.2);
    }
    .navbar {
      background: rgba(255, 255, 255, 0.1);
      backdrop-filter: blur(10px);
    }
  </style>
</head>
<body>
  <nav class="navbar navbar-expand-lg navbar-light">
    <div class="container">
      <a class="navbar-brand text-white fw-bold" href="#">📦 Registro de Bodega</a>
    </div>
  </nav>

  <div class="container my-5">
    <div class="card p-4 bg-light text-dark">
      <h3 class="text-center mb-4">Lista de Productos</h3>

      <form class="row g-3 mb-4" action="./src/registrar_producto.php" method="POST">
        <div class="col-md-4">
          <input type="text" name="nombre" class="form-control" placeholder="Nombre del producto" required>
        </div>
        <div class="col-md-4">
          <input type="text" name="categoria" class="form-control" placeholder="Categoría">
        </div>
        <div class="col-md-3">
          <input type="number" name="cantidad" class="form-control" placeholder="Cantidad" required>
        </div>
        <div class="col-md-1 d-grid">
          <button type="submit" class="btn btn-primary">➕</button>
        </div>
      </form>

      <table class="table table-striped table-hover">
        <thead class="table-dark">
          <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Categoría</th>
            <th>Cantidad</th>
            <th>Fecha Registro</th>
            <th>Acción</th>
          </tr>
        </thead>
        <tbody>
          <?php
            $query = $pdo->query("SELECT * FROM productos ORDER BY id DESC");
            while ($row = $query->fetch(PDO::FETCH_ASSOC)) {
              echo "
                <tr>
                  <td>{$row['id']}</td>
                  <td>{$row['nombre']}</td>
                  <td>{$row['categoria']}</td>
                  <td>{$row['cantidad']}</td>
                  <td>{$row['fecha_registro']}</td>
                  <td>
                    <a href='./src/eliminar_producto.php?id={$row['id']}' class='btn btn-danger btn-sm'>🗑️</a>
                  </td>
                </tr>
              ";
            }
          ?>
        </tbody>
      </table>
    </div>
  </div>

  <footer class="text-center mt-4">
    <p>© <?php echo date('Y'); ?> Proyecto de Registro de Bodega - Hecho con ❤️ y PHP</p>
  </footer>
</body>
</html>
