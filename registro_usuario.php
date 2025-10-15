<?php
include('db/conexion.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $usuario = $_POST['usuario'];
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);

    $query = $conn->prepare("INSERT INTO usuarios (usuario, password) VALUES (?, ?)");
    $query->bind_param("ss", $usuario, $password);
    if ($query->execute()) {
        header("Location: index.php");
    } else {
        $error = "Error al registrar usuario";
    }
}
?>
<!DOCTYPE html>
<html lang='es'>
<head>
    <meta charset='UTF-8'>
    <title>Registrar Usuario</title>
    <link rel='stylesheet' href='css/estilo.css'>
</head>
<body>
<div class='contenedor'>
    <h2>Registrar Usuario</h2>
    <form method='POST'>
        <input type='text' name='usuario' placeholder='Usuario' required>
        <input type='password' name='password' placeholder='Contraseña' required>
        <button type='submit'>Registrar</button>
    </form>
    <p><a href='index.php'>Volver al login</a></p>
    <?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>
</div>
</body>
</html>