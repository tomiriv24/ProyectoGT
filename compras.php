<?php
session_start();
if (!isset($_SESSION['usuario']) || $_SESSION['rol'] != 'admin') {
    header("Location: login.php");
    exit();
}

include("db.php");

$compras = $conn->query("SELECT c.id_compra, c.fecha, p.nombre AS proveedor, e.nombre AS empleado, c.id_sucursal 
                         FROM compra c
                         JOIN proveedor p ON c.id_proveedor = p.id_proveedor
                         JOIN empleado e ON c.id_empleado = e.id_empleado");
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Compras | Marketplus</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
<div class="container">
  <h2>Compras registradas</h2>
  <a href="admin.php" class="btn btn-secondary mb-3">Volver</a>

  <table class="table table-striped">
    <tr><th>ID</th><th>Fecha</th><th>Proveedor</th><th>Empleado</th><th>Sucursal</th></tr>
    <?php while($row = $compras->fetch_assoc()): ?>
    <tr>
      <td><?= $row['id_compra'] ?></td>
      <td><?= $row['fecha'] ?></td>
      <td><?= $row['proveedor'] ?></td>
      <td><?= $row['empleado'] ?></td>
      <td><?= $row['id_sucursal'] ?></td>
    </tr>
    <?php endwhile; ?>
  </table>
</div>
</body>
</html>
