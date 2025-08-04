-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Servidor: localhost:3306
-- Tiempo de generación: 04-08-2025 a las 19:08:19
-- Versión del servidor: 10.6.22-MariaDB
-- Versión de PHP: 8.3.23

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `manager`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `asignaciones_autorizadas`
--

CREATE TABLE `asignaciones_autorizadas` (
  `id_autorizado` int(11) NOT NULL,
  `id_inventario` int(11) NOT NULL,
  `pedido_id` varchar(100) DEFAULT NULL,
  `descripcion` varchar(255) DEFAULT NULL,
  `cantidad` int(11) DEFAULT NULL,
  `tecnico` varchar(100) DEFAULT NULL,
  `id_user` int(11) DEFAULT NULL,
  `fecha_autorizacion` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Volcado de datos para la tabla `asignaciones_autorizadas`
--

INSERT INTO `asignaciones_autorizadas` (`id_autorizado`, `id_inventario`, `pedido_id`, `descripcion`, `cantidad`, `tecnico`, `id_user`, `fecha_autorizacion`) VALUES
(65, 17, 'PED_MARTINES_2025/08/01_11:12', 'luna', 30, 'Martines', 1, '2025-08-01 17:14:01'),
(66, 16, 'PED_MARTINES_2025/08/01_11:12', 'a foto', 20, 'Martines', 1, '2025-08-01 17:14:01'),
(67, 15, 'PED_MARTINES_2025/08/01_11:12', 'monitas', 1, 'Martines', 1, '2025-08-01 17:14:01');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `asignacion_temporal`
--

CREATE TABLE `asignacion_temporal` (
  `id_temp` int(11) NOT NULL,
  `id_inventario` int(11) NOT NULL,
  `pedido_id` varchar(100) DEFAULT NULL,
  `id_user` int(11) NOT NULL,
  `descripcion` varchar(255) DEFAULT NULL,
  `cantidad` int(11) NOT NULL,
  `tecnico` varchar(100) DEFAULT NULL,
  `fecha_asignacion` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `historico`
--

CREATE TABLE `historico` (
  `id_historico` int(11) NOT NULL,
  `mensaje_historico` varchar(999) NOT NULL,
  `fecha_historico` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Volcado de datos para la tabla `historico`
--

INSERT INTO `historico` (`id_historico`, `mensaje_historico`, `fecha_historico`) VALUES
(73, 'El usuario Daniel agrego el producto  monita con la cantidad de 150 piezas.', '2025-08-01 17:06:35'),
(74, 'El usuario Daniel cambió la descripción de \'monita\' a \'monitas\', cambió la existencia de 150 a 151 del producto \'monitas\', cambió el stock mínimo de 10 a 11 del producto \'monitas\', cambió la imagen del producto \'monitas\'.', '2025-08-01 17:06:52'),
(75, 'El usuario Daniel agrego el producto  a foto con la cantidad de 120 piezas.', '2025-08-01 17:07:38'),
(76, 'El usuario Daniel agrego el producto  luna con la cantidad de 180 piezas.', '2025-08-01 17:07:59'),
(77, 'El usuario Daniel agrego el producto  zotano con la cantidad de 10 piezas.', '2025-08-01 17:08:20'),
(78, 'El usuario Daniel elimino el producto: zotano con la cantidad de 10 piezas', '2025-08-01 17:08:28'),
(79, 'El usuario Daniel agrego a Edgar con el rol de Técnico en estado Activo.', '2025-08-01 17:10:06'),
(80, 'El usuario Daniel modificó el nombre de \'Martin\' a \'Martines\'. modificó el estado de \'inactivo\' a \'activo\'.', '2025-08-01 17:10:47'),
(81, 'El usuario Daniel agrego a Josefo con el rol de Técnico en estado Inactivo.', '2025-08-01 17:11:31'),
(82, 'El usuario Daniel elimino al usuario: Josefo.', '2025-08-01 17:11:51'),
(83, 'El usuario Daniel eliminó una asignación del técnico Edgar (fecha: 2025-08-01)', '2025-08-01 17:13:47'),
(84, 'El usuario Daniel autorizó el pedido PED_MARTINES_2025/08/01_11:12 para el técnico Martines.', '2025-08-01 17:14:01'),
(85, 'El usuario Daniel autorizó el pedido PED_MARTINES_2025/08/01_11:20 para el técnico Martines.', '2025-08-01 17:20:31'),
(86, 'El usuario Daniel eliminó una asignación del técnico Edgar (fecha: 2025-08-01)', '2025-08-01 17:27:32'),
(87, 'El usuario Daniel eliminó una asignación del técnico Martines (fecha: 2025-08-01)', '2025-08-01 17:35:44'),
(88, 'El usuario Daniel cambió la existencia de 2 a 150 del producto \'a foto\'.', '2025-08-01 17:41:04'),
(89, 'El usuario Daniel cambió la existencia de 5 a 55 del producto \'luna\'.', '2025-08-01 17:41:08'),
(90, 'El usuario Daniel cambió la existencia de 1 a 100 del producto \'monitas\'.', '2025-08-01 17:41:13'),
(91, 'El usuario Daniel eliminó una asignación del técnico Martines (fecha: 2025-08-01)', '2025-08-01 17:41:45'),
(92, 'El usuario Daniel eliminó una asignación del técnico Martines (fecha: 2025-08-01)', '2025-08-01 17:46:39');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `inventario`
--

CREATE TABLE `inventario` (
  `id_inventario` int(11) NOT NULL,
  `descripcion_inventario` varchar(254) NOT NULL,
  `existencia_inventario` int(11) NOT NULL,
  `stock_inventario` int(11) NOT NULL,
  `img_inventario` varchar(254) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Volcado de datos para la tabla `inventario`
--

INSERT INTO `inventario` (`id_inventario`, `descripcion_inventario`, `existencia_inventario`, `stock_inventario`, `img_inventario`) VALUES
(15, 'monitas', 100, 11, 'monitas.jpg'),
(16, 'a foto', 150, 10, 'img_688cf46002261.a foto'),
(17, 'luna', 55, 10, 'img_688cf47529874.luna');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `llaves`
--

CREATE TABLE `llaves` (
  `id` int(11) NOT NULL,
  `clave_secreta` varchar(255) NOT NULL,
  `vector_inicial` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Volcado de datos para la tabla `llaves`
--

INSERT INTO `llaves` (`id`, `clave_secreta`, `vector_inicial`) VALUES
(1, 'xY7p2W9sL0rMd4eVzBt1fHbK3nQgJ5Tc', '1b2d3f4h5j6k7m8n');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `user`
--

CREATE TABLE `user` (
  `id_user` int(11) NOT NULL,
  `nombre_user` varchar(100) NOT NULL,
  `pass_user` text NOT NULL,
  `tipo_user` enum('admin','almacen','tecnico') NOT NULL DEFAULT 'almacen',
  `estado_user` enum('activo','inactivo') NOT NULL DEFAULT 'activo'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Volcado de datos para la tabla `user`
--

INSERT INTO `user` (`id_user`, `nombre_user`, `pass_user`, `tipo_user`, `estado_user`) VALUES
(1, 'Daniel', 'R21CRjFZZFNrQm9nVGZkcTZmeGoxZz09', 'admin', 'activo'),
(10, 'Martines', 'K0xjejRweEU2NkhGak1mRVlobmlVZz09', 'tecnico', 'activo'),
(18, 'Edgar', 'cDJ6R2ZQZEptd2x0UHhCd3IrN25pUT09', 'tecnico', 'activo');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `asignaciones_autorizadas`
--
ALTER TABLE `asignaciones_autorizadas`
  ADD PRIMARY KEY (`id_autorizado`);

--
-- Indices de la tabla `asignacion_temporal`
--
ALTER TABLE `asignacion_temporal`
  ADD PRIMARY KEY (`id_temp`);

--
-- Indices de la tabla `historico`
--
ALTER TABLE `historico`
  ADD PRIMARY KEY (`id_historico`);

--
-- Indices de la tabla `inventario`
--
ALTER TABLE `inventario`
  ADD PRIMARY KEY (`id_inventario`);

--
-- Indices de la tabla `llaves`
--
ALTER TABLE `llaves`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id_user`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `asignaciones_autorizadas`
--
ALTER TABLE `asignaciones_autorizadas`
  MODIFY `id_autorizado` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=71;

--
-- AUTO_INCREMENT de la tabla `asignacion_temporal`
--
ALTER TABLE `asignacion_temporal`
  MODIFY `id_temp` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=79;

--
-- AUTO_INCREMENT de la tabla `historico`
--
ALTER TABLE `historico`
  MODIFY `id_historico` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=93;

--
-- AUTO_INCREMENT de la tabla `inventario`
--
ALTER TABLE `inventario`
  MODIFY `id_inventario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT de la tabla `user`
--
ALTER TABLE `user`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
