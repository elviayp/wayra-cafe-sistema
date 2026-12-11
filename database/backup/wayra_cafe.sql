-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 11-12-2026 a las 20:03:55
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
(1, 1, '2026-12-11 18:18:20', '2026-12-11 18:22:38', '2026-12-11 23:18:20', '2026-12-11 23:22:38');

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
('laravel-cache-5c785c036466adea360111aa28563bfd556b5fba', 'i:1;', 1797013159),
('laravel-cache-5c785c036466adea360111aa28563bfd556b5fba:timer', 'i:1797013159;', 1797013159);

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
(1, 1, 100.00, 'tarde', '2026-12-11 23:18:33', '2026-12-11 23:22:38', '2026-12-11 18:18:33', '2026-12-11 18:22:38', 100.00, 100.00, 'cerrado');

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
(1, 'Perecederos / Frescos', '2026-12-11 23:17:30', '2026-12-11 23:17:30'),
(2, 'Insumos Secos', '2026-12-11 23:17:30', '2026-12-11 23:17:30'),
(3, 'Desechables', '2026-12-11 23:17:30', '2026-12-11 23:17:30'),
(4, 'Limpieza', '2026-12-11 23:17:30', '2026-12-11 23:17:30');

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
(1, 1, 'Leche Entera', 30.00, 10.00, 'litros', '2026-12-11 23:17:30', '2026-12-11 23:17:30'),
(2, 1, 'Fresas', 8.00, 3.00, 'kg', '2026-12-11 23:17:30', '2026-12-11 23:17:30'),
(3, 1, 'Maracuyá', 5.00, 2.00, 'kg', '2026-12-11 23:17:30', '2026-12-11 23:17:30'),
(4, 2, 'Café en Grano', 15.00, 5.00, 'kg', '2026-12-11 23:17:30', '2026-12-11 23:17:30'),
(5, 2, 'Matcha en Polvo', 2.00, 1.00, 'kg', '2026-12-11 23:17:30', '2026-12-11 23:17:30'),
(6, 2, 'Chocolate en Polvo', 4.00, 2.00, 'kg', '2026-12-11 23:17:30', '2026-12-11 23:17:30'),
(7, 2, 'Tapioca / Bobas', 6.00, 2.00, 'kg', '2026-12-11 23:17:30', '2026-12-11 23:17:30'),
(8, 2, 'Azúcar', 20.00, 5.00, 'kg', '2026-12-11 23:17:30', '2026-12-11 23:17:30'),
(9, 3, 'Vasos 12oz', 500.00, 100.00, 'unidades', '2026-12-11 23:17:30', '2026-12-11 23:17:30'),
(10, 3, 'Vasos 16oz', 300.00, 100.00, 'unidades', '2026-12-11 23:17:30', '2026-12-11 23:17:30'),
(11, 3, 'Tapas', 700.00, 200.00, 'unidades', '2026-12-11 23:17:30', '2026-12-11 23:17:30'),
(12, 3, 'Sorbetes', 800.00, 200.00, 'unidades', '2026-12-11 23:17:30', '2026-12-11 23:17:30'),
(13, 4, 'Descalcificador', 3.00, 1.00, 'litros', '2026-12-11 23:17:30', '2026-12-11 23:17:30'),
(14, 4, 'Limpiador de Pisos', 5.00, 2.00, 'litros', '2026-12-11 23:17:30', '2026-12-11 23:17:30');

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
(1, 'Mesa 1', 1, 'libre', '2026-12-11 23:17:30', '2026-12-11 23:17:30'),
(2, 'Mesa 2', 1, 'libre', '2026-12-11 23:17:30', '2026-12-11 23:17:30'),
(3, 'Mesa 3', 1, 'libre', '2026-12-11 23:17:30', '2026-12-11 23:17:30'),
(4, 'Mesa 4', 1, 'libre', '2026-12-11 23:17:30', '2026-12-11 23:17:30'),
(5, 'Mesa 5', 1, 'libre', '2026-12-11 23:17:30', '2026-12-11 23:17:30'),
(6, 'Mesa 6', 1, 'libre', '2026-12-11 23:17:30', '2026-12-11 23:17:30'),
(7, 'Mesa 7', 1, 'libre', '2026-12-11 23:17:30', '2026-12-11 23:17:30'),
(8, 'Mesa 8', 1, 'libre', '2026-12-11 23:17:30', '2026-12-11 23:17:30'),
(9, 'Mesa 9', 2, 'libre', '2026-12-11 23:17:30', '2026-12-11 23:17:30'),
(10, 'Mesa 10', 2, 'libre', '2026-12-11 23:17:30', '2026-12-11 23:17:30'),
(11, 'Mesa 11', 2, 'libre', '2026-12-11 23:17:30', '2026-12-11 23:17:30'),
(12, 'Mesa 12', 2, 'libre', '2026-12-11 23:17:30', '2026-12-11 23:17:30'),
(13, 'Mesa 13', 2, 'libre', '2026-12-11 23:17:30', '2026-12-11 23:17:30'),
(14, 'Mesa 14', 2, 'libre', '2026-12-11 23:17:30', '2026-12-11 23:17:30'),
(15, 'Mesa 15', 2, 'libre', '2026-12-11 23:17:30', '2026-12-11 23:17:30'),
(16, 'Mesa 16', 2, 'libre', '2026-12-11 23:17:30', '2026-12-11 23:17:30'),
(17, 'Mesa 17', 2, 'libre', '2026-12-11 23:17:30', '2026-12-11 23:17:30'),
(18, 'Mesa 18', 2, 'libre', '2026-12-11 23:17:30', '2026-12-11 23:17:30');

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
(4, '2026_11_06_150200_create_categorias_table', 1),
(5, '2026_11_06_150214_create_insumos_table', 1),
(6, '2026_11_06_150227_create_productos_table', 1),
(7, '2026_11_06_150244_create_recetas_table', 1),
(8, '2026_11_06_150254_create_mesas_table', 1),
(9, '2026_11_06_150306_create_pedidos_table', 1),
(10, '2026_11_06_150317_create_detalle_pedidos_table', 1),
(11, '2026_11_06_150330_create_reservas_table', 1),
(12, '2026_11_06_150340_create_mermas_table', 1),
(13, '2026_11_06_150349_create_checklists_table', 1),
(14, '2026_11_06_150357_create_caja_chica_table', 1),
(15, '2026_11_20_165258_create_asistencias_table', 1),
(16, '2026_11_20_170626_add_estado_turno_to_caja_chica_table', 1);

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
(1, 'Espresso', 6.00, 'Bebida Caliente', 1, '2026-12-11 23:17:30', '2026-12-11 23:17:30'),
(2, 'Latte', 10.00, 'Bebida Caliente', 1, '2026-12-11 23:17:30', '2026-12-11 23:17:30'),
(3, 'Capuchino', 10.00, 'Bebida Caliente', 1, '2026-12-11 23:17:30', '2026-12-11 23:17:30'),
(4, 'Mocaccino', 12.00, 'Bebida Caliente', 1, '2026-12-11 23:17:30', '2026-12-11 23:17:30'),
(5, 'Matcha Latte', 13.00, 'Bebida Caliente', 1, '2026-12-11 23:17:30', '2026-12-11 23:17:30'),
(6, 'Frappé de Fresa', 14.00, 'Bebida Fría', 1, '2026-12-11 23:17:30', '2026-12-11 23:17:30'),
(7, 'Frappé de Maracuyá', 14.00, 'Bebida Fría', 1, '2026-12-11 23:17:30', '2026-12-11 23:17:30'),
(8, 'Iced Latte', 12.00, 'Bebida Fría', 1, '2026-12-11 23:17:30', '2026-12-11 23:17:30'),
(9, 'Bubble Tea', 15.00, 'Bebida Fría', 1, '2026-12-11 23:17:30', '2026-12-11 23:17:30'),
(10, 'Croissant', 7.00, 'Comida', 1, '2026-12-11 23:17:30', '2026-12-11 23:17:30'),
(11, 'Porción de Torta', 9.00, 'Comida', 1, '2026-12-11 23:17:30', '2026-12-11 23:17:30'),
(12, 'Sándwich Club', 15.00, 'Comida', 1, '2026-12-11 23:17:30', '2026-12-11 23:17:30');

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
(1, 1, 4, 0.02, '2026-12-11 23:17:30', '2026-12-11 23:17:30'),
(2, 2, 4, 0.02, '2026-12-11 23:17:30', '2026-12-11 23:17:30'),
(3, 2, 1, 0.20, '2026-12-11 23:17:30', '2026-12-11 23:17:30'),
(4, 3, 4, 0.02, '2026-12-11 23:17:30', '2026-12-11 23:17:30'),
(5, 3, 1, 0.15, '2026-12-11 23:17:30', '2026-12-11 23:17:30'),
(6, 4, 4, 0.02, '2026-12-11 23:17:30', '2026-12-11 23:17:30'),
(7, 4, 1, 0.18, '2026-12-11 23:17:30', '2026-12-11 23:17:30'),
(8, 4, 6, 0.02, '2026-12-11 23:17:30', '2026-12-11 23:17:30'),
(9, 5, 5, 0.01, '2026-12-11 23:17:30', '2026-12-11 23:17:30'),
(10, 5, 1, 0.20, '2026-12-11 23:17:30', '2026-12-11 23:17:30'),
(11, 6, 2, 0.10, '2026-12-11 23:17:30', '2026-12-11 23:17:30'),
(12, 6, 1, 0.15, '2026-12-11 23:17:30', '2026-12-11 23:17:30'),
(13, 6, 8, 0.02, '2026-12-11 23:17:30', '2026-12-11 23:17:30'),
(14, 6, 10, 1.00, '2026-12-11 23:17:30', '2026-12-11 23:17:30'),
(15, 6, 11, 1.00, '2026-12-11 23:17:30', '2026-12-11 23:17:30'),
(16, 6, 12, 1.00, '2026-12-11 23:17:30', '2026-12-11 23:17:30'),
(17, 7, 3, 0.10, '2026-12-11 23:17:30', '2026-12-11 23:17:30'),
(18, 7, 1, 0.15, '2026-12-11 23:17:30', '2026-12-11 23:17:30'),
(19, 7, 8, 0.02, '2026-12-11 23:17:30', '2026-12-11 23:17:30'),
(20, 7, 10, 1.00, '2026-12-11 23:17:30', '2026-12-11 23:17:30'),
(21, 7, 11, 1.00, '2026-12-11 23:17:30', '2026-12-11 23:17:30'),
(22, 7, 12, 1.00, '2026-12-11 23:17:30', '2026-12-11 23:17:30'),
(23, 8, 4, 0.02, '2026-12-11 23:17:30', '2026-12-11 23:17:30'),
(24, 8, 1, 0.15, '2026-12-11 23:17:30', '2026-12-11 23:17:30'),
(25, 8, 10, 1.00, '2026-12-11 23:17:30', '2026-12-11 23:17:30'),
(26, 8, 11, 1.00, '2026-12-11 23:17:30', '2026-12-11 23:17:30'),
(27, 8, 12, 1.00, '2026-12-11 23:17:30', '2026-12-11 23:17:30'),
(28, 9, 7, 0.05, '2026-12-11 23:17:30', '2026-12-11 23:17:30'),
(29, 9, 1, 0.10, '2026-12-11 23:17:30', '2026-12-11 23:17:30'),
(30, 9, 8, 0.02, '2026-12-11 23:17:30', '2026-12-11 23:17:30'),
(31, 9, 10, 1.00, '2026-12-11 23:17:30', '2026-12-11 23:17:30'),
(32, 9, 11, 1.00, '2026-12-11 23:17:30', '2026-12-11 23:17:30'),
(33, 9, 12, 1.00, '2026-12-11 23:17:30', '2026-12-11 23:17:30');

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
('2GX1v2j27MkUWF489AkGVtWXCnZvfm9oik2sip6R', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', 'YTo2OntzOjY6Il90b2tlbiI7czo0MDoiQkJWSWhBWkJ4VHhNUFpnczVKeFB0Z294WjNNTW80Zk9JVDdkSkFBNiI7czozOiJ1cmwiO2E6MDp7fXM6OToiX3ByZXZpb3VzIjthOjI6e3M6MzoidXJsIjtzOjMxOiJodHRwOi8vMTI3LjAuMC4xOjgwMDAvZGFzaGJvYXJkIjtzOjU6InJvdXRlIjtzOjk6ImRhc2hib2FyZCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjE7czoxNzoicGFzc3dvcmRfaGFzaF93ZWIiO3M6NjQ6Ijk5M2RjZjAzOGE4YzAwZDY0OTYxOGVmYzc1Mzk0MmNiZDllNDRhNjYxMmIwMzVkOTdkNTI4N2VmNjZlYWNiMTEiO30=', 1797013370);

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
(1, 'Administrador Wayra', 'admin@wayracafe.com', NULL, '$2y$12$PPX/EZBqRybszd/JHh68QezleEtS2nELT10Qz4vfzJVACtayuPf4O', NULL, '2026-12-11 23:17:30', '2026-12-11 23:17:30'),
(2, 'Barista de Turno', 'barista@wayracafe.com', NULL, '$2y$12$qlK48bSvtx.PiK5KtzqiBOYV7kUR5tpFBOU17iQ3GykBU/OJlzhDK', NULL, '2026-12-11 23:17:30', '2026-12-11 23:17:30');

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
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `caja_chica`
--
ALTER TABLE `caja_chica`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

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
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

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
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `mesas`
--
ALTER TABLE `mesas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT de la tabla `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT de la tabla `pedidos`
--
ALTER TABLE `pedidos`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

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
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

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
