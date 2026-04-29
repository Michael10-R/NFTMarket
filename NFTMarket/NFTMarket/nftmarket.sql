-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 08-04-2026 a las 01:33:36
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `nftmarket`
--
CREATE DATABASE IF NOT EXISTS `nftmarket` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `nftmarket`;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `carrito`
--

CREATE TABLE `carrito` (
  `id` int(11) NOT NULL,
  `id_usuario` int(11) DEFAULT NULL,
  `id_producto` int(11) DEFAULT NULL,
  `cantidad` int(11) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `carrito`
--

INSERT INTO `carrito` (`id`, `id_usuario`, `id_producto`, `cantidad`) VALUES
(18, 2, 6, 1),
(19, 2, 3, 1),
(20, 2, 4, 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `productos`
--

CREATE TABLE `productos` (
  `id` int(11) NOT NULL,
  `nombre` varchar(150) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `precio` decimal(10,2) NOT NULL,
  `precio_anterior` decimal(10,2) DEFAULT NULL,
  `imagen` varchar(255) NOT NULL,
  `stock` int(11) DEFAULT 0,
  `estado` varchar(20) DEFAULT 'Disponible',
  `videojuego` varchar(100) NOT NULL,
  `armas` varchar(100) NOT NULL,
  `trajes` varchar(100) NOT NULL,
  `vehiculos` varchar(100) NOT NULL,
  `id_usu_ven` int(100) NOT NULL,
  `id_producto` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `productos`
--

INSERT INTO `productos` (`id`, `nombre`, `descripcion`, `precio`, `precio_anterior`, `imagen`, `stock`, `estado`, `videojuego`, `armas`, `trajes`, `vehiculos`, `id_usu_ven`, `id_producto`) VALUES
(1, 'Tarjeta RX 9060 XT 16GB', 'Tarjeta gráfica AMD 16GB', 213000.00, NULL, '1.jpg', 0, 'Pre Orden', '', '', '', '', 0, 0),
(2, 'HP Victus Ryzen 7 RTX 4050', 'Laptop Gaming 16GB RAM', 3160000.00, 4020000.00, '2.jpg', 0, 'Pre Orden', '', '', '', '', 0, 0),
(3, 'Nintendo Switch OLED', 'Consola 64GB Blanco', 1260000.00, NULL, '3.jpg', 10, 'Disponible', '', '', '', '', 0, 0),
(4, 'Tarjeta RX 9070 XT 16GB', 'Tarjeta gráfica AMD 16GB GDDR6 alto rendimiento', 2450000.00, 2690000.00, '4.jpg', 5, 'Disponible', '', '', '', '', 0, 0),
(5, 'RTX 4060 Ti 8GB', 'Tarjeta gráfica NVIDIA 8GB GDDR6', 1980000.00, 2200000.00, '5.jpg', 3, 'Disponible', '', '', '', '', 0, 0),
(6, 'Laptop ASUS TUF F15 RTX 4050', 'Laptop gamer 16GB RAM - 512GB SSD', 3490000.00, 3790000.00, '6.png', 2, 'Disponible', '', '', '', '', 0, 0),
(7, 'HP Victus Ryzen 5 RTX 3050', 'Laptop gamer 16GB RAM - 512GB SSD', 2890000.00, NULL, '7.jpg', 0, 'Pre Orden', '', '', '', '', 0, 0),
(8, 'Nintendo Switch OLED Blanco', 'Consola 64GB versión OLED', 1260000.00, NULL, '8.jpg', 10, 'Disponible', '', '', '', '', 0, 0),
(9, 'PlayStation 5 Slim 1TB', 'Consola Sony nueva versión Slim', 2890000.00, 3050000.00, 'ps5slim.jpg', 4, 'Disponible', '', '', '', '', 0, 0),
(10, 'Xbox Series X 1TB', 'Consola Microsoft 4K 120FPS', 2790000.00, NULL, 'xboxseriesx.jpg', 6, 'Disponible', '', '', '', '', 0, 0),
(11, 'Monitor Gamer 27\" 165Hz', 'Monitor Full HD 165Hz 1ms', 980000.00, 1150000.00, 'monitor27.jpg', 8, 'Disponible', '', '', '', '', 0, 0),
(12, 'SSD NVMe 1TB Gen4', 'Disco sólido 1TB ultra rápido', 420000.00, 480000.00, 'ssd1tb.jpg', 15, 'Disponible', '', '', '', '', 0, 0),
(13, 'Teclado Mecánico RGB Red Switch', 'Teclado gamer retroiluminado RGB switches rojos', 350000.00, 420000.00, 'teclado_rgb.jpg', 12, 'Disponible', '', '', '', '', 0, 0),
(14, 'Mouse Gamer 16000 DPI RGB', 'Mouse ergonómico con sensor óptico 16000 DPI', 180000.00, NULL, 'mouse_rgb.jpg', 20, 'Disponible', '', '', '', '', 0, 0),
(15, 'Audífonos Gamer 7.1 Surround', 'Headset gamer con micrófono y sonido envolvente', 290000.00, 340000.00, 'headset_gamer.jpg', 7, 'Disponible', '', '', '', '', 0, 0),
(17, 'Monster Energy X Call of Duty:', 'Zero Chill Operator Skin (DLC) Official Website Código de GLOBAL', 23000.00, NULL, '1774403260_img6.jpg', 2, 'Disponible', 'Call of Duty', '', 'Proteccion', '', 2, 369),
(19, 'Monster Energy X Call of Duty:', 'Inner Beast Weapon Blueprint (DLC) Official Website Código de GLOBAL', 453000.00, NULL, '1774404243_img5.jpg', 3, 'Disponible', 'Call of Duty', 'Corto Alcance', '', '', 2, 208),
(20, 'Monster Energy X Call of Duty:', 'Zero Chill Operator Skin (DLC) Official Website Código de GLOBAL', 23000.00, NULL, '1774403957_img6.jpg', 2, 'Disponible', 'Call of Duty', '', 'Proteccion', '', 2, 599),
(21, 'Tarjeta RX 9060 XT 16GB', 'Tarjeta gráfica AMD 16GB', 213000.00, NULL, '1.jpg', 0, 'Pre Orden', '', '', '', '', 0, 0);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `roles`
--

CREATE TABLE `roles` (
  `id` int(11) NOT NULL,
  `nombre` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `roles`
--

INSERT INTO `roles` (`id`, `nombre`) VALUES
(1, 'administrador'),
(2, 'usuario');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `nomusuario` varchar(50) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `clave` varchar(255) NOT NULL,
  `rol_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `nomusuario`, `email`, `clave`, `rol_id`) VALUES
(1, 'admin', 'admin@nft.com', '$2y$10$lGZV/Q6p/vqs.tHKz5D1qeDHhBS/wQWLxpr/JsxUfEaFBgpnfnKwC', 1),
(2, 'juan', 'juan@nft.com', '$2y$10$lGZV/Q6p/vqs.tHKz5D1qeDHhBS/wQWLxpr/JsxUfEaFBgpnfnKwC', 2);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `carrito`
--
ALTER TABLE `carrito`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `id_usuario` (`id_usuario`,`id_producto`),
  ADD UNIQUE KEY `id_usuario_2` (`id_usuario`,`id_producto`),
  ADD UNIQUE KEY `id_usuario_3` (`id_usuario`,`id_producto`);

--
-- Indices de la tabla `productos`
--
ALTER TABLE `productos`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nombre` (`nombre`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD KEY `rol_id` (`rol_id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `carrito`
--
ALTER TABLE `carrito`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT de la tabla `productos`
--
ALTER TABLE `productos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT de la tabla `roles`
--
ALTER TABLE `roles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD CONSTRAINT `usuarios_ibfk_1` FOREIGN KEY (`rol_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
