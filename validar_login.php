<?php
session_start();
include("db.php");

$usuario = $_POST['nombre_usuario'];
$clave = $_POST['contraseña'];

$sql = "SELECT * FROM Usuario WHERE nombre_usuario='$usuario' AND contraseña='$clave'";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) == 1) {
    $row = mysqli_fetch_assoc($result);
    $_SESSION['usuario'] = $row['nombre_usuario'];
    $_SESSION['rol'] = $row['rol'];

    if ($row['rol'] == 'admin') {
        header("Location: admin.php");
    } else {
        header("Location: empleado.php");
    }
} else {
    echo "<script>alert('Usuario o contraseña incorrectos'); window.location='login.php';</script>";
}
?>  