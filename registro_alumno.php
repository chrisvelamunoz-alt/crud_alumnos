<?php
session_start();
if (!isset($_SESSION['usuario'])) header("Location: index.php");
include('db/conexion.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = $_POST['nombre'];
    $apellido = $_POST['apellido'];
    $edad = $_POST['edad'];
    $email = $_POST['email'];

    $sql = "INSERT INTO alumnos (nombre, apellido, edad, email) VALUES ('$nombre','$apellido','$edad','$email')";
    if ($conn->query($sql)) {
        header("Location: alumnos.php");
    } else {
        $error = "Error al registrar alumno";
    }
}
?>
<!DOCTYPE html>
<html lang='es'>
<head>
    <meta charset='UTF-8'>
    <title>Registrar Alumno</title>
    <link rel='stylesheet' href='css/estilo.css'>
</head>
<body>
<div class='contenedor'>
    <h2>Registrar Alumno</h2>
    <form method='POST'>
        <input type='text' name='nombre' placeholder='Nombre' required>
        <input type='text' name='apellido' placeholder='Apellido' required>
        <input type='number' name='edad' placeholder='Edad' required>
        <input type='email' name='email' placeholder='Correo' required>
        <button type='submit'>Guardar</button>
    </form>
    <p><a href='dashboard.php'>Volver</a></p>
    <?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>
</div>
</body>
</html>