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
/* AGREGAR AL CARRITO */
/* ========================= */
if(isset($_POST['agregar_carrito'])){

    $id_producto = $_POST['id_producto'];
    $id_usuario = $_SESSION['rol_id'];

    $stmt = $conexion->prepare("SELECT * FROM carrito WHERE id_usuario = ? AND id_producto = ?");
    $stmt->execute([$id_usuario, $id_producto]);

    if($stmt->rowCount() > 0){
        $stmt = $conexion->prepare("UPDATE carrito SET cantidad = cantidad + 1 WHERE id_usuario = ? AND id_producto = ?");
        $stmt->execute([$id_usuario, $id_producto]);
    } else {
        $stmt = $conexion->prepare("INSERT INTO carrito (id_usuario, id_producto, cantidad) VALUES (?,?,1)");
        $stmt->execute([$id_usuario, $id_producto]);
    }
}

/* ========================= */
/* GENERAR ID PRODUCTO */
/* ========================= */
function generarIdProducto($conexion){
    do {
        $id = rand(100, 999);
        $stmt = $conexion->prepare("SELECT COUNT(*) FROM productos WHERE id_producto = ?");
        $stmt->execute([$id]);
        $existe = $stmt->fetchColumn();
    } while($existe > 0);

    return $id;
}

/* ========================= */
/* ELIMINAR PRODUCTO */
/* ========================= */
if(isset($_GET['eliminar'])){
    $idEliminar = $_GET['eliminar'];

    $stmt = $conexion->prepare("DELETE FROM productos WHERE id_producto = ? AND id_usu_ven = ?");
    $stmt->execute([$idEliminar, $id_usuario]);

    header("Location: vender.php");
    exit();
}

/* ========================= */
/* CREAR PRODUCTO */
/* ========================= */
if(isset($_POST['crear'])){

    $imagenNombre = "";

    if(isset($_FILES['imagen_file']) && $_FILES['imagen_file']['error'] == 0){
        $carpeta = "imagenes/";
        $imagenNombre = time() . "_" . $_FILES['imagen_file']['name'];
        move_uploaded_file($_FILES['imagen_file']['tmp_name'], $carpeta . $imagenNombre);
    }

    $id_producto = generarIdProducto($conexion);

    $stmt = $conexion->prepare("
        INSERT INTO productos 
        (id_producto, id_usu_ven, nombre, descripcion, precio, imagen, stock, estado, videojuego, armas, trajes, vehiculos)
        VALUES (?,?,?,?,?,?,?,?,?,?,?,?)
    ");

    $stmt->execute([
        $id_producto,
        $id_usuario,
        $_POST['nombre'],
        $_POST['descripcion'],
        $_POST['precio'],
        $imagenNombre,
        $_POST['stock'],
        $_POST['estado'],
        $_POST['videojuego'] ?? '',
        $_POST['armas'] ?? '',
        $_POST['trajes'] ?? '',
        $_POST['vehiculos'] ?? ''
    ]);
}

/* ========================= */
/* FILTRO */
/* ========================= */
$filtro = $_GET['videojuego'] ?? '';

if($filtro){
    $stmt = $conexion->prepare("SELECT * FROM productos WHERE id_usu_ven = ? AND videojuego = ? ORDER BY id DESC");
    $stmt->execute([$id_usuario, $filtro]);
}else{
    $stmt = $conexion->prepare("SELECT * FROM productos WHERE id_usu_ven = ? ORDER BY id DESC");
    $stmt->execute([$id_usuario]);
}

$productos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Panel de Ventas</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<a href="perfil_usuario.php" class="back-home">←VOLVER</a>

<div class="panel-container">

<h2 class="titulo">CREAR PRODUCTO</h2>

<form method="POST" enctype="multipart/form-data" class="panel-form">

<div class="panel-item">
<label>Nombre</label>
<input type="text" name="nombre" required>
</div>

<div class="panel-item">
<label>Descripción</label>
<textarea name="descripcion"></textarea>
</div>

<div class="panel-item">
<label>Precio</label>
<input type="number" name="precio" required>
</div>

<div class="panel-item">
<label>Stock</label>
<input type="number" name="stock" required>
</div>

<div class="panel-item">
<label>Imagen</label>
<input type="file" name="imagen_file">
</div>

<div class="panel-item">
<label>Estado</label>
<select name="estado">
<option>Disponible</option>
<option>Agotado</option>
<option>Pre Orden</option>
</select>
</div>

<div class="panel-item">
<label>Videojuego</label>
<select name="videojuego">
<option value="">Todos</option>
<option>Call of Duty</option>
<option>Minecraft</option>
<option>Fortnite</option>
</select>
</div>

<button class="panel-btn" name="crear">Crear Producto</button>

</form>

<!-- ========================= -->
<!-- FILTRO -->
<!-- ========================= -->

<h2 class="titulo">FILTRAR</h2>

<form method="GET" class="panel-form">

<div class="panel-item">
<select name="videojuego">
<option value="">Todos</option>
<option>Call of Duty</option>
<option>Minecraft</option>
<option>Fortnite</option>
</select>
</div>

<button class="panel-btn">Filtrar</button>

</form>

<!-- ========================= -->
<!-- PRODUCTOS -->
<!-- ========================= -->

<h2 class="titulo">MIS PRODUCTOS</h2>

<div class="products">

<?php foreach($productos as $p): ?>

<div class="card">

<div class="card-img">
<img src="imagenes/<?php echo $p['imagen']; ?>">
</div>

<div class="title"><?php echo $p['nombre']; ?></div>

<div class="price">$ <?php echo number_format($p['precio'],0,',','.'); ?></div>

<div class="stock <?php echo ($p['stock']>0?'disponible':'preorden'); ?>">
<?php echo ($p['stock']>0?'✔ En stock':'Pre Orden'); ?>
</div>

<div class="estado"><?php echo $p['estado']; ?></div>

<div class="card-id">ID: <?php echo $p['id_producto']; ?></div>

<div class="acciones">

<a href="?eliminar=<?php echo $p['id_producto']; ?>" class="btn-eliminar">BORRAR</a>

<a href="editar.php?id=<?php echo $p['id_producto']; ?>" class="btn-editar">EDITAR</a>

</div>

</div>

<?php endforeach; ?>

</div>

</div>

</body>
</html>