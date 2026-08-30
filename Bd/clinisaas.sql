-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: localhost
-- Tiempo de generación: 30-08-2026 a las 20:22:11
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
(3, '4974eff8-a3e0-11f1-aad5-38d57a7cd4ba', 'CLI-TEST-K', 'Clínica Dental Khaterine', NULL, NULL, 'Perú', 'PEN', 'America/Lima', NULL, NULL, NULL, NULL, 'ACTIVA', '2026-08-29 14:31:52', '2026-08-29 14:31:52', NULL);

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
(10, 1, 'especialidad', 'medicina_general', 'STRING', '2026-08-28 00:34:47');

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
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
(3, 1, 'a81b39a961684a00bc7b007d7d66627a0e82da9733b65605767cd6c8a28cdb95', '2026-08-27 19:52:12', 1, '2026-08-27 18:52:12');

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

INSERT INTO `sedes` (`id_sede`, `clinica_id`, `uuid`, `codigo`, `nombre`, `direccion`, `telefono`, `correo`, `ubigeo`, `principal`, `estado`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, '77696967-a00d-11f1-aad5-38d57a7cd4ba', 'SED-001', 'Sede Principal', 'Malecon Grau Sn Urbanizacion La Caleta Chimbote Santa Ancash', '123456789', 'wilmercoscol@gmail.com', NULL, 1, 1, '2026-08-24 17:45:12', '2026-08-24 17:45:12', NULL),
(3, 3, '49751ad1-a3e0-11f1-aad5-38d57a7cd4ba', 'SED-TEST-K', 'Sede Principal', NULL, NULL, NULL, NULL, 1, 1, '2026-08-29 14:31:52', '2026-08-29 14:31:52', NULL);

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
(1, 3, 1, 'ACTIVE', NULL, NULL, NULL, '2027-08-29 14:31:52', 'MONTHLY', 1, NULL, '2026-08-29 14:31:52', '2026-08-29 14:31:52');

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
(2, NULL, NULL, '8c9cadce-b4ec-4c2d-aac2-d745ab60666e', 'superadmin', 'dueno@clinisaas.com', '$2y$10$X4j2IuwLb4umxv0BIikBb.nZ7ZJXt6hr7oLGbfIwg/sWfSLQxVVUK', 'Dueño', 'SaaS', 'M', 'SUPERADMIN', 'ACTIVO', NULL, NULL, 0, NULL, 0, 0, NULL, '2026-08-27 23:22:55', '2026-08-29 16:34:09', NULL, '', NULL),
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
  MODIFY `id_area` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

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
  MODIFY `id_cita` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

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
  MODIFY `id_config` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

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
  MODIFY `id_consultorio` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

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
-- AUTO_INCREMENT de la tabla `notas_enfermeria`
--
ALTER TABLE `notas_enfermeria`
  MODIFY `id_nota` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `notificaciones`
--
ALTER TABLE `notificaciones`
  MODIFY `id_notificacion` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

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
  MODIFY `id_paciente` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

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
  MODIFY `id_programacion` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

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
  MODIFY `id_recuperacion` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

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
  MODIFY `id_sede` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `servicios`
--
ALTER TABLE `servicios`
  MODIFY `id_servicio` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `sesiones_usuario`
--
ALTER TABLE `sesiones_usuario`
  MODIFY `id_sesion` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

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
