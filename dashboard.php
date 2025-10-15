<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang='es'>
<head>
    <meta charset='UTF-8'>
    <title>Panel Principal</title>
    <link rel='stylesheet' href='css/estilo.css'>
</head>
<body>
<div class='contenedor'>
    <h2>Bienvenido, <?php echo $_SESSION['usuario']; ?></h2>
    <nav>
        <a href='registro_alumno.php'>Registrar Alumno</a> |
        <a href='alumnos.php'>Ver Alumnos</a> |
        <a href='logout.php'>Cerrar Sesión</a>
    </nav>
</div>
</body>
</html>