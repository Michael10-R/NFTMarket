<?php
include_once("conexionPDO.php");
session_start();

$contenedorPDO = (new Database())->conectar();

if(isset($_POST['insertar']))
{
    $rol = 2;

    $contenedor = $contenedorPDO->prepare(
    "INSERT INTO usuarios(nomusuario,clave,email,rol_id) VALUES (?,?,?,?)");

    $contenedor->execute([
        $_POST['usuario'],
        password_hash($_POST['clave'], PASSWORD_DEFAULT),
        $_POST['email'],
        $rol
    ]);

    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Registro</title>
<link rel="icon" type="imagenes/png" href="imagenes/logo.png">
<link rel="stylesheet" href="style.css">

<script>
function mostrarContrasena(){
    document.getElementById("contrasena").type="text";
}

function ocultarContrasena(){
    document.getElementById("contrasena").type="password";
}
</script>

</head>

<body>

<div class="modal">

<a href="home.php" class="back-home">←INICIO</a>

<div class="panel-container">

<h2 class="titulo">REGISTRO</h2>

<form method="POST" class="panel-form">

<div class="panel-item">
<label>Usuario</label>
<input type="text" name="usuario" required placeholder="Ingrese Usuario" pattern="[a-zA-Z]{1,10}">
</div>

<div class="panel-item password-box">
<label>Contraseña</label>

<input type="password" id="contrasena" name="clave" required placeholder="Ingrese clave">

<img 
src="imagenes/ojocerrado.png" 
class="ojo"
onmousedown="mostrarContrasena()" 
onmouseup="ocultarContrasena()">
</div>

<div class="panel-item">
<label>Email</label>
<input type="email" name="email" required placeholder="Ingrese email">
</div>

<button type="submit" name="insertar" class="panel-btn">
Crear Registro
</button>

</form>

</div>

</div>

</body>
</html>