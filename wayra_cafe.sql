-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 10-12-2026 a las 19:11:19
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
-- Base de datos: `wayra_cafe`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `asistencias`
--

CREATE TABLE `asistencias` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `hora_entrada` datetime NOT NULL,
  `hora_salida` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `asistencias`
--

INSERT INTO `asistencias` (`id`, `user_id`, `hora_entrada`, `hora_salida`, `created_at`, `updated_at`) VALUES
(1, 1, '2026-11-23 17:29:02', '2026-11-23 17:39:47', '2026-11-23 22:29:02', '2026-11-23 22:39:47'),
(2, 1, '2026-11-26 16:07:17', NULL, '2026-11-26 21:07:17', '2026-11-26 21:07:17'),
(3, 2, '2026-11-26 17:30:51', '2026-11-27 15:58:17', '2026-11-26 22:30:51', '2026-11-27 20:58:17'),
(4, 1, '2026-11-26 17:34:31', '2026-11-26 17:52:41', '2026-11-26 22:34:31', '2026-11-26 22:52:41'),
(5, 2, '2026-11-27 15:47:33', '2026-11-27 15:58:12', '2026-11-27 20:47:33', '2026-11-27 20:58:12'),
(6, 1, '2026-11-27 15:48:34', '2026-11-27 15:52:08', '2026-11-27 20:48:34', '2026-11-27 20:52:08'),
(7, 1, '2026-12-03 15:34:07', '2026-12-03 15:34:20', '2026-12-03 20:34:07', '2026-12-03 20:34:20'),
(8, 4, '2026-12-03 15:35:52', NULL, '2026-12-03 20:35:52', '2026-12-03 20:35:52');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('laravel-cache-5c785c036466adea360111aa28563bfd556b5fba', 'i:1;', 1796312212),
('laravel-cache-5c785c036466adea360111aa28563bfd556b5fba:timer', 'i:1796312212;', 1796312212);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `caja_chica`
--

CREATE TABLE `caja_chica` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `monto` decimal(8,2) NOT NULL,
  `descripcion` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `hora_apertura` datetime DEFAULT NULL,
  `hora_cierre` datetime DEFAULT NULL,
  `monto_inicial` decimal(10,2) NOT NULL DEFAULT 0.00,
  `monto_final` decimal(10,2) DEFAULT NULL,
  `estado_turno` varchar(255) NOT NULL DEFAULT 'cerrado'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `caja_chica`
--

INSERT INTO `caja_chica` (`id`, `user_id`, `monto`, `descripcion`, `created_at`, `updated_at`, `hora_apertura`, `hora_cierre`, `monto_inicial`, `monto_final`, `estado_turno`) VALUES
(1, 1, 100.00, 'tarde', '2026-11-20 22:07:32', '2026-11-20 22:07:32', NULL, NULL, 0.00, NULL, 'cerrado'),
(2, 1, 100.00, 'tarde', '2026-11-23 22:03:17', '2026-11-23 22:03:17', NULL, NULL, 0.00, NULL, 'cerrado'),
(3, 1, 100.00, 'Tarde', '2026-11-23 22:11:05', '2026-11-23 22:11:05', NULL, NULL, 0.00, NULL, 'cerrado'),
(4, 1, 100.00, 'tarde', '2026-11-23 22:26:48', '2026-11-23 22:26:48', NULL, NULL, 0.00, NULL, 'cerrado'),
(5, 1, 100.00, 'tarde', '2026-11-23 22:34:00', '2026-11-23 22:34:00', NULL, NULL, 0.00, NULL, 'cerrado'),
(6, 1, 100.00, 'tarde', '2026-11-23 22:34:34', '2026-11-23 22:34:34', NULL, NULL, 0.00, NULL, 'cerrado'),
(7, 1, 100.00, 'Turno Mañana', '2026-11-23 22:35:00', '2026-11-23 22:35:00', NULL, NULL, 0.00, NULL, 'cerrado'),
(8, 1, 100.00, 'tarde', '2026-11-23 22:37:54', '2026-11-23 22:37:54', NULL, NULL, 0.00, NULL, 'cerrado'),
(9, 1, 100.00, 'tarde', '2026-11-23 22:39:16', '2026-11-23 22:39:47', '2026-11-23 17:39:16', '2026-11-23 17:39:47', 100.00, 110.00, 'cerrado'),
(10, 1, 100.00, 'Tarde', '2026-11-23 22:57:15', '2026-11-23 22:57:49', '2026-11-23 17:57:15', '2026-11-23 17:57:49', 100.00, 135.00, 'cerrado'),
(11, 1, 100.00, 'tarde', '2026-11-26 21:08:14', '2026-11-26 22:52:41', '2026-11-26 16:08:14', '2026-11-26 17:52:41', 100.00, 100.00, 'cerrado'),
(12, 1, 100.00, 'tarde', '2026-11-27 20:52:01', '2026-11-27 20:52:08', '2026-11-27 15:52:01', '2026-11-27 15:52:08', 100.00, 100.00, 'cerrado'),
(13, 1, 100.00, 'tarde', '2026-11-27 21:33:35', '2026-12-03 20:34:20', '2026-11-27 16:33:35', '2026-12-03 15:34:20', 100.00, 128.00, 'cerrado'),
(14, 4, 100.00, 'tarde', '2026-12-03 20:37:12', '2026-12-03 20:37:12', '2026-12-03 15:37:12', NULL, 100.00, NULL, 'abierto');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `categorias`
--

