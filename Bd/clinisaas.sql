-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: localhost
-- Tiempo de generación: 23-08-2026 a las 15:51:32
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
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
  MODIFY `id_clinica` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `clinica_configuracion`
--
ALTER TABLE `clinica_configuracion`
  MODIFY `id_config` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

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
  MODIFY `id_recuperacion` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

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
  MODIFY `id_sede` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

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
  MODIFY `id_suscripcion` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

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
  MODIFY `id_usuario` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `usuarios_clinicas`
--
ALTER TABLE `usuarios_clinicas`
  MODIFY `id_usuario_clinica` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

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
