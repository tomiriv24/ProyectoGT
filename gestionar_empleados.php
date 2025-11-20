<?php
session_start();
if (!isset($_SESSION['usuario']) || $_SESSION['rol'] != 'admin') {
    header("Location: login.php");
    exit();
}

include("db.php");


if (isset($_POST['agregar'])) {
    $nombre = $_POST['nombre'];
    $apellido = $_POST['apellido'];
    $cargo = $_POST['cargo'];
    $id_sucursal = $_POST['id_sucursal'];

    $sql = "INSERT INTO empleado (nombre, apellido, cargo, id_sucursal) 
            VALUES ('$nombre', '$apellido', '$cargo', $id_sucursal)";
    $conn->query($sql);
    header("Location: gestionar_empleados.php");
    exit();
}

if (isset($_GET['eliminar'])) {
    $id = $_GET['eliminar'];
    $conn->query("DELETE FROM empleado WHERE id_empleado = $id");
    header("Location: gestionar_empleados.php");
    exit();
}


$result = $conn->query("SELECT * FROM empleado");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestionar Empleados</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
    <h2>Gestión de Empleados</h2>

    <form method="POST" class="mb-4">
        <div class="row">
            <div class="col-md-3"><input type="text" name="nombre" class="form-control" placeholder="Nombre" required></div>
            <div class="col-md-3"><input type="text" name="apellido" class="form-control" placeholder="Apellido" required></div>
            <div class="col-md-3"><input type="text" name="cargo" class="form-control" placeholder="Cargo" required></div>
            <div class="col-md-2"><input type="number" name="id_sucursal" class="form-control" placeholder="Sucursal" required></div>
            <div class="col-md-1"><button type="submit" name="agregar" class="btn btn-success">+</button></div>
        </div>
    </form>

    <table class="table table-striped">
        <thead>
            <tr>
                <th>ID</th><th>Nombre</th><th>Apellido</th><th>Cargo</th><th>Sucursal</th><th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= $row['id_empleado'] ?></td>
                    <td><?= htmlspecialchars($row['nombre']) ?></td>
                    <td><?= htmlspecialchars($row['apellido']) ?></td>
                    <td><?= htmlspecialchars($row['cargo']) ?></td>
                    <td><?= $row['id_sucursal'] ?></td>
                    <td>
                        <a href="?eliminar=<?= $row['id_empleado'] ?>" class="btn btn-danger btn-sm">Eliminar</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

    <a href="admin.php" class="btn btn-secondary">Volver</a>
</body>
</html>
