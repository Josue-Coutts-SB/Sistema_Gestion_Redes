-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 28-11-2026 a las 05:21:27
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
-- Base de datos: `bdred`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `dispositivos`
--

CREATE TABLE `dispositivos` (
  `dis_id` char(5) NOT NULL,
  `dis_nombre` varchar(100) DEFAULT NULL,
  `dis_tipo` char(2) DEFAULT NULL,
  `dis_ip` varchar(50) DEFAULT NULL,
  `dis_mac` varchar(20) DEFAULT NULL,
  `dis_sisop` varchar(100) DEFAULT NULL,
  `dis_obs` varchar(250) DEFAULT NULL,
  `dis_stat` char(1) DEFAULT NULL,
  `dis_img` varchar(350) DEFAULT NULL,
  `dis_ubi` varchar(100) NOT NULL,
  `dis_feing` datetime DEFAULT NULL,
  `dis_femod` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;



-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `incidencias`
--

CREATE TABLE `incidencias` (
  `incid_id` char(10) NOT NULL,
  `dis_id` char(5) DEFAULT NULL,
  `incid_titulo` varchar(150) DEFAULT NULL,
  `incid_desc` varchar(250) DEFAULT NULL,
  `incid_tipo` char(2) DEFAULT NULL,
  `incid_prioridad` char(2) DEFAULT NULL,
  `incid_stat` char(1) DEFAULT NULL,
  `incid_origen` char(1) DEFAULT NULL,
  `incid_feing` datetime DEFAULT NULL,
  `incid_fesol` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `monitoreo`
--

CREATE TABLE `monitoreo` (
  `mon_id` char(8) NOT NULL,
  `dis_id` char(5) DEFAULT NULL,
  `mon_conexion` varchar(20) DEFAULT NULL,
  `mon_latencia` decimal(10,2) DEFAULT NULL,
  `mon_ucpu` decimal(5,2) DEFAULT NULL,
  `mon_umem` decimal(5,2) DEFAULT NULL,
  `mon_fec` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;



--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `dispositivos`
--
ALTER TABLE `dispositivos`
  ADD PRIMARY KEY (`dis_id`);

--
-- Indices de la tabla `incidencias`
--
ALTER TABLE `incidencias`
  ADD PRIMARY KEY (`incid_id`),
  ADD KEY `FK_Incidencias_Dispositivos` (`dis_id`);

--
-- Indices de la tabla `monitoreo`
--
ALTER TABLE `monitoreo`
  ADD PRIMARY KEY (`mon_id`),
  ADD KEY `FK_Monitoreo_Dispositivo` (`dis_id`);

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `incidencias`
--
ALTER TABLE `incidencias`
  ADD CONSTRAINT `FK_Incidencias_Dispositivos` FOREIGN KEY (`dis_id`) REFERENCES `dispositivos` (`dis_id`);

--
-- Filtros para la tabla `monitoreo`
--
ALTER TABLE `monitoreo`
  ADD CONSTRAINT `FK_Monitoreo_Dispositivo` FOREIGN KEY (`dis_id`) REFERENCES `dispositivos` (`dis_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
