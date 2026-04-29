<?php
include_once("conexionPDO.php");
session_start();

if(!isset($_SESSION['rol_id'])){
    header("Location: login.php");
    exit();
}

$database = new Database();
$conexion = $database->conectar();

$id_usuario = $_SESSION['rol_id'];

/* ========================= */
/* OBTENER PRODUCTO */
/* ========================= */
if(!isset($_GET['id'])){
    header("Location: vender.php");
    exit();
}

$id_producto = $_GET['id'];

$stmt = $conexion->prepare("SELECT * FROM productos WHERE id_producto = ? AND id_usu_ven = ?");
$stmt->execute([$id_producto, $id_usuario]);
$producto = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$producto){
    echo "Producto no encontrado";
    exit();
}

/* ========================= */
/* ACTUALIZAR PRODUCTO */
/* ========================= */
if(isset($_POST['actualizar'])){

    $imagenNombre = $producto['imagen'];

    // Si sube nueva imagen
    if(isset($_FILES['imagen_file']) && $_FILES['imagen_file']['error'] == 0){
        $carpeta = "imagenes/";
        $imagenNombre = time() . "_" . $_FILES['imagen_file']['name'];
        move_uploaded_file($_FILES['imagen_file']['tmp_name'], $carpeta . $imagenNombre);
    }

    $stmt = $conexion->prepare("
        UPDATE productos SET
        nombre = ?,
        descripcion = ?,
        precio = ?,
        imagen = ?,
        stock = ?,
        estado = ?,
        videojuego = ?,
        armas = ?,
        trajes = ?,
        vehiculos = ?
        WHERE id_producto = ? AND id_usu_ven = ?
    ");

    $stmt->execute([
        $_POST['nombre'],
        $_POST['descripcion'],
        $_POST['precio'],
        $imagenNombre,
        $_POST['stock'],
        $_POST['estado'],
        $_POST['videojuego'],
        $_POST['armas'] ?? '',
        $_POST['trajes'] ?? '',
        $_POST['vehiculos'] ?? '',
        $id_producto,
        $id_usuario
    ]);

    header("Location: vender.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Editar Producto</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<a href="vender.php" class="back-home">← VOLVER</a>

<div class="panel-container">

<h2 class="titulo">EDITAR PRODUCTO</h2>

<form method="POST" enctype="multipart/form-data" class="panel-form">

<div class="panel-item">
<label>Nombre</label>
<input type="text" name="nombre" value="<?php echo htmlspecialchars($producto['nombre']); ?>" required>
</div>

<div class="panel-item">
<label>Descripción</label>
<textarea name="descripcion"><?php echo htmlspecialchars($producto['descripcion']); ?></textarea>
</div>

<div class="panel-item">
<label>Precio</label>
<input type="number" name="precio" value="<?php echo $producto['precio']; ?>" required>
</div>

<div class="panel-item">
<label>Stock</label>
<input type="number" name="stock" value="<?php echo $producto['stock']; ?>" required>
</div>

<div class="panel-item">
<label>Imagen actual</label>
<img src="imagenes/<?php echo $producto['imagen']; ?>" width="120">
</div>

<div class="panel-item">
<label>Cambiar imagen</label>
<input type="file" name="imagen_file">
</div>

<div class="panel-item">
<label>Estado</label>
<select name="estado">
    <option <?php if($producto['estado']=="Disponible") echo "selected"; ?>>Disponible</option>
    <option <?php if($producto['estado']=="Agotado") echo "selected"; ?>>Agotado</option>
    <option <?php if($producto['estado']=="Pre Orden") echo "selected"; ?>>Pre Orden</option>
</select>
</div>

<div class="panel-item">
<label>Videojuego</label>
<select name="videojuego">
    <option <?php if($producto['videojuego']=="Call of Duty") echo "selected"; ?>>Call of Duty</option>
    <option <?php if($producto['videojuego']=="Minecraft") echo "selected"; ?>>Minecraft</option>
    <option <?php if($producto['videojuego']=="Fortnite") echo "selected"; ?>>Fortnite</option>
</select>
</div>

<div class="grid-2">

<div class="panel-item">
<label>Armas</label>
<select name="armas">
<option value="">N/A</option>
<option <?php if($producto['armas']=="Cuchillos") echo "selected"; ?>>Cuchillos</option>
<option <?php if($producto['armas']=="Corto Alcance") echo "selected"; ?>>Corto Alcance</option>
<option <?php if($producto['armas']=="Largo Alcance") echo "selected"; ?>>Largo Alcance</option>
</select>
</div>

<div class="panel-item">
<label>Trajes</label>
<select name="trajes">
<option value="">N/A</option>
<option <?php if($producto['trajes']=="Camuflaje") echo "selected"; ?>>Camuflaje</option>
<option <?php if($producto['trajes']=="Exoesqueleto") echo "selected"; ?>>Exoesqueleto</option>
<option <?php if($producto['trajes']=="Proteccion") echo "selected"; ?>>Proteccion</option>
</select>
</div>

<div class="panel-item">
<label>Vehículos</label>
<select name="vehiculos">
<option value="">N/A</option>
<option <?php if($producto['vehiculos']=="Terrestres") echo "selected"; ?>>Terrestres</option>
<option <?php if($producto['vehiculos']=="Acuaticos") echo "selected"; ?>>Acuaticos</option>
<option <?php if($producto['vehiculos']=="Aereos") echo "selected"; ?>>Aereos</option>
</select>
</div>

</div>

<button class="panel-btn" name="actualizar">
Actualizar Producto
</button>

</form>

</div>

</body>
</html>