<?php
session_start();
if (!isset($_SESSION['usuario']) || $_SESSION['rol'] != 'admin') {
    header("Location: login.php");
    exit();
}

include("db.php");


$totalVentas = $conn->query("SELECT SUM(total) AS total FROM venta")->fetch_assoc()['total'];


$movimientos = $conn->query("SELECT * FROM inventariomovimientos ORDER BY fecha DESC");
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Reportes e Inventario | Marketplus</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
<div class="container">
  <h2>Reportes e Inventario</h2>
  <a href="admin.php" class="btn btn-secondary mb-3">Volver</a>

  <div class="alert alert-info">
    <strong>Total de ventas registradas:</strong> $<?= number_format($totalVentas, 2) ?>
  </div>

  <h4>Movimientos de Inventario</h4>
  <table class="table table-bordered">
    <tr><th>ID</th><th>Producto</th><th>Sucursal</th><th>Tipo</th><th>Cantidad</th><th>Fecha</th><th>Referencia</th></tr>
    <?php while($row = $movimientos->fetch_assoc()): ?>
      <tr>
        <td><?= $row['id_movimiento'] ?></td>
        <td><?= $row['id_producto'] ?></td>
        <td><?= $row['id_sucursal'] ?></td>
        <td><?= $row['tipo_movimiento'] ?></td>
        <td><?= $row['cantidad'] ?></td>
        <td><?= $row['fecha'] ?></td>
        <td><?= htmlspecialchars($row['referencia']) ?></td>
      </tr>
    <?php endwhile; ?>
  </table>
</div>
</body>
</html>