CREATE TABLE `categorias` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nombre` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `categorias`
--

INSERT INTO `categorias` (`id`, `nombre`, `created_at`, `updated_at`) VALUES
(1, 'Perecederos / Frescos', '2026-11-19 19:18:51', '2026-11-19 19:18:51'),
(2, 'Insumos Secos', '2026-11-19 19:18:51', '2026-11-19 19:18:51'),
(3, 'Desechables', '2026-11-19 19:18:51', '2026-11-19 19:18:51'),
(4, 'Limpieza', '2026-11-19 19:18:51', '2026-11-19 19:18:51');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `checklists`
--

CREATE TABLE `checklists` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `tipo` enum('apertura','cierre','semanal') NOT NULL,
  `tareas_completadas` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`tareas_completadas`)),
  `fecha` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `detalle_pedidos`
--

CREATE TABLE `detalle_pedidos` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `pedido_id` bigint(20) UNSIGNED NOT NULL,
  `producto_id` bigint(20) UNSIGNED NOT NULL,
  `cantidad` int(11) NOT NULL,
  `precio_unitario` decimal(8,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `detalle_pedidos`
--

INSERT INTO `detalle_pedidos` (`id`, `pedido_id`, `producto_id`, `cantidad`, `precio_unitario`, `created_at`, `updated_at`) VALUES
(1, 1, 3, 2, 10.00, '2026-11-19 20:10:55', '2026-11-19 20:10:57'),
(2, 7, 2, 1, 10.00, '2026-11-20 21:47:24', '2026-11-20 21:47:24'),
(3, 7, 3, 1, 10.00, '2026-11-20 21:47:26', '2026-11-20 21:47:26'),
(4, 2, 7, 1, 14.00, '2026-11-20 21:47:49', '2026-11-20 21:47:49'),
(5, 5, 7, 1, 14.00, '2026-11-20 21:48:16', '2026-11-20 21:48:16'),
(6, 8, 2, 1, 10.00, '2026-11-23 22:39:29', '2026-11-23 22:39:29'),
(7, 9, 4, 1, 12.00, '2026-11-23 22:57:25', '2026-11-23 22:57:25'),
(8, 9, 7, 1, 14.00, '2026-11-23 22:57:27', '2026-11-23 22:57:27'),
(9, 9, 11, 1, 9.00, '2026-11-23 22:57:29', '2026-11-23 22:57:29'),
(10, 10, 2, 1, 10.00, '2026-11-27 21:44:40', '2026-11-27 21:44:40'),
(11, 10, 1, 1, 6.00, '2026-11-27 21:44:50', '2026-11-27 21:44:50'),
(12, 6, 2, 1, 10.00, '2026-11-27 21:51:04', '2026-11-27 21:51:04'),
(13, 11, 1, 1, 6.00, '2026-11-27 21:51:18', '2026-11-27 21:51:18'),
(14, 12, 1, 1, 6.00, '2026-11-27 21:51:36', '2026-11-27 21:51:36'),
(15, 13, 1, 1, 6.00, '2026-12-03 20:37:20', '2026-12-03 20:37:20'),
(16, 13, 5, 1, 13.00, '2026-12-03 20:37:22', '2026-12-03 20:37:22'),
(17, 14, 5, 1, 13.00, '2026-12-03 20:38:22', '2026-12-03 20:38:22'),
(18, 14, 2, 1, 10.00, '2026-12-03 20:38:24', '2026-12-03 20:38:24');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `insumos`
--

CREATE TABLE `insumos` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `categoria_id` bigint(20) UNSIGNED NOT NULL,
  `nombre` varchar(255) NOT NULL,
  `stock_actual` decimal(10,2) NOT NULL DEFAULT 0.00,
  `stock_minimo` decimal(10,2) NOT NULL DEFAULT 5.00,
  `unidad_medida` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `insumos`
--

INSERT INTO `insumos` (`id`, `categoria_id`, `nombre`, `stock_actual`, `stock_minimo`, `unidad_medida`, `created_at`, `updated_at`) VALUES
(1, 1, 'Leche Entera', 28.12, 10.00, 'litros', '2026-11-19 19:18:51', '2026-11-27 21:51:07'),
(2, 1, 'Fresas', 1.97, 3.00, 'kg', '2026-11-19 19:18:51', '2026-11-20 21:44:47'),
(3, 1, 'Maracuyá', 4.70, 2.00, 'kg', '2026-11-19 19:18:51', '2026-11-23 22:57:35'),
(4, 2, 'Café en Grano', 14.78, 5.00, 'kg', '2026-11-19 19:18:51', '2026-11-27 21:52:42'),
(5, 2, 'Matcha en Polvo', 2.00, 1.00, 'kg', '2026-11-19 19:18:51', '2026-11-19 19:18:51'),
(6, 2, 'Chocolate en Polvo', 3.98, 2.00, 'kg', '2026-11-19 19:18:51', '2026-11-23 22:57:35'),
(7, 2, 'Tapioca / Bobas', 6.00, 2.00, 'kg', '2026-11-19 19:18:51', '2026-11-19 19:18:51'),
(8, 2, 'Azúcar', 19.92, 5.00, 'kg', '2026-11-19 19:18:51', '2026-11-23 22:57:35'),
(9, 3, 'Vasos 12oz', 500.00, 100.00, 'unidades', '2026-11-19 19:18:51', '2026-11-19 19:18:51'),
(10, 3, 'Vasos 16oz', 297.00, 100.00, 'unidades', '2026-11-19 19:18:51', '2026-11-23 22:57:35'),
(11, 3, 'Tapas', 697.00, 200.00, 'unidades', '2026-11-19 19:18:51', '2026-11-23 22:57:35'),
(12, 3, 'Sorbetes', 797.00, 200.00, 'unidades', '2026-11-19 19:18:51', '2026-11-23 22:57:35'),
(13, 4, 'Descalcificador', 3.00, 1.00, 'litros', '2026-11-19 19:18:51', '2026-11-19 19:18:51'),
(14, 4, 'Limpiador de Pisos', 5.00, 2.00, 'litros', '2026-11-19 19:18:51', '2026-11-19 19:18:51');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `mermas`
--

CREATE TABLE `mermas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `insumo_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `cantidad` decimal(8,2) NOT NULL,
  `motivo` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `mermas`
--

INSERT INTO `mermas` (`id`, `insumo_id`, `user_id`, `cantidad`, `motivo`, `created_at`, `updated_at`) VALUES
(1, 8, 1, 0.02, 'Derrame / Rotura', '2026-11-20 21:39:33', '2026-11-20 21:39:33'),
(2, 2, 1, 0.03, 'Vencimiento', '2026-11-20 21:44:00', '2026-11-20 21:44:00'),
(3, 2, 1, 3.00, 'Vencimiento', '2026-11-20 21:44:27', '2026-11-20 21:44:27'),
(4, 2, 1, 3.00, 'Vencimiento', '2026-11-20 21:44:47', '2026-11-20 21:44:47');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `mesas`
--

CREATE TABLE `mesas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `numero` varchar(255) NOT NULL,
  `piso` int(11) NOT NULL,
  `estado` enum('libre','ocupada','por_cobrar','reservada') NOT NULL DEFAULT 'libre',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `mesas`
