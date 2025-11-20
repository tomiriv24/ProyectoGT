<?php
session_start();
if (!isset($_SESSION['usuario']) || $_SESSION['rol'] != 'empleado') {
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
    <title>Panel Empleado | Marketplus</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            
            <nav class="col-md-2 d-none d-md-block bg-dark sidebar min-vh-100">
                <div class="sidebar-sticky">
                    <h4 class="text-white p-3">Marketplus Empleado</h4>
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link text-white sidebar-link" href="registrar_venta.php">
                                <i class="fas fa-cash-register fa-fw me-2"></i> Registrar venta
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-white sidebar-link" href="productos.php">
                                <i class="fas fa-search fa-fw me-2"></i> Consultar productos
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

            <main class="col-md-9 ml-sm-auto col-lg-10 px-4 py-4 bg-light">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom bg-light">
                    <h1 class="h2">Bienvenido, <?php echo htmlspecialchars($_SESSION['usuario']); ?> (Empleado)</h1>
                </div>

                <div class="row mt-4">
                    
                    <div class="col-md-6 col-lg-4 mb-4">
                        <a href="registrar_venta.php" class="card-link">
                            <div class="card card-portal shadow text-center h-100">
                                <div class="card-body">
                                    <div class="card-icon icon-success">
                                        <i class="fas fa-cash-register"></i>
                                    </div>
                                    <h5 class="card-title mt-3">Registrar Venta</h5>
                                    <p class="card-text text-muted">Haz clic aquí para iniciar un nuevo registro de venta.</p>
                                </div>
                            </div>
                        </a>
                    </div>

                    <div class="col-md-6 col-lg-4 mb-4">
                        <a href="productos.php" class="card-link">
                            <div class="card card-portal shadow text-center h-100">
                                <div class="card-body">
                                    <div class="card-icon icon-info">
                                        <i class="fas fa-search"></i>
                                    </div>
                                    <h5 class="card-title mt-3">Consultar Productos</h5>
                                    <p class="card-text text-muted">Haz clic aquí para buscar y ver el inventario.</p>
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