<?php
include_once("conexionPDO.php");
session_start();

/* ========================= */
/* VALIDAR ADMIN */
/* ========================= */
if(!isset($_SESSION['rol_id']) || $_SESSION['rol_id'] != 1){
    header("Location: login.php");
    exit();
}

$conexion = (new Database())->conectar();

/* ========================= */
/* ELIMINAR */
/* ========================= */
if(isset($_GET['eliminar']) && isset($_GET['tabla'])){
    $id = $_GET['eliminar'];
    $tabla = $_GET['tabla'];

    if($tabla == "usuarios"){
        $stmt = $conexion->prepare("DELETE FROM usuarios WHERE id = ?");
    } elseif($tabla == "productos"){
        $stmt = $conexion->prepare("DELETE FROM productos WHERE id_producto = ?");
    }

    $stmt->execute([$id]);
    header("Location: administrador.php");
    exit();
}

/* ========================= */
/* CONSULTAS */
/* ========================= */
$usuarios = $conexion->query("SELECT * FROM usuarios")->fetchAll(PDO::FETCH_ASSOC);
$productos = $conexion->query("SELECT * FROM productos")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Administrador</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<nav class="navbar">
    <div class="logo">ADMIN PANEL</div>

    <div>
        <a href="administrador.php" class="login-btn">🏠 VOLVER</a>
        <a href="cerrar.php" class="login-btn">🚪 SALIR</a>
    </div>
</nav>

<h2>GESTIÓN DE USUARIOS</h2>

<div class="products">

<?php foreach($usuarios as $u): ?>
<div class="card">

<div class="title"><?php echo $u['nomusuario']; ?></div>

<div>Email: <?php echo $u['email']; ?></div>
<div>Rol: <?php echo ($u['rol_id']==1?'Admin':'Usuario'); ?></div>

<div class="acciones">
<a href="?eliminar=<?php echo $u['id']; ?>&tabla=usuarios" class="btn-eliminar">🗑️ ELIMINAR</a>
</div>

</div>
<?php endforeach; ?>

</div>

<h2>GESTIÓN DE PRODUCTOS</h2>

<div class="products">

<?php foreach($productos as $p): ?>
<div class="card">

<div class="card-img">
<img src="imagenes/<?php echo $p['imagen']; ?>">
</div>

<div class="title"><?php echo $p['nombre']; ?></div>

<div class="price">$ <?php echo number_format($p['precio'],0,',','.'); ?></div>

<div>ID: <?php echo $p['id_producto']; ?></div>

<div class="acciones">
<a href="?eliminar=<?php echo $p['id_producto']; ?>&tabla=productos" class="btn-eliminar">🗑️ ELIMINAR</a>
<a href="editar_producto.php?id=<?php echo $p['id_producto']; ?>" class="btn-editar">✏️ EDITAR</a>
</div>

</div>
<?php endforeach; ?>

</div>

</body>
</html>