--

INSERT INTO `mesas` (`id`, `numero`, `piso`, `estado`, `created_at`, `updated_at`) VALUES
(1, 'Mesa 1', 1, 'reservada', '2026-11-19 19:18:51', '2026-11-27 22:20:53'),
(2, 'Mesa 2', 1, 'libre', '2026-11-19 19:18:51', '2026-11-19 19:18:51'),
(3, 'Mesa 3', 1, 'libre', '2026-11-19 19:18:51', '2026-11-19 19:18:51'),
(4, 'Mesa 4', 1, 'libre', '2026-11-19 19:18:51', '2026-11-19 19:18:51'),
(5, 'Mesa 5', 1, 'libre', '2026-11-19 19:18:51', '2026-11-19 19:18:51'),
(6, 'Mesa 6', 1, 'libre', '2026-11-19 19:18:51', '2026-11-19 19:18:51'),
(7, 'Mesa 7', 1, 'libre', '2026-11-19 19:18:51', '2026-11-19 19:18:51'),
(8, 'Mesa 8', 1, 'libre', '2026-11-19 19:18:51', '2026-11-19 19:18:51'),
(9, 'Barra 1', 1, 'ocupada', '2026-11-19 19:18:51', '2026-12-03 20:37:18'),
(10, 'Barra 2', 1, 'ocupada', '2026-11-19 19:18:51', '2026-12-03 20:38:14'),
(11, 'Barra 3', 1, 'libre', '2026-11-19 19:18:51', '2026-11-20 21:32:56'),
(12, 'Mesa 9', 2, 'libre', '2026-11-19 19:18:51', '2026-11-27 22:21:11'),
(13, 'Mesa 10', 2, 'libre', '2026-11-19 19:18:51', '2026-11-27 21:51:25'),
(14, 'Mesa 11', 2, 'libre', '2026-11-19 19:18:51', '2026-11-20 21:34:39'),
(15, 'Mesa 12', 2, 'libre', '2026-11-19 19:18:51', '2026-11-19 19:18:51'),
(16, 'Mesa 13', 2, 'libre', '2026-11-19 19:18:51', '2026-11-19 19:18:51'),
(17, 'Mesa 14', 2, 'libre', '2026-11-19 19:18:51', '2026-11-19 19:18:51'),
(18, 'Mesa 15', 2, 'libre', '2026-11-19 19:18:51', '2026-11-19 19:18:51'),
(19, 'Mesa 16', 2, 'libre', '2026-11-19 19:18:51', '2026-11-19 19:18:51'),
(20, 'Mesa 17', 2, 'libre', '2026-11-19 19:18:51', '2026-11-19 19:18:51'),
(21, 'Mesa 18', 2, 'libre', '2026-11-19 19:18:51', '2026-11-19 19:18:51');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_11_06_150200_create_categorias_table', 2),
(5, '2026_11_06_150214_create_insumos_table', 2),
(6, '2026_11_06_150227_create_productos_table', 2),
(7, '2026_11_06_150244_create_recetas_table', 2),
(8, '2026_11_06_150254_create_mesas_table', 2),
(9, '2026_11_06_150306_create_pedidos_table', 2),
(10, '2026_11_06_150317_create_detalle_pedidos_table', 2),
(11, '2026_11_06_150330_create_reservas_table', 2),
(12, '2026_11_06_150340_create_mermas_table', 2),
(13, '2026_11_06_150349_create_checklists_table', 2),
(14, '2026_11_06_150357_create_caja_chica_table', 2),
(15, '2026_11_20_165258_create_asistencias_table', 3),
(16, '2026_11_20_170626_add_estado_turno_to_caja_chica_table', 4);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pedidos`
--

CREATE TABLE `pedidos` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `mesa_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `total` decimal(10,2) NOT NULL DEFAULT 0.00,
  `estado` enum('abierto','pagado','anulado') NOT NULL DEFAULT 'abierto',
  `metodo_pago` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `pedidos`
