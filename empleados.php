<?php
session_start();
if (!isset($_SESSION['usuario']) || $_SESSION['rol'] != 'admin') {
    header("Location: login.php");
    exit();
}

include("db.php");


$action = $_POST['action'] ?? '';

if ($action === 'agregar') {
    $nombre = $_POST['nombre'];
    $apellido = $_POST['apellido'];
    $cargo = $_POST['cargo'];
    $id_sucursal = $_POST['id_sucursal'];

    $sql = "INSERT INTO empleado (nombre, apellido, cargo, id_sucursal) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssi", $nombre, $apellido, $cargo, $id_sucursal);
    $stmt->execute();
    
    header("Location: empleados.php?status=agregado");
    exit();
}

if ($action === 'editar') {
    $id = $_POST['id_empleado'];
    $nombre = $_POST['nombre'];
    $apellido = $_POST['apellido'];
    $cargo = $_POST['cargo'];
    $id_sucursal = $_POST['id_sucursal'];

    $sql = "UPDATE empleado SET nombre=?, apellido=?, cargo=?, id_sucursal=? WHERE id_empleado=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssii", $nombre, $apellido, $cargo, $id_sucursal, $id);
    $stmt->execute();
    
    header("Location: empleados.php?status=editado");
    exit();
}

if ($action === 'eliminar') {
    
    $id = $_POST['id_empleado'];

    $sql = "DELETE FROM empleado WHERE id_empleado = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    
    header("Location: empleados.php?status=eliminado");
    exit();
}


$empleados = $conn->query("SELECT * FROM empleado");

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestionar Empleados | Marketplus</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="estilos.css">
</head>
<body class="bg-light">

<div class="container-lg my-4">
    
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h2">Gestionar Empleados</h1>
        <a href="admin_panel.php" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-1"></i> Volver al Panel
        </a>
    </div>

    <div class="accordion mb-4" id="accordionAgregar">
        <div class="accordion-item">
            <h2 class="accordion-header" id="headingOne">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseAgregar" aria-expanded="false" aria-controls="collapseAgregar">
                    <i class="fas fa-plus-circle me-2"></i> Agregar Nuevo Empleado
                </button>
            </h2>
            <div id="collapseAgregar" class="accordion-collapse collapse" aria-labelledby="headingOne" data-bs-parent="#accordionAgregar">
                <div class="accordion-body">
                    <form action="empleados.php" method="POST">
                        <input type="hidden" name="action" value="agregar">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="nombre" class="form-label">Nombre</label>
                                <input type="text" class="form-control" id="nombre" name="nombre" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="apellido" class="form-label">Apellido</label>
                                <input type="text" class="form-control" id="apellido" name="apellido" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="cargo" class="form-label">Cargo</label>
                                <input type="text" class="form-control" id="cargo" name="cargo" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="id_sucursal" class="form-label">ID Sucursal</label>
                                <input type="number" class="form-control" id="id_sucursal" name="id_sucursal" required>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i> Guardar Empleado
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <h5 class="card-title mb-3">Empleados Registrados</h5>
            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Apellido</th>
                            <th>Cargo</th>
                            <th>ID Sucursal</th>
                            <th class="text-end">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($emp = $empleados->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $emp['id_empleado']; ?></td>
                                <td><?php echo htmlspecialchars($emp['nombre']); ?></td>
                                <td><?php echo htmlspecialchars($emp['apellido']); ?></td>
                                <td><?php echo htmlspecialchars($emp['cargo']); ?></td>
                                <td><?php echo $emp['id_sucursal']; ?></td>
                                <td class="text-end">
                                    <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#modalEditar"
                                        data-id="<?php echo $emp['id_empleado']; ?>"
                                        data-nombre="<?php echo htmlspecialchars($emp['nombre']); ?>"
                                        data-apellido="<?php echo htmlspecialchars($emp['apellido']); ?>"
                                        data-cargo="<?php echo htmlspecialchars($emp['cargo']); ?>"
                                        data-sucursal="<?php echo $emp['id_sucursal']; ?>">
                                        <i class="fas fa-pencil-alt"></i>
                                    </button>
                                    <button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#modalEliminar"
                                        data-id="<?php echo $emp['id_empleado']; ?>"
                                        data-nombre="<?php echo htmlspecialchars($emp['nombre'] . ' ' . $emp['apellido']); ?>">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalEditar" tabindex="-1" aria-labelledby="modalEditarLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalEditarLabel">Editar Empleado</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="empleados.php" method="POST">
                <div class="modal-body">
                    <input type="hidden" name="action" value="editar">
                    <input type="hidden" id="edit_id_empleado" name="id_empleado">

                    <div class="mb-3">
                        <label for="edit_nombre" class="form-label">Nombre</label>
                        <input type="text" class="form-control" id="edit_nombre" name="nombre" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_apellido" class="form-label">Apellido</label>
                        <input type="text" class="form-control" id="edit_apellido" name="apellido" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_cargo" class="form-label">Cargo</label>
                        <input type="text" class="form-control" id="edit_cargo" name="cargo" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_id_sucursal" class="form-label">ID Sucursal</label>
                        <input type="number" class="form-control" id="edit_id_sucursal" name="id_sucursal" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Guardar Cambios</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="modalEliminar" tabindex="-1" aria-labelledby="modalEliminarLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalEliminarLabel">Confirmar Eliminación</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="empleados.php" method="POST">
                <div class="modal-body">
                    <input type="hidden" name="action" value="eliminar">
                    <input type="hidden" id="delete_id_empleado" name="id_empleado">
                    <p>¿Estás seguro de que deseas eliminar al empleado?</p>
                    <p class="fw-bold" id="delete_nombre_empleado"></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-danger">Eliminar</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>

var modalEditar = document.getElementById('modalEditar');
modalEditar.addEventListener('show.bs.modal', function (event) {
    
    var button = event.relatedTarget;
    

    var id = button.getAttribute('data-id');
    var nombre = button.getAttribute('data-nombre');
    var apellido = button.getAttribute('data-apellido');
    var cargo = button.getAttribute('data-cargo');
    var sucursal = button.getAttribute('data-sucursal');
    

    var modal = this;
    modal.querySelector('#edit_id_empleado').value = id;
    modal.querySelector('#edit_nombre').value = nombre;
    modal.querySelector('#edit_apellido').value = apellido;
    modal.querySelector('#edit_cargo').value = cargo;
    modal.querySelector('#edit_id_sucursal').value = sucursal;
});


var modalEliminar = document.getElementById('modalEliminar');
modalEliminar.addEventListener('show.bs.modal', function (event) {
    var button = event.relatedTarget;
    var id = button.getAttribute('data-id');
    var nombre = button.getAttribute('data-nombre');
    
    var modal = this;
    modal.querySelector('#delete_id_empleado').value = id;
    modal.querySelector('#delete_nombre_empleado').textContent = nombre;
});
</script>

</body>
</html>