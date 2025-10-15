<?php
session_start();
if (!isset($_SESSION['usuario'])) header("Location: index.php");
include('db/conexion.php');

$id = $_GET['id'];
$result = $conn->query("SELECT * FROM alumnos WHERE id=$id");
$alumno = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = $_POST['nombre'];
    $apellido = $_POST['apellido'];
    $edad = $_POST['edad'];
    $email = $_POST['email'];

    $conn->query("UPDATE alumnos SET nombre='$nombre', apellido='$apellido', edad='$edad', email='$email' WHERE id=$id");
    header("Location: alumnos.php");
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Alumno</title>
    <link rel="stylesheet" href="css/estilo.css">
</head>
<body>
<div class="contenedor">
    <h2>Editar Alumno</h2>
    <form method="POST">
        <input type="text" name="nombre" value="<?= $alumno['nombre']; ?>" required>
        <input type="text" name="apellido" value="<?= $alumno['apellido']; ?>" required>
        <input type="number" name="edad" value="<?= $alumno['edad']; ?>" required>
        <input type="email" name="email" value="<?= $alumno['email']; ?>" required>
        <button type="submit">Actualizar</button>
    </form>
    <p><a href="alumnos.php">Volver</a></p>
</div>
</body>
</html>