--

INSERT INTO `pedidos` (`id`, `mesa_id`, `user_id`, `total`, `estado`, `metodo_pago`, `created_at`, `updated_at`) VALUES
(1, 9, 1, 20.00, 'pagado', 'efectivo', '2026-11-19 20:10:44', '2026-11-20 21:35:00'),
(2, 10, 1, 14.00, 'pagado', 'yape', '2026-11-19 20:27:39', '2026-11-20 21:47:56'),
(3, 11, 1, 0.00, 'abierto', NULL, '2026-11-20 19:58:31', '2026-11-20 19:58:31'),
(4, 1, 1, 0.00, 'abierto', NULL, '2026-11-20 21:31:48', '2026-11-20 21:31:48'),
(5, 13, 1, 14.00, 'pagado', 'yape', '2026-11-20 21:32:16', '2026-11-20 21:48:23'),
(6, 14, 1, 10.00, 'pagado', 'efectivo', '2026-11-20 21:32:31', '2026-11-27 21:51:07'),
(7, 9, 1, 20.00, 'pagado', 'efectivo', '2026-11-20 21:35:21', '2026-11-20 21:47:28'),
(8, 9, 1, 10.00, 'pagado', 'efectivo', '2026-11-23 22:39:26', '2026-11-23 22:39:37'),
(9, 9, 1, 35.00, 'pagado', 'efectivo', '2026-11-23 22:57:22', '2026-11-23 22:57:35'),
(10, 9, 1, 16.00, 'pagado', 'efectivo', '2026-11-27 21:33:43', '2026-11-27 21:45:10'),
(11, 13, 1, 6.00, 'pagado', 'yape', '2026-11-27 21:51:13', '2026-11-27 21:51:25'),
(12, 10, 1, 6.00, 'pagado', 'efectivo', '2026-11-27 21:51:32', '2026-11-27 21:52:42'),
(13, 9, 4, 19.00, 'abierto', NULL, '2026-12-03 20:37:18', '2026-12-03 20:37:22'),
(14, 10, 4, 23.00, 'abierto', NULL, '2026-12-03 20:38:14', '2026-12-03 20:38:24');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `productos`
--

