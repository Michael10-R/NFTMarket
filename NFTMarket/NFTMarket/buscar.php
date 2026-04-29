<?php
require 'conexionPDO.php';

$db = new Database();
$conexion = $db->conectar();

/* Inicialización */
$busqueda = "";

/* Validación */
if (isset($_GET['buscar']) && !empty($_GET['buscar'])) {
    $busqueda = $_GET['buscar'];
}

/* Consulta */
$sql = "SELECT * FROM productos WHERE nombre LIKE :busqueda1 OR descripcion LIKE :busqueda2";
$stmt = $conexion->prepare($sql);
$stmt->execute([
    ':busqueda1' => "%$busqueda%",
    ':busqueda2' => "%$busqueda%"
]);

$resultados = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Buscar - SkinMarket</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<!-- Botón volver -->
<a href="perfil_usuario.php" class="back-home">←VOLVER</a>

<h2>BUSCAR PRODUCTOS</h2>

<!-- Caja de búsqueda -->
<div class="admin-panel">
    <div class="admin-box">

        <form method="GET">
            <input type="text" name="buscar" placeholder="Buscar producto..." 
            value="<?php echo htmlspecialchars($busqueda); ?>">

            <button>Buscar</button>
        </form>

    </div>
</div>

<!-- Resultados -->
<div class="products">

<?php if (count($resultados) > 0): ?>

    <?php foreach ($resultados as $row): ?>

        <div class="card">

            <div class="card-img">
                <img src="imagenes/<?php echo $row['imagen']; ?>" alt="">
            </div>

            <div class="title"><?php echo $row['nombre']; ?></div>

            <div class="descripcion">
                <?php echo $row['descripcion']; ?>
            </div>

            <div class="price">
                $<?php echo number_format($row['precio'], 0, ',', '.'); ?>
            </div>

            <?php if ($row['precio_anterior']): ?>
                <div class="old-price">
                    $<?php echo number_format($row['precio_anterior'], 0, ',', '.'); ?>
                </div>
            <?php endif; ?>

            <div class="stock">
                <?php if ($row['estado'] == "Disponible"): ?>
                    <span class="disponible">
                        Disponible (<?php echo $row['stock']; ?>)
                    </span>
                <?php else: ?>
                    <span class="preorden">Pre Orden</span>
                <?php endif; ?>
            </div>

            <button class="button">Comprar</button>

        </div>

    <?php endforeach; ?>

<?php else: ?>

    <p style="text-align:center;">No se encontraron productos</p>

<?php endif; ?>

</div>

</body>
</html>