<?php
session_start();

if(!isset($_SESSION['id_usuario'])){
    header("Location: login.php");
    exit();
}

$mensaje = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $nombre = $_SESSION['nomusuario'];
    $email = $_SESSION['email'];
    $asunto = $_POST['asunto'];
    $mensaje_user = $_POST['mensaje'];

    /* 🔥 SIMULACIÓN ENVÍO (XAMPP) */
    $archivo = "mensajes.txt";

    $contenido = "-------------------------\n";
    $contenido .= "Usuario: $nombre\n";
    $contenido .= "Email: $email\n";
    $contenido .= "Asunto: $asunto\n";
    $contenido .= "Mensaje: $mensaje_user\n";
    $contenido .= "Fecha: ".date("Y-m-d H:i:s")."\n";

    file_put_contents($archivo, $contenido, FILE_APPEND);

    $mensaje = "✅ Mensaje enviado correctamente";
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Ayuda</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<a href="perfil_usuario.php" class="back-home">← VOLVER</a>

<div class="ayuda-container">

    <form method="POST" class="ayuda-form">

        <h2 class="titulo">SOPORTE / AYUDA</h2>

        <?php if($mensaje): ?>
            <p class="mensaje-ok"><?php echo $mensaje; ?></p>
        <?php endif; ?>

        <div class="panel-item">
            <label>Usuario</label>
            <input type="text" value="<?php echo $_SESSION['nomusuario']; ?>" disabled>
        </div>

        <div class="panel-item">
            <label>Email</label>
            <input type="text" value="<?php echo $_SESSION['email']; ?>" disabled>
        </div>

        <div class="panel-item">
            <label>Asunto</label>
            <input type="text" name="asunto" required>
        </div>

        <div class="panel-item">
            <label>Mensaje</label>
            <textarea name="mensaje" rows="5" required></textarea>
        </div>

        <button class="panel-btn">ENVIAR</button>

    </form>

</div>

</body>
</html>