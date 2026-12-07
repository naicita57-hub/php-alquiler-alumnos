-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 07, 2026 at 11:13 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `xdia`
--
CREATE DATABASE IF NOT EXISTS `xdia` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `xdia`;

-- --------------------------------------------------------

--
-- Table structure for table `alquiler`
--

CREATE TABLE `alquiler` (
  `id` int(10) UNSIGNED NOT NULL,
  `id_usuario` int(10) UNSIGNED NOT NULL,
  `fecha_retiro` date NOT NULL,
  `fecha_devolucion` date NOT NULL,
  `fecha_devolucion_real` date DEFAULT NULL,
  `fecha_pedido` datetime NOT NULL DEFAULT current_timestamp(),
  `monto_total` decimal(10,2) UNSIGNED NOT NULL,
  `estado` tinyint(3) UNSIGNED NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `alquiler`
--

INSERT INTO `alquiler` (`id`, `id_usuario`, `fecha_retiro`, `fecha_devolucion`, `fecha_devolucion_real`, `fecha_pedido`, `monto_total`, `estado`) VALUES
(3, 1, '2026-12-07', '2026-12-15', NULL, '2026-12-07 18:28:02', 112500.00, 1),
(4, 1, '2026-12-07', '2026-12-28', NULL, '2026-12-07 19:10:37', 248200.00, 1);

-- --------------------------------------------------------

--
-- Table structure for table `carreras`
--

CREATE TABLE `carreras` (
  `id` int(10) UNSIGNED NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `imagen` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `carreras`
--

INSERT INTO `carreras` (`id`, `nombre`, `imagen`) VALUES
(1, 'Diseño Gráfico Artístico Digital', 'diseno-portada.webp'),
(2, 'Diseño y Programación Web', 'programacion-portada.webp'),
(3, 'Cine y Nuevos Formatos', 'cine-portada.webp'),
(4, 'Programación de Videojuegos', 'videojuegos-portada.webp'),
(5, 'Diseño Multimedial', 'multi-portada.webp'),
(6, 'Cine de Animación y Posproducción', 'animacion-portada.webp');

-- --------------------------------------------------------

--
-- Table structure for table `categorias`
--

CREATE TABLE `categorias` (
  `id` int(10) UNSIGNED NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `imagen` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categorias`
--

INSERT INTO `categorias` (`id`, `nombre`, `imagen`) VALUES
(1, 'Periféricos', NULL),
(2, 'Tabletas Gráficas', NULL),
(3, 'Cámaras', NULL),
(4, 'Iluminación', NULL),
(5, 'Sonido', NULL),
(6, 'Consolas', NULL),
(7, 'Utensilios Gráficos', NULL),
(8, 'Notebook', NULL),
(9, 'Informática', NULL),
(10, 'Monitores', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `consultas`
--

CREATE TABLE `consultas` (
  `id` int(10) UNSIGNED NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `apellido` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `telefono` varchar(50) NOT NULL,
  `id_producto` int(10) UNSIGNED DEFAULT NULL,
  `id_motivo` int(10) UNSIGNED NOT NULL,
  `comentario` varchar(500) NOT NULL,
  `fecha_creacion` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `detalle_alquiler`
--

CREATE TABLE `detalle_alquiler` (
  `id` int(10) UNSIGNED NOT NULL,
  `id_alquiler` int(10) UNSIGNED NOT NULL,
  `id_producto` int(10) UNSIGNED NOT NULL,
  `precio` decimal(10,2) NOT NULL,
  `cantidad` tinyint(3) UNSIGNED NOT NULL,
  `fecha_retiro` date NOT NULL,
  `fecha_devolucion` date NOT NULL,
  `fecha_devolucion_real` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `detalle_alquiler`
--

INSERT INTO `detalle_alquiler` (`id`, `id_alquiler`, `id_producto`, `precio`, `cantidad`, `fecha_retiro`, `fecha_devolucion`, `fecha_devolucion_real`) VALUES
(4, 3, 1, 12500.00, 1, '2026-12-07', '2026-12-15', NULL),
(5, 4, 2, 9800.00, 1, '2026-12-07', '2026-12-15', NULL),
(6, 4, 12, 20000.00, 1, '2026-12-21', '2026-12-28', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `motivo`
--

CREATE TABLE `motivo` (
  `id` int(10) UNSIGNED NOT NULL,
  `nombre` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `motivo`
--

INSERT INTO `motivo` (`id`, `nombre`) VALUES
(1, 'Consultar disponibilidad de equipos'),
(2, 'Pedir presupuesto por varios días'),
(3, 'Soporte técnico'),
(4, 'Otro motivo');

-- --------------------------------------------------------

--
-- Table structure for table `niveles`
--

CREATE TABLE `niveles` (
  `id` tinyint(3) UNSIGNED NOT NULL,
  `nivel` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `niveles`
--

INSERT INTO `niveles` (`id`, `nivel`) VALUES
(1, 'admin'),
(2, 'usuario');

-- --------------------------------------------------------

--
-- Table structure for table `producto`
--

CREATE TABLE `producto` (
  `id` int(10) UNSIGNED NOT NULL,
  `nombre` varchar(100) DEFAULT NULL,
  `descripcion` text DEFAULT NULL,
  `precio` decimal(10,2) UNSIGNED DEFAULT NULL,
  `stock` int(11) DEFAULT NULL,
  `fecha_ingreso` date NOT NULL,
  `imagen` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `producto`
--

INSERT INTO `producto` (`id`, `nombre`, `descripcion`, `precio`, `stock`, `fecha_ingreso`, `imagen`) VALUES
(1, 'Cámara DSLR Canon EOS 6D Mark ii', 'Kit con lente 18-55mm, 2 baterías y cargador', 12500.00, 5, '2026-02-13', 'canon-6d-mii.webp'),
(2, 'Kit 2 Fresneles GODOX', 'Dos fresneles RGB regulables con dos trípode araña.', 9800.00, 4, '2023-10-15', 'godox-fresneles.webp'),
(3, 'Kit de 3 microfonos dji corbatero', 'Sistema de 3 microfonos inalámbricos para rodaje o entrevistas', 18000.00, 2, '2026-04-17', 'dji-corbatero.webp'),
(4, 'Estabilizador con discos', 'Estabilizador de cámara hasta 4kg con pesas en formato de discos. Incluye funda y manual.', 6000.00, 5, '2026-01-08', 'estabilizador-discos.webp'),
(5, 'Tableta Gráfica WACOM', 'Tableta gráfica con lápiz sensible a 8192 niveles de presión. Incluye funda y manual.', 4000.00, 10, '2022-06-15', 'tg-wacom.webp'),
(6, 'Pantalla Interactiva XP-Pen Artist 16', 'Monitor de dibujo HD de 15.6 pulgadas para ilustración digital y retoque fotográfico directo. Incluye manual de conexión y funda. ', 16000.00, 2, '2025-06-23', 'interactiva-artist-16.webp'),
(7, 'Guía de colores Pantome Formula Guide', 'Muestrario de colores impresos en papel brillante y mate. Incluye caja y funda.', 3000.00, 8, '2022-03-14', 'pantome-guia.webp'),
(8, 'Cortadora de papel rotativa A3', 'Guillotina de precisión para maquetación, armado de fanzines y corte de láminas de entrega. Incluye caja.', 2000.00, 8, '2025-06-15', 'guillotina-a3.webp'),
(9, 'Laptop Lenovo ThinkPad i7 16GB RAM', 'Computadora portátil con softwares de la carrera previamente instalados.', 18000.00, 3, '2026-02-13', 'lenovo-thinkpad-16g.webp'),
(10, 'Monitor secundario portátil 15.6 Full HD', 'Pantalla liviana conectable por USB-C para programar a doble monitor. Incluye cable de conexión, funda y manual.', 6000.00, 6, '2025-02-15', 'monitor-portatil.webp'),
(11, 'Teclado mecánico Keychron K2', 'Teclado compacto a Bluetooth. Incluye caja.', 4000.00, 7, '2025-03-15', 'teclado-keychron.webp'),
(12, 'Casco VR Meta Quest 2', 'Casco VR para testing de prototipos. Incluye caja con todos sus objetos originales.', 20000.00, 1, '2026-02-12', 'meta-quest-2.webp'),
(13, 'Playstation 5 con 2 controles', 'Consola para pruebas de rendimiento, testeos de UX. Incluye caja con todos sus accesorios originales.', 25000.00, 1, '2025-08-19', 'ps5-controles.webp'),
(14, 'Joystick bluetooth Gamepad (PC/Android)', 'Control inalámbrico programable para mapeo e integración de mandos en Unity y Unreal Engine.', 3000.00, 4, '2024-06-19', 'joystick-bt-gamepad.webp'),
(15, 'Mouse ergonómico', 'Mouse ergonómico e inalámbrico Logitech. NO incluye pilas extra.', 2000.00, 2, '2025-09-05', 'mouse-erg-logitech.webp');

-- --------------------------------------------------------

--
-- Table structure for table `producto_x_carrera`
--

CREATE TABLE `producto_x_carrera` (
  `id` int(10) UNSIGNED NOT NULL,
  `id_producto` int(10) UNSIGNED NOT NULL,
  `id_carrera` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `producto_x_carrera`
--

INSERT INTO `producto_x_carrera` (`id`, `id_producto`, `id_carrera`) VALUES
(1, 1, 1),
(2, 1, 3),
(3, 1, 5),
(4, 2, 3),
(5, 2, 5),
(6, 3, 3),
(7, 3, 5),
(8, 3, 6),
(9, 4, 1),
(10, 4, 3),
(11, 4, 5),
(12, 5, 1),
(13, 5, 2),
(14, 5, 5),
(15, 5, 6),
(16, 6, 1),
(17, 6, 5),
(18, 6, 6),
(19, 7, 1),
(20, 7, 5),
(21, 8, 1),
(22, 8, 5),
(23, 9, 1),
(24, 9, 2),
(25, 9, 3),
(26, 9, 5),
(27, 10, 1),
(28, 10, 2),
(29, 10, 3),
(30, 10, 4),
(31, 10, 5),
(32, 10, 6),
(33, 11, 1),
(34, 11, 2),
(35, 11, 3),
(36, 11, 4),
(37, 11, 5),
(38, 11, 6),
(39, 12, 4),
(40, 12, 6),
(41, 13, 4),
(42, 13, 5),
(43, 14, 4),
(44, 14, 5),
(45, 15, 1),
(46, 15, 2),
(47, 15, 3),
(48, 15, 4),
(49, 15, 5),
(50, 15, 6);

-- --------------------------------------------------------

--
-- Table structure for table `producto_x_categoria`
--

CREATE TABLE `producto_x_categoria` (
  `id` int(10) UNSIGNED NOT NULL,
  `id_producto` int(10) UNSIGNED NOT NULL,
  `id_categoria` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `producto_x_categoria`
--

INSERT INTO `producto_x_categoria` (`id`, `id_producto`, `id_categoria`) VALUES
(1, 1, 3),
(2, 2, 4),
(3, 3, 5),
(4, 5, 2),
(5, 6, 2),
(6, 6, 10),
(7, 7, 7),
(8, 8, 7),
(9, 9, 8),
(10, 9, 9),
(11, 10, 10),
(12, 10, 9),
(13, 10, 1),
(14, 11, 1),
(15, 11, 9),
(16, 12, 1),
(17, 12, 6),
(18, 13, 6),
(19, 14, 1),
(20, 15, 1),
(21, 15, 9),
(22, 4, 3);

-- --------------------------------------------------------

--
-- Table structure for table `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(10) UNSIGNED NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `apellido` varchar(100) NOT NULL,
  `fecha_nacimiento` date DEFAULT NULL,
  `email` varchar(100) NOT NULL,
  `clave` varchar(255) NOT NULL,
  `profile_picture` varchar(100) DEFAULT NULL,
  `id_nivel` tinyint(3) UNSIGNED NOT NULL DEFAULT 2
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `usuarios`
--

INSERT INTO `usuarios` (`id`, `nombre`, `apellido`, `fecha_nacimiento`, `email`, `clave`, `profile_picture`, `id_nivel`) VALUES
(1, 'admin', 'davinci', '2026-12-01', 'admin@davinci.edu.ar', '$2y$10$KMQZzpxE/cbawBgoUe7m9O2c.PWTghN2AH/dXQihbLy.J68hV1xlm', NULL, 1),
(3, 'Andrea', 'Portillo', NULL, 'andrea.portillo@davinci.edu.ar', '$2y$10$LRUK5WOuNeX3lFyxLUFnqeeOawcoyJo5enENS6kdTKjCvB3iBjhyy', NULL, 2);

-- --------------------------------------------------------

--
-- Table structure for table `usuario_x_carrera`
--

CREATE TABLE `usuario_x_carrera` (
  `id` int(10) UNSIGNED NOT NULL,
  `id_usuario` int(10) UNSIGNED NOT NULL,
  `id_carrera` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `alquiler`
--
ALTER TABLE `alquiler`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_usuario` (`id_usuario`),
  ADD KEY `idx_fechas` (`fecha_retiro`,`fecha_devolucion`);

--
-- Indexes for table `carreras`
--
ALTER TABLE `carreras`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `categorias`
--
ALTER TABLE `categorias`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `consultas`
--
ALTER TABLE `consultas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_producto` (`id_producto`),
  ADD KEY `motivo` (`id_motivo`);

--
-- Indexes for table `detalle_alquiler`
--
ALTER TABLE `detalle_alquiler`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_compra` (`id_alquiler`),
  ADD KEY `id_producto` (`id_producto`);

--
-- Indexes for table `motivo`
--
ALTER TABLE `motivo`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `niveles`
--
ALTER TABLE `niveles`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `producto`
--
ALTER TABLE `producto`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `producto_x_carrera`
--
ALTER TABLE `producto_x_carrera`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_carrera` (`id_carrera`),
  ADD KEY `id_producto` (`id_producto`);

--
-- Indexes for table `producto_x_categoria`
--
ALTER TABLE `producto_x_categoria`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_categoria` (`id_categoria`),
  ADD KEY `id_producto` (`id_producto`);

--
-- Indexes for table `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD KEY `usuarios_ibfk_1` (`id_nivel`);

--
-- Indexes for table `usuario_x_carrera`
--
ALTER TABLE `usuario_x_carrera`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_carrera` (`id_carrera`),
  ADD KEY `id_usuario` (`id_usuario`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `alquiler`
--
ALTER TABLE `alquiler`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `carreras`
--
ALTER TABLE `carreras`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `categorias`
--
ALTER TABLE `categorias`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `consultas`
--
ALTER TABLE `consultas`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `detalle_alquiler`
--
ALTER TABLE `detalle_alquiler`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `motivo`
--
ALTER TABLE `motivo`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `producto`
--
ALTER TABLE `producto`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `producto_x_carrera`
--
ALTER TABLE `producto_x_carrera`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=61;

--
-- AUTO_INCREMENT for table `producto_x_categoria`
--
ALTER TABLE `producto_x_categoria`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT for table `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `usuario_x_carrera`
--
ALTER TABLE `usuario_x_carrera`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `alquiler`
--
ALTER TABLE `alquiler`
  ADD CONSTRAINT `fk_alq_usuario` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id`);

--
-- Constraints for table `consultas`
--
ALTER TABLE `consultas`
  ADD CONSTRAINT `consultas_ibfk_1` FOREIGN KEY (`id_producto`) REFERENCES `producto` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `consultas_ibfk_2` FOREIGN KEY (`id_motivo`) REFERENCES `motivo` (`id`);

--
-- Constraints for table `detalle_alquiler`
--
ALTER TABLE `detalle_alquiler`
  ADD CONSTRAINT `fk_det_alq` FOREIGN KEY (`id_alquiler`) REFERENCES `alquiler` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_det_prod` FOREIGN KEY (`id_producto`) REFERENCES `producto` (`id`);

--
-- Constraints for table `producto_x_carrera`
--
ALTER TABLE `producto_x_carrera`
  ADD CONSTRAINT `producto_x_carrera_ibfk_1` FOREIGN KEY (`id_carrera`) REFERENCES `carreras` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `producto_x_carrera_ibfk_2` FOREIGN KEY (`id_producto`) REFERENCES `producto` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `producto_x_categoria`
--
ALTER TABLE `producto_x_categoria`
  ADD CONSTRAINT `producto_x_categoria_ibfk_1` FOREIGN KEY (`id_categoria`) REFERENCES `categorias` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `producto_x_categoria_ibfk_2` FOREIGN KEY (`id_producto`) REFERENCES `producto` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `usuarios`
--
ALTER TABLE `usuarios`
  ADD CONSTRAINT `usuarios_ibfk_1` FOREIGN KEY (`id_nivel`) REFERENCES `niveles` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
