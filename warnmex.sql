-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 21-03-2026 a las 01:53:04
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
-- Base de datos: `warnmex`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `alertas`
--

CREATE TABLE `alertas` (
  `id` bigint(20) NOT NULL,
  `tipo_alerta_id` tinyint(3) UNSIGNED NOT NULL,
  `estado_alerta_id` tinyint(3) UNSIGNED NOT NULL,
  `mantenimiento_id` bigint(20) NOT NULL,
  `descripcion` varchar(255) NOT NULL,
  `fecha_vencimiento` date NOT NULL,
  `leida` tinyint(1) NOT NULL DEFAULT 0,
  `pospuesta_hasta` date DEFAULT NULL,
  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `alertas`
--

INSERT INTO `alertas` (`id`, `tipo_alerta_id`, `estado_alerta_id`, `mantenimiento_id`, `descripcion`, `fecha_vencimiento`, `leida`, `pospuesta_hasta`, `fecha_creacion`) VALUES
(9001, 2, 3, 9001, 'Mantenimiento programado de extintor ABC', '2026-03-29', 1, NULL, '2026-03-19 20:12:44'),
(9002, 2, 3, 9002, 'Mantenimiento de extintor Mikels pospuesto 7 dias', '2026-03-31', 1, '2026-03-31', '2026-03-19 20:12:44'),
(9003, 1, 3, 9007, 'Visto bueno proximo a vencer para cliente principal', '2026-03-18', 1, NULL, '2026-03-19 20:12:44'),
(9004, 1, 3, 9008, 'Visto bueno por vencer en 15 dias', '2026-04-17', 1, '2026-03-26', '2026-03-19 20:12:44'),
(9005, 3, 3, 9009, 'Revision general de equipo en planta norte', '2026-03-26', 1, NULL, '2026-03-19 20:12:44'),
(9006, 1, 3, 9010, 'Visto bueno tramitado y atendido correctamente', '2026-03-14', 1, NULL, '2026-03-19 20:12:44'),
(9007, 2, 3, 9006, 'Mantenimiento de extintor aerosol completado con retraso', '2026-03-12', 1, NULL, '2026-03-19 20:12:44'),
(9008, 3, 3, 9011, 'Alerta general vencida sin atencion registrada', '2026-03-09', 1, NULL, '2026-03-19 20:12:44'),
(9009, 3, 3, 9012, 'Revision de senalizacion de emergencia pospuesta', '2026-04-08', 1, '2026-04-08', '2026-03-19 20:12:44'),
(9010, 1, 3, 9013, 'Visto bueno anual por renovar para empresa cliente', '2026-04-18', 1, NULL, '2026-03-19 20:12:44');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `canal_sac`
--

CREATE TABLE `canal_sac` (
  `id` tinyint(3) UNSIGNED NOT NULL,
  `clave` varchar(20) NOT NULL,
  `descripcion` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `canal_sac`
--

INSERT INTO `canal_sac` (`id`, `clave`, `descripcion`) VALUES
(1, 'chat', 'Canal chat'),
(2, 'web', 'Canal web'),
(3, 'email', 'Canal email'),
(4, 'telefono', 'Canal telefono');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `capacitaciones_solicitud`
--

CREATE TABLE `capacitaciones_solicitud` (
  `id` bigint(20) NOT NULL,
  `contacto_id` bigint(20) NOT NULL,
  `tipo_capacitacion_id` smallint(5) UNSIGNED NOT NULL,
  `estado_capacitacion_id` tinyint(3) UNSIGNED NOT NULL,
  `fecha` date NOT NULL,
  `fecha_solicitud` timestamp NOT NULL DEFAULT current_timestamp(),
  `observaciones` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `capacitaciones_solicitud`
--

INSERT INTO `capacitaciones_solicitud` (`id`, `contacto_id`, `tipo_capacitacion_id`, `estado_capacitacion_id`, `fecha`, `fecha_solicitud`, `observaciones`) VALUES
(1, 1, 1, 3, '2026-02-22', '2026-02-07 19:22:37', 'Primeros auxilios impartido a brigada interna'),
(2, 1, 2, 2, '2026-03-27', '2026-02-17 19:22:37', 'Uso de extintores programado para proxima semana'),
(3, 1, 3, 1, '2026-04-08', '2026-03-04 19:22:37', 'Evacuation pendiente de aprobacion'),
(4, 2, 4, 3, '2026-03-09', '2026-02-27 19:22:37', 'Busqueda y rescate completado satisfactoriamente'),
(5, 2, 5, 4, '2026-03-14', '2026-03-12 19:22:37', 'Capacitacion conflicto armado cancelada'),
(6, 2, 1, 2, '2026-03-31', '2026-03-16 19:22:37', 'Primeros auxilios programado grupo B');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `categoriaproducto`
--

CREATE TABLE `categoriaproducto` (
  `IDCategoria` int(11) NOT NULL,
  `NombreCategoria` varchar(100) NOT NULL,
  `Descripcion` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `categoriaproducto`
--

INSERT INTO `categoriaproducto` (`IDCategoria`, `NombreCategoria`, `Descripcion`) VALUES
(1, 'extintores', 'Extintores y equipo contra incendio'),
(2, 'senalizacion', 'Senalizacion');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `contacto_solicitante`
--

CREATE TABLE `contacto_solicitante` (
  `id` bigint(20) NOT NULL,
  `id_usuario` int(11) DEFAULT NULL,
  `empresa` varchar(120) NOT NULL,
  `nombre` varchar(80) NOT NULL,
  `apellido_paterno` varchar(80) NOT NULL,
  `apellido_materno` varchar(80) NOT NULL,
  `email` varchar(120) NOT NULL,
  `telefono` varchar(15) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `contacto_solicitante`
--

INSERT INTO `contacto_solicitante` (`id`, `id_usuario`, `empresa`, `nombre`, `apellido_paterno`, `apellido_materno`, `email`, `telefono`) VALUES
(1, 3, 'Distribuidora Perez', 'Juan', 'Perez', 'Garcia', 'juan.perez@distribuidora.com', '4921111001'),
(2, 4, 'Construcciones Perales', 'Pedro', 'Perales', 'Gonzalez', 'pedro.perales@construcc.com', '4921111002'),
(3, 3, 'Distribuidora Perez', 'Maria', 'Lopez', 'Torres', 'maria.lopez@distribuidora.com', '4921111003'),
(4, 4, 'Construcciones Perales', 'Ana', 'Ramirez', 'Flores', 'ana.ramirez@construcc.com', '4921111004'),
(5, 5, 'Industrias Falcon', 'Carlos', 'Mendoza', 'Ibarra', 'c.mendoza@falcon.com.mx', '4922001100'),
(6, 6, 'Grupo Textil Noreste', 'Sofia', 'Gutierrez', 'Vega', 'sofia.gutierrez@textnoreste.com', '4922002200'),
(7, 7, 'Logistica Zacatecas SA', 'Fernando', 'Castillo', 'Rios', 'f.castillo@logzac.mx', '4923003300'),
(8, 8, 'Ferretera El Martillo', 'Lucia', 'Morales', 'Zavala', 'lucia.morales@elmartillo.com', '4923004400'),
(9, 9, 'Agropecuaria del Valle', 'Roberto', 'Herrera', 'Salinas', 'r.herrera@agrovalle.com', '4924005500'),
(10, 10, 'Clinica Santa Rosa', 'Gabriela', 'Sanchez', 'Mendez', 'g.sanchez@clinicasantarosa.com', '4924006600'),
(11, 11, 'Constructora Omega', 'Miguel', 'Reyes', 'Acosta', 'm.reyes@omegaconstruye.mx', '4925007700'),
(12, 12, 'Transporte Rapido del Norte', 'Patricia', 'Vargas', 'Espinoza', 'p.vargas@transportenorte.com', '4925008800');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cotizacion`
--

CREATE TABLE `cotizacion` (
  `IDCotizacion` bigint(20) NOT NULL,
  `IDEmpresa` int(11) NOT NULL,
  `id_usuario` int(11) DEFAULT NULL,
  `estado_cotizacion_id` tinyint(3) UNSIGNED NOT NULL,
  `fecha_cotizacion` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `cotizacion`
--

INSERT INTO `cotizacion` (`IDCotizacion`, `IDEmpresa`, `id_usuario`, `estado_cotizacion_id`, `fecha_cotizacion`) VALUES
(1, 1, 4, 1, '2026-03-05 01:26:40'),
(2, 1, 4, 1, '2026-03-05 01:30:24'),
(35, 1, 4, 1, '2026-03-19 04:00:59'),
(36, 1, 4, 1, '2026-03-19 04:01:42'),
(37, 1, 4, 1, '2026-03-19 04:04:16'),
(38, 1, 4, 1, '2026-03-19 04:10:29'),
(39, 1, 4, 1, '2026-03-19 04:12:56'),
(40, 1, 4, 1, '2026-03-19 04:13:20'),
(41, 1, 4, 1, '2026-03-19 04:20:57'),
(42, 1, 4, 1, '2026-03-19 04:21:14'),
(43, 1, 4, 1, '2026-03-19 04:22:20');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cotizaciondetalle`
--

CREATE TABLE `cotizaciondetalle` (
  `IDDetalle` bigint(20) NOT NULL,
  `IDCotizacion` bigint(20) NOT NULL,
  `IDProducto` int(11) NOT NULL,
  `cantidad` int(11) NOT NULL,
  `precio_unitario` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `cotizaciondetalle`
--

INSERT INTO `cotizaciondetalle` (`IDDetalle`, `IDCotizacion`, `IDProducto`, `cantidad`, `precio_unitario`) VALUES
(1, 1, 5, 1, 950.00),
(2, 1, 20, 1, 80.00),
(3, 2, 5, 1, 70.00),
(63, 35, 19, 1, 60.00),
(64, 36, 19, 1, 60.00),
(65, 37, 11, 1, 120.00),
(66, 38, 19, 1, 60.00),
(67, 39, 11, 1, 120.00),
(68, 40, 19, 1, 60.00),
(69, 41, 11, 1, 120.00),
(70, 42, 19, 1, 60.00),
(71, 43, 11, 1, 120.00);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `empresa`
--

CREATE TABLE `empresa` (
  `IDEmpresa` int(11) NOT NULL,
  `Nombre` varchar(120) NOT NULL,
  `Activa` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `empresa`
--

INSERT INTO `empresa` (`IDEmpresa`, `Nombre`, `Activa`) VALUES
(1, 'La bonanza', 1),
(2, 'WARNMEX ADMIN', 1),
(3, 'Empresa Prueba', 1),
(4, 'Los nardos', 1),
(5, 'Industrias Falcon', 1),
(6, 'Grupo Textil Noreste', 1),
(7, 'Logistica Zacatecas SA', 1),
(8, 'Ferretera El Martillo', 1),
(9, 'Agropecuaria del Valle', 1),
(10, 'Clinica Santa Rosa', 1),
(11, 'Constructora Omega', 1),
(12, 'Transporte Rapido del Norte', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `estado_alerta`
--

CREATE TABLE `estado_alerta` (
  `id` tinyint(3) UNSIGNED NOT NULL,
  `clave` varchar(20) NOT NULL,
  `descripcion` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `estado_alerta`
--

INSERT INTO `estado_alerta` (`id`, `clave`, `descripcion`) VALUES
(1, 'activa', 'Alerta activa'),
(2, 'pospuesta', 'Alerta pospuesta'),
(3, 'atendida', 'Alerta atendida'),
(4, 'vencida', 'Alerta vencida');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `estado_capacitacion`
--

CREATE TABLE `estado_capacitacion` (
  `id` tinyint(3) UNSIGNED NOT NULL,
  `clave` varchar(20) NOT NULL,
  `descripcion` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `estado_capacitacion`
--

INSERT INTO `estado_capacitacion` (`id`, `clave`, `descripcion`) VALUES
(1, 'pendiente', 'Solicitud pendiente'),
(2, 'programada', 'Capacitacion programada'),
(3, 'impartida', 'Capacitacion impartida'),
(4, 'cancelada', 'Capacitacion cancelada');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `estado_cotizacion`
--

CREATE TABLE `estado_cotizacion` (
  `id` tinyint(3) UNSIGNED NOT NULL,
  `clave` varchar(20) NOT NULL,
  `descripcion` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `estado_cotizacion`
--

INSERT INTO `estado_cotizacion` (`id`, `clave`, `descripcion`) VALUES
(1, 'generada', 'Cotizacion generada'),
(2, 'enviada', 'Cotizacion enviada'),
(3, 'aprobada', 'Cotizacion aprobada'),
(4, 'rechazada', 'Cotizacion rechazada'),
(5, 'convertida', 'Cotizacion convertida a venta');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `estado_cuenta`
--

CREATE TABLE `estado_cuenta` (
  `id` tinyint(3) UNSIGNED NOT NULL,
  `clave` varchar(20) NOT NULL,
  `descripcion` varchar(80) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `estado_cuenta`
--

INSERT INTO `estado_cuenta` (`id`, `clave`, `descripcion`) VALUES
(1, 'pendiente', 'Pendiente de activacion'),
(2, 'activa', 'Cuenta activa'),
(3, 'bloqueada', 'Cuenta bloqueada');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `estado_mantenimiento`
--

CREATE TABLE `estado_mantenimiento` (
  `id` tinyint(3) UNSIGNED NOT NULL,
  `clave` varchar(20) NOT NULL,
  `descripcion` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `estado_mantenimiento`
--

INSERT INTO `estado_mantenimiento` (`id`, `clave`, `descripcion`) VALUES
(1, 'pendiente', 'Mantenimiento pendiente'),
(2, 'confirmado', 'Mantenimiento confirmado'),
(3, 'pospuesto', 'Mantenimiento pospuesto'),
(4, 'vencido', 'Mantenimiento vencido');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `estado_sac`
--

CREATE TABLE `estado_sac` (
  `id` tinyint(3) UNSIGNED NOT NULL,
  `clave` varchar(20) NOT NULL,
  `descripcion` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `estado_sac`
--

INSERT INTO `estado_sac` (`id`, `clave`, `descripcion`) VALUES
(1, 'pendiente', 'Consulta pendiente'),
(2, 'atendida', 'Consulta atendida'),
(3, 'cerrada', 'Consulta cerrada');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `estado_servicio`
--

CREATE TABLE `estado_servicio` (
  `id` tinyint(3) UNSIGNED NOT NULL,
  `clave` varchar(20) NOT NULL,
  `descripcion` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `estado_servicio`
--

INSERT INTO `estado_servicio` (`id`, `clave`, `descripcion`) VALUES
(1, 'pendiente', 'Solicitud pendiente'),
(2, 'en_proceso', 'Solicitud en proceso'),
(3, 'completado', 'Solicitud completada'),
(4, 'cancelado', 'Solicitud cancelada');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `login_intentos`
--

CREATE TABLE `login_intentos` (
  `id` int(10) NOT NULL,
  `email` varchar(120) NOT NULL,
  `ip_address` varchar(45) NOT NULL,
  `intentos` int(11) NOT NULL DEFAULT 0,
  `bloqueado_hasta` datetime DEFAULT NULL,
  `ultimo_intento` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `login_intentos`
--

INSERT INTO `login_intentos` (`id`, `email`, `ip_address`, `intentos`, `bloqueado_hasta`, `ultimo_intento`) VALUES
(1, 'admin@warnmex.local', '192.168.1.10', 1, NULL, '2026-03-19 20:36:33'),
(2, 'admin@warnmex.local', '192.168.1.50', 5, '2026-03-19 14:51:33', '2026-03-19 20:36:33'),
(3, 'cesinpa08@warnmex.local', '192.168.1.11', 2, NULL, '2026-03-19 20:36:33'),
(4, 'test@test.com', '::1', 4, '2026-03-19 14:46:33', '2026-03-19 20:36:33'),
(5, 'peterperaguerrr@gmail.com', '10.0.0.22', 1, NULL, '2026-03-19 20:36:33'),
(6, 'c.mendoza@falcon.com.mx', '172.16.0.5', 3, NULL, '2026-03-19 20:36:33'),
(7, 'sofia.gutierrez@textnoreste.com', '172.16.0.6', 5, '2026-03-19 15:06:33', '2026-03-19 20:36:33'),
(8, 'f.castillo@logzac.mx', '172.16.0.7', 2, NULL, '2026-03-19 20:36:33'),
(9, 'lucia.morales@elmartillo.com', '172.16.0.8', 0, NULL, '2026-03-19 20:36:33'),
(10, 'g.sanchez@clinicasantarosa.com', '200.33.45.90', 6, '2026-03-19 15:21:33', '2026-03-19 20:36:33');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `mantenimientos`
--

CREATE TABLE `mantenimientos` (
  `id` bigint(20) NOT NULL,
  `extintor_id` int(11) NOT NULL,
  `estado_mantenimiento_id` tinyint(3) UNSIGNED NOT NULL,
  `fecha_programada` date NOT NULL,
  `fecha_realizada` date DEFAULT NULL,
  `observaciones` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `mantenimientos`
--

INSERT INTO `mantenimientos` (`id`, `extintor_id`, `estado_mantenimiento_id`, `fecha_programada`, `fecha_realizada`, `observaciones`) VALUES
(9001, 11, 2, '2026-03-29', '2026-03-19', 'Mantenimiento preventivo programado - Extintor ABC'),
(9002, 20, 2, '2026-03-24', '2026-03-19', 'Pospuesto por disponibilidad del cliente - Extintor Mikels'),
(9003, 5, 3, '2026-04-06', NULL, 'Fecha vencida, requiere atencion inmediata - Extintor Aerosol'),
(9004, 11, 2, '2026-04-18', NULL, 'Mantenimiento confirmado para el proximo mes'),
(9005, 20, 2, '2026-05-18', '2026-03-19', 'Revision semestral programada'),
(9006, 5, 2, '2026-03-04', '2026-03-19', 'Mantenimiento realizado con retraso'),
(9007, 11, 2, '2026-03-18', '2026-03-19', 'Generado automaticamente para enlazar alerta #9003: Visto bueno proximo a vencer para cliente principal'),
(9008, 20, 2, '2026-04-24', '2026-03-19', 'Generado automaticamente para enlazar alerta #9004: Visto bueno por vencer en 15 dias'),
(9009, 5, 2, '2026-03-26', '2026-03-19', 'Generado automaticamente para enlazar alerta #9005: Revision general de equipo en planta norte'),
(9010, 20, 2, '2026-03-14', '2026-03-19', 'Generado automaticamente para enlazar alerta #9006: Visto bueno tramitado y atendido correctamente'),
(9011, 21, 3, '2026-03-30', NULL, 'Generado automaticamente para enlazar alerta #9008: Alerta general vencida sin atencion registrada'),
(9012, 8, 2, '2026-04-22', '2026-03-19', 'Generado automaticamente para enlazar alerta #9009: Revision de senalizacion de emergencia pospuesta'),
(9013, 9, 2, '2026-04-18', '2026-03-19', 'Generado automaticamente para enlazar alerta #9010: Visto bueno anual por renovar para empresa cliente');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `producto`
--

CREATE TABLE `producto` (
  `IDProducto` int(11) NOT NULL,
  `IDCategoria` int(11) NOT NULL,
  `NombreProducto` varchar(100) NOT NULL,
  `Descripcion` text DEFAULT NULL,
  `Cantidad` int(11) NOT NULL DEFAULT 0,
  `Precio` decimal(10,2) NOT NULL,
  `Imagen` varchar(255) DEFAULT NULL,
  `FechaCreacion` timestamp NOT NULL DEFAULT current_timestamp(),
  `FechaActualizacion` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `producto`
--

INSERT INTO `producto` (`IDProducto`, `IDCategoria`, `NombreProducto`, `Descripcion`, `Cantidad`, `Precio`, `Imagen`, `FechaCreacion`, `FechaActualizacion`) VALUES
(5, 1, 'Extintor Aerosol', 'Extintor tipo aerosol, portátil y fácil de usar.', 0, 350.00, 'aerosol.jpg', '2026-03-05 00:25:05', '2026-03-19 20:51:44'),
(8, 1, 'Extintor de Emergencia Compacto', 'Extintor de emergencia, compacto y eficiente.', 0, 390.00, 'emergencia.jpg', '2026-03-05 00:25:05', '2026-03-05 00:25:05'),
(9, 1, 'Extintor Clase K', 'Extintor clase K para aceites y grasas.', 0, 950.00, 'extintor clas K.jpg', '2026-03-05 00:25:05', '2026-03-05 00:25:05'),
(10, 1, 'Extintor Clase D', 'Extintor clase D para metales combustibles.', 0, 1200.00, 'extintor clase D.jpg', '2026-03-05 00:25:05', '2026-03-05 00:25:05'),
(11, 1, 'Extintor Clase ABC', 'Extintor multipropósito clase ABC.', 0, 650.00, 'extintorClaseABC.jpg', '2026-03-05 00:25:05', '2026-03-19 20:51:44'),
(12, 1, 'Extintor Halotron', 'Extintor Halotron para equipos electrónicos.', 0, 1100.00, 'Halotron.jpg', '2026-03-05 00:25:05', '2026-03-19 20:51:44'),
(14, 1, 'Extintor Uso Rudo', 'Extintor de uso rudo para ambientes industriales.', 0, 800.00, 'uso rudo.jpg', '2026-03-05 00:25:05', '2026-03-05 00:25:05'),
(19, 2, 'Cinta de Seguridad', 'Cinta de señalización para delimitar zonas.', 0, 60.00, '../img/cinta.jpg', '2026-03-19 04:00:59', '2026-03-19 20:51:44'),
(20, 1, 'Extintor de Emergencia Básico', 'Extintor de emergencia para uso rápido.', 20, 420.00, '../img/de emergencia.jpg', '2026-03-19 20:45:19', '2026-03-19 20:51:44'),
(21, 1, 'Extintor Dióxido de Carbono', 'Extintor de dióxido de carbono para fuegos eléctricos.', 18, 780.00, '../img/Dioxido de c.jpg', '2026-03-19 20:45:19', '2026-03-19 20:51:44'),
(22, 1, 'Extintor Portátil', 'Extintor portátil para vehículos y oficinas.', 24, 480.00, '../img/Portatil.jpg', '2026-03-19 20:45:19', '2026-03-19 20:51:44'),
(23, 2, 'Señal de Alto Voltaje', 'Señal de alto voltaje para áreas eléctricas.', 40, 120.00, '../img/altoVoltaje.jpg', '2026-03-19 20:45:19', '2026-03-19 20:51:44'),
(24, 2, 'Señal de Discapacidad', 'Señal para espacios de discapacidad.', 35, 90.00, '../img/discapacidad.jpg', '2026-03-19 20:45:19', '2026-03-19 20:51:44'),
(25, 2, 'Señal No Estacionar', 'Señal de no estacionar para áreas restringidas.', 45, 80.00, '../img/NoEstacionar.jpg', '2026-03-19 20:45:19', '2026-03-19 20:51:44'),
(26, 2, 'Señal Peatonal', 'Señal de cruce peatonal.', 50, 70.00, '../img/peatonal.jpg', '2026-03-19 20:45:19', '2026-03-19 20:51:44'),
(27, 2, 'Personal Autorizado', 'Señal para personal autorizado únicamente.', 30, 100.00, '../img/personalAutorizado.jpg', '2026-03-19 20:45:19', '2026-03-19 20:51:44'),
(28, 2, 'Salida de Emergencia', 'Señal de salida de emergencia.', 38, 110.00, '../img/salidaEmergencia.png', '2026-03-19 20:45:19', '2026-03-19 20:51:44'),
(29, 2, 'Señal de Sanitarios', 'Señal para sanitarios.', 42, 60.00, '../img/sanitarios.png', '2026-03-19 20:45:19', '2026-03-19 20:51:44'),
(30, 2, 'Señal de Alto', 'Señal de alto para control vehicular.', 34, 95.00, '../img/senalamiento_alto.png', '2026-03-19 20:45:19', '2026-03-19 20:51:44'),
(31, 2, 'Trafitambo', 'Trafitambo para señalización temporal.', 28, 130.00, '../img/trafitambo.jpg', '2026-03-19 20:45:19', '2026-03-19 20:51:44'),
(32, 2, 'Valla de Delimitación', 'Valla para delimitar áreas de trabajo.', 26, 150.00, '../img/valla.jpg', '2026-03-19 20:45:19', '2026-03-19 20:51:44'),
(33, 2, 'Señal Vecinal', 'Señal vecinal para zonas residenciales.', 32, 75.00, '../img/vecinal.jpg', '2026-03-19 20:45:19', '2026-03-19 20:51:44'),
(34, 2, 'Watch Your Step', 'Señal de precaución: Watch Your Step.', 29, 90.00, '../img/WatchYourStep.png', '2026-03-19 20:45:19', '2026-03-19 20:51:44'),
(35, 1, 'Extintor de emergencia Mikels', 'Excelente para incendios intempestivos', 1, 300.00, 'MIkels.jpg', '2026-03-20 00:37:46', '2026-03-20 00:37:46');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `remitente_tipo`
--

CREATE TABLE `remitente_tipo` (
  `id` tinyint(3) UNSIGNED NOT NULL,
  `clave` varchar(20) NOT NULL,
  `descripcion` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `remitente_tipo`
--

INSERT INTO `remitente_tipo` (`id`, `clave`, `descripcion`) VALUES
(1, 'cliente', 'Mensaje de cliente'),
(2, 'agente', 'Mensaje de agente'),
(3, 'sistema', 'Mensaje de sistema');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `sac_consultas`
--

CREATE TABLE `sac_consultas` (
  `id` bigint(20) NOT NULL,
  `cliente_id` int(11) DEFAULT NULL,
  `usuario_atendedor` int(11) DEFAULT NULL,
  `estado_sac_id` tinyint(3) UNSIGNED NOT NULL,
  `canal_sac_id` tinyint(3) UNSIGNED NOT NULL,
  `asunto` varchar(180) DEFAULT NULL,
  `fecha_hora` datetime NOT NULL DEFAULT current_timestamp(),
  `fecha_cierre` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `sac_consultas`
--

INSERT INTO `sac_consultas` (`id`, `cliente_id`, `usuario_atendedor`, `estado_sac_id`, `canal_sac_id`, `asunto`, `fecha_hora`, `fecha_cierre`) VALUES
(3, 3, 1, 2, 2, 'Solicitud de informacion sobre recarga de extintores', '2026-03-13 14:55:24', NULL),
(4, 4, 1, 2, 1, 'Seguimiento a cotizacion enviada por correo', '2026-03-14 14:55:24', NULL),
(5, 5, 2, 3, 3, 'Duda sobre tiempos de entrega de senalizacion', '2026-03-07 14:55:24', '2026-03-09 14:55:24'),
(7, 7, 1, 2, 2, 'Aclaracion sobre factura de compra anterior', '2026-03-11 14:55:24', NULL),
(8, 8, 2, 3, 1, 'Reporte de problema con producto recibido', '2026-03-04 14:55:24', '2026-03-06 14:55:24'),
(10, 10, 1, 3, 4, 'Consulta sobre capacitacion para brigadas', '2026-03-15 14:55:24', '2026-03-20 20:18:05');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `sac_mensajes`
--

CREATE TABLE `sac_mensajes` (
  `id` bigint(20) NOT NULL,
  `consulta_id` bigint(20) NOT NULL,
  `remitente_id` int(11) NOT NULL,
  `remitente_tipo_id` tinyint(3) UNSIGNED NOT NULL,
  `mensaje` text NOT NULL,
  `fecha_mensaje` datetime NOT NULL DEFAULT current_timestamp(),
  `leido` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `sac_mensajes`
--

INSERT INTO `sac_mensajes` (`id`, `consulta_id`, `remitente_id`, `remitente_tipo_id`, `mensaje`, `fecha_mensaje`, `leido`) VALUES
(1, 3, 3, 1, 'Buen dia, quisiera informacion sobre la recarga de 6 extintores PQS para mi empresa.', '2026-03-13 14:58:57', 1),
(2, 3, 1, 3, 'Su consulta fue recibida y sera atendida en breve por un asesor.', '2026-03-13 15:06:57', 1),
(3, 4, 4, 1, 'Hola, necesito seguimiento a la cotizacion que me enviaron ayer por correo.', '2026-03-14 14:58:57', 1),
(4, 4, 1, 2, 'Con gusto, estoy revisando su solicitud y en unos minutos le comparto el estatus.', '2026-03-14 15:10:57', 1),
(5, 4, 4, 1, 'Perfecto, quedo pendiente de su confirmacion. Gracias.', '2026-03-14 15:20:57', 1),
(6, 5, 5, 1, 'Buenos dias, cual es el tiempo estimado de entrega para un pedido de senalizacion?', '2026-03-07 14:58:57', 1),
(7, 5, 2, 2, 'El tiempo promedio de entrega es de 3 a 5 dias habiles dependiendo del volumen.', '2026-03-07 15:28:57', 1),
(8, 5, 5, 1, 'Entendido, con esa informacion puedo programar la compra. Gracias.', '2026-03-08 15:58:57', 1),
(11, 7, 7, 1, 'Quiero una aclaracion sobre la factura de mi compra anterior porque no coincide el importe.', '2026-03-11 14:58:57', 1),
(12, 7, 1, 2, 'Ya validamos su factura y detectamos un ajuste menor. Le enviaremos la correccion hoy mismo.', '2026-03-11 15:38:57', 1),
(13, 8, 8, 1, 'El producto recibido llego con dano en el empaque y quiero reportarlo.', '2026-03-04 14:58:57', 1),
(14, 8, 2, 2, 'Lamentamos lo ocurrido. Ya levantamos el reporte y procederemos con la reposicion.', '2026-03-04 15:23:57', 1),
(15, 8, 8, 1, 'Gracias por el apoyo, quedo atenta a la recoleccion.', '2026-03-05 15:58:57', 1),
(18, 10, 10, 1, 'Buenas tardes, me interesa una capacitacion para brigadas de emergencia.', '2026-03-15 14:58:57', 1),
(19, 10, 1, 2, 'Claro, podemos ofrecerle fechas disponibles y temario segun el numero de participantes.', '2026-03-15 15:16:57', 1),
(20, 10, 10, 1, 'Excelente, por favor envieme opciones para la proxima semana.', '2026-03-15 15:33:57', 1),
(41, 3, 1, 2, 'Vamos a su empresa por ellos los regresamos a los 3 días. El precio de recarga es de $200 por cada uno sería un total de $1200', '2026-03-19 20:13:35', 0),
(42, 3, 1, 2, 'Vamos a su empresa por ellos los regresamos a los 3 días. El precio de recarga es de $200 por cada uno sería un total de $1200', '2026-03-19 20:13:39', 0),
(43, 10, 1, 2, 'Claro, podemos ofrecerle fechas disponibles y temario según el número de participantes.', '2026-03-20 13:18:05', 0),
(44, 3, 1, 2, 'Vamos a su empresa por ellos los regresamos a los 3 días. El precio de recarga es de $200 por cada uno sería un total de $1200', '2026-03-20 15:11:44', 0),
(45, 3, 1, 2, 'Vamos a su empresa por ellos los regresamos a los 3 días. El precio de recarga es de $200 por cada uno sería un total de $1200', '2026-03-20 15:16:44', 0);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `servicios_solicitud`
--

CREATE TABLE `servicios_solicitud` (
  `id` bigint(20) NOT NULL,
  `contacto_id` bigint(20) NOT NULL,
  `tipo_servicio_id` smallint(5) UNSIGNED NOT NULL,
  `estado_servicio_id` tinyint(3) UNSIGNED NOT NULL,
  `responsable` int(11) DEFAULT NULL,
  `fecha_requerida` date NOT NULL,
  `fecha_solicitud` timestamp NOT NULL DEFAULT current_timestamp(),
  `fecha_finalizacion` datetime DEFAULT NULL,
  `observaciones` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `servicios_solicitud`
--

INSERT INTO `servicios_solicitud` (`id`, `contacto_id`, `tipo_servicio_id`, `estado_servicio_id`, `responsable`, `fecha_requerida`, `fecha_solicitud`, `fecha_finalizacion`, `observaciones`) VALUES
(1, 1, 1, 1, 1, '2026-04-08', '2026-01-18 19:22:27', NULL, 'Dictamen de proteccion civil para nave industrial'),
(2, 1, 2, 2, 1, '2026-03-29', '2026-02-02 19:22:27', NULL, 'Plan de contingencia para fuga de gas'),
(3, 1, 3, 3, 2, '2026-02-27', '2026-02-17 19:22:27', '2026-03-01 13:22:27', 'Simulacro completado sin incidentes'),
(4, 2, 4, 1, 1, '2026-04-03', '2026-02-27 19:22:27', NULL, 'Programa interno de proteccion civil nueva sucursal'),
(5, 2, 5, 2, 2, '2026-03-24', '2026-03-09 19:22:27', NULL, 'Mantenimiento correctivo de extintores CO2'),
(6, 2, 3, 4, NULL, '2026-03-14', '2026-03-14 19:22:27', '2026-03-16 13:22:27', 'Simulacro cancelado por mal clima');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tipo_alerta`
--

CREATE TABLE `tipo_alerta` (
  `id` tinyint(3) UNSIGNED NOT NULL,
  `clave` varchar(30) NOT NULL,
  `descripcion` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `tipo_alerta`
--

INSERT INTO `tipo_alerta` (`id`, `clave`, `descripcion`) VALUES
(1, 'visto_bueno', 'Alerta de visto bueno'),
(2, 'mantenimiento', 'Alerta de mantenimiento'),
(3, 'general', 'Alerta general');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tipo_capacitacion`
--

CREATE TABLE `tipo_capacitacion` (
  `id` smallint(5) UNSIGNED NOT NULL,
  `nombre` varchar(150) NOT NULL,
  `precio` decimal(10,2) NOT NULL DEFAULT 0.00 COMMENT 'Precio de la capacitación en pesos'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `tipo_capacitacion`
--

INSERT INTO `tipo_capacitacion` (`id`, `nombre`, `precio`) VALUES
(1, 'Primeros Auxilios', 1200.00),
(2, 'Uso y Manejo de Extintores', 1000.00),
(3, 'Evacuacion', 900.00),
(4, 'Busqueda y Rescate', 1500.00),
(5, 'Conflicto Armado', 2000.00);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tipo_servicio`
--

CREATE TABLE `tipo_servicio` (
  `id` smallint(5) UNSIGNED NOT NULL,
  `nombre` varchar(150) NOT NULL,
  `precio` decimal(10,2) NOT NULL DEFAULT 0.00 COMMENT 'Precio del servicio en pesos'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `tipo_servicio`
--

INSERT INTO `tipo_servicio` (`id`, `nombre`, `precio`) VALUES
(1, 'Dictamenes', 2500.00),
(2, 'Planes de contingencia', 3000.00),
(3, 'Simulacros', 1800.00),
(4, 'Programas internos de proteccion civil', 4500.00),
(5, 'Mantenimiento de extintores', 900.00);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tipo_usuario`
--

CREATE TABLE `tipo_usuario` (
  `id` tinyint(3) UNSIGNED NOT NULL,
  `clave` varchar(10) NOT NULL,
  `descripcion` varchar(80) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `tipo_usuario`
--

INSERT INTO `tipo_usuario` (`id`, `clave`, `descripcion`) VALUES
(1, 'ES', 'Empresa Solicitante'),
(2, 'A', 'Administrador');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `IDEmpresa` int(11) NOT NULL,
  `nombre` varchar(80) NOT NULL,
  `apellido_paterno` varchar(80) NOT NULL,
  `apellido_materno` varchar(80) NOT NULL,
  `email` varchar(120) NOT NULL,
  `telefono` varchar(15) NOT NULL,
  `contrasena_hash` varchar(255) NOT NULL,
  `tipo_usuario_id` tinyint(3) UNSIGNED NOT NULL,
  `estado_cuenta_id` tinyint(3) UNSIGNED NOT NULL,
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp(),
  `fecha_actualizacion` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `IDEmpresa`, `nombre`, `apellido_paterno`, `apellido_materno`, `email`, `telefono`, `contrasena_hash`, `tipo_usuario_id`, `estado_cuenta_id`, `fecha_registro`, `fecha_actualizacion`) VALUES
(1, 2, 'Pedro', 'Acevedo', 'García', 'admin@warnmex.local', '1234567890', 'Admin123!', 2, 2, '2026-03-04 23:05:25', '2026-03-19 21:23:23'),
(2, 2, 'Cesar', 'Infante', 'Parra', 'cesinpa08@warnmex.local', '4923356567', 'Cesar123!', 2, 2, '2026-03-04 23:16:39', '2026-03-19 21:23:23'),
(3, 3, 'Juan', 'Perez', 'Lopez', 'juan.prueba@example.com', '1234567890', 'Juan123!', 1, 2, '2026-03-04 23:58:42', '2026-03-19 21:23:23'),
(4, 4, 'Pedro', 'Perales', 'Guerrero', 'peterperaguerrr@gmail.com', '1837465903', 'Pedro123!', 1, 2, '2026-03-05 01:10:28', '2026-03-19 21:23:23'),
(5, 5, 'Carlos', 'Mendoza', 'Ibarra', 'c.mendoza@falcon.com.mx', '4922001100', 'Carlos123!', 1, 2, '2026-03-19 20:22:55', '2026-03-19 21:23:23'),
(6, 6, 'Sofia', 'Gutierrez', 'Vega', 'sofia.gutierrez@textnoreste.com', '4922002200', 'Sofia123!', 1, 2, '2026-03-19 20:22:55', '2026-03-19 21:23:23'),
(7, 7, 'Fernando', 'Castillo', 'Rios', 'f.castillo@logzac.mx', '4923003300', 'Fernando123!', 1, 2, '2026-03-19 20:22:55', '2026-03-19 21:23:23'),
(8, 8, 'Lucia', 'Morales', 'Zavala', 'lucia.morales@elmartillo.com', '4923004400', 'Lucia123!', 1, 2, '2026-03-19 20:22:55', '2026-03-19 21:23:23'),
(9, 9, 'Roberto', 'Herrera', 'Salinas', 'r.herrera@agrovalle.com', '4924005500', 'Roberto123!', 1, 2, '2026-03-19 20:22:55', '2026-03-19 21:23:23'),
(10, 10, 'Gabriela', 'Sanchez', 'Mendez', 'g.sanchez@clinicasantarosa.com', '4924006600', 'Gabriela123!', 1, 2, '2026-03-19 20:22:55', '2026-03-19 21:23:23'),
(11, 11, 'Miguel', 'Reyes', 'Acosta', 'm.reyes@omegaconstruye.mx', '4925007700', 'Miguel123!', 1, 2, '2026-03-19 20:22:55', '2026-03-19 21:23:23'),
(12, 12, 'Patricia', 'Vargas', 'Espinoza', 'p.vargas@transportenorte.com', '4925008800', 'Patricia123!', 1, 2, '2026-03-19 20:22:55', '2026-03-19 21:23:23');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `alertas`
--
ALTER TABLE `alertas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `FK_Alerta_Tipo` (`tipo_alerta_id`),
  ADD KEY `FK_Alerta_Estado` (`estado_alerta_id`),
  ADD KEY `FK_Alerta_Mant` (`mantenimiento_id`);

--
-- Indices de la tabla `canal_sac`
--
ALTER TABLE `canal_sac`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `clave` (`clave`);

--
-- Indices de la tabla `capacitaciones_solicitud`
--
ALTER TABLE `capacitaciones_solicitud`
  ADD PRIMARY KEY (`id`),
  ADD KEY `FK_Cap_Contacto` (`contacto_id`),
  ADD KEY `FK_Cap_Tipo` (`tipo_capacitacion_id`),
  ADD KEY `FK_Cap_Estado` (`estado_capacitacion_id`);

--
-- Indices de la tabla `categoriaproducto`
--
ALTER TABLE `categoriaproducto`
  ADD PRIMARY KEY (`IDCategoria`),
  ADD UNIQUE KEY `NombreCategoria` (`NombreCategoria`);

--
-- Indices de la tabla `contacto_solicitante`
--
ALTER TABLE `contacto_solicitante`
  ADD PRIMARY KEY (`id`),
  ADD KEY `FK_Contacto_Usuario` (`id_usuario`);

--
-- Indices de la tabla `cotizacion`
--
ALTER TABLE `cotizacion`
  ADD PRIMARY KEY (`IDCotizacion`),
  ADD KEY `FK_Cotizacion_Empresa` (`IDEmpresa`),
  ADD KEY `FK_Cotizacion_Usuario` (`id_usuario`),
  ADD KEY `FK_Cotizacion_Estado` (`estado_cotizacion_id`);

--
-- Indices de la tabla `cotizaciondetalle`
--
ALTER TABLE `cotizaciondetalle`
  ADD PRIMARY KEY (`IDDetalle`),
  ADD UNIQUE KEY `UQ_CotDet_Cot_Prod` (`IDCotizacion`,`IDProducto`),
  ADD KEY `FK_CotDet_Prod` (`IDProducto`);

--
-- Indices de la tabla `empresa`
--
ALTER TABLE `empresa`
  ADD PRIMARY KEY (`IDEmpresa`),
  ADD UNIQUE KEY `UQ_Empresa_Nombre` (`Nombre`);

--
-- Indices de la tabla `estado_alerta`
--
ALTER TABLE `estado_alerta`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `clave` (`clave`);

--
-- Indices de la tabla `estado_capacitacion`
--
ALTER TABLE `estado_capacitacion`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `clave` (`clave`);

--
-- Indices de la tabla `estado_cotizacion`
--
ALTER TABLE `estado_cotizacion`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `clave` (`clave`);

--
-- Indices de la tabla `estado_cuenta`
--
ALTER TABLE `estado_cuenta`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `clave` (`clave`);

--
-- Indices de la tabla `estado_mantenimiento`
--
ALTER TABLE `estado_mantenimiento`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `clave` (`clave`);

--
-- Indices de la tabla `estado_sac`
--
ALTER TABLE `estado_sac`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `clave` (`clave`);

--
-- Indices de la tabla `estado_servicio`
--
ALTER TABLE `estado_servicio`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `clave` (`clave`);

--
-- Indices de la tabla `login_intentos`
--
ALTER TABLE `login_intentos`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uniq_email_ip` (`email`,`ip_address`);

--
-- Indices de la tabla `mantenimientos`
--
ALTER TABLE `mantenimientos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `FK_Mant_Prod` (`extintor_id`),
  ADD KEY `FK_Mant_Estado` (`estado_mantenimiento_id`);

--
-- Indices de la tabla `producto`
--
ALTER TABLE `producto`
  ADD PRIMARY KEY (`IDProducto`),
  ADD UNIQUE KEY `UQ_Producto_Categoria_Nombre` (`IDCategoria`,`NombreProducto`);

--
-- Indices de la tabla `remitente_tipo`
--
ALTER TABLE `remitente_tipo`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `clave` (`clave`);

--
-- Indices de la tabla `sac_consultas`
--
ALTER TABLE `sac_consultas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `FK_SAC_Cliente` (`cliente_id`),
  ADD KEY `FK_SAC_Atendedor` (`usuario_atendedor`),
  ADD KEY `FK_SAC_Estado` (`estado_sac_id`),
  ADD KEY `FK_SAC_Canal` (`canal_sac_id`);

--
-- Indices de la tabla `sac_mensajes`
--
ALTER TABLE `sac_mensajes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `FK_SAC_Msg_Consulta` (`consulta_id`),
  ADD KEY `FK_SAC_Msg_Tipo` (`remitente_tipo_id`),
  ADD KEY `FK_SAC_Msg_Usuario` (`remitente_id`);

--
-- Indices de la tabla `servicios_solicitud`
--
ALTER TABLE `servicios_solicitud`
  ADD PRIMARY KEY (`id`),
  ADD KEY `FK_Serv_Contacto` (`contacto_id`),
  ADD KEY `FK_Serv_Tipo` (`tipo_servicio_id`),
  ADD KEY `FK_Serv_Estado` (`estado_servicio_id`),
  ADD KEY `FK_Serv_Responsable` (`responsable`);

--
-- Indices de la tabla `tipo_alerta`
--
ALTER TABLE `tipo_alerta`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `clave` (`clave`);

--
-- Indices de la tabla `tipo_capacitacion`
--
ALTER TABLE `tipo_capacitacion`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nombre` (`nombre`);

--
-- Indices de la tabla `tipo_servicio`
--
ALTER TABLE `tipo_servicio`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nombre` (`nombre`);

--
-- Indices de la tabla `tipo_usuario`
--
ALTER TABLE `tipo_usuario`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `clave` (`clave`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `FK_Usuario_Empresa` (`IDEmpresa`),
  ADD KEY `FK_Usuario_Tipo` (`tipo_usuario_id`),
  ADD KEY `FK_Usuario_Estado` (`estado_cuenta_id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `alertas`
--
ALTER TABLE `alertas`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9011;

--
-- AUTO_INCREMENT de la tabla `canal_sac`
--
ALTER TABLE `canal_sac`
  MODIFY `id` tinyint(3) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `capacitaciones_solicitud`
--
ALTER TABLE `capacitaciones_solicitud`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `categoriaproducto`
--
ALTER TABLE `categoriaproducto`
  MODIFY `IDCategoria` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `contacto_solicitante`
--
ALTER TABLE `contacto_solicitante`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT de la tabla `cotizacion`
--
ALTER TABLE `cotizacion`
  MODIFY `IDCotizacion` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=44;

--
-- AUTO_INCREMENT de la tabla `cotizaciondetalle`
--
ALTER TABLE `cotizaciondetalle`
  MODIFY `IDDetalle` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=72;

--
-- AUTO_INCREMENT de la tabla `empresa`
--
ALTER TABLE `empresa`
  MODIFY `IDEmpresa` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT de la tabla `estado_alerta`
--
ALTER TABLE `estado_alerta`
  MODIFY `id` tinyint(3) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `estado_capacitacion`
--
ALTER TABLE `estado_capacitacion`
  MODIFY `id` tinyint(3) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `estado_cotizacion`
--
ALTER TABLE `estado_cotizacion`
  MODIFY `id` tinyint(3) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `estado_cuenta`
--
ALTER TABLE `estado_cuenta`
  MODIFY `id` tinyint(3) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `estado_mantenimiento`
--
ALTER TABLE `estado_mantenimiento`
  MODIFY `id` tinyint(3) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `estado_sac`
--
ALTER TABLE `estado_sac`
  MODIFY `id` tinyint(3) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `estado_servicio`
--
ALTER TABLE `estado_servicio`
  MODIFY `id` tinyint(3) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `login_intentos`
--
ALTER TABLE `login_intentos`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `mantenimientos`
--
ALTER TABLE `mantenimientos`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9014;

--
-- AUTO_INCREMENT de la tabla `producto`
--
ALTER TABLE `producto`
  MODIFY `IDProducto` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT de la tabla `remitente_tipo`
--
ALTER TABLE `remitente_tipo`
  MODIFY `id` tinyint(3) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `sac_consultas`
--
ALTER TABLE `sac_consultas`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT de la tabla `sac_mensajes`
--
ALTER TABLE `sac_mensajes`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;

--
-- AUTO_INCREMENT de la tabla `servicios_solicitud`
--
ALTER TABLE `servicios_solicitud`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `tipo_alerta`
--
ALTER TABLE `tipo_alerta`
  MODIFY `id` tinyint(3) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `tipo_capacitacion`
--
ALTER TABLE `tipo_capacitacion`
  MODIFY `id` smallint(5) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `tipo_servicio`
--
ALTER TABLE `tipo_servicio`
  MODIFY `id` smallint(5) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `tipo_usuario`
--
ALTER TABLE `tipo_usuario`
  MODIFY `id` tinyint(3) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `alertas`
--
ALTER TABLE `alertas`
  ADD CONSTRAINT `FK_Alerta_Estado` FOREIGN KEY (`estado_alerta_id`) REFERENCES `estado_alerta` (`id`),
  ADD CONSTRAINT `FK_Alerta_Mant` FOREIGN KEY (`mantenimiento_id`) REFERENCES `mantenimientos` (`id`),
  ADD CONSTRAINT `FK_Alerta_Tipo` FOREIGN KEY (`tipo_alerta_id`) REFERENCES `tipo_alerta` (`id`);

--
-- Filtros para la tabla `capacitaciones_solicitud`
--
ALTER TABLE `capacitaciones_solicitud`
  ADD CONSTRAINT `FK_Cap_Contacto` FOREIGN KEY (`contacto_id`) REFERENCES `contacto_solicitante` (`id`),
  ADD CONSTRAINT `FK_Cap_Estado` FOREIGN KEY (`estado_capacitacion_id`) REFERENCES `estado_capacitacion` (`id`),
  ADD CONSTRAINT `FK_Cap_Tipo` FOREIGN KEY (`tipo_capacitacion_id`) REFERENCES `tipo_capacitacion` (`id`);

--
-- Filtros para la tabla `contacto_solicitante`
--
ALTER TABLE `contacto_solicitante`
  ADD CONSTRAINT `FK_Contacto_Usuario` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id`);

--
-- Filtros para la tabla `cotizacion`
--
ALTER TABLE `cotizacion`
  ADD CONSTRAINT `FK_Cotizacion_Empresa` FOREIGN KEY (`IDEmpresa`) REFERENCES `empresa` (`IDEmpresa`),
  ADD CONSTRAINT `FK_Cotizacion_Estado` FOREIGN KEY (`estado_cotizacion_id`) REFERENCES `estado_cotizacion` (`id`),
  ADD CONSTRAINT `FK_Cotizacion_Usuario` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id`);

--
-- Filtros para la tabla `cotizaciondetalle`
--
ALTER TABLE `cotizaciondetalle`
  ADD CONSTRAINT `FK_CotDet_Cot` FOREIGN KEY (`IDCotizacion`) REFERENCES `cotizacion` (`IDCotizacion`) ON DELETE CASCADE,
  ADD CONSTRAINT `FK_CotDet_Prod` FOREIGN KEY (`IDProducto`) REFERENCES `producto` (`IDProducto`);

--
-- Filtros para la tabla `mantenimientos`
--
ALTER TABLE `mantenimientos`
  ADD CONSTRAINT `FK_Mant_Estado` FOREIGN KEY (`estado_mantenimiento_id`) REFERENCES `estado_mantenimiento` (`id`),
  ADD CONSTRAINT `FK_Mant_Prod` FOREIGN KEY (`extintor_id`) REFERENCES `producto` (`IDProducto`);

--
-- Filtros para la tabla `producto`
--
ALTER TABLE `producto`
  ADD CONSTRAINT `FK_Producto_Categoria` FOREIGN KEY (`IDCategoria`) REFERENCES `categoriaproducto` (`IDCategoria`);

--
-- Filtros para la tabla `sac_consultas`
--
ALTER TABLE `sac_consultas`
  ADD CONSTRAINT `FK_SAC_Atendedor` FOREIGN KEY (`usuario_atendedor`) REFERENCES `usuarios` (`id`),
  ADD CONSTRAINT `FK_SAC_Canal` FOREIGN KEY (`canal_sac_id`) REFERENCES `canal_sac` (`id`),
  ADD CONSTRAINT `FK_SAC_Cliente` FOREIGN KEY (`cliente_id`) REFERENCES `usuarios` (`id`),
  ADD CONSTRAINT `FK_SAC_Estado` FOREIGN KEY (`estado_sac_id`) REFERENCES `estado_sac` (`id`);

--
-- Filtros para la tabla `sac_mensajes`
--
ALTER TABLE `sac_mensajes`
  ADD CONSTRAINT `FK_SAC_Msg_Consulta` FOREIGN KEY (`consulta_id`) REFERENCES `sac_consultas` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `FK_SAC_Msg_Tipo` FOREIGN KEY (`remitente_tipo_id`) REFERENCES `remitente_tipo` (`id`),
  ADD CONSTRAINT `FK_SAC_Msg_Usuario` FOREIGN KEY (`remitente_id`) REFERENCES `usuarios` (`id`);

--
-- Filtros para la tabla `servicios_solicitud`
--
ALTER TABLE `servicios_solicitud`
  ADD CONSTRAINT `FK_Serv_Contacto` FOREIGN KEY (`contacto_id`) REFERENCES `contacto_solicitante` (`id`),
  ADD CONSTRAINT `FK_Serv_Estado` FOREIGN KEY (`estado_servicio_id`) REFERENCES `estado_servicio` (`id`),
  ADD CONSTRAINT `FK_Serv_Responsable` FOREIGN KEY (`responsable`) REFERENCES `usuarios` (`id`),
  ADD CONSTRAINT `FK_Serv_Tipo` FOREIGN KEY (`tipo_servicio_id`) REFERENCES `tipo_servicio` (`id`);

--
-- Filtros para la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD CONSTRAINT `FK_Usuario_Empresa` FOREIGN KEY (`IDEmpresa`) REFERENCES `empresa` (`IDEmpresa`),
  ADD CONSTRAINT `FK_Usuario_Estado` FOREIGN KEY (`estado_cuenta_id`) REFERENCES `estado_cuenta` (`id`),
  ADD CONSTRAINT `FK_Usuario_Tipo` FOREIGN KEY (`tipo_usuario_id`) REFERENCES `tipo_usuario` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
