<?php
session_start();
if (!isset($_SESSION['usuario'])) header("Location: index.php");
include('db/conexion.php');

$id = $_GET['id'];
$conn->query("DELETE FROM alumnos WHERE id=$id");
header("Location: alumnos.php");
?>
