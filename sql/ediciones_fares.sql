-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 29-07-2026 a las 08:08:24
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
-- Base de datos: `ediciones_fares`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `clientes`
--

CREATE TABLE `clientes` (
  `id_cliente` int(11) NOT NULL,
  `nombre` varchar(150) NOT NULL,
  `direccion` varchar(200) NOT NULL,
  `telefono_residencial` varchar(20) NOT NULL,
  `celular` varchar(20) NOT NULL,
  `email` varchar(150) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `clientes`
--

INSERT INTO `clientes` (`id_cliente`, `nombre`, `direccion`, `telefono_residencial`, `celular`, `email`) VALUES
(15, 'Alexandra Valeriano', 'Barrio Arriba', '73623423', '2343535', 'alexa@gmail.com'),
(16, 'Angelica Garcia', 'Barrio Abajo', '1233455', '2345356', 'angeli@gmail.com'),
(17, 'Aniyensy Aguilar', 'Barrio Suyapa', '5465677', '3465456', 'ani@gmail.com'),
(18, 'Cinthya Guzman', 'Barrio Abajo', '458374', '87345683', 'cinthya@gmail.com'),
(19, 'Claudia Torres', 'Barrio Arriba', '57894857', '3847598', 'clau@gmail.com'),
(20, 'Conradino Velazquez', 'Barrio Suyapa', '8654958', '234789374', 'conradino@gmail.com'),
(21, 'Sara Patricia', 'Barrio La Independencia', '560896', '5788675', 'sara@gmail.com'),
(22, 'Carlos Aguilar', 'Barrio Abajo', '84578754', '2324456', 'Aguilar@gmail.com'),
(23, 'Saul Padilla', 'Barrio Arriba', '5748593', '83745984', 'saul@gmail.com'),
(24, 'Heyli Cruz', 'La Boquin', '7854665', '3445903', 'heyli@gmail.com'),
(25, 'Rixy Caceres', 'Barrio Arriba', '875348573', '4354676', 'rixy@gmail.com'),
(26, 'Milo Castro', 'Barrio Suyapa', '48763845', '5987694', 'milo@gmail.com'),
(27, 'Francy Martinez', 'Barrio La Independencia', '984385', '111111', 'francy@gmail.com');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `clientes`
--
ALTER TABLE `clientes`
  ADD PRIMARY KEY (`id_cliente`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `clientes`
--
ALTER TABLE `clientes`
  MODIFY `id_cliente` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
