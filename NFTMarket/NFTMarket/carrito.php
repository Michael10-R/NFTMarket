<?php
include_once("conexionPDO.php");
session_start();

if(!isset($_SESSION['id_usuario'])){
    header("Location: login.php");
    exit();
}

$conexion = (new Database())->conectar();
$id_usuario = $_SESSION['id_usuario'];

/* ELIMINAR */
if(isset($_GET['eliminar'])){
    $stmt = $conexion->prepare("DELETE FROM carrito WHERE id = ? AND id_usuario = ?");
    $stmt->execute([$_GET['eliminar'], $id_usuario]);
}

/* CONSULTA */
$stmt = $conexion->prepare("
    SELECT c.id, p.nombre, p.precio, p.imagen, c.cantidad
    FROM carrito c
    INNER JOIN productos p ON c.id_producto = p.id
    WHERE c.id_usuario = ?
");
$stmt->execute([$id_usuario]);

$carrito = $stmt->fetchAll(PDO::FETCH_ASSOC);

/* TOTAL */
$total = 0;
foreach($carrito as $item){
    $total += $item['precio'] * $item['cantidad'];
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Carrito</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<a href="usuario.php" class="back-home">← VOLVER</a>

<div class="panel-container">

<h2 class="titulo">MI CARRITO 🛒</h2>

<div class="products">

<?php if(empty($carrito)){ ?>
<p class="empty">Tu carrito está vacío</p>
<?php } ?>

<?php foreach($carrito as $item): ?>

<div class="card">

<div class="card-img">
<img src="imagenes/<?php echo htmlspecialchars($item['imagen']); ?>">
</div>

<div class="title"><?php echo htmlspecialchars($item['nombre']); ?></div>

<div class="price">
$ <?php echo number_format($item['precio'],0,',','.'); ?>
</div>

<div class="cantidad">
Cantidad: <?php echo $item['cantidad']; ?>
</div>

<div class="acciones">
<a href="?eliminar=<?php echo $item['id']; ?>" class="btn-eliminar">🗑️</a>
</div>

</div>

<?php endforeach; ?>

</div>

<h2 class="titulo">
TOTAL: $ <?php echo number_format($total,0,',','.'); ?>
</h2>

<button class="panel-btn">COMPRAR</button>

</div>

</body>
</html>