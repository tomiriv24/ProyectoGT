<?php
session_start();
if (!isset($_SESSION['usuario']) || $_SESSION['rol'] != 'admin') {
    header("Location: login.php");
    exit();
}

include("db.php");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Administrador | Marketplus</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <div class="container-fluid">
        <div class="row">

            <nav class="col-md-2 d-none d-md-block bg-dark sidebar min-vh-100">
                <div class="sidebar-sticky">
                    <h4 class="text-white p-3">Marketplus Admin</h4>
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link text-white sidebar-link" href="registrar_venta.php">
                                <i class="fas fa-cash-register fa-fw me-2"></i> Registrar Venta
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-white sidebar-link" href="consultar_productos.php">
                                <i class="fas fa-box fa-fw me-2"></i> Consultar Productos
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-white sidebar-link" href="gestionar_empleados.php">
                                <i class="fas fa-users fa-fw me-2"></i> Gestionar Empleados
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-white sidebar-link" href="movimientos.php">
                                <i class="fas fa-exchange-alt fa-fw me-2"></i> Movimientos
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-white sidebar-link" href="logout.php">
                                <i class="fas fa-sign-out-alt fa-fw me-2"></i> Cerrar sesión
                            </a>
                        </li>
                    </ul>
                </div>
            </nav>


            <main class="col-md-9 ms-sm-auto col-lg-10 px-4 py-4 bg-light">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom bg-light">
                    <h1 class="h2">Bienvenido, Jorge (Administrador)</h1>
                </div>

                <div class="row mt-4">

                    <div class="col-lg-3 col-md-6 mb-4">
                        <a href="registrar_venta.php" class="card-link">
                            <div class="card card-portal shadow text-center h-100">
                                <div class="card-body">
                                    <div class="card-icon icon-success">
                                        <i class="fas fa-cash-register"></i>
                                    </div>
                                    <h5 class="card-title mt-3">Registrar Venta</h5>
                                    <p class="card-text text-muted">Registra una venta y actualiza el stock.</p>
                                </div>
                            </div>
                        </a>
                    </div>

                    
                    <div class="col-lg-3 col-md-6 mb-4">
                        <a href="consultar_productos.php" class="card-link">
                            <div class="card card-portal shadow text-center h-100">
                                <div class="card-body">
                                    <div class="card-icon icon-info">
                                        <i class="fas fa-box"></i>
                                    </div>
                                    <h5 class="card-title mt-3">Consultar Productos</h5>
                                    <p class="card-text text-muted">Consulta los productos y su stock actual.</p>
                                </div>
                            </div>
                        </a>
                    </div>

                    
                    <div class="col-lg-3 col-md-6 mb-4">
                        <a href="gestionar_empleados.php" class="card-link">
                            <div class="card card-portal shadow text-center h-100">
                                <div class="card-body">
                                    <div class="card-icon icon-warning">
                                        <i class="fas fa-users"></i>
                                    </div>
                                    <h5 class="card-title mt-3">Gestionar Empleados</h5>
                                    <p class="card-text text-muted">Agrega, edita o elimina empleados.</p>
                                </div>
                            </div>
                        </a>
                    </div>

                    <div class="col-lg-3 col-md-6 mb-4">
                        <a href="movimientos.php" class="card-link">
                            <div class="card card-portal shadow text-center h-100">
                                <div class="card-body">
                                    <div class="card-icon icon-primary">
                                        <i class="fas fa-exchange-alt"></i>
                                    </div>
                                    <h5 class="card-title mt-3">Movimientos</h5>
                                    <p class="card-text text-muted">Visualiza todas las operaciones.</p>
                                </div>
                            </div>
                        </a>
                    </div>

                </div>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>