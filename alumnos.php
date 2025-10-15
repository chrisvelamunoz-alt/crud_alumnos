<?php
session_start();
if (!isset($_SESSION['usuario'])) header("Location: index.php");
include('db/conexion.php');
$result = $conn->query("SELECT * FROM alumnos");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Lista de Alumnos</title>
    <link rel="stylesheet" href="css/estilo.css">
</head>
<body>
<div class="contenedor">
    <h2>Lista de Alumnos</h2>
    <table border="1">
        <tr>
            <th>ID</th><th>Nombre</th><th>Apellido</th><th>Edad</th><th>Email</th><th>Acciones</th>
        </tr>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['id']; ?></td>
            <td><?= $row['nombre']; ?></td>
            <td><?= $row['apellido']; ?></td>
            <td><?= $row['edad']; ?></td>
            <td><?= $row['email']; ?></td>
            <td>
                <a href="editar_alumno.php?id=<?= $row['id']; ?>">Editar</a> |
                <a href="eliminar_alumno.php?id=<?= $row['id']; ?>" onclick="return confirm('¿Eliminar alumno?');">Eliminar</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
    <p><a href="dashboard.php">Volver</a></p>
</div>
</body>
</html>