CREATE TABLE `productos` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nombre` varchar(255) NOT NULL,
  `precio` decimal(8,2) NOT NULL,
  `categoria` varchar(255) NOT NULL,
  `estado` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `productos`
--

INSERT INTO `productos` (`id`, `nombre`, `precio`, `categoria`, `estado`, `created_at`, `updated_at`) VALUES
(1, 'Espresso', 6.00, 'Bebida Caliente', 1, '2026-11-19 19:18:51', '2026-11-19 19:18:51'),
(2, 'Latte', 10.00, 'Bebida Caliente', 1, '2026-11-19 19:18:51', '2026-11-19 19:18:51'),
(3, 'Capuchino', 10.00, 'Bebida Caliente', 1, '2026-11-19 19:18:51', '2026-11-19 19:18:51'),
(4, 'Mocaccino', 12.00, 'Bebida Caliente', 1, '2026-11-19 19:18:51', '2026-11-19 19:18:51'),
(5, 'Matcha Latte', 13.00, 'Bebida Caliente', 1, '2026-11-19 19:18:51', '2026-11-19 19:18:51'),
(6, 'Frappé de Fresa', 14.00, 'Bebida Fría', 1, '2026-11-19 19:18:51', '2026-11-19 19:18:51'),
(7, 'Frappé de Maracuyá', 14.00, 'Bebida Fría', 1, '2026-11-19 19:18:51', '2026-11-19 19:18:51'),
(8, 'Iced Latte', 12.00, 'Bebida Fría', 1, '2026-11-19 19:18:51', '2026-11-19 19:18:51'),
(9, 'Bubble Tea', 15.00, 'Bebida Fría', 1, '2026-11-19 19:18:51', '2026-11-19 19:18:51'),
(10, 'Croissant', 7.00, 'Comida', 1, '2026-11-19 19:18:51', '2026-11-19 19:18:51'),
(11, 'Porción de Torta', 9.00, 'Comida', 1, '2026-11-19 19:18:51', '2026-11-19 19:18:51'),
(12, 'Sándwich Club', 15.00, 'Comida', 1, '2026-11-19 19:18:51', '2026-11-19 19:18:51');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `recetas`
--

CREATE TABLE `recetas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `producto_id` bigint(20) UNSIGNED NOT NULL,
  `insumo_id` bigint(20) UNSIGNED NOT NULL,
  `cantidad_requerida` decimal(8,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `recetas`
--

INSERT INTO `recetas` (`id`, `producto_id`, `insumo_id`, `cantidad_requerida`, `created_at`, `updated_at`) VALUES
(1, 1, 4, 0.02, '2026-11-19 19:18:51', '2026-11-19 19:18:51'),
(2, 2, 4, 0.02, '2026-11-19 19:18:51', '2026-11-19 19:18:51'),
(3, 2, 1, 0.20, '2026-11-19 19:18:51', '2026-11-19 19:18:51'),
(4, 3, 4, 0.02, '2026-11-19 19:18:51', '2026-11-19 19:18:51'),
(5, 3, 1, 0.15, '2026-11-19 19:18:51', '2026-11-19 19:18:51'),
(6, 4, 4, 0.02, '2026-11-19 19:18:51', '2026-11-19 19:18:51'),
(7, 4, 1, 0.18, '2026-11-19 19:18:51', '2026-11-19 19:18:51'),
(8, 4, 6, 0.02, '2026-11-19 19:18:51', '2026-11-19 19:18:51'),
(9, 5, 5, 0.01, '2026-11-19 19:18:51', '2026-11-19 19:18:51'),
(10, 5, 1, 0.20, '2026-11-19 19:18:51', '2026-11-19 19:18:51'),
(11, 6, 2, 0.10, '2026-11-19 19:18:51', '2026-11-19 19:18:51'),
(12, 6, 1, 0.15, '2026-11-19 19:18:51', '2026-11-19 19:18:51'),
(13, 6, 8, 0.02, '2026-11-19 19:18:51', '2026-11-19 19:18:51'),
(14, 6, 10, 1.00, '2026-11-19 19:18:51', '2026-11-19 19:18:51'),
(15, 6, 11, 1.00, '2026-11-19 19:18:51', '2026-11-19 19:18:51'),
(16, 6, 12, 1.00, '2026-11-19 19:18:51', '2026-11-19 19:18:51'),
(17, 7, 3, 0.10, '2026-11-19 19:18:51', '2026-11-19 19:18:51'),
(18, 7, 1, 0.15, '2026-11-19 19:18:51', '2026-11-19 19:18:51'),
(19, 7, 8, 0.02, '2026-11-19 19:18:51', '2026-11-19 19:18:51'),
(20, 7, 10, 1.00, '2026-11-19 19:18:51', '2026-11-19 19:18:51'),
(21, 7, 11, 1.00, '2026-11-19 19:18:51', '2026-11-19 19:18:51'),
(22, 7, 12, 1.00, '2026-11-19 19:18:51', '2026-11-19 19:18:51'),
(23, 8, 4, 0.02, '2026-11-19 19:18:51', '2026-11-19 19:18:51'),
(24, 8, 1, 0.15, '2026-11-19 19:18:51', '2026-11-19 19:18:51'),
(25, 8, 10, 1.00, '2026-11-19 19:18:51', '2026-11-19 19:18:51'),
(26, 8, 11, 1.00, '2026-11-19 19:18:51', '2026-11-19 19:18:51'),
(27, 8, 12, 1.00, '2026-11-19 19:18:51', '2026-11-19 19:18:51'),
(28, 9, 7, 0.05, '2026-11-19 19:18:51', '2026-11-19 19:18:51'),
(29, 9, 1, 0.10, '2026-11-19 19:18:51', '2026-11-19 19:18:51'),
(30, 9, 8, 0.02, '2026-11-19 19:18:51', '2026-11-19 19:18:51'),
(31, 9, 10, 1.00, '2026-11-19 19:18:51', '2026-11-19 19:18:51'),
(32, 9, 11, 1.00, '2026-11-19 19:18:51', '2026-11-19 19:18:51'),
(33, 9, 12, 1.00, '2026-11-19 19:18:51', '2026-11-19 19:18:51');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `reservas`
--

CREATE TABLE `reservas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nombre_cliente` varchar(255) NOT NULL,
  `telefono` varchar(255) NOT NULL,
  `fecha_hora` datetime NOT NULL,
  `cantidad_personas` int(11) NOT NULL,
  `mesa_id` bigint(20) UNSIGNED DEFAULT NULL,
  `adelanto` decimal(8,2) NOT NULL DEFAULT 0.00,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `reservas`
--

INSERT INTO `reservas` (`id`, `nombre_cliente`, `telefono`, `fecha_hora`, `cantidad_personas`, `mesa_id`, `adelanto`, `created_at`, `updated_at`) VALUES
(1, 'maria', '924413412', '2026-11-19 11:22:00', 2, 12, 15.00, '2026-11-20 21:22:31', '2026-11-20 21:22:31'),
(2, 'willy', '924124442', '2026-11-28 16:25:00', 5, 1, 10.00, '2026-11-27 22:20:53', '2026-11-27 22:20:53');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('CXejiNK5dNp2pMyxtwRwNjHqRRtVzQDFhWs03reR', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiRzA1Mk82Mnk2d28wdU9ERGJVQWdHalJMa1lkRXdKbTlXVHUwU012NyI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fX0=', 1796312331),
('hYgG8iG0woep4GCBxEoUEwU3tMWwmiROwbMe7Mma', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiYjBRdWM2N09Gd3JOS0tEcnNwbDNXd1BYQXpSdU5Pd1BRcm1ib2d2biI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fX0=', 1795802480);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Administrador Wayra', 'admin@wayracafe.com', NULL, '$2y$12$DIXrcxqWWd3JPlbEefJtueaT9ZFH/uB81ftLBhU2B/agGgQbPMZ0i', 'Tdcj5xQu99xto4NyuwVTyHVQOF8G3Uc2oUz8tFyh61R1bpScYCVJZzjn02Fq', '2026-11-06 19:59:09', '2026-11-19 19:18:50'),
(2, 'Evi', 'barista1@ayracafe.com', NULL, '$2y$12$P8/uRBo2zFbOo9a1x4ZhUOomq0LunBF.j90zg31mOVAN8DS5cK/Vu', NULL, '2026-11-06 19:59:10', '2026-11-26 22:25:31'),
(4, 'rous123', 'rous26@gmail.com', NULL, '$2y$12$kMZ7NpwJ6H2bba74xG3/9eHZsjzw0Yy7UkH4Bo0lYWUGTdrrwa8rS', NULL, '2026-12-03 20:35:37', '2026-12-03 20:35:37');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `asistencias`
--
ALTER TABLE `asistencias`
  ADD PRIMARY KEY (`id`),
  ADD KEY `asistencias_user_id_foreign` (`user_id`);

--
-- Indices de la tabla `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indices de la tabla `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indices de la tabla `caja_chica`
--
ALTER TABLE `caja_chica`
  ADD PRIMARY KEY (`id`),
  ADD KEY `caja_chica_user_id_foreign` (`user_id`);

--
-- Indices de la tabla `categorias`
--
ALTER TABLE `categorias`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `checklists`
--
ALTER TABLE `checklists`
  ADD PRIMARY KEY (`id`),
  ADD KEY `checklists_user_id_foreign` (`user_id`);

--
-- Indices de la tabla `detalle_pedidos`
--
ALTER TABLE `detalle_pedidos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `detalle_pedidos_pedido_id_foreign` (`pedido_id`),
  ADD KEY `detalle_pedidos_producto_id_foreign` (`producto_id`);

--
-- Indices de la tabla `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indices de la tabla `insumos`
--
ALTER TABLE `insumos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `insumos_categoria_id_foreign` (`categoria_id`);

--
-- Indices de la tabla `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indices de la tabla `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `mermas`
--
ALTER TABLE `mermas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `mermas_insumo_id_foreign` (`insumo_id`),
  ADD KEY `mermas_user_id_foreign` (`user_id`);

--
-- Indices de la tabla `mesas`
--
ALTER TABLE `mesas`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indices de la tabla `pedidos`
--
ALTER TABLE `pedidos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pedidos_mesa_id_foreign` (`mesa_id`),
  ADD KEY `pedidos_user_id_foreign` (`user_id`);

--
-- Indices de la tabla `productos`
--
ALTER TABLE `productos`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `recetas`
--
ALTER TABLE `recetas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `recetas_producto_id_foreign` (`producto_id`),
  ADD KEY `recetas_insumo_id_foreign` (`insumo_id`);

--
-- Indices de la tabla `reservas`
--
ALTER TABLE `reservas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `reservas_mesa_id_foreign` (`mesa_id`);

--
-- Indices de la tabla `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indices de la tabla `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `asistencias`
--
ALTER TABLE `asistencias`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de la tabla `caja_chica`
--
ALTER TABLE `caja_chica`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT de la tabla `categorias`
--
ALTER TABLE `categorias`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `checklists`
--
ALTER TABLE `checklists`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `detalle_pedidos`
--
ALTER TABLE `detalle_pedidos`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT de la tabla `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `insumos`
--
ALTER TABLE `insumos`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT de la tabla `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `mermas`
--
ALTER TABLE `mermas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `mesas`
--
ALTER TABLE `mesas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT de la tabla `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT de la tabla `pedidos`
--
ALTER TABLE `pedidos`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT de la tabla `productos`
--
ALTER TABLE `productos`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT de la tabla `recetas`
--
ALTER TABLE `recetas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT de la tabla `reservas`
--
ALTER TABLE `reservas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `asistencias`
--
ALTER TABLE `asistencias`
  ADD CONSTRAINT `asistencias_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Filtros para la tabla `caja_chica`
--
ALTER TABLE `caja_chica`
  ADD CONSTRAINT `caja_chica_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Filtros para la tabla `checklists`
--
ALTER TABLE `checklists`
  ADD CONSTRAINT `checklists_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Filtros para la tabla `detalle_pedidos`
--
ALTER TABLE `detalle_pedidos`
  ADD CONSTRAINT `detalle_pedidos_pedido_id_foreign` FOREIGN KEY (`pedido_id`) REFERENCES `pedidos` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `detalle_pedidos_producto_id_foreign` FOREIGN KEY (`producto_id`) REFERENCES `productos` (`id`);

--
-- Filtros para la tabla `insumos`
--
ALTER TABLE `insumos`
  ADD CONSTRAINT `insumos_categoria_id_foreign` FOREIGN KEY (`categoria_id`) REFERENCES `categorias` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `mermas`
--
ALTER TABLE `mermas`
  ADD CONSTRAINT `mermas_insumo_id_foreign` FOREIGN KEY (`insumo_id`) REFERENCES `insumos` (`id`),
  ADD CONSTRAINT `mermas_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Filtros para la tabla `pedidos`
--
ALTER TABLE `pedidos`
  ADD CONSTRAINT `pedidos_mesa_id_foreign` FOREIGN KEY (`mesa_id`) REFERENCES `mesas` (`id`),
  ADD CONSTRAINT `pedidos_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Filtros para la tabla `recetas`
--
ALTER TABLE `recetas`
  ADD CONSTRAINT `recetas_insumo_id_foreign` FOREIGN KEY (`insumo_id`) REFERENCES `insumos` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `recetas_producto_id_foreign` FOREIGN KEY (`producto_id`) REFERENCES `productos` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `reservas`
--
ALTER TABLE `reservas`
  ADD CONSTRAINT `reservas_mesa_id_foreign` FOREIGN KEY (`mesa_id`) REFERENCES `mesas` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
