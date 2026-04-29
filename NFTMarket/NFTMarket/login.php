<?php
include_once("conexionPDO.php");
session_start();

/* ========================= */
/* REDIRECCIÓN SI YA INICIÓ */
/* ========================= */
if (isset($_SESSION['id_usuario'])) {

    if($_SESSION['rol_id'] == 1){
        header('Location: administrador.php');
        exit();
    } else {
        header('Location: usuario.php');
        exit();
    }
}

/* ========================= */
/* LOGIN */
/* ========================= */
if (isset($_POST['nombreusuario']) && isset($_POST['contrasena'])) {

    $username = $_POST['nombreusuario'];
    $passwordIngresado = $_POST['contrasena'];

    $conexion = (new Database())->conectar();

    $stmt = $conexion->prepare("SELECT * FROM usuarios WHERE nomusuario = :nombreusuario LIMIT 1");
    $stmt->execute(['nombreusuario' => $username]);

    $usuarioBD = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($usuarioBD) {

        if (password_verify($passwordIngresado, $usuarioBD['clave'])) {

            $_SESSION['id_usuario'] = $usuarioBD['id'];
            $_SESSION['nomusuario'] = $usuarioBD['nomusuario'];
            $_SESSION['rol_id'] = $usuarioBD['rol_id'];
            $_SESSION['email'] = $usuarioBD['email'];

            if ($usuarioBD['rol_id'] == 1) {
                header('Location: administrador.php');
                exit();
            } else {
                header('Location: usuario.php');
                exit();
            }

        } else {
            echo '<p class="error-msg">❌ Contraseña incorrecta.</p>';
        }

    } else {
        echo '<p class="error-msg">❌ Usuario no encontrado.</p>';
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Login</title>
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

<a href="home.php" class="back-home">← INICIO</a>

<div class="panel-container">

<form class="panel-form" method="POST">

<h2 class="titulo">INICIAR SESIÓN</h2>

<div class="panel-item">
<label>Usuario</label>
<input type="text" name="nombreusuario" required>
</div>

<div class="panel-item">
<label>Contraseña</label>
<input id="contrasena" type="password" name="contrasena" required>
</div>

<div class="acciones-login">
<button class="panel-btn" type="submit">Iniciar Sesión</button>
<a href="registro.php" class="login-btn">Registrarse</a>
</div>

</form>

</div>

</div>

</body>
</html>