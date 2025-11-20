<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
include("db.php");


if (!isset($_SESSION['usuario']) || !in_array($_SESSION['rol'], ['empleado', 'admin'])) {
    header("Location: login.php");
    exit();
}

$usuario = $_SESSION['usuario'];
$rol = $_SESSION['rol'];


$sql_empleado = "
    SELECT e.id_empleado, e.id_sucursal 
    FROM empleado e
    INNER JOIN usuario u ON e.id_empleado = u.id_empleado
    WHERE u.nombre_usuario = '$usuario'
    LIMIT 1
";
$res_empleado = $conn->query($sql_empleado);

if (!$res_empleado || $res_empleado->num_rows == 0) {
    die("<div style='color:red; text-align:center; margin-top:50px;'>⚠️ Error: No se encontró el empleado correspondiente al usuario <b>$usuario</b>.</div>");
}

$empleado = $res_empleado->fetch_assoc();
$id_empleado = $empleado['id_empleado'];
$id_sucursal = $empleado['id_sucursal'];


$productos = $conn->query("SELECT id_producto, nombre, precio_unitario, stock_minimo FROM producto");


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_producto = (int)$_POST['id_producto'];
    $cantidad = (int)$_POST['cantidad'];
    $fecha = date('Y-m-d');

    
    $sql_producto = $conn->query("SELECT precio_unitario, stock_minimo FROM producto WHERE id_producto = $id_producto");
    $prod = $sql_producto->fetch_assoc();

    $precio_unitario = $prod['precio_unitario'];
    $stock_actual = $prod['stock_minimo'];

    
    if ($stock_actual < $cantidad) {
        echo "<script>alert('No hay suficiente stock para esta venta. Stock disponible: $stock_actual'); window.location='registrar_venta.php';</script>";
        exit();
    }

    
    $total = $cantidad * $precio_unitario;

    
    $conn->query("INSERT INTO venta (fecha, id_empleado, id_sucursal, total)
                  VALUES ('$fecha', $id_empleado, $id_sucursal, $total)");
    $id_venta = $conn->insert_id;

    
    $conn->query("INSERT INTO detalleventa (id_venta, id_producto, cantidad, precio_unitario)
                  VALUES ($id_venta, $id_producto, $cantidad, $precio_unitario)");

    
    $nuevo_stock = $stock_actual - $cantidad;
    $conn->query("UPDATE producto SET stock_minimo = $nuevo_stock WHERE id_producto = $id_producto");

    // 
    $conn->query("INSERT INTO inventariomovimientos (id_producto, id_sucursal, id_empleado, tipo_movimiento, cantidad, fecha, referencia)
                  VALUES ($id_producto, $id_sucursal, $id_empleado, 'salida', $cantidad, '$fecha', 'Venta #$id_venta')");

    echo "<script>alert('✅ Venta registrada correctamente. Stock actualizado.'); window.location='registrar_venta.php';</script>";
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Registrar Venta | Marketplus</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4 bg-light">
<div class="container">
    <h2 class="mb-4">Registrar Venta</h2>
    <?php if ($rol === 'admin'): ?>
        <a href="admin.php" class="btn btn-secondary mb-3">Volver</a>
    <?php else: ?>
        <a href="empleado.php" class="btn btn-secondary mb-3">Volver</a>
    <?php endif; ?>

    <form method="POST" class="card p-4 shadow-sm" style="max-width: 500px;">
        <div class="mb-3">
            <label for="id_producto" class="form-label">Producto</label>
            <select name="id_producto" id="id_producto" class="form-select" required>
                <option value="">Seleccionar producto</option>
                <?php while($row = $productos->fetch_assoc()): ?>
                    <option value="<?= $row['id_producto'] ?>">
                        <?= htmlspecialchars($row['nombre']) ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="mb-3">
            <label for="cantidad" class="form-label">Cantidad</label>
            <input type="number" name="cantidad" id="cantidad" class="form-control" min="1" required>
        </div>

        <button type="submit" class="btn btn-primary w-100">Registrar Venta</button>
    </form>
</div>
</body>
</html>
