<?php
include 'conexionPDO.php';
session_start();

/* VALIDAR SESION */
if (!isset($_SESSION['id_usuario']) || $_SESSION['rol_id'] != 2) {
    header('Location: login.php');
    exit();
}

$db = new Database();
$conexion = $db->conectar();
$id_usuario = $_SESSION['id_usuario'];

/* ========================= */
/* AGREGAR AL CARRITO */
/* ========================= */
if(isset($_POST['agregar_carrito'])){

    $id_producto = $_POST['id_producto'];

    if(!is_numeric($id_producto)){
        exit("Error producto");
    }

    $sql = "INSERT INTO carrito (id_usuario, id_producto, cantidad)
            VALUES (?, ?, 1)
            ON DUPLICATE KEY UPDATE cantidad = cantidad + 1";

    $stmt = $conexion->prepare($sql);
    $stmt->execute([$id_usuario, $id_producto]);

    header("Location: usuario.php");
    exit();
}

/* ========================= */
/* FILTROS */
/* ========================= */
$where = [];
$params = [];
$titulo = "Productos";

if(isset($_GET['videojuego'])){
    $where[] = "videojuego = :videojuego";
    $params[':videojuego'] = $_GET['videojuego'];
}

if(isset($_GET['armas'])){
    $where[] = "armas = :armas";
    $params[':armas'] = $_GET['armas'];
}

if(isset($_GET['trajes'])){
    $where[] = "trajes = :trajes";
    $params[':trajes'] = $_GET['trajes'];
}

if(isset($_GET['vehiculos'])){
    $where[] = "vehiculos = :vehiculos";
    $params[':vehiculos'] = $_GET['vehiculos'];
}

/* CONSULTA */
$sql = "SELECT * FROM productos";

if(count($where)>0){
    $sql .= " WHERE " . implode(" AND ", $where);
}

$stmt = $conexion->prepare($sql);
$stmt->execute($params);
$productos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Usuario</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<nav class="navbar">
    <a href="usuario.php" class="logo">NFTMARKET</a>

    <ul>
        <li>
            <a href="#">VIDEOJUEGO ▼</a>
            <div class="dropdown">
                <a href="usuario.php?videojuego=callofduty">Call of Duty</a>
                <a href="usuario.php?videojuego=fortnite">Fortnite</a>
                <a href="usuario.php?videojuego=freefire">Free Fire</a>
                <a href="usuario.php?videojuego=LOL">LOL</a>
            </div>
        </li>

        <li>
            <a href="#">ARMAS ▼</a>
            <div class="dropdown">
                <a href="usuario.php?armas=CUCHILLOS">Cuchillos</a>
                <a href="usuario.php?armas=CORTO ALCANCE">Corto</a>
                <a href="usuario.php?armas=LARGO ALCANCE">Largo</a>
            </div>
        </li>

        <li>
            <a href="#">TRAJES ▼</a>
            <div class="dropdown">
                <a href="usuario.php?trajes=camuflaje">Camuflaje</a>
                <a href="usuario.php?trajes=exoesqueleto">Exoesqueleto</a>
                <a href="usuario.php?trajes=proteccion">Protección</a>
            </div>
        </li>

        <li>
            <a href="#">VEHICULOS ▼</a>
            <div class="dropdown">
                <a href="usuario.php?vehiculos=terrestres">Terrestres</a>
                <a href="usuario.php?vehiculos=acuaticos">Acuáticos</a>
                <a href="usuario.php?vehiculos=aereos">Aéreos</a>
            </div>
        </li>
    </ul>

    <div class="nav-buttons">
        <a href="carrito.php" class="nav-btn">🛒</a>
        <a href="perfil_usuario.php" class="nav-btn">Perfil</a>
        <a href="cerrar.php" class="nav-btn logout-btn">🚪 Salir</a>
    </div>
</nav>

<!-- CARRUSEL -->
<div class="carousel">

    <div class="slides">
        <div class="slide active">
            <img src="imagenes/slide1.jpeg" alt="">
            <div class="caption">Compra y vende skins 🔥</div>
        </div>

        <div class="slide">
            <img src="imagenes/slide2.jpeg" alt="">
            <div class="caption">Ofertas increíbles ⚡</div>
        </div>

        <div class="slide">
            <img src="imagenes/slide3.jpeg" alt="">
            <div class="caption">Equípate como un PRO 🎮</div>
        </div>
    </div>

    <button class="prev">&#10094;</button>
    <button class="next">&#10095;</button>

    <div class="indicators">
        <span class="dot active"></span>
        <span class="dot"></span>
        <span class="dot"></span>
    </div>

</div>

<h2 class="titulo"><?php echo $titulo; ?></h2>

<div class="products">

<?php foreach($productos as $producto): ?>

<div class="card">

    <?php if($producto['precio_anterior']): ?>
        <div class="discount">Oferta</div>
    <?php endif; ?>

    <div class="card-img">
        <img src="imagenes/<?php echo $producto['imagen']; ?>">
    </div>

    <div class="title">
        <?php echo htmlspecialchars($producto['nombre']); ?>
    </div>

    <?php if($producto['precio_anterior']): ?>
        <div class="old-price">
            $ <?php echo number_format($producto['precio_anterior'],0,',','.'); ?>
        </div>
    <?php endif; ?>

    <div class="price">
        $ <?php echo number_format($producto['precio'],0,',','.'); ?>
    </div>

    <form method="POST">
        <input type="hidden" name="id_producto" value="<?php echo $producto['id']; ?>">
        <button class="panel-btn" type="submit" name="agregar_carrito">
            AGREGAR AL CARRITO
        </button>
    </form>

    <div class="stock <?php echo ($producto['stock'] > 0) ? 'disponible' : 'preorden'; ?>">
        <?php echo ($producto['stock'] > 0) ? "✔ En stock" : "Pre Orden"; ?>
    </div>

</div>

<?php endforeach; ?>

</div>

</body>
</html>