<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
include("db.php");


if (!isset($_SESSION['usuario']) || $_SESSION['rol'] != 'admin') {
    header("Location: login.php");
    exit();
}


$where = [];
$params = [];

if (!empty($_GET['desde'])) {
    $where[] = "m.fecha >= ?";
    $params[] = $_GET['desde'] . " 00:00:00";
}
if (!empty($_GET['hasta'])) {
    $where[] = "m.fecha <= ?";
    $params[] = $_GET['hasta'] . " 23:59:59";
}
if (!empty($_GET['empleado']) && $_GET['empleado'] !== 'all') {
    $where[] = "m.id_empleado = ?";
    $params[] = (int)$_GET['empleado'];
}
if (!empty($_GET['tipo']) && $_GET['tipo'] !== 'all') {
    $where[] = "m.tipo_movimiento = ?";
    $params[] = $_GET['tipo'];
}

$sql = "
    SELECT 
        m.id_movimiento,
        COALESCE(p.nombre, 'N/A') AS producto,
        CONCAT(COALESCE(e.nombre, ''), ' ', COALESCE(e.apellido, '')) AS empleado,
        m.tipo_movimiento,
        m.cantidad,
        m.fecha,
        m.referencia,
        COALESCE(s.nombre, 'N/A') AS sucursal
    FROM inventariomovimientos m
    LEFT JOIN producto p ON m.id_producto = p.id_producto
    LEFT JOIN empleado e ON m.id_empleado = e.id_empleado
    LEFT JOIN sucursal s ON m.id_sucursal = s.id_sucursal
";

if (!empty($where)) {
    $sql .= " WHERE " . implode(" AND ", $where);
}

$sql .= " ORDER BY m.fecha DESC LIMIT 500"; 


if (!empty($params)) {
    $stmt = $conn->prepare($sql);
    
    $types = '';
    foreach ($params as $p) {
        if (is_int($p)) $types .= 'i'; else $types .= 's';
    }
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $res = $stmt->get_result();
} else {
    $res = $conn->query($sql);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>Movimientos de Inventario - Marketplus</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
<div class="container">
    <h2 class="mb-3">Movimientos de Inventario</h2>
    <a href="admin.php" class="btn btn-secondary mb-3">Volver</a>


    <form class="row g-2 mb-3" method="GET" action="">
        <div class="col-md-3">
            <input type="date" name="desde" class="form-control" value="<?= isset($_GET['desde']) ? htmlspecialchars($_GET['desde']) : '' ?>">
        </div>
        <div class="col-md-3">
            <input type="date" name="hasta" class="form-control" value="<?= isset($_GET['hasta']) ? htmlspecialchars($_GET['hasta']) : '' ?>">
        </div>
        <div class="col-md-3">
            <select name="tipo" class="form-select">
                <option value="all">Todos los tipos</option>
                <option value="entrada" <?= (isset($_GET['tipo']) && $_GET['tipo']=='entrada')?'selected':'' ?>>Entrada</option>
                <option value="salida" <?= (isset($_GET['tipo']) && $_GET['tipo']=='salida')?'selected':'' ?>>Salida</option>
            </select>
        </div>
        <div class="col-md-2">
            <button class="btn btn-primary w-100" type="submit">Filtrar</button>
        </div>
    </form>

    <div class="table-responsive">
    <table class="table table-striped table-bordered">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Producto</th>
                <th>Empleado</th>
                <th>Tipo</th>
                <th>Cantidad</th>
                <th>Fecha</th>
                <th>Referencia</th>
                <th>Sucursal</th>
            </tr>
        </thead>
        <tbody>
        <?php if ($res && $res->num_rows > 0): ?>
            <?php while ($row = $res->fetch_assoc()): ?>
            <tr>
                <td><?= $row['id_movimiento'] ?></td>
                <td><?= htmlspecialchars($row['producto']) ?></td>
                <td><?= htmlspecialchars(trim($row['empleado']) ?: 'N/A') ?></td>
                <td><?= htmlspecialchars($row['tipo_movimiento']) ?></td>
                <td><?= htmlspecialchars($row['cantidad']) ?></td>
                <td><?= htmlspecialchars($row['fecha']) ?></td>
                <td><?= htmlspecialchars($row['referencia']) ?></td>
                <td><?= htmlspecialchars($row['sucursal']) ?></td>
            </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="8" class="text-center">No hay movimientos.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
    </div>
</div>
</body>
</html>
