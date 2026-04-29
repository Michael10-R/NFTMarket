<?php
include_once("conexionPDO.php");
session_start();

if(!isset($_SESSION['id_usuario'])){
    header("Location: login.php");
    exit();
}

$conexion = (new Database())->conectar();

$id = $_SESSION['id_usuario'];

$sql = "SELECT nomusuario, email, rol_id FROM usuarios WHERE id = :id";
$stmt = $conexion->prepare($sql);
$stmt->bindParam(":id",$id);
$stmt->execute();

$user = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Perfil Usuario</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<a href="usuario.php" class="back-home">← VOLVER</a>

<!-- HEADER PERFIL -->
<div class="perfil-header">

    <div class="perfil-avatar">
        <?php echo strtoupper(substr($user['nomusuario'],0,1)); ?>
    </div>

    <div class="perfil-info">
        <h2><?php echo $user['nomusuario']; ?></h2>
        <p><?php echo $user['email']; ?></p>
    </div>

</div>

<!-- TARJETA SALUDO -->
<div class="perfil-saludo">
    🎮 Hola <?php echo $user['nomusuario']; ?>
</div>

<!-- MENU -->
<div class="perfil-menu">

    <a href="usuario.php" class="perfil-item">🏠 Inicio</a>
    <a href="buscar.php" class="perfil-item">🔎 Buscar</a>
    <a href="carrito.php" class="perfil-item">🛒 Mis compras</a>
    <a href="vender.php" class="perfil-item">💰 Vender</a>
    <a href="ayuda.php" class="perfil-item">❓ Ayuda</a>