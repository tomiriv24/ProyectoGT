<?php
session_start();
include("db.php");

if (!isset($_SESSION['usuario']) || !in_array($_SESSION['rol'], ['admin', 'empleado'])) {
    header("Location: login.php");
    exit();
}

if (isset($_POST['agregar'])) {
    $nombre = trim($_POST['nombre']);
    $precio = floatval($_POST['precio_unitario']);
    $stock = intval($_POST['stock']);

    if ($nombre && $precio >= 0 && $stock >= 0) {
        $sql = "INSERT INTO producto (nombre, precio_unitario, stock_minimo) 
                VALUES ('$nombre', '$precio', '$stock')";
        if ($conn->query($sql)) {
            echo "<script>alert('✅ Producto agregado correctamente'); window.location='consultar_productos.php';</script>";
        } else {
            echo "<script>alert('❌ Error al agregar el producto');</script>";
        }
    }
}

if (isset($_POST['actualizar'])) {
    $id = intval($_POST['id_producto']);
    $precio = floatval($_POST['precio_unitario']);
    $stock = intval($_POST['stock_minimo']);

    $sql = "UPDATE producto 
            SET precio_unitario = '$precio', stock_minimo = '$stock' 
            WHERE id_producto = $id";
    if ($conn->query($sql)) {
        echo "<script>alert('✅ Producto actualizado correctamente'); window.location='consultar_productos.php';</script>";
    } else {
        echo "<script>alert('❌ Error al actualizar el producto');</script>";
    }
}

$result = $conn->query("SELECT * FROM producto ORDER BY id_producto ASC");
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
    <h2 class="mb-4">Gestión de Productos</h2>
    <a href="<?= $_SESSION['rol'] === 'admin' ? 'admin.php' : 'empleado.php' ?>" class="btn btn-secondary mb-3">Volver</a>

    <form method="POST" class="card p-3 mb-4 shadow-sm">
        <h5>Agregar nuevo producto</h5>
        <div class="row g-2">
            <div class="col-md-4">
                <input type="text" name="nombre" placeholder="Nombre" class="form-control" required>
            </div>
            <div class="col-md-4">
                <input type="number" step="0.01" name="precio_unitario" placeholder="Precio" class="form-control" required>
            </div>
            <div class="col-md-3">
                <input type="number" name="stock" placeholder="Stock inicial" class="form-control" required>
            </div>
            <div class="col-md-1 d-grid">
                <button type="submit" name="agregar" class="btn btn-primary">+</button>
            </div>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Precio Unitario</th>
                    <th>Stock Mínimo</th>
                    <th>Acción</th>
                </tr>
            </thead>
            <tbody>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <form method="POST" action="">
                        <td><?= $row['id_producto'] ?></td>
                        <td><?= htmlspecialchars($row['nombre']) ?></td>
                        <td>
                            <input type="hidden" name="id_producto" value="<?= $row['id_producto'] ?>">
                            <input type="number" step="0.01" name="precio_unitario" 
                                   value="<?= htmlspecialchars($row['precio_unitario']) ?>" 
                                   class="form-control" required>
                        </td>
                        <td>
                            <input type="number" name="stock_minimo" 
                                   value="<?= htmlspecialchars($row['stock_minimo']) ?>" 
                                   class="form-control" required>
                        </td>
                        <td>
                            <button type="submit" name="actualizar" class="btn btn-success btn-sm">Guardar</button>
                        </td>
                    </form>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>
