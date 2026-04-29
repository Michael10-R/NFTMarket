<?php
include_once("conexionPDO.php");
session_start();

if($_SESSION['rol_id'] != 1){
    header("Location: login.php");
    exit();
}

$conexion = (new Database())->conectar();

$id = $_GET['id'];

$stmt = $conexion->prepare("SELECT * FROM productos WHERE id_producto=?");
$stmt->execute([$id]);
$p = $stmt->fetch(PDO::FETCH_ASSOC);

/* ACTUALIZAR */
if(isset($_POST['actualizar'])){
    $stmt = $conexion->prepare("
        UPDATE productos 
        SET nombre=?, precio=?, stock=? 
        WHERE id_producto=?
    ");

    $stmt->execute([
        $_POST['nombre'],
        $_POST['precio'],
        $_POST['stock'],
        $id
    ]);

    header("Location: administrador.php");
}
?>

<form method="POST">
<input name="nombre" value="<?php echo $p['nombre']; ?>">
<input name="precio" value="<?php echo $p['precio']; ?>">
<input name="stock" value="<?php echo $p['stock']; ?>">
<button name="actualizar">Guardar</button>
</form>