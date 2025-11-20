<?php
session_start();
if (!isset($_SESSION['usuario']) || $_SESSION['rol'] != 'empleado') {
    header("Location: login.php");
    exit();
}

include("db.php");


$busqueda = "";
if (isset($_GET['buscar'])) {
    $busqueda = $_GET['buscar'];
    $query = "SELECT * FROM producto WHERE nombre LIKE '%$busqueda%' OR descripcion LIKE '%$busqueda%'";
} else {
    $query = "SELECT * FROM producto";
}

$resultado = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Consultar Productos | Marketplus</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4 bg-light">
<div class="container">
    <h2 class="mb-4">Consultar Productos</h2>
    <a href="empleado.php" class="btn btn-secondary mb-3">Volver</a>

    <form method="GET" class="mb-3 d-flex" style="max-width: 500px;">
        <input type="text" name="buscar" class="form-control me-2" placeholder="Buscar producto..." value="<?= htmlspecialchars($busqueda) ?>">
        <button type="submit" class="btn btn-primary">Buscar</button>
    </form>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Descripción</th>
                <th>Precio Unitario</th>
                <th>Stock Mínimo</th>
                <th>Unidad de Medida</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($resultado->num_rows > 0): ?>
                <?php while ($row = $resultado->fetch_assoc()): ?>
                    <tr>
                        <td><?= $row['id_producto'] ?></td>
                        <td><?= htmlspecialchars($row['nombre']) ?></td>
                        <td><?= htmlspecialchars($row['descripcion']) ?></td>
                        <td>$<?= number_format($row['precio_unitario'], 2) ?></td>
                        <td><?= $row['stock_minimo'] ?></td>
                        <td><?= htmlspecialchars($row['unidad_medida']) ?></td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="6" class="text-center text-muted">No se encontraron productos.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
</body>
</html>