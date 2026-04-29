<?php
include 'conexionPDO.php';

$db = new Database();
$conexion = $db->conectar();

/* VALIDAR CONEXION */
if(!$conexion){
    die("Error: no se pudo conectar a la base de datos");
}

$where = [];
$params = [];
$titulo = "Todos los productos";

/* FILTROS */
if(isset($_GET['videojuego']) && $_GET['videojuego'] != ""){
    $where[] = "videojuego = :videojuego";
    $params[':videojuego'] = $_GET['videojuego'];
    $titulo = "Videojuego: " . $_GET['videojuego'];
}

if(isset($_GET['armas']) && $_GET['armas'] != ""){
    $where[] = "armas = :armas";
    $params[':armas'] = $_GET['armas'];
    $titulo = "Armas: " . $_GET['armas'];
}

if(isset($_GET['trajes']) && $_GET['trajes'] != ""){
    $where[] = "trajes = :trajes";
    $params[':trajes'] = $_GET['trajes'];
    $titulo = "Trajes: " . $_GET['trajes'];
}

if(isset($_GET['vehiculos']) && $_GET['vehiculos'] != ""){
    $where[] = "vehiculos = :vehiculos";
    $params[':vehiculos'] = $_GET['vehiculos'];
    $titulo = "Vehículos: " . $_GET['vehiculos'];
}

if(isset($_GET['otros']) && $_GET['otros'] != ""){
    $where[] = "otros = :otros";
    $params[':otros'] = $_GET['otros'];
    $titulo = "Otros: " . $_GET['otros'];
}

/* CONSULTA */
$sql = "SELECT * FROM productos";

if(count($where) > 0){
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
<title>Tienda NFT Market</title>
<link rel="icon" href="imagenes/logo.png">
<link rel="stylesheet" href="style.css">
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar">
    <a href="home.php" class="logo">NFTMARKET</a>

    <ul>
        <!-- VIDEOJUEGOS -->
        <li>
            <a href="#">VIDEOJUEGO ▼</a>
            <div class="dropdown">
                <a href="home.php?videojuego=callofduty">Call of Duty</a>
                <a href="home.php?videojuego=fortnite">Fortnite</a>
                <a href="home.php?videojuego=freefire">Free Fire</a>
                <a href="home.php?videojuego=LOL">League of Legends</a>
                <a href="home.php?videojuego=otros">Otros</a>
            </div>
        </li>

        <!-- ARMAS -->
        <li>
            <a href="#">ARMAS ▼</a>
            <div class="dropdown">
                <a href="home.php?armas=CUCHILLOS">Cuchillos</a>
                <a href="home.php?armas=CORTO ALCANCE">Corto Alcance</a>
                <a href="home.php?armas=LARGO ALCANCE">Largo Alcance</a>
            </div>
        </li>

        <!-- TRAJES -->
        <li>
            <a href="#">TRAJES ▼</a>
            <div class="dropdown">
                <a href="home.php?trajes=camuflaje">Camuflaje</a>
                <a href="home.php?trajes=exoesqueleto">Exoesqueleto</a>
                <a href="home.php?trajes=proteccion">Protección</a>
            </div>
        </li>

        <!-- VEHICULOS -->
        <li>
            <a href="#">VEHICULOS ▼</a>
            <div class="dropdown">
                <a href="home.php?vehiculos=terrestres">Terrestres</a>
                <a href="home.php?vehiculos=acuaticos">Acuáticos</a>
                <a href="home.php?vehiculos=aereos">Aéreos</a>
                <a href="home.php?vehiculos=otros">Otros</a>
            </div>
        </li>
    </ul>

    <a href="login.php" class="login-btn">Iniciar Sesión</a>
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

<!-- TITULO -->
<h2><?php echo $titulo; ?></h2>

<!-- PRODUCTOS -->
<div class="products">

<?php foreach($productos as $producto): ?>

<div class="card">

    <?php if($producto['precio_anterior']): ?>
        <div class="discount">Oferta</div>
    <?php endif; ?>

    <div class="card-img">
        <img src="imagenes/<?php echo $producto['imagen']; ?>" alt="">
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

    <button class="button">AGREGAR AL CARRITO</button>

    <div class="stock <?php echo ($producto['stock'] > 0) ? 'disponible' : 'preorden'; ?>">
    <?php 
        if($producto['stock'] > 0){
            echo "✔ En stock";
        } else {
            echo "Pre Orden";
        }
    ?>
    </div>

</div>

<?php endforeach; ?>

</div>

<!-- SCRIPT (ARREGLADO) -->
<script>
document.addEventListener("DOMContentLoaded", function(){

let slides = document.querySelectorAll(".slide");
let dots = document.querySelectorAll(".dot");
let index = 0;

function showSlide(i){
    slides.forEach(s => s.classList.remove("active"));
    dots.forEach(d => d.classList.remove("active"));

    slides[i].classList.add("active");
    dots[i].classList.add("active");
}

document.querySelector(".next").onclick = () => {
    index = (index + 1) % slides.length;
    showSlide(index);
}

document.querySelector(".prev").onclick = () => {
    index = (index - 1 + slides.length) % slides.length;
    showSlide(index);
}

setInterval(() => {
    index = (index + 1) % slides.length;
    showSlide(index);
}, 4000);

});
</script>

</body>
</html>