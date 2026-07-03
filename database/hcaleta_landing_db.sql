-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: localhost
-- Tiempo de generación: 02-07-2026 a las 02:31:30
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
-- Base de datos: `hcaleta_landing_db`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `anios`
--

CREATE TABLE `anios` (
  `id` int NOT NULL,
  `Anio` varchar(4) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `anios`
--

INSERT INTO `anios` (`id`, `Anio`) VALUES
(5, '2022'),
(4, '2023'),
(1, '2024'),
(2, '2025'),
(3, '2026');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `controlinterno`
--

CREATE TABLE `controlinterno` (
  `id` int NOT NULL,
  `fecha` date NOT NULL,
  `descripcion` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `archivo` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `estado` tinyint(1) DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `controlinterno`
--

INSERT INTO `controlinterno` (`id`, `fecha`, `descripcion`, `archivo`, `estado`, `created_at`, `updated_at`) VALUES
(3, '2024-08-21', 'AVANCES Y RESULTADOS DE LA IMPLEMENTACION DEL SCI', '517650.pdf', 1, '2026-06-27 00:49:18', '2026-06-27 00:49:18'),
(4, '2024-12-12', 'FICHAS TECNICAS DE PROCEDIMIENTOS DE PRODUCTOS', '157255.pdf', 1, '2026-06-27 00:49:18', '2026-06-27 00:49:18'),
(5, '2026-04-28', 'IMPLEMENTACIÓN DEL SISTEMA DE CONTROL INTERNO EN LAS ENTIDADES DEL ESTADO', '960306.pdf', 1, '2026-06-27 00:56:23', '2026-06-27 00:56:23'),
(6, '2026-02-02', 'AVANCES Y RESULTADOS DE LA IMPLEMENTACION DEL SISTEMA DE CONTROL INTERNO 2024 - 2025', '853890.pdf', 1, '2026-06-27 00:56:23', '2026-06-27 00:56:23'),
(7, '2026-04-28', 'AVANCE Y RESULTADOS DE LA IMPLEMENTACIÓN DEL SCI - PRIMER TRIMESTRE 2026', '839455.pdf', 1, '2026-06-27 00:58:55', '2026-06-27 00:58:55'),
(8, '2025-02-14', 'RESULTADOS DE LA IMPLEMENTACION DEL SISTEMA DE CONTROL INTERNO - 2024', '300615.pdf', 1, '2026-06-27 00:58:55', '2026-06-27 00:58:55');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `convocatorias`
--

CREATE TABLE `convocatorias` (
  `id` int NOT NULL,
  `fecha` date NOT NULL,
  `descripcion` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `archivo` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `estado` tinyint(1) DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `convocatorias`
--

INSERT INTO `convocatorias` (`id`, `fecha`, `descripcion`, `archivo`, `estado`, `created_at`, `updated_at`) VALUES
(13, '2026-06-22', 'CONCURSO INTERNO DE MERITOS Nº 01-2026 PARA ASCENSO, CAMBIO DE GRUPO OCUPACIONAL, CAMBIO DE LINEA DE CARRERA Y REASIGNACION', '829994.pdf', 1, '2026-06-23 01:02:22', '2026-06-23 01:02:22'),
(14, '2025-06-09', 'CONCURSO CAS TRANSITORIO', 'BASES_CONCURSO_CAS_N_01-2025-HLC-CH-TRANSITORIO.pdf', 1, '2026-06-23 15:12:53', '2026-06-23 15:13:19'),
(15, '2025-06-09', 'ANEXO N° 03', 'ANEXO-03.pdf', 1, '2026-06-23 15:15:04', '2026-06-23 15:15:04'),
(16, '2025-06-09', 'COMUNICADO N° 01', 'ComunicadoNRO01.pdf', 1, '2026-06-23 15:16:12', '2026-06-23 15:16:12'),
(18, '2026-06-22', 'RESULTADOS FINALES PROCESO DE ASCENSO', '2646609.pdf', 1, '2026-06-27 00:16:59', '2026-06-27 00:16:59'),
(19, '2026-06-22', 'COMUNICADO N° 01', '1127055.pdf', 1, '2026-06-27 00:18:21', '2026-06-27 00:18:21'),
(20, '2026-06-22', 'COMUNICADO Nº 02\r\n', '3255525.pdf', 1, '2026-06-27 00:19:07', '2026-06-27 00:19:07');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cronograma`
--

CREATE TABLE `cronograma` (
  `id` int NOT NULL,
  `imagen_nombre` varchar(255) NOT NULL,
  `actualizado_en` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `cronograma`
--

INSERT INTO `cronograma` (`id`, `imagen_nombre`, `actualizado_en`) VALUES
(1, 'cronograma_citas.png', '2026-06-17 02:43:00');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `horario_atencion`
--

CREATE TABLE `horario_atencion` (
  `id` int NOT NULL,
  `imagen_nombre` varchar(255) NOT NULL,
  `actualizado_en` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `horario_atencion`
--

INSERT INTO `horario_atencion` (`id`, `imagen_nombre`, `actualizado_en`) VALUES
(1, 'horario_atencion.png', '2026-06-17 04:20:20');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `login_imagenes`
--

CREATE TABLE `login_imagenes` (
  `id` int NOT NULL,
  `imagen_nombre` varchar(255) NOT NULL,
  `actualizado_en` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `login_imagenes`
--

INSERT INTO `login_imagenes` (`id`, `imagen_nombre`, `actualizado_en`) VALUES
(1, 'login-bg.png', '2026-06-17 03:58:03');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `logos`
--

CREATE TABLE `logos` (
  `id` int NOT NULL,
  `tipo` varchar(50) NOT NULL,
  `imagen_nombre` varchar(255) NOT NULL,
  `actualizado_en` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `logos`
--

INSERT INTO `logos` (`id`, `tipo`, `imagen_nombre`, `actualizado_en`) VALUES
(1, 'principal', 'logo_caleta_nuevo.png', '2026-06-17 03:32:25'),
(2, 'footer', 'logo-white.svg', '2026-06-17 03:32:25'),
(3, 'preloader', 'logo_nuevo.png', '2026-06-17 03:32:25');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `reclamaciones`
--

CREATE TABLE `reclamaciones` (
  `id` int NOT NULL,
  `codigo` varchar(50) NOT NULL,
  `nombres` varchar(255) NOT NULL,
  `tipo_documento` varchar(50) NOT NULL,
  `numero_documento` varchar(50) NOT NULL,
  `domicilio` varchar(255) NOT NULL,
  `telefono` varchar(50) NOT NULL,
  `correo` varchar(255) NOT NULL,
  `menor_edad` tinyint(1) DEFAULT '0',
  `tutor_nombres` varchar(255) DEFAULT NULL,
  `tutor_tipo_documento` varchar(50) DEFAULT NULL,
  `tutor_numero_documento` varchar(50) DEFAULT NULL,
  `tutor_correo` varchar(255) DEFAULT NULL,
  `tutor_telefono` varchar(50) DEFAULT NULL,
  `tutor_domicilio` varchar(255) DEFAULT NULL,
  `area_servicio` varchar(100) NOT NULL,
  `fecha_inconveniente` date NOT NULL,
  `personal_involucrado` varchar(255) DEFAULT NULL,
  `tipo_disconformidad` varchar(50) NOT NULL,
  `detalle_hechos` text NOT NULL,
  `pedido_solicitud` text NOT NULL,
  `autoriza_correo` tinyint(1) DEFAULT '1',
  `fecha_registro` datetime DEFAULT CURRENT_TIMESTAMP,
  `estado` enum('REGISTRADA','EN REVISION','EVALUACION','RESUELTA') DEFAULT 'REGISTRADA',
  `fecha_revision` datetime DEFAULT NULL,
  `fecha_evaluacion` datetime DEFAULT NULL,
  `fecha_resolucion` datetime DEFAULT NULL,
  `respuesta_resolucion` text,
  `ruta_pdf_resolucion` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `reclamaciones`
--

INSERT INTO `reclamaciones` (`id`, `codigo`, `nombres`, `tipo_documento`, `numero_documento`, `domicilio`, `telefono`, `correo`, `menor_edad`, `tutor_nombres`, `tutor_tipo_documento`, `tutor_numero_documento`, `tutor_correo`, `tutor_telefono`, `tutor_domicilio`, `area_servicio`, `fecha_inconveniente`, `personal_involucrado`, `tipo_disconformidad`, `detalle_hechos`, `pedido_solicitud`, `autoriza_correo`, `fecha_registro`, `estado`, `fecha_revision`, `fecha_evaluacion`, `fecha_resolucion`, `respuesta_resolucion`, `ruta_pdf_resolucion`) VALUES
(1, 'HLC-2026-00001', 'Wilmer Coscol', 'DNI', '43977209', 'U', '941270766', 'wilmercoscol@gmail.com', 0, '', 'DNI', '', '', '', '', 'Consulta Externa', '2026-06-16', 'fdgfdg', 'RECLAMO', 'dfds', 'fdsf', 1, '2026-06-17 19:41:49', 'REGISTRADA', NULL, NULL, NULL, NULL, NULL),
(2, 'HLC-2026-TEST1', 'Prueba Uno', 'DNI', '11111111', 'Calle 1', '999999991', 'test1@test.com', 0, NULL, NULL, NULL, NULL, NULL, NULL, 'Consulta Externa', '2026-06-01', NULL, 'RECLAMO', 'Prueba registrada', 'Resolver', 1, '2026-06-01 10:00:00', 'REGISTRADA', NULL, NULL, NULL, NULL, NULL),
(3, 'HLC-2026-TEST2', 'Prueba Dos', 'DNI', '22222222', 'Calle 2', '999999992', 'test2@test.com', 0, NULL, NULL, NULL, NULL, NULL, NULL, 'Emergencia', '2026-06-02', NULL, 'QUEJA', 'Prueba revision', 'Resolver', 1, '2026-06-02 10:00:00', 'EN REVISION', '2026-06-03 11:30:00', NULL, NULL, NULL, NULL),
(4, 'HLC-2026-TEST3', 'Prueba Tres', 'DNI', '33333333', 'Calle 3', '999999993', 'test3@test.com', 0, NULL, NULL, NULL, NULL, NULL, NULL, 'Farmacia', '2026-06-03', NULL, 'RECLAMO', 'Prueba evaluacion', 'Resolver', 1, '2026-06-03 10:00:00', 'EVALUACION', '2026-06-04 11:30:00', '2026-06-05 15:45:00', NULL, NULL, NULL),
(5, 'HLC-2026-TEST4', 'Prueba Cuatro', 'DNI', '44444444', 'Calle 4', '999999994', 'test4@test.com', 0, NULL, NULL, NULL, NULL, NULL, NULL, 'Laboratorio', '2026-06-04', NULL, 'QUEJA', 'Prueba resuelta', 'Resolver', 1, '2026-06-04 10:00:00', 'RESUELTA', '2026-06-05 11:30:00', '2026-06-06 15:45:00', '2026-06-10 09:20:00', 'Se ha completado el proceso de evaluación de su expediente. Sírvase revisar el documento adjunto con la resolución oficial de la Oficina de Atención al Usuario.', '/Nueva_Pagina_HCaleta_2026/public/assets/docs/resolucion_ejemplo.pdf');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `resoluciones`
--

CREATE TABLE `resoluciones` (
  `id` int NOT NULL,
  `fecha` date NOT NULL,
  `descripcion` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `tipodocumento` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `archivo` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `estado` tinyint(1) DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `resoluciones`
--

INSERT INTO `resoluciones` (`id`, `fecha`, `descripcion`, `tipodocumento`, `archivo`, `estado`, `created_at`, `updated_at`) VALUES
(21, '2025-03-26', 'NORMAS DOCUMENTOS NORMATIVOS HLC', 'Resoluciones', '177650.pdf', 1, '2026-06-28 04:33:47', '2026-06-28 04:33:47'),
(22, '2026-03-02', 'LISTAS PARA ELECCIONES SUB CAFAEE 2026', 'Directivas', '60230.pdf', 1, '2026-06-28 04:34:47', '2026-06-28 04:34:47'),
(23, '2026-04-01', 'FICHAS TECNICAS DE LOS PROCEDIMIENTOS DE LOS PROGRAMAS PRESUPUESTALES', 'Planes', '428762.pdf', 1, '2026-06-28 04:36:01', '2026-06-28 04:36:01'),
(24, '2023-05-19', 'APROBAR EL PLAN DE AUTOEVALUACION PARA LA ACREDITACION 2023', 'Resoluciones', '478019.pdf', 1, '2026-06-28 05:23:32', '2026-06-28 05:23:32'),
(25, '2023-05-19', 'QUIPO DE ACREDITACION 2023', 'Resoluciones', '288294.pdf', 1, '2026-06-28 05:25:25', '2026-06-28 05:25:25'),
(26, '2023-05-19', 'EQUIPO DE EVALUADORES INTERNOS 2023', 'Resoluciones', '431906.pdf', 1, '2026-06-28 05:27:27', '2026-06-28 05:27:27'),
(27, '2023-09-05', 'TARIFARIO DE PRECIOS RELACIONADOS A PROCEDIMIENTOS Y ATENCIONES', 'Resoluciones', '629036.pdf', 1, '2026-06-28 05:28:56', '2026-06-28 05:28:56'),
(28, '2023-07-18', 'APROBAR LA CERTIFICACIÓN EN EL HOSPITAL LA CALETA , PROTEGIENDO LA LACTANCIA MATERNA', 'Resoluciones', '856333.pdf', 1, '2026-06-28 05:30:46', '2026-06-28 05:30:46'),
(29, '2024-03-27', 'EQUIPO DE ACREDITACION 2024', 'Resoluciones', '385796.pdf', 1, '2026-06-28 05:32:17', '2026-06-28 05:32:17'),
(30, '2024-03-27', 'PLAN DE AUTOEVALUACION ACREDITACION 2024', 'Resoluciones', '951826.pdf', 1, '2026-06-28 05:34:10', '2026-06-28 05:34:10'),
(31, '2024-03-27', 'EVALUADORES INTERNOS 2024', 'Resoluciones', '693609.pdf', 1, '2026-06-28 05:38:05', '2026-06-28 05:38:05'),
(32, '2024-05-17', 'CARTERA DE SERVICIOS DE SALUD DEL HOSPITAL LA CALETA', 'Resoluciones', '987955.pdf', 1, '2026-06-28 05:39:12', '2026-06-28 05:39:12'),
(33, '2024-01-31', 'CRONOGRAMA RONDA 2024', 'Resoluciones', '741029.pdf', 1, '2026-06-28 05:41:14', '2026-06-28 05:41:14'),
(34, '2024-01-31', 'EQUIPO RONDA 2024', 'Resoluciones', '474020.pdf', 1, '2026-06-28 05:45:06', '2026-06-28 05:45:06'),
(35, '2024-01-31', 'PLAN DE RONDA DE SEGURIDAD DEL PACIENTE', 'Resoluciones', '423369.pdf', 1, '2026-06-28 05:45:06', '2026-06-28 05:45:06'),
(36, '2026-01-23', 'PLAN ANUAL DE RONDAS DE SEGURIDAD DEL PACIENTE PARA LA GESTION DEL RIESGO EN LA ATENCION DE SALUD HOSPITAL LA CALETA 2026', 'Resoluciones', '462778.pdf', 1, '2026-06-28 05:48:21', '2026-06-28 05:48:21'),
(37, '2023-01-23', 'EQUIPO DE ACREDITACION DEL HOSPITAL LA CALETA 2026', 'Resoluciones', '433132.pdf', 1, '2026-06-28 05:48:21', '2026-06-28 05:48:21'),
(38, '2026-01-23', 'PLAN DE AUTOEVALUACION PARA LA ACREDITACION DEL HOSPITAL LA CALETA 2026', 'Resoluciones', '834547.pdf', 1, '2026-06-28 05:52:22', '2026-06-28 05:52:22'),
(39, '2026-01-23', 'EQUIPO DE EVALUADORES INTERNOS PARA EL FORTALECIMIENTO DE LA AUTOEVALUACION 2026', 'Resoluciones', '764832.pdf', 1, '2026-06-28 05:52:22', '2026-06-28 05:52:22'),
(40, '2026-01-23', 'EQUIPO DE RONDAS DE SEGURIDAD DEL PACIENTE 2026', 'Resoluciones', '692507.pdf', 1, '2026-06-28 05:54:49', '2026-06-28 05:54:49'),
(41, '2026-01-23', 'CRONOGRAMA ANUAL DE RONDAS DE SEGURIDAD AL PACIENTE 2026', 'Resoluciones', '965942.pdf', 1, '2026-06-28 05:54:49', '2026-06-28 05:54:49'),
(42, '2026-06-22', 'AUTORIZACIÓN DE LA APERTURA DE FONDO FIJO PARA GASTOS EFECTIVO DE CAJA CHICA', 'Resoluciones', '155755.pdf', 1, '2026-06-28 05:56:48', '2026-06-28 05:56:48'),
(43, '2026-02-20', 'REGLAMENTO PARA EL PROCESO DE ELECCIONES DE LOS REPRESENTANTES DE LOS TRABAJADORES ANTE EL SUB COMITÉ DE ADMINISTRACIÓN DEL FONDO DE ASISTENCIA Y ESTÍMULO (SUBCAFE) DE LA UNIDAD EJECUTORA 0743 REGIÓN ANCASH SALUD CALETA PERIODOS 2026 - 2028.', 'Directivas', '322776.pdf', 1, '2026-06-28 05:58:57', '2026-06-28 05:58:57'),
(44, '2026-04-01', 'FICHAS TECNICAS DE LOS PROCEDIMIENTOS DE LOS PROGRAMAS PRESUPUESTALES', 'Directivas', '179094.pdf', 1, '2026-06-28 06:00:21', '2026-06-28 06:00:21'),
(45, '2026-02-19', 'CUADRO MULTIANUAL DE NECESIDADES 2026-2028', 'Planes', '873286.pdf', 1, '2026-06-28 06:01:25', '2026-06-28 06:01:25'),
(46, '2026-05-25', 'ANEXO 4: CUADRO MULTIANUAL DE NECESIDADES BIENES, SERVICIOS Y OBRAS', 'Planes', '878440.pdf', 1, '2026-06-28 06:02:48', '2026-06-28 06:02:48');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `servicio`
--

CREATE TABLE `servicio` (
  `id` int NOT NULL,
  `nombre` varchar(255) NOT NULL,
  `estado` tinyint(1) DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `servicio`
--

INSERT INTO `servicio` (`id`, `nombre`, `estado`) VALUES
(1, 'Consulta Externa (Consultorios)', 1),
(2, 'Emergencia', 1),
(3, 'Hospitalización', 1),
(4, 'Farmacia', 1),
(5, 'Laboratorio', 1),
(6, 'Caja', 1),
(7, 'Admisión', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `servicios_imagenes`
--

CREATE TABLE `servicios_imagenes` (
  `id` int NOT NULL,
  `clave_servicio` varchar(50) NOT NULL,
  `imagen_nombre` varchar(255) NOT NULL,
  `actualizado_en` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `servicios_imagenes`
--

INSERT INTO `servicios_imagenes` (`id`, `clave_servicio`, `imagen_nombre`, `actualizado_en`) VALUES
(1, 'calendario', 'fondo_calendario.jpg', '2026-06-17 03:58:02'),
(2, 'cupos', 'fondo_cupos.jpg', '2026-06-17 03:58:02'),
(3, 'libro', 'fondo_libro.jpg', '2026-06-17 03:58:02'),
(4, 'convocatorias', 'fondo_convocatorias.jpg', '2026-06-17 03:58:02'),
(5, 'sistema', 'fondo_sistema.jpg', '2026-06-17 03:58:02'),
(6, 'seguimiento', 'fondo_seguimiento.jpg', '2026-06-17 03:58:02'),
(7, 'correo', 'fondo_correo.jpg', '2026-06-17 03:58:02'),
(8, 'telefono', 'fondo_telefono.jpg', '2026-06-17 03:58:02'),
(9, 'citaciones', 'fondo_citaciones.jpg', '2026-06-17 03:58:02');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `slider_imagenes`
--

CREATE TABLE `slider_imagenes` (
  `id` int NOT NULL,
  `imagen_nombre` varchar(255) NOT NULL,
  `titulo` varchar(255) NOT NULL,
  `descripcion` text NOT NULL,
  `orden` int NOT NULL DEFAULT '0',
  `actualizado_en` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `slider_imagenes`
--

INSERT INTO `slider_imagenes` (`id`, `imagen_nombre`, `titulo`, `descripcion`, `orden`, `actualizado_en`) VALUES
(1, 'hero-bg.jpg', 'Reserva tu cita<br><span>médica</span> en línea', 'Conoce nuestros especialistas y reserva tu cita médica<br>de manera rápida y segura.', 1, '2026-06-17 04:31:34'),
(2, 'hero-bg-1.jpg', 'Emergencias<br>las <span>24 horas</span>', 'Nuestro equipo médico está siempre preparado para atender<br>cualquier urgencia con rapidez y profesionalismo, todos los días del año.', 2, '2026-06-17 04:31:34'),
(3, 'hero-bg-2.jpg', 'Atención por<br><span>consulta externa</span>', 'Atención médica ambulatoria para diagnóstico,<br>tratamiento o seguimiento sin hospitalización.', 3, '2026-06-17 04:31:34'),
(4, 'hero-bg-3.jpg', 'Referencia y<br><span>contrarreferencia</span>', 'El sistema de referencia y contrarreferencia es el conjunto de procesos<br> que garantiza la continuidad de la atención médica de un paciente.', 4, '2026-06-17 04:31:34');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `solicitudes_citas_web`
--

CREATE TABLE `solicitudes_citas_web` (
  `id` int NOT NULL,
  `codigo_solicitud` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tipo_atencion` enum('sis','particular') COLLATE utf8mb4_unicode_ci NOT NULL,
  `dni` varchar(15) COLLATE utf8mb4_unicode_ci NOT NULL,
  `historia_clinica` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `fecha_nacimiento` date NOT NULL,
  `sexo` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nombres_apellidos` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tipo_seguro` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `numero_afiliacion` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `establecimiento` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `celular` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `correo` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_especialidad` int NOT NULL,
  `especialidad_nombre` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_medico` int DEFAULT NULL,
  `medico_nombre` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `fecha_cita` date DEFAULT NULL,
  `hora_cita` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `numero_referencia` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ruta_pdf_referencia` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `estado` enum('Pendiente','Asignado','Rechazado','Atendido') COLLATE utf8mb4_unicode_ci DEFAULT 'Pendiente',
  `observacion` text COLLATE utf8mb4_unicode_ci,
  `fecha_registro` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `solicitudes_citas_web`
--

INSERT INTO `solicitudes_citas_web` (`id`, `codigo_solicitud`, `tipo_atencion`, `dni`, `historia_clinica`, `fecha_nacimiento`, `sexo`, `nombres_apellidos`, `tipo_seguro`, `numero_afiliacion`, `establecimiento`, `celular`, `correo`, `id_especialidad`, `especialidad_nombre`, `id_medico`, `medico_nombre`, `fecha_cita`, `hora_cita`, `numero_referencia`, `ruta_pdf_referencia`, `estado`, `observacion`, `fecha_registro`) VALUES
(71, 'SIS-2026-6551', 'sis', '43977207', '453888', '1986-09-12', 'MASCULINO', 'COSCOL LLATAS WILMER', 'SUBSIDIADO (SIS GRATUITO)', '2-43977207', '021809A304 (RENAES: 0000007266) PUESTO DE SALUD NICOLAS DE GARATEA', '123456789', 'wilmercoscol@gmail.com', 1, 'PEDIATRIA', NULL, NULL, NULL, NULL, '152', 'REF_1782859666_1264.pdf', 'Pendiente', NULL, '2026-06-30 22:47:46'),
(72, 'SIS-2026-5756', 'sis', '32935367', '107715', '1962-05-22', 'FEMENINO', 'GONZALES MORALES OLGA', 'SUBSIDIADO (SIS GRATUITO)', '2-32935367', '021803A201 (RENAES: 0000001675) CENTRO DE SALUD COISHCO', '927605561', 'wilmercoscol@gmail.com', 1, 'PEDIATRIA', NULL, NULL, NULL, NULL, '689', 'REF_1782859872_7417.pdf', 'Pendiente', NULL, '2026-06-30 22:51:12'),
(73, 'PAR-2026-3555', 'particular', '71466119', '', '1998-12-01', '', 'BERNAOLA AQUINO ALDAIR', '', '', '', '941147145', 'wcll16@hotmail.com', 1, 'PEDIATRIA', NULL, NULL, NULL, NULL, NULL, NULL, 'Pendiente', NULL, '2026-06-30 22:55:32');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `suscriptores`
--

CREATE TABLE `suscriptores` (
  `id` int NOT NULL,
  `correo` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `fecha_registro` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `estado` tinyint(1) NOT NULL DEFAULT '1' COMMENT '1=Activo, 0=Inactivo'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `suscriptores`
--

INSERT INTO `suscriptores` (`id`, `correo`, `fecha_registro`, `estado`) VALUES
(4, 'hcaleta@wcoscol.com', '2026-06-15 22:35:36', 1),
(5, 'wcll16@hotmail.com', '2026-06-15 22:42:12', 1),
(10, 'WilmerCoscol@gmail.com', '2026-06-15 23:10:36', 1);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `anios`
--
ALTER TABLE `anios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `Anio` (`Anio`);

--
-- Indices de la tabla `controlinterno`
--
ALTER TABLE `controlinterno`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `convocatorias`
--
ALTER TABLE `convocatorias`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `cronograma`
--
ALTER TABLE `cronograma`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `horario_atencion`
--
ALTER TABLE `horario_atencion`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `login_imagenes`
--
ALTER TABLE `login_imagenes`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `logos`
--
ALTER TABLE `logos`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `tipo` (`tipo`);

--
-- Indices de la tabla `reclamaciones`
--
ALTER TABLE `reclamaciones`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `codigo` (`codigo`);

--
-- Indices de la tabla `resoluciones`
--
ALTER TABLE `resoluciones`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `servicio`
--
ALTER TABLE `servicio`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `servicios_imagenes`
--
ALTER TABLE `servicios_imagenes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `clave_servicio` (`clave_servicio`);

--
-- Indices de la tabla `slider_imagenes`
--
ALTER TABLE `slider_imagenes`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `solicitudes_citas_web`
--
ALTER TABLE `solicitudes_citas_web`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `suscriptores`
--
ALTER TABLE `suscriptores`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `correo_unico` (`correo`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `anios`
--
ALTER TABLE `anios`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `controlinterno`
--
ALTER TABLE `controlinterno`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de la tabla `convocatorias`
--
ALTER TABLE `convocatorias`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT de la tabla `cronograma`
--
ALTER TABLE `cronograma`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `horario_atencion`
--
ALTER TABLE `horario_atencion`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `login_imagenes`
--
ALTER TABLE `login_imagenes`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `logos`
--
ALTER TABLE `logos`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `reclamaciones`
--
ALTER TABLE `reclamaciones`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `resoluciones`
--
ALTER TABLE `resoluciones`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=63;

--
-- AUTO_INCREMENT de la tabla `servicio`
--
ALTER TABLE `servicio`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `servicios_imagenes`
--
ALTER TABLE `servicios_imagenes`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT de la tabla `slider_imagenes`
--
ALTER TABLE `slider_imagenes`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `solicitudes_citas_web`
--
ALTER TABLE `solicitudes_citas_web`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=74;

--
-- AUTO_INCREMENT de la tabla `suscriptores`
--
ALTER TABLE `suscriptores`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
