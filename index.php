<?php
session_start();
include('db/conexion.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $usuario = $_POST['usuario'];
    $password = $_POST['password'];

    $query = $conn->prepare("SELECT * FROM usuarios WHERE usuario=?");
    $query->bind_param("s", $usuario);
    $query->execute();
    $result = $query->get_result();
    $user = $result->fetch_assoc();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['usuario'] = $usuario;
        header("Location: dashboard.php");
    } else {
        $error = "Usuario o contraseña incorrectos";
    }
}
?>
<!DOCTYPE html>
<html lang='es'>
<head>
    <meta charset='UTF-8'>
    <title>Login</title>
    <link rel='stylesheet' href='css/estilo.css'>
</head>
<body>
<div class='contenedor'>
    <h2>Iniciar Sesión</h2>
    <form method='POST'>
        <input type='text' name='usuario' placeholder='Usuario' required>
        <input type='password' name='password' placeholder='Contraseña' required>
        <button type='submit'>Entrar</button>
    </form>
    <p><a href='registro_usuario.php'>Registrar nuevo usuario</a></p>
    <?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>
</div>
</body>
</html>