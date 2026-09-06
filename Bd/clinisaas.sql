-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: localhost
-- Tiempo de generación: 06-09-2026 a las 21:55:40
-- Versión del servidor: 8.0.43
-- Versión de PHP: 8.3.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `clinisaas`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `accesos_soporte_saas`
--

CREATE TABLE `accesos_soporte_saas` (
  `id_acceso` bigint UNSIGNED NOT NULL,
  `superadmin_id` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `motivo` varchar(500) NOT NULL,
  `fecha_inicio` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `fecha_fin` datetime DEFAULT NULL,
  `ip` varchar(45) DEFAULT NULL,
  `estado` enum('ACTIVO','FINALIZADO','REVOCADO') NOT NULL DEFAULT 'ACTIVO'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `alergias_catalogo`
--

CREATE TABLE `alergias_catalogo` (
  `id_alergia` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `nombre` varchar(180) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `tipo` enum('MEDICAMENTO','ALIMENTO','AMBIENTAL','OTRO') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'OTRO',
  `estado` tinyint(1) NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `almacenes`
--

CREATE TABLE `almacenes` (
  `id_almacen` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `sede_id` bigint UNSIGNED NOT NULL,
  `codigo` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nombre` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `tipo` enum('GENERAL','FARMACIA','LABORATORIO','OTRO') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `estado` tinyint(1) NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `antecedentes_catalogo`
--

CREATE TABLE `antecedentes_catalogo` (
  `id_antecedente` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `nombre` varchar(180) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `categoria` enum('PERSONAL','FAMILIAR','QUIRURGICO','OBSTETRICO','HABITO','OTRO') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `estado` tinyint(1) NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `archivos_gestion`
--

CREATE TABLE `archivos_gestion` (
  `id_archivo` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `documento_gestion_id` bigint UNSIGNED NOT NULL,
  `codigo_archivo` varchar(60) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ubicacion_fisica` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `fecha_archivo` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `archivado_por` bigint UNSIGNED DEFAULT NULL,
  `observacion` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `areas`
--

CREATE TABLE `areas` (
  `id_area` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `sede_id` bigint UNSIGNED NOT NULL,
  `codigo` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nombre` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `descripcion` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `estado` tinyint(1) NOT NULL DEFAULT '1',
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `areas`
--

INSERT INTO `areas` (`id_area`, `clinica_id`, `sede_id`, `codigo`, `nombre`, `descripcion`, `estado`, `deleted_at`) VALUES
(1, 3, 3, 'A1', 'Area Medica', NULL, 1, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `asientos_contables`
--

CREATE TABLE `asientos_contables` (
  `id_asiento` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `sede_id` bigint UNSIGNED DEFAULT NULL,
  `numero` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `fecha` date NOT NULL,
  `glosa` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `referencia_tipo` varchar(60) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `referencia_id` bigint UNSIGNED DEFAULT NULL,
  `estado` enum('BORRADOR','CONTABILIZADO','ANULADO') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'BORRADOR',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `asiento_detalle`
--

CREATE TABLE `asiento_detalle` (
  `id_detalle` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `asiento_id` bigint UNSIGNED NOT NULL,
  `cuenta_id` bigint UNSIGNED NOT NULL,
  `debe` decimal(14,2) NOT NULL DEFAULT '0.00',
  `haber` decimal(14,2) NOT NULL DEFAULT '0.00',
  `descripcion` varchar(300) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `atenciones`
--

CREATE TABLE `atenciones` (
  `id_atencion` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `sede_id` bigint UNSIGNED NOT NULL,
  `uuid` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `numero_atencion` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `paciente_id` bigint UNSIGNED NOT NULL,
  `cita_id` bigint UNSIGNED DEFAULT NULL,
  `servicio_id` bigint UNSIGNED NOT NULL,
  `profesional_id` bigint UNSIGNED DEFAULT NULL,
  `financiador_id` bigint UNSIGNED DEFAULT NULL,
  `tipo_atencion` enum('CONSULTA_EXTERNA','EMERGENCIA','HOSPITALIZACION','PROCEDIMIENTO') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `fecha_ingreso` datetime NOT NULL,
  `fecha_egreso` datetime DEFAULT NULL,
  `estado` enum('ABIERTA','EN_ATENCION','FINALIZADA','CANCELADA') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'ABIERTA',
  `observacion` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `atencion_diagnostico`
--

CREATE TABLE `atencion_diagnostico` (
  `id_atencion_diagnostico` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `atencion_id` bigint UNSIGNED NOT NULL,
  `diagnostico_id` bigint UNSIGNED NOT NULL,
  `tipo` enum('PRESUNTIVO','DEFINITIVO','REPETITIVO') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `principal` tinyint(1) NOT NULL DEFAULT '0',
  `observacion` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `atencion_procedimiento`
--

CREATE TABLE `atencion_procedimiento` (
  `id_atencion_procedimiento` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `atencion_id` bigint UNSIGNED NOT NULL,
  `procedimiento_id` bigint UNSIGNED NOT NULL,
  `cantidad` decimal(10,2) NOT NULL DEFAULT '1.00',
  `precio` decimal(12,2) NOT NULL DEFAULT '0.00',
  `realizado_por` bigint UNSIGNED DEFAULT NULL,
  `fecha` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `audit_logs`
--

CREATE TABLE `audit_logs` (
  `id_audit` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED DEFAULT NULL,
  `sede_id` bigint UNSIGNED DEFAULT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `action` varchar(80) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `module` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `entity` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `entity_id` bigint UNSIGNED DEFAULT NULL,
  `old_values` json DEFAULT NULL,
  `new_values` json DEFAULT NULL,
  `ip` varchar(45) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `request_id` varchar(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cajas`
--

CREATE TABLE `cajas` (
  `id_caja` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `sede_id` bigint UNSIGNED NOT NULL,
  `codigo` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nombre` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `estado` tinyint(1) NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `caja_sesiones`
--

CREATE TABLE `caja_sesiones` (
  `id_caja_sesion` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `sede_id` bigint UNSIGNED NOT NULL,
  `caja_id` bigint UNSIGNED NOT NULL,
  `usuario_id` bigint UNSIGNED NOT NULL,
  `fecha_apertura` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `fecha_cierre` datetime DEFAULT NULL,
  `monto_apertura` decimal(12,2) NOT NULL DEFAULT '0.00',
  `monto_cierre` decimal(12,2) DEFAULT NULL,
  `estado` enum('ABIERTA','CERRADA') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'ABIERTA'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `camas`
--

CREATE TABLE `camas` (
  `id_cama` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `sede_id` bigint UNSIGNED NOT NULL,
  `habitacion_id` bigint UNSIGNED NOT NULL,
  `codigo` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `estado` enum('LIBRE','OCUPADA','LIMPIEZA','MANTENIMIENTO') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'LIBRE'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cama_movimientos`
--

CREATE TABLE `cama_movimientos` (
  `id_movimiento` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `hospitalizacion_id` bigint UNSIGNED NOT NULL,
  `cama_id` bigint UNSIGNED NOT NULL,
  `fecha_inicio` datetime NOT NULL,
  `fecha_fin` datetime DEFAULT NULL,
  `motivo_cambio` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cambios_turno_personal`
--

CREATE TABLE `cambios_turno_personal` (
  `id_cambio_turno` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `programacion_origen_id` bigint UNSIGNED NOT NULL,
  `empleado_reemplazo_id` bigint UNSIGNED NOT NULL,
  `motivo` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `aprobado_por` bigint UNSIGNED DEFAULT NULL,
  `fecha_solicitud` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `estado` enum('PENDIENTE','APROBADO','RECHAZADO') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'PENDIENTE'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cargos`
--

CREATE TABLE `cargos` (
  `id_cargo` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `codigo` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nombre` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `estado` tinyint(1) NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `categorias_producto`
--

CREATE TABLE `categorias_producto` (
  `id_categoria` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `nombre` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `estado` tinyint(1) NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cirugias`
--

CREATE TABLE `cirugias` (
  `id_cirugia` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `sede_id` bigint UNSIGNED NOT NULL,
  `atencion_id` bigint UNSIGNED NOT NULL,
  `quirofano_id` bigint UNSIGNED NOT NULL,
  `medico_cirujano_id` bigint UNSIGNED NOT NULL,
  `medico_anestesiologo_id` bigint UNSIGNED DEFAULT NULL,
  `tipo_cirugia` enum('ELECTIVA','EMERGENCIA') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'ELECTIVA',
  `diagnostico_preoperatorio` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `procedimiento_programado` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `fecha_programada` datetime NOT NULL,
  `fecha_inicio` datetime DEFAULT NULL,
  `fecha_fin` datetime DEFAULT NULL,
  `estado` enum('PROGRAMADA','EN_PREPARACION','EN_CURSO','FINALIZADA','CANCELADA') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'PROGRAMADA',
  `observaciones` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cirugia_equipo`
--

CREATE TABLE `cirugia_equipo` (
  `id_cirugia_equipo` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `cirugia_id` bigint UNSIGNED NOT NULL,
  `empleado_id` bigint UNSIGNED NOT NULL,
  `rol` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cirugia_insumos`
--

CREATE TABLE `cirugia_insumos` (
  `id_cirugia_insumo` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `cirugia_id` bigint UNSIGNED NOT NULL,
  `producto_id` bigint UNSIGNED NOT NULL,
  `lote_id` bigint UNSIGNED DEFAULT NULL,
  `cantidad` decimal(12,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cirugia_notas_operatorias`
--

CREATE TABLE `cirugia_notas_operatorias` (
  `id_nota_operatoria` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `cirugia_id` bigint UNSIGNED NOT NULL,
  `diagnostico_postoperatorio` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `procedimiento_realizado` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `hallazgos` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `complicaciones` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `tecnica_quirurgica` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `sangrado_estimado_ml` decimal(10,2) DEFAULT NULL,
  `piezas_enviadas_patologia` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `indicaciones_postoperatorias` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `fecha_registro` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `citas`
--

CREATE TABLE `citas` (
  `id_cita` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `sede_id` bigint UNSIGNED NOT NULL,
  `uuid` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `codigo_cita` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `paciente_id` bigint UNSIGNED NOT NULL,
  `programacion_id` bigint UNSIGNED NOT NULL,
  `financiador_id` bigint UNSIGNED DEFAULT NULL,
  `fecha_cita` date NOT NULL,
  `hora_cita` time NOT NULL,
  `orden` smallint UNSIGNED DEFAULT NULL,
  `origen` enum('PRESENCIAL','WEB','CALL_CENTER','REFERENCIA','OTRO') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'PRESENCIAL',
  `estado` enum('RESERVADA','CONFIRMADA','ATENDIDA','NO_ASISTIO','CANCELADA','REPROGRAMADA') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'RESERVADA',
  `observacion` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `citas`
--

INSERT INTO `citas` (`id_cita`, `clinica_id`, `sede_id`, `uuid`, `codigo_cita`, `paciente_id`, `programacion_id`, `financiador_id`, `fecha_cita`, `hora_cita`, `orden`, `origen`, `estado`, `observacion`, `created_at`) VALUES
(1, 1, 1, '80f9eb1e9f480add59e0c91d6b3934c7', 'C-1-0', 1, 1, NULL, '2026-08-31', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(2, 1, 1, '37157d4f32ec22b4981d84cf77ca4a2a', 'C-1-1', 1, 1, NULL, '2026-08-31', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(3, 1, 1, '5e9fa7dfd69a32c331c57176f93ec53c', 'C-1-2', 1, 1, NULL, '2026-08-31', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(4, 1, 1, 'd639b93a67a9479844889803ba83ea35', 'C-1-3', 1, 1, NULL, '2026-08-31', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(5, 1, 1, '2e7c4297a0daad085d6d64364f91f14d', 'C-1-4', 1, 1, NULL, '2026-08-31', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(6, 1, 1, '9df0faa08832eb5ba8894bc7f6f47c67', 'C-1-5', 1, 1, NULL, '2026-08-31', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(7, 1, 1, '8fc59f9461a007d955ffee0354a6346d', 'C-1-6', 1, 1, NULL, '2026-08-31', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(8, 1, 1, '305188e60fd10ddc346a00d0936600fb', 'C-1-7', 1, 1, NULL, '2026-08-31', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(9, 1, 1, '19cad0590ee011a34768fabbc1702c8e', 'C-1-8', 1, 1, NULL, '2026-08-31', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(10, 1, 1, '9dfe2a6bf526cb65d94745f4aa8f195f', 'C-1-9', 1, 1, NULL, '2026-08-31', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(11, 1, 1, 'e7eb6d87635bc8e8ecf2cbaf7f915025', 'C-1-10', 1, 1, NULL, '2026-08-31', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(12, 1, 1, 'abbc99125e9655b343a1e58d3530f804', 'C-1-11', 1, 1, NULL, '2026-08-31', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(13, 1, 1, '52846eef075043b731e4de0f8f2af1ba', 'C-1-12', 1, 1, NULL, '2026-08-31', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(14, 1, 1, '10d9a21d2716b27cd042df9466d7d1a6', 'C-1-13', 1, 1, NULL, '2026-08-31', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(15, 1, 1, 'dff1ca9926960d0d5cb1c0fd45e050ac', 'C-1-14', 1, 1, NULL, '2026-08-31', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(16, 1, 1, '2e1c699844d5170a97ebde5fa734b7aa', 'C-2-0', 1, 2, NULL, '2026-08-31', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(17, 1, 1, '605356bef7f74418f226b8ad7b6e561c', 'C-2-1', 1, 2, NULL, '2026-08-31', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(18, 1, 1, 'baa9535ba81b2c5ff00d9526285343a7', 'C-2-2', 1, 2, NULL, '2026-08-31', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(19, 1, 1, '941e6f2d9ee4703e1f4bbe22dd518291', 'C-2-3', 1, 2, NULL, '2026-08-31', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(20, 1, 1, '6c7b03e92e74d86c9ad704902f7c2e93', 'C-2-4', 1, 2, NULL, '2026-08-31', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(21, 1, 1, 'b7269c41bb2cc01bde477c99aca5d9bc', 'C-2-5', 1, 2, NULL, '2026-08-31', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(22, 1, 1, '49755639afe4b4eafe3b3dc8c28a0fa6', 'C-2-6', 1, 2, NULL, '2026-08-31', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(23, 1, 1, '29047ccc18634bd58b36036ce151da62', 'C-2-7', 1, 2, NULL, '2026-08-31', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(24, 1, 1, '04b021fe8f9492a872f554786d43f4f2', 'C-2-8', 1, 2, NULL, '2026-08-31', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(25, 1, 1, '4b451e1ab337897b440c938a972d4caf', 'C-2-9', 1, 2, NULL, '2026-08-31', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(26, 1, 1, '352a3b9ad1bada74f7d07b96c08b1471', 'C-2-10', 1, 2, NULL, '2026-08-31', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(27, 1, 1, '5430299d8c1174d4a3f999aa44e85a18', 'C-2-11', 1, 2, NULL, '2026-08-31', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(28, 1, 1, 'a975571f5b4d3d269a813ed8f313a1db', 'C-2-12', 1, 2, NULL, '2026-08-31', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(29, 1, 1, 'e4ab4f6fe7d442efc17f90e902ef1488', 'C-2-13', 1, 2, NULL, '2026-08-31', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(30, 1, 1, 'affaf78924e01f10bae8e9d1f2d54ad0', 'C-2-14', 1, 2, NULL, '2026-08-31', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(31, 1, 1, '9df54eae609f842a0c958cd92225dc5c', 'C-3-0', 1, 3, NULL, '2026-08-31', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(32, 1, 1, 'c5f1a28cee408fc694d851d283e7b1a6', 'C-3-1', 1, 3, NULL, '2026-08-31', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(33, 1, 1, 'd62d910b6b0e0eee2234271bd7ec7866', 'C-3-2', 1, 3, NULL, '2026-08-31', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(34, 1, 1, '89fdb7b7989f2c815e7c881d6ca0ef87', 'C-3-3', 1, 3, NULL, '2026-08-31', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(35, 1, 1, '9fb0bde497a9b45c05cdefd2c2b79cfa', 'C-3-4', 1, 3, NULL, '2026-08-31', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(36, 1, 1, '543d8a4d45e526a86f803a69c0f7b19c', 'C-3-5', 1, 3, NULL, '2026-08-31', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(37, 1, 1, '2fd47b1f4f14058df21422139c3035ba', 'C-3-6', 1, 3, NULL, '2026-08-31', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(38, 1, 1, '812b777d8cd026ff328de5c4a221c255', 'C-3-7', 1, 3, NULL, '2026-08-31', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(39, 1, 1, '2449ecc3c93fbacba572789cd7902752', 'C-3-8', 1, 3, NULL, '2026-08-31', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(40, 1, 1, 'fa6633318f81142b86dbc241a42df8dc', 'C-3-9', 1, 3, NULL, '2026-08-31', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(41, 1, 1, 'dcb9c01944f73cc805cb3bac561725fa', 'C-3-10', 1, 3, NULL, '2026-08-31', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(42, 1, 1, '146eca4547b487b020486a6f0c18d99d', 'C-3-11', 1, 3, NULL, '2026-08-31', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(43, 1, 1, 'f99beae2ca76cba388a0bc4449769848', 'C-3-12', 1, 3, NULL, '2026-08-31', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(44, 1, 1, '5211d544b620466ab1ca2ae95ad6d349', 'C-4-0', 1, 4, NULL, '2026-08-31', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(45, 1, 1, '876dbd43813c5a67d6a82443c09b8660', 'C-4-1', 1, 4, NULL, '2026-08-31', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(46, 1, 1, '3f21a71995aca7bf564916d1c7b524d8', 'C-4-2', 1, 4, NULL, '2026-08-31', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(47, 1, 1, '9cda8534462b4dec7e45a0f63e2d03cc', 'C-4-3', 1, 4, NULL, '2026-08-31', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(48, 1, 1, '1b5f836702a8512dcc18ba871194ca95', 'C-4-4', 1, 4, NULL, '2026-08-31', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(49, 1, 1, 'fab373d9a1482332a34182e9b3e95e3d', 'C-4-5', 1, 4, NULL, '2026-08-31', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(50, 1, 1, '53abd9f3b14f8cc4c95b867c2fac5fd1', 'C-4-6', 1, 4, NULL, '2026-08-31', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(51, 1, 1, '85ec6c1fe35659fd45a8ae1ffb37cfca', 'C-4-7', 1, 4, NULL, '2026-08-31', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(52, 1, 1, '300065f7dee49899bf93372c1e66aa7a', 'C-4-8', 1, 4, NULL, '2026-08-31', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(53, 1, 1, '688e97afee03460bc228a35ce5c55493', 'C-4-9', 1, 4, NULL, '2026-08-31', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(54, 1, 1, 'c4cd4a791b3aa188168afce39793d91f', 'C-4-10', 1, 4, NULL, '2026-08-31', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(55, 1, 1, '3aa362a4ea04af963fcdb5bae84a9a59', 'C-5-0', 1, 5, NULL, '2026-08-31', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(56, 1, 1, '727830c209000a0329d98b0b471b8bf1', 'C-5-1', 1, 5, NULL, '2026-08-31', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(57, 1, 1, '8ff73bedc2e378e3c732975d26ca40ce', 'C-5-2', 1, 5, NULL, '2026-08-31', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(58, 1, 1, '2e8511a025d86cc9d95043abc44e72e9', 'C-5-3', 1, 5, NULL, '2026-08-31', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(59, 1, 1, 'e8bac68d187b32923bc85d503a4ce7de', 'C-5-4', 1, 5, NULL, '2026-08-31', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(60, 1, 1, 'f1e88f6eac46d730756a20caa1fc67b9', 'C-5-5', 1, 5, NULL, '2026-08-31', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(61, 1, 1, 'bcbcb8503300e0272346a164998c99d7', 'C-6-0', 1, 6, NULL, '2026-08-31', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(62, 1, 1, '6bc8ca86b8e8d0732cd0592052254027', 'C-6-1', 1, 6, NULL, '2026-08-31', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(63, 1, 1, '6af2280254f054d3269c02a23f5381f4', 'C-6-2', 1, 6, NULL, '2026-08-31', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(64, 1, 1, '779cc8eeb62ade1e6db1abe1c0796897', 'C-6-3', 1, 6, NULL, '2026-08-31', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(65, 1, 1, 'efacef5e65ff085df83bade8a6a06fa6', 'C-6-4', 1, 6, NULL, '2026-08-31', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(66, 1, 1, '654b345620c171b5dccfe79371bf3632', 'C-6-5', 1, 6, NULL, '2026-08-31', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(67, 1, 1, '2158b42a2492fc7648b92cb59f056cd4', 'C-6-6', 1, 6, NULL, '2026-08-31', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(68, 1, 1, '6a3de1e4cf0012508ad5f9a176b2817a', 'C-7-0', 1, 7, NULL, '2026-08-31', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(69, 1, 1, 'e5ac368dcf65ad7e3d5175576027333c', 'C-7-1', 1, 7, NULL, '2026-08-31', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(70, 1, 1, '4087005296bee0065b3091be2fa75f8a', 'C-8-0', 1, 8, NULL, '2026-08-30', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(71, 1, 1, '2b88e041a6bb1bcd49a38abd9c0cf1c7', 'C-8-1', 1, 8, NULL, '2026-08-30', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(72, 1, 1, '8496d2f28ef62ffde215ac6d80d86fbf', 'C-8-2', 1, 8, NULL, '2026-08-30', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(73, 1, 1, '5c33d30fc34278404bff887244aaa1d8', 'C-8-3', 1, 8, NULL, '2026-08-30', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(74, 1, 1, 'c8b8baadb5a1de4dad201f0c41b10c62', 'C-8-4', 1, 8, NULL, '2026-08-30', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(75, 1, 1, '9bb2ed7e4ace697b7fb6d27ba9e50372', 'C-8-5', 1, 8, NULL, '2026-08-30', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(76, 1, 1, 'd45b0e094fc95b03be7426b65b6ea295', 'C-8-6', 1, 8, NULL, '2026-08-30', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(77, 1, 1, '7a0cbbd481fb0eb69cb71a036e20b2ac', 'C-8-7', 1, 8, NULL, '2026-08-30', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(78, 1, 1, '281e97452340c5ee93f159fc684271bc', 'C-8-8', 1, 8, NULL, '2026-08-30', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(79, 1, 1, '13be41d50d35e25b505dd9d3a4c50801', 'C-8-9', 1, 8, NULL, '2026-08-30', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(80, 1, 1, 'a6e8f928e09682b9bf5a0d17768de6b2', 'C-8-10', 1, 8, NULL, '2026-08-30', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(81, 1, 1, '842a84e0cfea65d7eef7c8989224691a', 'C-8-11', 1, 8, NULL, '2026-08-30', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(82, 1, 1, 'e24e335bc8e14df46ab21a9a2b87a6fe', 'C-8-12', 1, 8, NULL, '2026-08-30', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(83, 1, 1, 'f9a5078e71584f3b7b71d0c6bab33759', 'C-8-13', 1, 8, NULL, '2026-08-30', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(84, 1, 1, '5f6002644472be23819436fe909cc96f', 'C-8-14', 1, 8, NULL, '2026-08-30', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(85, 1, 1, '7e6dfd1717a1c5a1d57d86693da0600e', 'C-8-15', 1, 8, NULL, '2026-08-30', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(86, 1, 1, 'e5df0cf694afdd38366b01a8227e6a2b', 'C-9-0', 1, 9, NULL, '2026-08-30', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(87, 1, 1, 'c2ffdc179331cba3743b2257154f2073', 'C-9-1', 1, 9, NULL, '2026-08-30', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(88, 1, 1, '7b4ec31b2c5393816788b9cee98744b7', 'C-9-2', 1, 9, NULL, '2026-08-30', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(89, 1, 1, '58155fcbd33d507a7204744d63398f53', 'C-9-3', 1, 9, NULL, '2026-08-30', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(90, 1, 1, '2650850883b0535bf7610fedcc1fe220', 'C-9-4', 1, 9, NULL, '2026-08-30', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(91, 1, 1, '2cf7b244da4e51a62439d33c606bfab0', 'C-9-5', 1, 9, NULL, '2026-08-30', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(92, 1, 1, 'e2b138a85fae1fd944a4cc75e2f30af0', 'C-9-6', 1, 9, NULL, '2026-08-30', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(93, 1, 1, 'acb4c2f98f2e017ca432e2e3a67e385a', 'C-9-7', 1, 9, NULL, '2026-08-30', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(94, 1, 1, 'e219aacc4e1d0261a1b2c3eca564db0f', 'C-9-8', 1, 9, NULL, '2026-08-30', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(95, 1, 1, 'af55982cbe228ee105b0057b4739ffe5', 'C-9-9', 1, 9, NULL, '2026-08-30', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(96, 1, 1, '6e42c0b58e10db6e742d7be278b14386', 'C-9-10', 1, 9, NULL, '2026-08-30', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(97, 1, 1, 'ad21693839c180b9a94026dca1b351ea', 'C-9-11', 1, 9, NULL, '2026-08-30', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(98, 1, 1, '96d80b0b2f3ffed59ff7d3d1ec1e9c1d', 'C-9-12', 1, 9, NULL, '2026-08-30', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(99, 1, 1, '2fe7b9c34201dba72c3f191e31c2457f', 'C-10-0', 1, 10, NULL, '2026-08-30', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(100, 1, 1, 'a7e7c4599b78206e0ba5786ecfc1321b', 'C-10-1', 1, 10, NULL, '2026-08-30', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(101, 1, 1, 'f72455b4a4b6a4dee77dd54d28040fb5', 'C-10-2', 1, 10, NULL, '2026-08-30', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(102, 1, 1, '8f1dff12573d3f7eed0388cc9f67fbec', 'C-10-3', 1, 10, NULL, '2026-08-30', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(103, 1, 1, 'd3dc714d537ec5b89ea5e2cdfda910e7', 'C-10-4', 1, 10, NULL, '2026-08-30', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(104, 1, 1, 'c44d26cbe7da531063627f92bd06ab9d', 'C-10-5', 1, 10, NULL, '2026-08-30', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(105, 1, 1, '2932972df118fd68ce816b1d27aa1c5d', 'C-10-6', 1, 10, NULL, '2026-08-30', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(106, 1, 1, '89f566b54321befc1262411bda645d36', 'C-10-7', 1, 10, NULL, '2026-08-30', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(107, 1, 1, '6fa15856bf0f8d909d5b29ac90a7d24e', 'C-10-8', 1, 10, NULL, '2026-08-30', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(108, 1, 1, '15ff532a9945e0b9ac7e180c8d095873', 'C-10-9', 1, 10, NULL, '2026-08-30', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(109, 1, 1, '8a3dae9f03b6d6646b74f2bf61d10ee7', 'C-10-10', 1, 10, NULL, '2026-08-30', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(110, 1, 1, '66c9a89af66740c69e868964f426ffc7', 'C-10-11', 1, 10, NULL, '2026-08-30', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(111, 1, 1, '5f1f913cd6bdddd9ade6674aade77184', 'C-10-12', 1, 10, NULL, '2026-08-30', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(112, 1, 1, 'cd7e7218ab14d966f4efc2ef997aad67', 'C-11-0', 1, 11, NULL, '2026-08-30', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(113, 1, 1, 'd42a371683e5ff26297a76f046eee3de', 'C-11-1', 1, 11, NULL, '2026-08-30', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(114, 1, 1, 'f70c2d602191561188a64748c7f6628f', 'C-11-2', 1, 11, NULL, '2026-08-30', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(115, 1, 1, '5af2efeb4fd67ba1d906fc90f3486300', 'C-11-3', 1, 11, NULL, '2026-08-30', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(116, 1, 1, 'bd138cd973267689d288d51ca4400019', 'C-11-4', 1, 11, NULL, '2026-08-30', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(117, 1, 1, '6fbc4aba8c5b3c04cd1696f349b3861d', 'C-11-5', 1, 11, NULL, '2026-08-30', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(118, 1, 1, '650d2da7054c0ff59d6ec4375852a71f', 'C-11-6', 1, 11, NULL, '2026-08-30', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(119, 1, 1, '9af30f2d568b61befa2355d2db83a1e0', 'C-11-7', 1, 11, NULL, '2026-08-30', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(120, 1, 1, '4b8662eae0128cc01e086be9e9a5b34d', 'C-11-8', 1, 11, NULL, '2026-08-30', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(121, 1, 1, '4841f33b2a2a7d0251c241a1c7c4935b', 'C-11-9', 1, 11, NULL, '2026-08-30', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(122, 1, 1, '4639548146c8208513fa3c84b262f8bf', 'C-11-10', 1, 11, NULL, '2026-08-30', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(123, 1, 1, '92252ca511eba640e1787b502b7aed59', 'C-12-0', 1, 12, NULL, '2026-08-30', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(124, 1, 1, '1c3f125d64611a9eeefb7a83e470c1d6', 'C-12-1', 1, 12, NULL, '2026-08-30', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(125, 1, 1, 'c158ac543a318cd33932c25a1dd69f13', 'C-12-2', 1, 12, NULL, '2026-08-30', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(126, 1, 1, 'bbcf87671d8d7f42d9043079ef454082', 'C-12-3', 1, 12, NULL, '2026-08-30', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(127, 1, 1, '5d44ea900eafce4abb13edcee083a196', 'C-12-4', 1, 12, NULL, '2026-08-30', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(128, 1, 1, 'f453b77d225e3babf94cd2d4cd2b4e19', 'C-12-5', 1, 12, NULL, '2026-08-30', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(129, 1, 1, '96401c7cae0e1cef7e3a322c5d477025', 'C-12-6', 1, 12, NULL, '2026-08-30', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(130, 1, 1, '5e7346d25ebcab52e9ee4f7b4594780f', 'C-12-7', 1, 12, NULL, '2026-08-30', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(131, 1, 1, 'b0c756aee1594bc3a5076172cdd1ce21', 'C-13-0', 1, 13, NULL, '2026-08-30', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(132, 1, 1, '424dcb08723182a7f461fa834ef64373', 'C-13-1', 1, 13, NULL, '2026-08-30', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(133, 1, 1, '2b4ab85a14fb15b2a4eb3b7bc47b2b1e', 'C-13-2', 1, 13, NULL, '2026-08-30', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(134, 1, 1, '6bb4b773e5ea876a04a288f5d40d4756', 'C-13-3', 1, 13, NULL, '2026-08-30', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(135, 1, 1, '733c61a350fcaed6048475ff469a8aaa', 'C-13-4', 1, 13, NULL, '2026-08-30', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(136, 1, 1, '9dcfc1bbd2539c64fa282154f7fbd904', 'C-14-0', 1, 14, NULL, '2026-08-30', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(137, 1, 1, 'd2b0a86eca8a9a31a48f152597581524', 'C-14-1', 1, 14, NULL, '2026-08-30', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(138, 1, 1, '58e51d5e88128f6b67fb51a27150abb0', 'C-14-2', 1, 14, NULL, '2026-08-30', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(139, 1, 1, '82e484c2abd67c97cbc48d3422942bce', 'C-15-0', 1, 15, NULL, '2026-08-28', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(140, 1, 1, 'ae531cbf009dcb2459fb1cc285b09aa3', 'C-15-1', 1, 15, NULL, '2026-08-28', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(141, 1, 1, '46a408062ed6faae6e8dbcc312fce16f', 'C-15-2', 1, 15, NULL, '2026-08-28', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(142, 1, 1, 'd23008991b391896a86280ee524c5c69', 'C-15-3', 1, 15, NULL, '2026-08-28', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(143, 1, 1, 'fa4a317417050f64a363b09f5ce871c1', 'C-15-4', 1, 15, NULL, '2026-08-28', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(144, 1, 1, 'a72c58a7fdd888fcc9b970bfe347bd2a', 'C-15-5', 1, 15, NULL, '2026-08-28', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(145, 1, 1, '3ce1e9b90df0066d0222629342c445e6', 'C-15-6', 1, 15, NULL, '2026-08-28', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(146, 1, 1, '87ca72165cc33f3dda5d421faf5957cc', 'C-15-7', 1, 15, NULL, '2026-08-28', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(147, 1, 1, 'eebacdb406394ffb01e4118fc3491a8c', 'C-15-8', 1, 15, NULL, '2026-08-28', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(148, 1, 1, '86d09cd1f56ad80e36e22a1e1ad14666', 'C-15-9', 1, 15, NULL, '2026-08-28', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(149, 1, 1, 'c3a25830080b7c90f08d05259457f3a2', 'C-15-10', 1, 15, NULL, '2026-08-28', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(150, 1, 1, 'f20c58998ea5cec359686093a41939e7', 'C-15-11', 1, 15, NULL, '2026-08-28', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(151, 1, 1, 'cbe64acc337eca11bcb85e90fc79bc9a', 'C-15-12', 1, 15, NULL, '2026-08-28', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(152, 1, 1, 'b30ac2cdc23657bd691b1e1d04d661bd', 'C-16-0', 1, 16, NULL, '2026-08-28', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(153, 1, 1, 'ef87c892eb140bb265f93aae4290d28b', 'C-16-1', 1, 16, NULL, '2026-08-28', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(154, 1, 1, '2893155c3a1455e679910b5fc7cfdfb5', 'C-16-2', 1, 16, NULL, '2026-08-28', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(155, 1, 1, '7b6f1f4ea35eb143ca19d9981ed71dbb', 'C-16-3', 1, 16, NULL, '2026-08-28', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(156, 1, 1, '8ade72e8d0ff91bc57620ecf941293bd', 'C-16-4', 1, 16, NULL, '2026-08-28', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(157, 1, 1, 'bfc26ec50fde7218fa473195295a9ee5', 'C-16-5', 1, 16, NULL, '2026-08-28', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(158, 1, 1, '33fb7018e0dfe219839f6159c7301686', 'C-16-6', 1, 16, NULL, '2026-08-28', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(159, 1, 1, '1d2528e42715cd1bf541619daea25323', 'C-16-7', 1, 16, NULL, '2026-08-28', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(160, 1, 1, '25560265ac8f0f59864b82026df6a70b', 'C-16-8', 1, 16, NULL, '2026-08-28', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(161, 1, 1, 'cb8d7e9f3cd76eea1e5f9b24a4ef2d94', 'C-16-9', 1, 16, NULL, '2026-08-28', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(162, 1, 1, 'd808bc2adfc0c0a933a086178bf92c67', 'C-16-10', 1, 16, NULL, '2026-08-28', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(163, 1, 1, '84c0164ed418002e36666b1e313582a8', 'C-16-11', 1, 16, NULL, '2026-08-28', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(164, 1, 1, '68ed9e748d8a95e4ca78e1d10fc7eab3', 'C-17-0', 1, 17, NULL, '2026-08-28', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(165, 1, 1, 'a0c48baf0e0314667fa5a12b0305b42c', 'C-17-1', 1, 17, NULL, '2026-08-28', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(166, 1, 1, 'ebce2a29c5ae2d073016cec747d0a0b3', 'C-17-2', 1, 17, NULL, '2026-08-28', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(167, 1, 1, 'f38383bfeb6a0143007b52b4f22c5f65', 'C-17-3', 1, 17, NULL, '2026-08-28', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(168, 1, 1, 'ec798c35de42971bad47b8d773a0eea2', 'C-17-4', 1, 17, NULL, '2026-08-28', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(169, 1, 1, '2663aad2b612de1139aa321d9eadc443', 'C-17-5', 1, 17, NULL, '2026-08-28', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(170, 1, 1, '7f980abbe74654c7d26ab2ddcc65573d', 'C-17-6', 1, 17, NULL, '2026-08-28', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(171, 1, 1, '47faa33dbe9969e24258283beeb74433', 'C-17-7', 1, 17, NULL, '2026-08-28', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(172, 1, 1, 'f93dabdd0bec9e065ea2c7c2e4d35cee', 'C-17-8', 1, 17, NULL, '2026-08-28', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(173, 1, 1, 'f57943bc2cf2b60a4bc7948bd5f7a3d0', 'C-17-9', 1, 17, NULL, '2026-08-28', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(174, 1, 1, 'fc6d3335d366ed39c4db38c777d8b1e7', 'C-17-10', 1, 17, NULL, '2026-08-28', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(175, 1, 1, '07dbdc3ce2b2fa3a7fcd071da098bbc9', 'C-17-11', 1, 17, NULL, '2026-08-28', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(176, 1, 1, '7cfe5be1f38f22b9fc518057906a3b7f', 'C-17-12', 1, 17, NULL, '2026-08-28', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(177, 1, 1, '2970e12cffc3e68928817ca7e3729a5e', 'C-18-0', 1, 18, NULL, '2026-08-28', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(178, 1, 1, '1cafd965231b35e91ec16a40808d9958', 'C-18-1', 1, 18, NULL, '2026-08-28', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(179, 1, 1, '4d6c5b9d7ef4234926b23228ba356638', 'C-18-2', 1, 18, NULL, '2026-08-28', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(180, 1, 1, '262c55c8baba1ef086b1ed328951d4ba', 'C-18-3', 1, 18, NULL, '2026-08-28', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(181, 1, 1, '1279192833101c30d5b90e08d7e092b8', 'C-18-4', 1, 18, NULL, '2026-08-28', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(182, 1, 1, '86418e55040945d77ba296074f4654a1', 'C-18-5', 1, 18, NULL, '2026-08-28', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(183, 1, 1, '498a071e9b0faac2a7617ad3587a0117', 'C-18-6', 1, 18, NULL, '2026-08-28', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(184, 1, 1, 'df9c44f2f11953a2b6fe613cd09661eb', 'C-18-7', 1, 18, NULL, '2026-08-28', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(185, 1, 1, '0418deb26bf851d808dbb6f9a1f65f28', 'C-18-8', 1, 18, NULL, '2026-08-28', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(186, 1, 1, 'a357cddfea90b50ac595b110a5df0852', 'C-18-9', 1, 18, NULL, '2026-08-28', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(187, 1, 1, '75cd47a2c8c96a298b5c608dad831af8', 'C-19-0', 1, 19, NULL, '2026-08-28', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(188, 1, 1, '540511c46af25b972b33e8b3ffe8b72e', 'C-19-1', 1, 19, NULL, '2026-08-28', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(189, 1, 1, '66a386592a36592551ce5c26a6a169da', 'C-19-2', 1, 19, NULL, '2026-08-28', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(190, 1, 1, '44efaa9a51e83b5cd57cfe24e4b51251', 'C-19-3', 1, 19, NULL, '2026-08-28', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(191, 1, 1, '6acc12219bbbc328eb0f9ca8f57a864c', 'C-19-4', 1, 19, NULL, '2026-08-28', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(192, 1, 1, '687b14a897987ad2a4e1e4a537f29a43', 'C-19-5', 1, 19, NULL, '2026-08-28', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(193, 1, 1, '34f7800b049bacfac3d0972d8c953e9f', 'C-19-6', 1, 19, NULL, '2026-08-28', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(194, 1, 1, 'd4ad8c89fb8ac6c7b028de86f68af89f', 'C-20-0', 1, 20, NULL, '2026-08-28', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(195, 1, 1, '6814be05085ebf59a1a5ee828cc70f60', 'C-20-1', 1, 20, NULL, '2026-08-28', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(196, 1, 1, 'aca57e2fe8ac2a4fa2e1c2e9058506bb', 'C-20-2', 1, 20, NULL, '2026-08-28', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(197, 1, 1, 'd46b3063f736c5a615a7dab0c5a8c643', 'C-20-3', 1, 20, NULL, '2026-08-28', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(198, 1, 1, '404beab8985541d606ef9ddc4bdd712d', 'C-20-4', 1, 20, NULL, '2026-08-28', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(199, 1, 1, 'bdfebcf63ff11095df1921425da50241', 'C-20-5', 1, 20, NULL, '2026-08-28', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(200, 1, 1, '59cf633f88e62206efee4dac576dbb45', 'C-21-0', 1, 21, NULL, '2026-08-28', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(201, 1, 1, '0ff28b635f5e0e0fb43db12d0bf35a72', 'C-21-1', 1, 21, NULL, '2026-08-28', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40'),
(202, 1, 1, '7c4700aea2be3c977288159d78a458cd', 'C-21-2', 1, 21, NULL, '2026-08-28', '08:00:00', NULL, 'PRESENCIAL', 'CONFIRMADA', NULL, '2026-08-31 16:48:40');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cita_reprogramaciones`
--

CREATE TABLE `cita_reprogramaciones` (
  `id_reprogramacion` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `cita_id` bigint UNSIGNED NOT NULL,
  `programacion_anterior_id` bigint UNSIGNED DEFAULT NULL,
  `programacion_nueva_id` bigint UNSIGNED NOT NULL,
  `fecha_anterior` date DEFAULT NULL,
  `hora_anterior` time DEFAULT NULL,
  `fecha_nueva` date NOT NULL,
  `hora_nueva` time NOT NULL,
  `motivo` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `realizado_por` bigint UNSIGNED DEFAULT NULL,
  `fecha_registro` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `clinical_access_logs`
--

CREATE TABLE `clinical_access_logs` (
  `id_access` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `sede_id` bigint UNSIGNED DEFAULT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `paciente_id` bigint UNSIGNED NOT NULL,
  `atencion_id` bigint UNSIGNED DEFAULT NULL,
  `action` enum('VIEW','PRINT','EXPORT','DOWNLOAD') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `reason` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ip` varchar(45) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `request_id` varchar(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `clinicas`
--

CREATE TABLE `clinicas` (
  `id_clinica` bigint UNSIGNED NOT NULL,
  `uuid` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `codigo` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nombre_comercial` varchar(180) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `razon_social` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ruc` varchar(11) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pais` varchar(80) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Perú',
  `moneda` char(3) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'PEN',
  `timezone` varchar(80) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'America/Lima',
  `direccion` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `telefono` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `correo` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `logo_path` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `estado` enum('PENDIENTE','ACTIVA','SUSPENDIDA','BLOQUEADA','CANCELADA') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'PENDIENTE',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `clinicas`
--

INSERT INTO `clinicas` (`id_clinica`, `uuid`, `codigo`, `nombre_comercial`, `razon_social`, `ruc`, `pais`, `moneda`, `timezone`, `direccion`, `telefono`, `correo`, `logo_path`, `estado`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, '77666a58-a00d-11f1-aad5-38d57a7cd4ba', 'CLI-00001', 'Hospital La Caleta', 'Unidad Ejecutora  Región Ancash Salud La Caleta', '20186206852', 'Perú', 'PEN', 'America/Lima', 'Malecon Grau Sn Urbanizacion La Caleta Chimbote Santa Ancash', '123456789', 'wilmercoscol@gmail.com', '/Clinica_Saas/public/uploads/logos/logo_1_1787895287.png', 'ACTIVA', '2026-08-28 23:48:40', '2026-08-28 23:55:51', NULL),
(3, '4974eff8-a3e0-11f1-aad5-38d57a7cd4ba', 'CLI-TEST-K', 'Clínica Dental Khaterine', 'Dental Khaterine', '20186206855', 'Perú', 'PEN', 'America/Lima', 'Av San Marcos 1234', '888888888', 'khaterine@test.com', '/Clinica_Saas/public/uploads/logos/logo_3_1788505181.png', 'ACTIVA', '2026-08-29 14:31:52', '2026-09-04 15:05:14', NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `clinica_configuracion`
--

CREATE TABLE `clinica_configuracion` (
  `id_config` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `clave` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `valor` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `tipo` enum('STRING','INT','DECIMAL','BOOL','JSON','DATE') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'STRING',
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `clinica_configuracion`
--

INSERT INTO `clinica_configuracion` (`id_config`, `clinica_id`, `clave`, `valor`, `tipo`, `updated_at`) VALUES
(6, 1, 'departamento', 'lima', 'STRING', '2026-08-28 00:34:47'),
(7, 1, 'provincia', 'lima', 'STRING', '2026-08-28 00:34:47'),
(8, 1, 'distrito', 'miraflores', 'STRING', '2026-08-28 00:34:47'),
(9, 1, 'tamano_equipo', '2-5', 'STRING', '2026-08-28 00:34:47'),
(10, 1, 'especialidad', 'medicina_general', 'STRING', '2026-08-28 00:34:47'),
(11, 3, 'slogan', 'Sonrisas Mas Sanas Para una Mejor Vida', 'STRING', '2026-09-05 11:44:41'),
(12, 3, 'departamento', '15', 'INT', '2026-09-04 01:59:41'),
(13, 3, 'provincia', '1501', 'INT', '2026-09-04 01:59:41'),
(14, 3, 'distrito', '150114', 'INT', '2026-09-04 01:59:41'),
(15, 3, 'tamano_equipo', '2-5', 'STRING', '2026-09-04 01:59:41'),
(16, 3, 'especialidad', 'medicina_general', 'STRING', '2026-09-04 01:59:41');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `clinica_facturacion_config`
--

CREATE TABLE `clinica_facturacion_config` (
  `id_config` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `ruc` varchar(11) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `razon_social` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `direccion_fiscal` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `ubigeo` varchar(6) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `serie_factura` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `serie_boleta` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `serie_nc` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `serie_nd` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `proveedor` varchar(80) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `modo` enum('BETA','PRODUCCION') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'BETA',
  `certificado_path` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `certificado_password_encrypted` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `estado` tinyint(1) NOT NULL DEFAULT '1',
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `clinica_modulos`
--

CREATE TABLE `clinica_modulos` (
  `clinica_id` bigint UNSIGNED NOT NULL,
  `modulo_id` bigint UNSIGNED NOT NULL,
  `habilitado` tinyint(1) NOT NULL DEFAULT '1',
  `configuracion` json DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `compras`
--

CREATE TABLE `compras` (
  `id_compra` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `sede_id` bigint UNSIGNED NOT NULL,
  `orden_compra_id` bigint UNSIGNED DEFAULT NULL,
  `proveedor_id` bigint UNSIGNED NOT NULL,
  `almacen_id` bigint UNSIGNED NOT NULL,
  `tipo_comprobante` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `serie` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `numero` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `fecha` date NOT NULL,
  `subtotal` decimal(14,2) NOT NULL DEFAULT '0.00',
  `igv` decimal(14,2) NOT NULL DEFAULT '0.00',
  `total` decimal(14,2) NOT NULL DEFAULT '0.00',
  `estado` enum('REGISTRADA','ANULADA') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'REGISTRADA'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `compra_detalle`
--

CREATE TABLE `compra_detalle` (
  `id_detalle` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `compra_id` bigint UNSIGNED NOT NULL,
  `producto_id` bigint UNSIGNED NOT NULL,
  `numero_lote` varchar(80) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `fecha_vencimiento` date DEFAULT NULL,
  `cantidad` decimal(12,2) NOT NULL,
  `precio_unitario` decimal(12,4) NOT NULL,
  `subtotal` decimal(14,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `comprobantes`
--

CREATE TABLE `comprobantes` (
  `id_comprobante` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `sede_id` bigint UNSIGNED NOT NULL,
  `atencion_id` bigint UNSIGNED DEFAULT NULL,
  `paciente_id` bigint UNSIGNED DEFAULT NULL,
  `caja_sesion_id` bigint UNSIGNED DEFAULT NULL,
  `tipo_comprobante` enum('BOLETA','FACTURA','NOTA_CREDITO','NOTA_DEBITO','RECIBO') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `serie` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `numero` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `fecha` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `moneda` enum('PEN','USD') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'PEN',
  `subtotal` decimal(14,2) NOT NULL DEFAULT '0.00',
  `igv` decimal(14,2) NOT NULL DEFAULT '0.00',
  `total` decimal(14,2) NOT NULL,
  `estado` enum('EMITIDO','ANULADO') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'EMITIDO'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `comprobante_detalle`
--

CREATE TABLE `comprobante_detalle` (
  `id_detalle` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `comprobante_id` bigint UNSIGNED NOT NULL,
  `tipo_item` enum('SERVICIO','PROCEDIMIENTO','PRODUCTO','OTRO') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `referencia_id` bigint UNSIGNED DEFAULT NULL,
  `concepto` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `cantidad` decimal(10,2) NOT NULL DEFAULT '1.00',
  `precio_unitario` decimal(12,2) NOT NULL DEFAULT '0.00',
  `descuento` decimal(12,2) NOT NULL DEFAULT '0.00',
  `subtotal` decimal(14,2) NOT NULL DEFAULT '0.00'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `consentimientos`
--

CREATE TABLE `consentimientos` (
  `id_consentimiento` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `paciente_id` bigint UNSIGNED NOT NULL,
  `atencion_id` bigint UNSIGNED DEFAULT NULL,
  `tipo` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `contenido` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `aceptado` tinyint(1) NOT NULL DEFAULT '0',
  `fecha_aceptacion` datetime DEFAULT NULL,
  `firma_paciente_path` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `firma_profesional_path` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `usuario_registra_id` bigint UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `consultas_medicas`
--

CREATE TABLE `consultas_medicas` (
  `id_consulta` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `sede_id` bigint UNSIGNED NOT NULL,
  `atencion_id` bigint UNSIGNED NOT NULL,
  `profesional_id` bigint UNSIGNED NOT NULL,
  `motivo_consulta` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `tiempo_enfermedad` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `enfermedad_actual` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `antecedentes_relevantes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `examen_fisico` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `impresion_clinica` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `plan_trabajo` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `indicaciones` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `fecha_consulta` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `version` smallint UNSIGNED NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `consultorios`
--

CREATE TABLE `consultorios` (
  `id_consultorio` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `sede_id` bigint UNSIGNED NOT NULL,
  `servicio_id` bigint UNSIGNED NOT NULL,
  `codigo` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nombre` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `piso` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ubicacion` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `estado` tinyint(1) NOT NULL DEFAULT '1',
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `consultorios`
--

INSERT INTO `consultorios` (`id_consultorio`, `clinica_id`, `sede_id`, `servicio_id`, `codigo`, `nombre`, `piso`, `ubicacion`, `estado`, `deleted_at`) VALUES
(1, 1, 1, 1, 'C1', 'Ginecología', NULL, NULL, 1, NULL),
(2, 1, 1, 1, 'C2', 'Pediatría', NULL, NULL, 1, NULL),
(3, 1, 1, 1, 'C3', 'Medicina General', NULL, NULL, 1, NULL),
(4, 1, 1, 1, 'C4', 'Cirugía general', NULL, NULL, 1, NULL),
(5, 1, 1, 1, 'C5', 'Cardiología', NULL, NULL, 1, NULL),
(6, 1, 1, 1, 'C6', 'Traumatología', NULL, NULL, 1, NULL),
(7, 1, 1, 1, 'C7', 'Odontología', NULL, NULL, 1, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `contrarreferencias`
--

CREATE TABLE `contrarreferencias` (
  `id_contrarreferencia` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `referencia_id` bigint UNSIGNED NOT NULL,
  `atencion_id` bigint UNSIGNED DEFAULT NULL,
  `resumen_atencion` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `diagnosticos` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `tratamiento` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `recomendaciones` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `fecha` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `controles_prenatales`
--

CREATE TABLE `controles_prenatales` (
  `id_control_prenatal` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `embarazo_id` bigint UNSIGNED NOT NULL,
  `atencion_id` bigint UNSIGNED DEFAULT NULL,
  `semana_gestacional` decimal(4,1) DEFAULT NULL,
  `peso` decimal(6,2) DEFAULT NULL,
  `presion_sistolica` smallint DEFAULT NULL,
  `presion_diastolica` smallint DEFAULT NULL,
  `altura_uterina` decimal(5,2) DEFAULT NULL,
  `frecuencia_cardiaca_fetal` smallint DEFAULT NULL,
  `movimientos_fetales` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `observaciones` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `fecha` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `correlativos_comprobante`
--

CREATE TABLE `correlativos_comprobante` (
  `id_correlativo` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `sede_id` bigint UNSIGNED DEFAULT NULL,
  `tipo` enum('BOLETA','FACTURA','NOTA_CREDITO','NOTA_DEBITO','RECIBO') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `serie` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `ultimo_numero` bigint UNSIGNED NOT NULL DEFAULT '0',
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cuentas_contables`
--

CREATE TABLE `cuentas_contables` (
  `id_cuenta` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `codigo` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nombre` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `tipo` enum('ACTIVO','PASIVO','PATRIMONIO','INGRESO','GASTO') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nivel` tinyint UNSIGNED DEFAULT '1',
  `cuenta_padre_id` bigint UNSIGNED DEFAULT NULL,
  `estado` tinyint(1) NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `departamentos`
--

CREATE TABLE `departamentos` (
  `id` char(2) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nombre` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `departamentos`
--

INSERT INTO `departamentos` (`id`, `nombre`) VALUES
('01', 'AMAZONAS'),
('02', 'ANCASH'),
('03', 'APURIMAC'),
('04', 'AREQUIPA'),
('05', 'AYACUCHO'),
('06', 'CAJAMARCA'),
('07', 'CALLAO'),
('08', 'CUSCO'),
('09', 'HUANCAVELICA'),
('10', 'HUANUCO'),
('11', 'ICA'),
('12', 'JUNIN'),
('13', 'LA LIBERTAD'),
('14', 'LAMBAYEQUE'),
('15', 'LIMA'),
('16', 'LORETO'),
('17', 'MADRE DE DIOS'),
('18', 'MOQUEGUA'),
('19', 'PASCO'),
('20', 'PIURA'),
('21', 'PUNO'),
('22', 'SAN MARTIN'),
('23', 'TACNA'),
('24', 'TUMBES'),
('25', 'UCAYALI');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `diagnosticos_cie10`
--

CREATE TABLE `diagnosticos_cie10` (
  `id_diagnostico` bigint UNSIGNED NOT NULL,
  `codigo` varchar(15) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `descripcion` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `estado` tinyint(1) NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `dietas_catalogo`
--

CREATE TABLE `dietas_catalogo` (
  `id_dieta` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `codigo` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nombre` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `descripcion` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `energia_kcal` decimal(10,2) DEFAULT NULL,
  `estado` tinyint(1) NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `dispensaciones`
--

CREATE TABLE `dispensaciones` (
  `id_dispensacion` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `sede_id` bigint UNSIGNED NOT NULL,
  `receta_id` bigint UNSIGNED DEFAULT NULL,
  `paciente_id` bigint UNSIGNED NOT NULL,
  `fecha` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `atendido_por` bigint UNSIGNED DEFAULT NULL,
  `estado` enum('COMPLETA','PARCIAL','ANULADA') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'COMPLETA'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `dispensacion_detalle`
--

CREATE TABLE `dispensacion_detalle` (
  `id_detalle` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `dispensacion_id` bigint UNSIGNED NOT NULL,
  `producto_id` bigint UNSIGNED NOT NULL,
  `lote_id` bigint UNSIGNED DEFAULT NULL,
  `cantidad` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `distritos`
--

CREATE TABLE `distritos` (
  `id` char(6) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nombre` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `provincia_id` char(4) COLLATE utf8mb4_unicode_ci NOT NULL,
  `departamento_id` char(2) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `distritos`
--

INSERT INTO `distritos` (`id`, `nombre`, `provincia_id`, `departamento_id`) VALUES
('010101', 'CHACHAPOYAS', '0101', '01'),
('010102', 'ASUNCION', '0101', '01'),
('010103', 'BALSAS', '0101', '01'),
('010104', 'CHETO', '0101', '01'),
('010105', 'CHILIQUIN', '0101', '01'),
('010106', 'CHUQUIBAMBA', '0101', '01'),
('010107', 'GRANADA', '0101', '01'),
('010108', 'HUANCAS', '0101', '01'),
('010109', 'LA JALCA', '0101', '01'),
('010110', 'LEIMEBAMBA', '0101', '01'),
('010111', 'LEVANTO', '0101', '01'),
('010112', 'MAGDALENA', '0101', '01'),
('010113', 'MARISCAL CASTILLA', '0101', '01'),
('010114', 'MOLINOPAMPA', '0101', '01'),
('010115', 'MONTEVIDEO', '0101', '01'),
('010116', 'OLLEROS', '0101', '01'),
('010117', 'QUINJALCA', '0101', '01'),
('010118', 'SAN FRANCISCO DE DAGUAS', '0101', '01'),
('010119', 'SAN ISIDRO DE MAINO', '0101', '01'),
('010120', 'SOLOCO', '0101', '01'),
('010121', 'SONCHE', '0101', '01'),
('010201', 'BAGUA', '0102', '01'),
('010202', 'ARAMANGO', '0102', '01'),
('010203', 'COPALLIN', '0102', '01'),
('010204', 'EL PARCO', '0102', '01'),
('010205', 'IMAZA', '0102', '01'),
('010206', 'LA PECA', '0102', '01'),
('010301', 'JUMBILLA', '0103', '01'),
('010302', 'CHISQUILLA', '0103', '01'),
('010303', 'CHURUJA', '0103', '01'),
('010304', 'COROSHA', '0103', '01'),
('010305', 'CUISPES', '0103', '01'),
('010306', 'FLORIDA', '0103', '01'),
('010307', 'JAZAN', '0103', '01'),
('010308', 'RECTA', '0103', '01'),
('010309', 'SAN CARLOS', '0103', '01'),
('010310', 'SHIPASBAMBA', '0103', '01'),
('010311', 'VALERA', '0103', '01'),
('010312', 'YAMBRASBAMBA', '0103', '01'),
('010401', 'NIEVA', '0104', '01'),
('010402', 'EL CENEPA', '0104', '01'),
('010403', 'RIO SANTIAGO', '0104', '01'),
('010501', 'LAMUD', '0105', '01'),
('010502', 'CAMPORREDONDO', '0105', '01'),
('010503', 'COCABAMBA', '0105', '01'),
('010504', 'COLCAMAR', '0105', '01'),
('010505', 'CONILA', '0105', '01'),
('010506', 'INGUILPATA', '0105', '01'),
('010507', 'LONGUITA', '0105', '01'),
('010508', 'LONYA CHICO', '0105', '01'),
('010509', 'LUYA', '0105', '01'),
('010510', 'LUYA VIEJO', '0105', '01'),
('010511', 'MARIA', '0105', '01'),
('010512', 'OCALLI', '0105', '01'),
('010513', 'OCUMAL', '0105', '01'),
('010514', 'PISUQUIA', '0105', '01'),
('010515', 'PROVIDENCIA', '0105', '01'),
('010516', 'SAN CRISTOBAL', '0105', '01'),
('010517', 'SAN FRANCISCO DEL YESO', '0105', '01'),
('010518', 'SAN JERONIMO', '0105', '01'),
('010519', 'SAN JUAN DE LOPECANCHA', '0105', '01'),
('010520', 'SANTA CATALINA', '0105', '01'),
('010521', 'SANTO TOMAS', '0105', '01'),
('010522', 'TINGO', '0105', '01'),
('010523', 'TRITA', '0105', '01'),
('010601', 'SAN NICOLAS', '0106', '01'),
('010602', 'CHIRIMOTO', '0106', '01'),
('010603', 'COCHAMAL', '0106', '01'),
('010604', 'HUAMBO', '0106', '01'),
('010605', 'LIMABAMBA', '0106', '01'),
('010606', 'LONGAR', '0106', '01'),
('010607', 'MARISCAL BENAVIDES', '0106', '01'),
('010608', 'MILPUC', '0106', '01'),
('010609', 'OMIA', '0106', '01'),
('010610', 'SANTA ROSA', '0106', '01'),
('010611', 'TOTORA', '0106', '01'),
('010612', 'VISTA ALEGRE', '0106', '01'),
('010701', 'BAGUA GRANDE', '0107', '01'),
('010702', 'CAJARURO', '0107', '01'),
('010703', 'CUMBA', '0107', '01'),
('010704', 'EL MILAGRO', '0107', '01'),
('010705', 'JAMALCA', '0107', '01'),
('010706', 'LONYA GRANDE', '0107', '01'),
('010707', 'YAMON', '0107', '01'),
('020101', 'HUARAZ', '0201', '02'),
('020102', 'COCHABAMBA', '0201', '02'),
('020103', 'COLCABAMBA', '0201', '02'),
('020104', 'HUANCHAY', '0201', '02'),
('020105', 'INDEPENDENCIA', '0201', '02'),
('020106', 'JANGAS', '0201', '02'),
('020107', 'LA LIBERTAD', '0201', '02'),
('020108', 'OLLEROS', '0201', '02'),
('020109', 'PAMPAS GRANDE', '0201', '02'),
('020110', 'PARIACOTO', '0201', '02'),
('020111', 'PIRA', '0201', '02'),
('020112', 'TARICA', '0201', '02'),
('020201', 'AIJA', '0202', '02'),
('020202', 'CORIS', '0202', '02'),
('020203', 'HUACLLAN', '0202', '02'),
('020204', 'LA MERCED', '0202', '02'),
('020205', 'SUCCHA', '0202', '02'),
('020301', 'LLAMELLIN', '0203', '02'),
('020302', 'ACZO', '0203', '02'),
('020303', 'CHACCHO', '0203', '02'),
('020304', 'CHINGAS', '0203', '02'),
('020305', 'MIRGAS', '0203', '02'),
('020306', 'SAN JUAN DE RONTOY', '0203', '02'),
('020401', 'CHACAS', '0204', '02'),
('020402', 'ACOCHACA', '0204', '02'),
('020501', 'CHIQUIAN', '0205', '02'),
('020502', 'ABELARDO PARDO LEZAMETA', '0205', '02'),
('020503', 'ANTONIO RAYMONDI', '0205', '02'),
('020504', 'AQUIA', '0205', '02'),
('020505', 'CAJACAY', '0205', '02'),
('020506', 'CANIS', '0205', '02'),
('020507', 'COLQUIOC', '0205', '02'),
('020508', 'HUALLANCA', '0205', '02'),
('020509', 'HUASTA', '0205', '02'),
('020510', 'HUAYLLACAYAN', '0205', '02'),
('020511', 'LA PRIMAVERA', '0205', '02'),
('020512', 'MANGAS', '0205', '02'),
('020513', 'PACLLON', '0205', '02'),
('020514', 'SAN MIGUEL DE CORPANQUI', '0205', '02'),
('020515', 'TICLLOS', '0205', '02'),
('020601', 'CARHUAZ', '0206', '02'),
('020602', 'ACOPAMPA', '0206', '02'),
('020603', 'AMASHCA', '0206', '02'),
('020604', 'ANTA', '0206', '02'),
('020605', 'ATAQUERO', '0206', '02'),
('020606', 'MARCARA', '0206', '02'),
('020607', 'PARIAHUANCA', '0206', '02'),
('020608', 'SAN MIGUEL DE ACO', '0206', '02'),
('020609', 'SHILLA', '0206', '02'),
('020610', 'TINCO', '0206', '02'),
('020611', 'YUNGAR', '0206', '02'),
('020701', 'SAN LUIS', '0207', '02'),
('020702', 'SAN NICOLAS', '0207', '02'),
('020703', 'YAUYA', '0207', '02'),
('020801', 'CASMA', '0208', '02'),
('020802', 'BUENA VISTA ALTA', '0208', '02'),
('020803', 'COMANDANTE NOEL', '0208', '02'),
('020804', 'YAUTAN', '0208', '02'),
('020901', 'CORONGO', '0209', '02'),
('020902', 'ACO', '0209', '02'),
('020903', 'BAMBAS', '0209', '02'),
('020904', 'CUSCA', '0209', '02'),
('020905', 'LA PAMPA', '0209', '02'),
('020906', 'YANAC', '0209', '02'),
('020907', 'YUPAN', '0209', '02'),
('021001', 'HUARI', '0210', '02'),
('021002', 'ANRA', '0210', '02'),
('021003', 'CAJAY', '0210', '02'),
('021004', 'CHAVIN DE HUANTAR', '0210', '02'),
('021005', 'HUACACHI', '0210', '02'),
('021006', 'HUACCHIS', '0210', '02'),
('021007', 'HUACHIS', '0210', '02'),
('021008', 'HUANTAR', '0210', '02'),
('021009', 'MASIN', '0210', '02'),
('021010', 'PAUCAS', '0210', '02'),
('021011', 'PONTO', '0210', '02'),
('021012', 'RAHUAPAMPA', '0210', '02'),
('021013', 'RAPAYAN', '0210', '02'),
('021014', 'SAN MARCOS', '0210', '02'),
('021015', 'SAN PEDRO DE CHANA', '0210', '02'),
('021016', 'UCO', '0210', '02'),
('021101', 'HUARMEY', '0211', '02'),
('021102', 'COCHAPETI', '0211', '02'),
('021103', 'CULEBRAS', '0211', '02'),
('021104', 'HUAYAN', '0211', '02'),
('021105', 'MALVAS', '0211', '02'),
('021201', 'CARAZ', '0212', '02'),
('021202', 'HUALLANCA', '0212', '02'),
('021203', 'HUATA', '0212', '02'),
('021204', 'HUAYLAS', '0212', '02'),
('021205', 'MATO', '0212', '02'),
('021206', 'PAMPAROMAS', '0212', '02'),
('021207', 'PUEBLO LIBRE', '0212', '02'),
('021208', 'SANTA CRUZ', '0212', '02'),
('021209', 'SANTO TORIBIO', '0212', '02'),
('021210', 'YURACMARCA', '0212', '02'),
('021301', 'PISCOBAMBA', '0213', '02'),
('021302', 'CASCA', '0213', '02'),
('021303', 'ELEAZAR GUZMAN BARRON', '0213', '02'),
('021304', 'FIDEL OLIVAS ESCUDERO', '0213', '02'),
('021305', 'LLAMA', '0213', '02'),
('021306', 'LLUMPA', '0213', '02'),
('021307', 'LUCMA', '0213', '02'),
('021308', 'MUSGA', '0213', '02'),
('021401', 'OCROS', '0214', '02'),
('021402', 'ACAS', '0214', '02'),
('021403', 'CAJAMARQUILLA', '0214', '02'),
('021404', 'CARHUAPAMPA', '0214', '02'),
('021405', 'COCHAS', '0214', '02'),
('021406', 'CONGAS', '0214', '02'),
('021407', 'LLIPA', '0214', '02'),
('021408', 'SAN CRISTOBAL DE RAJAN', '0214', '02'),
('021409', 'SAN PEDRO', '0214', '02'),
('021410', 'SANTIAGO DE CHILCAS', '0214', '02'),
('021501', 'CABANA', '0215', '02'),
('021502', 'BOLOGNESI', '0215', '02'),
('021503', 'CONCHUCOS', '0215', '02'),
('021504', 'HUACASCHUQUE', '0215', '02'),
('021505', 'HUANDOVAL', '0215', '02'),
('021506', 'LACABAMBA', '0215', '02'),
('021507', 'LLAPO', '0215', '02'),
('021508', 'PALLASCA', '0215', '02'),
('021509', 'PAMPAS', '0215', '02'),
('021510', 'SANTA ROSA', '0215', '02'),
('021511', 'TAUCA', '0215', '02'),
('021601', 'POMABAMBA', '0216', '02'),
('021602', 'HUAYLLAN', '0216', '02'),
('021603', 'PAROBAMBA', '0216', '02'),
('021604', 'QUINUABAMBA', '0216', '02'),
('021701', 'RECUAY', '0217', '02'),
('021702', 'CATAC', '0217', '02'),
('021703', 'COTAPARACO', '0217', '02'),
('021704', 'HUAYLLAPAMPA', '0217', '02'),
('021705', 'LLACLLIN', '0217', '02'),
('021706', 'MARCA', '0217', '02'),
('021707', 'PAMPAS CHICO', '0217', '02'),
('021708', 'PARARIN', '0217', '02'),
('021709', 'TAPACOCHA', '0217', '02'),
('021710', 'TICAPAMPA', '0217', '02'),
('021801', 'CHIMBOTE', '0218', '02'),
('021802', 'CACERES DEL PERU', '0218', '02'),
('021803', 'COISHCO', '0218', '02'),
('021804', 'MACATE', '0218', '02'),
('021805', 'MORO', '0218', '02'),
('021806', 'NEPEÑA', '0218', '02'),
('021807', 'SAMANCO', '0218', '02'),
('021808', 'SANTA', '0218', '02'),
('021809', 'NUEVO CHIMBOTE', '0218', '02'),
('021901', 'SIHUAS', '0219', '02'),
('021902', 'ACOBAMBA', '0219', '02'),
('021903', 'ALFONSO UGARTE', '0219', '02'),
('021904', 'CASHAPAMPA', '0219', '02'),
('021905', 'CHINGALPO', '0219', '02'),
('021906', 'HUAYLLABAMBA', '0219', '02'),
('021907', 'QUICHES', '0219', '02'),
('021908', 'RAGASH', '0219', '02'),
('021909', 'SAN JUAN', '0219', '02'),
('021910', 'SICSIBAMBA', '0219', '02'),
('022001', 'YUNGAY', '0220', '02'),
('022002', 'CASCAPARA', '0220', '02'),
('022003', 'MANCOS', '0220', '02'),
('022004', 'MATACOTO', '0220', '02'),
('022005', 'QUILLO', '0220', '02'),
('022006', 'RANRAHIRCA', '0220', '02'),
('022007', 'SHUPLUY', '0220', '02'),
('022008', 'YANAMA', '0220', '02'),
('030101', 'ABANCAY', '0301', '03'),
('030102', 'CHACOCHE', '0301', '03'),
('030103', 'CIRCA', '0301', '03'),
('030104', 'CURAHUASI', '0301', '03'),
('030105', 'HUANIPACA', '0301', '03'),
('030106', 'LAMBRAMA', '0301', '03'),
('030107', 'PICHIRHUA', '0301', '03'),
('030108', 'SAN PEDRO DE CACHORA', '0301', '03'),
('030109', 'TAMBURCO', '0301', '03'),
('030201', 'ANDAHUAYLAS', '0302', '03'),
('030202', 'ANDARAPA', '0302', '03'),
('030203', 'CHIARA', '0302', '03'),
('030204', 'HUANCARAMA', '0302', '03'),
('030205', 'HUANCARAY', '0302', '03'),
('030206', 'HUAYANA', '0302', '03'),
('030207', 'KISHUARA', '0302', '03'),
('030208', 'PACOBAMBA', '0302', '03'),
('030209', 'PACUCHA', '0302', '03'),
('030210', 'PAMPACHIRI', '0302', '03'),
('030211', 'POMACOCHA', '0302', '03'),
('030212', 'SAN ANTONIO DE CACHI', '0302', '03'),
('030213', 'SAN JERONIMO', '0302', '03'),
('030214', 'SAN MIGUEL DE CHACCRAMPA', '0302', '03'),
('030215', 'SANTA MARIA DE CHICMO', '0302', '03'),
('030216', 'TALAVERA', '0302', '03'),
('030217', 'TUMAY HUARACA', '0302', '03'),
('030218', 'TURPO', '0302', '03'),
('030219', 'KAQUIABAMBA', '0302', '03'),
('030220', 'JOSE MARIA ARGUEDAS', '0302', '03'),
('030301', 'ANTABAMBA', '0303', '03'),
('030302', 'EL ORO', '0303', '03'),
('030303', 'HUAQUIRCA', '0303', '03'),
('030304', 'JUAN ESPINOZA MEDRANO', '0303', '03'),
('030305', 'OROPESA', '0303', '03'),
('030306', 'PACHACONAS', '0303', '03'),
('030307', 'SABAINO', '0303', '03'),
('030401', 'CHALHUANCA', '0304', '03'),
('030402', 'CAPAYA', '0304', '03'),
('030403', 'CARAYBAMBA', '0304', '03'),
('030404', 'CHAPIMARCA', '0304', '03'),
('030405', 'COLCABAMBA', '0304', '03'),
('030406', 'COTARUSE', '0304', '03'),
('030407', 'IHUAYLLO', '0304', '03'),
('030408', 'JUSTO APU SAHUARAURA', '0304', '03'),
('030409', 'LUCRE', '0304', '03'),
('030410', 'POCOHUANCA', '0304', '03'),
('030411', 'SAN JUAN DE CHACÑA', '0304', '03'),
('030412', 'SAÑAYCA', '0304', '03'),
('030413', 'SORAYA', '0304', '03'),
('030414', 'TAPAIRIHUA', '0304', '03'),
('030415', 'TINTAY', '0304', '03'),
('030416', 'TORAYA', '0304', '03'),
('030417', 'YANACA', '0304', '03'),
('030501', 'TAMBOBAMBA', '0305', '03'),
('030502', 'COTABAMBAS', '0305', '03'),
('030503', 'COYLLURQUI', '0305', '03'),
('030504', 'HAQUIRA', '0305', '03'),
('030505', 'MARA', '0305', '03'),
('030506', 'CHALLHUAHUACHO', '0305', '03'),
('030601', 'CHINCHEROS', '0306', '03'),
('030602', 'ANCO-HUALLO', '0306', '03'),
('030603', 'COCHARCAS', '0306', '03'),
('030604', 'HUACCANA', '0306', '03'),
('030605', 'OCOBAMBA', '0306', '03'),
('030606', 'ONGOY', '0306', '03'),
('030607', 'URANMARCA', '0306', '03'),
('030608', 'RANRACANCHA', '0306', '03'),
('030609', 'ROCCHACC', '0306', '03'),
('030610', 'EL PORVENIR', '0306', '03'),
('030611', 'LOS CHANKAS', '0306', '03'),
('030612', 'AHUAYRO', '0306', '03'),
('030701', 'CHUQUIBAMBILLA', '0307', '03'),
('030702', 'CURPAHUASI', '0307', '03'),
('030703', 'GAMARRA', '0307', '03'),
('030704', 'HUAYLLATI', '0307', '03'),
('030705', 'MAMARA', '0307', '03'),
('030706', 'MICAELA BASTIDAS', '0307', '03'),
('030707', 'PATAYPAMPA', '0307', '03'),
('030708', 'PROGRESO', '0307', '03'),
('030709', 'SAN ANTONIO', '0307', '03'),
('030710', 'SANTA ROSA', '0307', '03'),
('030711', 'TURPAY', '0307', '03'),
('030712', 'VILCABAMBA', '0307', '03'),
('030713', 'VIRUNDO', '0307', '03'),
('030714', 'CURASCO', '0307', '03'),
('040101', 'AREQUIPA', '0401', '04'),
('040102', 'ALTO SELVA ALEGRE', '0401', '04'),
('040103', 'CAYMA', '0401', '04'),
('040104', 'CERRO COLORADO', '0401', '04'),
('040105', 'CHARACATO', '0401', '04'),
('040106', 'CHIGUATA', '0401', '04'),
('040107', 'JACOBO HUNTER', '0401', '04'),
('040108', 'LA JOYA', '0401', '04'),
('040109', 'MARIANO MELGAR', '0401', '04'),
('040110', 'MIRAFLORES', '0401', '04'),
('040111', 'MOLLEBAYA', '0401', '04'),
('040112', 'PAUCARPATA', '0401', '04'),
('040113', 'POCSI', '0401', '04'),
('040114', 'POLOBAYA', '0401', '04'),
('040115', 'QUEQUEÑA', '0401', '04'),
('040116', 'SABANDIA', '0401', '04'),
('040117', 'SACHACA', '0401', '04'),
('040118', 'SAN JUAN DE SIGUAS', '0401', '04'),
('040119', 'SAN JUAN DE TARUCANI', '0401', '04'),
('040120', 'SANTA ISABEL DE SIGUAS', '0401', '04'),
('040121', 'SANTA RITA DE SIGUAS', '0401', '04'),
('040122', 'SOCABAYA', '0401', '04'),
('040123', 'TIABAYA', '0401', '04'),
('040124', 'UCHUMAYO', '0401', '04'),
('040125', 'VITOR', '0401', '04'),
('040126', 'YANAHUARA', '0401', '04'),
('040127', 'YARABAMBA', '0401', '04'),
('040128', 'YURA', '0401', '04'),
('040129', 'JOSE LUIS BUSTAMANTE Y RIVERO', '0401', '04'),
('040201', 'CAMANA', '0402', '04'),
('040202', 'JOSE MARIA QUIMPER', '0402', '04'),
('040203', 'MARIANO NICOLAS VALCARCEL', '0402', '04'),
('040204', 'MARISCAL CACERES', '0402', '04'),
('040205', 'NICOLAS DE PIEROLA', '0402', '04'),
('040206', 'OCOÑA', '0402', '04'),
('040207', 'QUILCA', '0402', '04'),
('040208', 'SAMUEL PASTOR', '0402', '04'),
('040301', 'CARAVELI', '0403', '04'),
('040302', 'ACARI', '0403', '04'),
('040303', 'ATICO', '0403', '04'),
('040304', 'ATIQUIPA', '0403', '04'),
('040305', 'BELLA UNION', '0403', '04'),
('040306', 'CAHUACHO', '0403', '04'),
('040307', 'CHALA', '0403', '04'),
('040308', 'CHAPARRA', '0403', '04'),
('040309', 'HUANUHUANU', '0403', '04'),
('040310', 'JAQUI', '0403', '04'),
('040311', 'LOMAS', '0403', '04'),
('040312', 'QUICACHA', '0403', '04'),
('040313', 'YAUCA', '0403', '04'),
('040401', 'APLAO', '0404', '04'),
('040402', 'ANDAGUA', '0404', '04'),
('040403', 'AYO', '0404', '04'),
('040404', 'CHACHAS', '0404', '04'),
('040405', 'CHILCAYMARCA', '0404', '04'),
('040406', 'CHOCO', '0404', '04'),
('040407', 'HUANCARQUI', '0404', '04'),
('040408', 'MACHAGUAY', '0404', '04'),
('040409', 'ORCOPAMPA', '0404', '04'),
('040410', 'PAMPACOLCA', '0404', '04'),
('040411', 'TIPAN', '0404', '04'),
('040412', 'UÑON', '0404', '04'),
('040413', 'URACA', '0404', '04'),
('040414', 'VIRACO', '0404', '04'),
('040501', 'CHIVAY', '0405', '04'),
('040502', 'ACHOMA', '0405', '04'),
('040503', 'CABANACONDE', '0405', '04'),
('040504', 'CALLALLI', '0405', '04'),
('040505', 'CAYLLOMA', '0405', '04'),
('040506', 'COPORAQUE', '0405', '04'),
('040507', 'HUAMBO', '0405', '04'),
('040508', 'HUANCA', '0405', '04'),
('040509', 'ICHUPAMPA', '0405', '04'),
('040510', 'LARI', '0405', '04'),
('040511', 'LLUTA', '0405', '04'),
('040512', 'MACA', '0405', '04'),
('040513', 'MADRIGAL', '0405', '04'),
('040514', 'SAN ANTONIO DE CHUCA', '0405', '04'),
('040515', 'SIBAYO', '0405', '04'),
('040516', 'TAPAY', '0405', '04'),
('040517', 'TISCO', '0405', '04'),
('040518', 'TUTI', '0405', '04'),
('040519', 'YANQUE', '0405', '04'),
('040520', 'MAJES', '0405', '04'),
('040601', 'CHUQUIBAMBA', '0406', '04'),
('040602', 'ANDARAY', '0406', '04'),
('040603', 'CAYARANI', '0406', '04'),
('040604', 'CHICHAS', '0406', '04'),
('040605', 'IRAY', '0406', '04'),
('040606', 'RIO GRANDE', '0406', '04'),
('040607', 'SALAMANCA', '0406', '04'),
('040608', 'YANAQUIHUA', '0406', '04'),
('040701', 'MOLLENDO', '0407', '04'),
('040702', 'COCACHACRA', '0407', '04'),
('040703', 'DEAN VALDIVIA', '0407', '04'),
('040704', 'ISLAY', '0407', '04'),
('040705', 'MEJIA', '0407', '04'),
('040706', 'PUNTA DE BOMBON', '0407', '04'),
('040801', 'COTAHUASI', '0408', '04'),
('040802', 'ALCA', '0408', '04'),
('040803', 'CHARCANA', '0408', '04'),
('040804', 'HUAYNACOTAS', '0408', '04'),
('040805', 'PAMPAMARCA', '0408', '04'),
('040806', 'PUYCA', '0408', '04'),
('040807', 'QUECHUALLA', '0408', '04'),
('040808', 'SAYLA', '0408', '04'),
('040809', 'TAURIA', '0408', '04'),
('040810', 'TOMEPAMPA', '0408', '04'),
('040811', 'TORO', '0408', '04'),
('050101', 'AYACUCHO', '0501', '05'),
('050102', 'ACOCRO', '0501', '05'),
('050103', 'ACOS VINCHOS', '0501', '05'),
('050104', 'CARMEN ALTO', '0501', '05'),
('050105', 'CHIARA', '0501', '05'),
('050106', 'OCROS', '0501', '05'),
('050107', 'PACAYCASA', '0501', '05'),
('050108', 'QUINUA', '0501', '05'),
('050109', 'SAN JOSE DE TICLLAS', '0501', '05'),
('050110', 'SAN JUAN BAUTISTA', '0501', '05'),
('050111', 'SANTIAGO DE PISCHA', '0501', '05'),
('050112', 'SOCOS', '0501', '05'),
('050113', 'TAMBILLO', '0501', '05'),
('050114', 'VINCHOS', '0501', '05'),
('050115', 'JESUS NAZARENO', '0501', '05'),
('050116', 'ANDRES AVELINO CACERES DORREGARAY', '0501', '05'),
('050201', 'CANGALLO', '0502', '05'),
('050202', 'CHUSCHI', '0502', '05'),
('050203', 'LOS MOROCHUCOS', '0502', '05'),
('050204', 'MARIA PARADO DE BELLIDO', '0502', '05'),
('050205', 'PARAS', '0502', '05'),
('050206', 'TOTOS', '0502', '05'),
('050301', 'SANCOS', '0503', '05'),
('050302', 'CARAPO', '0503', '05'),
('050303', 'SACSAMARCA', '0503', '05'),
('050304', 'SANTIAGO DE LUCANAMARCA', '0503', '05'),
('050401', 'HUANTA', '0504', '05'),
('050402', 'AYAHUANCO', '0504', '05'),
('050403', 'HUAMANGUILLA', '0504', '05'),
('050404', 'IGUAIN', '0504', '05'),
('050405', 'LURICOCHA', '0504', '05'),
('050406', 'SANTILLANA', '0504', '05'),
('050407', 'SIVIA', '0504', '05'),
('050408', 'LLOCHEGUA', '0504', '05'),
('050409', 'CANAYRE', '0504', '05'),
('050410', 'UCHURACCAY', '0504', '05'),
('050411', 'PUCACOLPA', '0504', '05'),
('050412', 'CHACA', '0504', '05'),
('050413', 'PUTIS', '0504', '05'),
('050501', 'SAN MIGUEL', '0505', '05'),
('050502', 'ANCO', '0505', '05'),
('050503', 'AYNA', '0505', '05'),
('050504', 'CHILCAS', '0505', '05'),
('050505', 'CHUNGUI', '0505', '05'),
('050506', 'LUIS CARRANZA', '0505', '05'),
('050507', 'SANTA ROSA', '0505', '05'),
('050508', 'TAMBO', '0505', '05'),
('050509', 'SAMUGARI', '0505', '05'),
('050510', 'ANCHIHUAY', '0505', '05'),
('050511', 'ORONCCOY', '0505', '05'),
('050512', 'UNION PROGRESO', '0505', '05'),
('050513', 'RIO MAGDALENA', '0505', '05'),
('050514', 'NINABAMBA', '0505', '05'),
('050515', 'PATIBAMBA', '0505', '05'),
('050601', 'PUQUIO', '0506', '05'),
('050602', 'AUCARA', '0506', '05'),
('050603', 'CABANA', '0506', '05'),
('050604', 'CARMEN SALCEDO', '0506', '05'),
('050605', 'CHAVIÑA', '0506', '05'),
('050606', 'CHIPAO', '0506', '05'),
('050607', 'HUAC-HUAS', '0506', '05'),
('050608', 'LARAMATE', '0506', '05'),
('050609', 'LEONCIO PRADO', '0506', '05'),
('050610', 'LLAUTA', '0506', '05'),
('050611', 'LUCANAS', '0506', '05'),
('050612', 'OCAÑA', '0506', '05'),
('050613', 'OTOCA', '0506', '05'),
('050614', 'SAISA', '0506', '05'),
('050615', 'SAN CRISTOBAL', '0506', '05'),
('050616', 'SAN JUAN', '0506', '05'),
('050617', 'SAN PEDRO', '0506', '05'),
('050618', 'SAN PEDRO DE PALCO', '0506', '05'),
('050619', 'SANCOS', '0506', '05'),
('050620', 'SANTA ANA DE HUAYCAHUACHO', '0506', '05'),
('050621', 'SANTA LUCIA', '0506', '05'),
('050701', 'CORACORA', '0507', '05'),
('050702', 'CHUMPI', '0507', '05'),
('050703', 'CORONEL CASTAÑEDA', '0507', '05'),
('050704', 'PACAPAUSA', '0507', '05'),
('050705', 'PULLO', '0507', '05'),
('050706', 'PUYUSCA', '0507', '05'),
('050707', 'SAN FRANCISCO DE RIVACAYCO', '0507', '05'),
('050708', 'UPAHUACHO', '0507', '05'),
('050801', 'PAUSA', '0508', '05'),
('050802', 'COLTA', '0508', '05'),
('050803', 'CORCULLA', '0508', '05'),
('050804', 'LAMPA', '0508', '05'),
('050805', 'MARCABAMBA', '0508', '05'),
('050806', 'OYOLO', '0508', '05'),
('050807', 'PARARCA', '0508', '05'),
('050808', 'SAN JAVIER DE ALPABAMBA', '0508', '05'),
('050809', 'SAN JOSE DE USHUA', '0508', '05'),
('050810', 'SARA SARA', '0508', '05'),
('050901', 'QUEROBAMBA', '0509', '05'),
('050902', 'BELEN', '0509', '05'),
('050903', 'CHALCOS', '0509', '05'),
('050904', 'CHILCAYOC', '0509', '05'),
('050905', 'HUACAÑA', '0509', '05'),
('050906', 'MORCOLLA', '0509', '05'),
('050907', 'PAICO', '0509', '05'),
('050908', 'SAN PEDRO DE LARCAY', '0509', '05'),
('050909', 'SAN SALVADOR DE QUIJE', '0509', '05'),
('050910', 'SANTIAGO DE PAUCARAY', '0509', '05'),
('050911', 'SORAS', '0509', '05'),
('051001', 'HUANCAPI', '0510', '05'),
('051002', 'ALCAMENCA', '0510', '05'),
('051003', 'APONGO', '0510', '05'),
('051004', 'ASQUIPATA', '0510', '05'),
('051005', 'CANARIA', '0510', '05'),
('051006', 'CAYARA', '0510', '05'),
('051007', 'COLCA', '0510', '05'),
('051008', 'HUAMANQUIQUIA', '0510', '05'),
('051009', 'HUANCARAYLLA', '0510', '05'),
('051010', 'HUALLA', '0510', '05'),
('051011', 'SARHUA', '0510', '05'),
('051012', 'VILCANCHOS', '0510', '05'),
('051101', 'VILCAS HUAMAN', '0511', '05'),
('051102', 'ACCOMARCA', '0511', '05'),
('051103', 'CARHUANCA', '0511', '05'),
('051104', 'CONCEPCION', '0511', '05'),
('051105', 'HUAMBALPA', '0511', '05'),
('051106', 'INDEPENDENCIA', '0511', '05'),
('051107', 'SAURAMA', '0511', '05'),
('051108', 'VISCHONGO', '0511', '05'),
('060101', 'CAJAMARCA', '0601', '06'),
('060102', 'ASUNCION', '0601', '06'),
('060103', 'CHETILLA', '0601', '06'),
('060104', 'COSPAN', '0601', '06'),
('060105', 'ENCAÑADA', '0601', '06'),
('060106', 'JESUS', '0601', '06'),
('060107', 'LLACANORA', '0601', '06'),
('060108', 'LOS BAÑOS DEL INCA', '0601', '06'),
('060109', 'MAGDALENA', '0601', '06'),
('060110', 'MATARA', '0601', '06'),
('060111', 'NAMORA', '0601', '06'),
('060112', 'SAN JUAN', '0601', '06'),
('060201', 'CAJABAMBA', '0602', '06'),
('060202', 'CACHACHI', '0602', '06'),
('060203', 'CONDEBAMBA', '0602', '06'),
('060204', 'SITACOCHA', '0602', '06'),
('060301', 'CELENDIN', '0603', '06'),
('060302', 'CHUMUCH', '0603', '06'),
('060303', 'CORTEGANA', '0603', '06'),
('060304', 'HUASMIN', '0603', '06'),
('060305', 'JORGE CHAVEZ', '0603', '06'),
('060306', 'JOSE GALVEZ', '0603', '06'),
('060307', 'MIGUEL IGLESIAS', '0603', '06'),
('060308', 'OXAMARCA', '0603', '06'),
('060309', 'SOROCHUCO', '0603', '06'),
('060310', 'SUCRE', '0603', '06'),
('060311', 'UTCO', '0603', '06'),
('060312', 'LA LIBERTAD DE PALLAN', '0603', '06'),
('060401', 'CHOTA', '0604', '06'),
('060402', 'ANGUIA', '0604', '06'),
('060403', 'CHADIN', '0604', '06'),
('060404', 'CHIGUIRIP', '0604', '06'),
('060405', 'CHIMBAN', '0604', '06'),
('060406', 'CHOROPAMPA', '0604', '06'),
('060407', 'COCHABAMBA', '0604', '06'),
('060408', 'CONCHAN', '0604', '06'),
('060409', 'HUAMBOS', '0604', '06'),
('060410', 'LAJAS', '0604', '06'),
('060411', 'LLAMA', '0604', '06'),
('060412', 'MIRACOSTA', '0604', '06'),
('060413', 'PACCHA', '0604', '06'),
('060414', 'PION 2/', '0604', '06'),
('060415', 'QUEROCOTO', '0604', '06'),
('060416', 'SAN JUAN DE LICUPIS', '0604', '06'),
('060417', 'TACABAMBA', '0604', '06'),
('060418', 'TOCMOCHE', '0604', '06'),
('060419', 'CHALAMARCA', '0604', '06'),
('060501', 'CONTUMAZA', '0605', '06'),
('060502', 'CHILETE', '0605', '06'),
('060503', 'CUPISNIQUE', '0605', '06'),
('060504', 'GUZMANGO', '0605', '06'),
('060505', 'SAN BENITO', '0605', '06'),
('060506', 'SANTA CRUZ DE TOLED', '0605', '06'),
('060507', 'TANTARICA', '0605', '06'),
('060508', 'YONAN', '0605', '06'),
('060601', 'CUTERVO', '0606', '06'),
('060602', 'CALLAYUC', '0606', '06'),
('060603', 'CHOROS', '0606', '06'),
('060604', 'CUJILLO', '0606', '06'),
('060605', 'LA RAMADA', '0606', '06'),
('060606', 'PIMPINGOS', '0606', '06'),
('060607', 'QUEROCOTILLO', '0606', '06'),
('060608', 'SAN ANDRES DE CUTERVO', '0606', '06'),
('060609', 'SAN JUAN DE CUTERVO', '0606', '06'),
('060610', 'SAN LUIS DE LUCMA', '0606', '06'),
('060611', 'SANTA CRUZ', '0606', '06'),
('060612', 'SANTO DOMINGO DE LA CAPILLA', '0606', '06'),
('060613', 'SANTO TOMAS', '0606', '06'),
('060614', 'SOCOTA', '0606', '06'),
('060615', 'TORIBIO CASANOVA', '0606', '06'),
('060701', 'BAMBAMARCA', '0607', '06'),
('060702', 'CHUGUR', '0607', '06'),
('060703', 'HUALGAYOC', '0607', '06'),
('060801', 'JAEN', '0608', '06'),
('060802', 'BELLAVISTA', '0608', '06'),
('060803', 'CHONTALI', '0608', '06'),
('060804', 'COLASAY', '0608', '06'),
('060805', 'HUABAL', '0608', '06'),
('060806', 'LAS PIRIAS', '0608', '06'),
('060807', 'POMAHUACA', '0608', '06'),
('060808', 'PUCARA', '0608', '06'),
('060809', 'SALLIQUE', '0608', '06'),
('060810', 'SAN FELIPE', '0608', '06'),
('060811', 'SAN JOSE DEL ALTO', '0608', '06'),
('060812', 'SANTA ROSA', '0608', '06'),
('060901', 'SAN IGNACIO', '0609', '06'),
('060902', 'CHIRINOS', '0609', '06'),
('060903', 'HUARANGO', '0609', '06'),
('060904', 'LA COIPA', '0609', '06'),
('060905', 'NAMBALLE', '0609', '06'),
('060906', 'SAN JOSE DE LOURDES', '0609', '06'),
('060907', 'TABACONAS', '0609', '06'),
('061001', 'PEDRO GALVEZ', '0610', '06'),
('061002', 'CHANCAY', '0610', '06'),
('061003', 'EDUARDO VILLANUEVA', '0610', '06'),
('061004', 'GREGORIO PITA', '0610', '06'),
('061005', 'ICHOCAN', '0610', '06'),
('061006', 'JOSE MANUEL QUIROZ', '0610', '06'),
('061007', 'JOSE SABOGAL', '0610', '06'),
('061101', 'SAN MIGUEL', '0611', '06'),
('061102', 'BOLIVAR', '0611', '06'),
('061103', 'CALQUIS', '0611', '06'),
('061104', 'CATILLUC', '0611', '06'),
('061105', 'EL PRADO', '0611', '06'),
('061106', 'LA FLORIDA', '0611', '06'),
('061107', 'LLAPA', '0611', '06'),
('061108', 'NANCHOC', '0611', '06'),
('061109', 'NIEPOS', '0611', '06'),
('061110', 'SAN GREGORIO', '0611', '06'),
('061111', 'SAN SILVESTRE DE COCHAN', '0611', '06'),
('061112', 'TONGOD', '0611', '06'),
('061113', 'UNION AGUA BLANCA', '0611', '06'),
('061201', 'SAN PABLO', '0612', '06'),
('061202', 'SAN BERNARDINO', '0612', '06'),
('061203', 'SAN LUIS', '0612', '06'),
('061204', 'TUMBADEN', '0612', '06'),
('061301', 'SANTA CRUZ', '0613', '06'),
('061302', 'ANDABAMBA', '0613', '06'),
('061303', 'CATACHE', '0613', '06'),
('061304', 'CHANCAYBAÑOS', '0613', '06'),
('061305', 'LA ESPERANZA', '0613', '06'),
('061306', 'NINABAMBA', '0613', '06'),
('061307', 'PULAN', '0613', '06'),
('061308', 'SAUCEPAMPA', '0613', '06'),
('061309', 'SEXI', '0613', '06'),
('061310', 'UTICYACU', '0613', '06'),
('061311', 'YAUYUCAN', '0613', '06'),
('070101', 'CALLAO', '0701', '07'),
('070102', 'BELLAVISTA', '0701', '07'),
('070103', 'CARMEN DE LA LEGUA REYNOSO', '0701', '07'),
('070104', 'LA PERLA', '0701', '07'),
('070105', 'LA PUNTA', '0701', '07'),
('070106', 'VENTANILLA', '0701', '07'),
('070107', 'MI PERU', '0701', '07'),
('080101', 'CUSCO', '0801', '08'),
('080102', 'CCORCA', '0801', '08'),
('080103', 'POROY', '0801', '08'),
('080104', 'SAN JERONIMO', '0801', '08'),
('080105', 'SAN SEBASTIAN', '0801', '08'),
('080106', 'SANTIAGO', '0801', '08'),
('080107', 'SAYLLA', '0801', '08'),
('080108', 'WANCHAQ', '0801', '08'),
('080201', 'ACOMAYO', '0802', '08'),
('080202', 'ACOPIA', '0802', '08'),
('080203', 'ACOS', '0802', '08'),
('080204', 'MOSOC LLACTA', '0802', '08'),
('080205', 'POMACANCHI', '0802', '08'),
('080206', 'RONDOCAN', '0802', '08'),
('080207', 'SANGARARA', '0802', '08'),
('080301', 'ANTA', '0803', '08'),
('080302', 'ANCAHUASI', '0803', '08'),
('080303', 'CACHIMAYO', '0803', '08'),
('080304', 'CHINCHAYPUJIO', '0803', '08'),
('080305', 'HUAROCONDO', '0803', '08'),
('080306', 'LIMATAMBO', '0803', '08'),
('080307', 'MOLLEPATA', '0803', '08'),
('080308', 'PUCYURA', '0803', '08'),
('080309', 'ZURITE', '0803', '08'),
('080401', 'CALCA', '0804', '08'),
('080402', 'COYA', '0804', '08'),
('080403', 'LAMAY', '0804', '08'),
('080404', 'LARES', '0804', '08'),
('080405', 'PISAC', '0804', '08'),
('080406', 'SAN SALVADOR', '0804', '08'),
('080407', 'TARAY', '0804', '08'),
('080408', 'YANATILE', '0804', '08'),
('080501', 'YANAOCA', '0805', '08'),
('080502', 'CHECCA', '0805', '08'),
('080503', 'KUNTURKANKI', '0805', '08'),
('080504', 'LANGUI', '0805', '08'),
('080505', 'LAYO', '0805', '08'),
('080506', 'PAMPAMARCA', '0805', '08'),
('080507', 'QUEHUE', '0805', '08'),
('080508', 'TUPAC AMARU', '0805', '08'),
('080601', 'SICUANI', '0806', '08'),
('080602', 'CHECACUPE', '0806', '08'),
('080603', 'COMBAPATA', '0806', '08'),
('080604', 'MARANGANI', '0806', '08'),
('080605', 'PITUMARCA', '0806', '08'),
('080606', 'SAN PABLO', '0806', '08'),
('080607', 'SAN PEDRO', '0806', '08'),
('080608', 'TINTA', '0806', '08'),
('080701', 'SANTO TOMAS', '0807', '08'),
('080702', 'CAPACMARCA', '0807', '08'),
('080703', 'CHAMACA', '0807', '08'),
('080704', 'COLQUEMARCA', '0807', '08'),
('080705', 'LIVITACA', '0807', '08'),
('080706', 'LLUSCO', '0807', '08'),
('080707', 'QUIÑOTA', '0807', '08'),
('080708', 'VELILLE', '0807', '08'),
('080801', 'ESPINAR', '0808', '08'),
('080802', 'CONDOROMA', '0808', '08'),
('080803', 'COPORAQUE', '0808', '08'),
('080804', 'OCORURO', '0808', '08'),
('080805', 'PALLPATA', '0808', '08'),
('080806', 'PICHIGUA', '0808', '08'),
('080807', 'SUYCKUTAMBO', '0808', '08'),
('080808', 'ALTO PICHIGUA', '0808', '08'),
('080901', 'SANTA ANA', '0809', '08'),
('080902', 'ECHARATE', '0809', '08'),
('080903', 'HUAYOPATA', '0809', '08'),
('080904', 'MARANURA', '0809', '08'),
('080905', 'OCOBAMBA', '0809', '08'),
('080906', 'QUELLOUNO', '0809', '08'),
('080907', 'KIMBIRI', '0809', '08'),
('080908', 'SANTA TERESA', '0809', '08'),
('080909', 'VILCABAMBA', '0809', '08'),
('080910', 'PICHARI', '0809', '08'),
('080911', 'INKAWASI', '0809', '08'),
('080912', 'VILLA VIRGEN', '0809', '08'),
('080913', 'VILLA KINTIARINA', '0809', '08'),
('080914', 'MEGANTONI', '0809', '08'),
('080915', 'KUMPIRUSHIATO', '0809', '08'),
('080916', 'CIELO PUNCO', '0809', '08'),
('080917', 'MANITEA', '0809', '08'),
('080918', 'UNION ASHANINKA', '0809', '08'),
('081001', 'PARURO', '0810', '08'),
('081002', 'ACCHA', '0810', '08'),
('081003', 'CCAPI', '0810', '08'),
('081004', 'COLCHA', '0810', '08'),
('081005', 'HUANOQUITE', '0810', '08'),
('081006', 'OMACHA', '0810', '08'),
('081007', 'PACCARITAMBO', '0810', '08'),
('081008', 'PILLPINTO', '0810', '08'),
('081009', 'YAURISQUE', '0810', '08'),
('081101', 'PAUCARTAMBO', '0811', '08'),
('081102', 'CAICAY', '0811', '08'),
('081103', 'CHALLABAMBA', '0811', '08'),
('081104', 'COLQUEPATA', '0811', '08'),
('081105', 'HUANCARANI', '0811', '08'),
('081106', 'KOSÑIPATA', '0811', '08'),
('081201', 'URCOS', '0812', '08'),
('081202', 'ANDAHUAYLILLAS', '0812', '08'),
('081203', 'CAMANTI', '0812', '08'),
('081204', 'CCARHUAYO', '0812', '08'),
('081205', 'CCATCA', '0812', '08'),
('081206', 'CUSIPATA', '0812', '08'),
('081207', 'HUARO', '0812', '08'),
('081208', 'LUCRE', '0812', '08'),
('081209', 'MARCAPATA', '0812', '08'),
('081210', 'OCONGATE', '0812', '08'),
('081211', 'OROPESA', '0812', '08'),
('081212', 'QUIQUIJANA', '0812', '08'),
('081301', 'URUBAMBA', '0813', '08'),
('081302', 'CHINCHERO', '0813', '08'),
('081303', 'HUAYLLABAMBA', '0813', '08'),
('081304', 'MACHUPICCHU', '0813', '08'),
('081305', 'MARAS', '0813', '08'),
('081306', 'OLLANTAYTAMBO', '0813', '08'),
('081307', 'YUCAY', '0813', '08'),
('090101', 'HUANCAVELICA', '0901', '09'),
('090102', 'ACOBAMBILLA', '0901', '09'),
('090103', 'ACORIA', '0901', '09'),
('090104', 'CONAYCA', '0901', '09'),
('090105', 'CUENCA', '0901', '09'),
('090106', 'HUACHOCOLPA', '0901', '09'),
('090107', 'HUAYLLAHUARA', '0901', '09'),
('090108', 'IZCUCHACA', '0901', '09'),
('090109', 'LARIA', '0901', '09'),
('090110', 'MANTA', '0901', '09'),
('090111', 'MARISCAL CACERES', '0901', '09'),
('090112', 'MOYA', '0901', '09'),
('090113', 'NUEVO OCCORO', '0901', '09'),
('090114', 'PALCA', '0901', '09'),
('090115', 'PILCHACA', '0901', '09'),
('090116', 'VILCA', '0901', '09'),
('090117', 'YAULI', '0901', '09'),
('090118', 'ASCENSION', '0901', '09'),
('090119', 'HUANDO', '0901', '09'),
('090201', 'ACOBAMBA', '0902', '09'),
('090202', 'ANDABAMBA', '0902', '09'),
('090203', 'ANTA', '0902', '09'),
('090204', 'CAJA', '0902', '09'),
('090205', 'MARCAS', '0902', '09'),
('090206', 'PAUCARA', '0902', '09'),
('090207', 'POMACOCHA', '0902', '09'),
('090208', 'ROSARIO', '0902', '09'),
('090301', 'LIRCAY', '0903', '09'),
('090302', 'ANCHONGA', '0903', '09'),
('090303', 'CALLANMARCA', '0903', '09'),
('090304', 'CCOCHACCASA', '0903', '09'),
('090305', 'CHINCHO', '0903', '09'),
('090306', 'CONGALLA', '0903', '09'),
('090307', 'HUANCA-HUANCA', '0903', '09'),
('090308', 'HUAYLLAY GRANDE', '0903', '09'),
('090309', 'JULCAMARCA', '0903', '09'),
('090310', 'SAN ANTONIO DE ANTAPARCO', '0903', '09'),
('090311', 'SANTO TOMAS DE PATA', '0903', '09'),
('090312', 'SECCLLA', '0903', '09'),
('090401', 'CASTROVIRREYNA', '0904', '09'),
('090402', 'ARMA', '0904', '09'),
('090403', 'AURAHUA', '0904', '09'),
('090404', 'CAPILLAS', '0904', '09'),
('090405', 'CHUPAMARCA', '0904', '09'),
('090406', 'COCAS', '0904', '09'),
('090407', 'HUACHOS', '0904', '09'),
('090408', 'HUAMATAMBO', '0904', '09'),
('090409', 'MOLLEPAMPA', '0904', '09'),
('090410', 'SAN JUAN', '0904', '09'),
('090411', 'SANTA ANA', '0904', '09'),
('090412', 'TANTARA', '0904', '09'),
('090413', 'TICRAPO', '0904', '09'),
('090501', 'CHURCAMPA', '0905', '09'),
('090502', 'ANCO', '0905', '09'),
('090503', 'CHINCHIHUASI', '0905', '09'),
('090504', 'EL CARMEN', '0905', '09'),
('090505', 'LA MERCED', '0905', '09'),
('090506', 'LOCROJA', '0905', '09'),
('090507', 'PAUCARBAMBA', '0905', '09'),
('090508', 'SAN MIGUEL DE MAYOCC', '0905', '09'),
('090509', 'SAN PEDRO DE CORIS', '0905', '09'),
('090510', 'PACHAMARCA', '0905', '09'),
('090511', 'COSME', '0905', '09'),
('090601', 'HUAYTARA', '0906', '09'),
('090602', 'AYAVI', '0906', '09'),
('090603', 'CORDOVA', '0906', '09'),
('090604', 'HUAYACUNDO ARMA', '0906', '09'),
('090605', 'LARAMARCA', '0906', '09'),
('090606', 'OCOYO', '0906', '09'),
('090607', 'PILPICHACA', '0906', '09'),
('090608', 'QUERCO', '0906', '09'),
('090609', 'QUITO-ARMA', '0906', '09'),
('090610', 'SAN ANTONIO DE CUSICANCHA', '0906', '09'),
('090611', 'SAN FRANCISCO DE SANGAYAICO', '0906', '09'),
('090612', 'SAN ISIDRO', '0906', '09'),
('090613', 'SANTIAGO DE CHOCORVOS', '0906', '09'),
('090614', 'SANTIAGO DE QUIRAHUARA', '0906', '09'),
('090615', 'SANTO DOMINGO DE CAPILLAS', '0906', '09'),
('090616', 'TAMBO', '0906', '09'),
('090701', 'PAMPAS', '0907', '09'),
('090702', 'ACOSTAMBO', '0907', '09'),
('090703', 'ACRAQUIA', '0907', '09'),
('090704', 'AHUAYCHA', '0907', '09'),
('090705', 'COLCABAMBA', '0907', '09'),
('090706', 'DANIEL HERNANDEZ', '0907', '09'),
('090707', 'HUACHOCOLPA', '0907', '09'),
('090709', 'HUARIBAMBA', '0907', '09'),
('090710', 'ÑAHUIMPUQUIO', '0907', '09'),
('090711', 'PAZOS', '0907', '09'),
('090713', 'QUISHUAR', '0907', '09'),
('090714', 'SALCABAMBA', '0907', '09'),
('090715', 'SALCAHUASI', '0907', '09'),
('090716', 'SAN MARCOS DE ROCCHAC', '0907', '09'),
('090717', 'SURCUBAMBA', '0907', '09'),
('090718', 'TINTAY PUNCU', '0907', '09'),
('090719', 'QUICHUAS', '0907', '09'),
('090720', 'ANDAYMARCA', '0907', '09'),
('090721', 'ROBLE', '0907', '09'),
('090722', 'PICHOS', '0907', '09'),
('090723', 'SANTIAGO DE TUCUMA', '0907', '09'),
('090724', 'LAMBRAS', '0907', '09'),
('090725', 'COCHABAMBA', '0907', '09'),
('100101', 'HUANUCO', '1001', '10'),
('100102', 'AMARILIS', '1001', '10'),
('100103', 'CHINCHAO', '1001', '10'),
('100104', 'CHURUBAMBA', '1001', '10'),
('100105', 'MARGOS', '1001', '10'),
('100106', 'QUISQUI', '1001', '10'),
('100107', 'SAN FRANCISCO DE CAYRAN', '1001', '10'),
('100108', 'SAN PEDRO DE CHAULAN', '1001', '10'),
('100109', 'SANTA MARIA DEL VALLE', '1001', '10'),
('100110', 'YARUMAYO', '1001', '10'),
('100111', 'PILLCO MARCA', '1001', '10'),
('100112', 'YACUS', '1001', '10'),
('100113', 'SAN PABLO DE PILLAO', '1001', '10'),
('100201', 'AMBO', '1002', '10'),
('100202', 'CAYNA', '1002', '10'),
('100203', 'COLPAS', '1002', '10'),
('100204', 'CONCHAMARCA', '1002', '10'),
('100205', 'HUACAR', '1002', '10'),
('100206', 'SAN FRANCISCO', '1002', '10'),
('100207', 'SAN RAFAEL', '1002', '10'),
('100208', 'TOMAY KICHWA', '1002', '10'),
('100301', 'LA UNION', '1003', '10'),
('100307', 'CHUQUIS', '1003', '10'),
('100311', 'MARIAS', '1003', '10'),
('100313', 'PACHAS', '1003', '10'),
('100316', 'QUIVILLA', '1003', '10'),
('100317', 'RIPAN', '1003', '10'),
('100321', 'SHUNQUI', '1003', '10'),
('100322', 'SILLAPATA', '1003', '10'),
('100323', 'YANAS', '1003', '10'),
('100401', 'HUACAYBAMBA', '1004', '10'),
('100402', 'CANCHABAMBA', '1004', '10'),
('100403', 'COCHABAMBA', '1004', '10'),
('100404', 'PINRA', '1004', '10'),
('100501', 'LLATA', '1005', '10'),
('100502', 'ARANCAY', '1005', '10'),
('100503', 'CHAVIN DE PARIARCA', '1005', '10'),
('100504', 'JACAS GRANDE', '1005', '10'),
('100505', 'JIRCAN', '1005', '10'),
('100506', 'MIRAFLORES', '1005', '10'),
('100507', 'MONZON', '1005', '10'),
('100508', 'PUNCHAO', '1005', '10'),
('100509', 'PUÑOS', '1005', '10'),
('100510', 'SINGA', '1005', '10'),
('100511', 'TANTAMAYO', '1005', '10'),
('100601', 'RUPA-RUPA', '1006', '10'),
('100602', 'DANIEL ALOMIA ROBLES', '1006', '10'),
('100603', 'HERMILIO VALDIZAN', '1006', '10'),
('100604', 'JOSE CRESPO Y CASTILLO', '1006', '10'),
('100605', 'LUYANDO', '1006', '10'),
('100606', 'MARIANO DAMASO BERAUN', '1006', '10'),
('100607', 'PUCAYACU', '1006', '10'),
('100608', 'CASTILLO GRANDE', '1006', '10'),
('100609', 'PUEBLO NUEVO', '1006', '10'),
('100610', 'SANTO DOMINGO DE ANDA', '1006', '10'),
('100701', 'HUACRACHUCO', '1007', '10'),
('100702', 'CHOLON', '1007', '10'),
('100703', 'SAN BUENAVENTURA', '1007', '10'),
('100704', 'LA MORADA', '1007', '10'),
('100705', 'SANTA ROSA DE ALTO YANAJANCA', '1007', '10'),
('100801', 'PANAO', '1008', '10'),
('100802', 'CHAGLLA', '1008', '10'),
('100803', 'MOLINO', '1008', '10'),
('100804', 'UMARI', '1008', '10'),
('100901', 'PUERTO INCA', '1009', '10'),
('100902', 'CODO DEL POZUZO', '1009', '10'),
('100903', 'HONORIA', '1009', '10'),
('100904', 'TOURNAVISTA', '1009', '10'),
('100905', 'YUYAPICHIS', '1009', '10'),
('101001', 'JESUS', '1010', '10'),
('101002', 'BAÑOS', '1010', '10'),
('101003', 'JIVIA', '1010', '10'),
('101004', 'QUEROPALCA', '1010', '10'),
('101005', 'RONDOS', '1010', '10'),
('101006', 'SAN FRANCISCO DE ASIS', '1010', '10'),
('101007', 'SAN MIGUEL DE CAURI', '1010', '10'),
('101101', 'CHAVINILLO', '1011', '10'),
('101102', 'CAHUAC', '1011', '10'),
('101103', 'CHACABAMBA', '1011', '10'),
('101104', 'APARICIO POMARES', '1011', '10'),
('101105', 'JACAS CHICO', '1011', '10'),
('101106', 'OBAS', '1011', '10'),
('101107', 'PAMPAMARCA', '1011', '10'),
('101108', 'CHORAS', '1011', '10'),
('110101', 'ICA', '1101', '11'),
('110102', 'LA TINGUIÑA', '1101', '11'),
('110103', 'LOS AQUIJES', '1101', '11'),
('110104', 'OCUCAJE', '1101', '11'),
('110105', 'PACHACUTEC', '1101', '11'),
('110106', 'PARCONA', '1101', '11'),
('110107', 'PUEBLO NUEVO', '1101', '11'),
('110108', 'SALAS', '1101', '11'),
('110109', 'SAN JOSE DE LOS MOLINOS', '1101', '11'),
('110110', 'SAN JUAN BAUTISTA', '1101', '11'),
('110111', 'SANTIAGO', '1101', '11'),
('110112', 'SUBTANJALLA', '1101', '11'),
('110113', 'TATE', '1101', '11'),
('110114', 'YAUCA DEL ROSARIO', '1101', '11'),
('110201', 'CHINCHA ALTA', '1102', '11'),
('110202', 'ALTO LARAN', '1102', '11'),
('110203', 'CHAVIN', '1102', '11'),
('110204', 'CHINCHA BAJA', '1102', '11'),
('110205', 'EL CARMEN', '1102', '11'),
('110206', 'GROCIO PRADO', '1102', '11'),
('110207', 'PUEBLO NUEVO', '1102', '11'),
('110208', 'SAN JUAN DE YANAC', '1102', '11'),
('110209', 'SAN PEDRO DE HUACARPANA', '1102', '11'),
('110210', 'SUNAMPE', '1102', '11'),
('110211', 'TAMBO DE MORA', '1102', '11'),
('110301', 'NASCA', '1103', '11'),
('110302', 'CHANGUILLO', '1103', '11'),
('110303', 'EL INGENIO', '1103', '11'),
('110304', 'MARCONA', '1103', '11'),
('110305', 'VISTA ALEGRE', '1103', '11'),
('110401', 'PALPA', '1104', '11'),
('110402', 'LLIPATA', '1104', '11'),
('110403', 'RIO GRANDE', '1104', '11'),
('110404', 'SANTA CRUZ', '1104', '11'),
('110405', 'TIBILLO', '1104', '11'),
('110501', 'PISCO', '1105', '11'),
('110502', 'HUANCANO', '1105', '11'),
('110503', 'HUMAY', '1105', '11'),
('110504', 'INDEPENDENCIA', '1105', '11'),
('110505', 'PARACAS', '1105', '11'),
('110506', 'SAN ANDRES', '1105', '11'),
('110507', 'SAN CLEMENTE', '1105', '11'),
('110508', 'TUPAC AMARU INCA', '1105', '11'),
('120101', 'HUANCAYO', '1201', '12'),
('120104', 'CARHUACALLANGA', '1201', '12'),
('120105', 'CHACAPAMPA', '1201', '12'),
('120106', 'CHICCHE', '1201', '12'),
('120107', 'CHILCA', '1201', '12'),
('120108', 'CHONGOS ALTO', '1201', '12'),
('120111', 'CHUPURO', '1201', '12'),
('120112', 'COLCA', '1201', '12'),
('120113', 'CULLHUAS', '1201', '12'),
('120114', 'EL TAMBO', '1201', '12'),
('120116', 'HUACRAPUQUIO', '1201', '12'),
('120117', 'HUALHUAS', '1201', '12'),
('120119', 'HUANCAN', '1201', '12'),
('120120', 'HUASICANCHA', '1201', '12'),
('120121', 'HUAYUCACHI', '1201', '12'),
('120122', 'INGENIO', '1201', '12'),
('120124', 'PARIAHUANCA', '1201', '12'),
('120125', 'PILCOMAYO', '1201', '12'),
('120126', 'PUCARA', '1201', '12'),
('120127', 'QUICHUAY', '1201', '12'),
('120128', 'QUILCAS', '1201', '12'),
('120129', 'SAN AGUSTIN', '1201', '12'),
('120130', 'SAN JERONIMO DE TUNAN', '1201', '12'),
('120132', 'SAÑO', '1201', '12'),
('120133', 'SAPALLANGA', '1201', '12'),
('120134', 'SICAYA', '1201', '12'),
('120135', 'SANTO DOMINGO DE ACOBAMBA', '1201', '12'),
('120136', 'VIQUES', '1201', '12'),
('120201', 'CONCEPCION', '1202', '12'),
('120202', 'ACO', '1202', '12'),
('120203', 'ANDAMARCA', '1202', '12'),
('120204', 'CHAMBARA', '1202', '12'),
('120205', 'COCHAS', '1202', '12'),
('120206', 'COMAS', '1202', '12'),
('120207', 'HEROINAS TOLEDO', '1202', '12'),
('120208', 'MANZANARES', '1202', '12'),
('120209', 'MARISCAL CASTILLA', '1202', '12'),
('120210', 'MATAHUASI', '1202', '12'),
('120211', 'MITO', '1202', '12'),
('120212', 'NUEVE DE JULIO', '1202', '12'),
('120213', 'ORCOTUNA', '1202', '12'),
('120214', 'SAN JOSE DE QUERO', '1202', '12'),
('120215', 'SANTA ROSA DE OCOPA', '1202', '12'),
('120301', 'CHANCHAMAYO', '1203', '12'),
('120302', 'PERENE', '1203', '12'),
('120303', 'PICHANAQUI', '1203', '12'),
('120304', 'SAN LUIS DE SHUARO', '1203', '12'),
('120305', 'SAN RAMON', '1203', '12'),
('120306', 'VITOC', '1203', '12'),
('120401', 'JAUJA', '1204', '12'),
('120402', 'ACOLLA', '1204', '12'),
('120403', 'APATA', '1204', '12'),
('120404', 'ATAURA', '1204', '12'),
('120405', 'CANCHAYLLO', '1204', '12'),
('120406', 'CURICACA', '1204', '12'),
('120407', 'EL MANTARO', '1204', '12'),
('120408', 'HUAMALI', '1204', '12'),
('120409', 'HUARIPAMPA', '1204', '12'),
('120410', 'HUERTAS', '1204', '12'),
('120411', 'JANJAILLO', '1204', '12'),
('120412', 'JULCAN', '1204', '12'),
('120413', 'LEONOR ORDOÑEZ', '1204', '12'),
('120414', 'LLOCLLAPAMPA', '1204', '12'),
('120415', 'MARCO', '1204', '12'),
('120416', 'MASMA', '1204', '12'),
('120417', 'MASMA CHICCHE', '1204', '12'),
('120418', 'MOLINOS', '1204', '12'),
('120419', 'MONOBAMBA', '1204', '12'),
('120420', 'MUQUI', '1204', '12'),
('120421', 'MUQUIYAUYO', '1204', '12'),
('120422', 'PACA', '1204', '12'),
('120423', 'PACCHA', '1204', '12'),
('120424', 'PANCAN', '1204', '12'),
('120425', 'PARCO', '1204', '12'),
('120426', 'POMACANCHA', '1204', '12'),
('120427', 'RICRAN', '1204', '12'),
('120428', 'SAN LORENZO', '1204', '12'),
('120429', 'SAN PEDRO DE CHUNAN', '1204', '12'),
('120430', 'SAUSA', '1204', '12'),
('120431', 'SINCOS', '1204', '12'),
('120432', 'TUNAN MARCA', '1204', '12'),
('120433', 'YAULI', '1204', '12'),
('120434', 'YAUYOS', '1204', '12'),
('120501', 'JUNIN', '1205', '12'),
('120502', 'CARHUAMAYO', '1205', '12'),
('120503', 'ONDORES', '1205', '12'),
('120504', 'ULCUMAYO', '1205', '12'),
('120601', 'SATIPO', '1206', '12'),
('120602', 'COVIRIALI', '1206', '12'),
('120603', 'LLAYLLA', '1206', '12'),
('120604', 'MAZAMARI', '1206', '12'),
('120605', 'PAMPA HERMOSA', '1206', '12'),
('120606', 'PANGOA', '1206', '12'),
('120607', 'RIO NEGRO', '1206', '12'),
('120608', 'RIO TAMBO', '1206', '12'),
('120609', 'VIZCATAN DEL ENE', '1206', '12'),
('120701', 'TARMA', '1207', '12'),
('120702', 'ACOBAMBA', '1207', '12'),
('120703', 'HUARICOLCA', '1207', '12'),
('120704', 'HUASAHUASI', '1207', '12'),
('120705', 'LA UNION', '1207', '12'),
('120706', 'PALCA', '1207', '12'),
('120707', 'PALCAMAYO', '1207', '12'),
('120708', 'SAN PEDRO DE CAJAS', '1207', '12'),
('120709', 'TAPO', '1207', '12'),
('120801', 'LA OROYA', '1208', '12'),
('120802', 'CHACAPALPA', '1208', '12'),
('120803', 'HUAY-HUAY', '1208', '12'),
('120804', 'MARCAPOMACOCHA', '1208', '12'),
('120805', 'MOROCOCHA', '1208', '12'),
('120806', 'PACCHA', '1208', '12'),
('120807', 'SANTA BARBARA DE CARHUACAYAN', '1208', '12'),
('120808', 'SANTA ROSA DE SACCO', '1208', '12'),
('120809', 'SUITUCANCHA', '1208', '12'),
('120810', 'YAULI', '1208', '12'),
('120901', 'CHUPACA', '1209', '12'),
('120902', 'AHUAC', '1209', '12'),
('120903', 'CHONGOS BAJO', '1209', '12'),
('120904', 'HUACHAC', '1209', '12'),
('120905', 'HUAMANCACA CHICO', '1209', '12'),
('120906', 'SAN JUAN DE ISCOS', '1209', '12'),
('120907', 'SAN JUAN DE JARPA', '1209', '12'),
('120908', 'TRES DE DICIEMBRE', '1209', '12'),
('120909', 'YANACANCHA', '1209', '12'),
('130101', 'TRUJILLO', '1301', '13'),
('130102', 'EL PORVENIR', '1301', '13'),
('130103', 'FLORENCIA DE MORA', '1301', '13'),
('130104', 'HUANCHACO', '1301', '13'),
('130105', 'LA ESPERANZA', '1301', '13'),
('130106', 'LAREDO', '1301', '13'),
('130107', 'MOCHE', '1301', '13'),
('130108', 'POROTO', '1301', '13'),
('130109', 'SALAVERRY', '1301', '13'),
('130110', 'SIMBAL', '1301', '13'),
('130111', 'VICTOR LARCO HERRERA', '1301', '13'),
('130112', 'ALTO TRUJILLO 1/', '1301', '13'),
('130201', 'ASCOPE', '1302', '13'),
('130202', 'CHICAMA', '1302', '13'),
('130203', 'CHOCOPE', '1302', '13'),
('130204', 'MAGDALENA DE CAO', '1302', '13'),
('130205', 'PAIJAN', '1302', '13'),
('130206', 'RAZURI', '1302', '13'),
('130207', 'SANTIAGO DE CAO', '1302', '13'),
('130208', 'CASA GRANDE', '1302', '13'),
('130301', 'BOLIVAR', '1303', '13'),
('130302', 'BAMBAMARCA', '1303', '13'),
('130303', 'CONDORMARCA', '1303', '13'),
('130304', 'LONGOTEA', '1303', '13'),
('130305', 'UCHUMARCA', '1303', '13'),
('130306', 'UCUNCHA', '1303', '13'),
('130401', 'CHEPEN', '1304', '13'),
('130402', 'PACANGA', '1304', '13'),
('130403', 'PUEBLO NUEVO', '1304', '13'),
('130501', 'JULCAN', '1305', '13'),
('130502', 'CALAMARCA', '1305', '13'),
('130503', 'CARABAMBA', '1305', '13'),
('130504', 'HUASO', '1305', '13'),
('130601', 'OTUZCO', '1306', '13'),
('130602', 'AGALLPAMPA', '1306', '13'),
('130604', 'CHARAT', '1306', '13'),
('130605', 'HUARANCHAL', '1306', '13'),
('130606', 'LA CUESTA', '1306', '13'),
('130608', 'MACHE', '1306', '13'),
('130610', 'PARANDAY', '1306', '13'),
('130611', 'SALPO', '1306', '13'),
('130613', 'SINSICAP', '1306', '13'),
('130614', 'USQUIL', '1306', '13'),
('130701', 'SAN PEDRO DE LLOC', '1307', '13'),
('130702', 'GUADALUPE', '1307', '13'),
('130703', 'JEQUETEPEQUE', '1307', '13'),
('130704', 'PACASMAYO', '1307', '13'),
('130705', 'SAN JOSE', '1307', '13'),
('130801', 'TAYABAMBA', '1308', '13'),
('130802', 'BULDIBUYO', '1308', '13'),
('130803', 'CHILLIA', '1308', '13'),
('130804', 'HUANCASPATA', '1308', '13'),
('130805', 'HUAYLILLAS', '1308', '13'),
('130806', 'HUAYO', '1308', '13'),
('130807', 'ONGON', '1308', '13'),
('130808', 'PARCOY', '1308', '13'),
('130809', 'PATAZ', '1308', '13'),
('130810', 'PIAS', '1308', '13'),
('130811', 'SANTIAGO DE CHALLAS', '1308', '13'),
('130812', 'TAURIJA', '1308', '13'),
('130813', 'URPAY', '1308', '13'),
('130901', 'HUAMACHUCO', '1309', '13'),
('130902', 'CHUGAY', '1309', '13'),
('130903', 'COCHORCO', '1309', '13'),
('130904', 'CURGOS', '1309', '13'),
('130905', 'MARCABAL', '1309', '13'),
('130906', 'SANAGORAN', '1309', '13'),
('130907', 'SARIN', '1309', '13'),
('130908', 'SARTIMBAMBA', '1309', '13'),
('131001', 'SANTIAGO DE CHUCO', '1310', '13'),
('131002', 'ANGASMARCA', '1310', '13'),
('131003', 'CACHICADAN', '1310', '13'),
('131004', 'MOLLEBAMBA', '1310', '13'),
('131005', 'MOLLEPATA', '1310', '13'),
('131006', 'QUIRUVILCA', '1310', '13'),
('131007', 'SANTA CRUZ DE CHUCA', '1310', '13'),
('131008', 'SITABAMBA', '1310', '13'),
('131101', 'CASCAS', '1311', '13'),
('131102', 'LUCMA', '1311', '13'),
('131103', 'MARMOT', '1311', '13'),
('131104', 'SAYAPULLO', '1311', '13'),
('131201', 'VIRU', '1312', '13'),
('131202', 'CHAO', '1312', '13'),
('131203', 'GUADALUPITO', '1312', '13'),
('140101', 'CHICLAYO', '1401', '14'),
('140102', 'CHONGOYAPE', '1401', '14'),
('140103', 'ETEN', '1401', '14'),
('140104', 'ETEN PUERTO', '1401', '14'),
('140105', 'JOSE LEONARDO ORTIZ', '1401', '14'),
('140106', 'LA VICTORIA', '1401', '14'),
('140107', 'LAGUNAS', '1401', '14'),
('140108', 'MONSEFU', '1401', '14'),
('140109', 'NUEVA ARICA', '1401', '14'),
('140110', 'OYOTUN', '1401', '14'),
('140111', 'PICSI', '1401', '14'),
('140112', 'PIMENTEL', '1401', '14'),
('140113', 'REQUE', '1401', '14'),
('140114', 'SANTA ROSA', '1401', '14'),
('140115', 'SAÑA', '1401', '14'),
('140116', 'CAYALTI', '1401', '14'),
('140117', 'PATAPO', '1401', '14'),
('140118', 'POMALCA', '1401', '14'),
('140119', 'PUCALA', '1401', '14'),
('140120', 'TUMAN', '1401', '14'),
('140201', 'FERREÑAFE', '1402', '14'),
('140202', 'CAÑARIS', '1402', '14'),
('140203', 'INCAHUASI', '1402', '14'),
('140204', 'MANUEL ANTONIO MESONES MURO', '1402', '14'),
('140205', 'PITIPO', '1402', '14'),
('140206', 'PUEBLO NUEVO', '1402', '14'),
('140301', 'LAMBAYEQUE', '1403', '14'),
('140302', 'CHOCHOPE', '1403', '14'),
('140303', 'ILLIMO', '1403', '14'),
('140304', 'JAYANCA', '1403', '14'),
('140305', 'MOCHUMI', '1403', '14'),
('140306', 'MORROPE', '1403', '14'),
('140307', 'MOTUPE', '1403', '14'),
('140308', 'OLMOS', '1403', '14'),
('140309', 'PACORA', '1403', '14'),
('140310', 'SALAS', '1403', '14'),
('140311', 'SAN JOSE', '1403', '14'),
('140312', 'TUCUME', '1403', '14'),
('150101', 'LIMA', '1501', '15'),
('150102', 'ANCON', '1501', '15'),
('150103', 'ATE', '1501', '15'),
('150104', 'BARRANCO', '1501', '15'),
('150105', 'BREÑA', '1501', '15'),
('150106', 'CARABAYLLO', '1501', '15'),
('150107', 'CHACLACAYO', '1501', '15'),
('150108', 'CHORRILLOS', '1501', '15'),
('150109', 'CIENEGUILLA', '1501', '15'),
('150110', 'COMAS', '1501', '15'),
('150111', 'EL AGUSTINO', '1501', '15'),
('150112', 'INDEPENDENCIA', '1501', '15'),
('150113', 'JESUS MARIA', '1501', '15'),
('150114', 'LA MOLINA', '1501', '15'),
('150115', 'LA VICTORIA', '1501', '15'),
('150116', 'LINCE', '1501', '15'),
('150117', 'LOS OLIVOS', '1501', '15'),
('150118', 'LURIGANCHO', '1501', '15'),
('150119', 'LURIN', '1501', '15'),
('150120', 'MAGDALENA DEL MAR', '1501', '15'),
('150121', 'PUEBLO LIBRE', '1501', '15'),
('150122', 'MIRAFLORES', '1501', '15'),
('150123', 'PACHACAMAC', '1501', '15'),
('150124', 'PUCUSANA', '1501', '15'),
('150125', 'PUENTE PIEDRA', '1501', '15'),
('150126', 'PUNTA HERMOSA', '1501', '15'),
('150127', 'PUNTA NEGRA', '1501', '15'),
('150128', 'RIMAC', '1501', '15'),
('150129', 'SAN BARTOLO', '1501', '15'),
('150130', 'SAN BORJA', '1501', '15'),
('150131', 'SAN ISIDRO', '1501', '15'),
('150132', 'SAN JUAN DE LURIGANCHO', '1501', '15'),
('150133', 'SAN JUAN DE MIRAFLORES', '1501', '15'),
('150134', 'SAN LUIS', '1501', '15'),
('150135', 'SAN MARTIN DE PORRES', '1501', '15'),
('150136', 'SAN MIGUEL', '1501', '15'),
('150137', 'SANTA ANITA', '1501', '15'),
('150138', 'SANTA MARIA DEL MAR', '1501', '15'),
('150139', 'SANTA ROSA', '1501', '15'),
('150140', 'SANTIAGO DE SURCO', '1501', '15'),
('150141', 'SURQUILLO', '1501', '15'),
('150142', 'VILLA EL SALVADOR', '1501', '15'),
('150143', 'VILLA MARIA DEL TRIUNFO', '1501', '15'),
('150201', 'BARRANCA', '1502', '15'),
('150202', 'PARAMONGA', '1502', '15'),
('150203', 'PATIVILCA', '1502', '15'),
('150204', 'SUPE', '1502', '15');
INSERT INTO `distritos` (`id`, `nombre`, `provincia_id`, `departamento_id`) VALUES
('150205', 'SUPE PUERTO', '1502', '15'),
('150301', 'CAJATAMBO', '1503', '15'),
('150302', 'COPA', '1503', '15'),
('150303', 'GORGOR', '1503', '15'),
('150304', 'HUANCAPON', '1503', '15'),
('150305', 'MANAS', '1503', '15'),
('150401', 'CANTA', '1504', '15'),
('150402', 'ARAHUAY', '1504', '15'),
('150403', 'HUAMANTANGA', '1504', '15'),
('150404', 'HUAROS', '1504', '15'),
('150405', 'LACHAQUI', '1504', '15'),
('150406', 'SAN BUENAVENTURA', '1504', '15'),
('150407', 'SANTA ROSA DE QUIVES', '1504', '15'),
('150501', 'SAN VICENTE DE CAÑETE', '1505', '15'),
('150502', 'ASIA', '1505', '15'),
('150503', 'CALANGO', '1505', '15'),
('150504', 'CERRO AZUL', '1505', '15'),
('150505', 'CHILCA', '1505', '15'),
('150506', 'COAYLLO', '1505', '15'),
('150507', 'IMPERIAL', '1505', '15'),
('150508', 'LUNAHUANA', '1505', '15'),
('150509', 'MALA', '1505', '15'),
('150510', 'NUEVO IMPERIAL', '1505', '15'),
('150511', 'PACARAN', '1505', '15'),
('150512', 'QUILMANA', '1505', '15'),
('150513', 'SAN ANTONIO', '1505', '15'),
('150514', 'SAN LUIS', '1505', '15'),
('150515', 'SANTA CRUZ DE FLORES', '1505', '15'),
('150516', 'ZUÑIGA', '1505', '15'),
('150601', 'HUARAL', '1506', '15'),
('150602', 'ATAVILLOS ALTO', '1506', '15'),
('150603', 'ATAVILLOS BAJO', '1506', '15'),
('150604', 'AUCALLAMA', '1506', '15'),
('150605', 'CHANCAY', '1506', '15'),
('150606', 'IHUARI', '1506', '15'),
('150607', 'LAMPIAN', '1506', '15'),
('150608', 'PACARAOS', '1506', '15'),
('150609', 'SAN MIGUEL DE ACOS', '1506', '15'),
('150610', 'SANTA CRUZ DE ANDAMARCA', '1506', '15'),
('150611', 'SUMBILCA', '1506', '15'),
('150612', 'VEINTISIETE DE NOVIEMBRE', '1506', '15'),
('150701', 'MATUCANA', '1507', '15'),
('150702', 'ANTIOQUIA', '1507', '15'),
('150703', 'CALLAHUANCA', '1507', '15'),
('150704', 'CARAMPOMA', '1507', '15'),
('150705', 'CHICLA', '1507', '15'),
('150706', 'CUENCA', '1507', '15'),
('150707', 'HUACHUPAMPA', '1507', '15'),
('150708', 'HUANZA', '1507', '15'),
('150709', 'HUAROCHIRI', '1507', '15'),
('150710', 'LAHUAYTAMBO', '1507', '15'),
('150711', 'LANGA', '1507', '15'),
('150712', 'SAN PEDRO DE LARAOS', '1507', '15'),
('150713', 'MARIATANA', '1507', '15'),
('150714', 'RICARDO PALMA', '1507', '15'),
('150715', 'SAN ANDRES DE TUPICOCHA', '1507', '15'),
('150716', 'SAN ANTONIO', '1507', '15'),
('150717', 'SAN BARTOLOME', '1507', '15'),
('150718', 'SAN DAMIAN', '1507', '15'),
('150719', 'SAN JUAN DE IRIS', '1507', '15'),
('150720', 'SAN JUAN DE TANTARANCHE', '1507', '15'),
('150721', 'SAN LORENZO DE QUINTI', '1507', '15'),
('150722', 'SAN MATEO', '1507', '15'),
('150723', 'SAN MATEO DE OTAO', '1507', '15'),
('150724', 'SAN PEDRO DE CASTA', '1507', '15'),
('150725', 'SAN PEDRO DE HUANCAYRE', '1507', '15'),
('150726', 'SANGALLAYA', '1507', '15'),
('150727', 'SANTA CRUZ DE COCACHACRA', '1507', '15'),
('150728', 'SANTA EULALIA', '1507', '15'),
('150729', 'SANTIAGO DE ANCHUCAYA', '1507', '15'),
('150730', 'SANTIAGO DE TUNA', '1507', '15'),
('150731', 'SANTO DOMINGO DE LOS OLLEROS', '1507', '15'),
('150732', 'SURCO', '1507', '15'),
('150801', 'HUACHO', '1508', '15'),
('150802', 'AMBAR', '1508', '15'),
('150803', 'CALETA DE CARQUIN', '1508', '15'),
('150804', 'CHECRAS', '1508', '15'),
('150805', 'HUALMAY', '1508', '15'),
('150806', 'HUAURA', '1508', '15'),
('150807', 'LEONCIO PRADO', '1508', '15'),
('150808', 'PACCHO', '1508', '15'),
('150809', 'SANTA LEONOR', '1508', '15'),
('150810', 'SANTA MARIA', '1508', '15'),
('150811', 'SAYAN', '1508', '15'),
('150812', 'VEGUETA', '1508', '15'),
('150901', 'OYON', '1509', '15'),
('150902', 'ANDAJES', '1509', '15'),
('150903', 'CAUJUL', '1509', '15'),
('150904', 'COCHAMARCA', '1509', '15'),
('150905', 'NAVAN', '1509', '15'),
('150906', 'PACHANGARA', '1509', '15'),
('151001', 'YAUYOS', '1510', '15'),
('151002', 'ALIS', '1510', '15'),
('151003', 'ALLAUCA', '1510', '15'),
('151004', 'AYAVIRI', '1510', '15'),
('151005', 'AZANGARO', '1510', '15'),
('151006', 'CACRA', '1510', '15'),
('151007', 'CARANIA', '1510', '15'),
('151008', 'CATAHUASI', '1510', '15'),
('151009', 'CHOCOS', '1510', '15'),
('151010', 'COCHAS', '1510', '15'),
('151011', 'COLONIA', '1510', '15'),
('151012', 'HONGOS', '1510', '15'),
('151013', 'HUAMPARA', '1510', '15'),
('151014', 'HUANCAYA', '1510', '15'),
('151015', 'HUANGASCAR', '1510', '15'),
('151016', 'HUANTAN', '1510', '15'),
('151017', 'HUAÑEC', '1510', '15'),
('151018', 'LARAOS', '1510', '15'),
('151019', 'LINCHA', '1510', '15'),
('151020', 'MADEAN', '1510', '15'),
('151021', 'MIRAFLORES', '1510', '15'),
('151022', 'OMAS', '1510', '15'),
('151023', 'PUTINZA', '1510', '15'),
('151024', 'QUINCHES', '1510', '15'),
('151025', 'QUINOCAY', '1510', '15'),
('151026', 'SAN JOAQUIN', '1510', '15'),
('151027', 'SAN PEDRO DE PILAS', '1510', '15'),
('151028', 'TANTA', '1510', '15'),
('151029', 'TAURIPAMPA', '1510', '15'),
('151030', 'TOMAS', '1510', '15'),
('151031', 'TUPE', '1510', '15'),
('151032', 'VIÑAC', '1510', '15'),
('151033', 'VITIS', '1510', '15'),
('160101', 'IQUITOS', '1601', '16'),
('160102', 'ALTO NANAY', '1601', '16'),
('160103', 'FERNANDO LORES', '1601', '16'),
('160104', 'INDIANA', '1601', '16'),
('160105', 'LAS AMAZONAS', '1601', '16'),
('160106', 'MAZAN', '1601', '16'),
('160107', 'NAPO', '1601', '16'),
('160108', 'PUNCHANA', '1601', '16'),
('160110', 'TORRES CAUSANA', '1601', '16'),
('160112', 'BELEN', '1601', '16'),
('160113', 'SAN JUAN BAUTISTA', '1601', '16'),
('160201', 'YURIMAGUAS', '1602', '16'),
('160202', 'BALSAPUERTO', '1602', '16'),
('160205', 'JEBEROS', '1602', '16'),
('160206', 'LAGUNAS', '1602', '16'),
('160210', 'SANTA CRUZ', '1602', '16'),
('160211', 'TENIENTE CESAR LOPEZ ROJAS', '1602', '16'),
('160301', 'NAUTA', '1603', '16'),
('160302', 'PARINARI', '1603', '16'),
('160303', 'TIGRE', '1603', '16'),
('160304', 'TROMPETEROS', '1603', '16'),
('160305', 'URARINAS', '1603', '16'),
('160401', 'RAMON CASTILLA', '1604', '16'),
('160402', 'PEBAS', '1604', '16'),
('160403', 'YAVARI', '1604', '16'),
('160404', 'SAN PABLO', '1604', '16'),
('160405', 'SANTA ROSA DE LORETO 3/', '1604', '16'),
('160501', 'REQUENA', '1605', '16'),
('160502', 'ALTO TAPICHE', '1605', '16'),
('160503', 'CAPELO', '1605', '16'),
('160504', 'EMILIO SAN MARTIN', '1605', '16'),
('160505', 'MAQUIA', '1605', '16'),
('160506', 'PUINAHUA', '1605', '16'),
('160507', 'SAQUENA', '1605', '16'),
('160508', 'SOPLIN', '1605', '16'),
('160509', 'TAPICHE', '1605', '16'),
('160510', 'JENARO HERRERA', '1605', '16'),
('160511', 'YAQUERANA', '1605', '16'),
('160601', 'CONTAMANA', '1606', '16'),
('160602', 'INAHUAYA', '1606', '16'),
('160603', 'PADRE MARQUEZ', '1606', '16'),
('160604', 'PAMPA HERMOSA', '1606', '16'),
('160605', 'SARAYACU', '1606', '16'),
('160606', 'VARGAS GUERRA', '1606', '16'),
('160701', 'BARRANCA', '1607', '16'),
('160702', 'CAHUAPANAS', '1607', '16'),
('160703', 'MANSERICHE', '1607', '16'),
('160704', 'MORONA', '1607', '16'),
('160705', 'PASTAZA', '1607', '16'),
('160706', 'ANDOAS', '1607', '16'),
('160801', 'PUTUMAYO', '1608', '16'),
('160802', 'ROSA PANDURO', '1608', '16'),
('160803', 'TENIENTE MANUEL CLAVERO', '1608', '16'),
('160804', 'YAGUAS', '1608', '16'),
('170101', 'TAMBOPATA', '1701', '17'),
('170102', 'INAMBARI', '1701', '17'),
('170103', 'LAS PIEDRAS', '1701', '17'),
('170104', 'LABERINTO', '1701', '17'),
('170201', 'MANU', '1702', '17'),
('170202', 'FITZCARRALD', '1702', '17'),
('170203', 'MADRE DE DIOS', '1702', '17'),
('170204', 'HUEPETUHE', '1702', '17'),
('170301', 'IÑAPARI', '1703', '17'),
('170302', 'IBERIA', '1703', '17'),
('170303', 'TAHUAMANU', '1703', '17'),
('180101', 'MOQUEGUA', '1801', '18'),
('180102', 'CARUMAS', '1801', '18'),
('180103', 'CUCHUMBAYA', '1801', '18'),
('180104', 'SAMEGUA', '1801', '18'),
('180105', 'SAN CRISTOBAL', '1801', '18'),
('180106', 'TORATA', '1801', '18'),
('180107', 'SAN ANTONIO', '1801', '18'),
('180201', 'OMATE', '1802', '18'),
('180202', 'CHOJATA', '1802', '18'),
('180203', 'COALAQUE', '1802', '18'),
('180204', 'ICHUÑA', '1802', '18'),
('180205', 'LA CAPILLA', '1802', '18'),
('180206', 'LLOQUE', '1802', '18'),
('180207', 'MATALAQUE', '1802', '18'),
('180208', 'PUQUINA', '1802', '18'),
('180209', 'QUINISTAQUILLAS', '1802', '18'),
('180210', 'UBINAS', '1802', '18'),
('180211', 'YUNGA', '1802', '18'),
('180301', 'ILO', '1803', '18'),
('180302', 'EL ALGARROBAL', '1803', '18'),
('180303', 'PACOCHA', '1803', '18'),
('190101', 'CHAUPIMARCA', '1901', '19'),
('190102', 'HUACHON', '1901', '19'),
('190103', 'HUARIACA', '1901', '19'),
('190104', 'HUAYLLAY', '1901', '19'),
('190105', 'NINACACA', '1901', '19'),
('190106', 'PALLANCHACRA', '1901', '19'),
('190107', 'PAUCARTAMBO', '1901', '19'),
('190108', 'SAN FRANCISCO DE ASIS DE YARUSYACAN', '1901', '19'),
('190109', 'SIMON BOLIVAR', '1901', '19'),
('190110', 'TICLACAYAN', '1901', '19'),
('190111', 'TINYAHUARCO', '1901', '19'),
('190112', 'VICCO', '1901', '19'),
('190113', 'YANACANCHA', '1901', '19'),
('190201', 'YANAHUANCA', '1902', '19'),
('190202', 'CHACAYAN', '1902', '19'),
('190203', 'GOYLLARISQUIZGA', '1902', '19'),
('190204', 'PAUCAR', '1902', '19'),
('190205', 'SAN PEDRO DE PILLAO', '1902', '19'),
('190206', 'SANTA ANA DE TUSI', '1902', '19'),
('190207', 'TAPUC', '1902', '19'),
('190208', 'VILCABAMBA', '1902', '19'),
('190301', 'OXAPAMPA', '1903', '19'),
('190302', 'CHONTABAMBA', '1903', '19'),
('190303', 'HUANCABAMBA', '1903', '19'),
('190304', 'PALCAZU', '1903', '19'),
('190305', 'POZUZO', '1903', '19'),
('190306', 'PUERTO BERMUDEZ', '1903', '19'),
('190307', 'VILLA RICA', '1903', '19'),
('190308', 'CONSTITUCION', '1903', '19'),
('200101', 'PIURA', '2001', '20'),
('200104', 'CASTILLA', '2001', '20'),
('200105', 'CATACAOS', '2001', '20'),
('200107', 'CURA MORI', '2001', '20'),
('200108', 'EL TALLAN', '2001', '20'),
('200109', 'LA ARENA', '2001', '20'),
('200110', 'LA UNION', '2001', '20'),
('200111', 'LAS LOMAS', '2001', '20'),
('200114', 'TAMBO GRANDE', '2001', '20'),
('200115', 'VEINTISEIS DE OCTUBRE', '2001', '20'),
('200201', 'AYABACA', '2002', '20'),
('200202', 'FRIAS', '2002', '20'),
('200203', 'JILILI', '2002', '20'),
('200204', 'LAGUNAS', '2002', '20'),
('200205', 'MONTERO', '2002', '20'),
('200206', 'PACAIPAMPA', '2002', '20'),
('200207', 'PAIMAS', '2002', '20'),
('200208', 'SAPILLICA', '2002', '20'),
('200209', 'SICCHEZ', '2002', '20'),
('200210', 'SUYO', '2002', '20'),
('200301', 'HUANCABAMBA', '2003', '20'),
('200302', 'CANCHAQUE', '2003', '20'),
('200303', 'EL CARMEN DE LA FRONTERA', '2003', '20'),
('200304', 'HUARMACA', '2003', '20'),
('200305', 'LALAQUIZ', '2003', '20'),
('200306', 'SAN MIGUEL DE EL FAIQUE', '2003', '20'),
('200307', 'SONDOR', '2003', '20'),
('200308', 'SONDORILLO', '2003', '20'),
('200401', 'CHULUCANAS', '2004', '20'),
('200402', 'BUENOS AIRES', '2004', '20'),
('200403', 'CHALACO', '2004', '20'),
('200404', 'LA MATANZA', '2004', '20'),
('200405', 'MORROPON', '2004', '20'),
('200406', 'SALITRAL', '2004', '20'),
('200407', 'SAN JUAN DE BIGOTE', '2004', '20'),
('200408', 'SANTA CATALINA DE MOSSA', '2004', '20'),
('200409', 'SANTO DOMINGO', '2004', '20'),
('200410', 'YAMANGO', '2004', '20'),
('200501', 'PAITA', '2005', '20'),
('200502', 'AMOTAPE', '2005', '20'),
('200503', 'ARENAL', '2005', '20'),
('200504', 'COLAN', '2005', '20'),
('200505', 'LA HUACA', '2005', '20'),
('200506', 'TAMARINDO', '2005', '20'),
('200507', 'VICHAYAL', '2005', '20'),
('200601', 'SULLANA', '2006', '20'),
('200602', 'BELLAVISTA', '2006', '20'),
('200603', 'IGNACIO ESCUDERO', '2006', '20'),
('200604', 'LANCONES', '2006', '20'),
('200605', 'MARCAVELICA', '2006', '20'),
('200606', 'MIGUEL CHECA', '2006', '20'),
('200607', 'QUERECOTILLO', '2006', '20'),
('200608', 'SALITRAL', '2006', '20'),
('200701', 'PARIÑAS', '2007', '20'),
('200702', 'EL ALTO', '2007', '20'),
('200703', 'LA BREA', '2007', '20'),
('200704', 'LOBITOS', '2007', '20'),
('200705', 'LOS ORGANOS', '2007', '20'),
('200706', 'MANCORA', '2007', '20'),
('200801', 'SECHURA', '2008', '20'),
('200802', 'BELLAVISTA DE LA UNION', '2008', '20'),
('200803', 'BERNAL', '2008', '20'),
('200804', 'CRISTO NOS VALGA', '2008', '20'),
('200805', 'VICE', '2008', '20'),
('200806', 'RINCONADA LLICUAR', '2008', '20'),
('210101', 'PUNO', '2101', '21'),
('210102', 'ACORA', '2101', '21'),
('210103', 'AMANTANI', '2101', '21'),
('210104', 'ATUNCOLLA', '2101', '21'),
('210105', 'CAPACHICA', '2101', '21'),
('210106', 'CHUCUITO', '2101', '21'),
('210107', 'COATA', '2101', '21'),
('210108', 'HUATA', '2101', '21'),
('210109', 'MAÑAZO', '2101', '21'),
('210110', 'PAUCARCOLLA', '2101', '21'),
('210111', 'PICHACANI', '2101', '21'),
('210112', 'PLATERIA', '2101', '21'),
('210113', 'SAN ANTONIO', '2101', '21'),
('210114', 'TIQUILLACA', '2101', '21'),
('210115', 'VILQUE', '2101', '21'),
('210201', 'AZANGARO', '2102', '21'),
('210202', 'ACHAYA', '2102', '21'),
('210203', 'ARAPA', '2102', '21'),
('210204', 'ASILLO', '2102', '21'),
('210205', 'CAMINACA', '2102', '21'),
('210206', 'CHUPA', '2102', '21'),
('210207', 'JOSE DOMINGO CHOQUEHUANCA', '2102', '21'),
('210208', 'MUÑANI', '2102', '21'),
('210209', 'POTONI', '2102', '21'),
('210210', 'SAMAN', '2102', '21'),
('210211', 'SAN ANTON', '2102', '21'),
('210212', 'SAN JOSE', '2102', '21'),
('210213', 'SAN JUAN DE SALINAS', '2102', '21'),
('210214', 'SANTIAGO DE PUPUJA', '2102', '21'),
('210215', 'TIRAPATA', '2102', '21'),
('210301', 'MACUSANI', '2103', '21'),
('210302', 'AJOYANI', '2103', '21'),
('210303', 'AYAPATA', '2103', '21'),
('210304', 'COASA', '2103', '21'),
('210305', 'CORANI', '2103', '21'),
('210306', 'CRUCERO', '2103', '21'),
('210307', 'ITUATA', '2103', '21'),
('210308', 'OLLACHEA', '2103', '21'),
('210309', 'SAN GABAN', '2103', '21'),
('210310', 'USICAYOS', '2103', '21'),
('210401', 'JULI', '2104', '21'),
('210402', 'DESAGUADERO', '2104', '21'),
('210403', 'HUACULLANI', '2104', '21'),
('210404', 'KELLUYO', '2104', '21'),
('210405', 'PISACOMA', '2104', '21'),
('210406', 'POMATA', '2104', '21'),
('210407', 'ZEPITA', '2104', '21'),
('210501', 'ILAVE', '2105', '21'),
('210502', 'CAPAZO', '2105', '21'),
('210503', 'PILCUYO', '2105', '21'),
('210504', 'SANTA ROSA', '2105', '21'),
('210505', 'CONDURIRI', '2105', '21'),
('210601', 'HUANCANE', '2106', '21'),
('210602', 'COJATA', '2106', '21'),
('210603', 'HUATASANI', '2106', '21'),
('210604', 'INCHUPALLA', '2106', '21'),
('210605', 'PUSI', '2106', '21'),
('210606', 'ROSASPATA', '2106', '21'),
('210607', 'TARACO', '2106', '21'),
('210608', 'VILQUE CHICO', '2106', '21'),
('210701', 'LAMPA', '2107', '21'),
('210702', 'CABANILLA', '2107', '21'),
('210703', 'CALAPUJA', '2107', '21'),
('210704', 'NICASIO', '2107', '21'),
('210705', 'OCUVIRI', '2107', '21'),
('210706', 'PALCA', '2107', '21'),
('210707', 'PARATIA', '2107', '21'),
('210708', 'PUCARA', '2107', '21'),
('210709', 'SANTA LUCIA', '2107', '21'),
('210710', 'VILAVILA', '2107', '21'),
('210801', 'AYAVIRI', '2108', '21'),
('210802', 'ANTAUTA', '2108', '21'),
('210803', 'CUPI', '2108', '21'),
('210804', 'LLALLI', '2108', '21'),
('210805', 'MACARI', '2108', '21'),
('210806', 'NUÑOA', '2108', '21'),
('210807', 'ORURILLO', '2108', '21'),
('210808', 'SANTA ROSA', '2108', '21'),
('210809', 'UMACHIRI', '2108', '21'),
('210901', 'MOHO', '2109', '21'),
('210902', 'CONIMA', '2109', '21'),
('210903', 'HUAYRAPATA', '2109', '21'),
('210904', 'TILALI', '2109', '21'),
('211001', 'PUTINA', '2110', '21'),
('211002', 'ANANEA', '2110', '21'),
('211003', 'PEDRO VILCA APAZA', '2110', '21'),
('211004', 'QUILCAPUNCU', '2110', '21'),
('211005', 'SINA', '2110', '21'),
('211101', 'JULIACA', '2111', '21'),
('211102', 'CABANA', '2111', '21'),
('211103', 'CABANILLAS', '2111', '21'),
('211104', 'CARACOTO', '2111', '21'),
('211105', 'SAN MIGUEL', '2111', '21'),
('211201', 'SANDIA', '2112', '21'),
('211202', 'CUYOCUYO', '2112', '21'),
('211203', 'LIMBANI', '2112', '21'),
('211204', 'PATAMBUCO', '2112', '21'),
('211205', 'PHARA', '2112', '21'),
('211206', 'QUIACA', '2112', '21'),
('211207', 'SAN JUAN DEL ORO', '2112', '21'),
('211208', 'YANAHUAYA', '2112', '21'),
('211209', 'ALTO INAMBARI', '2112', '21'),
('211210', 'SAN PEDRO DE PUTINA PUNCO', '2112', '21'),
('211301', 'YUNGUYO', '2113', '21'),
('211302', 'ANAPIA', '2113', '21'),
('211303', 'COPANI', '2113', '21'),
('211304', 'CUTURAPI', '2113', '21'),
('211305', 'OLLARAYA', '2113', '21'),
('211306', 'TINICACHI', '2113', '21'),
('211307', 'UNICACHI', '2113', '21'),
('220101', 'MOYOBAMBA', '2201', '22'),
('220102', 'CALZADA', '2201', '22'),
('220103', 'HABANA', '2201', '22'),
('220104', 'JEPELACIO', '2201', '22'),
('220105', 'SORITOR', '2201', '22'),
('220106', 'YANTALO', '2201', '22'),
('220201', 'BELLAVISTA', '2202', '22'),
('220202', 'ALTO BIAVO', '2202', '22'),
('220203', 'BAJO BIAVO', '2202', '22'),
('220204', 'HUALLAGA', '2202', '22'),
('220205', 'SAN PABLO', '2202', '22'),
('220206', 'SAN RAFAEL', '2202', '22'),
('220301', 'SAN JOSE DE SISA', '2203', '22'),
('220302', 'AGUA BLANCA', '2203', '22'),
('220303', 'SAN MARTIN', '2203', '22'),
('220304', 'SANTA ROSA', '2203', '22'),
('220305', 'SHATOJA', '2203', '22'),
('220401', 'SAPOSOA', '2204', '22'),
('220402', 'ALTO SAPOSOA', '2204', '22'),
('220403', 'EL ESLABON', '2204', '22'),
('220404', 'PISCOYACU', '2204', '22'),
('220405', 'SACANCHE', '2204', '22'),
('220406', 'TINGO DE SAPOSOA', '2204', '22'),
('220501', 'LAMAS', '2205', '22'),
('220502', 'ALONSO DE ALVARADO', '2205', '22'),
('220503', 'BARRANQUITA', '2205', '22'),
('220504', 'CAYNARACHI', '2205', '22'),
('220505', 'CUÑUMBUQUI', '2205', '22'),
('220506', 'PINTO RECODO', '2205', '22'),
('220507', 'RUMISAPA', '2205', '22'),
('220508', 'SAN ROQUE DE CUMBAZA', '2205', '22'),
('220509', 'SHANAO', '2205', '22'),
('220510', 'TABALOSOS', '2205', '22'),
('220511', 'ZAPATERO', '2205', '22'),
('220601', 'JUANJUI', '2206', '22'),
('220602', 'CAMPANILLA', '2206', '22'),
('220603', 'HUICUNGO', '2206', '22'),
('220604', 'PACHIZA', '2206', '22'),
('220605', 'PAJARILLO', '2206', '22'),
('220701', 'PICOTA', '2207', '22'),
('220702', 'BUENOS AIRES', '2207', '22'),
('220703', 'CASPISAPA', '2207', '22'),
('220704', 'PILLUANA', '2207', '22'),
('220705', 'PUCACACA', '2207', '22'),
('220706', 'SAN CRISTOBAL', '2207', '22'),
('220707', 'SAN HILARION', '2207', '22'),
('220708', 'SHAMBOYACU', '2207', '22'),
('220709', 'TINGO DE PONASA', '2207', '22'),
('220710', 'TRES UNIDOS', '2207', '22'),
('220801', 'RIOJA', '2208', '22'),
('220802', 'AWAJUN', '2208', '22'),
('220803', 'ELIAS SOPLIN VARGAS', '2208', '22'),
('220804', 'NUEVA CAJAMARCA', '2208', '22'),
('220805', 'PARDO MIGUEL', '2208', '22'),
('220806', 'POSIC', '2208', '22'),
('220807', 'SAN FERNANDO', '2208', '22'),
('220808', 'YORONGOS', '2208', '22'),
('220809', 'YURACYACU', '2208', '22'),
('220901', 'TARAPOTO', '2209', '22'),
('220902', 'ALBERTO LEVEAU', '2209', '22'),
('220903', 'CACATACHI', '2209', '22'),
('220904', 'CHAZUTA', '2209', '22'),
('220905', 'CHIPURANA', '2209', '22'),
('220906', 'EL PORVENIR', '2209', '22'),
('220907', 'HUIMBAYOC', '2209', '22'),
('220908', 'JUAN GUERRA', '2209', '22'),
('220909', 'LA BANDA DE SHILCAYO', '2209', '22'),
('220910', 'MORALES', '2209', '22'),
('220911', 'PAPAPLAYA', '2209', '22'),
('220912', 'SAN ANTONIO', '2209', '22'),
('220913', 'SAUCE', '2209', '22'),
('220914', 'SHAPAJA', '2209', '22'),
('221001', 'TOCACHE', '2210', '22'),
('221002', 'NUEVO PROGRESO', '2210', '22'),
('221003', 'POLVORA', '2210', '22'),
('221004', 'SHUNTE', '2210', '22'),
('221005', 'UCHIZA', '2210', '22'),
('221006', 'SANTA LUCIA', '2210', '22'),
('230101', 'TACNA', '2301', '23'),
('230102', 'ALTO DE LA ALIANZA', '2301', '23'),
('230103', 'CALANA', '2301', '23'),
('230104', 'CIUDAD NUEVA', '2301', '23'),
('230105', 'INCLAN', '2301', '23'),
('230106', 'PACHIA', '2301', '23'),
('230107', 'PALCA', '2301', '23'),
('230108', 'POCOLLAY', '2301', '23'),
('230109', 'SAMA', '2301', '23'),
('230110', 'CORONEL GREGORIO ALBARRACIN LANCHIPA', '2301', '23'),
('230111', 'LA YARADA LOS PALOS', '2301', '23'),
('230201', 'CANDARAVE', '2302', '23'),
('230202', 'CAIRANI', '2302', '23'),
('230203', 'CAMILACA', '2302', '23'),
('230204', 'CURIBAYA', '2302', '23'),
('230205', 'HUANUARA', '2302', '23'),
('230206', 'QUILAHUANI', '2302', '23'),
('230301', 'LOCUMBA', '2303', '23'),
('230302', 'ILABAYA', '2303', '23'),
('230303', 'ITE', '2303', '23'),
('230401', 'TARATA', '2304', '23'),
('230402', 'HEROES ALBARRACIN', '2304', '23'),
('230403', 'ESTIQUE', '2304', '23'),
('230404', 'ESTIQUE-PAMPA', '2304', '23'),
('230405', 'SITAJARA', '2304', '23'),
('230406', 'SUSAPAYA', '2304', '23'),
('230407', 'TARUCACHI', '2304', '23'),
('230408', 'TICACO', '2304', '23'),
('240101', 'TUMBES', '2401', '24'),
('240102', 'CORRALES', '2401', '24'),
('240103', 'LA CRUZ', '2401', '24'),
('240104', 'PAMPAS DE HOSPITAL', '2401', '24'),
('240105', 'SAN JACINTO', '2401', '24'),
('240106', 'SAN JUAN DE LA VIRGEN', '2401', '24'),
('240201', 'ZORRITOS', '2402', '24'),
('240202', 'CASITAS', '2402', '24'),
('240203', 'CANOAS DE PUNTA SAL', '2402', '24'),
('240301', 'ZARUMILLA', '2403', '24'),
('240302', 'AGUAS VERDES', '2403', '24'),
('240303', 'MATAPALO', '2403', '24'),
('240304', 'PAPAYAL', '2403', '24'),
('250101', 'CALLERIA', '2501', '25'),
('250102', 'CAMPOVERDE', '2501', '25'),
('250103', 'IPARIA', '2501', '25'),
('250104', 'MASISEA', '2501', '25'),
('250105', 'YARINACOCHA', '2501', '25'),
('250106', 'NUEVA REQUENA', '2501', '25'),
('250107', 'MANANTAY', '2501', '25'),
('250201', 'RAIMONDI', '2502', '25'),
('250202', 'SEPAHUA', '2502', '25'),
('250203', 'TAHUANIA', '2502', '25'),
('250204', 'YURUA', '2502', '25'),
('250301', 'PADRE ABAD', '2503', '25'),
('250302', 'IRAZOLA', '2503', '25'),
('250303', 'CURIMANA', '2503', '25'),
('250304', 'NESHUYA', '2503', '25'),
('250305', 'ALEXANDER VON HUMBOLDT', '2503', '25'),
('250306', 'HUIPOCA', '2503', '25'),
('250307', 'BOQUERON', '2503', '25'),
('250401', 'PURUS', '2504', '25');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `documentos_gestion`
--

CREATE TABLE `documentos_gestion` (
  `id_documento_gestion` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `sede_id` bigint UNSIGNED DEFAULT NULL,
  `numero_documento` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `tipo_documento_id` bigint UNSIGNED NOT NULL,
  `area_origen_id` bigint UNSIGNED DEFAULT NULL,
  `area_destino_id` bigint UNSIGNED DEFAULT NULL,
  `asunto` varchar(300) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `contenido` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `fecha_documento` date NOT NULL,
  `prioridad` enum('NORMAL','URGENTE','MUY_URGENTE') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'NORMAL',
  `estado` enum('REGISTRADO','DERIVADO','EN_TRAMITE','ATENDIDO','ARCHIVADO','ANULADO') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'REGISTRADO',
  `creado_por` bigint UNSIGNED DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `documentos_paciente`
--

CREATE TABLE `documentos_paciente` (
  `id_documento` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `paciente_id` bigint UNSIGNED NOT NULL,
  `atencion_id` bigint UNSIGNED DEFAULT NULL,
  `tipo_documento` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nombre_archivo` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `ruta_archivo` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `extension` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `mime_type` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `hash_archivo` varchar(128) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `descripcion` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `subido_por` bigint UNSIGNED DEFAULT NULL,
  `fecha` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `documento_adjuntos`
--

CREATE TABLE `documento_adjuntos` (
  `id_adjunto` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `documento_gestion_id` bigint UNSIGNED NOT NULL,
  `nombre_archivo` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `ruta_archivo` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `mime_type` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `hash_archivo` varchar(128) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `subido_por` bigint UNSIGNED DEFAULT NULL,
  `fecha` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `documento_derivaciones`
--

CREATE TABLE `documento_derivaciones` (
  `id_derivacion` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `documento_gestion_id` bigint UNSIGNED NOT NULL,
  `area_origen_id` bigint UNSIGNED DEFAULT NULL,
  `area_destino_id` bigint UNSIGNED NOT NULL,
  `derivado_por` bigint UNSIGNED DEFAULT NULL,
  `fecha_derivacion` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `fecha_recepcion` datetime DEFAULT NULL,
  `indicaciones` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `estado` enum('PENDIENTE','RECIBIDO','ATENDIDO','DEVUELTO') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'PENDIENTE'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `documento_seguimiento`
--

CREATE TABLE `documento_seguimiento` (
  `id_seguimiento` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `documento_gestion_id` bigint UNSIGNED NOT NULL,
  `usuario_id` bigint UNSIGNED DEFAULT NULL,
  `estado_anterior` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `estado_nuevo` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `comentario` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `fecha` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `donaciones_sangre`
--

CREATE TABLE `donaciones_sangre` (
  `id_donacion` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `sede_id` bigint UNSIGNED NOT NULL,
  `donante_id` bigint UNSIGNED NOT NULL,
  `fecha` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `volumen_ml` decimal(8,2) DEFAULT NULL,
  `tipo_donacion` enum('VOLUNTARIA','REPOSICION','AUTOLOGA') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'VOLUNTARIA',
  `estado` enum('APTA','NO_APTA','PROCESADA','DESCARTADA') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'APTA',
  `observacion` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `donantes`
--

CREATE TABLE `donantes` (
  `id_donante` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `tipo_documento` enum('DNI','CE','PASAPORTE') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'DNI',
  `numero_documento` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nombres` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `apellido_paterno` varchar(80) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `apellido_materno` varchar(80) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `fecha_nacimiento` date DEFAULT NULL,
  `sexo` enum('M','F','OTRO') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `grupo_sanguineo` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `factor_rh` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `celular` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `correo` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `estado` tinyint(1) NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `embarazos`
--

CREATE TABLE `embarazos` (
  `id_embarazo` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `paciente_id` bigint UNSIGNED NOT NULL,
  `fecha_ultima_regla` date DEFAULT NULL,
  `fecha_probable_parto` date DEFAULT NULL,
  `gestaciones_previas` smallint UNSIGNED DEFAULT '0',
  `partos_previos` smallint UNSIGNED DEFAULT '0',
  `abortos_previos` smallint UNSIGNED DEFAULT '0',
  `cesareas_previas` smallint UNSIGNED DEFAULT '0',
  `estado` enum('EN_CURSO','FINALIZADO','INTERRUMPIDO') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'EN_CURSO',
  `fecha_registro` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `emergencia_observacion`
--

CREATE TABLE `emergencia_observacion` (
  `id_observacion` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `sede_id` bigint UNSIGNED NOT NULL,
  `atencion_id` bigint UNSIGNED NOT NULL,
  `fecha_ingreso` datetime NOT NULL,
  `fecha_salida` datetime DEFAULT NULL,
  `ubicacion` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `estado` enum('EN_OBSERVACION','ALTA','HOSPITALIZADO','TRANSFERIDO') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'EN_OBSERVACION'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `empleados`
--

CREATE TABLE `empleados` (
  `id_empleado` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `sede_id` bigint UNSIGNED DEFAULT NULL,
  `usuario_id` bigint UNSIGNED DEFAULT NULL,
  `area_id` bigint UNSIGNED DEFAULT NULL,
  `cargo_id` bigint UNSIGNED DEFAULT NULL,
  `tipo_documento` enum('DNI','CE','PASAPORTE') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'DNI',
  `numero_documento` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nombres` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `apellido_paterno` varchar(80) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `apellido_materno` varchar(80) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sexo` enum('M','F','OTRO') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `fecha_nacimiento` date DEFAULT NULL,
  `celular` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `correo` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `direccion` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `fecha_ingreso` date DEFAULT NULL,
  `estado` enum('ACTIVO','INACTIVO','CESADO') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'ACTIVO',
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `entrega_dietas`
--

CREATE TABLE `entrega_dietas` (
  `id_entrega` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `prescripcion_id` bigint UNSIGNED NOT NULL,
  `tipo_comida` enum('DESAYUNO','MEDIA_MANANA','ALMUERZO','MEDIA_TARDE','CENA','OTRO') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `fecha_hora` datetime NOT NULL,
  `entregado_por` bigint UNSIGNED DEFAULT NULL,
  `observacion` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `equipos_biomedicos`
--

CREATE TABLE `equipos_biomedicos` (
  `id_equipo` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `sede_id` bigint UNSIGNED NOT NULL,
  `tipo_equipo_id` bigint UNSIGNED NOT NULL,
  `servicio_id` bigint UNSIGNED DEFAULT NULL,
  `codigo_patrimonial` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `codigo_interno` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `marca` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `modelo` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `serie` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `fecha_adquisicion` date DEFAULT NULL,
  `garantia_hasta` date DEFAULT NULL,
  `estado` enum('OPERATIVO','INOPERATIVO','MANTENIMIENTO','BAJA') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'OPERATIVO',
  `ubicacion` varchar(180) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `equipo_incidentes`
--

CREATE TABLE `equipo_incidentes` (
  `id_incidente` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `equipo_id` bigint UNSIGNED NOT NULL,
  `reportado_por` bigint UNSIGNED DEFAULT NULL,
  `fecha_reporte` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `descripcion` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `severidad` enum('BAJA','MEDIA','ALTA','CRITICA') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'MEDIA',
  `estado` enum('ABIERTO','EN_REVISION','RESUELTO','CERRADO') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'ABIERTO'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `especialidades`
--

CREATE TABLE `especialidades` (
  `id_especialidad` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `codigo` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nombre` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `descripcion` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `estado` tinyint(1) NOT NULL DEFAULT '1',
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `especialidad_principal`
--

CREATE TABLE `especialidad_principal` (
  `id_especialidad` bigint UNSIGNED NOT NULL,
  `codigo` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nombre` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `especialidad_principal`
--

INSERT INTO `especialidad_principal` (`id_especialidad`, `codigo`, `nombre`, `activo`) VALUES
(1, 'odontologia', 'Odontología', 1),
(2, 'ginecologia', 'Ginecología y Obstetricia', 1),
(3, 'oftalmologia', 'Oftalmología', 1),
(4, 'medicina_general', 'Medicina General (Estándar)', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `estado_civil`
--

CREATE TABLE `estado_civil` (
  `id_estado_civil` int NOT NULL,
  `nombre` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `estado_civil`
--

INSERT INTO `estado_civil` (`id_estado_civil`, `nombre`) VALUES
(1, 'Soltero (a)'),
(2, 'Casado (a)'),
(3, 'Divorciado (a)'),
(4, 'Viudo (a)');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `estudios_imagenes`
--

CREATE TABLE `estudios_imagenes` (
  `id_estudio` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `codigo` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nombre` varchar(180) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `modalidad` enum('RX','TAC','RM','ECO','MAMOGRAFIA','OTRO') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `estado` tinyint(1) NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `evaluaciones_nutricionales`
--

CREATE TABLE `evaluaciones_nutricionales` (
  `id_evaluacion` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `atencion_id` bigint UNSIGNED NOT NULL,
  `empleado_id` bigint UNSIGNED DEFAULT NULL,
  `peso` decimal(6,2) DEFAULT NULL,
  `talla` decimal(5,2) DEFAULT NULL,
  `imc` decimal(5,2) DEFAULT NULL,
  `diagnostico_nutricional` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `requerimiento_kcal` decimal(10,2) DEFAULT NULL,
  `observaciones` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `fecha` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `evoluciones_medicas`
--

CREATE TABLE `evoluciones_medicas` (
  `id_evolucion` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `atencion_id` bigint UNSIGNED NOT NULL,
  `profesional_id` bigint UNSIGNED NOT NULL,
  `subjetivo` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `objetivo` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `evaluacion` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `plan` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `fecha` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `examenes_laboratorio`
--

CREATE TABLE `examenes_laboratorio` (
  `id_examen` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `codigo` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nombre` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `tipo_muestra` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tiempo_estimado_min` int UNSIGNED DEFAULT NULL,
  `estado` tinyint(1) NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `facturacion_electronica`
--

CREATE TABLE `facturacion_electronica` (
  `id_facturacion` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `comprobante_id` bigint UNSIGNED NOT NULL,
  `hash_documento` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `xml_nombre` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `xml_ruta` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `cdr_nombre` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `cdr_ruta` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pdf_ruta` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `codigo_respuesta` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `mensaje_respuesta` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `estado_sunat` enum('GENERATED','PENDING','SENDING','ACCEPTED','OBSERVED','REJECTED','CANCELLED','ERROR') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'GENERATED',
  `intentos` int UNSIGNED NOT NULL DEFAULT '0',
  `fecha_envio` datetime DEFAULT NULL,
  `fecha_respuesta` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `facturacion_jobs`
--

CREATE TABLE `facturacion_jobs` (
  `id_job` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `comprobante_id` bigint UNSIGNED NOT NULL,
  `tipo` enum('ENVIAR','CONSULTAR','ANULAR','REINTENTAR') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `estado` enum('PENDING','PROCESSING','DONE','FAILED') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'PENDING',
  `intentos` int UNSIGNED NOT NULL DEFAULT '0',
  `disponible_desde` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `ultimo_error` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `facturas_saas`
--

CREATE TABLE `facturas_saas` (
  `id_factura_saas` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `pago_saas_id` bigint UNSIGNED DEFAULT NULL,
  `serie` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `numero` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `subtotal` decimal(12,2) NOT NULL DEFAULT '0.00',
  `igv` decimal(12,2) NOT NULL DEFAULT '0.00',
  `total` decimal(12,2) NOT NULL DEFAULT '0.00',
  `estado` enum('EMITIDA','ANULADA') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'EMITIDA',
  `fecha` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `financiadores`
--

CREATE TABLE `financiadores` (
  `id_financiador` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `codigo` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nombre` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `tipo` enum('SIS','ESSALUD','SOAT','EPS','PARTICULAR','OTRO') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `estado` tinyint(1) NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `grupo_sanguineo`
--

CREATE TABLE `grupo_sanguineo` (
  `id_grupo_sanguineo` int NOT NULL,
  `nombre` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `grupo_sanguineo`
--

INSERT INTO `grupo_sanguineo` (`id_grupo_sanguineo`, `nombre`) VALUES
(1, 'A+'),
(2, 'A-'),
(3, 'B+'),
(4, 'B-'),
(5, 'AB+'),
(6, 'AB-'),
(7, 'O+'),
(8, 'O-');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `habitaciones`
--

CREATE TABLE `habitaciones` (
  `id_habitacion` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `sede_id` bigint UNSIGNED NOT NULL,
  `servicio_id` bigint UNSIGNED NOT NULL,
  `numero` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `piso` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `estado` enum('DISPONIBLE','OCUPADA','MANTENIMIENTO') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'DISPONIBLE'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `hemocomponentes`
--

CREATE TABLE `hemocomponentes` (
  `id_hemocomponente` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `donacion_id` bigint UNSIGNED NOT NULL,
  `codigo_bolsa` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `tipo` enum('SANGRE_TOTAL','PAQUETE_GLOBULAR','PLASMA','PLAQUETAS','CRIOPRECIPITADO') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `grupo_sanguineo` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `factor_rh` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `fecha_procesamiento` datetime DEFAULT NULL,
  `fecha_vencimiento` datetime DEFAULT NULL,
  `estado` enum('DISPONIBLE','RESERVADO','TRANSFUNDIDO','VENCIDO','DESCARTADO') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'DISPONIBLE'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `hospitalizaciones`
--

CREATE TABLE `hospitalizaciones` (
  `id_hospitalizacion` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `sede_id` bigint UNSIGNED NOT NULL,
  `atencion_id` bigint UNSIGNED NOT NULL,
  `cama_id` bigint UNSIGNED DEFAULT NULL,
  `fecha_ingreso` datetime NOT NULL,
  `fecha_alta` datetime DEFAULT NULL,
  `motivo` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `estado` enum('HOSPITALIZADO','ALTA','TRANSFERIDO','FALLECIDO') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'HOSPITALIZADO'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `imagen_ordenes`
--

CREATE TABLE `imagen_ordenes` (
  `id_orden` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `sede_id` bigint UNSIGNED NOT NULL,
  `numero_orden` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `atencion_id` bigint UNSIGNED NOT NULL,
  `profesional_id` bigint UNSIGNED NOT NULL,
  `fecha_orden` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `prioridad` enum('NORMAL','URGENTE','EMERGENCIA') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'NORMAL',
  `estado` enum('SOLICITADA','PROGRAMADA','REALIZADA','INFORMADA','CANCELADA') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'SOLICITADA'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `imagen_orden_detalle`
--

CREATE TABLE `imagen_orden_detalle` (
  `id_detalle` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `orden_id` bigint UNSIGNED NOT NULL,
  `estudio_id` bigint UNSIGNED NOT NULL,
  `region_anatomica` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `observacion` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `estado` enum('PENDIENTE','REALIZADO','INFORMADO','CANCELADO') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'PENDIENTE'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `imagen_resultados`
--

CREATE TABLE `imagen_resultados` (
  `id_resultado` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `detalle_id` bigint UNSIGNED NOT NULL,
  `informe` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `conclusion` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `archivo_url` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `dicom_uid` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `informado_por` bigint UNSIGNED DEFAULT NULL,
  `fecha_informe` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `integraciones`
--

CREATE TABLE `integraciones` (
  `id_integracion` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `codigo` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nombre` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `tipo` enum('REST','SOAP','SFTP','DB','OTRO') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `endpoint` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `configuracion_encrypted` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `estado` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `integracion_logs`
--

CREATE TABLE `integracion_logs` (
  `id_log` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `integracion_id` bigint UNSIGNED NOT NULL,
  `referencia` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `request_payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `response_payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `http_status` int DEFAULT NULL,
  `estado` enum('EXITO','ERROR','PENDIENTE') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `mensaje_error` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `request_id` varchar(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `fecha` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `interconsultas`
--

CREATE TABLE `interconsultas` (
  `id_interconsulta` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `atencion_id` bigint UNSIGNED NOT NULL,
  `especialidad_solicitada_id` bigint UNSIGNED NOT NULL,
  `medico_solicitante_id` bigint UNSIGNED NOT NULL,
  `medico_responde_id` bigint UNSIGNED DEFAULT NULL,
  `motivo` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `respuesta` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `estado` enum('PENDIENTE','RESPONDIDA','CANCELADA') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'PENDIENTE',
  `fecha_solicitud` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `fecha_respuesta` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `inventario_movimientos`
--

CREATE TABLE `inventario_movimientos` (
  `id_movimiento` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `sede_id` bigint UNSIGNED NOT NULL,
  `producto_id` bigint UNSIGNED NOT NULL,
  `lote_id` bigint UNSIGNED DEFAULT NULL,
  `almacen_id` bigint UNSIGNED NOT NULL,
  `tipo` enum('ENTRADA','SALIDA','AJUSTE_POSITIVO','AJUSTE_NEGATIVO','TRANSFERENCIA_ENTRADA','TRANSFERENCIA_SALIDA') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `cantidad` decimal(12,2) NOT NULL,
  `costo_unitario` decimal(12,4) DEFAULT NULL,
  `referencia_tipo` varchar(60) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `referencia_id` bigint UNSIGNED DEFAULT NULL,
  `observacion` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `usuario_id` bigint UNSIGNED DEFAULT NULL,
  `fecha` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `laboratorio_muestras`
--

CREATE TABLE `laboratorio_muestras` (
  `id_muestra` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `detalle_id` bigint UNSIGNED NOT NULL,
  `codigo_muestra` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `tipo_muestra` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `fecha_toma` datetime DEFAULT NULL,
  `tomado_por` bigint UNSIGNED DEFAULT NULL,
  `estado` enum('PENDIENTE','TOMADA','RECHAZADA','PROCESADA') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'PENDIENTE',
  `motivo_rechazo` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `laboratorio_ordenes`
--

CREATE TABLE `laboratorio_ordenes` (
  `id_orden` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `sede_id` bigint UNSIGNED NOT NULL,
  `numero_orden` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `atencion_id` bigint UNSIGNED NOT NULL,
  `profesional_id` bigint UNSIGNED DEFAULT NULL,
  `fecha_orden` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `prioridad` enum('NORMAL','URGENTE','EMERGENCIA') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'NORMAL',
  `estado` enum('SOLICITADA','MUESTRA_TOMADA','PROCESANDO','RESULTADO','VALIDADO','CANCELADO') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'SOLICITADA'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `laboratorio_orden_detalle`
--

CREATE TABLE `laboratorio_orden_detalle` (
  `id_detalle` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `orden_id` bigint UNSIGNED NOT NULL,
  `examen_id` bigint UNSIGNED NOT NULL,
  `estado` enum('PENDIENTE','PROCESANDO','RESULTADO','VALIDADO','CANCELADO') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'PENDIENTE'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `laboratorio_parametros`
--

CREATE TABLE `laboratorio_parametros` (
  `id_parametro` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `examen_id` bigint UNSIGNED NOT NULL,
  `nombre` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `unidad` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tipo_resultado` enum('NUMERICO','TEXTO','BOOLEANO','LISTA') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'TEXTO',
  `orden` smallint UNSIGNED NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `laboratorio_referencias`
--

CREATE TABLE `laboratorio_referencias` (
  `id_referencia` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `parametro_id` bigint UNSIGNED NOT NULL,
  `sexo` enum('M','F','AMBOS') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'AMBOS',
  `edad_min_dias` int UNSIGNED DEFAULT NULL,
  `edad_max_dias` int UNSIGNED DEFAULT NULL,
  `valor_min` decimal(18,6) DEFAULT NULL,
  `valor_max` decimal(18,6) DEFAULT NULL,
  `valor_texto` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `observacion` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `laboratorio_resultados`
--

CREATE TABLE `laboratorio_resultados` (
  `id_resultado` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `detalle_id` bigint UNSIGNED NOT NULL,
  `parametro_id` bigint UNSIGNED NOT NULL,
  `valor_texto` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `valor_numerico` decimal(18,6) DEFAULT NULL,
  `flag` enum('NORMAL','ALTO','BAJO','CRITICO','NO_APLICA') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'NO_APLICA',
  `observacion` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `fecha_resultado` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `registrado_por` bigint UNSIGNED DEFAULT NULL,
  `validado_por` bigint UNSIGNED DEFAULT NULL,
  `fecha_validacion` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `login_intentos`
--

CREATE TABLE `login_intentos` (
  `id_intento` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED DEFAULT NULL,
  `username_email` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ip` varchar(45) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `exitoso` tinyint(1) NOT NULL DEFAULT '0',
  `motivo` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `fecha` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `mantenimientos_equipos`
--

CREATE TABLE `mantenimientos_equipos` (
  `id_mantenimiento` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `equipo_id` bigint UNSIGNED NOT NULL,
  `tipo` enum('PREVENTIVO','CORRECTIVO','CALIBRACION','INSPECCION') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `fecha_programada` date DEFAULT NULL,
  `fecha_inicio` datetime DEFAULT NULL,
  `fecha_fin` datetime DEFAULT NULL,
  `proveedor_servicio` varchar(180) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `descripcion` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `costo` decimal(12,2) DEFAULT '0.00',
  `estado` enum('PROGRAMADO','EN_PROCESO','FINALIZADO','CANCELADO') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'PROGRAMADO'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `modulos_saas`
--

CREATE TABLE `modulos_saas` (
  `id_modulo` bigint UNSIGNED NOT NULL,
  `codigo` varchar(80) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nombre` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `descripcion` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `categoria` varchar(80) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `estado` tinyint(1) NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `modulos_saas`
--

INSERT INTO `modulos_saas` (`id_modulo`, `codigo`, `nombre`, `descripcion`, `categoria`, `estado`) VALUES
(1, 'PACIENTES', 'Pacientes', NULL, 'CLINICO', 1),
(2, 'CITAS', 'Citas', NULL, 'CLINICO', 1),
(3, 'HCE', 'Historia Clínica Electrónica', NULL, 'CLINICO', 1),
(4, 'LABORATORIO', 'Laboratorio', NULL, 'CLINICO', 1),
(5, 'IMAGENES', 'Imágenes', NULL, 'CLINICO', 1),
(6, 'FARMACIA', 'Farmacia', NULL, 'CLINICO', 1),
(7, 'INVENTARIO', 'Inventario', NULL, 'ADMIN', 1),
(8, 'EMERGENCIA', 'Emergencia', NULL, 'CLINICO', 1),
(9, 'HOSPITALIZACION', 'Hospitalización', NULL, 'CLINICO', 1),
(10, 'CIRUGIA', 'Centro Quirúrgico', NULL, 'CLINICO', 1),
(11, 'BANCO_SANGRE', 'Banco de Sangre', NULL, 'CLINICO', 1),
(12, 'NUTRICION', 'Nutrición', NULL, 'CLINICO', 1),
(13, 'PATOLOGIA', 'Anatomía Patológica', NULL, 'CLINICO', 1),
(14, 'OBSTETRICIA', 'Obstetricia', NULL, 'CLINICO', 1),
(15, 'CAJA', 'Caja', NULL, 'FINANCIERO', 1),
(16, 'FACTURACION', 'Facturación Electrónica', NULL, 'FINANCIERO', 1),
(17, 'CONTABILIDAD', 'Contabilidad', NULL, 'FINANCIERO', 1),
(18, 'DOCUMENTOS', 'Gestión Documental', NULL, 'ADMIN', 1),
(19, 'BIOMEDICOS', 'Equipos Biomédicos', NULL, 'ADMIN', 1),
(20, 'REPORTES', 'Reportes', NULL, 'ADMIN', 1),
(21, 'API', 'API', NULL, 'INTEGRACION', 1),
(22, 'INTEGRACIONES', 'Integraciones', NULL, 'INTEGRACION', 1),
(23, 'ODONTOLOGIA', 'Odontología', 'Historia odontológica, odontograma y tratamientos dentales', 'CLINICO', 1),
(24, 'PSICOLOGIA', 'Psicología', 'Historia psicológica, evaluaciones, planes y sesiones', 'CLINICO', 1),
(25, 'PSIQUIATRIA', 'Psiquiatría', 'Historia psiquiátrica, examen mental y seguimiento', 'CLINICO', 1),
(26, 'PROFESIONALES', 'Profesionales de Salud', 'Gestión de médicos, odontólogos, psicólogos y otros profesionales', 'ADMIN', 1),
(27, 'ENFERMERIA', 'Enfermería', 'Notas, programación y seguimiento de enfermería', 'CLINICO', 1),
(28, 'COMPRAS', 'Compras', 'Proveedores, órdenes, recepciones y compras', 'ADMIN', 1),
(29, 'SEGUROS', 'Seguros y Financiadores', 'SIS, EPS, SOAT y seguros privados', 'ADMIN', 1),
(30, 'REFERENCIAS', 'Referencias', 'Referencias, contrarreferencias y seguimiento', 'CLINICO', 1),
(31, 'DOCUMENTOS_CLINICOS', 'Documentos Clínicos', 'Consentimientos y archivos clínicos del paciente', 'CLINICO', 1),
(32, 'RRHH', 'Recursos Humanos', 'Empleados, cargos, áreas y turnos del personal', 'ADMIN', 1),
(33, 'NOTIFICACIONES', 'Notificaciones', 'Notificaciones internas, correo, SMS y WhatsApp', 'ADMIN', 1),
(34, 'ADMINISTRACION', 'Administración', 'Sedes, áreas, servicios, consultorios y tarifarios', 'ADMIN', 1),
(35, 'USUARIOS_SEGURIDAD', 'Usuarios y Seguridad', 'Usuarios, roles, permisos, sesiones y auditoría', 'ADMIN', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `moneda_base`
--

CREATE TABLE `moneda_base` (
  `id_moneda` bigint UNSIGNED NOT NULL,
  `codigo` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nombre` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `moneda_base`
--

INSERT INTO `moneda_base` (`id_moneda`, `codigo`, `nombre`, `activo`) VALUES
(1, 'PEN', 'Soles (S/)', 1),
(2, 'USD', 'Dólares ($)', 1),
(3, 'EUR', 'Euros (€)', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `notas_enfermeria`
--

CREATE TABLE `notas_enfermeria` (
  `id_nota` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `atencion_id` bigint UNSIGNED NOT NULL,
  `empleado_id` bigint UNSIGNED NOT NULL,
  `tipo` enum('INGRESO','EVOLUCION','ADMINISTRACION','ALTA','OTRA') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'EVOLUCION',
  `nota` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `fecha` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `notificaciones`
--

CREATE TABLE `notificaciones` (
  `id_notificacion` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `usuario_id` bigint UNSIGNED DEFAULT NULL,
  `paciente_id` bigint UNSIGNED DEFAULT NULL,
  `canal` enum('SISTEMA','EMAIL','SMS','WHATSAPP') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'SISTEMA',
  `titulo` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `mensaje` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `tipo` enum('INFO','EXITO','ADVERTENCIA','ERROR') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'INFO',
  `leido` tinyint(1) NOT NULL DEFAULT '0',
  `estado_envio` enum('PENDIENTE','ENVIADO','ERROR') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'PENDIENTE',
  `fecha` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `fecha_envio` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `notificaciones`
--

INSERT INTO `notificaciones` (`id_notificacion`, `clinica_id`, `usuario_id`, `paciente_id`, `canal`, `titulo`, `mensaje`, `tipo`, `leido`, `estado_envio`, `fecha`, `fecha_envio`) VALUES
(1, 3, 2, NULL, 'SISTEMA', 'Citas pendientes', 'Tienes 6 citas pendientes por confirmar. Revisa tu agenda.', 'INFO', 0, 'PENDIENTE', '2026-08-31 17:13:21', NULL),
(2, 3, 2, NULL, 'SISTEMA', 'Resultados de laboratorio', '3 pacientes con resultados listos para revisión.', 'EXITO', 0, 'PENDIENTE', '2026-08-31 16:53:21', NULL),
(3, 3, 2, NULL, 'SISTEMA', 'Historias clínicas por completar', '2 historias clínicas pendientes de firma.', 'ADVERTENCIA', 0, 'PENDIENTE', '2026-08-31 16:23:21', NULL),
(4, 3, 2, NULL, 'SISTEMA', 'Nuevos reportes', 'El balance financiero del mes está listo.', 'INFO', 1, 'PENDIENTE', '2026-08-31 15:23:21', NULL),
(5, 3, 2, NULL, 'SISTEMA', 'Alerta de stock', 'Faltan insumos en el almacén principal.', 'ERROR', 0, 'PENDIENTE', '2026-08-31 12:23:21', NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `odontogramas`
--

CREATE TABLE `odontogramas` (
  `id_odontograma` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `paciente_id` bigint UNSIGNED NOT NULL,
  `atencion_id` bigint UNSIGNED DEFAULT NULL,
  `profesional_id` bigint UNSIGNED NOT NULL,
  `tipo` enum('INICIAL','EVOLUCION','FINAL') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'INICIAL',
  `notacion` enum('FDI') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'FDI',
  `observaciones` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `estado` enum('ACTIVO','CERRADO','ANULADO') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'ACTIVO',
  `fecha` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `odontograma_piezas`
--

CREATE TABLE `odontograma_piezas` (
  `id_odontograma_pieza` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `odontograma_id` bigint UNSIGNED NOT NULL,
  `numero_fdi` tinyint UNSIGNED NOT NULL,
  `tipo_denticion` enum('PERMANENTE','PRIMARIA') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `condicion_general_id` bigint UNSIGNED DEFAULT NULL,
  `observacion` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `odontograma_superficies`
--

CREATE TABLE `odontograma_superficies` (
  `id_odontograma_superficie` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `odontograma_pieza_id` bigint UNSIGNED NOT NULL,
  `superficie` enum('VESTIBULAR','LINGUAL_PALATINA','MESIAL','DISTAL','OCLUSAL_INCISAL','CERVICAL','GENERAL') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `condicion_id` bigint UNSIGNED NOT NULL,
  `observacion` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `odontologia_condiciones_catalogo`
--

CREATE TABLE `odontologia_condiciones_catalogo` (
  `id_condicion` bigint UNSIGNED NOT NULL,
  `codigo` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nombre` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `categoria` enum('ESTADO','PATOLOGIA','TRATAMIENTO','INDICACION','OTRO') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'ESTADO',
  `notacion` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `color_hex` char(7) CHARACTER SET ascii COLLATE ascii_general_ci DEFAULT NULL,
  `estado` tinyint(1) NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `odontologia_condiciones_catalogo`
--

INSERT INTO `odontologia_condiciones_catalogo` (`id_condicion`, `codigo`, `nombre`, `categoria`, `notacion`, `color_hex`, `estado`) VALUES
(1, 'SANO', 'Sano', 'ESTADO', 'SANO', '#2E7D32', 1),
(2, 'CARIES', 'Caries', 'PATOLOGIA', 'C', '#D32F2F', 1),
(3, 'OBTURACION', 'Obturación', 'TRATAMIENTO', 'O', '#1976D2', 1),
(4, 'CORONA', 'Corona', 'TRATAMIENTO', 'COR', '#F9A825', 1),
(5, 'ENDODONCIA', 'Endodoncia', 'TRATAMIENTO', 'END', '#7B1FA2', 1),
(6, 'IMPLANTE', 'Implante', 'TRATAMIENTO', 'IMP', '#455A64', 1),
(7, 'AUSENTE', 'Ausente', 'ESTADO', 'X', '#616161', 1),
(8, 'EXTRACCION_INDICADA', 'Extracción indicada', 'INDICACION', 'EX', '#C62828', 1),
(9, 'FRACTURA', 'Fractura', 'PATOLOGIA', 'FR', '#E64A19', 1),
(10, 'SELLANTE', 'Sellante', 'TRATAMIENTO', 'S', '#388E3C', 1),
(11, 'TEMPORAL', 'Temporal', 'ESTADO', 'T', '#5D4037', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `odontologia_consultas`
--

CREATE TABLE `odontologia_consultas` (
  `id_consulta_odontologica` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `sede_id` bigint UNSIGNED NOT NULL,
  `atencion_id` bigint UNSIGNED NOT NULL,
  `profesional_id` bigint UNSIGNED NOT NULL,
  `motivo_consulta` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `anamnesis` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `antecedentes_odontologicos` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `higiene_oral` enum('BUENA','REGULAR','MALA','NO_EVALUADA') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'NO_EVALUADA',
  `estado_encias` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `oclusion` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `examen_intraoral` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `examen_extraoral` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `diagnostico_preliminar` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `indicaciones` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `fecha_consulta` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `version` smallint UNSIGNED NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `onboarding`
--

CREATE TABLE `onboarding` (
  `id_onboarding` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `paso_actual` int UNSIGNED NOT NULL DEFAULT '1',
  `completado` tinyint(1) NOT NULL DEFAULT '0',
  `started_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `completed_at` datetime DEFAULT NULL,
  `estado` enum('PENDIENTE','EN_PROCESO','COMPLETADO') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'PENDIENTE',
  `porcentaje` tinyint UNSIGNED NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `onboarding_pasos`
--

CREATE TABLE `onboarding_pasos` (
  `id_paso` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `codigo_paso` varchar(60) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `obligatorio` tinyint(1) NOT NULL DEFAULT '0',
  `orden` smallint UNSIGNED NOT NULL DEFAULT '0',
  `completado` tinyint(1) NOT NULL DEFAULT '0',
  `completed_at` datetime DEFAULT NULL,
  `payload` json DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ordenes_compra`
--

CREATE TABLE `ordenes_compra` (
  `id_orden_compra` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `sede_id` bigint UNSIGNED NOT NULL,
  `numero` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `proveedor_id` bigint UNSIGNED NOT NULL,
  `almacen_id` bigint UNSIGNED NOT NULL,
  `fecha` date NOT NULL,
  `moneda` enum('PEN','USD') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'PEN',
  `subtotal` decimal(14,2) NOT NULL DEFAULT '0.00',
  `igv` decimal(14,2) NOT NULL DEFAULT '0.00',
  `total` decimal(14,2) NOT NULL DEFAULT '0.00',
  `estado` enum('BORRADOR','EMITIDA','PARCIAL','ATENDIDA','ANULADA') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'BORRADOR',
  `created_by` bigint UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ordenes_medicas`
--

CREATE TABLE `ordenes_medicas` (
  `id_orden` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `sede_id` bigint UNSIGNED NOT NULL,
  `atencion_id` bigint UNSIGNED NOT NULL,
  `profesional_id` bigint UNSIGNED NOT NULL,
  `tipo` enum('LABORATORIO','IMAGENES','MEDICAMENTO','PROCEDIMIENTO','INTERCONSULTA','OTRO') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `descripcion` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `prioridad` enum('NORMAL','URGENTE','EMERGENCIA') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'NORMAL',
  `estado` enum('PENDIENTE','EN_PROCESO','REALIZADA','CANCELADA') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'PENDIENTE',
  `fecha` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `orden_compra_detalle`
--

CREATE TABLE `orden_compra_detalle` (
  `id_detalle` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `orden_compra_id` bigint UNSIGNED NOT NULL,
  `producto_id` bigint UNSIGNED NOT NULL,
  `cantidad` decimal(12,2) NOT NULL,
  `precio_unitario` decimal(12,4) NOT NULL,
  `subtotal` decimal(14,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pacientes`
--

CREATE TABLE `pacientes` (
  `id_paciente` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `sede_id` bigint UNSIGNED DEFAULT NULL,
  `uuid` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `numero_afiliacion` int UNSIGNED NOT NULL,
  `historia_clinica` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `tipo_documento` enum('DNI','CE','PASAPORTE','SIN_DOCUMENTO') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'DNI',
  `numero_documento` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nombres` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `apellido_paterno` varchar(80) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `apellido_materno` varchar(80) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `fecha_nacimiento` date DEFAULT NULL,
  `sexo` enum('M','F','OTRO') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `estado_civil` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ocupacion` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `celular` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `telefono` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `correo` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `direccion` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ubigeo` varchar(6) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `grupo_sanguineo` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `factor_rh` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `contacto_emergencia` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `telefono_emergencia` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `estado` tinyint(1) NOT NULL DEFAULT '1',
  `foto` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `Departamento` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `Provincia` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `Distrito` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `pacientes`
--

INSERT INTO `pacientes` (`id_paciente`, `clinica_id`, `sede_id`, `uuid`, `numero_afiliacion`, `historia_clinica`, `tipo_documento`, `numero_documento`, `nombres`, `apellido_paterno`, `apellido_materno`, `fecha_nacimiento`, `sexo`, `estado_civil`, `ocupacion`, `celular`, `telefono`, `correo`, `direccion`, `ubigeo`, `grupo_sanguineo`, `factor_rh`, `contacto_emergencia`, `telefono_emergencia`, `estado`, `foto`, `Departamento`, `Provincia`, `Distrito`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 3, 3, '917b4ae4-e927-4133-992f-e0174477f653', 1, '43061526', 'DNI', '43061526', 'MARIANELA', 'REQUEJO', 'DIAZ', '1985-07-06', 'F', 'Soltero (a)', NULL, '955555555', '043341195', 'leydirequejo@gmail.com', 'AV. LOS AMAUTAS 1575', '140106', '1', '+', NULL, NULL, 1, 'public/uploads/pacientes/paciente_6a99ea0f6665e_1788471823.jpg', '14', '1401', '140106', '2026-09-03 15:35:15', '2026-09-04 16:04:50', NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `paciente_alergias`
--

CREATE TABLE `paciente_alergias` (
  `id_paciente_alergia` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `paciente_id` bigint UNSIGNED NOT NULL,
  `alergia_id` bigint UNSIGNED NOT NULL,
  `reaccion` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `severidad` enum('LEVE','MODERADA','GRAVE','DESCONOCIDA') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'DESCONOCIDA',
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  `fecha_registro` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `paciente_antecedentes`
--

CREATE TABLE `paciente_antecedentes` (
  `id_paciente_antecedente` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `paciente_id` bigint UNSIGNED NOT NULL,
  `antecedente_id` bigint UNSIGNED NOT NULL,
  `descripcion` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `fecha_inicio` date DEFAULT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `paciente_seguro`
--

CREATE TABLE `paciente_seguro` (
  `id_paciente_seguro` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `paciente_id` bigint UNSIGNED NOT NULL,
  `financiador_id` bigint UNSIGNED NOT NULL,
  `numero_afiliacion` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `plan` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `fecha_inicio` date DEFAULT NULL,
  `fecha_fin` date DEFAULT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `paciente_vacunas`
--

CREATE TABLE `paciente_vacunas` (
  `id_paciente_vacuna` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `paciente_id` bigint UNSIGNED NOT NULL,
  `vacuna_id` bigint UNSIGNED NOT NULL,
  `dosis_numero` tinyint UNSIGNED DEFAULT NULL,
  `fecha_aplicacion` date DEFAULT NULL,
  `lote` varchar(80) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `establecimiento` varchar(180) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `observacion` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pagos`
--

CREATE TABLE `pagos` (
  `id_pago` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `comprobante_id` bigint UNSIGNED NOT NULL,
  `metodo` enum('EFECTIVO','TARJETA','YAPE','PLIN','TRANSFERENCIA','OTRO') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `monto` decimal(12,2) NOT NULL,
  `numero_operacion` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `fecha` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pagos_saas`
--

CREATE TABLE `pagos_saas` (
  `id_pago_saas` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `suscripcion_id` bigint UNSIGNED NOT NULL,
  `referencia` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `proveedor` varchar(80) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `metodo` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `moneda` char(3) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'PEN',
  `monto` decimal(12,2) NOT NULL,
  `estado` enum('PENDING','PAID','FAILED','REFUNDED','CANCELLED') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'PENDING',
  `paid_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `partos`
--

CREATE TABLE `partos` (
  `id_parto` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `embarazo_id` bigint UNSIGNED NOT NULL,
  `atencion_id` bigint UNSIGNED DEFAULT NULL,
  `tipo_parto` enum('VAGINAL','CESAREA','INSTRUMENTADO','OTRO') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `fecha_hora` datetime NOT NULL,
  `lugar` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `complicaciones` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `profesional_id` bigint UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `patologia_estudios`
--

CREATE TABLE `patologia_estudios` (
  `id_estudio_patologia` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `codigo` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nombre` varchar(180) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `tipo` enum('BIOPSIA','CITOLOGIA','PIEZA_QUIRURGICA','INMUNOHISTOQUIMICA','OTRO') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `estado` tinyint(1) NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `patologia_muestras`
--

CREATE TABLE `patologia_muestras` (
  `id_muestra_patologia` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `orden_patologia_id` bigint UNSIGNED NOT NULL,
  `estudio_patologia_id` bigint UNSIGNED NOT NULL,
  `codigo_muestra` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `sitio_anatomico` varchar(180) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `descripcion_macroscopica` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `fecha_recepcion` datetime DEFAULT NULL,
  `estado` enum('RECIBIDA','PROCESANDO','PROCESADA','DESCARTADA') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'RECIBIDA'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `patologia_ordenes`
--

CREATE TABLE `patologia_ordenes` (
  `id_orden_patologia` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `sede_id` bigint UNSIGNED NOT NULL,
  `numero_orden` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `atencion_id` bigint UNSIGNED NOT NULL,
  `profesional_id` bigint UNSIGNED NOT NULL,
  `fecha_orden` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `diagnostico_clinico` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `estado` enum('SOLICITADA','MUESTRA_RECIBIDA','PROCESANDO','INFORMADA','CANCELADA') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'SOLICITADA'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `patologia_resultados`
--

CREATE TABLE `patologia_resultados` (
  `id_resultado_patologia` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `muestra_patologia_id` bigint UNSIGNED NOT NULL,
  `descripcion_microscopica` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `diagnostico_anatomopatologico` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `conclusion` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `observaciones` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `informado_por` bigint UNSIGNED DEFAULT NULL,
  `fecha_informe` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `periodontogramas`
--

CREATE TABLE `periodontogramas` (
  `id_periodontograma` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `paciente_id` bigint UNSIGNED NOT NULL,
  `atencion_id` bigint UNSIGNED DEFAULT NULL,
  `profesional_id` bigint UNSIGNED NOT NULL,
  `indice_placa` decimal(5,2) DEFAULT NULL,
  `indice_sangrado` decimal(5,2) DEFAULT NULL,
  `observaciones` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `fecha` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `periodontograma_mediciones`
--

CREATE TABLE `periodontograma_mediciones` (
  `id_medicion` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `periodontograma_id` bigint UNSIGNED NOT NULL,
  `numero_fdi` tinyint UNSIGNED NOT NULL,
  `sitio` enum('MV','V','DV','ML_P','L_P','DL_P') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `profundidad_sondaje_mm` tinyint UNSIGNED DEFAULT NULL,
  `margen_gingival_mm` smallint DEFAULT NULL,
  `nivel_insercion_mm` smallint DEFAULT NULL,
  `sangrado` tinyint(1) NOT NULL DEFAULT '0',
  `placa` tinyint(1) NOT NULL DEFAULT '0',
  `supuracion` tinyint(1) NOT NULL DEFAULT '0',
  `movilidad` tinyint UNSIGNED DEFAULT NULL,
  `furcacion` tinyint UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `permisos`
--

CREATE TABLE `permisos` (
  `id_permiso` bigint UNSIGNED NOT NULL,
  `codigo` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `modulo` varchar(80) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nombre` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `descripcion` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `estado` tinyint(1) NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `permisos`
--

INSERT INTO `permisos` (`id_permiso`, `codigo`, `modulo`, `nombre`, `descripcion`, `estado`) VALUES
(1, 'pacientes.ver', 'PACIENTES', 'Ver pacientes', NULL, 1),
(2, 'pacientes.crear', 'PACIENTES', 'Crear pacientes', NULL, 1),
(3, 'pacientes.editar', 'PACIENTES', 'Editar pacientes', NULL, 1),
(4, 'citas.ver', 'CITAS', 'Ver citas', NULL, 1),
(5, 'citas.crear', 'CITAS', 'Crear citas', NULL, 1),
(6, 'citas.reprogramar', 'CITAS', 'Reprogramar citas', NULL, 1),
(7, 'citas.cancelar', 'CITAS', 'Cancelar citas', NULL, 1),
(8, 'historia.ver', 'HCE', 'Ver historia clínica', NULL, 1),
(9, 'historia.crear', 'HCE', 'Registrar historia clínica', NULL, 1),
(10, 'laboratorio.ver', 'LABORATORIO', 'Ver laboratorio', NULL, 1),
(11, 'laboratorio.validar', 'LABORATORIO', 'Validar resultados', NULL, 1),
(12, 'farmacia.ver', 'FARMACIA', 'Ver farmacia', NULL, 1),
(13, 'farmacia.dispensar', 'FARMACIA', 'Dispensar medicamentos', NULL, 1),
(14, 'inventario.ver', 'INVENTARIO', 'Ver inventario', NULL, 1),
(15, 'inventario.movimientos', 'INVENTARIO', 'Registrar movimientos', NULL, 1),
(16, 'caja.cobrar', 'CAJA', 'Realizar cobros', NULL, 1),
(17, 'facturacion.emitir', 'FACTURACION', 'Emitir comprobantes', NULL, 1),
(18, 'usuarios.crear', 'USUARIOS', 'Crear usuarios', NULL, 1),
(19, 'usuarios.editar', 'USUARIOS', 'Editar usuarios', NULL, 1),
(20, 'auditoria.ver', 'AUDITORIA', 'Ver auditoría', NULL, 1),
(21, 'profesionales.ver', 'PROFESIONALES', 'Ver profesionales de salud', NULL, 1),
(22, 'profesionales.crear', 'PROFESIONALES', 'Crear profesionales de salud', NULL, 1),
(23, 'profesionales.editar', 'PROFESIONALES', 'Editar profesionales de salud', NULL, 1),
(24, 'odontologia.ver', 'ODONTOLOGIA', 'Ver atención odontológica', NULL, 1),
(25, 'odontologia.atender', 'ODONTOLOGIA', 'Registrar atención odontológica', NULL, 1),
(26, 'odontologia.odontograma.editar', 'ODONTOLOGIA', 'Editar odontograma', NULL, 1),
(27, 'odontologia.periodontograma.editar', 'ODONTOLOGIA', 'Editar periodontograma', NULL, 1),
(28, 'odontologia.plan_tratamiento', 'ODONTOLOGIA', 'Gestionar plan de tratamiento dental', NULL, 1),
(29, 'psicologia.ver', 'PSICOLOGIA', 'Ver historia psicológica', NULL, 1),
(30, 'psicologia.atender', 'PSICOLOGIA', 'Registrar atención psicológica', NULL, 1),
(31, 'psicologia.evaluaciones', 'PSICOLOGIA', 'Registrar evaluaciones psicológicas', NULL, 1),
(32, 'psicologia.plan_intervencion', 'PSICOLOGIA', 'Gestionar plan de intervención psicológica', NULL, 1),
(33, 'psicologia.sesiones', 'PSICOLOGIA', 'Registrar sesiones psicológicas', NULL, 1),
(34, 'psiquiatria.ver', 'PSIQUIATRIA', 'Ver historia psiquiátrica', NULL, 1),
(35, 'psiquiatria.atender', 'PSIQUIATRIA', 'Registrar atención psiquiátrica', NULL, 1),
(36, 'psiquiatria.examen_mental', 'PSIQUIATRIA', 'Registrar examen mental psiquiátrico', NULL, 1),
(37, 'psiquiatria.prescribir', 'PSIQUIATRIA', 'Registrar tratamiento farmacológico psiquiátrico', NULL, 1),
(38, 'enfermeria.ver', 'ENFERMERIA', 'Ver módulo de enfermería', NULL, 1),
(39, 'enfermeria.notas.crear', 'ENFERMERIA', 'Crear notas de enfermería', NULL, 1),
(40, 'compras.ver', 'COMPRAS', 'Ver compras', NULL, 1),
(41, 'compras.crear', 'COMPRAS', 'Crear compras', NULL, 1),
(42, 'compras.aprobar', 'COMPRAS', 'Aprobar órdenes de compra', NULL, 1),
(43, 'seguros.ver', 'SEGUROS', 'Ver seguros y financiadores', NULL, 1),
(44, 'referencias.ver', 'REFERENCIAS', 'Ver referencias', NULL, 1),
(45, 'referencias.crear', 'REFERENCIAS', 'Crear referencias', NULL, 1),
(46, 'documentos_clinicos.ver', 'DOCUMENTOS_CLINICOS', 'Ver documentos clínicos', NULL, 1),
(47, 'rrhh.ver', 'RRHH', 'Ver recursos humanos', NULL, 1),
(48, 'notificaciones.ver', 'NOTIFICACIONES', 'Ver notificaciones', NULL, 1),
(49, 'configuracion.ver', 'ADMINISTRACION', 'Ver configuración clínica', NULL, 1),
(50, 'configuracion.editar', 'ADMINISTRACION', 'Editar configuración clínica', NULL, 1),
(51, 'roles.ver', 'USUARIOS_SEGURIDAD', 'Ver roles', NULL, 1),
(52, 'roles.crear', 'USUARIOS_SEGURIDAD', 'Crear roles', NULL, 1),
(53, 'roles.editar', 'USUARIOS_SEGURIDAD', 'Editar roles', NULL, 1),
(54, 'permisos.asignar', 'USUARIOS_SEGURIDAD', 'Asignar permisos', NULL, 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `planes`
--

CREATE TABLE `planes` (
  `id_plan` bigint UNSIGNED NOT NULL,
  `codigo` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nombre` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `tipo` enum('TRIAL','COMERCIAL') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'COMERCIAL',
  `visible_publicamente` tinyint(1) NOT NULL DEFAULT '1',
  `descripcion` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `precio_mensual` decimal(12,2) NOT NULL DEFAULT '0.00',
  `precio_anual` decimal(12,2) NOT NULL DEFAULT '0.00',
  `max_sedes` int UNSIGNED DEFAULT NULL,
  `max_usuarios` int UNSIGNED DEFAULT NULL,
  `max_profesionales` int UNSIGNED DEFAULT NULL,
  `max_pacientes` bigint UNSIGNED DEFAULT NULL,
  `almacenamiento_gb` decimal(10,2) DEFAULT NULL,
  `permite_api` tinyint(1) NOT NULL DEFAULT '0',
  `permite_integraciones` tinyint(1) NOT NULL DEFAULT '0',
  `estado` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `planes`
--

INSERT INTO `planes` (`id_plan`, `codigo`, `nombre`, `tipo`, `visible_publicamente`, `descripcion`, `precio_mensual`, `precio_anual`, `max_sedes`, `max_usuarios`, `max_profesionales`, `max_pacientes`, `almacenamiento_gb`, `permite_api`, `permite_integraciones`, `estado`, `created_at`, `updated_at`) VALUES
(1, 'BASICO', 'Básico', 'COMERCIAL', 1, 'Plan inicial para consultorios y clínicas pequeñas', 99.00, 990.00, 1, 5, 3, 3000, 5.00, 0, 0, 1, '2026-08-17 11:25:09', '2026-08-17 11:25:09'),
(2, 'PRO', 'Profesional', 'COMERCIAL', 1, 'Plan para clínicas en crecimiento', 249.00, 2490.00, 3, 20, 15, 20000, 30.00, 0, 1, 1, '2026-08-17 11:25:09', '2026-08-17 11:25:09'),
(3, 'ENTERPRISE', 'Enterprise', 'COMERCIAL', 1, 'Plan para clínicas y redes de mayor complejidad', 599.00, 5990.00, NULL, NULL, NULL, NULL, 200.00, 1, 1, 1, '2026-08-17 11:25:09', '2026-08-17 11:25:09'),
(4, 'TRIAL', 'Periodo de Prueba', 'TRIAL', 0, 'Periodo de prueba de CLINEXA', 0.00, 0.00, NULL, NULL, NULL, NULL, NULL, 0, 0, 1, '2026-08-19 12:39:09', '2026-08-19 12:39:09');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `planes_tratamiento_dental`
--

CREATE TABLE `planes_tratamiento_dental` (
  `id_plan_dental` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `paciente_id` bigint UNSIGNED NOT NULL,
  `atencion_id` bigint UNSIGNED DEFAULT NULL,
  `profesional_id` bigint UNSIGNED NOT NULL,
  `codigo` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `descripcion` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `subtotal` decimal(14,2) NOT NULL DEFAULT '0.00',
  `descuento` decimal(14,2) NOT NULL DEFAULT '0.00',
  `total` decimal(14,2) NOT NULL DEFAULT '0.00',
  `estado` enum('BORRADOR','PROPUESTO','ACEPTADO','EN_PROCESO','FINALIZADO','CANCELADO') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'BORRADOR',
  `aceptado_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `plan_modulos`
--

CREATE TABLE `plan_modulos` (
  `id_plan` bigint UNSIGNED NOT NULL,
  `id_modulo` bigint UNSIGNED NOT NULL,
  `habilitado` tinyint(1) NOT NULL DEFAULT '1',
  `limite_json` json DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `plan_modulos`
--

INSERT INTO `plan_modulos` (`id_plan`, `id_modulo`, `habilitado`, `limite_json`) VALUES
(1, 1, 1, NULL),
(1, 2, 1, NULL),
(1, 3, 1, NULL),
(1, 15, 1, NULL),
(1, 16, 1, NULL),
(1, 20, 1, NULL),
(1, 23, 1, NULL),
(1, 24, 1, NULL),
(1, 25, 1, NULL),
(1, 26, 1, NULL),
(1, 33, 1, NULL),
(1, 34, 1, NULL),
(1, 35, 1, NULL),
(2, 1, 1, NULL),
(2, 2, 1, NULL),
(2, 3, 1, NULL),
(2, 4, 1, NULL),
(2, 5, 1, NULL),
(2, 6, 1, NULL),
(2, 7, 1, NULL),
(2, 15, 1, NULL),
(2, 16, 1, NULL),
(2, 18, 1, NULL),
(2, 20, 1, NULL),
(2, 22, 1, NULL),
(2, 23, 1, NULL),
(2, 24, 1, NULL),
(2, 25, 1, NULL),
(2, 26, 1, NULL),
(2, 27, 1, NULL),
(2, 28, 1, NULL),
(2, 29, 1, NULL),
(2, 30, 1, NULL),
(2, 31, 1, NULL),
(2, 32, 1, NULL),
(2, 33, 1, NULL),
(2, 34, 1, NULL),
(2, 35, 1, NULL),
(3, 1, 1, NULL),
(3, 2, 1, NULL),
(3, 3, 1, NULL),
(3, 4, 1, NULL),
(3, 5, 1, NULL),
(3, 6, 1, NULL),
(3, 7, 1, NULL),
(3, 8, 1, NULL),
(3, 9, 1, NULL),
(3, 10, 1, NULL),
(3, 11, 1, NULL),
(3, 12, 1, NULL),
(3, 13, 1, NULL),
(3, 14, 1, NULL),
(3, 15, 1, NULL),
(3, 16, 1, NULL),
(3, 17, 1, NULL),
(3, 18, 1, NULL),
(3, 19, 1, NULL),
(3, 20, 1, NULL),
(3, 21, 1, NULL),
(3, 22, 1, NULL),
(3, 23, 1, NULL),
(3, 24, 1, NULL),
(3, 25, 1, NULL),
(3, 26, 1, NULL),
(3, 27, 1, NULL),
(3, 28, 1, NULL),
(3, 29, 1, NULL),
(3, 30, 1, NULL),
(3, 31, 1, NULL),
(3, 32, 1, NULL),
(3, 33, 1, NULL),
(3, 34, 1, NULL),
(3, 35, 1, NULL),
(4, 1, 1, NULL),
(4, 2, 1, NULL),
(4, 3, 1, NULL),
(4, 4, 1, NULL),
(4, 5, 1, NULL),
(4, 6, 1, NULL),
(4, 7, 1, NULL),
(4, 8, 1, NULL),
(4, 9, 1, NULL),
(4, 10, 1, NULL),
(4, 11, 1, NULL),
(4, 12, 1, NULL),
(4, 13, 1, NULL),
(4, 14, 1, NULL),
(4, 15, 1, NULL),
(4, 16, 1, NULL),
(4, 17, 1, NULL),
(4, 18, 1, NULL),
(4, 19, 1, NULL),
(4, 20, 1, NULL),
(4, 21, 1, NULL),
(4, 22, 1, NULL),
(4, 23, 1, NULL),
(4, 24, 1, NULL),
(4, 25, 1, NULL),
(4, 26, 1, NULL),
(4, 27, 1, NULL),
(4, 28, 1, NULL),
(4, 29, 1, NULL),
(4, 30, 1, NULL),
(4, 31, 1, NULL),
(4, 32, 1, NULL),
(4, 33, 1, NULL),
(4, 34, 1, NULL),
(4, 35, 1, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `plan_tratamiento_dental_detalle`
--

CREATE TABLE `plan_tratamiento_dental_detalle` (
  `id_detalle_plan_dental` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `plan_dental_id` bigint UNSIGNED NOT NULL,
  `numero_fdi` tinyint UNSIGNED DEFAULT NULL,
  `procedimiento_id` bigint UNSIGNED DEFAULT NULL,
  `descripcion` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `cantidad` decimal(10,2) NOT NULL DEFAULT '1.00',
  `precio_unitario` decimal(12,2) NOT NULL DEFAULT '0.00',
  `descuento` decimal(12,2) NOT NULL DEFAULT '0.00',
  `subtotal` decimal(14,2) NOT NULL DEFAULT '0.00',
  `estado` enum('PENDIENTE','EN_PROCESO','REALIZADO','CANCELADO') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'PENDIENTE'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `prescripciones_dieta`
--

CREATE TABLE `prescripciones_dieta` (
  `id_prescripcion` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `atencion_id` bigint UNSIGNED NOT NULL,
  `dieta_id` bigint UNSIGNED NOT NULL,
  `fecha_inicio` date NOT NULL,
  `fecha_fin` date DEFAULT NULL,
  `textura` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `restricciones` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `observaciones` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `estado` enum('ACTIVA','FINALIZADA','CANCELADA') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'ACTIVA'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `procedimientos`
--

CREATE TABLE `procedimientos` (
  `id_procedimiento` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `codigo` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nombre` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `descripcion` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `estado` tinyint(1) NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `productos`
--

CREATE TABLE `productos` (
  `id_producto` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `categoria_id` bigint UNSIGNED DEFAULT NULL,
  `unidad_id` bigint UNSIGNED DEFAULT NULL,
  `codigo` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nombre` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nombre_generico` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `concentracion` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `forma_farmaceutica` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `presentacion` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `registro_sanitario` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `es_pnume` tinyint(1) NOT NULL DEFAULT '0',
  `requiere_receta` tinyint(1) NOT NULL DEFAULT '1',
  `stock_minimo` decimal(12,2) NOT NULL DEFAULT '0.00',
  `estado` tinyint(1) NOT NULL DEFAULT '1',
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `producto_lotes`
--

CREATE TABLE `producto_lotes` (
  `id_lote` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `producto_id` bigint UNSIGNED NOT NULL,
  `almacen_id` bigint UNSIGNED NOT NULL,
  `numero_lote` varchar(80) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `fecha_vencimiento` date DEFAULT NULL,
  `stock` decimal(12,2) NOT NULL DEFAULT '0.00',
  `precio_compra` decimal(12,4) NOT NULL DEFAULT '0.0000',
  `estado` enum('ACTIVO','AGOTADO','VENCIDO','BLOQUEADO') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'ACTIVO'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `profesionales_salud`
--

CREATE TABLE `profesionales_salud` (
  `id_profesional` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `empleado_id` bigint UNSIGNED NOT NULL,
  `tipo_profesional` enum('MEDICO','ODONTOLOGO','PSICOLOGO','PSIQUIATRA','OBSTETRA','NUTRICIONISTA','ENFERMERO','OTRO') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'MEDICO',
  `colegio_profesional` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `numero_colegiatura` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `rne` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `registro_especialidad` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `firma_digital_path` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `estado` tinyint(1) NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `profesional_especialidad`
--

CREATE TABLE `profesional_especialidad` (
  `clinica_id` bigint UNSIGNED NOT NULL,
  `profesional_id` bigint UNSIGNED NOT NULL,
  `especialidad_id` bigint UNSIGNED NOT NULL,
  `principal` tinyint(1) NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `programacion_enfermeria`
--

CREATE TABLE `programacion_enfermeria` (
  `id_programacion_enfermeria` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `sede_id` bigint UNSIGNED NOT NULL,
  `empleado_id` bigint UNSIGNED NOT NULL,
  `servicio_id` bigint UNSIGNED NOT NULL,
  `turno_personal_id` bigint UNSIGNED NOT NULL,
  `fecha` date NOT NULL,
  `estado` enum('PROGRAMADO','ASISTIO','FALTA','PERMISO','CAMBIO_TURNO') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'PROGRAMADO',
  `observacion` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `programacion_medica`
--

CREATE TABLE `programacion_medica` (
  `id_programacion` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `sede_id` bigint UNSIGNED NOT NULL,
  `profesional_id` bigint UNSIGNED NOT NULL,
  `especialidad_id` bigint UNSIGNED NOT NULL,
  `servicio_id` bigint UNSIGNED NOT NULL,
  `consultorio_id` bigint UNSIGNED DEFAULT NULL,
  `turno_id` bigint UNSIGNED DEFAULT NULL,
  `fecha` date NOT NULL,
  `hora_inicio` time NOT NULL,
  `hora_fin` time NOT NULL,
  `duracion_cita` smallint UNSIGNED NOT NULL DEFAULT '15',
  `cantidad_cupos` smallint UNSIGNED NOT NULL DEFAULT '0',
  `cupos_adicionales` smallint UNSIGNED NOT NULL DEFAULT '0',
  `estado` enum('PROGRAMADO','SUSPENDIDO','FINALIZADO','CANCELADO') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'PROGRAMADO',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `programacion_medica`
--

INSERT INTO `programacion_medica` (`id_programacion`, `clinica_id`, `sede_id`, `profesional_id`, `especialidad_id`, `servicio_id`, `consultorio_id`, `turno_id`, `fecha`, `hora_inicio`, `hora_fin`, `duracion_cita`, `cantidad_cupos`, `cupos_adicionales`, `estado`, `created_at`) VALUES
(1, 1, 1, 1, 1, 1, 1, NULL, '2026-08-31', '08:00:00', '14:00:00', 15, 0, 0, 'PROGRAMADO', '2026-08-31 16:48:40'),
(2, 1, 1, 1, 1, 1, 2, NULL, '2026-08-31', '08:00:00', '14:00:00', 15, 0, 0, 'PROGRAMADO', '2026-08-31 16:48:40'),
(3, 1, 1, 1, 1, 1, 3, NULL, '2026-08-31', '08:00:00', '14:00:00', 15, 0, 0, 'PROGRAMADO', '2026-08-31 16:48:40'),
(4, 1, 1, 1, 1, 1, 4, NULL, '2026-08-31', '08:00:00', '14:00:00', 15, 0, 0, 'PROGRAMADO', '2026-08-31 16:48:40'),
(5, 1, 1, 1, 1, 1, 5, NULL, '2026-08-31', '08:00:00', '14:00:00', 15, 0, 0, 'PROGRAMADO', '2026-08-31 16:48:40'),
(6, 1, 1, 1, 1, 1, 6, NULL, '2026-08-31', '08:00:00', '14:00:00', 15, 0, 0, 'PROGRAMADO', '2026-08-31 16:48:40'),
(7, 1, 1, 1, 1, 1, 7, NULL, '2026-08-31', '08:00:00', '14:00:00', 15, 0, 0, 'PROGRAMADO', '2026-08-31 16:48:40'),
(8, 1, 1, 1, 1, 1, 1, NULL, '2026-08-30', '08:00:00', '14:00:00', 15, 0, 0, 'PROGRAMADO', '2026-08-31 16:48:40'),
(9, 1, 1, 1, 1, 1, 2, NULL, '2026-08-30', '08:00:00', '14:00:00', 15, 0, 0, 'PROGRAMADO', '2026-08-31 16:48:40'),
(10, 1, 1, 1, 1, 1, 3, NULL, '2026-08-30', '08:00:00', '14:00:00', 15, 0, 0, 'PROGRAMADO', '2026-08-31 16:48:40'),
(11, 1, 1, 1, 1, 1, 4, NULL, '2026-08-30', '08:00:00', '14:00:00', 15, 0, 0, 'PROGRAMADO', '2026-08-31 16:48:40'),
(12, 1, 1, 1, 1, 1, 5, NULL, '2026-08-30', '08:00:00', '14:00:00', 15, 0, 0, 'PROGRAMADO', '2026-08-31 16:48:40'),
(13, 1, 1, 1, 1, 1, 6, NULL, '2026-08-30', '08:00:00', '14:00:00', 15, 0, 0, 'PROGRAMADO', '2026-08-31 16:48:40'),
(14, 1, 1, 1, 1, 1, 7, NULL, '2026-08-30', '08:00:00', '14:00:00', 15, 0, 0, 'PROGRAMADO', '2026-08-31 16:48:40'),
(15, 1, 1, 1, 1, 1, 1, NULL, '2026-08-28', '08:00:00', '14:00:00', 15, 0, 0, 'PROGRAMADO', '2026-08-31 16:48:40'),
(16, 1, 1, 1, 1, 1, 2, NULL, '2026-08-28', '08:00:00', '14:00:00', 15, 0, 0, 'PROGRAMADO', '2026-08-31 16:48:40'),
(17, 1, 1, 1, 1, 1, 3, NULL, '2026-08-28', '08:00:00', '14:00:00', 15, 0, 0, 'PROGRAMADO', '2026-08-31 16:48:40'),
(18, 1, 1, 1, 1, 1, 4, NULL, '2026-08-28', '08:00:00', '14:00:00', 15, 0, 0, 'PROGRAMADO', '2026-08-31 16:48:40'),
(19, 1, 1, 1, 1, 1, 5, NULL, '2026-08-28', '08:00:00', '14:00:00', 15, 0, 0, 'PROGRAMADO', '2026-08-31 16:48:40'),
(20, 1, 1, 1, 1, 1, 6, NULL, '2026-08-28', '08:00:00', '14:00:00', 15, 0, 0, 'PROGRAMADO', '2026-08-31 16:48:40'),
(21, 1, 1, 1, 1, 1, 7, NULL, '2026-08-28', '08:00:00', '14:00:00', 15, 0, 0, 'PROGRAMADO', '2026-08-31 16:48:40');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `proveedores`
--

CREATE TABLE `proveedores` (
  `id_proveedor` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `ruc` varchar(11) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `razon_social` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nombre_comercial` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `direccion` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `telefono` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `correo` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `estado` tinyint(1) NOT NULL DEFAULT '1',
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `provincias`
--

CREATE TABLE `provincias` (
  `id` char(4) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nombre` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `departamento_id` char(2) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `provincias`
--

INSERT INTO `provincias` (`id`, `nombre`, `departamento_id`) VALUES
('0101', 'CHACHAPOYAS', '01'),
('0102', 'BAGUA', '01'),
('0103', 'BONGARA', '01'),
('0104', 'CONDORCANQUI', '01'),
('0105', 'LUYA', '01'),
('0106', 'RODRIGUEZ DE MENDOZA', '01'),
('0107', 'UTCUBAMBA', '01'),
('0201', 'HUARAZ', '02'),
('0202', 'AIJA', '02'),
('0203', 'ANTONIO RAYMONDI', '02'),
('0204', 'ASUNCION', '02'),
('0205', 'BOLOGNESI', '02'),
('0206', 'CARHUAZ', '02'),
('0207', 'CARLOS FERMIN FITZCARRALD', '02'),
('0208', 'CASMA', '02'),
('0209', 'CORONGO', '02'),
('0210', 'HUARI', '02'),
('0211', 'HUARMEY', '02'),
('0212', 'HUAYLAS', '02'),
('0213', 'MARISCAL LUZURIAGA', '02'),
('0214', 'OCROS', '02'),
('0215', 'PALLASCA', '02'),
('0216', 'POMABAMBA', '02'),
('0217', 'RECUAY', '02'),
('0218', 'SANTA', '02'),
('0219', 'SIHUAS', '02'),
('0220', 'YUNGAY', '02'),
('0301', 'ABANCAY', '03'),
('0302', 'ANDAHUAYLAS', '03'),
('0303', 'ANTABAMBA', '03'),
('0304', 'AYMARAES', '03'),
('0305', 'COTABAMBAS', '03'),
('0306', 'CHINCHEROS', '03'),
('0307', 'GRAU', '03'),
('0401', 'AREQUIPA', '04'),
('0402', 'CAMANA', '04'),
('0403', 'CARAVELI', '04'),
('0404', 'CASTILLA', '04'),
('0405', 'CAYLLOMA', '04'),
('0406', 'CONDESUYOS', '04'),
('0407', 'ISLAY', '04'),
('0408', 'LA UNION', '04'),
('0501', 'HUAMANGA', '05'),
('0502', 'CANGALLO', '05'),
('0503', 'HUANCA SANCOS', '05'),
('0504', 'HUANTA', '05'),
('0505', 'LA MAR', '05'),
('0506', 'LUCANAS', '05'),
('0507', 'PARINACOCHAS', '05'),
('0508', 'PAUCAR DEL SARA SARA', '05'),
('0509', 'SUCRE', '05'),
('0510', 'VICTOR FAJARDO', '05'),
('0511', 'VILCAS HUAMAN', '05'),
('0601', 'CAJAMARCA', '06'),
('0602', 'CAJABAMBA', '06'),
('0603', 'CELENDIN', '06'),
('0604', 'CHOTA', '06'),
('0605', 'CONTUMAZA', '06'),
('0606', 'CUTERVO', '06'),
('0607', 'HUALGAYOC', '06'),
('0608', 'JAEN', '06'),
('0609', 'SAN IGNACIO', '06'),
('0610', 'SAN MARCOS', '06'),
('0611', 'SAN MIGUEL', '06'),
('0612', 'SAN PABLO', '06'),
('0613', 'SANTA CRUZ', '06'),
('0701', 'CALLAO', '07'),
('0801', 'CUSCO', '08'),
('0802', 'ACOMAYO', '08'),
('0803', 'ANTA', '08'),
('0804', 'CALCA', '08'),
('0805', 'CANAS', '08'),
('0806', 'CANCHIS', '08'),
('0807', 'CHUMBIVILCAS', '08'),
('0808', 'ESPINAR', '08'),
('0809', 'LA CONVENCION', '08'),
('0810', 'PARURO', '08'),
('0811', 'PAUCARTAMBO', '08'),
('0812', 'QUISPICANCHI', '08'),
('0813', 'URUBAMBA', '08'),
('0901', 'HUANCAVELICA', '09'),
('0902', 'ACOBAMBA', '09'),
('0903', 'ANGARAES', '09'),
('0904', 'CASTROVIRREYNA', '09'),
('0905', 'CHURCAMPA', '09'),
('0906', 'HUAYTARA', '09'),
('0907', 'TAYACAJA', '09'),
('1001', 'HUANUCO', '10'),
('1002', 'AMBO', '10'),
('1003', 'DOS DE MAYO', '10'),
('1004', 'HUACAYBAMBA', '10'),
('1005', 'HUAMALIES', '10'),
('1006', 'LEONCIO PRADO', '10'),
('1007', 'MARAÑON', '10'),
('1008', 'PACHITEA', '10'),
('1009', 'PUERTO INCA', '10'),
('1010', 'LAURICOCHA', '10'),
('1011', 'YAROWILCA', '10'),
('1101', 'ICA', '11'),
('1102', 'CHINCHA', '11'),
('1103', 'NASCA', '11'),
('1104', 'PALPA', '11'),
('1105', 'PISCO', '11'),
('1201', 'HUANCAYO', '12'),
('1202', 'CONCEPCION', '12'),
('1203', 'CHANCHAMAYO', '12'),
('1204', 'JAUJA', '12'),
('1205', 'JUNIN', '12'),
('1206', 'SATIPO', '12'),
('1207', 'TARMA', '12'),
('1208', 'YAULI', '12'),
('1209', 'CHUPACA', '12'),
('1301', 'TRUJILLO', '13'),
('1302', 'ASCOPE', '13'),
('1303', 'BOLIVAR', '13'),
('1304', 'CHEPEN', '13'),
('1305', 'JULCAN', '13'),
('1306', 'OTUZCO', '13'),
('1307', 'PACASMAYO', '13'),
('1308', 'PATAZ', '13'),
('1309', 'SANCHEZ CARRION', '13'),
('1310', 'SANTIAGO DE CHUCO', '13'),
('1311', 'GRAN CHIMU', '13'),
('1312', 'VIRU', '13'),
('1401', 'CHICLAYO', '14'),
('1402', 'FERREÑAFE', '14'),
('1403', 'LAMBAYEQUE', '14'),
('1501', 'LIMA', '15'),
('1502', 'BARRANCA', '15'),
('1503', 'CAJATAMBO', '15'),
('1504', 'CANTA', '15'),
('1505', 'CAÑETE', '15'),
('1506', 'HUARAL', '15'),
('1507', 'HUAROCHIRI', '15'),
('1508', 'HUAURA', '15'),
('1509', 'OYON', '15'),
('1510', 'YAUYOS', '15'),
('1601', 'MAYNAS', '16'),
('1602', 'ALTO AMAZONAS', '16'),
('1603', 'LORETO', '16'),
('1604', 'MARISCAL RAMON CASTILLA', '16'),
('1605', 'REQUENA', '16'),
('1606', 'UCAYALI', '16'),
('1607', 'DATEM DEL MARAÑON', '16'),
('1608', 'PUTUMAYO', '16'),
('1701', 'TAMBOPATA', '17'),
('1702', 'MANU', '17'),
('1703', 'TAHUAMANU', '17'),
('1801', 'MARISCAL NIETO', '18'),
('1802', 'GENERAL SANCHEZ CERRO', '18'),
('1803', 'ILO', '18'),
('1901', 'PASCO', '19'),
('1902', 'DANIEL ALCIDES CARRION', '19'),
('1903', 'OXAPAMPA', '19'),
('2001', 'PIURA', '20'),
('2002', 'AYABACA', '20'),
('2003', 'HUANCABAMBA', '20'),
('2004', 'MORROPON', '20'),
('2005', 'PAITA', '20'),
('2006', 'SULLANA', '20'),
('2007', 'TALARA', '20'),
('2008', 'SECHURA', '20'),
('2101', 'PUNO', '21'),
('2102', 'AZANGARO', '21'),
('2103', 'CARABAYA', '21'),
('2104', 'CHUCUITO', '21'),
('2105', 'EL COLLAO', '21'),
('2106', 'HUANCANE', '21'),
('2107', 'LAMPA', '21'),
('2108', 'MELGAR', '21'),
('2109', 'MOHO', '21'),
('2110', 'SAN ANTONIO DE PUTINA', '21'),
('2111', 'SAN ROMAN', '21'),
('2112', 'SANDIA', '21'),
('2113', 'YUNGUYO', '21'),
('2201', 'MOYOBAMBA', '22'),
('2202', 'BELLAVISTA', '22'),
('2203', 'EL DORADO', '22'),
('2204', 'HUALLAGA', '22'),
('2205', 'LAMAS', '22'),
('2206', 'MARISCAL CACERES', '22'),
('2207', 'PICOTA', '22'),
('2208', 'RIOJA', '22'),
('2209', 'SAN MARTIN', '22'),
('2210', 'TOCACHE', '22'),
('2301', 'TACNA', '23'),
('2302', 'CANDARAVE', '23'),
('2303', 'JORGE BASADRE', '23'),
('2304', 'TARATA', '23'),
('2401', 'TUMBES', '24'),
('2402', 'CONTRALMIRANTE VILLAR', '24'),
('2403', 'ZARUMILLA', '24'),
('2501', 'CORONEL PORTILLO', '25'),
('2502', 'ATALAYA', '25'),
('2503', 'PADRE ABAD', '25'),
('2504', 'PURUS', '25');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `psicologia_consultas`
--

CREATE TABLE `psicologia_consultas` (
  `id_consulta_psicologia` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `sede_id` bigint UNSIGNED NOT NULL,
  `atencion_id` bigint UNSIGNED NOT NULL,
  `profesional_id` bigint UNSIGNED NOT NULL,
  `motivo_consulta` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `problema_actual` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `anamnesis` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `antecedentes_personales` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `antecedentes_familiares` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `dinamica_familiar` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `area_academica_laboral` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `observacion_conducta` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `impresion_diagnostica` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `recomendaciones` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `fecha_consulta` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `version` smallint UNSIGNED NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `psicologia_planes_intervencion`
--

CREATE TABLE `psicologia_planes_intervencion` (
  `id_plan_intervencion` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `paciente_id` bigint UNSIGNED NOT NULL,
  `atencion_origen_id` bigint UNSIGNED NOT NULL,
  `profesional_id` bigint UNSIGNED NOT NULL,
  `objetivo_general` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `objetivos_especificos` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `enfoque_intervencion` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `modalidad` enum('INDIVIDUAL','PAREJA','FAMILIAR','GRUPAL','OTRA') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'INDIVIDUAL',
  `frecuencia` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sesiones_estimadas` smallint UNSIGNED DEFAULT NULL,
  `estado` enum('ACTIVO','PAUSADO','FINALIZADO','CANCELADO') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'ACTIVO',
  `fecha_inicio` date DEFAULT NULL,
  `fecha_fin` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `psicologia_sesiones`
--

CREATE TABLE `psicologia_sesiones` (
  `id_sesion_psicologia` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `plan_intervencion_id` bigint UNSIGNED NOT NULL,
  `atencion_id` bigint UNSIGNED NOT NULL,
  `profesional_id` bigint UNSIGNED NOT NULL,
  `numero_sesion` smallint UNSIGNED NOT NULL,
  `objetivo_sesion` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `tecnicas_aplicadas` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `desarrollo_sesion` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `respuesta_paciente` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `tareas_acuerdos` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `evolucion` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `proxima_sesion` datetime DEFAULT NULL,
  `fecha` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `psiquiatria_consultas`
--

CREATE TABLE `psiquiatria_consultas` (
  `id_consulta_psiquiatria` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `sede_id` bigint UNSIGNED NOT NULL,
  `atencion_id` bigint UNSIGNED NOT NULL,
  `profesional_id` bigint UNSIGNED NOT NULL,
  `motivo_consulta` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `historia_enfermedad_actual` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `antecedentes_psiquiatricos` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `antecedentes_medicos` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `antecedentes_familiares` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `consumo_sustancias` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `tratamientos_previos` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `adherencia_tratamiento` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `impresion_clinica` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `plan_terapeutico` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `indicaciones` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `fecha_consulta` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `version` smallint UNSIGNED NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `quirofanos`
--

CREATE TABLE `quirofanos` (
  `id_quirofano` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `sede_id` bigint UNSIGNED NOT NULL,
  `codigo` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nombre` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `piso` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ubicacion` varchar(180) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `estado` enum('DISPONIBLE','OCUPADO','LIMPIEZA','MANTENIMIENTO','INACTIVO') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'DISPONIBLE'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `recetas`
--

CREATE TABLE `recetas` (
  `id_receta` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `sede_id` bigint UNSIGNED NOT NULL,
  `atencion_id` bigint UNSIGNED NOT NULL,
  `paciente_id` bigint UNSIGNED NOT NULL,
  `profesional_id` bigint UNSIGNED NOT NULL,
  `fecha` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `estado` enum('PENDIENTE','ATENDIDA','PARCIAL','ANULADA') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'PENDIENTE'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `receta_detalle`
--

CREATE TABLE `receta_detalle` (
  `id_receta_detalle` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `receta_id` bigint UNSIGNED NOT NULL,
  `producto_id` bigint UNSIGNED NOT NULL,
  `cantidad` decimal(10,2) NOT NULL,
  `dosis` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `frecuencia` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `via_administracion` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `duracion` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `indicaciones` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `recien_nacidos`
--

CREATE TABLE `recien_nacidos` (
  `id_recien_nacido` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `parto_id` bigint UNSIGNED NOT NULL,
  `nombres` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sexo` enum('M','F','OTRO') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `peso_gramos` decimal(8,2) DEFAULT NULL,
  `talla_cm` decimal(5,2) DEFAULT NULL,
  `perimetro_cefalico_cm` decimal(5,2) DEFAULT NULL,
  `apgar_1` smallint UNSIGNED DEFAULT NULL,
  `apgar_5` smallint UNSIGNED DEFAULT NULL,
  `estado` enum('VIVO','FALLECIDO') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'VIVO',
  `observaciones` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `recuperacion_password`
--

CREATE TABLE `recuperacion_password` (
  `id_recuperacion` bigint UNSIGNED NOT NULL,
  `usuario_id` bigint UNSIGNED NOT NULL,
  `token_hash` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `expira_en` datetime NOT NULL,
  `utilizado` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `recuperacion_password`
--

INSERT INTO `recuperacion_password` (`id_recuperacion`, `usuario_id`, `token_hash`, `expira_en`, `utilizado`, `created_at`) VALUES
(1, 1, 'd510c7b457db3a37167c806f5109fb5f49d792d9baca4e1df1e01dd1cf143394', '2026-08-27 19:33:17', 1, '2026-08-27 18:33:17'),
(2, 1, '8644f25cb1a2f81bf09e894c30d643ea466ee750b4897e8aca8c598b27293b9c', '2026-08-27 19:38:06', 1, '2026-08-27 18:38:06'),
(3, 1, 'a81b39a961684a00bc7b007d7d66627a0e82da9733b65605767cd6c8a28cdb95', '2026-08-27 19:52:12', 1, '2026-08-27 18:52:12'),
(4, 1, '4393d224b9f30df9017ab58b5160fd8d3779370bf60aec38bec09b9d4f5e4ea7', '2026-09-01 20:52:20', 1, '2026-09-01 19:52:20'),
(5, 4, 'ab313c39d8b0debe2612129779a8c3749a7ef731ea6e24127d20734d2a2d428e', '2026-09-04 21:03:34', 1, '2026-09-04 20:03:34'),
(6, 4, 'fcedd4e1a4a14e5fdb8c885d180c078b430c8a9cfdbb5bb0b164ae189c2c134f', '2026-09-04 21:03:45', 0, '2026-09-04 20:03:45'),
(7, 1, 'db47f46ae79c8ebff862a30791e405296959b59bb806c5551b2bda4c2b8491fe', '2026-09-04 21:03:59', 1, '2026-09-04 20:03:59'),
(8, 1, '3b7328c981716723356a076df37d042151b87012a22a61884f34cc8f2249b575', '2026-09-04 21:24:38', 0, '2026-09-04 20:24:38');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `referencias`
--

CREATE TABLE `referencias` (
  `id_referencia` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `sede_id` bigint UNSIGNED DEFAULT NULL,
  `codigo` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `paciente_id` bigint UNSIGNED NOT NULL,
  `atencion_id` bigint UNSIGNED DEFAULT NULL,
  `establecimiento_origen` varchar(180) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `establecimiento_destino` varchar(180) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `especialidad_destino` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `motivo` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `resumen_clinico` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `fecha_referencia` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `estado` enum('REGISTRADA','RECIBIDA','ACEPTADA','ATENDIDA','RECHAZADA') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'REGISTRADA'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `reniec_cache`
--

CREATE TABLE `reniec_cache` (
  `dni` varchar(8) COLLATE utf8mb4_unicode_ci NOT NULL,
  `raw_json` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `reniec_cache`
--

INSERT INTO `reniec_cache` (`dni`, `raw_json`, `created_at`) VALUES
('43061525', '{\"success\":true,\"data\":{\"message\":\"found data\",\"result\":{\"nuDni\":\"43061525\",\"apCasada\":\"\",\"apePaterno\":\"SONO\",\"apeMaterno\":\"VENTURA\",\"preNombres\":\"FELIX DAVID\",\"nuFicha\":\"\",\"nuImagen\":\"02736515\",\"feNacimiento\":\"07/12/1983\",\"estatura\":\"168\",\"sexo\":\"MASCULINO\",\"estadoCivil\":\"SOLTERO\",\"gradoInstruccion\":\"SECUNDARIA COMPLETA\",\"feEmision\":\"17/07/2024\",\"feInscripcion\":\"23/07/2003\",\"nomPadre\":\"FELIX MANUEL\",\"nomMadre\":\"MARIA MAGDALENA\",\"pais\":\"\",\"departamento\":\"LAMBAYEQUE\",\"provincia\":\"CHICLAYO\",\"distrito\":\"CHICLAYO\",\"pad\":\"\",\"depaDireccion\":\"LAMBAYEQUE\",\"provDireccion\":\"CHICLAYO\",\"distDireccion\":\"CHICLAYO\",\"feCaducidad\":\"18/01/2028\",\"donaOrganos\":\"NO\",\"observacion\":\"\",\"feRestriccion\":\"\",\"deRestriccion\":\"NINGUNA\",\"desDireccion\":\"CALLE RAMON ELIAS 130 P. JOVEN JOSE BALTA\",\"gpVotacion\":\"\",\"telefono\":\"\",\"email\":\"\",\"multasElectorales\":\"\",\"multaAdmin\":\"\",\"feActualizacion\":\"\",\"docSustento\":\"\",\"nuDocSustento\":\"\",\"nuDocDeclarante\":\"\",\"vinculoDeclarante\":\"\",\"tipoDeclarante\":\"\",\"coTipoDocPadre\":\"\",\"coTipoDocMadre\":\"\",\"nuDocPadre\":\"\",\"nuDocMadre\":\"\",\"feFallecimiento\":\"\",\"cancelacion\":\"\",\"nomDeclarante\":\"\",\"digitoVerificacion\":\"0\",\"imagenes\":{\"foto\":\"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\",\"huella_izquierda\":\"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\",\"huella_derecha\":\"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\",\"firma\":\"iVBORw0KGgoAAAANSUhEUgAAAfQAAADGAQMAAAAe3eDbAAAABlBMVEX///8AAABVwtN+AAACGElEQVR42u2YPU7DQBCFx46VbIGUFRUFAhccgA4q8E3IESgpIlhScYwchMJIFPRcYEVD60hIGMk/2E5DYUvreRgTaZ5SWfnyJjszu7MmEolEIpHo3yh2/aLf+tQLMX5KGE8gn2mMD0aOf9d5NbK/lvxhfCLrh/Hz0kD8KS0QXseOPdDBv7r2cAd/QqsA4Q+oXGH5M08QX5I1CP8G1o91bEG/cwBII4DPDWVo/4QAX5kXgH+Yuh4C7XwE7n/G1hXE5j1w//FBftu6D6PtnwqcX/Ua8w/B+HsMka38pcH8t63zCMRvIP8ltn5ejwS08X7a9N45O/4Eiz9A69+658CHpu+u/BcQr+P6qZew/U3kvLMMsf8cb/+/5fJRjzt4d/wBO/9Fjyro9p+z+VUzO/DP76Ip/UMu72U/s8DwT6keH26w9fPY89v2kW8R/5nrJtTGJ/X8oWIuXzknijRy/9HX6gqbfz5v+byluev42z0/pW580Dq7U/4cAf6KMkd8oPtvkUK8LkH/6gSP+XwUTmiC+dsAyF89/Zxh/vEFn69fnt4vAX9Fm6MXPl8dHMkCqd8pvd+51k9L/5VeTBuk/gz4/mzdfID9m76g+f2DUrD/wPev+a/cv/jzRwb6pxi/B8a/D/JhMu76RzSuv9vkP+T5+Xd86znnxaPGb8HfnNFu5282cv7LfLfXT438/wsSiUQikUgkEolEQ+gbdaBq6EuIO7YAAAAASUVORK5CYII=\"},\"ubicacion\":{\"codigo_postal\":\"14001\",\"ubigeo_reniec\":\"130101\",\"ubigeo_inei\":\"140101\",\"ubigeo_sunat\":\"140101\"}}},\"meta\":{\"version\":\"3.0.0\",\"timestamp\":\"2026-09-03T05:26:40.336Z\",\"request_id\":\"req_4jvl8lplkwx\",\"server\":\"cluster-aws-pe-secure-01\"},\"consulta-pe\":{\"poweredBy\":\"Intermediario Consulta Pe v3\",\"Origin\":\"Remote Provider\",\"userPlan\":{\"tipo\":\"creditos\",\"creditosRestantes\":62,\"consultasDisponibles\":null,\"consultasUsadas\":null}},\"disclaimer\":\"Información obtenida de fuentes públicas. El uso de estos datos es responsabilidad exclusiva del cliente según Ley 29733.\"}', '2026-09-03 00:26:40');
INSERT INTO `reniec_cache` (`dni`, `raw_json`, `created_at`) VALUES
('43061526', '{\"success\":true,\"data\":{\"message\":\"found data\",\"result\":{\"nuDni\":\"43061526\",\"apCasada\":\"\",\"apePaterno\":\"REQUEJO\",\"apeMaterno\":\"DIAZ\",\"preNombres\":\"MARIANELA\",\"nuFicha\":\"\",\"nuImagen\":\"81386999\",\"feNacimiento\":\"06/07/1985\",\"estatura\":\"158\",\"sexo\":\"FEMENINO\",\"estadoCivil\":\"SOLTERO\",\"gradoInstruccion\":\"SECUNDARIA COMPLETA\",\"feEmision\":\"25/04/2018\",\"feInscripcion\":\"23/07/2003\",\"nomPadre\":\"MARCOS YONY\",\"nomMadre\":\"MARIA ISABEL\",\"pais\":\"\",\"departamento\":\"LAMBAYEQUE\",\"provincia\":\"CHICLAYO\",\"distrito\":\"OYOTUN\",\"pad\":\"\",\"depaDireccion\":\"LAMBAYEQUE\",\"provDireccion\":\"CHICLAYO\",\"distDireccion\":\"LA VICTORIA\",\"feCaducidad\":\"25/04/2026\",\"donaOrganos\":\"NO\",\"observacion\":\"\",\"feRestriccion\":\"\",\"deRestriccion\":\"NINGUNA\",\"desDireccion\":\"AV. LOS AMAUTAS 1575\",\"gpVotacion\":\"\",\"telefono\":\"\",\"email\":\"\",\"multasElectorales\":\"\",\"multaAdmin\":\"\",\"feActualizacion\":\"\",\"docSustento\":\"\",\"nuDocSustento\":\"\",\"nuDocDeclarante\":\"\",\"vinculoDeclarante\":\"\",\"tipoDeclarante\":\"\",\"coTipoDocPadre\":\"\",\"coTipoDocMadre\":\"\",\"nuDocPadre\":\"\",\"nuDocMadre\":\"\",\"feFallecimiento\":\"\",\"cancelacion\":\"\",\"nomDeclarante\":\"\",\"digitoVerificacion\":\"8\",\"imagenes\":{\"foto\":\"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\",\"huella_izquierda\":\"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\",\"huella_derecha\":\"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\",\"firma\":\"iVBORw0KGgoAAAANSUhEUgAAAfQAAADiAQMAAACC4Kf7AAAABlBMVEX///8AAABVwtN+AAAC3ElEQVR42u2YvY7TQBDHx5tV4iIkBlFQQGTxBKGLIFKWq3gMSjpSRhTccqK4kkcID8A7+CSKlKEHyTpdQRcHBcmR/MHa64hDirEzIyEhzf+kyyrJzzOzMzs7dwAsFovFYrFYLBaLxWKxCDqP7Gv/b18StZ84ugLv4fhufkFyfwZDu5ji7M8gbmGllnfeQKLLlULxYgWZJTWK7wetdqmW94xZvwwkQfGPAHK7ClH8FLRjvxGg+IWjrGW5RPERkPbPWYqg8jzG8L/f77kYXmoJ0i4nuPqnxZ+YH7es3AGKz0zUQ4L93AOdtchkbfx+elho7P49tOUfYvnJraeczKtD4A4g7TtV4Ljzp6FrA3+KtW8NzxH5N56bqMvym8P70/MnVHFqh/ZRG0Ce31GRhTk8wMY/NUF8hCgD3Pl3FtB919S+Dz3i2JNN+ahQZEOU/V4kQ+idCdnQSEWNUwPtBpCZEghChH2/ODUahJTBBa5/xFX5uQ33aB3/BHY+3AU99jD2PUeHaUG6KsTwL4S59C7NBezd7BC8K/vm0Hw2TXj0DeW/eG3evzaLZwrVv7+8Nb+2kHivkP0/MdmLm2aP2vrPf17aD+8HOPtp0XPM+PdJY++vwi/VIcxvheUoxPPmCvZjheZ7xfi3L56C4Kua+0CZX5surhb8mshD8/hfyw8o89ftPc+p/vun8z59fvyzkP/9/Erik/ZVKBpK5k6E879KwezHELd/X+0gFTS10Lr54XuJZ6nE7N+ieh2ZO6hBR1tkvLLeb9LHlPwPconLf7Xl82tS/TnaR/K2Zrp7ZP1WfzFMVrTzEygS76Rtzt/RDJUl272Bc731EPbz0nE37GhwCfErCVc4/+0lGMHV8w3efgR7JSJK/a+gHwJJM02xb0roJYnvkOq34T+fLfjx1ifxwZpkvwOKxPe3tPjHEY0PlrT+mWoSL3a0/petgcVisVgsFovFYrFYLBaL9b/rFzgOokz0UZeUAAAAAElFTkSuQmCC\"},\"ubicacion\":{\"codigo_postal\":\"14007\",\"ubigeo_reniec\":\"130108\",\"ubigeo_inei\":\"140110\",\"ubigeo_sunat\":\"140106\"}}},\"meta\":{\"version\":\"3.0.0\",\"timestamp\":\"2026-09-02T20:54:36.899Z\",\"request_id\":\"req_xpxu3zxt4lp\",\"server\":\"cluster-aws-pe-secure-01\"},\"consulta-pe\":{\"poweredBy\":\"Intermediario Consulta Pe v3\",\"Origin\":\"Remote Provider\",\"userPlan\":{\"tipo\":\"creditos\",\"creditosRestantes\":82}},\"disclaimer\":\"Información obtenida de fuentes públicas. El uso de estos datos es responsabilidad exclusiva del cliente según Ley 29733.\"}', '2026-09-02 15:54:40');
INSERT INTO `reniec_cache` (`dni`, `raw_json`, `created_at`) VALUES
('43977200', '{\"success\":true,\"data\":{\"message\":\"found data\",\"result\":{\"nuDni\":\"43977200\",\"apCasada\":\"\",\"apePaterno\":\"CORDOVA\",\"apeMaterno\":\"ROMAN\",\"preNombres\":\"LINO\",\"nuFicha\":\"\",\"nuImagen\":\"99534202\",\"feNacimiento\":\"11/07/1966\",\"estatura\":\"160\",\"sexo\":\"MASCULINO\",\"estadoCivil\":\"SOLTERO\",\"gradoInstruccion\":\"PRIMARIA COMPLETA\",\"feEmision\":\"15/08/2022\",\"feInscripcion\":\"25/11/2004\",\"nomPadre\":\"JUAN\",\"nomMadre\":\"GENOVEVA\",\"pais\":\"\",\"departamento\":\"PIURA\",\"provincia\":\"MORROPON\",\"distrito\":\"CHALACO\",\"pad\":\"\",\"depaDireccion\":\"PIURA\",\"provDireccion\":\"MORROPON\",\"distDireccion\":\"CHALACO\",\"feCaducidad\":\"15/08/2030\",\"donaOrganos\":\"NO\",\"observacion\":\"\",\"feRestriccion\":\"\",\"deRestriccion\":\"NINGUNA\",\"desDireccion\":\"CASERIO TOTORAL\",\"gpVotacion\":\"\",\"telefono\":\"\",\"email\":\"\",\"multasElectorales\":\"\",\"multaAdmin\":\"\",\"feActualizacion\":\"\",\"docSustento\":\"\",\"nuDocSustento\":\"\",\"nuDocDeclarante\":\"\",\"vinculoDeclarante\":\"\",\"tipoDeclarante\":\"\",\"coTipoDocPadre\":\"\",\"coTipoDocMadre\":\"\",\"nuDocPadre\":\"\",\"nuDocMadre\":\"\",\"feFallecimiento\":\"\",\"cancelacion\":\"\",\"nomDeclarante\":\"\",\"digitoVerificacion\":\"5\",\"imagenes\":{\"foto\":\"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\",\"huella_izquierda\":\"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\",\"huella_derecha\":\"/9j/4AAQSkZJRgABAQEAYABgAAD/2wBDAAcFBQYFBAcGBQYIBwcIChELCgkJChUPEAwRGBUaGRgVGBcbHichGx0lHRcYIi4iJSgpKywrGiAvMy8qMicqKyr/2wBDAQcICAoJChQLCxQqHBgcKioqKioqKioqKioqKioqKioqKioqKioqKioqKioqKioqKioqKioqKioqKioqKioqKir/wAARCAD9AKADASIAAhEBAxEB/8QAHwAAAQUBAQEBAQEAAAAAAAAAAAECAwQFBgcICQoL/8QAtRAAAgEDAwIEAwUFBAQAAAF9AQIDAAQRBRIhMUEGE1FhByJxFDKBkaEII0KxwRVS0fAkM2JyggkKFhcYGRolJicoKSo0NTY3ODk6Q0RFRkdISUpTVFVWV1hZWmNkZWZnaGlqc3R1dnd4eXqDhIWGh4iJipKTlJWWl5iZmqKjpKWmp6ipqrKztLW2t7i5usLDxMXGx8jJytLT1NXW19jZ2uHi4+Tl5ufo6erx8vP09fb3+Pn6/8QAHwEAAwEBAQEBAQEBAQAAAAAAAAECAwQFBgcICQoL/8QAtREAAgECBAQDBAcFBAQAAQJ3AAECAxEEBSExBhJBUQdhcRMiMoEIFEKRobHBCSMzUvAVYnLRChYkNOEl8RcYGRomJygpKjU2Nzg5OkNERUZHSElKU1RVVldYWVpjZGVmZ2hpanN0dXZ3eHl6goOEhYaHiImKkpOUlZaXmJmaoqOkpaanqKmqsrO0tba3uLm6wsPExcbHyMnK0tPU1dbX2Nna4uPk5ebn6Onq8vP09fb3+Pn6/9oADAMBAAIRAxEAPwD6PzRmg8mkoAXJxRn3opOKAFyfWjNJR+FAC5NGaSjtQAuTRn/OKTiigBc0ZPrSf5zRQAZNGT6/pQf84ooAXJoyaSigBcmjJopOKAFzQCaSlHWgANFB60lABRR2o4oAM0UtJQACiq896kUjRIjzTBN/loOcZx16CqEt7q20N9igtIw3zSXFwMKvqQO9AGnNL5SgiN5CTgBBmhZlKhmDISuSHGCPrXN3uuW0RWG51yR2b+Gwt9xIOMcgH8/em2mq3NsTHbaTrF7u5Elyw5BGQcdh+tAHTR3EMv3JVb2BqTt1rm77XZ7e3ilhtraJ2lMKx3EmzJ/vBjxtHXjnrR/aurrqAil0yC88s7t9pcDO0jrgn+fXFAHSdKPpVazu2uYlaW2mtmYZEcwG7H4E+351Z60AFFFFABRRRQAUtJSj60AHekpT1pO+RQAUUfhS0AJjikJpHdUQsxwAMk1ytxfR6/GkkFjLHZCUO11eym3U8HlR1OOPbnvQBa1Ga/tUkkvNXstNhy23y4tzeoznqfUAVi6bN4avYjK+qXl+yxuSt0zbGyME7O/oMfhUsN3YRXVraaZYXOuyTeY7z3C5HzN13NwBkenpRcahrlnFI2of2LosMfKdJJB6YXp7frQAy2nkuInE+rXFq2wZh0/Tyh29skrnIHYdqih1HTnZIl8V6tBKhO97gbcgEcYK4/Gq97r4FuySeMrh5lXexsbMEE9gM8AcjjPOKZaanZtuntvEDajcmML9l1bEUcikjJ5GPoKAL93Lc2srWlteabq2nylcQXsyiRS3VR0xwP8A61VJLGC21GSbVdGu9HYtujuLOfevHAOMY6f/AKqZqDtPpzNqfhqymsfNVvO02dDu4IHPUHP9abY3kMt60Wla3e6Z8oRIL/548n+HOTgjtQBsRX1xDfwrZazHduBsxd5Uzk9EXHGRxk+tdFZ6xHcSJb3EUltcnrG6kjPcBujVzOpTXNrI0V54bS9t4RmCexbLoAMEk9d245xVbQNVlh1D7Hpt3LIpGWsNQURyBgP4W7dOcjvQB6B3paht5/OTJjeNhwyuuMH+tS80AFHvRijtQAUvekpRQAd6KD16Gk+lABTZA5jYRMquehYZAp34VVkn3xrLFNGkAb53fI46cH696AMS61iK11F4bJptX1OXKqkYBjtx23HooyOc81zN81uNQafXb2XWtVDhotNsN3kx8/KpPPcf5FbIbfbTPp4stJ8PKxNxcspD3Qzg46YB5GTye1ZMd5dfYZ08Aaemn2RdTLqd22A+OPlDdQKALT3WtLZJN4k1eLw9CwZBaWyKXkOc/L1I649/as21fSbwXNlpHhq9u52iZftN4+DkDqWJOBnHFMYaZcp5draT+MNWgG1rhgViQZ5GfwrR1S01O7t7dNbv4LNZ4tsel2riMsQMjcWOOv8AOgBou7yGZtKdvDVtcLGqxx7QxSTHoAenvisu5kvoLlZrnUdD1J2fZAfkCgcZLLwOoIHpVVL21t1uYbXTdFtAyErLdXAmkLE8gkHnuMdOlTWr6fu+WDTrrzYfnhtLFwx5BUZ4Ct16UASRRXGn+ILo2NxFp8YPmAxpmEgqM7T/ABHPQepq3BeTz3V/ZT2sWumSMEzW+A4HA3c/xD0qtb2GjLa5ufDerK4AcBWLZbvgH7vQn9KzEbR7i7ZLNrvTYJ0KuLltufVdwx3GeeuBQB0WlTaZ5tsdFvJdIvGMg8q4A2NtABLemcA8U7UZportJddgt9ZtSgDTW6f6rnqSOePc849s1BPa32lR4v7Sy1uH7NiFipMpU42gkc4Hrx35pbS3sJJYD4Z1h7a5ZgPsVyx27sfc/DnrmgDpNG1i5lEMdpP/AG1BuCzTqoikgBAK7h0I69OeK6euBsHs01WSG5V9B1SI4ZonXypzgEZXoa7q3Z3gRpAAxHOOR+HtQBJ1o7UUfhQAUo60n50DrQAp60lKetJ+NADXZY0LN91Rk8ZrD1m3t7q083XQwto2zFbRsT5pxkbgBk+w7e9bFzdLbKhKu7O21FQZLH/OTXM6iZNM12bURJJqOqzR+VZadGxCRR8ZYj8Mk/lQBmSy3FoEvPEhS10r7tposKLJ5w428HuOvTjNQane/wBo2y3Hi5n0fSgSIbFDiSUqeCVx2/AdKuJB5HiEnbHqviSdMyB2Jt7IcfkOnTk1WX91rIt59niLxQqMpLgLDaqee4xxnt+lACWE9++hR2tpa2/hnSSpYSTfNKwJOBg/xHr1NZen2uk3l9HLbaLqOtTszBbm9mWNZwByw3dhjp1rTltxc3hkuppPFepW42JbRKEhtyDhix6f14qvf+TezJD4r1KSSaByy6TpUYPk9hkr+WKAJ7jMO63ng8P6UCGaKFIxcysQOPlHfFV7K5a9O06prs8u4K8dnaCFduR2PAx36da2rW1uEUDTdHsdCUH93dXbBpdoHB29c/U1gapqCmHy7zxJNrEzvgJaSrDHCQeCcDnnAzQBLPqEto1zHeal4i0+SNdil4hIrDHByDjPHapYL68l024FjeaVrvmHAiuFEUnHJznBPf8AXmq8E9uFiM+u6xaSK2yRhKJ44iAdrMw4wc4x3IqeWLUL20S4v7Gx13TtxVrmwVUlb0kwOQRnp70ARNE9rdRx6XBc6Vqr4T7NdzbomyCflPT2weoNLf2tguqrHr0Umn6q0u9L2AfuXY46+nHGR71ZE872YTRlTXtKCbjY3BxcWwBwcZ+bsQDUulzzwRTfY5zrFjGMzaXcqFubVST0B64oAS/a8tz5Hiopf2EhJXULYhXjyDgcduP/ANdb+jTanYWenw3WNRtpv3a3NuOYlxlS/qO2R04rn9PQWyLe+HYpb/SA2y40+V8tErfeJU5zjggelaVhNa2TWN1pN5d2+mXczBonjVoEPuc5jBOcf0oA7DFH40gIIyDkHoRS0AANAPNGcmgdaAA9abI6RRs8jBUQFmY9AB1NOPWkZQyFXAKkYIPIIoAwNQuryxN1qMgjuXK7NNtYiSWyOSfUnjp0ArNaa5026W3gie88TX8KPPIRujt03c+wUc4HU1pXt7YwmDV7mLfOkxtrEZJBLHblceoHX0rKnnvdOs4bMg/8JDrQYGYEfuBn17hQTj1xQBWuJoxJdafoEsFvDFj+1NXcjewydyg927e2Rio4jFNp8/8AZtudG8PImZtQ/wCWt2PRO4zyM/SoLjTtO3PpdtcsNC0kCbWJ92Tcyj5gpOOTnrz3Aqe9mu3u49Q1eyEdqhEOk6Opy0z/AMLMBwB39sUANeOQaalqC3h3w+BlY1Yfa7rPbHJAP50NpovrS3isNNj0OytGSU3d443sSTglf4j3+Y4ziq10WnmeWa4nuzakHUdQkO0Wyk8ww46tnK/iKkEbbBc6nYSCF5AdI0h5uZ2OMSSkk85I6nigB32e21G6E8Fnca/dvmNLnUJhDEwBzlUyCQPYY5q5eS3VoyJJqvh/TA23fBFAHOR2Pr69BWfHDqWpa7NFLqUVuyR5vbiNvlhGeYoT6gdSMc+tTWd3YafqLRabe6VAsblAyWz3Ekq44y/94nHHtQBNBqN7PdyLbeJNMlllwi2rWojjkPXIJHzZ6detVJYIk1mOO8S58O6rtOyW2fFrM2eMHoASec1bkv7y7W4idrDxJBEm4223yLiNuCAB146/hVfz0ttJubq2WXVdFK7brTplxJbEfxLnn8aAK2pXNumsRxa8Y/D+t5DQ6hbHMM3GdrEdCScmroNzrGqrDdkaRr8PMVzD8qXCHsex6Z75qPbbBlGoxpfaTqqfZ7S7ODLbjsjA91/Pg9qqTafNdNF4ev2livbVWGmaoGK+aOqr3yCOh7Y9qAL9rfPcz3F9pFvJYatYFxqFioG2cD+LGOSSO3NEd7Fp6ya/aIreHL/C3tnJgmGQnadq9Op5/wA4p2Ye+eKazaK38S2L4eLflb1VByc/xE9c96swPI0665FAsNhdKsWr6eVLNHJnaflPCjHOfb3oA6PQria01SfT5pjLYvGk2nSSDB2Hgx57kHp3xXR965bw2ZrCf+ybyQ3trkz6dfMQwkU5JXP95efwrqaACgdaOtAznk0AB/pVe9gN1bNBxsl+WTnHynrjHerJ9qhm8wvGkbIMvl9wOSo9Md84oAwb+4tFR72HUI4obNTaQxhNwjnJABI7kcAD3NYlxcvYahqFxAZbm50XT47KOSZMmS4kOd3Jz6HPoTU7Sw3p077Qf3eqas1wqbTgLGMKOB3Kg8+tZ8N1DeT6eFO6K+1+WRnKnkR8AEf/AKxQBWNq0l1Y+G5Vhjs9M2XusXDMFWST7xzz8w5x9fpUg1e5v5H1aGF11DVJTY6YQDthhBAZgfU9c0xmjv7FniKrL4k1X5XZuRDGwwM/UHj3qFL2Sx1XXtVSdWs9Eia2sreMZKO/AIB9CDk85oAtXa6SEns/NMPh7RnJvRvObm5LZxx1yf51D599LqFlfSw+Zr+ooRZxY/d2MJJ+YqTwce2OM1nq9uljYaTqJzFaJHczQRxfNfXchJVGz7EZNaCJeJe6zcXdxHN9nTfqF2j7GJIIFtGedoHQkYoAtW2k2url7GzvWTQdOkL3d2W+a5ucgtyR0A449e9NXWZ7t55YtRfSdNVyixWdgWKoD8rmQcc8E+gqFtPW4bQNEnhtdPguFNzd2sLnJRclB1z0BJJPpWg2q+I7nQ/7S8PtYwafGjG2tNgMs0anBPJwOAeKAKsjNIYbu/1JZzvEVvr1oFR7c9kmX0PQ+xPPNVLi9vf7Tn1KFI4dasE/4mdigJjvYiOHUc5ypGapmdG8RW1zprLHo+uhYbuABShkI2sm3sQSCD71PaR6pdW2nGEw2+oWNzNYwSTMo3OmCoz1IyGGPQ88UAaEKJLKlta5XSdaKvZny8izkAwRzn+IYI77qZLHq2o+FRLBCG1PQZyibRt3hSM4XpxhSOxFZ4a4vLGeLzCfPH2+1RpArQTxH99GABx3YHvxVm/udSuNfOtaPKtrKdIS9KLyLjBAkVs8dFOPYUAXJIZta1WwurUpYXV1a7rC6twD5csajdFIAdu3rj/61TprrIF1e1hSO5sn8jWrMDaxQcCT3x1/SsqPTVGjahpmmzMzyouq6Qin5lyP3iKc84OadLfvappXimeBJo9RhNlqkargHsW+pA5z3AoA0tLuLfTdf/sF5Dc2FzLHd6dMJshCcsFbHIGRwO9egDpmvOvDlv8A2XfS+H7pIM3Q+0aVeSgMZFX5kHGDlR7+teiR7/KXzdvmYG7b0z3xQA7mlFJQOvegANU9V3/2XcCKVYZXjKRyN/Cx4H6kVcNYviFI7uTTrCWHzhcXIYrnoE5Jx0IHGc+tAHNyWKadrFnaQQSmPQdLluGkySGlYHjdnrnJ/GsONI7K28Lx2rLcyRQXOpSTKOB8pyoxxwePwre1+4gXw74m1Vp5YzcyJaY7xqpCdB65Y5+lY2szR6XLqsNhZfZHt9MhtLUqwcBJJD8xz0YjnH1oAj0fy7a78O2zSx2y2un/AG2VjFvyxcscHOFzgc+/aslklvvC9va2A23mr6sdnyY3RqeCG7gbjn8a6A2o03UNatoFCvaaEixq2NoBUbgfX2zU1latHrXgqzaOOLyrV7hy3UcZ2gD+dACfZLeTxTrmpvJIiaHbqlsAdoWRUxkDuMg/mKyY4b1fB+mQ3Dl21jU2mm3jLNgg4Jx6gnNXNPtSfD3irUZZVllvDJtXeCZIg3LYHPf86rLOllpGhXEIlRdEEbyhhkyLJg+YD6A8H60AW9SiSbXPGdzJ5jm3tVghKj7ikDOP1qf5v7a0NIoXljTQ3IUFTtUqVJ9z0yBUc0Lw+NNUtLa6aefWNKDQSnARnxkcHjJxWdo2oyYOszQS2/8AZ1kdOt40BO+4O7IOO3JPtigDMtVuh4Psbz7OhW1vwFZNqh+vGBzuzjn3rd1y7+zXmuxwH/USw32AwDRSFhu6dCN2KpSaLbHTNDsZL55HkvJJpU3DEAzgnjryp57+1T3k0epXmr3lqJJ4NQsI1h8xAsu4uq4IHU8UATu8dnfySoUMFlrrCWJU5SKdQME+h5pkd9/Z+m6Ley7BJp9/NYzQYJKwljhWH+7nGe1WF0DxNqGlXbsLeGDUIxdgTL5bwzhxtDd/uqOe2TVy68PTya7rNtPd2UDajbx3CYk+YMjKWbHpncM47/WgDKR20YxT3D7Roep+TFIoxugly23gZI46f7Vb1nplndy67a3l3GmiyXJhe0bC+W2FZWDfw8k8Gs7WtLuINL1C4TUbaW2uLKGZUQgFPJIywz1G0dT19KLu0udak1TTGeNxq2nR3kL/AN11A28DjPBBPegCdLO61EvpRuh/bPh2UTWU7MMTx4BCsPcYH+TXdaVfDU9Jtb5V2efEHKZztJHIz7V5IdY0++s9B1XWpruFrWM2d19mQFY8YCl88/N0/OvXrK3tbazjisYkit8bkWMYXnnP45oAsUDr1o6UD6UAB61QuRaQX0N7cMolJFvCWHRmPQe5q+etY1zpkLXOnJM5kFnI918xBYsAcH8N1AHL+ItDW10C00qK7eU6xqqNPcsQwUsSSQPQ4AqO8thqWs6tFLFcCOK/t4omiIz+6jLBTk/dxk596fb3unw2Ph+8vHzBaw3F8pEecc7QO/Td+lQSadcy6pIVN6n27VnMb7sHY0BySDwQMkAfWgCCW0urpfEEmrSj+0Z9GgkbHyqCPmwB7ED/ACaTUbq7n1Gz1KLDXB0eJg5AOMuFcjsuQx/lTdKuI7zU/D13fvn7bYzabPgYyVYgA49sc1FbRC88O2sEpUtcxz6fDOshIjZX3ojcZ529ffFABptraadqOmTEB0eS50y4mC4ETsW+U842/NkfSksZBpNzaXF7brFbWinR9QjDBmQ87HYdwQQQarpcQamG09zFb22sRq8XOBDexHaVx/DuOOfcVLb3ct/HNfm0WS9SM22tWLrnfGgID7e/TGRyOooAnWxW8mXw/fXMkN9YSmXS71Fz5sZO4L7g9vQ/SqthdJqUctvFp8kt9i4uZ9o2pDOSEBAOBwozyeMk1Wuo3i0SW4064M9laqu2KdhFLCrHov8ALIz9K0NIXzLaz0rUbEnTrez+1XSYctO5yRwOfu84NAFC+Bgju9ShRUtdPtRp1reGQkTTnIbg5yPmk+b6UjQ3WnzalNDqLxQWKRujoVxJLgCNMHpyWOO1bV3Hpq6TYBo7dNLsZZL17QIWkWLJ2Z7A8Y+b1xRYX/22ZdMs/Dmn51FWvrj7S5CsobG7aM7T1IHT0oAz4bqfU2lEt5JeXB0OWW78x2Co2TxjOBgDg+1X9LtCNa0OWV4h5+gyBl+bhQDjB9gw7+tWl1kTeBbljpkEl1eztYwRWSbBMvYZHYDNQWjW0vibToStuLXTNIlS6lictHDnKlffHSgBNN02Jbzw5GRITf6bPbSGYYdx8xJYc5HzZHNLbXsmmW3h66lWBJLK9/su7kQgKEwQuTnH/wBeq+jQSW8XhlZ2kmaw1GSB0VW3wl8FB3+Ujn0INMtrePUL7W9HhYS2+rpJPA4bBjmjZsqAR6j9RQBpJotvH4y8QeH3hKw6zbefE7dFx6YOcbifeu9sY/J0+CHduMUYjJ27clRjOO3SuFsJprnT/C/iC5mt7c2rG0nEjcuG+UAHHLZHTpmvQfb0oAX8KB1pKUdaAA1g6og/tB3JeSaHTp+cY3BiMADueK3j161hatdWotJ3kheV2lit2BOzKs4xg/jn8KAOJae6TwtqMF7ZxW39nafFakBRhWdgSAD1yOvPatFbyWXVo08mQrBraRzlgVDboioIHbGOg9RTLnU4Dc3/AJqCWzn1yNP3kRaN9qgPnjsQPxx71DqerXNraeI5bn/SvsOrwywI5OFG4DGB0wB+OaAMw2yWng0JGYxd6dqs0lnFIC4lKcupI6E8kfSrixf2glzbRKYI/EAF3p75wsN0uSy+xJzz7ik1O4hs9Xv/ALPZSK1tKmsWir8y3IKfPu9B1+mKW38prb+zR5ZF1Kb/AEe8jYhYpCcmMk/dwfl/HpQBDc2ljd6S8NxPFb2V5NvW8QDFrdqAGRs87Wxmo5hem/tPtXmWWt2ahYrlDuhvlJypBHU+hPbOauNcytPdaja6WlzdEKNW0loiS7rwJVGMEe4qfSdetp9JfT9B15LC4juMhdTi/eRDGSg7Yz3oAqW1lb2V2Nb8RhLSR0zbWAA8yR845THIznj+lTal9rsHVr22htNQ1OXcRDIz3DFV4JwcBe2B0HHNRXsNxf6jDdT+J9K+1SrsDQ2xdmUnaNpwcHnjGPWpmtmPm6Z4VuZrnUojtutYv33CNAOVVj06nj60AZwC/bG02adZElZbrWbwgOiBTkR7iOwA69zUmo3V1cx32qWreXNqpFjYQAqGWFWGT9B7epqa3gtR4ZfR9KufK0a2PmapqGeZjnLBD/EO35VG80q6fFq0cUDxtGbPRdOdMsCRjdx14BOfcUASX0tpGWigiY/2UFt7GSE5+0XDfK+R65/QfSo9TtZdMj1uwhRZFj02G0aSMgFpGYbixyMdTn1oFtHZXVjYXDSS2OgQNeXcbYDGbG4ZPXqQKX+z7w6LZwauv+n67qgup4pF+7Gv07YK0AbN3YtpssSWcimWS5sXWFFPzKg2nOB1J/lVBY3tbvS7uZXcxatchJo1BAh4LHA7cHP4mtOyvLe91nzzKJUu9XH2aIYGBEmC345/QUaNItomlYZZoLu6u4y+dzBmyVUnoOhHPtQBD4es7bUHn0i/tY7jR7/OpWOThl+Yc4HTkgjnjvXfgEAA5OO5ri/Cmm3P2fR52gaF9ONzZzRlh8q7uM+/A6V2vagAoHWkpw60ANcBgQ2cEYNcxrH7y+jsEuowYplvJ38vi3ijG4bsdSxB5J/DiuoNYeu6bc3VhcWenQqGvztuJmfbsGMZ9/pQByesQlPAMGpacEdhff2kqS/e2FvvDnsME+2aTVtP1J/EWp2Vvc26WutrHPEXZdspBUMn5E898Cma14e1Friwv0iKWFnD9l+yFCrmAcMSRwC3X8qytD0m41Oxu7M37eWR5mntcOFaCbP3cE7gDjHpQBoLHc31nBbWYI13w7I6rGxDNcRdMc4yMY4PXPvTXl/4kss+mwNc6fdZ+1WKn59PkA5eMdexI+lJqEyXd/bW3iOWTw9r9sFK6lGuYrnHTJ78/wAqbqVrJpmrpIPEFlaX6kSG4jZlM6k5O5ANp+o60ARBZNV8ibTtet3nhKhtRaT7NMEXqrKT82B7c1JqI1G81ITXmlaTqrRgOs8ciqZACRuJDA5xjtUV3cPJrE9zJpmj67JK6xKLVyJEIHcDAHFNvtJe6ZoB4PXTWkjwZ2kbEZP8W7OMevWgDVVGtkha+t9J8P2pAM8qErMFOeEB6ZwORWdb20MYubWKUatb2522mm2RcqzZyHmkwNwx2yagtbRrnVUGoWtrqkvy25nCvKkQQY5wQD2OK0blfDmm6XJNrk15Jc3QKy2lqSjOM/L8iHjpxk9KAMqTRoo7aPz9RiAlDNqv2Rh5drHkFIVAPUtx9RVmzvFjWPWblGuNZnItdGs1T5YIwdobH4nn2NUfss0VtZxxSwQMv7yKy3goiZJ3XEh4Bx1HXp0rQB0+WG7vLea4RGkVbjVogB5j5/1FuvYdOg5oAbJ/osI0yxa8u44Lkvf3UA3farnHESjuAx5z2zVuMx2sc1zJKZLixzZWodt7PeOAzyZ74JPpgLUATUbfVbNbG3isgVkFpbTSBXgUj5rmXn7xwcfjVzSzHaxQ6jJa7tNtIxFpsPl5ku7hj80uD15GckdKALT3KabqbQ2qF00Kwk8yUp8jTuAc+w7dM81VNhcJp1jp1rcpaR21kdSuAnysJWOQ3ToBnjvmj+znitpbTWLl0a4b+0dTnCjMYX7kZGeCTk89adY6pazatrl7qFzLbPPbCLaybo4NwwiZHVueh7mgDqfDFs6XWpX8UjSWWpvHdW7FyfvJ8/HbkduK6Cq2mWrWOk2tqZDIYYVQuRgtgdcdqtdqACgdaKB1oAD/AErC1fVb6NLqHR7Zbia2h3ybyVBLD5QDwD3Jx7Ct09axdUUysF1O7gs9Nw6PExGZuOPmPTHXAoA5671KK5tR/wAItLMxtIS1xdruK4H8PzEKSTk5ycYrnL7ULVrWFtettNvrqWUvI8cvkTKBwQcfeOOc+/SuruY9K8Tqum2urtAto5i8pcbnVVHOD94H16YzWFJo9npxufsPibTLuWcLCqahChXI6AsO/THTpQBVGovfW72ekXkN7GuCtpfkSR7RydsrAfMOh7VXg15LO5ka20pYZHRkEU+Zo0AIIEfsRnP0qxLoOsQ2szLoVvcJOeLq2kD7cD+FVOMH14qlJc6VcQKtvDcadeQAN5bSksD/ABduOx/OgDTuNPtr7ypLS10eeJ1LLHDevEZG57EjHrjtiqEehXdq4e+gsTbg+YsV1f5wByU65JII5PpVK28mOCRLmdjdby3lzW/mrJnkkkEcY56dhVm7fTXUsbnSbUqgcB7GTe+e5HY/L196AJ31DSNQCQLO0lqsu46dpVsxy7feJbv04z07VcLTaHbrdjT7fQrXBVZ74GWZm/hKoDnPPpWZJqkMU0anWXQfK6R6PYeW7+nJAz3HNWrXykt3vobGxg/fALda5d75nGfmbZzjk+n50AGn29nqd35yaVd61dKqqoEH2ezU5GCQADxnOT1q9c2c2qamI2eCe+t8TCSD5LPS1HLAN0Z+OppkGqQa05t5bvUvEl1GTvtbJTBarjOATwTxgZ75q/f3UNlZ7PE1zbw2y7Vi0DT8Hd2AkI5IzyR0+tAGPD/Zt7DJbQXcdxE0ifbb+Qky3z54hjHXt+NbUk11Hr8JgjN5qccZghtFVWSxjz8sjkdWxx/OoVgunii1LWJLfRNMjGY7C2jCy7eMgcZycDkYOKnEkTQ5EUfhzTpMojeYBd3igkhQDyAee+eetACXtm13cR6Po9697frIbu8nfaY43IAVnPGcc7VGcEc9KseHnt5L6GDT1R9ERthmEWTd3Y53MfQckcYyK0NKlW1iWxt9OjsZHQSW9kzjzJlAA3yMPujJAPfjvXRWiSx2yrP5fmdWEQwqk9h7UATfnS/hRRQAUDk0lKOtAAaz7+5it5Nv2WW5l2l1CRhsduprQPXrTG3DG1M57+lAHld/eXtx4ksf7V0ua0kaT97LaFg8kOAfnVee+OP6VDc3OkwzPdv4fuW81WRTK7tg8/MoK8kA5z0rsNT0nxMb03VrrkNtEMKwaDzCE78Y6n+lY15aay2Y73xlbWqQqFzJMm9wRzkD3/OgDkbSSxitHtW1F4lZSxCbtrEDp8pxnHH9a1kl08QWl9bajOb0A4Maj5c5G0sTxj+tVX0q3sIXFl4usPOdfmRgSpOcglsd+nbqabFCbCP7bIdLuY7s/dLowJA6bRwMYznjIoAuR3jxOwuNaeC5lZm3+X5vTjJODjiqcGs3Je30nTr+J4rhhGJpdP5yc46gt1yPrT7e2n1BkuLe1it4GP33kUKjA85IOAOcY9qn/tDU4Lpxf6/amONXJjt8AOwU5jyFwM9jnjNAEN7/AGlAxtNWvdRhFqMBUthuKD/aB6enXoKzbNLY3IVPCuoXlzKmIzdykJKSflbHc9+vUVsaDF4pkt7ibRttnbXSgtdXT5xjPCs31JJxziq1zbaebiU+LfFMuoFUBQWWX8tuuScbeBxx60AXLfRvEFhDs1PWLLw3pzNmWKBgkhJP3QRkkHrn3NWrS6twZLTwJpMt/qAId9S1CMFWAPJBb8PSqtnBo0bW9xZ6Vqmt3YXdALlcInGQTjPr3rTvXvrpI7bxfqflM20to2lRFi6H+FypzzjjkUANS1s7XxAJJHHiPxRIqq9u7gpakL8xJ6YHp9KtRRJeb7u6dbeeKTF3rLouQ46wwq3QjgA49cVZMMmnxeZaafaeGNMK4kvZXXz2BAAC8HBwO5zxVrRbC0hEf9g6dNMIwdmo3znYSerKpOTnrkAdetAB4b097q8GoRNMkETOq3Mw/wBIvMnJ8zIGFBGAMdPSuupkSyLEBNJ5j92C4/Sn0ALRR35FFABn6UDrRQOtAAetIc446/SlPWigDF1rSre9tZBqWpTxWzYMiI4VTj8M/lXATT/D/Sr6aH+zLiURHK3DFipYjnaCe2R2/lXqVxbW86lbiFJAxBKsMgkVyfiDUbuyhWXTfCS3wwxLFFJUEcnGD+VAHM6Zr+nXUhhsPBq3cgyjFpBukAXhiCMYPr9cVWmvE1R2Ft4KihjjDqxw6Yz1JwBxnFb1gPiDqUSqottKWQb/AD2iT5R2TAyfz9aNW0i6j0uf/hIPGyxb8s8cSgK/qNoOT+FAGJDodvBb+Z4thj0u0QoI7FBzcNjj5s+x71n6hpEd0RHo3hi+LyE7ZLgs2V4wTjHBAI5q2E8PXF2Ps2oeILl5ICsk8CfI5wOBu5H/ANapYIp204XutapfabZBwEE07PLKe67eh789s0ANi0vSNLtpX8R63JK8bYa2sSWEZHG3POOPTtmptL8QxX9zOfCvhq2SJAMySqHLJnktk4UfrVm0tbK4097fQ/D9xqcZGGlvZtkeSO4z196rN4fsLCRV8QeJLKxtkRWWysWyWHH4nO3GecmgDegTxyFi83UNLsrVwzO+1AVxjA449fXpVPSLK7gmmurPxfo/n3LM08nlqXk5P8ROfX8qz7YeESbpd+raqiHcFWMjbuByVHGe2eK0LLSdADRrbeBL+dWG3zZ41AHYk5PFAGrNeRRaMunpdjxLeXEu6Npo/NiQgg/MV6ACursI7mOyjW+ljknx83lJtRf9kD0HTmqOnWt9bag8UUVjaaVGo8mGBD5jEjnd2X8K1+9ABR2ooxmgA70YoooAKB1opRQAh60UGgUAFRSJKXUpKEQdVxyf8Kl7daKAOS1Xwnpcga71LW9QiUElyLvYuD2wO3tWfBF4T0mTGjaRNq94IyF8uJpcjGRlm+UA+tdw1tA64eGNgOxUEU3ZJGdltFEibeD0we3GOlAHFxt45vm8qys7TQbaP7i4VvwPqPoBTZfDWnaTFNc6rq1rLrdwCY5b5x5Ybr9z611j2N7cSKZ7940UEFLcbdx9SaY/hzSJHZ57GOd2JLPKN5P1JoA5O4t9GMTtr3iC41cKpxbwKSucZyirx3p9l/YsLtPpHg+8mxko5jADkDOcMeldtBaW9tEkVtBHGiDCqqgAD0qYDHHGPagDFl/tv7IJdLstOtZZBuaOfOR06lcc1o28d8JWa8nhZCThI4yMDtyTyfw71ZxRjmgAxzS0Ud6AD3o5ooxQAUUUdqAClHWkpR1oATvRntS8ZpOPegAzR2o44460cZoAOaMUZFHGM4oAT6UvtzRken60Z4oAKPxoyCOlHHpQAfjR2o46UcelABRijPOOfzoz9aACijIz0pc0AJRnijj3/Ojj070AFKOtJkY6UoIz0oA//9k=\",\"firma\":\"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\"},\"ubicacion\":{\"codigo_postal\":\"20350\",\"ubigeo_reniec\":\"190403\",\"ubigeo_inei\":\"200403\",\"ubigeo_sunat\":\"200403\"}}},\"meta\":{\"version\":\"3.0.0\",\"timestamp\":\"2026-09-04T02:57:46.697Z\",\"request_id\":\"req_f9ubt0ytrwj\",\"server\":\"cluster-aws-pe-secure-01\"},\"consulta-pe\":{\"poweredBy\":\"Intermediario Consulta Pe v3\",\"Origin\":\"Remote Provider\",\"userPlan\":{\"tipo\":\"creditos\",\"creditosRestantes\":57,\"consultasDisponibles\":null,\"consultasUsadas\":null}},\"disclaimer\":\"Información obtenida de fuentes públicas. El uso de estos datos es responsabilidad exclusiva del cliente según Ley 29733.\"}', '2026-09-03 21:57:56');
INSERT INTO `reniec_cache` (`dni`, `raw_json`, `created_at`) VALUES
('43977207', '{\"success\":true,\"data\":{\"message\":\"found data\",\"result\":{\"nuDni\":\"43977207\",\"apCasada\":\"\",\"apePaterno\":\"COSCOL\",\"apeMaterno\":\"LLATAS\",\"preNombres\":\"WILMER\",\"nuFicha\":\"\",\"nuImagen\":\"89427857\",\"feNacimiento\":\"12/09/1986\",\"estatura\":\"160\",\"sexo\":\"MASCULINO\",\"estadoCivil\":\"SOLTERO\",\"gradoInstruccion\":\"SECUNDARIA COMPLETA\",\"feEmision\":\"23/08/2019\",\"feInscripcion\":\"03/01/2005\",\"nomPadre\":\"ELIO\",\"nomMadre\":\"FRAXILA\",\"pais\":\"\",\"departamento\":\"AMAZONAS\",\"provincia\":\"BAGUA\",\"distrito\":\"LA PECA\",\"pad\":\"\",\"depaDireccion\":\"ANCASH\",\"provDireccion\":\"SANTA\",\"distDireccion\":\"NUEVO CHIMBOTE\",\"feCaducidad\":\"23/08/2027\",\"donaOrganos\":\"NO\",\"observacion\":\"\",\"feRestriccion\":\"\",\"deRestriccion\":\"NINGUNA\",\"desDireccion\":\"AA.HH. VISTA AL MAR II MZ. M LT. 24\",\"gpVotacion\":\"\",\"telefono\":\"\",\"email\":\"\",\"multasElectorales\":\"\",\"multaAdmin\":\"\",\"feActualizacion\":\"\",\"docSustento\":\"\",\"nuDocSustento\":\"\",\"nuDocDeclarante\":\"\",\"vinculoDeclarante\":\"\",\"tipoDeclarante\":\"\",\"coTipoDocPadre\":\"\",\"coTipoDocMadre\":\"\",\"nuDocPadre\":\"\",\"nuDocMadre\":\"\",\"feFallecimiento\":\"\",\"cancelacion\":\"\",\"nomDeclarante\":\"\",\"digitoVerificacion\":\"2\",\"imagenes\":{\"foto\":\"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\",\"huella_izquierda\":\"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\",\"huella_derecha\":\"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\",\"firma\":\"iVBORw0KGgoAAAANSUhEUgAAAfQAAAD4AQMAAAAgrYYGAAAABlBMVEX///8AAABVwtN+AAADNUlEQVR42u2Zz2vUUBDHJ9mQ7KHsRnpZdXHTmyfZYwVxIwj+B+JFqH+AoOJFEM1CD+JF/wAFb/4D/gEp7aEHkf0T4rKHPcbiIV2SPPOyv1J9ZfNmLILMhzYbsv32zbxMZua9ADAMwzAMwzAMwzAMwzAMwzAMwzBVGurL4sV+Pb2pvGqADRS9fXAnoHjVg0ZEGb8HuUvR3wbxhqJ/DnBE0BsjAIr/ZghwQtBbxKB0Fr/Y8aU2JehzeQjwere+q0p9d2kDUp/Ig4/X94n2y6kTBH1EG98Aml6GP8n/pR0BTm8tdKZPGx9rv9B4jFX65uIzRepXoe/h9K5GHF3E/KVEvUfUJ0S9D38n/rH6efiH5Q9GH2s4chH2r8DZb0SLJJb/o/lvE/WjYTRPXjXmX5FjTO+6W7uHUP1ZNP2xTkII+1/BHsn/rozgRDqCs18Elyj2WzpJQBk/aQyNZr0+Rh1/Llwt/cDqE7hCqD9RMf+78BXrf+F5cf/d7VprGFNVPuWDOw0CbPyW7KLvX2KJFmxBBnCM9R/gMEyL/7G5mT0v/4xW9beJWj8mCfiJtTmQVfoTA4L0/bKOautzw/zkWy+H4byQ6Puf7MeeU3zTL7/s6Pv/4GnnBtxd1EFfV+/OenDvSw7DCPn8iBmMYlG0wWUj/US3pHTnH4N35TrMCJH16+jxfCsAW//ytGzEOj7Sfrk5EshiQKq/7WcEfe5DHGvrq+3n6009sCL/2E75yGTbcWoNsg3Tp1hrDSp3XJja8deoBsxYP38WWWsYgPTh7f3LHmgz+KDoJDUQ6/ip8ez84b+REfu3SeX8WF9vRzFt/JBof/XSRF+f+rTx8z5NL7aIHfnAPhPL2rS/rc9biPn/2afdv6ySEk4xE9BbR5CDiZ9pX2MlrspPrd+Xopr594C4fxQR99/GrUoBQegHOxFl/BymHdr6eWbT9GInPLuTpde/ezC5VXcrRl3fskZIyADF6sNJV6f64xcd6+ni/YeLs79w/Bp+/qXvYyOuVQzO2z8UzXaxivI2roKV76/ku4ssfBS0P3+cIPT5TB6/h3s3jYf7iPvX0sg/Khyg0QiAYRiGYRjmv+UXiJKzcFmyf0kAAAAASUVORK5CYII=\"},\"ubicacion\":{\"codigo_postal\":\"02710\",\"ubigeo_reniec\":\"010201\",\"ubigeo_inei\":\"010206\",\"ubigeo_sunat\":\"021809\"}}},\"meta\":{\"version\":\"3.0.0\",\"timestamp\":\"2026-09-01T18:05:48.755Z\",\"request_id\":\"req_w6sn209qfa\",\"server\":\"cluster-aws-pe-secure-01\"},\"consulta-pe\":{\"poweredBy\":\"Intermediario Consulta Pe v3\",\"Origin\":\"Remote Provider\",\"userPlan\":{\"tipo\":\"creditos\",\"creditosRestantes\":87}},\"disclaimer\":\"Información obtenida de fuentes públicas. El uso de estos datos es responsabilidad exclusiva del cliente según Ley 29733.\"}', '2026-09-01 13:05:50');
INSERT INTO `reniec_cache` (`dni`, `raw_json`, `created_at`) VALUES
('43977208', '{\"success\":true,\"data\":{\"message\":\"found data\",\"result\":{\"nuDni\":\"43977208\",\"apCasada\":\"\",\"apePaterno\":\"QUISPE\",\"apeMaterno\":\"RAMIREZ\",\"preNombres\":\"YONY NORBER\",\"nuFicha\":\"\",\"nuImagen\":\"86824514\",\"feNacimiento\":\"08/12/1986\",\"estatura\":\"169\",\"sexo\":\"MASCULINO\",\"estadoCivil\":\"CASADO\",\"gradoInstruccion\":\"SECUNDARIA COMPLETA\",\"feEmision\":\"16/03/2022\",\"feInscripcion\":\"03/01/2005\",\"nomPadre\":\"SEGUNDO MIGUEL\",\"nomMadre\":\"BETHY MARILU\",\"pais\":\"\",\"departamento\":\"AMAZONAS\",\"provincia\":\"BAGUA\",\"distrito\":\"LA PECA\",\"pad\":\"\",\"depaDireccion\":\"AMAZONAS\",\"provDireccion\":\"BAGUA\",\"distDireccion\":\"BAGUA\",\"feCaducidad\":\"07/03/2027\",\"donaOrganos\":\"NO\",\"observacion\":\"\",\"feRestriccion\":\"\",\"deRestriccion\":\"NINGUNA\",\"desDireccion\":\"JR. AYACUCHO 1330\",\"gpVotacion\":\"\",\"telefono\":\"\",\"email\":\"\",\"multasElectorales\":\"\",\"multaAdmin\":\"\",\"feActualizacion\":\"\",\"docSustento\":\"\",\"nuDocSustento\":\"\",\"nuDocDeclarante\":\"\",\"vinculoDeclarante\":\"\",\"tipoDeclarante\":\"\",\"coTipoDocPadre\":\"\",\"coTipoDocMadre\":\"\",\"nuDocPadre\":\"\",\"nuDocMadre\":\"\",\"feFallecimiento\":\"\",\"cancelacion\":\"\",\"nomDeclarante\":\"\",\"digitoVerificacion\":\"1\",\"imagenes\":{\"foto\":\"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\",\"huella_izquierda\":\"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\",\"huella_derecha\":\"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\",\"firma\":\"iVBORw0KGgoAAAANSUhEUgAAAfQAAADAAQMAAADIhAPGAAAABlBMVEX///8AAABVwtN+AAADCUlEQVR42u2YsY7TQBCGd23jWJGJLKoUSGxBQemS0k9ATUHhgoLynuC0Ei+ATrqKJo8APABaXUNJCmowEgUdlohEFPkc4tjns9fZeGY3XIH2L+60ib7M7HhmdryEWFlZWVlZWZ1c8+NfO4Y/P8o/RvOBqX3RXeRofsu6qwQdkkncXb3E+591FymavzaMX6EOJojvZRzF258HZimZdh2gnmH+Bmie52bxzzD+Db+n4qT1i5bbC5kT3nX/cXsrj9y1fR9mWMlH9b+pLt8v37LA8ut+4UZYnqGa+ZBPoKFT8E31bQ5FA8KnNeNx7frxIIaVvDiUDXCemuZvs+9t0ksHMC99sGZIfnssmwB8aLj/WIoDlk+gniv4c4U7QN7NmtSLYPPLwP7V4XKC8t6CgPJGxU9KVPgG/PSJ2fNnxZHDGMA/zWBxU/FnvF/zHDn/fRdg04f4/fAQdfJmbJiQerXD2/rlC0g3kux77TrTqr8JwZWvzJeulLocx4ftmVcHzkHOv2zQxnHz99pv/U919h9LG99i87doNuEApyCJTyNiUr9UngJ9pH2xNrLv8JsHWNKbT/DzQ347N4U4+x76ldWRDt+8TWQBuD2Q+aC1PQd2wT5fKk9TaPyyJvMTrf2H8rGXYu1LXwgsz5sevDcsqPQ2g3l/4btqGMs+mZ/vHQ5qH+gVc4nO/ndNvDLssOeBDv/g4l6VyPT12x8zohG/cB1Up5AffPz9Qsf+r/vTZNc3/jz7sno1yh9qcMnlz3BFNg9zshjl++dDvNz9mX1gb8TSvWZVLvsbtP+UsM/vAKOL8vkJkmXKijyq+Lb0XVgD+wf3j3NDPjbk64dQar8/prDOobz/qTs50/a/tvwo0eQdfor4EUDtQO5/cKqmj1lvFMPlb9DhI03/C+Cbx9j9S969BgHyq+oNxrD+zsx4mpnxjjhyGzamcJA+uPvXDTr9Br/vm/B0kLAlii+Q3XPgP8d1z8H8l9DUhN8yX+B46XEF394b7f/TV7Pza7kiVlZWVlZWVlZWVlZW/6f+As/JjcYKMuobAAAAAElFTkSuQmCC\"},\"ubicacion\":{\"codigo_postal\":\"01720\",\"ubigeo_reniec\":\"010201\",\"ubigeo_inei\":\"010206\",\"ubigeo_sunat\":\"010201\"}}},\"meta\":{\"version\":\"3.0.0\",\"timestamp\":\"2026-08-30T20:03:04.981Z\",\"request_id\":\"req_c4q5ub5lzrn\",\"server\":\"cluster-aws-pe-secure-01\"},\"consulta-pe\":{\"poweredBy\":\"Intermediario Consulta Pe v3\",\"Origin\":\"Remote Provider\",\"userPlan\":{\"tipo\":\"creditos\",\"creditosRestantes\":97}},\"disclaimer\":\"Información obtenida de fuentes públicas. El uso de estos datos es responsabilidad exclusiva del cliente según Ley 29733.\"}', '2026-08-30 15:03:06');
INSERT INTO `reniec_cache` (`dni`, `raw_json`, `created_at`) VALUES
('43977209', '{\"success\":true,\"data\":{\"message\":\"found data\",\"result\":{\"nuDni\":\"43977209\",\"apCasada\":\"\",\"apePaterno\":\"OLIVERA\",\"apeMaterno\":\"ROJAS\",\"preNombres\":\"KATHERINE\",\"nuFicha\":\"\",\"nuImagen\":\"85852134\",\"feNacimiento\":\"28/11/1986\",\"estatura\":\"160\",\"sexo\":\"FEMENINO\",\"estadoCivil\":\"CASADO\",\"gradoInstruccion\":\"SUPERIOR COMPLETA\",\"feEmision\":\"15/05/2019\",\"feInscripcion\":\"03/01/2005\",\"nomPadre\":\"ASECIO\",\"nomMadre\":\"NOEMI\",\"pais\":\"\",\"departamento\":\"AMAZONAS\",\"provincia\":\"BAGUA\",\"distrito\":\"LA PECA\",\"pad\":\"\",\"depaDireccion\":\"LIMA\",\"provDireccion\":\"LIMA\",\"distDireccion\":\"LIMA\",\"feCaducidad\":\"14/02/2027\",\"donaOrganos\":\"NO\",\"observacion\":\"\",\"feRestriccion\":\"\",\"deRestriccion\":\"NINGUNA\",\"desDireccion\":\"CALLE TEODORO CARDENAS 226 DPTO 1604URB SANTA BEATRIZ\",\"gpVotacion\":\"\",\"telefono\":\"\",\"email\":\"\",\"multasElectorales\":\"\",\"multaAdmin\":\"\",\"feActualizacion\":\"\",\"docSustento\":\"\",\"nuDocSustento\":\"\",\"nuDocDeclarante\":\"\",\"vinculoDeclarante\":\"\",\"tipoDeclarante\":\"\",\"coTipoDocPadre\":\"\",\"coTipoDocMadre\":\"\",\"nuDocPadre\":\"\",\"nuDocMadre\":\"\",\"feFallecimiento\":\"\",\"cancelacion\":\"\",\"nomDeclarante\":\"\",\"digitoVerificacion\":\"9\",\"imagenes\":{\"foto\":\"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\",\"huella_izquierda\":\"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\",\"huella_derecha\":\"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\",\"firma\":\"iVBORw0KGgoAAAANSUhEUgAAAfQAAADFAQMAAACYSZJ1AAAABlBMVEX///8AAABVwtN+AAAEaElEQVR42u2azW7TShTHzzhWbF1FjZdZhFw/QpdGQjTwFqxgybJ3B4h7mQtddMEivEGXPASVrApBl30D3KqLLt3eCNzKia9nbCdxa8dzzpAFyLNIbKc//+fjzPkYFaBtbWtb29r2K7ZO/U/Jy71m3qj95Q1Yvgbf4QBeM2/W/fA6MawfdP0OP4LrfzmZf305Bth/RuWtN076eTOi8oMbuYLNA6jhg4/yazKm8f3rbORX2zR+9zg3QZtk1GxeXD0k6W+dFVenJH47KK4uOGVPxstLn6Dfmy4u5y5Bf2fVEPD6ncOVmwmeN6crN8d43puo+If6Nl+9GaH1rSuM2F1+cLJ6d4nu/j/l3mD1WZkHjuS709JtjNUfTEBr/p6WOzwf43j2CrT0uxe3gqiL4weBnr47BkeHT/duOWhNUHwnXX1bQ98MAXwNfnCglw4J11fOOjyU/iFWsMyzKdZllXkjXCZPFN4M9Po/uLt25xj+T9HvM5LXzrIu8TEseb0hRj9en9I28i/yb5vGs7DwGhrxA9KXODTekMvv3AqBhPzNJfKF+Tyg8StmwwK1AFTd/xew5agNxagMlqHyCpR4e9n5hGvMv9Gct6zh52D6yxUYE/RtDlFxHdHqp116/13oZ7uAPH+jpfk0vaeSTyfP57k74qTxy8fsLan/McvdUHd1H6jwUb6LQjBFt+0PNPuVbiTI3KHho/Wh54PFRBVpN0eCyv2Xf40S5PznvqK/uB02evKq+U/33pZMHRx38S41Xm4281PuCsOm5LVan0WL2Yhx9UtWLcZhETWHzZ64Qr8brDyPMHziLKMAzz44Sn+//OP9ZURVzH/kIqQJsCevuucGrv71SynHZP9xD1e/y3OH68WZXBI6uPEzOeXjXNS+Yfdw9hNKueNtsMXW+RpFn3B8JA02LjZNGEc4PpYGOOtmriQImr142T/MMgN6JFLRi529w5mL3D9Zz0+4iCLNm+8uv5dPg88+Azc5mj/Kp8F0gJ2N8frZedXc6QSdL98sPC8MgKfpZzBzPZ8w/igrHt9fiLzfwfNxxhxdu7O/+RzPz3rSc5zyYboULp6Hd9k0PMv8P97/+nLWIjkMT6EMu82fyBPTm7x2wetf9YQNZ9kjf4Iff/JODmAiyt7/nhPyj4NFwcyGBwT+3OJ52mUknMDPuJmHj94VYf3TARRnrrsnJP4MdqTXsrhP4hMb+nMG/ShUKQFYxTPhu7//AZO/iDz0xQAuR7T5E2j69NRBnUPdamINhvT6U0ZiV4fXq39lWIo1XmuplkAb6j9o6lv6+k2Vy0bHv6X65jV/5evxps6wPNUlqNe3dXhP9QyrXt/R4bnqGdaG7CdUdF81vJrtr++/p8EbzYXzen1fr/+m8gFO/frr6FvKS7AZ+3GaD07WtuHaf+xo1neV3U81H2uOf6wcQTYz/1F+gkPld/X0Gai6jxr9QE9f2J6nwZuai2KpD8Ggh656fqbugSv56U/Iv3xoW9va1ra2/cbtf/XIBgA2NIdDAAAAAElFTkSuQmCC\"},\"ubicacion\":{\"codigo_postal\":\"15001\",\"ubigeo_reniec\":\"010201\",\"ubigeo_inei\":\"010206\",\"ubigeo_sunat\":\"150101\"}}},\"meta\":{\"version\":\"3.0.0\",\"timestamp\":\"2026-08-29T23:25:12.549Z\",\"request_id\":\"req_kulbp9q9hq\",\"server\":\"cluster-aws-pe-secure-01\"},\"consulta-pe\":{\"poweredBy\":\"Intermediario Consulta Pe v3\",\"Origin\":\"Remote Provider\",\"userPlan\":{\"tipo\":\"creditos\",\"creditosRestantes\":111}},\"disclaimer\":\"Información obtenida de fuentes públicas. El uso de estos datos es responsabilidad exclusiva del cliente según Ley 29733.\"}', '2026-08-29 18:25:14');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `roles`
--

CREATE TABLE `roles` (
  `id_rol` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED DEFAULT NULL,
  `codigo` varchar(60) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nombre` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `descripcion` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `es_sistema` tinyint(1) NOT NULL DEFAULT '0',
  `estado` tinyint(1) NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `rol_permiso`
--

CREATE TABLE `rol_permiso` (
  `rol_id` bigint UNSIGNED NOT NULL,
  `permiso_id` bigint UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `saas_config`
--

CREATE TABLE `saas_config` (
  `id` bigint UNSIGNED NOT NULL,
  `clave` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `valor` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `tipo` enum('STRING','INT','DECIMAL','BOOL','JSON','DATE') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'STRING',
  `descripcion` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `saas_config`
--

INSERT INTO `saas_config` (`id`, `clave`, `valor`, `tipo`, `descripcion`, `updated_at`) VALUES
(1, 'APP_NAME', 'CLINEXA', 'STRING', 'Nombre de la plataforma', '2026-08-17 11:25:09'),
(2, 'DEFAULT_TIMEZONE', 'America/Lima', 'STRING', 'Zona horaria por defecto', '2026-08-17 11:25:09'),
(3, 'TRIAL_DAYS', '15', 'INT', 'Duración del periodo de prueba', '2026-08-17 11:25:09'),
(4, 'SESSION_TIMEOUT_MIN', '30', 'INT', 'Tiempo de sesión', '2026-08-17 11:25:09'),
(5, 'PASSWORD_MIN_LENGTH', '8', 'INT', 'Longitud mínima de contraseña', '2026-08-17 11:25:09');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `salud_mental_aplicaciones`
--

CREATE TABLE `salud_mental_aplicaciones` (
  `id_aplicacion` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `paciente_id` bigint UNSIGNED NOT NULL,
  `atencion_id` bigint UNSIGNED NOT NULL,
  `profesional_id` bigint UNSIGNED NOT NULL,
  `instrumento_id` bigint UNSIGNED NOT NULL,
  `puntaje` decimal(10,2) DEFAULT NULL,
  `resultado_texto` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `interpretacion_profesional` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `respuestas_json` json DEFAULT NULL,
  `fecha` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `salud_mental_examen_mental`
--

CREATE TABLE `salud_mental_examen_mental` (
  `id_examen_mental` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `atencion_id` bigint UNSIGNED NOT NULL,
  `profesional_id` bigint UNSIGNED NOT NULL,
  `contexto` enum('PSICOLOGIA','PSIQUIATRIA') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `apariencia` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `actitud_conducta` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `nivel_conciencia` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `orientacion` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `atencion_concentracion` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `memoria` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `lenguaje` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `pensamiento_curso` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `pensamiento_contenido` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `percepcion` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `estado_animo` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `afecto` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `psicomotricidad` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `juicio` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `insight` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `riesgo_suicida` enum('NO_EVALUADO','BAJO','MODERADO','ALTO','INMINENTE') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'NO_EVALUADO',
  `detalle_riesgo` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `fecha` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `salud_mental_instrumentos`
--

CREATE TABLE `salud_mental_instrumentos` (
  `id_instrumento` bigint UNSIGNED NOT NULL,
  `codigo` varchar(60) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nombre` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `version` varchar(60) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tipo` enum('PSICOLOGICO','PSIQUIATRICO','AMBOS') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'AMBOS',
  `descripcion` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `estado` tinyint(1) NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `sedes`
--

CREATE TABLE `sedes` (
  `id_sede` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `uuid` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `codigo` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nombre` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `direccion` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `telefono` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `correo` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `foto_sede` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ubigeo` varchar(6) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `principal` tinyint(1) NOT NULL DEFAULT '0',
  `estado` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `sedes`
--

INSERT INTO `sedes` (`id_sede`, `clinica_id`, `uuid`, `codigo`, `nombre`, `direccion`, `telefono`, `correo`, `foto_sede`, `ubigeo`, `principal`, `estado`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, '77696967-a00d-11f1-aad5-38d57a7cd4ba', 'SED-001', 'Hospital La Caleta', 'Malecon Grau Sn Urbanizacion La Caleta Chimbote Santa Ancash', '123456789', 'wilmercoscol@gmail.com', NULL, NULL, 1, 1, '2026-08-24 17:45:12', '2026-09-05 23:59:44', NULL),
(3, 3, '49751ad1-a3e0-11f1-aad5-38d57a7cd4ba', 'SED-TEST-K', 'Sede San Juan De Lomas', 'Av San Marcos 1234', '969399920', 'khaterine@test.com', '/Clinica_Saas/public/uploads/logos/clinica_3_178...png', NULL, 1, 1, '2026-08-29 14:31:52', '2026-09-06 16:10:25', NULL),
(4, 3, 'dc4ff70c-aa25-11f1-aad5-38d57a7cd4ba', 'SED-002', 'Sede La Molina', 'Av Arriola Bajo 562', '951425635', 'correalero@gmail.com', '/Clinica_Saas/public/uploads/logos/sede_3_1788728903.png', NULL, 0, 1, '2026-09-06 14:05:01', '2026-09-06 16:38:51', NULL),
(5, 3, '16d59072-aa28-11f1-aad5-38d57a7cd4ba', 'SED-003', 'Sede Del Urigancho', 'Avenica Pallares 356', '856963544', 'eldos@gmail.com', '/Clinica_Saas/public/uploads/logos/sede_3_1788725691.png', NULL, 0, 1, '2026-09-06 14:20:58', '2026-09-06 15:14:51', NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `servicios`
--

CREATE TABLE `servicios` (
  `id_servicio` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `sede_id` bigint UNSIGNED NOT NULL,
  `area_id` bigint UNSIGNED NOT NULL,
  `codigo` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nombre` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `tipo` enum('CONSULTA_EXTERNA','EMERGENCIA','HOSPITALIZACION','LABORATORIO','FARMACIA','IMAGENES','PROCEDIMIENTO','OTRO') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `tipo_formulario_atencion` enum('GENERAL','ODONTOLOGIA','PSICOLOGIA','PSIQUIATRIA') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'GENERAL',
  `estado` tinyint(1) NOT NULL DEFAULT '1',
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `servicios`
--

INSERT INTO `servicios` (`id_servicio`, `clinica_id`, `sede_id`, `area_id`, `codigo`, `nombre`, `tipo`, `tipo_formulario_atencion`, `estado`, `deleted_at`) VALUES
(1, 3, 3, 1, 'S1', 'Medicina General', 'CONSULTA_EXTERNA', 'GENERAL', 1, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `sesiones_usuario`
--

CREATE TABLE `sesiones_usuario` (
  `id_sesion` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED DEFAULT NULL,
  `usuario_id` bigint UNSIGNED NOT NULL,
  `token_hash` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `ip` varchar(45) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `request_id` varchar(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `fecha_inicio` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `fecha_fin` datetime DEFAULT NULL,
  `activa` tinyint(1) NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `sexo`
--

CREATE TABLE `sexo` (
  `id_sexo` int NOT NULL,
  `nombre` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `sexo`
--

INSERT INTO `sexo` (`id_sexo`, `nombre`) VALUES
(1, 'Masculino'),
(2, 'Femenino');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `signos_vitales`
--

CREATE TABLE `signos_vitales` (
  `id_signo_vital` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `sede_id` bigint UNSIGNED NOT NULL,
  `atencion_id` bigint UNSIGNED NOT NULL,
  `peso` decimal(6,2) DEFAULT NULL,
  `talla` decimal(5,2) DEFAULT NULL,
  `imc` decimal(5,2) DEFAULT NULL,
  `temperatura` decimal(4,1) DEFAULT NULL,
  `presion_sistolica` smallint DEFAULT NULL,
  `presion_diastolica` smallint DEFAULT NULL,
  `frecuencia_cardiaca` smallint DEFAULT NULL,
  `frecuencia_respiratoria` smallint DEFAULT NULL,
  `saturacion_oxigeno` decimal(5,2) DEFAULT NULL,
  `glucosa` decimal(8,2) DEFAULT NULL,
  `dolor_escala` tinyint UNSIGNED DEFAULT NULL,
  `registrado_por` bigint UNSIGNED DEFAULT NULL,
  `fecha_registro` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `solicitudes_transfusion`
--

CREATE TABLE `solicitudes_transfusion` (
  `id_solicitud` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `sede_id` bigint UNSIGNED NOT NULL,
  `atencion_id` bigint UNSIGNED NOT NULL,
  `profesional_id` bigint UNSIGNED NOT NULL,
  `tipo_componente` enum('SANGRE_TOTAL','PAQUETE_GLOBULAR','PLASMA','PLAQUETAS','CRIOPRECIPITADO') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `cantidad_unidades` smallint UNSIGNED NOT NULL DEFAULT '1',
  `prioridad` enum('NORMAL','URGENTE','EMERGENCIA') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'NORMAL',
  `motivo` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `estado` enum('SOLICITADA','RESERVADA','ATENDIDA','CANCELADA') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'SOLICITADA',
  `fecha_solicitud` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `suscripciones`
--

CREATE TABLE `suscripciones` (
  `id_suscripcion` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `plan_id` bigint UNSIGNED NOT NULL,
  `estado` enum('TRIAL','ACTIVE','PAST_DUE','SUSPENDED','CANCELLED','EXPIRED') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'TRIAL',
  `trial_started_at` datetime DEFAULT NULL,
  `trial_ends_at` datetime DEFAULT NULL,
  `started_at` datetime DEFAULT NULL,
  `ends_at` datetime DEFAULT NULL,
  `billing_cycle` enum('MONTHLY','YEARLY') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'MONTHLY',
  `auto_renew` tinyint(1) NOT NULL DEFAULT '1',
  `cancelled_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `suscripciones`
--

INSERT INTO `suscripciones` (`id_suscripcion`, `clinica_id`, `plan_id`, `estado`, `trial_started_at`, `trial_ends_at`, `started_at`, `ends_at`, `billing_cycle`, `auto_renew`, `cancelled_at`, `created_at`, `updated_at`) VALUES
(1, 3, 1, 'ACTIVE', NULL, NULL, NULL, '2026-09-29 14:33:26', 'MONTHLY', 1, NULL, '2026-08-29 14:31:52', '2026-09-01 14:33:26');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `suscripcion_consumos`
--

CREATE TABLE `suscripcion_consumos` (
  `id_consumo` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `suscripcion_id` bigint UNSIGNED NOT NULL,
  `periodo` char(7) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `usuarios` int UNSIGNED NOT NULL DEFAULT '0',
  `profesionales_salud` int UNSIGNED NOT NULL DEFAULT '0',
  `pacientes` bigint UNSIGNED NOT NULL DEFAULT '0',
  `sedes` int UNSIGNED NOT NULL DEFAULT '0',
  `almacenamiento_mb` decimal(14,2) NOT NULL DEFAULT '0.00',
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `suscripcion_historial`
--

CREATE TABLE `suscripcion_historial` (
  `id_historial` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `suscripcion_id` bigint UNSIGNED NOT NULL,
  `plan_anterior_id` bigint UNSIGNED DEFAULT NULL,
  `plan_nuevo_id` bigint UNSIGNED DEFAULT NULL,
  `estado_anterior` varchar(30) DEFAULT NULL,
  `estado_nuevo` varchar(30) NOT NULL,
  `motivo` varchar(255) DEFAULT NULL,
  `cambiado_por` bigint UNSIGNED DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `system_backups`
--

CREATE TABLE `system_backups` (
  `id_backup` int NOT NULL,
  `fecha_backup` datetime NOT NULL,
  `tipo` enum('AUTOMATICO','MANUAL') DEFAULT 'AUTOMATICO',
  `estado` enum('EXITOSO','FALLIDO','PROGRAMADO') NOT NULL,
  `archivo` varchar(255) DEFAULT NULL,
  `detalles` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `system_backups`
--

INSERT INTO `system_backups` (`id_backup`, `fecha_backup`, `tipo`, `estado`, `archivo`, `detalles`, `created_at`) VALUES
(1, '2026-08-29 02:15:00', 'AUTOMATICO', 'EXITOSO', NULL, NULL, '2026-09-01 21:43:34'),
(2, '2026-08-30 02:00:00', 'AUTOMATICO', 'PROGRAMADO', NULL, NULL, '2026-09-01 21:43:34'),
(3, '2026-08-25 02:00:00', 'AUTOMATICO', 'FALLIDO', NULL, NULL, '2026-09-01 21:43:34');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tamano_equipo`
--

CREATE TABLE `tamano_equipo` (
  `id_tamano_equipo` bigint UNSIGNED NOT NULL,
  `codigo` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nombre` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `tamano_equipo`
--

INSERT INTO `tamano_equipo` (`id_tamano_equipo`, `codigo`, `nombre`, `activo`) VALUES
(1, '1', 'Solo yo', 1),
(2, '2-5', 'De 2 a 5 profesionales', 1),
(3, '6-20', 'De 6 a 20 profesionales', 1),
(4, '21+', 'Más de 20 profesionales ', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tarifas_procedimiento`
--

CREATE TABLE `tarifas_procedimiento` (
  `id_tarifa` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `procedimiento_id` bigint UNSIGNED NOT NULL,
  `financiador_id` bigint UNSIGNED DEFAULT NULL,
  `precio` decimal(12,2) NOT NULL,
  `vigencia_desde` date NOT NULL,
  `vigencia_hasta` date DEFAULT NULL,
  `estado` tinyint(1) NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tipos_documento_gestion`
--

CREATE TABLE `tipos_documento_gestion` (
  `id_tipo_documento` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `codigo` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nombre` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `requiere_respuesta` tinyint(1) NOT NULL DEFAULT '0',
  `plazo_dias` smallint UNSIGNED DEFAULT NULL,
  `estado` tinyint(1) NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tipos_equipo_biomedico`
--

CREATE TABLE `tipos_equipo_biomedico` (
  `id_tipo_equipo` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `nombre` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `descripcion` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `estado` tinyint(1) NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tipo_documento`
--

CREATE TABLE `tipo_documento` (
  `id_tipo_documento` int NOT NULL,
  `nombre` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `tipo_documento`
--

INSERT INTO `tipo_documento` (`id_tipo_documento`, `nombre`) VALUES
(1, 'DNI'),
(2, 'CE'),
(3, 'PASAPORTE');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `transferencias_almacen`
--

CREATE TABLE `transferencias_almacen` (
  `id_transferencia` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `codigo` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `almacen_origen_id` bigint UNSIGNED NOT NULL,
  `almacen_destino_id` bigint UNSIGNED NOT NULL,
  `fecha_solicitud` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `fecha_envio` datetime DEFAULT NULL,
  `fecha_recepcion` datetime DEFAULT NULL,
  `estado` enum('SOLICITADA','APROBADA','ENVIADA','RECIBIDA','CANCELADA') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'SOLICITADA',
  `solicitado_por` bigint UNSIGNED DEFAULT NULL,
  `aprobado_por` bigint UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `transferencia_detalle`
--

CREATE TABLE `transferencia_detalle` (
  `id_detalle` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `transferencia_id` bigint UNSIGNED NOT NULL,
  `producto_id` bigint UNSIGNED NOT NULL,
  `lote_id` bigint UNSIGNED DEFAULT NULL,
  `cantidad` decimal(12,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `transfusiones`
--

CREATE TABLE `transfusiones` (
  `id_transfusion` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `solicitud_id` bigint UNSIGNED NOT NULL,
  `hemocomponente_id` bigint UNSIGNED NOT NULL,
  `fecha_inicio` datetime DEFAULT NULL,
  `fecha_fin` datetime DEFAULT NULL,
  `administrado_por` bigint UNSIGNED DEFAULT NULL,
  `reaccion_adversa` tinyint(1) NOT NULL DEFAULT '0',
  `descripcion_reaccion` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `estado` enum('PROGRAMADA','EN_CURSO','FINALIZADA','SUSPENDIDA') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'PROGRAMADA'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tratamiento_dental_sesiones`
--

CREATE TABLE `tratamiento_dental_sesiones` (
  `id_sesion_dental` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `plan_dental_id` bigint UNSIGNED NOT NULL,
  `detalle_plan_dental_id` bigint UNSIGNED DEFAULT NULL,
  `atencion_id` bigint UNSIGNED NOT NULL,
  `profesional_id` bigint UNSIGNED NOT NULL,
  `numero_sesion` smallint UNSIGNED NOT NULL,
  `procedimiento_realizado` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `evolucion` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `indicaciones` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `proxima_cita` datetime DEFAULT NULL,
  `fecha` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `triaje_emergencia`
--

CREATE TABLE `triaje_emergencia` (
  `id_triaje` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `sede_id` bigint UNSIGNED NOT NULL,
  `atencion_id` bigint UNSIGNED NOT NULL,
  `prioridad` enum('I','II','III','IV','V') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `motivo` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `fecha` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `registrado_por` bigint UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `turnos`
--

CREATE TABLE `turnos` (
  `id_turno` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `sede_id` bigint UNSIGNED NOT NULL,
  `codigo` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `descripcion` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `hora_inicio` time NOT NULL,
  `hora_fin` time NOT NULL,
  `estado` tinyint(1) NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `turnos_personal`
--

CREATE TABLE `turnos_personal` (
  `id_turno_personal` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `sede_id` bigint UNSIGNED NOT NULL,
  `codigo` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nombre` varchar(80) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `hora_inicio` time NOT NULL,
  `hora_fin` time NOT NULL,
  `estado` tinyint(1) NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `unidades_medida`
--

CREATE TABLE `unidades_medida` (
  `id_unidad` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `codigo` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nombre` varchar(80) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `estado` tinyint(1) NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id_usuario` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED DEFAULT NULL,
  `sede_id` bigint UNSIGNED DEFAULT NULL,
  `uuid` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `username` varchar(80) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `password_hash` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nombres` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `apellidos` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sexo` enum('M','F') COLLATE utf8mb4_unicode_ci DEFAULT 'M',
  `tipo_usuario` enum('SUPERADMIN','TENANT') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'TENANT',
  `estado` enum('ACTIVO','INACTIVO','BLOQUEADO','PENDIENTE') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'PENDIENTE',
  `email_verificado_at` datetime DEFAULT NULL,
  `ultimo_acceso` datetime DEFAULT NULL,
  `intentos_fallidos` smallint UNSIGNED NOT NULL DEFAULT '0',
  `bloqueado_hasta` datetime DEFAULT NULL,
  `requiere_cambio_password` tinyint(1) NOT NULL DEFAULT '0',
  `two_factor_enabled` tinyint(1) NOT NULL DEFAULT '0',
  `two_factor_secret` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `deleted_at` datetime DEFAULT NULL,
  `dni` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `foto` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id_usuario`, `clinica_id`, `sede_id`, `uuid`, `username`, `email`, `password_hash`, `nombres`, `apellidos`, `sexo`, `tipo_usuario`, `estado`, `email_verificado_at`, `ultimo_acceso`, `intentos_fallidos`, `bloqueado_hasta`, `requiere_cambio_password`, `two_factor_enabled`, `two_factor_secret`, `created_at`, `updated_at`, `deleted_at`, `dni`, `foto`) VALUES
(1, 1, 1, '776acb04-a00d-11f1-aad5-38d57a7cd4ba', 'wilmercoscol@gmail.com', 'wilmercoscol@gmail.com', '$2y$10$H6Ef/jgwR0.8GmFiEn2EK.kL.MqZ6SOLi87IG.PAvu5kF6gVMhVWO', 'Yony Norber', 'Quispe Ramirez', 'M', 'TENANT', 'ACTIVO', '2026-08-24 17:45:12', NULL, 0, NULL, 0, 0, NULL, '2026-08-24 17:45:12', '2026-08-30 15:03:17', NULL, '43977208', 'avatar_reniec_1_1788120197.jpg'),
(2, NULL, NULL, '8c9cadce-b4ec-4c2d-aac2-d745ab60666e', 'superadmin', 'dueno@clinisaas.com', '$2y$10$X4j2IuwLb4umxv0BIikBb.nZ7ZJXt6hr7oLGbfIwg/sWfSLQxVVUK', 'Wilmer', 'Coscol Llatas', 'M', 'SUPERADMIN', 'ACTIVO', NULL, NULL, 0, NULL, 0, 0, NULL, '2026-08-27 23:22:55', '2026-09-01 13:06:12', NULL, '43977207', 'avatar_reniec_2_1788285972.jpg'),
(4, 3, 3, '49754756-a3e0-11f1-aad5-38d57a7cd4ba', 'khaterine@test.com', 'khaterine@test.com', '$2y$10$AcLEVHWyKSCWym72uXSMfOXHOpKOcP.Pouh1CLiy17HlRfCdARe42', 'Katherine', 'Olivera Rojas', 'F', 'TENANT', 'ACTIVO', '2026-08-29 14:31:52', NULL, 0, NULL, 0, 0, NULL, '2026-08-29 14:31:52', '2026-08-29 19:08:05', NULL, '43977209', 'avatar_reniec_4_1788048485.jpg');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios_clinicas`
--

CREATE TABLE `usuarios_clinicas` (
  `id_usuario_clinica` bigint UNSIGNED NOT NULL,
  `usuario_id` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `es_propietario` tinyint(1) NOT NULL DEFAULT '0',
  `es_principal` tinyint(1) NOT NULL DEFAULT '0',
  `estado` enum('ACTIVO','INACTIVO','SUSPENDIDO') NOT NULL DEFAULT 'ACTIVO',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `usuarios_clinicas`
--

INSERT INTO `usuarios_clinicas` (`id_usuario_clinica`, `usuario_id`, `clinica_id`, `es_propietario`, `es_principal`, `estado`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 1, 1, 'ACTIVO', '2026-08-24 17:45:12', '2026-08-24 17:45:12');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuario_clinica_roles`
--

CREATE TABLE `usuario_clinica_roles` (
  `usuario_clinica_id` bigint UNSIGNED NOT NULL,
  `rol_id` bigint UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuario_rol`
--

CREATE TABLE `usuario_rol` (
  `clinica_id` bigint UNSIGNED DEFAULT NULL,
  `usuario_id` bigint UNSIGNED NOT NULL,
  `rol_id` bigint UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuario_sedes`
--

CREATE TABLE `usuario_sedes` (
  `usuario_id` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `sede_id` bigint UNSIGNED NOT NULL,
  `principal` tinyint(1) NOT NULL DEFAULT '0',
  `estado` tinyint(1) NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `vacunas_catalogo`
--

CREATE TABLE `vacunas_catalogo` (
  `id_vacuna` bigint UNSIGNED NOT NULL,
  `clinica_id` bigint UNSIGNED NOT NULL,
  `codigo` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nombre` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `dosis_requeridas` tinyint UNSIGNED DEFAULT '1',
  `estado` tinyint(1) NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `verificaciones_email`
--

CREATE TABLE `verificaciones_email` (
  `id_verificacion` bigint UNSIGNED NOT NULL,
  `email` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `token_hash` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `expira_en` datetime NOT NULL,
  `verificado_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `zona_horaria`
--

CREATE TABLE `zona_horaria` (
  `id_zona_horaria` bigint UNSIGNED NOT NULL,
  `codigo` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nombre` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `zona_horaria`
--

INSERT INTO `zona_horaria` (`id_zona_horaria`, `codigo`, `nombre`, `activo`) VALUES
(1, 'America/Lima', '(GMT-05:00) Lima', 1),
(2, 'America/Bogota', '(GMT-05:00) Bogotá', 1),
(3, 'America/Santiago', '(GMT-04:00) Santiago', 1),
(4, 'America/Buenos_Aires', '(GMT-03:00) Buenos Aires', 1);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `accesos_soporte_saas`
--
ALTER TABLE `accesos_soporte_saas`
  ADD PRIMARY KEY (`id_acceso`);

--
-- Indices de la tabla `alergias_catalogo`
--
ALTER TABLE `alergias_catalogo`
  ADD PRIMARY KEY (`id_alergia`),
  ADD UNIQUE KEY `uk_alg` (`clinica_id`,`nombre`);

--
-- Indices de la tabla `almacenes`
--
ALTER TABLE `almacenes`
  ADD PRIMARY KEY (`id_almacen`),
  ADD UNIQUE KEY `uk_alm` (`clinica_id`,`sede_id`,`codigo`),
  ADD KEY `fk_alm_sede` (`sede_id`);

--
-- Indices de la tabla `antecedentes_catalogo`
--
ALTER TABLE `antecedentes_catalogo`
  ADD PRIMARY KEY (`id_antecedente`),
  ADD KEY `fk_ant_clinica` (`clinica_id`);

--
-- Indices de la tabla `archivos_gestion`
--
ALTER TABLE `archivos_gestion`
  ADD PRIMARY KEY (`id_archivo`),
  ADD KEY `fk_ag_clinica` (`clinica_id`),
  ADD KEY `fk_ag_doc` (`documento_gestion_id`),
  ADD KEY `fk_ag_usr` (`archivado_por`);

--
-- Indices de la tabla `areas`
--
ALTER TABLE `areas`
  ADD PRIMARY KEY (`id_area`),
  ADD UNIQUE KEY `uk_area` (`clinica_id`,`sede_id`,`codigo`),
  ADD KEY `fk_area_sede` (`sede_id`);

--
-- Indices de la tabla `asientos_contables`
--
ALTER TABLE `asientos_contables`
  ADD PRIMARY KEY (`id_asiento`),
  ADD UNIQUE KEY `uk_ac_num` (`clinica_id`,`numero`),
  ADD KEY `fk_ac_sede` (`sede_id`);

--
-- Indices de la tabla `asiento_detalle`
--
ALTER TABLE `asiento_detalle`
  ADD PRIMARY KEY (`id_detalle`),
  ADD KEY `fk_acd_clinica` (`clinica_id`),
  ADD KEY `fk_acd_asiento` (`asiento_id`),
  ADD KEY `fk_acd_cuenta` (`cuenta_id`);

--
-- Indices de la tabla `atenciones`
--
ALTER TABLE `atenciones`
  ADD PRIMARY KEY (`id_atencion`),
  ADD UNIQUE KEY `uuid` (`uuid`),
  ADD UNIQUE KEY `uk_at_numero` (`clinica_id`,`numero_atencion`),
  ADD KEY `fk_at_sede` (`sede_id`),
  ADD KEY `fk_at_pac` (`paciente_id`),
  ADD KEY `fk_at_cita` (`cita_id`),
  ADD KEY `fk_at_serv` (`servicio_id`),
  ADD KEY `fk_at_med` (`profesional_id`),
  ADD KEY `fk_at_fin` (`financiador_id`),
  ADD KEY `idx_at_pac_fecha` (`clinica_id`,`paciente_id`,`fecha_ingreso`);

--
-- Indices de la tabla `atencion_diagnostico`
--
ALTER TABLE `atencion_diagnostico`
  ADD PRIMARY KEY (`id_atencion_diagnostico`),
  ADD KEY `fk_ad_at` (`atencion_id`),
  ADD KEY `fk_ad_dx` (`diagnostico_id`),
  ADD KEY `idx_ad_at` (`clinica_id`,`atencion_id`);

--
-- Indices de la tabla `atencion_procedimiento`
--
ALTER TABLE `atencion_procedimiento`
  ADD PRIMARY KEY (`id_atencion_procedimiento`),
  ADD KEY `fk_ap_clinica` (`clinica_id`),
  ADD KEY `fk_ap_at` (`atencion_id`),
  ADD KEY `fk_ap_proc` (`procedimiento_id`),
  ADD KEY `fk_ap_emp` (`realizado_por`);

--
-- Indices de la tabla `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD PRIMARY KEY (`id_audit`),
  ADD KEY `fk_al_sede` (`sede_id`),
  ADD KEY `fk_al_usr` (`user_id`),
  ADD KEY `idx_al_tenant_fecha` (`clinica_id`,`created_at`),
  ADD KEY `idx_al_entity` (`clinica_id`,`entity`,`entity_id`);

--
-- Indices de la tabla `cajas`
--
ALTER TABLE `cajas`
  ADD PRIMARY KEY (`id_caja`),
  ADD UNIQUE KEY `uk_caja` (`clinica_id`,`sede_id`,`codigo`),
  ADD KEY `fk_caja_sede` (`sede_id`);

--
-- Indices de la tabla `caja_sesiones`
--
ALTER TABLE `caja_sesiones`
  ADD PRIMARY KEY (`id_caja_sesion`),
  ADD KEY `fk_cs_clinica` (`clinica_id`),
  ADD KEY `fk_cs_sede` (`sede_id`),
  ADD KEY `fk_cs_caja` (`caja_id`),
  ADD KEY `fk_cs_usr` (`usuario_id`);

--
-- Indices de la tabla `camas`
--
ALTER TABLE `camas`
  ADD PRIMARY KEY (`id_cama`),
  ADD UNIQUE KEY `uk_cama` (`clinica_id`,`sede_id`,`codigo`),
  ADD KEY `fk_cama_sede` (`sede_id`),
  ADD KEY `fk_cama_hab` (`habitacion_id`);

--
-- Indices de la tabla `cama_movimientos`
--
ALTER TABLE `cama_movimientos`
  ADD PRIMARY KEY (`id_movimiento`),
  ADD KEY `fk_cmov_clinica` (`clinica_id`),
  ADD KEY `fk_cmov_hosp` (`hospitalizacion_id`),
  ADD KEY `fk_cmov_cama` (`cama_id`);

--
-- Indices de la tabla `cambios_turno_personal`
--
ALTER TABLE `cambios_turno_personal`
  ADD PRIMARY KEY (`id_cambio_turno`),
  ADD KEY `fk_ctp_clinica` (`clinica_id`),
  ADD KEY `fk_ctp_prog` (`programacion_origen_id`),
  ADD KEY `fk_ctp_emp` (`empleado_reemplazo_id`),
  ADD KEY `fk_ctp_usr` (`aprobado_por`);

--
-- Indices de la tabla `cargos`
--
ALTER TABLE `cargos`
  ADD PRIMARY KEY (`id_cargo`),
  ADD UNIQUE KEY `uk_cargo` (`clinica_id`,`codigo`);

--
-- Indices de la tabla `categorias_producto`
--
ALTER TABLE `categorias_producto`
  ADD PRIMARY KEY (`id_categoria`),
  ADD UNIQUE KEY `uk_cp` (`clinica_id`,`nombre`);

--
-- Indices de la tabla `cirugias`
--
ALTER TABLE `cirugias`
  ADD PRIMARY KEY (`id_cirugia`),
  ADD KEY `fk_cir_clinica` (`clinica_id`),
  ADD KEY `fk_cir_sede` (`sede_id`),
  ADD KEY `fk_cir_at` (`atencion_id`),
  ADD KEY `fk_cir_qui` (`quirofano_id`),
  ADD KEY `fk_cir_mc` (`medico_cirujano_id`),
  ADD KEY `fk_cir_ma` (`medico_anestesiologo_id`);

--
-- Indices de la tabla `cirugia_equipo`
--
ALTER TABLE `cirugia_equipo`
  ADD PRIMARY KEY (`id_cirugia_equipo`),
  ADD KEY `fk_ceq_clinica` (`clinica_id`),
  ADD KEY `fk_ceq_cir` (`cirugia_id`),
  ADD KEY `fk_ceq_emp` (`empleado_id`);

--
-- Indices de la tabla `cirugia_insumos`
--
ALTER TABLE `cirugia_insumos`
  ADD PRIMARY KEY (`id_cirugia_insumo`),
  ADD KEY `fk_ci_clinica` (`clinica_id`),
  ADD KEY `fk_ci_cir` (`cirugia_id`),
  ADD KEY `fk_ci_prod` (`producto_id`),
  ADD KEY `fk_ci_lote` (`lote_id`);

--
-- Indices de la tabla `cirugia_notas_operatorias`
--
ALTER TABLE `cirugia_notas_operatorias`
  ADD PRIMARY KEY (`id_nota_operatoria`),
  ADD KEY `fk_cno_clinica` (`clinica_id`),
  ADD KEY `fk_cno_cir` (`cirugia_id`);

--
-- Indices de la tabla `citas`
--
ALTER TABLE `citas`
  ADD PRIMARY KEY (`id_cita`),
  ADD UNIQUE KEY `uuid` (`uuid`),
  ADD UNIQUE KEY `uk_cita_codigo` (`clinica_id`,`codigo_cita`),
  ADD KEY `fk_cita_sede` (`sede_id`),
  ADD KEY `fk_cita_pac` (`paciente_id`),
  ADD KEY `fk_cita_prog` (`programacion_id`),
  ADD KEY `fk_cita_fin` (`financiador_id`),
  ADD KEY `idx_cita_fecha` (`clinica_id`,`sede_id`,`fecha_cita`),
  ADD KEY `idx_cita_pac` (`clinica_id`,`paciente_id`);

--
-- Indices de la tabla `cita_reprogramaciones`
--
ALTER TABLE `cita_reprogramaciones`
  ADD PRIMARY KEY (`id_reprogramacion`),
  ADD KEY `fk_cr_clinica` (`clinica_id`),
  ADD KEY `fk_cr_cita` (`cita_id`),
  ADD KEY `fk_cr_pa` (`programacion_anterior_id`),
  ADD KEY `fk_cr_pn` (`programacion_nueva_id`),
  ADD KEY `fk_cr_usr` (`realizado_por`);

--
-- Indices de la tabla `clinical_access_logs`
--
ALTER TABLE `clinical_access_logs`
  ADD PRIMARY KEY (`id_access`),
  ADD KEY `fk_cal_sede` (`sede_id`),
  ADD KEY `fk_cal_usr` (`user_id`),
  ADD KEY `fk_cal_pac` (`paciente_id`),
  ADD KEY `fk_cal_at` (`atencion_id`),
  ADD KEY `idx_cal_pac_fecha` (`clinica_id`,`paciente_id`,`created_at`);

--
-- Indices de la tabla `clinicas`
--
ALTER TABLE `clinicas`
  ADD PRIMARY KEY (`id_clinica`),
  ADD UNIQUE KEY `uuid` (`uuid`),
  ADD UNIQUE KEY `codigo` (`codigo`),
  ADD UNIQUE KEY `uk_clinica_ruc` (`ruc`);

--
-- Indices de la tabla `clinica_configuracion`
--
ALTER TABLE `clinica_configuracion`
  ADD PRIMARY KEY (`id_config`),
  ADD UNIQUE KEY `uk_cc_clave` (`clinica_id`,`clave`);

--
-- Indices de la tabla `clinica_facturacion_config`
--
ALTER TABLE `clinica_facturacion_config`
  ADD PRIMARY KEY (`id_config`),
  ADD UNIQUE KEY `clinica_id` (`clinica_id`);

--
-- Indices de la tabla `clinica_modulos`
--
ALTER TABLE `clinica_modulos`
  ADD PRIMARY KEY (`clinica_id`,`modulo_id`),
  ADD KEY `fk_cm_mod` (`modulo_id`);

--
-- Indices de la tabla `compras`
--
ALTER TABLE `compras`
  ADD PRIMARY KEY (`id_compra`),
  ADD KEY `fk_compra_clinica` (`clinica_id`),
  ADD KEY `fk_compra_sede` (`sede_id`),
  ADD KEY `fk_compra_oc` (`orden_compra_id`),
  ADD KEY `fk_compra_prov` (`proveedor_id`),
  ADD KEY `fk_compra_alm` (`almacen_id`);

--
-- Indices de la tabla `compra_detalle`
--
ALTER TABLE `compra_detalle`
  ADD PRIMARY KEY (`id_detalle`),
  ADD KEY `fk_cd_clinica` (`clinica_id`),
  ADD KEY `fk_cd_compra` (`compra_id`),
  ADD KEY `fk_cd_prod` (`producto_id`);

--
-- Indices de la tabla `comprobantes`
--
ALTER TABLE `comprobantes`
  ADD PRIMARY KEY (`id_comprobante`),
  ADD UNIQUE KEY `uk_cb_doc` (`clinica_id`,`tipo_comprobante`,`serie`,`numero`),
  ADD KEY `fk_cb_sede` (`sede_id`),
  ADD KEY `fk_cb_at` (`atencion_id`),
  ADD KEY `fk_cb_pac` (`paciente_id`),
  ADD KEY `fk_cb_cs` (`caja_sesion_id`);

--
-- Indices de la tabla `comprobante_detalle`
--
ALTER TABLE `comprobante_detalle`
  ADD PRIMARY KEY (`id_detalle`),
  ADD KEY `fk_cbd_clinica` (`clinica_id`),
  ADD KEY `fk_cbd_cb` (`comprobante_id`);

--
-- Indices de la tabla `consentimientos`
--
ALTER TABLE `consentimientos`
  ADD PRIMARY KEY (`id_consentimiento`),
  ADD KEY `fk_con_clinica` (`clinica_id`),
  ADD KEY `fk_con_pac` (`paciente_id`),
  ADD KEY `fk_con_at` (`atencion_id`),
  ADD KEY `fk_con_usr` (`usuario_registra_id`);

--
-- Indices de la tabla `consultas_medicas`
--
ALTER TABLE `consultas_medicas`
  ADD PRIMARY KEY (`id_consulta`),
  ADD KEY `fk_cm_sd` (`sede_id`),
  ADD KEY `fk_cm_at` (`atencion_id`),
  ADD KEY `fk_cm_md` (`profesional_id`),
  ADD KEY `idx_cm_at` (`clinica_id`,`atencion_id`);

--
-- Indices de la tabla `consultorios`
--
ALTER TABLE `consultorios`
  ADD PRIMARY KEY (`id_consultorio`),
  ADD UNIQUE KEY `uk_cons` (`clinica_id`,`sede_id`,`codigo`),
  ADD KEY `fk_cons_sede` (`sede_id`),
  ADD KEY `fk_cons_serv` (`servicio_id`);

--
-- Indices de la tabla `contrarreferencias`
--
ALTER TABLE `contrarreferencias`
  ADD PRIMARY KEY (`id_contrarreferencia`),
  ADD KEY `fk_crf_clinica` (`clinica_id`),
  ADD KEY `fk_crf_ref` (`referencia_id`),
  ADD KEY `fk_crf_at` (`atencion_id`);

--
-- Indices de la tabla `controles_prenatales`
--
ALTER TABLE `controles_prenatales`
  ADD PRIMARY KEY (`id_control_prenatal`),
  ADD KEY `fk_cpra_clinica` (`clinica_id`),
  ADD KEY `fk_cpra_emb` (`embarazo_id`),
  ADD KEY `fk_cpra_at` (`atencion_id`);

--
-- Indices de la tabla `correlativos_comprobante`
--
ALTER TABLE `correlativos_comprobante`
  ADD PRIMARY KEY (`id_correlativo`),
  ADD UNIQUE KEY `uk_corr` (`clinica_id`,`sede_id`,`tipo`,`serie`),
  ADD KEY `fk_corr_sede` (`sede_id`);

--
-- Indices de la tabla `cuentas_contables`
--
ALTER TABLE `cuentas_contables`
  ADD PRIMARY KEY (`id_cuenta`),
  ADD UNIQUE KEY `uk_cc_codigo` (`clinica_id`,`codigo`),
  ADD KEY `fk_cc_padre` (`cuenta_padre_id`);

--
-- Indices de la tabla `departamentos`
--
ALTER TABLE `departamentos`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `diagnosticos_cie10`
--
ALTER TABLE `diagnosticos_cie10`
  ADD PRIMARY KEY (`id_diagnostico`),
  ADD UNIQUE KEY `codigo` (`codigo`);
ALTER TABLE `diagnosticos_cie10` ADD FULLTEXT KEY `ft_cie10` (`descripcion`);

--
-- Indices de la tabla `dietas_catalogo`
--
ALTER TABLE `dietas_catalogo`
  ADD PRIMARY KEY (`id_dieta`),
  ADD UNIQUE KEY `uk_dc` (`clinica_id`,`codigo`);

--
-- Indices de la tabla `dispensaciones`
--
ALTER TABLE `dispensaciones`
  ADD PRIMARY KEY (`id_dispensacion`),
  ADD KEY `fk_disp_clinica` (`clinica_id`),
  ADD KEY `fk_disp_sede` (`sede_id`),
  ADD KEY `fk_disp_rec` (`receta_id`),
  ADD KEY `fk_disp_pac` (`paciente_id`),
  ADD KEY `fk_disp_emp` (`atendido_por`);

--
-- Indices de la tabla `dispensacion_detalle`
--
ALTER TABLE `dispensacion_detalle`
  ADD PRIMARY KEY (`id_detalle`),
  ADD KEY `fk_dd_clinica` (`clinica_id`),
  ADD KEY `fk_dd_disp` (`dispensacion_id`),
  ADD KEY `fk_dd_prod` (`producto_id`),
  ADD KEY `fk_dd_lote` (`lote_id`);

--
-- Indices de la tabla `distritos`
--
ALTER TABLE `distritos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_distrito_provincia` (`provincia_id`),
  ADD KEY `idx_distrito_departamento` (`departamento_id`);

--
-- Indices de la tabla `documentos_gestion`
--
ALTER TABLE `documentos_gestion`
  ADD PRIMARY KEY (`id_documento_gestion`),
  ADD UNIQUE KEY `uk_dg_num` (`clinica_id`,`numero_documento`),
  ADD KEY `fk_dg_sede` (`sede_id`),
  ADD KEY `fk_dg_tipo` (`tipo_documento_id`),
  ADD KEY `fk_dg_ao` (`area_origen_id`),
  ADD KEY `fk_dg_ad` (`area_destino_id`),
  ADD KEY `fk_dg_usr` (`creado_por`);

--
-- Indices de la tabla `documentos_paciente`
--
ALTER TABLE `documentos_paciente`
  ADD PRIMARY KEY (`id_documento`),
  ADD KEY `fk_dp_clinica` (`clinica_id`),
  ADD KEY `fk_dp_pac` (`paciente_id`),
  ADD KEY `fk_dp_at` (`atencion_id`),
  ADD KEY `fk_dp_usr` (`subido_por`);

--
-- Indices de la tabla `documento_adjuntos`
--
ALTER TABLE `documento_adjuntos`
  ADD PRIMARY KEY (`id_adjunto`),
  ADD KEY `fk_da_clinica` (`clinica_id`),
  ADD KEY `fk_da_doc` (`documento_gestion_id`),
  ADD KEY `fk_da_usr` (`subido_por`);

--
-- Indices de la tabla `documento_derivaciones`
--
ALTER TABLE `documento_derivaciones`
  ADD PRIMARY KEY (`id_derivacion`),
  ADD KEY `fk_ddg_clinica` (`clinica_id`),
  ADD KEY `fk_ddg_doc` (`documento_gestion_id`),
  ADD KEY `fk_ddg_ao` (`area_origen_id`),
  ADD KEY `fk_ddg_ad` (`area_destino_id`),
  ADD KEY `fk_ddg_usr` (`derivado_por`);

--
-- Indices de la tabla `documento_seguimiento`
--
ALTER TABLE `documento_seguimiento`
  ADD PRIMARY KEY (`id_seguimiento`),
  ADD KEY `fk_dseg_clinica` (`clinica_id`),
  ADD KEY `fk_dseg_doc` (`documento_gestion_id`),
  ADD KEY `fk_dseg_usr` (`usuario_id`);

--
-- Indices de la tabla `donaciones_sangre`
--
ALTER TABLE `donaciones_sangre`
  ADD PRIMARY KEY (`id_donacion`),
  ADD KEY `fk_ds_clinica` (`clinica_id`),
  ADD KEY `fk_ds_sede` (`sede_id`),
  ADD KEY `fk_ds_don` (`donante_id`);

--
-- Indices de la tabla `donantes`
--
ALTER TABLE `donantes`
  ADD PRIMARY KEY (`id_donante`),
  ADD UNIQUE KEY `uk_don_doc` (`clinica_id`,`numero_documento`);

--
-- Indices de la tabla `embarazos`
--
ALTER TABLE `embarazos`
  ADD PRIMARY KEY (`id_embarazo`),
  ADD KEY `fk_emb_clinica` (`clinica_id`),
  ADD KEY `fk_emb_pac` (`paciente_id`);

--
-- Indices de la tabla `emergencia_observacion`
--
ALTER TABLE `emergencia_observacion`
  ADD PRIMARY KEY (`id_observacion`),
  ADD KEY `fk_eo_clinica` (`clinica_id`),
  ADD KEY `fk_eo_sede` (`sede_id`),
  ADD KEY `fk_eo_at` (`atencion_id`);

--
-- Indices de la tabla `empleados`
--
ALTER TABLE `empleados`
  ADD PRIMARY KEY (`id_empleado`),
  ADD UNIQUE KEY `uk_emp_doc` (`clinica_id`,`numero_documento`),
  ADD KEY `fk_emp_sede` (`sede_id`),
  ADD KEY `fk_emp_usr` (`usuario_id`),
  ADD KEY `fk_emp_area` (`area_id`),
  ADD KEY `fk_emp_cargo` (`cargo_id`);

--
-- Indices de la tabla `entrega_dietas`
--
ALTER TABLE `entrega_dietas`
  ADD PRIMARY KEY (`id_entrega`),
  ADD KEY `fk_ed_clinica` (`clinica_id`),
  ADD KEY `fk_ed_pd` (`prescripcion_id`),
  ADD KEY `fk_ed_emp` (`entregado_por`);

--
-- Indices de la tabla `equipos_biomedicos`
--
ALTER TABLE `equipos_biomedicos`
  ADD PRIMARY KEY (`id_equipo`),
  ADD UNIQUE KEY `uk_eb_codigo` (`clinica_id`,`codigo_interno`),
  ADD KEY `fk_eb_sede` (`sede_id`),
  ADD KEY `fk_eb_tipo` (`tipo_equipo_id`),
  ADD KEY `fk_eb_serv` (`servicio_id`);

--
-- Indices de la tabla `equipo_incidentes`
--
ALTER TABLE `equipo_incidentes`
  ADD PRIMARY KEY (`id_incidente`),
  ADD KEY `fk_einc_clinica` (`clinica_id`),
  ADD KEY `fk_einc_eq` (`equipo_id`),
  ADD KEY `fk_einc_usr` (`reportado_por`);

--
-- Indices de la tabla `especialidades`
--
ALTER TABLE `especialidades`
  ADD PRIMARY KEY (`id_especialidad`),
  ADD UNIQUE KEY `uk_esp` (`clinica_id`,`codigo`);

--
-- Indices de la tabla `especialidad_principal`
--
ALTER TABLE `especialidad_principal`
  ADD PRIMARY KEY (`id_especialidad`),
  ADD UNIQUE KEY `uq_especialidad_principal_codigo` (`codigo`);

--
-- Indices de la tabla `estado_civil`
--
ALTER TABLE `estado_civil`
  ADD PRIMARY KEY (`id_estado_civil`);

--
-- Indices de la tabla `estudios_imagenes`
--
ALTER TABLE `estudios_imagenes`
  ADD PRIMARY KEY (`id_estudio`),
  ADD UNIQUE KEY `uk_ei` (`clinica_id`,`codigo`);

--
-- Indices de la tabla `evaluaciones_nutricionales`
--
ALTER TABLE `evaluaciones_nutricionales`
  ADD PRIMARY KEY (`id_evaluacion`),
  ADD KEY `fk_en_clinica` (`clinica_id`),
  ADD KEY `fk_en_at` (`atencion_id`),
  ADD KEY `fk_en_emp` (`empleado_id`);

--
-- Indices de la tabla `evoluciones_medicas`
--
ALTER TABLE `evoluciones_medicas`
  ADD PRIMARY KEY (`id_evolucion`),
  ADD KEY `fk_ev_clinica` (`clinica_id`),
  ADD KEY `fk_ev_at` (`atencion_id`),
  ADD KEY `fk_ev_med` (`profesional_id`);

--
-- Indices de la tabla `examenes_laboratorio`
--
ALTER TABLE `examenes_laboratorio`
  ADD PRIMARY KEY (`id_examen`),
  ADD UNIQUE KEY `uk_el` (`clinica_id`,`codigo`);

--
-- Indices de la tabla `facturacion_electronica`
--
ALTER TABLE `facturacion_electronica`
  ADD PRIMARY KEY (`id_facturacion`),
  ADD UNIQUE KEY `uk_fe_cb` (`clinica_id`,`comprobante_id`),
  ADD KEY `fk_fe_cb` (`comprobante_id`);

--
-- Indices de la tabla `facturacion_jobs`
--
ALTER TABLE `facturacion_jobs`
  ADD PRIMARY KEY (`id_job`),
  ADD KEY `fk_fj_clinica` (`clinica_id`),
  ADD KEY `fk_fj_cb` (`comprobante_id`),
  ADD KEY `idx_fj_estado` (`estado`,`disponible_desde`);

--
-- Indices de la tabla `facturas_saas`
--
ALTER TABLE `facturas_saas`
  ADD PRIMARY KEY (`id_factura_saas`),
  ADD UNIQUE KEY `uk_fs_doc` (`serie`,`numero`),
  ADD KEY `fk_fs_clinica` (`clinica_id`),
  ADD KEY `fk_fs_pago` (`pago_saas_id`);

--
-- Indices de la tabla `financiadores`
--
ALTER TABLE `financiadores`
  ADD PRIMARY KEY (`id_financiador`),
  ADD UNIQUE KEY `uk_fin` (`clinica_id`,`codigo`);

--
-- Indices de la tabla `grupo_sanguineo`
--
ALTER TABLE `grupo_sanguineo`
  ADD PRIMARY KEY (`id_grupo_sanguineo`);

--
-- Indices de la tabla `habitaciones`
--
ALTER TABLE `habitaciones`
  ADD PRIMARY KEY (`id_habitacion`),
  ADD UNIQUE KEY `uk_hab` (`clinica_id`,`sede_id`,`numero`),
  ADD KEY `fk_hab_sede` (`sede_id`),
  ADD KEY `fk_hab_serv` (`servicio_id`);

--
-- Indices de la tabla `hemocomponentes`
--
ALTER TABLE `hemocomponentes`
  ADD PRIMARY KEY (`id_hemocomponente`),
  ADD UNIQUE KEY `uk_hemo_bolsa` (`clinica_id`,`codigo_bolsa`),
  ADD KEY `fk_hemo_don` (`donacion_id`);

--
-- Indices de la tabla `hospitalizaciones`
--
ALTER TABLE `hospitalizaciones`
  ADD PRIMARY KEY (`id_hospitalizacion`),
  ADD KEY `fk_hosp_clinica` (`clinica_id`),
  ADD KEY `fk_hosp_sede` (`sede_id`),
  ADD KEY `fk_hosp_at` (`atencion_id`),
  ADD KEY `fk_hosp_cama` (`cama_id`);

--
-- Indices de la tabla `imagen_ordenes`
--
ALTER TABLE `imagen_ordenes`
  ADD PRIMARY KEY (`id_orden`),
  ADD UNIQUE KEY `uk_io_num` (`clinica_id`,`numero_orden`),
  ADD KEY `fk_io_sede` (`sede_id`),
  ADD KEY `fk_io_at` (`atencion_id`),
  ADD KEY `fk_io_med` (`profesional_id`);

--
-- Indices de la tabla `imagen_orden_detalle`
--
ALTER TABLE `imagen_orden_detalle`
  ADD PRIMARY KEY (`id_detalle`),
  ADD KEY `fk_iod_clinica` (`clinica_id`),
  ADD KEY `fk_iod_orden` (`orden_id`),
  ADD KEY `fk_iod_est` (`estudio_id`);

--
-- Indices de la tabla `imagen_resultados`
--
ALTER TABLE `imagen_resultados`
  ADD PRIMARY KEY (`id_resultado`),
  ADD KEY `fk_ir_clinica` (`clinica_id`),
  ADD KEY `fk_ir_det` (`detalle_id`),
  ADD KEY `fk_ir_med` (`informado_por`);

--
-- Indices de la tabla `integraciones`
--
ALTER TABLE `integraciones`
  ADD PRIMARY KEY (`id_integracion`),
  ADD UNIQUE KEY `uk_int` (`clinica_id`,`codigo`);

--
-- Indices de la tabla `integracion_logs`
--
ALTER TABLE `integracion_logs`
  ADD PRIMARY KEY (`id_log`),
  ADD KEY `fk_il_int` (`integracion_id`),
  ADD KEY `idx_il_fecha` (`clinica_id`,`fecha`);

--
-- Indices de la tabla `interconsultas`
--
ALTER TABLE `interconsultas`
  ADD PRIMARY KEY (`id_interconsulta`),
  ADD KEY `fk_inter_clinica` (`clinica_id`),
  ADD KEY `fk_inter_at` (`atencion_id`),
  ADD KEY `fk_inter_esp` (`especialidad_solicitada_id`),
  ADD KEY `fk_inter_ms` (`medico_solicitante_id`),
  ADD KEY `fk_inter_mr` (`medico_responde_id`);

--
-- Indices de la tabla `inventario_movimientos`
--
ALTER TABLE `inventario_movimientos`
  ADD PRIMARY KEY (`id_movimiento`),
  ADD KEY `fk_im_sede` (`sede_id`),
  ADD KEY `fk_im_prod` (`producto_id`),
  ADD KEY `fk_im_lote` (`lote_id`),
  ADD KEY `fk_im_alm` (`almacen_id`),
  ADD KEY `fk_im_usr` (`usuario_id`),
  ADD KEY `idx_im_prod_fecha` (`clinica_id`,`producto_id`,`fecha`);

--
-- Indices de la tabla `laboratorio_muestras`
--
ALTER TABLE `laboratorio_muestras`
  ADD PRIMARY KEY (`id_muestra`),
  ADD UNIQUE KEY `uk_lm_codigo` (`clinica_id`,`codigo_muestra`),
  ADD KEY `fk_lm_det` (`detalle_id`),
  ADD KEY `fk_lm_emp` (`tomado_por`);

--
-- Indices de la tabla `laboratorio_ordenes`
--
ALTER TABLE `laboratorio_ordenes`
  ADD PRIMARY KEY (`id_orden`),
  ADD UNIQUE KEY `uk_lo_num` (`clinica_id`,`numero_orden`),
  ADD KEY `fk_lo_sede` (`sede_id`),
  ADD KEY `fk_lo_at` (`atencion_id`),
  ADD KEY `fk_lo_med` (`profesional_id`);

--
-- Indices de la tabla `laboratorio_orden_detalle`
--
ALTER TABLE `laboratorio_orden_detalle`
  ADD PRIMARY KEY (`id_detalle`),
  ADD UNIQUE KEY `uk_lod` (`clinica_id`,`orden_id`,`examen_id`),
  ADD KEY `fk_lod_orden` (`orden_id`),
  ADD KEY `fk_lod_ex` (`examen_id`);

--
-- Indices de la tabla `laboratorio_parametros`
--
ALTER TABLE `laboratorio_parametros`
  ADD PRIMARY KEY (`id_parametro`),
  ADD KEY `fk_lp_clinica` (`clinica_id`),
  ADD KEY `fk_lp_ex` (`examen_id`);

--
-- Indices de la tabla `laboratorio_referencias`
--
ALTER TABLE `laboratorio_referencias`
  ADD PRIMARY KEY (`id_referencia`),
  ADD KEY `fk_lr_clinica` (`clinica_id`),
  ADD KEY `fk_lr_param` (`parametro_id`);

--
-- Indices de la tabla `laboratorio_resultados`
--
ALTER TABLE `laboratorio_resultados`
  ADD PRIMARY KEY (`id_resultado`),
  ADD UNIQUE KEY `uk_lres` (`clinica_id`,`detalle_id`,`parametro_id`),
  ADD KEY `fk_lres_det` (`detalle_id`),
  ADD KEY `fk_lres_param` (`parametro_id`),
  ADD KEY `fk_lres_reg` (`registrado_por`),
  ADD KEY `fk_lres_val` (`validado_por`);

--
-- Indices de la tabla `login_intentos`
--
ALTER TABLE `login_intentos`
  ADD PRIMARY KEY (`id_intento`),
  ADD KEY `fk_li_clinica` (`clinica_id`),
  ADD KEY `idx_li_ip_fecha` (`ip`,`fecha`),
  ADD KEY `idx_li_user_fecha` (`username_email`,`fecha`);

--
-- Indices de la tabla `mantenimientos_equipos`
--
ALTER TABLE `mantenimientos_equipos`
  ADD PRIMARY KEY (`id_mantenimiento`),
  ADD KEY `fk_meq_clinica` (`clinica_id`),
  ADD KEY `fk_meq_eq` (`equipo_id`);

--
-- Indices de la tabla `modulos_saas`
--
ALTER TABLE `modulos_saas`
  ADD PRIMARY KEY (`id_modulo`),
  ADD UNIQUE KEY `codigo` (`codigo`);

--
-- Indices de la tabla `moneda_base`
--
ALTER TABLE `moneda_base`
  ADD PRIMARY KEY (`id_moneda`),
  ADD UNIQUE KEY `uq_moneda_base_codigo` (`codigo`);

--
-- Indices de la tabla `notas_enfermeria`
--
ALTER TABLE `notas_enfermeria`
  ADD PRIMARY KEY (`id_nota`),
  ADD KEY `fk_ne_clinica` (`clinica_id`),
  ADD KEY `fk_ne_at` (`atencion_id`),
  ADD KEY `fk_ne_emp` (`empleado_id`);

--
-- Indices de la tabla `notificaciones`
--
ALTER TABLE `notificaciones`
  ADD PRIMARY KEY (`id_notificacion`),
  ADD KEY `fk_not_clinica` (`clinica_id`),
  ADD KEY `fk_not_usr` (`usuario_id`),
  ADD KEY `fk_not_pac` (`paciente_id`);

--
-- Indices de la tabla `odontogramas`
--
ALTER TABLE `odontogramas`
  ADD PRIMARY KEY (`id_odontograma`),
  ADD KEY `idx_odonto_paciente_fecha` (`clinica_id`,`paciente_id`,`fecha`),
  ADD KEY `fk_odonto_at` (`atencion_id`),
  ADD KEY `fk_odonto_prof` (`profesional_id`),
  ADD KEY `fk_odonto_paciente` (`paciente_id`);

--
-- Indices de la tabla `odontograma_piezas`
--
ALTER TABLE `odontograma_piezas`
  ADD PRIMARY KEY (`id_odontograma_pieza`),
  ADD UNIQUE KEY `uk_odonto_pieza` (`clinica_id`,`odontograma_id`,`numero_fdi`),
  ADD KEY `fk_odp_cond` (`condicion_general_id`),
  ADD KEY `fk_odp_odonto` (`odontograma_id`);

--
-- Indices de la tabla `odontograma_superficies`
--
ALTER TABLE `odontograma_superficies`
  ADD PRIMARY KEY (`id_odontograma_superficie`),
  ADD UNIQUE KEY `uk_odonto_sup` (`clinica_id`,`odontograma_pieza_id`,`superficie`,`condicion_id`),
  ADD KEY `fk_ods_cond` (`condicion_id`),
  ADD KEY `fk_ods_pieza` (`odontograma_pieza_id`);

--
-- Indices de la tabla `odontologia_condiciones_catalogo`
--
ALTER TABLE `odontologia_condiciones_catalogo`
  ADD PRIMARY KEY (`id_condicion`),
  ADD UNIQUE KEY `uk_odonto_cond_codigo` (`codigo`);

--
-- Indices de la tabla `odontologia_consultas`
--
ALTER TABLE `odontologia_consultas`
  ADD PRIMARY KEY (`id_consulta_odontologica`),
  ADD UNIQUE KEY `uk_odon_consulta_at` (`clinica_id`,`atencion_id`,`version`),
  ADD KEY `idx_odon_consulta_prof` (`clinica_id`,`profesional_id`,`fecha_consulta`),
  ADD KEY `fk_odon_cons_sede` (`sede_id`),
  ADD KEY `fk_odon_cons_at` (`atencion_id`),
  ADD KEY `fk_odon_cons_prof` (`profesional_id`);

--
-- Indices de la tabla `onboarding`
--
ALTER TABLE `onboarding`
  ADD PRIMARY KEY (`id_onboarding`),
  ADD UNIQUE KEY `clinica_id` (`clinica_id`);

--
-- Indices de la tabla `onboarding_pasos`
--
ALTER TABLE `onboarding_pasos`
  ADD PRIMARY KEY (`id_paso`),
  ADD UNIQUE KEY `uk_onbp` (`clinica_id`,`codigo_paso`);

--
-- Indices de la tabla `ordenes_compra`
--
ALTER TABLE `ordenes_compra`
  ADD PRIMARY KEY (`id_orden_compra`),
  ADD UNIQUE KEY `uk_oc_num` (`clinica_id`,`numero`),
  ADD KEY `fk_oc_sede` (`sede_id`),
  ADD KEY `fk_oc_prov` (`proveedor_id`),
  ADD KEY `fk_oc_alm` (`almacen_id`),
  ADD KEY `fk_oc_usr` (`created_by`);

--
-- Indices de la tabla `ordenes_medicas`
--
ALTER TABLE `ordenes_medicas`
  ADD PRIMARY KEY (`id_orden`),
  ADD KEY `fk_om_clinica` (`clinica_id`),
  ADD KEY `fk_om_sede` (`sede_id`),
  ADD KEY `fk_om_at` (`atencion_id`),
  ADD KEY `fk_om_med` (`profesional_id`);

--
-- Indices de la tabla `orden_compra_detalle`
--
ALTER TABLE `orden_compra_detalle`
  ADD PRIMARY KEY (`id_detalle`),
  ADD KEY `fk_ocd_clinica` (`clinica_id`),
  ADD KEY `fk_ocd_oc` (`orden_compra_id`),
  ADD KEY `fk_ocd_prod` (`producto_id`);

--
-- Indices de la tabla `pacientes`
--
ALTER TABLE `pacientes`
  ADD PRIMARY KEY (`id_paciente`),
  ADD UNIQUE KEY `uuid` (`uuid`),
  ADD UNIQUE KEY `uk_pac_hc` (`clinica_id`,`historia_clinica`),
  ADD UNIQUE KEY `uk_afiliacion_clinica` (`clinica_id`,`numero_afiliacion`),
  ADD UNIQUE KEY `uk_pac_doc` (`clinica_id`,`tipo_documento`,`numero_documento`),
  ADD KEY `fk_pac_sede` (`sede_id`),
  ADD KEY `idx_pac_nombre` (`clinica_id`,`apellido_paterno`,`apellido_materno`,`nombres`);

--
-- Indices de la tabla `paciente_alergias`
--
ALTER TABLE `paciente_alergias`
  ADD PRIMARY KEY (`id_paciente_alergia`),
  ADD KEY `fk_pa_clinica` (`clinica_id`),
  ADD KEY `fk_pa_pac` (`paciente_id`),
  ADD KEY `fk_pa_alg` (`alergia_id`);

--
-- Indices de la tabla `paciente_antecedentes`
--
ALTER TABLE `paciente_antecedentes`
  ADD PRIMARY KEY (`id_paciente_antecedente`),
  ADD KEY `fk_pant_clinica` (`clinica_id`),
  ADD KEY `fk_pant_pac` (`paciente_id`),
  ADD KEY `fk_pant_ant` (`antecedente_id`);

--
-- Indices de la tabla `paciente_seguro`
--
ALTER TABLE `paciente_seguro`
  ADD PRIMARY KEY (`id_paciente_seguro`),
  ADD KEY `fk_psg_pac` (`paciente_id`),
  ADD KEY `fk_psg_fin` (`financiador_id`),
  ADD KEY `idx_psg_pac` (`clinica_id`,`paciente_id`,`activo`);

--
-- Indices de la tabla `paciente_vacunas`
--
ALTER TABLE `paciente_vacunas`
  ADD PRIMARY KEY (`id_paciente_vacuna`),
  ADD KEY `fk_pv_clinica` (`clinica_id`),
  ADD KEY `fk_pv_pac` (`paciente_id`),
  ADD KEY `fk_pv_vac` (`vacuna_id`);

--
-- Indices de la tabla `pagos`
--
ALTER TABLE `pagos`
  ADD PRIMARY KEY (`id_pago`),
  ADD KEY `fk_pag_clinica` (`clinica_id`),
  ADD KEY `fk_pag_cb` (`comprobante_id`);

--
-- Indices de la tabla `pagos_saas`
--
ALTER TABLE `pagos_saas`
  ADD PRIMARY KEY (`id_pago_saas`),
  ADD KEY `fk_ps_sub` (`suscripcion_id`),
  ADD KEY `idx_ps_clinica_fecha` (`clinica_id`,`created_at`);

--
-- Indices de la tabla `partos`
--
ALTER TABLE `partos`
  ADD PRIMARY KEY (`id_parto`),
  ADD KEY `fk_part_clinica` (`clinica_id`),
  ADD KEY `fk_part_emb` (`embarazo_id`),
  ADD KEY `fk_part_at` (`atencion_id`),
  ADD KEY `fk_part_med` (`profesional_id`);

--
-- Indices de la tabla `patologia_estudios`
--
ALTER TABLE `patologia_estudios`
  ADD PRIMARY KEY (`id_estudio_patologia`),
  ADD UNIQUE KEY `uk_pe` (`clinica_id`,`codigo`);

--
-- Indices de la tabla `patologia_muestras`
--
ALTER TABLE `patologia_muestras`
  ADD PRIMARY KEY (`id_muestra_patologia`),
  ADD UNIQUE KEY `uk_pam_codigo` (`clinica_id`,`codigo_muestra`),
  ADD KEY `fk_pam_po` (`orden_patologia_id`),
  ADD KEY `fk_pam_pe` (`estudio_patologia_id`);

--
-- Indices de la tabla `patologia_ordenes`
--
ALTER TABLE `patologia_ordenes`
  ADD PRIMARY KEY (`id_orden_patologia`),
  ADD UNIQUE KEY `uk_po_num` (`clinica_id`,`numero_orden`),
  ADD KEY `fk_po_sede` (`sede_id`),
  ADD KEY `fk_po_at` (`atencion_id`),
  ADD KEY `fk_po_med` (`profesional_id`);

--
-- Indices de la tabla `patologia_resultados`
--
ALTER TABLE `patologia_resultados`
  ADD PRIMARY KEY (`id_resultado_patologia`),
  ADD KEY `fk_par_clinica` (`clinica_id`),
  ADD KEY `fk_par_muestra` (`muestra_patologia_id`),
  ADD KEY `fk_par_med` (`informado_por`);

--
-- Indices de la tabla `periodontogramas`
--
ALTER TABLE `periodontogramas`
  ADD PRIMARY KEY (`id_periodontograma`),
  ADD KEY `idx_perio_paciente` (`clinica_id`,`paciente_id`,`fecha`),
  ADD KEY `fk_perio_paciente` (`paciente_id`),
  ADD KEY `fk_perio_at` (`atencion_id`),
  ADD KEY `fk_perio_prof` (`profesional_id`);

--
-- Indices de la tabla `periodontograma_mediciones`
--
ALTER TABLE `periodontograma_mediciones`
  ADD PRIMARY KEY (`id_medicion`),
  ADD UNIQUE KEY `uk_perio_med` (`clinica_id`,`periodontograma_id`,`numero_fdi`,`sitio`),
  ADD KEY `fk_pmed_perio` (`periodontograma_id`);

--
-- Indices de la tabla `permisos`
--
ALTER TABLE `permisos`
  ADD PRIMARY KEY (`id_permiso`),
  ADD UNIQUE KEY `codigo` (`codigo`);

--
-- Indices de la tabla `planes`
--
ALTER TABLE `planes`
  ADD PRIMARY KEY (`id_plan`),
  ADD UNIQUE KEY `codigo` (`codigo`);

--
-- Indices de la tabla `planes_tratamiento_dental`
--
ALTER TABLE `planes_tratamiento_dental`
  ADD PRIMARY KEY (`id_plan_dental`),
  ADD UNIQUE KEY `uk_plan_dental_codigo` (`clinica_id`,`codigo`),
  ADD KEY `idx_plan_dental_paciente` (`clinica_id`,`paciente_id`,`estado`),
  ADD KEY `fk_pdt_paciente` (`paciente_id`),
  ADD KEY `fk_pdt_at` (`atencion_id`),
  ADD KEY `fk_pdt_prof` (`profesional_id`);

--
-- Indices de la tabla `plan_modulos`
--
ALTER TABLE `plan_modulos`
  ADD PRIMARY KEY (`id_plan`,`id_modulo`),
  ADD KEY `fk_pm_mod` (`id_modulo`);

--
-- Indices de la tabla `plan_tratamiento_dental_detalle`
--
ALTER TABLE `plan_tratamiento_dental_detalle`
  ADD PRIMARY KEY (`id_detalle_plan_dental`),
  ADD KEY `fk_pdtd_proc` (`procedimiento_id`),
  ADD KEY `fk_pdtd_clinica` (`clinica_id`),
  ADD KEY `fk_pdtd_plan` (`plan_dental_id`);

--
-- Indices de la tabla `prescripciones_dieta`
--
ALTER TABLE `prescripciones_dieta`
  ADD PRIMARY KEY (`id_prescripcion`),
  ADD KEY `fk_pd_clinica` (`clinica_id`),
  ADD KEY `fk_pd_at` (`atencion_id`),
  ADD KEY `fk_pd_dieta` (`dieta_id`);

--
-- Indices de la tabla `procedimientos`
--
ALTER TABLE `procedimientos`
  ADD PRIMARY KEY (`id_procedimiento`),
  ADD UNIQUE KEY `uk_proc` (`clinica_id`,`codigo`);

--
-- Indices de la tabla `productos`
--
ALTER TABLE `productos`
  ADD PRIMARY KEY (`id_producto`),
  ADD UNIQUE KEY `uk_prod` (`clinica_id`,`codigo`),
  ADD KEY `fk_prod_cat` (`categoria_id`),
  ADD KEY `fk_prod_um` (`unidad_id`);
ALTER TABLE `productos` ADD FULLTEXT KEY `ft_prod_nombre` (`nombre`,`nombre_generico`);

--
-- Indices de la tabla `producto_lotes`
--
ALTER TABLE `producto_lotes`
  ADD PRIMARY KEY (`id_lote`),
  ADD UNIQUE KEY `uk_pl` (`clinica_id`,`producto_id`,`almacen_id`,`numero_lote`),
  ADD KEY `fk_pl_prod` (`producto_id`),
  ADD KEY `fk_pl_alm` (`almacen_id`),
  ADD KEY `idx_pl_venc` (`clinica_id`,`fecha_vencimiento`);

--
-- Indices de la tabla `profesionales_salud`
--
ALTER TABLE `profesionales_salud`
  ADD PRIMARY KEY (`id_profesional`),
  ADD UNIQUE KEY `uk_prof_coleg` (`clinica_id`,`colegio_profesional`,`numero_colegiatura`),
  ADD KEY `fk_med_emp` (`empleado_id`);

--
-- Indices de la tabla `profesional_especialidad`
--
ALTER TABLE `profesional_especialidad`
  ADD PRIMARY KEY (`profesional_id`,`especialidad_id`),
  ADD KEY `fk_me_clinica` (`clinica_id`),
  ADD KEY `fk_me_esp` (`especialidad_id`);

--
-- Indices de la tabla `programacion_enfermeria`
--
ALTER TABLE `programacion_enfermeria`
  ADD PRIMARY KEY (`id_programacion_enfermeria`),
  ADD KEY `fk_pen_clinica` (`clinica_id`),
  ADD KEY `fk_pen_sede` (`sede_id`),
  ADD KEY `fk_pen_emp` (`empleado_id`),
  ADD KEY `fk_pen_serv` (`servicio_id`),
  ADD KEY `fk_pen_tur` (`turno_personal_id`);

--
-- Indices de la tabla `programacion_medica`
--
ALTER TABLE `programacion_medica`
  ADD PRIMARY KEY (`id_programacion`),
  ADD KEY `fk_prog_sede` (`sede_id`),
  ADD KEY `fk_prog_med` (`profesional_id`),
  ADD KEY `fk_prog_esp` (`especialidad_id`),
  ADD KEY `fk_prog_serv` (`servicio_id`),
  ADD KEY `fk_prog_cons` (`consultorio_id`),
  ADD KEY `fk_prog_turn` (`turno_id`),
  ADD KEY `idx_prog_clinica_fecha` (`clinica_id`,`sede_id`,`fecha`),
  ADD KEY `idx_prog_med_fecha` (`clinica_id`,`profesional_id`,`fecha`);

--
-- Indices de la tabla `proveedores`
--
ALTER TABLE `proveedores`
  ADD PRIMARY KEY (`id_proveedor`),
  ADD UNIQUE KEY `uk_prov_ruc` (`clinica_id`,`ruc`);

--
-- Indices de la tabla `provincias`
--
ALTER TABLE `provincias`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_provincia_departamento` (`departamento_id`);

--
-- Indices de la tabla `psicologia_consultas`
--
ALTER TABLE `psicologia_consultas`
  ADD PRIMARY KEY (`id_consulta_psicologia`),
  ADD UNIQUE KEY `uk_psico_at_version` (`clinica_id`,`atencion_id`,`version`),
  ADD KEY `fk_psico_sede` (`sede_id`),
  ADD KEY `fk_psico_at` (`atencion_id`),
  ADD KEY `fk_psico_prof` (`profesional_id`);

--
-- Indices de la tabla `psicologia_planes_intervencion`
--
ALTER TABLE `psicologia_planes_intervencion`
  ADD PRIMARY KEY (`id_plan_intervencion`),
  ADD KEY `idx_ppi_paciente` (`clinica_id`,`paciente_id`,`estado`),
  ADD KEY `fk_ppi_pac` (`paciente_id`),
  ADD KEY `fk_ppi_at` (`atencion_origen_id`),
  ADD KEY `fk_ppi_prof` (`profesional_id`);

--
-- Indices de la tabla `psicologia_sesiones`
--
ALTER TABLE `psicologia_sesiones`
  ADD PRIMARY KEY (`id_sesion_psicologia`),
  ADD UNIQUE KEY `uk_psico_sesion` (`clinica_id`,`plan_intervencion_id`,`numero_sesion`),
  ADD KEY `fk_pss_plan` (`plan_intervencion_id`),
  ADD KEY `fk_pss_at` (`atencion_id`),
  ADD KEY `fk_pss_prof` (`profesional_id`);

--
-- Indices de la tabla `psiquiatria_consultas`
--
ALTER TABLE `psiquiatria_consultas`
  ADD PRIMARY KEY (`id_consulta_psiquiatria`),
  ADD UNIQUE KEY `uk_psiq_at_version` (`clinica_id`,`atencion_id`,`version`),
  ADD KEY `fk_psiq_sede` (`sede_id`),
  ADD KEY `fk_psiq_at` (`atencion_id`),
  ADD KEY `fk_psiq_prof` (`profesional_id`);

--
-- Indices de la tabla `quirofanos`
--
ALTER TABLE `quirofanos`
  ADD PRIMARY KEY (`id_quirofano`),
  ADD UNIQUE KEY `uk_qui` (`clinica_id`,`sede_id`,`codigo`),
  ADD KEY `fk_qui_sede` (`sede_id`);

--
-- Indices de la tabla `recetas`
--
ALTER TABLE `recetas`
  ADD PRIMARY KEY (`id_receta`),
  ADD KEY `fk_rec_clinica` (`clinica_id`),
  ADD KEY `fk_rec_sede` (`sede_id`),
  ADD KEY `fk_rec_at` (`atencion_id`),
  ADD KEY `fk_rec_pac` (`paciente_id`),
  ADD KEY `fk_rec_med` (`profesional_id`);

--
-- Indices de la tabla `receta_detalle`
--
ALTER TABLE `receta_detalle`
  ADD PRIMARY KEY (`id_receta_detalle`),
  ADD KEY `fk_rd_clinica` (`clinica_id`),
  ADD KEY `fk_rd_rec` (`receta_id`),
  ADD KEY `fk_rd_prod` (`producto_id`);

--
-- Indices de la tabla `recien_nacidos`
--
ALTER TABLE `recien_nacidos`
  ADD PRIMARY KEY (`id_recien_nacido`),
  ADD KEY `fk_rn_clinica` (`clinica_id`),
  ADD KEY `fk_rn_part` (`parto_id`);

--
-- Indices de la tabla `recuperacion_password`
--
ALTER TABLE `recuperacion_password`
  ADD PRIMARY KEY (`id_recuperacion`),
  ADD UNIQUE KEY `token_hash` (`token_hash`),
  ADD KEY `fk_rp_usr` (`usuario_id`);

--
-- Indices de la tabla `referencias`
--
ALTER TABLE `referencias`
  ADD PRIMARY KEY (`id_referencia`),
  ADD UNIQUE KEY `uk_ref_codigo` (`clinica_id`,`codigo`),
  ADD KEY `fk_ref_sede` (`sede_id`),
  ADD KEY `fk_ref_pac` (`paciente_id`),
  ADD KEY `fk_ref_at` (`atencion_id`);

--
-- Indices de la tabla `reniec_cache`
--
ALTER TABLE `reniec_cache`
  ADD PRIMARY KEY (`dni`);

--
-- Indices de la tabla `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id_rol`),
  ADD UNIQUE KEY `uk_rol_clinica_codigo` (`clinica_id`,`codigo`);

--
-- Indices de la tabla `rol_permiso`
--
ALTER TABLE `rol_permiso`
  ADD PRIMARY KEY (`rol_id`,`permiso_id`),
  ADD KEY `fk_rp_perm` (`permiso_id`);

--
-- Indices de la tabla `saas_config`
--
ALTER TABLE `saas_config`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `clave` (`clave`);

--
-- Indices de la tabla `salud_mental_aplicaciones`
--
ALTER TABLE `salud_mental_aplicaciones`
  ADD PRIMARY KEY (`id_aplicacion`),
  ADD KEY `idx_sma_pac` (`clinica_id`,`paciente_id`,`fecha`),
  ADD KEY `fk_sma_pac` (`paciente_id`),
  ADD KEY `fk_sma_at` (`atencion_id`),
  ADD KEY `fk_sma_prof` (`profesional_id`),
  ADD KEY `fk_sma_instr` (`instrumento_id`);

--
-- Indices de la tabla `salud_mental_examen_mental`
--
ALTER TABLE `salud_mental_examen_mental`
  ADD PRIMARY KEY (`id_examen_mental`),
  ADD KEY `idx_sem_at` (`clinica_id`,`atencion_id`,`fecha`),
  ADD KEY `fk_sem_at` (`atencion_id`),
  ADD KEY `fk_sem_prof` (`profesional_id`);

--
-- Indices de la tabla `salud_mental_instrumentos`
--
ALTER TABLE `salud_mental_instrumentos`
  ADD PRIMARY KEY (`id_instrumento`),
  ADD UNIQUE KEY `uk_smi_codigo` (`codigo`,`version`);

--
-- Indices de la tabla `sedes`
--
ALTER TABLE `sedes`
  ADD PRIMARY KEY (`id_sede`),
  ADD UNIQUE KEY `uuid` (`uuid`),
  ADD UNIQUE KEY `uk_sede_codigo` (`clinica_id`,`codigo`),
  ADD KEY `idx_sede_clinica` (`clinica_id`,`estado`);

--
-- Indices de la tabla `servicios`
--
ALTER TABLE `servicios`
  ADD PRIMARY KEY (`id_servicio`),
  ADD UNIQUE KEY `uk_serv` (`clinica_id`,`sede_id`,`codigo`),
  ADD KEY `fk_serv_sede` (`sede_id`),
  ADD KEY `fk_serv_area` (`area_id`),
  ADD KEY `idx_serv_formulario` (`clinica_id`,`tipo_formulario_atencion`,`estado`);

--
-- Indices de la tabla `sesiones_usuario`
--
ALTER TABLE `sesiones_usuario`
  ADD PRIMARY KEY (`id_sesion`),
  ADD KEY `fk_ses_clinica` (`clinica_id`),
  ADD KEY `fk_ses_usuario` (`usuario_id`);

--
-- Indices de la tabla `sexo`
--
ALTER TABLE `sexo`
  ADD PRIMARY KEY (`id_sexo`);

--
-- Indices de la tabla `signos_vitales`
--
ALTER TABLE `signos_vitales`
  ADD PRIMARY KEY (`id_signo_vital`),
  ADD KEY `fk_sv_clinica` (`clinica_id`),
  ADD KEY `fk_sv_sede` (`sede_id`),
  ADD KEY `fk_sv_at` (`atencion_id`),
  ADD KEY `fk_sv_emp` (`registrado_por`);

--
-- Indices de la tabla `solicitudes_transfusion`
--
ALTER TABLE `solicitudes_transfusion`
  ADD PRIMARY KEY (`id_solicitud`),
  ADD KEY `fk_st_clinica` (`clinica_id`),
  ADD KEY `fk_st_sede` (`sede_id`),
  ADD KEY `fk_st_at` (`atencion_id`),
  ADD KEY `fk_st_med` (`profesional_id`);

--
-- Indices de la tabla `suscripciones`
--
ALTER TABLE `suscripciones`
  ADD PRIMARY KEY (`id_suscripcion`),
  ADD KEY `fk_sub_plan` (`plan_id`),
  ADD KEY `idx_sub_clinica_estado` (`clinica_id`,`estado`);

--
-- Indices de la tabla `suscripcion_consumos`
--
ALTER TABLE `suscripcion_consumos`
  ADD PRIMARY KEY (`id_consumo`),
  ADD UNIQUE KEY `uk_sc_periodo` (`clinica_id`,`suscripcion_id`,`periodo`),
  ADD KEY `fk_sc_sub` (`suscripcion_id`);

--
-- Indices de la tabla `suscripcion_historial`
--
ALTER TABLE `suscripcion_historial`
  ADD PRIMARY KEY (`id_historial`);

--
-- Indices de la tabla `system_backups`
--
ALTER TABLE `system_backups`
  ADD PRIMARY KEY (`id_backup`);

--
-- Indices de la tabla `tamano_equipo`
--
ALTER TABLE `tamano_equipo`
  ADD PRIMARY KEY (`id_tamano_equipo`),
  ADD UNIQUE KEY `uq_tamano_equipo_codigo` (`codigo`);

--
-- Indices de la tabla `tarifas_procedimiento`
--
ALTER TABLE `tarifas_procedimiento`
  ADD PRIMARY KEY (`id_tarifa`),
  ADD KEY `fk_tp_clinica` (`clinica_id`),
  ADD KEY `fk_tp_proc` (`procedimiento_id`),
  ADD KEY `fk_tp_fin` (`financiador_id`);

--
-- Indices de la tabla `tipos_documento_gestion`
--
ALTER TABLE `tipos_documento_gestion`
  ADD PRIMARY KEY (`id_tipo_documento`),
  ADD UNIQUE KEY `uk_tdg` (`clinica_id`,`codigo`);

--
-- Indices de la tabla `tipos_equipo_biomedico`
--
ALTER TABLE `tipos_equipo_biomedico`
  ADD PRIMARY KEY (`id_tipo_equipo`),
  ADD UNIQUE KEY `uk_teb` (`clinica_id`,`nombre`);

--
-- Indices de la tabla `tipo_documento`
--
ALTER TABLE `tipo_documento`
  ADD PRIMARY KEY (`id_tipo_documento`);

--
-- Indices de la tabla `transferencias_almacen`
--
ALTER TABLE `transferencias_almacen`
  ADD PRIMARY KEY (`id_transferencia`),
  ADD UNIQUE KEY `uk_ta_codigo` (`clinica_id`,`codigo`),
  ADD KEY `fk_ta_or` (`almacen_origen_id`),
  ADD KEY `fk_ta_de` (`almacen_destino_id`),
  ADD KEY `fk_ta_sol` (`solicitado_por`),
  ADD KEY `fk_ta_apr` (`aprobado_por`);

--
-- Indices de la tabla `transferencia_detalle`
--
ALTER TABLE `transferencia_detalle`
  ADD PRIMARY KEY (`id_detalle`),
  ADD KEY `fk_td_clinica` (`clinica_id`),
  ADD KEY `fk_td_ta` (`transferencia_id`),
  ADD KEY `fk_td_prod` (`producto_id`),
  ADD KEY `fk_td_lote` (`lote_id`);

--
-- Indices de la tabla `transfusiones`
--
ALTER TABLE `transfusiones`
  ADD PRIMARY KEY (`id_transfusion`),
  ADD KEY `fk_tr_clinica` (`clinica_id`),
  ADD KEY `fk_tr_sol` (`solicitud_id`),
  ADD KEY `fk_tr_hemo` (`hemocomponente_id`),
  ADD KEY `fk_tr_emp` (`administrado_por`);

--
-- Indices de la tabla `tratamiento_dental_sesiones`
--
ALTER TABLE `tratamiento_dental_sesiones`
  ADD PRIMARY KEY (`id_sesion_dental`),
  ADD UNIQUE KEY `uk_sesion_dental` (`clinica_id`,`plan_dental_id`,`numero_sesion`),
  ADD KEY `fk_tds_plan` (`plan_dental_id`),
  ADD KEY `fk_tds_det` (`detalle_plan_dental_id`),
  ADD KEY `fk_tds_at` (`atencion_id`),
  ADD KEY `fk_tds_prof` (`profesional_id`);

--
-- Indices de la tabla `triaje_emergencia`
--
ALTER TABLE `triaje_emergencia`
  ADD PRIMARY KEY (`id_triaje`),
  ADD KEY `fk_te_clinica` (`clinica_id`),
  ADD KEY `fk_te_sede` (`sede_id`),
  ADD KEY `fk_te_at` (`atencion_id`),
  ADD KEY `fk_te_emp` (`registrado_por`);

--
-- Indices de la tabla `turnos`
--
ALTER TABLE `turnos`
  ADD PRIMARY KEY (`id_turno`),
  ADD UNIQUE KEY `uk_turn` (`clinica_id`,`sede_id`,`codigo`),
  ADD KEY `fk_turn_sede` (`sede_id`);

--
-- Indices de la tabla `turnos_personal`
--
ALTER TABLE `turnos_personal`
  ADD PRIMARY KEY (`id_turno_personal`),
  ADD UNIQUE KEY `uk_tpe` (`clinica_id`,`sede_id`,`codigo`),
  ADD KEY `fk_tpe_sede` (`sede_id`);

--
-- Indices de la tabla `unidades_medida`
--
ALTER TABLE `unidades_medida`
  ADD PRIMARY KEY (`id_unidad`),
  ADD UNIQUE KEY `uk_um` (`clinica_id`,`codigo`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id_usuario`),
  ADD UNIQUE KEY `uuid` (`uuid`),
  ADD UNIQUE KEY `uk_usr_clinica_username` (`clinica_id`,`username`),
  ADD KEY `fk_usr_sede` (`sede_id`),
  ADD KEY `idx_usr_clinica_email` (`clinica_id`,`email`),
  ADD KEY `idx_usr_clinica_estado` (`clinica_id`,`estado`);

--
-- Indices de la tabla `usuarios_clinicas`
--
ALTER TABLE `usuarios_clinicas`
  ADD PRIMARY KEY (`id_usuario_clinica`),
  ADD UNIQUE KEY `uk_usuario_clinica` (`usuario_id`,`clinica_id`),
  ADD KEY `idx_uc_clinica` (`clinica_id`,`estado`);

--
-- Indices de la tabla `usuario_clinica_roles`
--
ALTER TABLE `usuario_clinica_roles`
  ADD PRIMARY KEY (`usuario_clinica_id`,`rol_id`),
  ADD KEY `fk_ucr_rol` (`rol_id`);

--
-- Indices de la tabla `usuario_rol`
--
ALTER TABLE `usuario_rol`
  ADD PRIMARY KEY (`usuario_id`,`rol_id`),
  ADD KEY `fk_ur_clinica` (`clinica_id`),
  ADD KEY `fk_ur_rol` (`rol_id`);

--
-- Indices de la tabla `usuario_sedes`
--
ALTER TABLE `usuario_sedes`
  ADD PRIMARY KEY (`usuario_id`,`clinica_id`,`sede_id`),
  ADD KEY `clinica_id` (`clinica_id`),
  ADD KEY `sede_id` (`sede_id`);

--
-- Indices de la tabla `vacunas_catalogo`
--
ALTER TABLE `vacunas_catalogo`
  ADD PRIMARY KEY (`id_vacuna`),
  ADD UNIQUE KEY `uk_vac` (`clinica_id`,`codigo`);

--
-- Indices de la tabla `verificaciones_email`
--
ALTER TABLE `verificaciones_email`
  ADD PRIMARY KEY (`id_verificacion`),
  ADD UNIQUE KEY `token_hash` (`token_hash`);

--
-- Indices de la tabla `zona_horaria`
--
ALTER TABLE `zona_horaria`
  ADD PRIMARY KEY (`id_zona_horaria`),
  ADD UNIQUE KEY `uq_zona_horaria_codigo` (`codigo`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `accesos_soporte_saas`
--
ALTER TABLE `accesos_soporte_saas`
  MODIFY `id_acceso` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `alergias_catalogo`
--
ALTER TABLE `alergias_catalogo`
  MODIFY `id_alergia` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `almacenes`
--
ALTER TABLE `almacenes`
  MODIFY `id_almacen` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `antecedentes_catalogo`
--
ALTER TABLE `antecedentes_catalogo`
  MODIFY `id_antecedente` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `archivos_gestion`
--
ALTER TABLE `archivos_gestion`
  MODIFY `id_archivo` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `areas`
--
ALTER TABLE `areas`
  MODIFY `id_area` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `asientos_contables`
--
ALTER TABLE `asientos_contables`
  MODIFY `id_asiento` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `asiento_detalle`
--
ALTER TABLE `asiento_detalle`
  MODIFY `id_detalle` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `atenciones`
--
ALTER TABLE `atenciones`
  MODIFY `id_atencion` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `atencion_diagnostico`
--
ALTER TABLE `atencion_diagnostico`
  MODIFY `id_atencion_diagnostico` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `atencion_procedimiento`
--
ALTER TABLE `atencion_procedimiento`
  MODIFY `id_atencion_procedimiento` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `audit_logs`
--
ALTER TABLE `audit_logs`
  MODIFY `id_audit` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `cajas`
--
ALTER TABLE `cajas`
  MODIFY `id_caja` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `caja_sesiones`
--
ALTER TABLE `caja_sesiones`
  MODIFY `id_caja_sesion` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `camas`
--
ALTER TABLE `camas`
  MODIFY `id_cama` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `cama_movimientos`
--
ALTER TABLE `cama_movimientos`
  MODIFY `id_movimiento` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `cambios_turno_personal`
--
ALTER TABLE `cambios_turno_personal`
  MODIFY `id_cambio_turno` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `cargos`
--
ALTER TABLE `cargos`
  MODIFY `id_cargo` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `categorias_producto`
--
ALTER TABLE `categorias_producto`
  MODIFY `id_categoria` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `cirugias`
--
ALTER TABLE `cirugias`
  MODIFY `id_cirugia` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `cirugia_equipo`
--
ALTER TABLE `cirugia_equipo`
  MODIFY `id_cirugia_equipo` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `cirugia_insumos`
--
ALTER TABLE `cirugia_insumos`
  MODIFY `id_cirugia_insumo` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `cirugia_notas_operatorias`
--
ALTER TABLE `cirugia_notas_operatorias`
  MODIFY `id_nota_operatoria` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `citas`
--
ALTER TABLE `citas`
  MODIFY `id_cita` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=203;

--
-- AUTO_INCREMENT de la tabla `cita_reprogramaciones`
--
ALTER TABLE `cita_reprogramaciones`
  MODIFY `id_reprogramacion` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `clinical_access_logs`
--
ALTER TABLE `clinical_access_logs`
  MODIFY `id_access` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `clinicas`
--
ALTER TABLE `clinicas`
  MODIFY `id_clinica` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `clinica_configuracion`
--
ALTER TABLE `clinica_configuracion`
  MODIFY `id_config` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT de la tabla `clinica_facturacion_config`
--
ALTER TABLE `clinica_facturacion_config`
  MODIFY `id_config` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `compras`
--
ALTER TABLE `compras`
  MODIFY `id_compra` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `compra_detalle`
--
ALTER TABLE `compra_detalle`
  MODIFY `id_detalle` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `comprobantes`
--
ALTER TABLE `comprobantes`
  MODIFY `id_comprobante` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `comprobante_detalle`
--
ALTER TABLE `comprobante_detalle`
  MODIFY `id_detalle` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `consentimientos`
--
ALTER TABLE `consentimientos`
  MODIFY `id_consentimiento` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `consultas_medicas`
--
ALTER TABLE `consultas_medicas`
  MODIFY `id_consulta` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `consultorios`
--
ALTER TABLE `consultorios`
  MODIFY `id_consultorio` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `contrarreferencias`
--
ALTER TABLE `contrarreferencias`
  MODIFY `id_contrarreferencia` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `controles_prenatales`
--
ALTER TABLE `controles_prenatales`
  MODIFY `id_control_prenatal` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `correlativos_comprobante`
--
ALTER TABLE `correlativos_comprobante`
  MODIFY `id_correlativo` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `cuentas_contables`
--
ALTER TABLE `cuentas_contables`
  MODIFY `id_cuenta` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `diagnosticos_cie10`
--
ALTER TABLE `diagnosticos_cie10`
  MODIFY `id_diagnostico` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `dietas_catalogo`
--
ALTER TABLE `dietas_catalogo`
  MODIFY `id_dieta` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `dispensaciones`
--
ALTER TABLE `dispensaciones`
  MODIFY `id_dispensacion` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `dispensacion_detalle`
--
ALTER TABLE `dispensacion_detalle`
  MODIFY `id_detalle` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `documentos_gestion`
--
ALTER TABLE `documentos_gestion`
  MODIFY `id_documento_gestion` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `documentos_paciente`
--
ALTER TABLE `documentos_paciente`
  MODIFY `id_documento` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `documento_adjuntos`
--
ALTER TABLE `documento_adjuntos`
  MODIFY `id_adjunto` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `documento_derivaciones`
--
ALTER TABLE `documento_derivaciones`
  MODIFY `id_derivacion` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `documento_seguimiento`
--
ALTER TABLE `documento_seguimiento`
  MODIFY `id_seguimiento` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `donaciones_sangre`
--
ALTER TABLE `donaciones_sangre`
  MODIFY `id_donacion` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `donantes`
--
ALTER TABLE `donantes`
  MODIFY `id_donante` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `embarazos`
--
ALTER TABLE `embarazos`
  MODIFY `id_embarazo` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `emergencia_observacion`
--
ALTER TABLE `emergencia_observacion`
  MODIFY `id_observacion` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `empleados`
--
ALTER TABLE `empleados`
  MODIFY `id_empleado` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `entrega_dietas`
--
ALTER TABLE `entrega_dietas`
  MODIFY `id_entrega` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `equipos_biomedicos`
--
ALTER TABLE `equipos_biomedicos`
  MODIFY `id_equipo` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `equipo_incidentes`
--
ALTER TABLE `equipo_incidentes`
  MODIFY `id_incidente` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `especialidades`
--
ALTER TABLE `especialidades`
  MODIFY `id_especialidad` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `especialidad_principal`
--
ALTER TABLE `especialidad_principal`
  MODIFY `id_especialidad` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de la tabla `estado_civil`
--
ALTER TABLE `estado_civil`
  MODIFY `id_estado_civil` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `estudios_imagenes`
--
ALTER TABLE `estudios_imagenes`
  MODIFY `id_estudio` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `evaluaciones_nutricionales`
--
ALTER TABLE `evaluaciones_nutricionales`
  MODIFY `id_evaluacion` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `evoluciones_medicas`
--
ALTER TABLE `evoluciones_medicas`
  MODIFY `id_evolucion` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `examenes_laboratorio`
--
ALTER TABLE `examenes_laboratorio`
  MODIFY `id_examen` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `facturacion_electronica`
--
ALTER TABLE `facturacion_electronica`
  MODIFY `id_facturacion` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `facturacion_jobs`
--
ALTER TABLE `facturacion_jobs`
  MODIFY `id_job` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `facturas_saas`
--
ALTER TABLE `facturas_saas`
  MODIFY `id_factura_saas` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `financiadores`
--
ALTER TABLE `financiadores`
  MODIFY `id_financiador` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `grupo_sanguineo`
--
ALTER TABLE `grupo_sanguineo`
  MODIFY `id_grupo_sanguineo` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de la tabla `habitaciones`
--
ALTER TABLE `habitaciones`
  MODIFY `id_habitacion` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `hemocomponentes`
--
ALTER TABLE `hemocomponentes`
  MODIFY `id_hemocomponente` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `hospitalizaciones`
--
ALTER TABLE `hospitalizaciones`
  MODIFY `id_hospitalizacion` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `imagen_ordenes`
--
ALTER TABLE `imagen_ordenes`
  MODIFY `id_orden` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `imagen_orden_detalle`
--
ALTER TABLE `imagen_orden_detalle`
  MODIFY `id_detalle` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `imagen_resultados`
--
ALTER TABLE `imagen_resultados`
  MODIFY `id_resultado` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `integraciones`
--
ALTER TABLE `integraciones`
  MODIFY `id_integracion` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `integracion_logs`
--
ALTER TABLE `integracion_logs`
  MODIFY `id_log` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `interconsultas`
--
ALTER TABLE `interconsultas`
  MODIFY `id_interconsulta` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `inventario_movimientos`
--
ALTER TABLE `inventario_movimientos`
  MODIFY `id_movimiento` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `laboratorio_muestras`
--
ALTER TABLE `laboratorio_muestras`
  MODIFY `id_muestra` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `laboratorio_ordenes`
--
ALTER TABLE `laboratorio_ordenes`
  MODIFY `id_orden` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `laboratorio_orden_detalle`
--
ALTER TABLE `laboratorio_orden_detalle`
  MODIFY `id_detalle` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `laboratorio_parametros`
--
ALTER TABLE `laboratorio_parametros`
  MODIFY `id_parametro` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `laboratorio_referencias`
--
ALTER TABLE `laboratorio_referencias`
  MODIFY `id_referencia` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `laboratorio_resultados`
--
ALTER TABLE `laboratorio_resultados`
  MODIFY `id_resultado` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `login_intentos`
--
ALTER TABLE `login_intentos`
  MODIFY `id_intento` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `mantenimientos_equipos`
--
ALTER TABLE `mantenimientos_equipos`
  MODIFY `id_mantenimiento` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `modulos_saas`
--
ALTER TABLE `modulos_saas`
  MODIFY `id_modulo` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT de la tabla `moneda_base`
--
ALTER TABLE `moneda_base`
  MODIFY `id_moneda` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `notas_enfermeria`
--
ALTER TABLE `notas_enfermeria`
  MODIFY `id_nota` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `notificaciones`
--
ALTER TABLE `notificaciones`
  MODIFY `id_notificacion` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `odontogramas`
--
ALTER TABLE `odontogramas`
  MODIFY `id_odontograma` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `odontograma_piezas`
--
ALTER TABLE `odontograma_piezas`
  MODIFY `id_odontograma_pieza` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `odontograma_superficies`
--
ALTER TABLE `odontograma_superficies`
  MODIFY `id_odontograma_superficie` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `odontologia_condiciones_catalogo`
--
ALTER TABLE `odontologia_condiciones_catalogo`
  MODIFY `id_condicion` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT de la tabla `odontologia_consultas`
--
ALTER TABLE `odontologia_consultas`
  MODIFY `id_consulta_odontologica` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `onboarding`
--
ALTER TABLE `onboarding`
  MODIFY `id_onboarding` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `onboarding_pasos`
--
ALTER TABLE `onboarding_pasos`
  MODIFY `id_paso` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `ordenes_compra`
--
ALTER TABLE `ordenes_compra`
  MODIFY `id_orden_compra` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `ordenes_medicas`
--
ALTER TABLE `ordenes_medicas`
  MODIFY `id_orden` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `orden_compra_detalle`
--
ALTER TABLE `orden_compra_detalle`
  MODIFY `id_detalle` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `pacientes`
--
ALTER TABLE `pacientes`
  MODIFY `id_paciente` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `paciente_alergias`
--
ALTER TABLE `paciente_alergias`
  MODIFY `id_paciente_alergia` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `paciente_antecedentes`
--
ALTER TABLE `paciente_antecedentes`
  MODIFY `id_paciente_antecedente` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `paciente_seguro`
--
ALTER TABLE `paciente_seguro`
  MODIFY `id_paciente_seguro` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `paciente_vacunas`
--
ALTER TABLE `paciente_vacunas`
  MODIFY `id_paciente_vacuna` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `pagos`
--
ALTER TABLE `pagos`
  MODIFY `id_pago` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `pagos_saas`
--
ALTER TABLE `pagos_saas`
  MODIFY `id_pago_saas` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `partos`
--
ALTER TABLE `partos`
  MODIFY `id_parto` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `patologia_estudios`
--
ALTER TABLE `patologia_estudios`
  MODIFY `id_estudio_patologia` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `patologia_muestras`
--
ALTER TABLE `patologia_muestras`
  MODIFY `id_muestra_patologia` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `patologia_ordenes`
--
ALTER TABLE `patologia_ordenes`
  MODIFY `id_orden_patologia` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `patologia_resultados`
--
ALTER TABLE `patologia_resultados`
  MODIFY `id_resultado_patologia` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `periodontogramas`
--
ALTER TABLE `periodontogramas`
  MODIFY `id_periodontograma` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `periodontograma_mediciones`
--
ALTER TABLE `periodontograma_mediciones`
  MODIFY `id_medicion` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `permisos`
--
ALTER TABLE `permisos`
  MODIFY `id_permiso` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=55;

--
-- AUTO_INCREMENT de la tabla `planes`
--
ALTER TABLE `planes`
  MODIFY `id_plan` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `planes_tratamiento_dental`
--
ALTER TABLE `planes_tratamiento_dental`
  MODIFY `id_plan_dental` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `plan_tratamiento_dental_detalle`
--
ALTER TABLE `plan_tratamiento_dental_detalle`
  MODIFY `id_detalle_plan_dental` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `prescripciones_dieta`
--
ALTER TABLE `prescripciones_dieta`
  MODIFY `id_prescripcion` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `procedimientos`
--
ALTER TABLE `procedimientos`
  MODIFY `id_procedimiento` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `productos`
--
ALTER TABLE `productos`
  MODIFY `id_producto` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `producto_lotes`
--
ALTER TABLE `producto_lotes`
  MODIFY `id_lote` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `profesionales_salud`
--
ALTER TABLE `profesionales_salud`
  MODIFY `id_profesional` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `programacion_enfermeria`
--
ALTER TABLE `programacion_enfermeria`
  MODIFY `id_programacion_enfermeria` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `programacion_medica`
--
ALTER TABLE `programacion_medica`
  MODIFY `id_programacion` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT de la tabla `proveedores`
--
ALTER TABLE `proveedores`
  MODIFY `id_proveedor` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `psicologia_consultas`
--
ALTER TABLE `psicologia_consultas`
  MODIFY `id_consulta_psicologia` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `psicologia_planes_intervencion`
--
ALTER TABLE `psicologia_planes_intervencion`
  MODIFY `id_plan_intervencion` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `psicologia_sesiones`
--
ALTER TABLE `psicologia_sesiones`
  MODIFY `id_sesion_psicologia` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `psiquiatria_consultas`
--
ALTER TABLE `psiquiatria_consultas`
  MODIFY `id_consulta_psiquiatria` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `quirofanos`
--
ALTER TABLE `quirofanos`
  MODIFY `id_quirofano` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `recetas`
--
ALTER TABLE `recetas`
  MODIFY `id_receta` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `receta_detalle`
--
ALTER TABLE `receta_detalle`
  MODIFY `id_receta_detalle` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `recien_nacidos`
--
ALTER TABLE `recien_nacidos`
  MODIFY `id_recien_nacido` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `recuperacion_password`
--
ALTER TABLE `recuperacion_password`
  MODIFY `id_recuperacion` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de la tabla `referencias`
--
ALTER TABLE `referencias`
  MODIFY `id_referencia` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `roles`
--
ALTER TABLE `roles`
  MODIFY `id_rol` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `saas_config`
--
ALTER TABLE `saas_config`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `salud_mental_aplicaciones`
--
ALTER TABLE `salud_mental_aplicaciones`
  MODIFY `id_aplicacion` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `salud_mental_examen_mental`
--
ALTER TABLE `salud_mental_examen_mental`
  MODIFY `id_examen_mental` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `salud_mental_instrumentos`
--
ALTER TABLE `salud_mental_instrumentos`
  MODIFY `id_instrumento` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `sedes`
--
ALTER TABLE `sedes`
  MODIFY `id_sede` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `servicios`
--
ALTER TABLE `servicios`
  MODIFY `id_servicio` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `sesiones_usuario`
--
ALTER TABLE `sesiones_usuario`
  MODIFY `id_sesion` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `sexo`
--
ALTER TABLE `sexo`
  MODIFY `id_sexo` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `signos_vitales`
--
ALTER TABLE `signos_vitales`
  MODIFY `id_signo_vital` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `solicitudes_transfusion`
--
ALTER TABLE `solicitudes_transfusion`
  MODIFY `id_solicitud` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `suscripciones`
--
ALTER TABLE `suscripciones`
  MODIFY `id_suscripcion` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `suscripcion_consumos`
--
ALTER TABLE `suscripcion_consumos`
  MODIFY `id_consumo` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `suscripcion_historial`
--
ALTER TABLE `suscripcion_historial`
  MODIFY `id_historial` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `system_backups`
--
ALTER TABLE `system_backups`
  MODIFY `id_backup` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `tamano_equipo`
--
ALTER TABLE `tamano_equipo`
  MODIFY `id_tamano_equipo` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `tarifas_procedimiento`
--
ALTER TABLE `tarifas_procedimiento`
  MODIFY `id_tarifa` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `tipos_documento_gestion`
--
ALTER TABLE `tipos_documento_gestion`
  MODIFY `id_tipo_documento` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `tipos_equipo_biomedico`
--
ALTER TABLE `tipos_equipo_biomedico`
  MODIFY `id_tipo_equipo` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `tipo_documento`
--
ALTER TABLE `tipo_documento`
  MODIFY `id_tipo_documento` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `transferencias_almacen`
--
ALTER TABLE `transferencias_almacen`
  MODIFY `id_transferencia` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `transferencia_detalle`
--
ALTER TABLE `transferencia_detalle`
  MODIFY `id_detalle` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `transfusiones`
--
ALTER TABLE `transfusiones`
  MODIFY `id_transfusion` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `tratamiento_dental_sesiones`
--
ALTER TABLE `tratamiento_dental_sesiones`
  MODIFY `id_sesion_dental` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `triaje_emergencia`
--
ALTER TABLE `triaje_emergencia`
  MODIFY `id_triaje` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `turnos`
--
ALTER TABLE `turnos`
  MODIFY `id_turno` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `turnos_personal`
--
ALTER TABLE `turnos_personal`
  MODIFY `id_turno_personal` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `unidades_medida`
--
ALTER TABLE `unidades_medida`
  MODIFY `id_unidad` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id_usuario` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `usuarios_clinicas`
--
ALTER TABLE `usuarios_clinicas`
  MODIFY `id_usuario_clinica` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `vacunas_catalogo`
--
ALTER TABLE `vacunas_catalogo`
  MODIFY `id_vacuna` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `verificaciones_email`
--
ALTER TABLE `verificaciones_email`
  MODIFY `id_verificacion` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `zona_horaria`
--
ALTER TABLE `zona_horaria`
  MODIFY `id_zona_horaria` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `alergias_catalogo`
--
ALTER TABLE `alergias_catalogo`
  ADD CONSTRAINT `fk_alg_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`);

--
-- Filtros para la tabla `almacenes`
--
ALTER TABLE `almacenes`
  ADD CONSTRAINT `fk_alm_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`),
  ADD CONSTRAINT `fk_alm_sede` FOREIGN KEY (`sede_id`) REFERENCES `sedes` (`id_sede`);

--
-- Filtros para la tabla `antecedentes_catalogo`
--
ALTER TABLE `antecedentes_catalogo`
  ADD CONSTRAINT `fk_ant_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`);

--
-- Filtros para la tabla `archivos_gestion`
--
ALTER TABLE `archivos_gestion`
  ADD CONSTRAINT `fk_ag_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`),
  ADD CONSTRAINT `fk_ag_doc` FOREIGN KEY (`documento_gestion_id`) REFERENCES `documentos_gestion` (`id_documento_gestion`),
  ADD CONSTRAINT `fk_ag_usr` FOREIGN KEY (`archivado_por`) REFERENCES `usuarios` (`id_usuario`);

--
-- Filtros para la tabla `areas`
--
ALTER TABLE `areas`
  ADD CONSTRAINT `fk_area_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`),
  ADD CONSTRAINT `fk_area_sede` FOREIGN KEY (`sede_id`) REFERENCES `sedes` (`id_sede`);

--
-- Filtros para la tabla `asientos_contables`
--
ALTER TABLE `asientos_contables`
  ADD CONSTRAINT `fk_ac_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`),
  ADD CONSTRAINT `fk_ac_sede` FOREIGN KEY (`sede_id`) REFERENCES `sedes` (`id_sede`);

--
-- Filtros para la tabla `asiento_detalle`
--
ALTER TABLE `asiento_detalle`
  ADD CONSTRAINT `fk_acd_asiento` FOREIGN KEY (`asiento_id`) REFERENCES `asientos_contables` (`id_asiento`),
  ADD CONSTRAINT `fk_acd_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`),
  ADD CONSTRAINT `fk_acd_cuenta` FOREIGN KEY (`cuenta_id`) REFERENCES `cuentas_contables` (`id_cuenta`);

--
-- Filtros para la tabla `atenciones`
--
ALTER TABLE `atenciones`
  ADD CONSTRAINT `fk_at_cita` FOREIGN KEY (`cita_id`) REFERENCES `citas` (`id_cita`),
  ADD CONSTRAINT `fk_at_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`),
  ADD CONSTRAINT `fk_at_fin` FOREIGN KEY (`financiador_id`) REFERENCES `financiadores` (`id_financiador`),
  ADD CONSTRAINT `fk_at_med` FOREIGN KEY (`profesional_id`) REFERENCES `profesionales_salud` (`id_profesional`),
  ADD CONSTRAINT `fk_at_pac` FOREIGN KEY (`paciente_id`) REFERENCES `pacientes` (`id_paciente`),
  ADD CONSTRAINT `fk_at_sede` FOREIGN KEY (`sede_id`) REFERENCES `sedes` (`id_sede`),
  ADD CONSTRAINT `fk_at_serv` FOREIGN KEY (`servicio_id`) REFERENCES `servicios` (`id_servicio`);

--
-- Filtros para la tabla `atencion_diagnostico`
--
ALTER TABLE `atencion_diagnostico`
  ADD CONSTRAINT `fk_ad_at` FOREIGN KEY (`atencion_id`) REFERENCES `atenciones` (`id_atencion`),
  ADD CONSTRAINT `fk_ad_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`),
  ADD CONSTRAINT `fk_ad_dx` FOREIGN KEY (`diagnostico_id`) REFERENCES `diagnosticos_cie10` (`id_diagnostico`);

--
-- Filtros para la tabla `atencion_procedimiento`
--
ALTER TABLE `atencion_procedimiento`
  ADD CONSTRAINT `fk_ap_at` FOREIGN KEY (`atencion_id`) REFERENCES `atenciones` (`id_atencion`),
  ADD CONSTRAINT `fk_ap_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`),
  ADD CONSTRAINT `fk_ap_emp` FOREIGN KEY (`realizado_por`) REFERENCES `empleados` (`id_empleado`),
  ADD CONSTRAINT `fk_ap_proc` FOREIGN KEY (`procedimiento_id`) REFERENCES `procedimientos` (`id_procedimiento`);

--
-- Filtros para la tabla `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD CONSTRAINT `fk_al_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`),
  ADD CONSTRAINT `fk_al_sede` FOREIGN KEY (`sede_id`) REFERENCES `sedes` (`id_sede`),
  ADD CONSTRAINT `fk_al_usr` FOREIGN KEY (`user_id`) REFERENCES `usuarios` (`id_usuario`);

--
-- Filtros para la tabla `cajas`
--
ALTER TABLE `cajas`
  ADD CONSTRAINT `fk_caja_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`),
  ADD CONSTRAINT `fk_caja_sede` FOREIGN KEY (`sede_id`) REFERENCES `sedes` (`id_sede`);

--
-- Filtros para la tabla `caja_sesiones`
--
ALTER TABLE `caja_sesiones`
  ADD CONSTRAINT `fk_cs_caja` FOREIGN KEY (`caja_id`) REFERENCES `cajas` (`id_caja`),
  ADD CONSTRAINT `fk_cs_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`),
  ADD CONSTRAINT `fk_cs_sede` FOREIGN KEY (`sede_id`) REFERENCES `sedes` (`id_sede`),
  ADD CONSTRAINT `fk_cs_usr` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id_usuario`);

--
-- Filtros para la tabla `camas`
--
ALTER TABLE `camas`
  ADD CONSTRAINT `fk_cama_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`),
  ADD CONSTRAINT `fk_cama_hab` FOREIGN KEY (`habitacion_id`) REFERENCES `habitaciones` (`id_habitacion`),
  ADD CONSTRAINT `fk_cama_sede` FOREIGN KEY (`sede_id`) REFERENCES `sedes` (`id_sede`);

--
-- Filtros para la tabla `cama_movimientos`
--
ALTER TABLE `cama_movimientos`
  ADD CONSTRAINT `fk_cmov_cama` FOREIGN KEY (`cama_id`) REFERENCES `camas` (`id_cama`),
  ADD CONSTRAINT `fk_cmov_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`),
  ADD CONSTRAINT `fk_cmov_hosp` FOREIGN KEY (`hospitalizacion_id`) REFERENCES `hospitalizaciones` (`id_hospitalizacion`);

--
-- Filtros para la tabla `cambios_turno_personal`
--
ALTER TABLE `cambios_turno_personal`
  ADD CONSTRAINT `fk_ctp_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`),
  ADD CONSTRAINT `fk_ctp_emp` FOREIGN KEY (`empleado_reemplazo_id`) REFERENCES `empleados` (`id_empleado`),
  ADD CONSTRAINT `fk_ctp_prog` FOREIGN KEY (`programacion_origen_id`) REFERENCES `programacion_enfermeria` (`id_programacion_enfermeria`),
  ADD CONSTRAINT `fk_ctp_usr` FOREIGN KEY (`aprobado_por`) REFERENCES `usuarios` (`id_usuario`);

--
-- Filtros para la tabla `cargos`
--
ALTER TABLE `cargos`
  ADD CONSTRAINT `fk_cargo_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`);

--
-- Filtros para la tabla `categorias_producto`
--
ALTER TABLE `categorias_producto`
  ADD CONSTRAINT `fk_cp_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`);

--
-- Filtros para la tabla `cirugias`
--
ALTER TABLE `cirugias`
  ADD CONSTRAINT `fk_cir_at` FOREIGN KEY (`atencion_id`) REFERENCES `atenciones` (`id_atencion`),
  ADD CONSTRAINT `fk_cir_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`),
  ADD CONSTRAINT `fk_cir_ma` FOREIGN KEY (`medico_anestesiologo_id`) REFERENCES `profesionales_salud` (`id_profesional`),
  ADD CONSTRAINT `fk_cir_mc` FOREIGN KEY (`medico_cirujano_id`) REFERENCES `profesionales_salud` (`id_profesional`),
  ADD CONSTRAINT `fk_cir_qui` FOREIGN KEY (`quirofano_id`) REFERENCES `quirofanos` (`id_quirofano`),
  ADD CONSTRAINT `fk_cir_sede` FOREIGN KEY (`sede_id`) REFERENCES `sedes` (`id_sede`);

--
-- Filtros para la tabla `cirugia_equipo`
--
ALTER TABLE `cirugia_equipo`
  ADD CONSTRAINT `fk_ceq_cir` FOREIGN KEY (`cirugia_id`) REFERENCES `cirugias` (`id_cirugia`),
  ADD CONSTRAINT `fk_ceq_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`),
  ADD CONSTRAINT `fk_ceq_emp` FOREIGN KEY (`empleado_id`) REFERENCES `empleados` (`id_empleado`);

--
-- Filtros para la tabla `cirugia_insumos`
--
ALTER TABLE `cirugia_insumos`
  ADD CONSTRAINT `fk_ci_cir` FOREIGN KEY (`cirugia_id`) REFERENCES `cirugias` (`id_cirugia`),
  ADD CONSTRAINT `fk_ci_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`),
  ADD CONSTRAINT `fk_ci_lote` FOREIGN KEY (`lote_id`) REFERENCES `producto_lotes` (`id_lote`),
  ADD CONSTRAINT `fk_ci_prod` FOREIGN KEY (`producto_id`) REFERENCES `productos` (`id_producto`);

--
-- Filtros para la tabla `cirugia_notas_operatorias`
--
ALTER TABLE `cirugia_notas_operatorias`
  ADD CONSTRAINT `fk_cno_cir` FOREIGN KEY (`cirugia_id`) REFERENCES `cirugias` (`id_cirugia`),
  ADD CONSTRAINT `fk_cno_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`);

--
-- Filtros para la tabla `citas`
--
ALTER TABLE `citas`
  ADD CONSTRAINT `fk_cita_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`),
  ADD CONSTRAINT `fk_cita_fin` FOREIGN KEY (`financiador_id`) REFERENCES `financiadores` (`id_financiador`),
  ADD CONSTRAINT `fk_cita_pac` FOREIGN KEY (`paciente_id`) REFERENCES `pacientes` (`id_paciente`),
  ADD CONSTRAINT `fk_cita_prog` FOREIGN KEY (`programacion_id`) REFERENCES `programacion_medica` (`id_programacion`),
  ADD CONSTRAINT `fk_cita_sede` FOREIGN KEY (`sede_id`) REFERENCES `sedes` (`id_sede`);

--
-- Filtros para la tabla `cita_reprogramaciones`
--
ALTER TABLE `cita_reprogramaciones`
  ADD CONSTRAINT `fk_cr_cita` FOREIGN KEY (`cita_id`) REFERENCES `citas` (`id_cita`),
  ADD CONSTRAINT `fk_cr_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`),
  ADD CONSTRAINT `fk_cr_pa` FOREIGN KEY (`programacion_anterior_id`) REFERENCES `programacion_medica` (`id_programacion`),
  ADD CONSTRAINT `fk_cr_pn` FOREIGN KEY (`programacion_nueva_id`) REFERENCES `programacion_medica` (`id_programacion`),
  ADD CONSTRAINT `fk_cr_usr` FOREIGN KEY (`realizado_por`) REFERENCES `usuarios` (`id_usuario`);

--
-- Filtros para la tabla `clinical_access_logs`
--
ALTER TABLE `clinical_access_logs`
  ADD CONSTRAINT `fk_cal_at` FOREIGN KEY (`atencion_id`) REFERENCES `atenciones` (`id_atencion`),
  ADD CONSTRAINT `fk_cal_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`),
  ADD CONSTRAINT `fk_cal_pac` FOREIGN KEY (`paciente_id`) REFERENCES `pacientes` (`id_paciente`),
  ADD CONSTRAINT `fk_cal_sede` FOREIGN KEY (`sede_id`) REFERENCES `sedes` (`id_sede`),
  ADD CONSTRAINT `fk_cal_usr` FOREIGN KEY (`user_id`) REFERENCES `usuarios` (`id_usuario`);

--
-- Filtros para la tabla `clinica_configuracion`
--
ALTER TABLE `clinica_configuracion`
  ADD CONSTRAINT `fk_cc_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`);

--
-- Filtros para la tabla `clinica_facturacion_config`
--
ALTER TABLE `clinica_facturacion_config`
  ADD CONSTRAINT `fk_cfc_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`);

--
-- Filtros para la tabla `clinica_modulos`
--
ALTER TABLE `clinica_modulos`
  ADD CONSTRAINT `fk_cm_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`),
  ADD CONSTRAINT `fk_cm_mod` FOREIGN KEY (`modulo_id`) REFERENCES `modulos_saas` (`id_modulo`);

--
-- Filtros para la tabla `compras`
--
ALTER TABLE `compras`
  ADD CONSTRAINT `fk_compra_alm` FOREIGN KEY (`almacen_id`) REFERENCES `almacenes` (`id_almacen`),
  ADD CONSTRAINT `fk_compra_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`),
  ADD CONSTRAINT `fk_compra_oc` FOREIGN KEY (`orden_compra_id`) REFERENCES `ordenes_compra` (`id_orden_compra`),
  ADD CONSTRAINT `fk_compra_prov` FOREIGN KEY (`proveedor_id`) REFERENCES `proveedores` (`id_proveedor`),
  ADD CONSTRAINT `fk_compra_sede` FOREIGN KEY (`sede_id`) REFERENCES `sedes` (`id_sede`);

--
-- Filtros para la tabla `compra_detalle`
--
ALTER TABLE `compra_detalle`
  ADD CONSTRAINT `fk_cd_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`),
  ADD CONSTRAINT `fk_cd_compra` FOREIGN KEY (`compra_id`) REFERENCES `compras` (`id_compra`),
  ADD CONSTRAINT `fk_cd_prod` FOREIGN KEY (`producto_id`) REFERENCES `productos` (`id_producto`);

--
-- Filtros para la tabla `comprobantes`
--
ALTER TABLE `comprobantes`
  ADD CONSTRAINT `fk_cb_at` FOREIGN KEY (`atencion_id`) REFERENCES `atenciones` (`id_atencion`),
  ADD CONSTRAINT `fk_cb_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`),
  ADD CONSTRAINT `fk_cb_cs` FOREIGN KEY (`caja_sesion_id`) REFERENCES `caja_sesiones` (`id_caja_sesion`),
  ADD CONSTRAINT `fk_cb_pac` FOREIGN KEY (`paciente_id`) REFERENCES `pacientes` (`id_paciente`),
  ADD CONSTRAINT `fk_cb_sede` FOREIGN KEY (`sede_id`) REFERENCES `sedes` (`id_sede`);

--
-- Filtros para la tabla `comprobante_detalle`
--
ALTER TABLE `comprobante_detalle`
  ADD CONSTRAINT `fk_cbd_cb` FOREIGN KEY (`comprobante_id`) REFERENCES `comprobantes` (`id_comprobante`),
  ADD CONSTRAINT `fk_cbd_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`);

--
-- Filtros para la tabla `consentimientos`
--
ALTER TABLE `consentimientos`
  ADD CONSTRAINT `fk_con_at` FOREIGN KEY (`atencion_id`) REFERENCES `atenciones` (`id_atencion`),
  ADD CONSTRAINT `fk_con_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`),
  ADD CONSTRAINT `fk_con_pac` FOREIGN KEY (`paciente_id`) REFERENCES `pacientes` (`id_paciente`),
  ADD CONSTRAINT `fk_con_usr` FOREIGN KEY (`usuario_registra_id`) REFERENCES `usuarios` (`id_usuario`);

--
-- Filtros para la tabla `consultas_medicas`
--
ALTER TABLE `consultas_medicas`
  ADD CONSTRAINT `fk_cm_at` FOREIGN KEY (`atencion_id`) REFERENCES `atenciones` (`id_atencion`),
  ADD CONSTRAINT `fk_cm_cl` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`),
  ADD CONSTRAINT `fk_cm_md` FOREIGN KEY (`profesional_id`) REFERENCES `profesionales_salud` (`id_profesional`),
  ADD CONSTRAINT `fk_cm_sd` FOREIGN KEY (`sede_id`) REFERENCES `sedes` (`id_sede`);

--
-- Filtros para la tabla `consultorios`
--
ALTER TABLE `consultorios`
  ADD CONSTRAINT `fk_cons_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`),
  ADD CONSTRAINT `fk_cons_sede` FOREIGN KEY (`sede_id`) REFERENCES `sedes` (`id_sede`),
  ADD CONSTRAINT `fk_cons_serv` FOREIGN KEY (`servicio_id`) REFERENCES `servicios` (`id_servicio`);

--
-- Filtros para la tabla `contrarreferencias`
--
ALTER TABLE `contrarreferencias`
  ADD CONSTRAINT `fk_crf_at` FOREIGN KEY (`atencion_id`) REFERENCES `atenciones` (`id_atencion`),
  ADD CONSTRAINT `fk_crf_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`),
  ADD CONSTRAINT `fk_crf_ref` FOREIGN KEY (`referencia_id`) REFERENCES `referencias` (`id_referencia`);

--
-- Filtros para la tabla `controles_prenatales`
--
ALTER TABLE `controles_prenatales`
  ADD CONSTRAINT `fk_cpra_at` FOREIGN KEY (`atencion_id`) REFERENCES `atenciones` (`id_atencion`),
  ADD CONSTRAINT `fk_cpra_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`),
  ADD CONSTRAINT `fk_cpra_emb` FOREIGN KEY (`embarazo_id`) REFERENCES `embarazos` (`id_embarazo`);

--
-- Filtros para la tabla `correlativos_comprobante`
--
ALTER TABLE `correlativos_comprobante`
  ADD CONSTRAINT `fk_corr_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`),
  ADD CONSTRAINT `fk_corr_sede` FOREIGN KEY (`sede_id`) REFERENCES `sedes` (`id_sede`);

--
-- Filtros para la tabla `cuentas_contables`
--
ALTER TABLE `cuentas_contables`
  ADD CONSTRAINT `fk_cc_clin` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`),
  ADD CONSTRAINT `fk_cc_padre` FOREIGN KEY (`cuenta_padre_id`) REFERENCES `cuentas_contables` (`id_cuenta`);

--
-- Filtros para la tabla `dietas_catalogo`
--
ALTER TABLE `dietas_catalogo`
  ADD CONSTRAINT `fk_dc_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`);

--
-- Filtros para la tabla `dispensaciones`
--
ALTER TABLE `dispensaciones`
  ADD CONSTRAINT `fk_disp_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`),
  ADD CONSTRAINT `fk_disp_emp` FOREIGN KEY (`atendido_por`) REFERENCES `empleados` (`id_empleado`),
  ADD CONSTRAINT `fk_disp_pac` FOREIGN KEY (`paciente_id`) REFERENCES `pacientes` (`id_paciente`),
  ADD CONSTRAINT `fk_disp_rec` FOREIGN KEY (`receta_id`) REFERENCES `recetas` (`id_receta`),
  ADD CONSTRAINT `fk_disp_sede` FOREIGN KEY (`sede_id`) REFERENCES `sedes` (`id_sede`);

--
-- Filtros para la tabla `dispensacion_detalle`
--
ALTER TABLE `dispensacion_detalle`
  ADD CONSTRAINT `fk_dd_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`),
  ADD CONSTRAINT `fk_dd_disp` FOREIGN KEY (`dispensacion_id`) REFERENCES `dispensaciones` (`id_dispensacion`),
  ADD CONSTRAINT `fk_dd_lote` FOREIGN KEY (`lote_id`) REFERENCES `producto_lotes` (`id_lote`),
  ADD CONSTRAINT `fk_dd_prod` FOREIGN KEY (`producto_id`) REFERENCES `productos` (`id_producto`);

--
-- Filtros para la tabla `distritos`
--
ALTER TABLE `distritos`
  ADD CONSTRAINT `fk_distrito_departamento` FOREIGN KEY (`departamento_id`) REFERENCES `departamentos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_distrito_provincia` FOREIGN KEY (`provincia_id`) REFERENCES `provincias` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Filtros para la tabla `documentos_gestion`
--
ALTER TABLE `documentos_gestion`
  ADD CONSTRAINT `fk_dg_ad` FOREIGN KEY (`area_destino_id`) REFERENCES `areas` (`id_area`),
  ADD CONSTRAINT `fk_dg_ao` FOREIGN KEY (`area_origen_id`) REFERENCES `areas` (`id_area`),
  ADD CONSTRAINT `fk_dg_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`),
  ADD CONSTRAINT `fk_dg_sede` FOREIGN KEY (`sede_id`) REFERENCES `sedes` (`id_sede`),
  ADD CONSTRAINT `fk_dg_tipo` FOREIGN KEY (`tipo_documento_id`) REFERENCES `tipos_documento_gestion` (`id_tipo_documento`),
  ADD CONSTRAINT `fk_dg_usr` FOREIGN KEY (`creado_por`) REFERENCES `usuarios` (`id_usuario`);

--
-- Filtros para la tabla `documentos_paciente`
--
ALTER TABLE `documentos_paciente`
  ADD CONSTRAINT `fk_dp_at` FOREIGN KEY (`atencion_id`) REFERENCES `atenciones` (`id_atencion`),
  ADD CONSTRAINT `fk_dp_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`),
  ADD CONSTRAINT `fk_dp_pac` FOREIGN KEY (`paciente_id`) REFERENCES `pacientes` (`id_paciente`),
  ADD CONSTRAINT `fk_dp_usr` FOREIGN KEY (`subido_por`) REFERENCES `usuarios` (`id_usuario`);

--
-- Filtros para la tabla `documento_adjuntos`
--
ALTER TABLE `documento_adjuntos`
  ADD CONSTRAINT `fk_da_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`),
  ADD CONSTRAINT `fk_da_doc` FOREIGN KEY (`documento_gestion_id`) REFERENCES `documentos_gestion` (`id_documento_gestion`),
  ADD CONSTRAINT `fk_da_usr` FOREIGN KEY (`subido_por`) REFERENCES `usuarios` (`id_usuario`);

--
-- Filtros para la tabla `documento_derivaciones`
--
ALTER TABLE `documento_derivaciones`
  ADD CONSTRAINT `fk_ddg_ad` FOREIGN KEY (`area_destino_id`) REFERENCES `areas` (`id_area`),
  ADD CONSTRAINT `fk_ddg_ao` FOREIGN KEY (`area_origen_id`) REFERENCES `areas` (`id_area`),
  ADD CONSTRAINT `fk_ddg_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`),
  ADD CONSTRAINT `fk_ddg_doc` FOREIGN KEY (`documento_gestion_id`) REFERENCES `documentos_gestion` (`id_documento_gestion`),
  ADD CONSTRAINT `fk_ddg_usr` FOREIGN KEY (`derivado_por`) REFERENCES `usuarios` (`id_usuario`);

--
-- Filtros para la tabla `documento_seguimiento`
--
ALTER TABLE `documento_seguimiento`
  ADD CONSTRAINT `fk_dseg_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`),
  ADD CONSTRAINT `fk_dseg_doc` FOREIGN KEY (`documento_gestion_id`) REFERENCES `documentos_gestion` (`id_documento_gestion`),
  ADD CONSTRAINT `fk_dseg_usr` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id_usuario`);

--
-- Filtros para la tabla `donaciones_sangre`
--
ALTER TABLE `donaciones_sangre`
  ADD CONSTRAINT `fk_ds_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`),
  ADD CONSTRAINT `fk_ds_don` FOREIGN KEY (`donante_id`) REFERENCES `donantes` (`id_donante`),
  ADD CONSTRAINT `fk_ds_sede` FOREIGN KEY (`sede_id`) REFERENCES `sedes` (`id_sede`);

--
-- Filtros para la tabla `donantes`
--
ALTER TABLE `donantes`
  ADD CONSTRAINT `fk_don_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`);

--
-- Filtros para la tabla `embarazos`
--
ALTER TABLE `embarazos`
  ADD CONSTRAINT `fk_emb_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`),
  ADD CONSTRAINT `fk_emb_pac` FOREIGN KEY (`paciente_id`) REFERENCES `pacientes` (`id_paciente`);

--
-- Filtros para la tabla `emergencia_observacion`
--
ALTER TABLE `emergencia_observacion`
  ADD CONSTRAINT `fk_eo_at` FOREIGN KEY (`atencion_id`) REFERENCES `atenciones` (`id_atencion`),
  ADD CONSTRAINT `fk_eo_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`),
  ADD CONSTRAINT `fk_eo_sede` FOREIGN KEY (`sede_id`) REFERENCES `sedes` (`id_sede`);

--
-- Filtros para la tabla `empleados`
--
ALTER TABLE `empleados`
  ADD CONSTRAINT `fk_emp_area` FOREIGN KEY (`area_id`) REFERENCES `areas` (`id_area`),
  ADD CONSTRAINT `fk_emp_cargo` FOREIGN KEY (`cargo_id`) REFERENCES `cargos` (`id_cargo`),
  ADD CONSTRAINT `fk_emp_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`),
  ADD CONSTRAINT `fk_emp_sede` FOREIGN KEY (`sede_id`) REFERENCES `sedes` (`id_sede`),
  ADD CONSTRAINT `fk_emp_usr` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id_usuario`);

--
-- Filtros para la tabla `entrega_dietas`
--
ALTER TABLE `entrega_dietas`
  ADD CONSTRAINT `fk_ed_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`),
  ADD CONSTRAINT `fk_ed_emp` FOREIGN KEY (`entregado_por`) REFERENCES `empleados` (`id_empleado`),
  ADD CONSTRAINT `fk_ed_pd` FOREIGN KEY (`prescripcion_id`) REFERENCES `prescripciones_dieta` (`id_prescripcion`);

--
-- Filtros para la tabla `equipos_biomedicos`
--
ALTER TABLE `equipos_biomedicos`
  ADD CONSTRAINT `fk_eb_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`),
  ADD CONSTRAINT `fk_eb_sede` FOREIGN KEY (`sede_id`) REFERENCES `sedes` (`id_sede`),
  ADD CONSTRAINT `fk_eb_serv` FOREIGN KEY (`servicio_id`) REFERENCES `servicios` (`id_servicio`),
  ADD CONSTRAINT `fk_eb_tipo` FOREIGN KEY (`tipo_equipo_id`) REFERENCES `tipos_equipo_biomedico` (`id_tipo_equipo`);

--
-- Filtros para la tabla `equipo_incidentes`
--
ALTER TABLE `equipo_incidentes`
  ADD CONSTRAINT `fk_einc_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`),
  ADD CONSTRAINT `fk_einc_eq` FOREIGN KEY (`equipo_id`) REFERENCES `equipos_biomedicos` (`id_equipo`),
  ADD CONSTRAINT `fk_einc_usr` FOREIGN KEY (`reportado_por`) REFERENCES `usuarios` (`id_usuario`);

--
-- Filtros para la tabla `especialidades`
--
ALTER TABLE `especialidades`
  ADD CONSTRAINT `fk_esp_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`);

--
-- Filtros para la tabla `estudios_imagenes`
--
ALTER TABLE `estudios_imagenes`
  ADD CONSTRAINT `fk_ei_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`);

--
-- Filtros para la tabla `evaluaciones_nutricionales`
--
ALTER TABLE `evaluaciones_nutricionales`
  ADD CONSTRAINT `fk_en_at` FOREIGN KEY (`atencion_id`) REFERENCES `atenciones` (`id_atencion`),
  ADD CONSTRAINT `fk_en_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`),
  ADD CONSTRAINT `fk_en_emp` FOREIGN KEY (`empleado_id`) REFERENCES `empleados` (`id_empleado`);

--
-- Filtros para la tabla `evoluciones_medicas`
--
ALTER TABLE `evoluciones_medicas`
  ADD CONSTRAINT `fk_ev_at` FOREIGN KEY (`atencion_id`) REFERENCES `atenciones` (`id_atencion`),
  ADD CONSTRAINT `fk_ev_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`),
  ADD CONSTRAINT `fk_ev_med` FOREIGN KEY (`profesional_id`) REFERENCES `profesionales_salud` (`id_profesional`);

--
-- Filtros para la tabla `examenes_laboratorio`
--
ALTER TABLE `examenes_laboratorio`
  ADD CONSTRAINT `fk_el_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`);

--
-- Filtros para la tabla `facturacion_electronica`
--
ALTER TABLE `facturacion_electronica`
  ADD CONSTRAINT `fk_fe_cb` FOREIGN KEY (`comprobante_id`) REFERENCES `comprobantes` (`id_comprobante`),
  ADD CONSTRAINT `fk_fe_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`);

--
-- Filtros para la tabla `facturacion_jobs`
--
ALTER TABLE `facturacion_jobs`
  ADD CONSTRAINT `fk_fj_cb` FOREIGN KEY (`comprobante_id`) REFERENCES `comprobantes` (`id_comprobante`),
  ADD CONSTRAINT `fk_fj_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`);

--
-- Filtros para la tabla `facturas_saas`
--
ALTER TABLE `facturas_saas`
  ADD CONSTRAINT `fk_fs_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`),
  ADD CONSTRAINT `fk_fs_pago` FOREIGN KEY (`pago_saas_id`) REFERENCES `pagos_saas` (`id_pago_saas`);

--
-- Filtros para la tabla `financiadores`
--
ALTER TABLE `financiadores`
  ADD CONSTRAINT `fk_fin_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`);

--
-- Filtros para la tabla `habitaciones`
--
ALTER TABLE `habitaciones`
  ADD CONSTRAINT `fk_hab_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`),
  ADD CONSTRAINT `fk_hab_sede` FOREIGN KEY (`sede_id`) REFERENCES `sedes` (`id_sede`),
  ADD CONSTRAINT `fk_hab_serv` FOREIGN KEY (`servicio_id`) REFERENCES `servicios` (`id_servicio`);

--
-- Filtros para la tabla `hemocomponentes`
--
ALTER TABLE `hemocomponentes`
  ADD CONSTRAINT `fk_hemo_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`),
  ADD CONSTRAINT `fk_hemo_don` FOREIGN KEY (`donacion_id`) REFERENCES `donaciones_sangre` (`id_donacion`);

--
-- Filtros para la tabla `hospitalizaciones`
--
ALTER TABLE `hospitalizaciones`
  ADD CONSTRAINT `fk_hosp_at` FOREIGN KEY (`atencion_id`) REFERENCES `atenciones` (`id_atencion`),
  ADD CONSTRAINT `fk_hosp_cama` FOREIGN KEY (`cama_id`) REFERENCES `camas` (`id_cama`),
  ADD CONSTRAINT `fk_hosp_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`),
  ADD CONSTRAINT `fk_hosp_sede` FOREIGN KEY (`sede_id`) REFERENCES `sedes` (`id_sede`);

--
-- Filtros para la tabla `imagen_ordenes`
--
ALTER TABLE `imagen_ordenes`
  ADD CONSTRAINT `fk_io_at` FOREIGN KEY (`atencion_id`) REFERENCES `atenciones` (`id_atencion`),
  ADD CONSTRAINT `fk_io_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`),
  ADD CONSTRAINT `fk_io_med` FOREIGN KEY (`profesional_id`) REFERENCES `profesionales_salud` (`id_profesional`),
  ADD CONSTRAINT `fk_io_sede` FOREIGN KEY (`sede_id`) REFERENCES `sedes` (`id_sede`);

--
-- Filtros para la tabla `imagen_orden_detalle`
--
ALTER TABLE `imagen_orden_detalle`
  ADD CONSTRAINT `fk_iod_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`),
  ADD CONSTRAINT `fk_iod_est` FOREIGN KEY (`estudio_id`) REFERENCES `estudios_imagenes` (`id_estudio`),
  ADD CONSTRAINT `fk_iod_orden` FOREIGN KEY (`orden_id`) REFERENCES `imagen_ordenes` (`id_orden`);

--
-- Filtros para la tabla `imagen_resultados`
--
ALTER TABLE `imagen_resultados`
  ADD CONSTRAINT `fk_ir_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`),
  ADD CONSTRAINT `fk_ir_det` FOREIGN KEY (`detalle_id`) REFERENCES `imagen_orden_detalle` (`id_detalle`),
  ADD CONSTRAINT `fk_ir_med` FOREIGN KEY (`informado_por`) REFERENCES `profesionales_salud` (`id_profesional`);

--
-- Filtros para la tabla `integraciones`
--
ALTER TABLE `integraciones`
  ADD CONSTRAINT `fk_int_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`);

--
-- Filtros para la tabla `integracion_logs`
--
ALTER TABLE `integracion_logs`
  ADD CONSTRAINT `fk_il_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`),
  ADD CONSTRAINT `fk_il_int` FOREIGN KEY (`integracion_id`) REFERENCES `integraciones` (`id_integracion`);

--
-- Filtros para la tabla `interconsultas`
--
ALTER TABLE `interconsultas`
  ADD CONSTRAINT `fk_inter_at` FOREIGN KEY (`atencion_id`) REFERENCES `atenciones` (`id_atencion`),
  ADD CONSTRAINT `fk_inter_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`),
  ADD CONSTRAINT `fk_inter_esp` FOREIGN KEY (`especialidad_solicitada_id`) REFERENCES `especialidades` (`id_especialidad`),
  ADD CONSTRAINT `fk_inter_mr` FOREIGN KEY (`medico_responde_id`) REFERENCES `profesionales_salud` (`id_profesional`),
  ADD CONSTRAINT `fk_inter_ms` FOREIGN KEY (`medico_solicitante_id`) REFERENCES `profesionales_salud` (`id_profesional`);

--
-- Filtros para la tabla `inventario_movimientos`
--
ALTER TABLE `inventario_movimientos`
  ADD CONSTRAINT `fk_im_alm` FOREIGN KEY (`almacen_id`) REFERENCES `almacenes` (`id_almacen`),
  ADD CONSTRAINT `fk_im_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`),
  ADD CONSTRAINT `fk_im_lote` FOREIGN KEY (`lote_id`) REFERENCES `producto_lotes` (`id_lote`),
  ADD CONSTRAINT `fk_im_prod` FOREIGN KEY (`producto_id`) REFERENCES `productos` (`id_producto`),
  ADD CONSTRAINT `fk_im_sede` FOREIGN KEY (`sede_id`) REFERENCES `sedes` (`id_sede`),
  ADD CONSTRAINT `fk_im_usr` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id_usuario`);

--
-- Filtros para la tabla `laboratorio_muestras`
--
ALTER TABLE `laboratorio_muestras`
  ADD CONSTRAINT `fk_lm_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`),
  ADD CONSTRAINT `fk_lm_det` FOREIGN KEY (`detalle_id`) REFERENCES `laboratorio_orden_detalle` (`id_detalle`),
  ADD CONSTRAINT `fk_lm_emp` FOREIGN KEY (`tomado_por`) REFERENCES `empleados` (`id_empleado`);

--
-- Filtros para la tabla `laboratorio_ordenes`
--
ALTER TABLE `laboratorio_ordenes`
  ADD CONSTRAINT `fk_lo_at` FOREIGN KEY (`atencion_id`) REFERENCES `atenciones` (`id_atencion`),
  ADD CONSTRAINT `fk_lo_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`),
  ADD CONSTRAINT `fk_lo_med` FOREIGN KEY (`profesional_id`) REFERENCES `profesionales_salud` (`id_profesional`),
  ADD CONSTRAINT `fk_lo_sede` FOREIGN KEY (`sede_id`) REFERENCES `sedes` (`id_sede`);

--
-- Filtros para la tabla `laboratorio_orden_detalle`
--
ALTER TABLE `laboratorio_orden_detalle`
  ADD CONSTRAINT `fk_lod_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`),
  ADD CONSTRAINT `fk_lod_ex` FOREIGN KEY (`examen_id`) REFERENCES `examenes_laboratorio` (`id_examen`),
  ADD CONSTRAINT `fk_lod_orden` FOREIGN KEY (`orden_id`) REFERENCES `laboratorio_ordenes` (`id_orden`);

--
-- Filtros para la tabla `laboratorio_parametros`
--
ALTER TABLE `laboratorio_parametros`
  ADD CONSTRAINT `fk_lp_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`),
  ADD CONSTRAINT `fk_lp_ex` FOREIGN KEY (`examen_id`) REFERENCES `examenes_laboratorio` (`id_examen`);

--
-- Filtros para la tabla `laboratorio_referencias`
--
ALTER TABLE `laboratorio_referencias`
  ADD CONSTRAINT `fk_lr_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`),
  ADD CONSTRAINT `fk_lr_param` FOREIGN KEY (`parametro_id`) REFERENCES `laboratorio_parametros` (`id_parametro`);

--
-- Filtros para la tabla `laboratorio_resultados`
--
ALTER TABLE `laboratorio_resultados`
  ADD CONSTRAINT `fk_lres_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`),
  ADD CONSTRAINT `fk_lres_det` FOREIGN KEY (`detalle_id`) REFERENCES `laboratorio_orden_detalle` (`id_detalle`),
  ADD CONSTRAINT `fk_lres_param` FOREIGN KEY (`parametro_id`) REFERENCES `laboratorio_parametros` (`id_parametro`),
  ADD CONSTRAINT `fk_lres_reg` FOREIGN KEY (`registrado_por`) REFERENCES `empleados` (`id_empleado`),
  ADD CONSTRAINT `fk_lres_val` FOREIGN KEY (`validado_por`) REFERENCES `empleados` (`id_empleado`);

--
-- Filtros para la tabla `login_intentos`
--
ALTER TABLE `login_intentos`
  ADD CONSTRAINT `fk_li_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`);

--
-- Filtros para la tabla `mantenimientos_equipos`
--
ALTER TABLE `mantenimientos_equipos`
  ADD CONSTRAINT `fk_meq_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`),
  ADD CONSTRAINT `fk_meq_eq` FOREIGN KEY (`equipo_id`) REFERENCES `equipos_biomedicos` (`id_equipo`);

--
-- Filtros para la tabla `notas_enfermeria`
--
ALTER TABLE `notas_enfermeria`
  ADD CONSTRAINT `fk_ne_at` FOREIGN KEY (`atencion_id`) REFERENCES `atenciones` (`id_atencion`),
  ADD CONSTRAINT `fk_ne_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`),
  ADD CONSTRAINT `fk_ne_emp` FOREIGN KEY (`empleado_id`) REFERENCES `empleados` (`id_empleado`);

--
-- Filtros para la tabla `notificaciones`
--
ALTER TABLE `notificaciones`
  ADD CONSTRAINT `fk_not_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`),
  ADD CONSTRAINT `fk_not_pac` FOREIGN KEY (`paciente_id`) REFERENCES `pacientes` (`id_paciente`),
  ADD CONSTRAINT `fk_not_usr` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id_usuario`);

--
-- Filtros para la tabla `odontogramas`
--
ALTER TABLE `odontogramas`
  ADD CONSTRAINT `fk_odonto_at` FOREIGN KEY (`atencion_id`) REFERENCES `atenciones` (`id_atencion`),
  ADD CONSTRAINT `fk_odonto_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`),
  ADD CONSTRAINT `fk_odonto_paciente` FOREIGN KEY (`paciente_id`) REFERENCES `pacientes` (`id_paciente`),
  ADD CONSTRAINT `fk_odonto_prof` FOREIGN KEY (`profesional_id`) REFERENCES `profesionales_salud` (`id_profesional`);

--
-- Filtros para la tabla `odontograma_piezas`
--
ALTER TABLE `odontograma_piezas`
  ADD CONSTRAINT `fk_odp_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`),
  ADD CONSTRAINT `fk_odp_cond` FOREIGN KEY (`condicion_general_id`) REFERENCES `odontologia_condiciones_catalogo` (`id_condicion`),
  ADD CONSTRAINT `fk_odp_odonto` FOREIGN KEY (`odontograma_id`) REFERENCES `odontogramas` (`id_odontograma`) ON DELETE CASCADE;

--
-- Filtros para la tabla `odontograma_superficies`
--
ALTER TABLE `odontograma_superficies`
  ADD CONSTRAINT `fk_ods_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`),
  ADD CONSTRAINT `fk_ods_cond` FOREIGN KEY (`condicion_id`) REFERENCES `odontologia_condiciones_catalogo` (`id_condicion`),
  ADD CONSTRAINT `fk_ods_pieza` FOREIGN KEY (`odontograma_pieza_id`) REFERENCES `odontograma_piezas` (`id_odontograma_pieza`) ON DELETE CASCADE;

--
-- Filtros para la tabla `odontologia_consultas`
--
ALTER TABLE `odontologia_consultas`
  ADD CONSTRAINT `fk_odon_cons_at` FOREIGN KEY (`atencion_id`) REFERENCES `atenciones` (`id_atencion`),
  ADD CONSTRAINT `fk_odon_cons_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`),
  ADD CONSTRAINT `fk_odon_cons_prof` FOREIGN KEY (`profesional_id`) REFERENCES `profesionales_salud` (`id_profesional`),
  ADD CONSTRAINT `fk_odon_cons_sede` FOREIGN KEY (`sede_id`) REFERENCES `sedes` (`id_sede`);

--
-- Filtros para la tabla `onboarding`
--
ALTER TABLE `onboarding`
  ADD CONSTRAINT `fk_onb_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`);

--
-- Filtros para la tabla `onboarding_pasos`
--
ALTER TABLE `onboarding_pasos`
  ADD CONSTRAINT `fk_onbp_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`);

--
-- Filtros para la tabla `ordenes_compra`
--
ALTER TABLE `ordenes_compra`
  ADD CONSTRAINT `fk_oc_alm` FOREIGN KEY (`almacen_id`) REFERENCES `almacenes` (`id_almacen`),
  ADD CONSTRAINT `fk_oc_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`),
  ADD CONSTRAINT `fk_oc_prov` FOREIGN KEY (`proveedor_id`) REFERENCES `proveedores` (`id_proveedor`),
  ADD CONSTRAINT `fk_oc_sede` FOREIGN KEY (`sede_id`) REFERENCES `sedes` (`id_sede`),
  ADD CONSTRAINT `fk_oc_usr` FOREIGN KEY (`created_by`) REFERENCES `usuarios` (`id_usuario`);

--
-- Filtros para la tabla `ordenes_medicas`
--
ALTER TABLE `ordenes_medicas`
  ADD CONSTRAINT `fk_om_at` FOREIGN KEY (`atencion_id`) REFERENCES `atenciones` (`id_atencion`),
  ADD CONSTRAINT `fk_om_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`),
  ADD CONSTRAINT `fk_om_med` FOREIGN KEY (`profesional_id`) REFERENCES `profesionales_salud` (`id_profesional`),
  ADD CONSTRAINT `fk_om_sede` FOREIGN KEY (`sede_id`) REFERENCES `sedes` (`id_sede`);

--
-- Filtros para la tabla `orden_compra_detalle`
--
ALTER TABLE `orden_compra_detalle`
  ADD CONSTRAINT `fk_ocd_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`),
  ADD CONSTRAINT `fk_ocd_oc` FOREIGN KEY (`orden_compra_id`) REFERENCES `ordenes_compra` (`id_orden_compra`),
  ADD CONSTRAINT `fk_ocd_prod` FOREIGN KEY (`producto_id`) REFERENCES `productos` (`id_producto`);

--
-- Filtros para la tabla `pacientes`
--
ALTER TABLE `pacientes`
  ADD CONSTRAINT `fk_pac_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`),
  ADD CONSTRAINT `fk_pac_sede` FOREIGN KEY (`sede_id`) REFERENCES `sedes` (`id_sede`);

--
-- Filtros para la tabla `paciente_alergias`
--
ALTER TABLE `paciente_alergias`
  ADD CONSTRAINT `fk_pa_alg` FOREIGN KEY (`alergia_id`) REFERENCES `alergias_catalogo` (`id_alergia`),
  ADD CONSTRAINT `fk_pa_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`),
  ADD CONSTRAINT `fk_pa_pac` FOREIGN KEY (`paciente_id`) REFERENCES `pacientes` (`id_paciente`);

--
-- Filtros para la tabla `paciente_antecedentes`
--
ALTER TABLE `paciente_antecedentes`
  ADD CONSTRAINT `fk_pant_ant` FOREIGN KEY (`antecedente_id`) REFERENCES `antecedentes_catalogo` (`id_antecedente`),
  ADD CONSTRAINT `fk_pant_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`),
  ADD CONSTRAINT `fk_pant_pac` FOREIGN KEY (`paciente_id`) REFERENCES `pacientes` (`id_paciente`);

--
-- Filtros para la tabla `paciente_seguro`
--
ALTER TABLE `paciente_seguro`
  ADD CONSTRAINT `fk_psg_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`),
  ADD CONSTRAINT `fk_psg_fin` FOREIGN KEY (`financiador_id`) REFERENCES `financiadores` (`id_financiador`),
  ADD CONSTRAINT `fk_psg_pac` FOREIGN KEY (`paciente_id`) REFERENCES `pacientes` (`id_paciente`);

--
-- Filtros para la tabla `paciente_vacunas`
--
ALTER TABLE `paciente_vacunas`
  ADD CONSTRAINT `fk_pv_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`),
  ADD CONSTRAINT `fk_pv_pac` FOREIGN KEY (`paciente_id`) REFERENCES `pacientes` (`id_paciente`),
  ADD CONSTRAINT `fk_pv_vac` FOREIGN KEY (`vacuna_id`) REFERENCES `vacunas_catalogo` (`id_vacuna`);

--
-- Filtros para la tabla `pagos`
--
ALTER TABLE `pagos`
  ADD CONSTRAINT `fk_pag_cb` FOREIGN KEY (`comprobante_id`) REFERENCES `comprobantes` (`id_comprobante`),
  ADD CONSTRAINT `fk_pag_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`);

--
-- Filtros para la tabla `pagos_saas`
--
ALTER TABLE `pagos_saas`
  ADD CONSTRAINT `fk_ps_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`),
  ADD CONSTRAINT `fk_ps_sub` FOREIGN KEY (`suscripcion_id`) REFERENCES `suscripciones` (`id_suscripcion`);

--
-- Filtros para la tabla `partos`
--
ALTER TABLE `partos`
  ADD CONSTRAINT `fk_part_at` FOREIGN KEY (`atencion_id`) REFERENCES `atenciones` (`id_atencion`),
  ADD CONSTRAINT `fk_part_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`),
  ADD CONSTRAINT `fk_part_emb` FOREIGN KEY (`embarazo_id`) REFERENCES `embarazos` (`id_embarazo`),
  ADD CONSTRAINT `fk_part_med` FOREIGN KEY (`profesional_id`) REFERENCES `profesionales_salud` (`id_profesional`);

--
-- Filtros para la tabla `patologia_estudios`
--
ALTER TABLE `patologia_estudios`
  ADD CONSTRAINT `fk_pe_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`);

--
-- Filtros para la tabla `patologia_muestras`
--
ALTER TABLE `patologia_muestras`
  ADD CONSTRAINT `fk_pam_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`),
  ADD CONSTRAINT `fk_pam_pe` FOREIGN KEY (`estudio_patologia_id`) REFERENCES `patologia_estudios` (`id_estudio_patologia`),
  ADD CONSTRAINT `fk_pam_po` FOREIGN KEY (`orden_patologia_id`) REFERENCES `patologia_ordenes` (`id_orden_patologia`);

--
-- Filtros para la tabla `patologia_ordenes`
--
ALTER TABLE `patologia_ordenes`
  ADD CONSTRAINT `fk_po_at` FOREIGN KEY (`atencion_id`) REFERENCES `atenciones` (`id_atencion`),
  ADD CONSTRAINT `fk_po_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`),
  ADD CONSTRAINT `fk_po_med` FOREIGN KEY (`profesional_id`) REFERENCES `profesionales_salud` (`id_profesional`),
  ADD CONSTRAINT `fk_po_sede` FOREIGN KEY (`sede_id`) REFERENCES `sedes` (`id_sede`);

--
-- Filtros para la tabla `patologia_resultados`
--
ALTER TABLE `patologia_resultados`
  ADD CONSTRAINT `fk_par_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`),
  ADD CONSTRAINT `fk_par_med` FOREIGN KEY (`informado_por`) REFERENCES `profesionales_salud` (`id_profesional`),
  ADD CONSTRAINT `fk_par_muestra` FOREIGN KEY (`muestra_patologia_id`) REFERENCES `patologia_muestras` (`id_muestra_patologia`);

--
-- Filtros para la tabla `periodontogramas`
--
ALTER TABLE `periodontogramas`
  ADD CONSTRAINT `fk_perio_at` FOREIGN KEY (`atencion_id`) REFERENCES `atenciones` (`id_atencion`),
  ADD CONSTRAINT `fk_perio_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`),
  ADD CONSTRAINT `fk_perio_paciente` FOREIGN KEY (`paciente_id`) REFERENCES `pacientes` (`id_paciente`),
  ADD CONSTRAINT `fk_perio_prof` FOREIGN KEY (`profesional_id`) REFERENCES `profesionales_salud` (`id_profesional`);

--
-- Filtros para la tabla `periodontograma_mediciones`
--
ALTER TABLE `periodontograma_mediciones`
  ADD CONSTRAINT `fk_pmed_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`),
  ADD CONSTRAINT `fk_pmed_perio` FOREIGN KEY (`periodontograma_id`) REFERENCES `periodontogramas` (`id_periodontograma`) ON DELETE CASCADE;

--
-- Filtros para la tabla `planes_tratamiento_dental`
--
ALTER TABLE `planes_tratamiento_dental`
  ADD CONSTRAINT `fk_pdt_at` FOREIGN KEY (`atencion_id`) REFERENCES `atenciones` (`id_atencion`),
  ADD CONSTRAINT `fk_pdt_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`),
  ADD CONSTRAINT `fk_pdt_paciente` FOREIGN KEY (`paciente_id`) REFERENCES `pacientes` (`id_paciente`),
  ADD CONSTRAINT `fk_pdt_prof` FOREIGN KEY (`profesional_id`) REFERENCES `profesionales_salud` (`id_profesional`);

--
-- Filtros para la tabla `plan_modulos`
--
ALTER TABLE `plan_modulos`
  ADD CONSTRAINT `fk_pm_mod` FOREIGN KEY (`id_modulo`) REFERENCES `modulos_saas` (`id_modulo`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_pm_plan` FOREIGN KEY (`id_plan`) REFERENCES `planes` (`id_plan`) ON DELETE CASCADE;

--
-- Filtros para la tabla `plan_tratamiento_dental_detalle`
--
ALTER TABLE `plan_tratamiento_dental_detalle`
  ADD CONSTRAINT `fk_pdtd_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`),
  ADD CONSTRAINT `fk_pdtd_plan` FOREIGN KEY (`plan_dental_id`) REFERENCES `planes_tratamiento_dental` (`id_plan_dental`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_pdtd_proc` FOREIGN KEY (`procedimiento_id`) REFERENCES `procedimientos` (`id_procedimiento`);

--
-- Filtros para la tabla `prescripciones_dieta`
--
ALTER TABLE `prescripciones_dieta`
  ADD CONSTRAINT `fk_pd_at` FOREIGN KEY (`atencion_id`) REFERENCES `atenciones` (`id_atencion`),
  ADD CONSTRAINT `fk_pd_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`),
  ADD CONSTRAINT `fk_pd_dieta` FOREIGN KEY (`dieta_id`) REFERENCES `dietas_catalogo` (`id_dieta`);

--
-- Filtros para la tabla `procedimientos`
--
ALTER TABLE `procedimientos`
  ADD CONSTRAINT `fk_proc_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`);

--
-- Filtros para la tabla `productos`
--
ALTER TABLE `productos`
  ADD CONSTRAINT `fk_prod_cat` FOREIGN KEY (`categoria_id`) REFERENCES `categorias_producto` (`id_categoria`),
  ADD CONSTRAINT `fk_prod_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`),
  ADD CONSTRAINT `fk_prod_um` FOREIGN KEY (`unidad_id`) REFERENCES `unidades_medida` (`id_unidad`);

--
-- Filtros para la tabla `producto_lotes`
--
ALTER TABLE `producto_lotes`
  ADD CONSTRAINT `fk_pl_alm` FOREIGN KEY (`almacen_id`) REFERENCES `almacenes` (`id_almacen`),
  ADD CONSTRAINT `fk_pl_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`),
  ADD CONSTRAINT `fk_pl_prod` FOREIGN KEY (`producto_id`) REFERENCES `productos` (`id_producto`);

--
-- Filtros para la tabla `profesionales_salud`
--
ALTER TABLE `profesionales_salud`
  ADD CONSTRAINT `fk_med_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`),
  ADD CONSTRAINT `fk_med_emp` FOREIGN KEY (`empleado_id`) REFERENCES `empleados` (`id_empleado`);

--
-- Filtros para la tabla `profesional_especialidad`
--
ALTER TABLE `profesional_especialidad`
  ADD CONSTRAINT `fk_me_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`),
  ADD CONSTRAINT `fk_me_esp` FOREIGN KEY (`especialidad_id`) REFERENCES `especialidades` (`id_especialidad`),
  ADD CONSTRAINT `fk_me_med` FOREIGN KEY (`profesional_id`) REFERENCES `profesionales_salud` (`id_profesional`);

--
-- Filtros para la tabla `programacion_enfermeria`
--
ALTER TABLE `programacion_enfermeria`
  ADD CONSTRAINT `fk_pen_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`),
  ADD CONSTRAINT `fk_pen_emp` FOREIGN KEY (`empleado_id`) REFERENCES `empleados` (`id_empleado`),
  ADD CONSTRAINT `fk_pen_sede` FOREIGN KEY (`sede_id`) REFERENCES `sedes` (`id_sede`),
  ADD CONSTRAINT `fk_pen_serv` FOREIGN KEY (`servicio_id`) REFERENCES `servicios` (`id_servicio`),
  ADD CONSTRAINT `fk_pen_tur` FOREIGN KEY (`turno_personal_id`) REFERENCES `turnos_personal` (`id_turno_personal`);

--
-- Filtros para la tabla `programacion_medica`
--
ALTER TABLE `programacion_medica`
  ADD CONSTRAINT `fk_prog_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`),
  ADD CONSTRAINT `fk_prog_cons` FOREIGN KEY (`consultorio_id`) REFERENCES `consultorios` (`id_consultorio`),
  ADD CONSTRAINT `fk_prog_esp` FOREIGN KEY (`especialidad_id`) REFERENCES `especialidades` (`id_especialidad`),
  ADD CONSTRAINT `fk_prog_med` FOREIGN KEY (`profesional_id`) REFERENCES `profesionales_salud` (`id_profesional`),
  ADD CONSTRAINT `fk_prog_sede` FOREIGN KEY (`sede_id`) REFERENCES `sedes` (`id_sede`),
  ADD CONSTRAINT `fk_prog_serv` FOREIGN KEY (`servicio_id`) REFERENCES `servicios` (`id_servicio`),
  ADD CONSTRAINT `fk_prog_turn` FOREIGN KEY (`turno_id`) REFERENCES `turnos` (`id_turno`);

--
-- Filtros para la tabla `proveedores`
--
ALTER TABLE `proveedores`
  ADD CONSTRAINT `fk_prov_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`);

--
-- Filtros para la tabla `provincias`
--
ALTER TABLE `provincias`
  ADD CONSTRAINT `fk_provincia_departamento` FOREIGN KEY (`departamento_id`) REFERENCES `departamentos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Filtros para la tabla `psicologia_consultas`
--
ALTER TABLE `psicologia_consultas`
  ADD CONSTRAINT `fk_psico_at` FOREIGN KEY (`atencion_id`) REFERENCES `atenciones` (`id_atencion`),
  ADD CONSTRAINT `fk_psico_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`),
  ADD CONSTRAINT `fk_psico_prof` FOREIGN KEY (`profesional_id`) REFERENCES `profesionales_salud` (`id_profesional`),
  ADD CONSTRAINT `fk_psico_sede` FOREIGN KEY (`sede_id`) REFERENCES `sedes` (`id_sede`);

--
-- Filtros para la tabla `psicologia_planes_intervencion`
--
ALTER TABLE `psicologia_planes_intervencion`
  ADD CONSTRAINT `fk_ppi_at` FOREIGN KEY (`atencion_origen_id`) REFERENCES `atenciones` (`id_atencion`),
  ADD CONSTRAINT `fk_ppi_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`),
  ADD CONSTRAINT `fk_ppi_pac` FOREIGN KEY (`paciente_id`) REFERENCES `pacientes` (`id_paciente`),
  ADD CONSTRAINT `fk_ppi_prof` FOREIGN KEY (`profesional_id`) REFERENCES `profesionales_salud` (`id_profesional`);

--
-- Filtros para la tabla `psicologia_sesiones`
--
ALTER TABLE `psicologia_sesiones`
  ADD CONSTRAINT `fk_pss_at` FOREIGN KEY (`atencion_id`) REFERENCES `atenciones` (`id_atencion`),
  ADD CONSTRAINT `fk_pss_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`),
  ADD CONSTRAINT `fk_pss_plan` FOREIGN KEY (`plan_intervencion_id`) REFERENCES `psicologia_planes_intervencion` (`id_plan_intervencion`),
  ADD CONSTRAINT `fk_pss_prof` FOREIGN KEY (`profesional_id`) REFERENCES `profesionales_salud` (`id_profesional`);

--
-- Filtros para la tabla `psiquiatria_consultas`
--
ALTER TABLE `psiquiatria_consultas`
  ADD CONSTRAINT `fk_psiq_at` FOREIGN KEY (`atencion_id`) REFERENCES `atenciones` (`id_atencion`),
  ADD CONSTRAINT `fk_psiq_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`),
  ADD CONSTRAINT `fk_psiq_prof` FOREIGN KEY (`profesional_id`) REFERENCES `profesionales_salud` (`id_profesional`),
  ADD CONSTRAINT `fk_psiq_sede` FOREIGN KEY (`sede_id`) REFERENCES `sedes` (`id_sede`);

--
-- Filtros para la tabla `quirofanos`
--
ALTER TABLE `quirofanos`
  ADD CONSTRAINT `fk_qui_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`),
  ADD CONSTRAINT `fk_qui_sede` FOREIGN KEY (`sede_id`) REFERENCES `sedes` (`id_sede`);

--
-- Filtros para la tabla `recetas`
--
ALTER TABLE `recetas`
  ADD CONSTRAINT `fk_rec_at` FOREIGN KEY (`atencion_id`) REFERENCES `atenciones` (`id_atencion`),
  ADD CONSTRAINT `fk_rec_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`),
  ADD CONSTRAINT `fk_rec_med` FOREIGN KEY (`profesional_id`) REFERENCES `profesionales_salud` (`id_profesional`),
  ADD CONSTRAINT `fk_rec_pac` FOREIGN KEY (`paciente_id`) REFERENCES `pacientes` (`id_paciente`),
  ADD CONSTRAINT `fk_rec_sede` FOREIGN KEY (`sede_id`) REFERENCES `sedes` (`id_sede`);

--
-- Filtros para la tabla `receta_detalle`
--
ALTER TABLE `receta_detalle`
  ADD CONSTRAINT `fk_rd_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`),
  ADD CONSTRAINT `fk_rd_prod` FOREIGN KEY (`producto_id`) REFERENCES `productos` (`id_producto`),
  ADD CONSTRAINT `fk_rd_rec` FOREIGN KEY (`receta_id`) REFERENCES `recetas` (`id_receta`);

--
-- Filtros para la tabla `recien_nacidos`
--
ALTER TABLE `recien_nacidos`
  ADD CONSTRAINT `fk_rn_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`),
  ADD CONSTRAINT `fk_rn_part` FOREIGN KEY (`parto_id`) REFERENCES `partos` (`id_parto`);

--
-- Filtros para la tabla `recuperacion_password`
--
ALTER TABLE `recuperacion_password`
  ADD CONSTRAINT `fk_rp_usr` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id_usuario`);

--
-- Filtros para la tabla `referencias`
--
ALTER TABLE `referencias`
  ADD CONSTRAINT `fk_ref_at` FOREIGN KEY (`atencion_id`) REFERENCES `atenciones` (`id_atencion`),
  ADD CONSTRAINT `fk_ref_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`),
  ADD CONSTRAINT `fk_ref_pac` FOREIGN KEY (`paciente_id`) REFERENCES `pacientes` (`id_paciente`),
  ADD CONSTRAINT `fk_ref_sede` FOREIGN KEY (`sede_id`) REFERENCES `sedes` (`id_sede`);

--
-- Filtros para la tabla `roles`
--
ALTER TABLE `roles`
  ADD CONSTRAINT `fk_rol_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`);

--
-- Filtros para la tabla `rol_permiso`
--
ALTER TABLE `rol_permiso`
  ADD CONSTRAINT `fk_rp_perm` FOREIGN KEY (`permiso_id`) REFERENCES `permisos` (`id_permiso`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_rp_rol` FOREIGN KEY (`rol_id`) REFERENCES `roles` (`id_rol`) ON DELETE CASCADE;

--
-- Filtros para la tabla `salud_mental_aplicaciones`
--
ALTER TABLE `salud_mental_aplicaciones`
  ADD CONSTRAINT `fk_sma_at` FOREIGN KEY (`atencion_id`) REFERENCES `atenciones` (`id_atencion`),
  ADD CONSTRAINT `fk_sma_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`),
  ADD CONSTRAINT `fk_sma_instr` FOREIGN KEY (`instrumento_id`) REFERENCES `salud_mental_instrumentos` (`id_instrumento`),
  ADD CONSTRAINT `fk_sma_pac` FOREIGN KEY (`paciente_id`) REFERENCES `pacientes` (`id_paciente`),
  ADD CONSTRAINT `fk_sma_prof` FOREIGN KEY (`profesional_id`) REFERENCES `profesionales_salud` (`id_profesional`);

--
-- Filtros para la tabla `salud_mental_examen_mental`
--
ALTER TABLE `salud_mental_examen_mental`
  ADD CONSTRAINT `fk_sem_at` FOREIGN KEY (`atencion_id`) REFERENCES `atenciones` (`id_atencion`),
  ADD CONSTRAINT `fk_sem_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`),
  ADD CONSTRAINT `fk_sem_prof` FOREIGN KEY (`profesional_id`) REFERENCES `profesionales_salud` (`id_profesional`);

--
-- Filtros para la tabla `sedes`
--
ALTER TABLE `sedes`
  ADD CONSTRAINT `fk_sede_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`);

--
-- Filtros para la tabla `servicios`
--
ALTER TABLE `servicios`
  ADD CONSTRAINT `fk_serv_area` FOREIGN KEY (`area_id`) REFERENCES `areas` (`id_area`),
  ADD CONSTRAINT `fk_serv_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`),
  ADD CONSTRAINT `fk_serv_sede` FOREIGN KEY (`sede_id`) REFERENCES `sedes` (`id_sede`);

--
-- Filtros para la tabla `sesiones_usuario`
--
ALTER TABLE `sesiones_usuario`
  ADD CONSTRAINT `fk_ses_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`),
  ADD CONSTRAINT `fk_ses_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id_usuario`);

--
-- Filtros para la tabla `signos_vitales`
--
ALTER TABLE `signos_vitales`
  ADD CONSTRAINT `fk_sv_at` FOREIGN KEY (`atencion_id`) REFERENCES `atenciones` (`id_atencion`),
  ADD CONSTRAINT `fk_sv_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`),
  ADD CONSTRAINT `fk_sv_emp` FOREIGN KEY (`registrado_por`) REFERENCES `empleados` (`id_empleado`),
  ADD CONSTRAINT `fk_sv_sede` FOREIGN KEY (`sede_id`) REFERENCES `sedes` (`id_sede`);

--
-- Filtros para la tabla `solicitudes_transfusion`
--
ALTER TABLE `solicitudes_transfusion`
  ADD CONSTRAINT `fk_st_at` FOREIGN KEY (`atencion_id`) REFERENCES `atenciones` (`id_atencion`),
  ADD CONSTRAINT `fk_st_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`),
  ADD CONSTRAINT `fk_st_med` FOREIGN KEY (`profesional_id`) REFERENCES `profesionales_salud` (`id_profesional`),
  ADD CONSTRAINT `fk_st_sede` FOREIGN KEY (`sede_id`) REFERENCES `sedes` (`id_sede`);

--
-- Filtros para la tabla `suscripciones`
--
ALTER TABLE `suscripciones`
  ADD CONSTRAINT `fk_sub_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`),
  ADD CONSTRAINT `fk_sub_plan` FOREIGN KEY (`plan_id`) REFERENCES `planes` (`id_plan`);

--
-- Filtros para la tabla `suscripcion_consumos`
--
ALTER TABLE `suscripcion_consumos`
  ADD CONSTRAINT `fk_sc_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`),
  ADD CONSTRAINT `fk_sc_sub` FOREIGN KEY (`suscripcion_id`) REFERENCES `suscripciones` (`id_suscripcion`);

--
-- Filtros para la tabla `tarifas_procedimiento`
--
ALTER TABLE `tarifas_procedimiento`
  ADD CONSTRAINT `fk_tp_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`),
  ADD CONSTRAINT `fk_tp_fin` FOREIGN KEY (`financiador_id`) REFERENCES `financiadores` (`id_financiador`),
  ADD CONSTRAINT `fk_tp_proc` FOREIGN KEY (`procedimiento_id`) REFERENCES `procedimientos` (`id_procedimiento`);

--
-- Filtros para la tabla `tipos_documento_gestion`
--
ALTER TABLE `tipos_documento_gestion`
  ADD CONSTRAINT `fk_tdg_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`);

--
-- Filtros para la tabla `tipos_equipo_biomedico`
--
ALTER TABLE `tipos_equipo_biomedico`
  ADD CONSTRAINT `fk_teb_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`);

--
-- Filtros para la tabla `transferencias_almacen`
--
ALTER TABLE `transferencias_almacen`
  ADD CONSTRAINT `fk_ta_apr` FOREIGN KEY (`aprobado_por`) REFERENCES `usuarios` (`id_usuario`),
  ADD CONSTRAINT `fk_ta_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`),
  ADD CONSTRAINT `fk_ta_de` FOREIGN KEY (`almacen_destino_id`) REFERENCES `almacenes` (`id_almacen`),
  ADD CONSTRAINT `fk_ta_or` FOREIGN KEY (`almacen_origen_id`) REFERENCES `almacenes` (`id_almacen`),
  ADD CONSTRAINT `fk_ta_sol` FOREIGN KEY (`solicitado_por`) REFERENCES `usuarios` (`id_usuario`);

--
-- Filtros para la tabla `transferencia_detalle`
--
ALTER TABLE `transferencia_detalle`
  ADD CONSTRAINT `fk_td_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`),
  ADD CONSTRAINT `fk_td_lote` FOREIGN KEY (`lote_id`) REFERENCES `producto_lotes` (`id_lote`),
  ADD CONSTRAINT `fk_td_prod` FOREIGN KEY (`producto_id`) REFERENCES `productos` (`id_producto`),
  ADD CONSTRAINT `fk_td_ta` FOREIGN KEY (`transferencia_id`) REFERENCES `transferencias_almacen` (`id_transferencia`);

--
-- Filtros para la tabla `transfusiones`
--
ALTER TABLE `transfusiones`
  ADD CONSTRAINT `fk_tr_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`),
  ADD CONSTRAINT `fk_tr_emp` FOREIGN KEY (`administrado_por`) REFERENCES `empleados` (`id_empleado`),
  ADD CONSTRAINT `fk_tr_hemo` FOREIGN KEY (`hemocomponente_id`) REFERENCES `hemocomponentes` (`id_hemocomponente`),
  ADD CONSTRAINT `fk_tr_sol` FOREIGN KEY (`solicitud_id`) REFERENCES `solicitudes_transfusion` (`id_solicitud`);

--
-- Filtros para la tabla `tratamiento_dental_sesiones`
--
ALTER TABLE `tratamiento_dental_sesiones`
  ADD CONSTRAINT `fk_tds_at` FOREIGN KEY (`atencion_id`) REFERENCES `atenciones` (`id_atencion`),
  ADD CONSTRAINT `fk_tds_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`),
  ADD CONSTRAINT `fk_tds_det` FOREIGN KEY (`detalle_plan_dental_id`) REFERENCES `plan_tratamiento_dental_detalle` (`id_detalle_plan_dental`),
  ADD CONSTRAINT `fk_tds_plan` FOREIGN KEY (`plan_dental_id`) REFERENCES `planes_tratamiento_dental` (`id_plan_dental`),
  ADD CONSTRAINT `fk_tds_prof` FOREIGN KEY (`profesional_id`) REFERENCES `profesionales_salud` (`id_profesional`);

--
-- Filtros para la tabla `triaje_emergencia`
--
ALTER TABLE `triaje_emergencia`
  ADD CONSTRAINT `fk_te_at` FOREIGN KEY (`atencion_id`) REFERENCES `atenciones` (`id_atencion`),
  ADD CONSTRAINT `fk_te_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`),
  ADD CONSTRAINT `fk_te_emp` FOREIGN KEY (`registrado_por`) REFERENCES `empleados` (`id_empleado`),
  ADD CONSTRAINT `fk_te_sede` FOREIGN KEY (`sede_id`) REFERENCES `sedes` (`id_sede`);

--
-- Filtros para la tabla `turnos`
--
ALTER TABLE `turnos`
  ADD CONSTRAINT `fk_turn_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`),
  ADD CONSTRAINT `fk_turn_sede` FOREIGN KEY (`sede_id`) REFERENCES `sedes` (`id_sede`);

--
-- Filtros para la tabla `turnos_personal`
--
ALTER TABLE `turnos_personal`
  ADD CONSTRAINT `fk_tpe_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`),
  ADD CONSTRAINT `fk_tpe_sede` FOREIGN KEY (`sede_id`) REFERENCES `sedes` (`id_sede`);

--
-- Filtros para la tabla `unidades_medida`
--
ALTER TABLE `unidades_medida`
  ADD CONSTRAINT `fk_um_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`);

--
-- Filtros para la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD CONSTRAINT `fk_usr_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`),
  ADD CONSTRAINT `fk_usr_sede` FOREIGN KEY (`sede_id`) REFERENCES `sedes` (`id_sede`);

--
-- Filtros para la tabla `usuarios_clinicas`
--
ALTER TABLE `usuarios_clinicas`
  ADD CONSTRAINT `fk_uc_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_uc_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id_usuario`) ON DELETE CASCADE;

--
-- Filtros para la tabla `usuario_clinica_roles`
--
ALTER TABLE `usuario_clinica_roles`
  ADD CONSTRAINT `fk_ucr_rol` FOREIGN KEY (`rol_id`) REFERENCES `roles` (`id_rol`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_ucr_usuario_clinica` FOREIGN KEY (`usuario_clinica_id`) REFERENCES `usuarios_clinicas` (`id_usuario_clinica`) ON DELETE CASCADE;

--
-- Filtros para la tabla `usuario_rol`
--
ALTER TABLE `usuario_rol`
  ADD CONSTRAINT `fk_ur_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`),
  ADD CONSTRAINT `fk_ur_rol` FOREIGN KEY (`rol_id`) REFERENCES `roles` (`id_rol`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_ur_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id_usuario`) ON DELETE CASCADE;

--
-- Filtros para la tabla `usuario_sedes`
--
ALTER TABLE `usuario_sedes`
  ADD CONSTRAINT `usuario_sedes_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id_usuario`) ON DELETE CASCADE,
  ADD CONSTRAINT `usuario_sedes_ibfk_2` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`) ON DELETE CASCADE,
  ADD CONSTRAINT `usuario_sedes_ibfk_3` FOREIGN KEY (`sede_id`) REFERENCES `sedes` (`id_sede`) ON DELETE CASCADE;

--
-- Filtros para la tabla `vacunas_catalogo`
--
ALTER TABLE `vacunas_catalogo`
  ADD CONSTRAINT `fk_vac_clinica` FOREIGN KEY (`clinica_id`) REFERENCES `clinicas` (`id_clinica`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
