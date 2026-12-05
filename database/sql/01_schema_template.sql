-- =============================================================================
-- Plantilla SQL DDL Pura - Sistema de Gestion y Reservas para Barberia
-- Motor: MySQL 8.0 (InnoDB) | Cotejamiento: utf8mb4_unicode_ci
-- Uso: Auto-carga en Docker (/docker-entrypoint-initdb.d/) o importacion en phpMyAdmin
-- Nota: Contiene exclusivamente DDL sin datos semilla (ejecutar php artisan db:seed)
-- =============================================================================

CREATE DATABASE IF NOT EXISTS `barberia_db`
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE `barberia_db`;

-- =============================================================================
-- SECCION 1: TABLAS DE DOMINIO DEL SISTEMA DE BARBERIA
-- =============================================================================

-- 1. Catalogo de servicios (solo precios referenciales, sin cobros online)
CREATE TABLE IF NOT EXISTS `servicios` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `nombre` VARCHAR(120) NOT NULL,
    `descripcion` TEXT NULL,
    `duracion_minutos` SMALLINT UNSIGNED NOT NULL,
    `precio_referencial` DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
    `activo` TINYINT(1) NOT NULL DEFAULT 1,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    INDEX `idx_servicios_activo` (`activo`),
    INDEX `idx_servicios_nombre` (`nombre`),
    CONSTRAINT `chk_servicios_duracion` CHECK (`duracion_minutos` > 0),
    CONSTRAINT `chk_servicios_precio` CHECK (`precio_referencial` >= 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Usuarios del sistema (administradores, barberos y clientes registrados)
-- Nota: Las llaves foraneas a barberos y servicios se agregan despues de crear barberos
CREATE TABLE IF NOT EXISTS `users` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(255) NOT NULL,
    `email` VARCHAR(255) NOT NULL,
    `telefono` VARCHAR(30) NULL,
    `rol` ENUM('admin', 'barbero', 'cliente') NOT NULL DEFAULT 'cliente',
    `barbero_favorito_id` BIGINT UNSIGNED NULL,
    `servicio_favorito_id` BIGINT UNSIGNED NULL,
    `email_verified_at` TIMESTAMP NULL DEFAULT NULL,
    `password` VARCHAR(255) NOT NULL,
    `remember_token` VARCHAR(100) NULL DEFAULT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_users_email` (`email`),
    INDEX `idx_users_telefono` (`telefono`),
    INDEX `idx_users_rol` (`rol`),
    INDEX `idx_users_barbero_favorito` (`barbero_favorito_id`),
    INDEX `idx_users_servicio_favorito` (`servicio_favorito_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Perfiles operativos de barberos
CREATE TABLE IF NOT EXISTS `barberos` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id` BIGINT UNSIGNED NULL,
    `nombre_artistico` VARCHAR(120) NOT NULL,
    `especialidad` VARCHAR(150) NULL,
    `telefono_whatsapp` VARCHAR(30) NOT NULL,
    `activo` TINYINT(1) NOT NULL DEFAULT 1,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_barberos_user_id` (`user_id`),
    INDEX `idx_barberos_activo` (`activo`),
    CONSTRAINT `fk_barberos_user`
        FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Resolucion de referencia circular users <-> barberos y preferencia de servicio
ALTER TABLE `users`
    ADD CONSTRAINT `fk_users_barbero_favorito`
        FOREIGN KEY (`barbero_favorito_id`) REFERENCES `barberos` (`id`)
        ON DELETE SET NULL ON UPDATE CASCADE,
    ADD CONSTRAINT `fk_users_servicio_favorito`
        FOREIGN KEY (`servicio_favorito_id`) REFERENCES `servicios` (`id`)
        ON DELETE SET NULL ON UPDATE CASCADE;

-- 4. Horarios semanales por barbero (0 = domingo a 6 = sabado)
CREATE TABLE IF NOT EXISTS `horarios_barberos` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `barbero_id` BIGINT UNSIGNED NOT NULL,
    `dia_semana` TINYINT UNSIGNED NOT NULL,
    `hora_inicio` TIME NOT NULL,
    `hora_fin` TIME NOT NULL,
    `activo` TINYINT(1) NOT NULL DEFAULT 1,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_horarios_barbero_dia` (`barbero_id`, `dia_semana`),
    INDEX `idx_horarios_activo` (`activo`),
    CONSTRAINT `fk_horarios_barbero`
        FOREIGN KEY (`barbero_id`) REFERENCES `barberos` (`id`)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `chk_horarios_dia_semana` CHECK (`dia_semana` BETWEEN 0 AND 6),
    CONSTRAINT `chk_horarios_rango` CHECK (`hora_fin` > `hora_inicio`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5. Bloqueos puntuales de agenda (almuerzos, permisos, vacaciones, feriados)
CREATE TABLE IF NOT EXISTS `bloqueos_horarios` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `barbero_id` BIGINT UNSIGNED NOT NULL,
    `fecha_inicio` DATETIME NOT NULL,
    `fecha_fin` DATETIME NOT NULL,
    `motivo` VARCHAR(255) NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    INDEX `idx_bloqueos_barbero_rango` (`barbero_id`, `fecha_inicio`, `fecha_fin`),
    CONSTRAINT `fk_bloqueos_barbero`
        FOREIGN KEY (`barbero_id`) REFERENCES `barberos` (`id`)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `chk_bloqueos_rango` CHECK (`fecha_fin` > `fecha_inicio`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 6. Reservas de citas (soporta clientes registrados e invitados sin cuenta)
CREATE TABLE IF NOT EXISTS `citas` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `codigo_reserva` VARCHAR(24) NOT NULL,
    `cliente_id` BIGINT UNSIGNED NULL,
    `barbero_id` BIGINT UNSIGNED NOT NULL,
    `cliente_nombre` VARCHAR(150) NOT NULL,
    `cliente_telefono` VARCHAR(30) NOT NULL,
    `fecha` DATE NOT NULL,
    `hora_inicio` TIME NOT NULL,
    `hora_fin` TIME NOT NULL,
    `duracion_total_minutos` SMALLINT UNSIGNED NOT NULL,
    `total_referencial` DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
    `estado` ENUM(
        'pendiente_confirmacion',
        'confirmada',
        'completada',
        'cancelada',
        'no_asistio'
    ) NOT NULL DEFAULT 'pendiente_confirmacion',
    `es_reserva_invitado` TINYINT(1) NOT NULL DEFAULT 1,
    `notas` TEXT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_citas_codigo_reserva` (`codigo_reserva`),
    INDEX `idx_citas_cliente_telefono` (`cliente_telefono`),
    INDEX `idx_citas_barbero_fecha_estado` (`barbero_id`, `fecha`, `estado`),
    INDEX `idx_citas_fecha_hora` (`fecha`, `hora_inicio`, `hora_fin`),
    INDEX `idx_citas_cliente_id` (`cliente_id`),
    CONSTRAINT `fk_citas_cliente`
        FOREIGN KEY (`cliente_id`) REFERENCES `users` (`id`)
        ON DELETE SET NULL ON UPDATE CASCADE,
    CONSTRAINT `fk_citas_barbero`
        FOREIGN KEY (`barbero_id`) REFERENCES `barberos` (`id`)
        ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT `chk_citas_rango_hora` CHECK (`hora_fin` > `hora_inicio`),
    CONSTRAINT `chk_citas_duracion` CHECK (`duracion_total_minutos` > 0),
    CONSTRAINT `chk_citas_total` CHECK (`total_referencial` >= 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 7. Detalle pivote de servicios por cita (congela duracion y precio referencial del momento)
CREATE TABLE IF NOT EXISTS `cita_servicio` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `cita_id` BIGINT UNSIGNED NOT NULL,
    `servicio_id` BIGINT UNSIGNED NOT NULL,
    `precio_referencial_momento` DECIMAL(10, 2) NOT NULL,
    `duracion_minutos_momento` SMALLINT UNSIGNED NOT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_cita_servicio_par` (`cita_id`, `servicio_id`),
    INDEX `idx_cita_servicio_servicio` (`servicio_id`),
    CONSTRAINT `fk_cita_servicio_cita`
        FOREIGN KEY (`cita_id`) REFERENCES `citas` (`id`)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_cita_servicio_servicio`
        FOREIGN KEY (`servicio_id`) REFERENCES `servicios` (`id`)
        ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT `chk_cita_servicio_duracion` CHECK (`duracion_minutos_momento` > 0),
    CONSTRAINT `chk_cita_servicio_precio` CHECK (`precio_referencial_momento` >= 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================================================
-- SECCION 2: TABLAS OPERATIVAS ESTANDAR DE LARAVEL
-- =============================================================================

CREATE TABLE IF NOT EXISTS `migrations` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `migration` VARCHAR(255) NOT NULL,
    `batch` INT NOT NULL,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `password_reset_tokens` (
    `email` VARCHAR(255) NOT NULL,
    `token` VARCHAR(255) NOT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `sessions` (
    `id` VARCHAR(255) NOT NULL,
    `user_id` BIGINT UNSIGNED NULL,
    `ip_address` VARCHAR(45) NULL,
    `user_agent` TEXT NULL,
    `payload` LONGTEXT NOT NULL,
    `last_activity` INT NOT NULL,
    PRIMARY KEY (`id`),
    INDEX `idx_sessions_user_id` (`user_id`),
    INDEX `idx_sessions_last_activity` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `cache` (
    `key` VARCHAR(255) NOT NULL,
    `value` MEDIUMTEXT NOT NULL,
    `expiration` BIGINT NOT NULL,
    PRIMARY KEY (`key`),
    INDEX `idx_cache_expiration` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `cache_locks` (
    `key` VARCHAR(255) NOT NULL,
    `owner` VARCHAR(255) NOT NULL,
    `expiration` BIGINT NOT NULL,
    PRIMARY KEY (`key`),
    INDEX `idx_cache_locks_expiration` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `jobs` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `queue` VARCHAR(255) NOT NULL,
    `payload` LONGTEXT NOT NULL,
    `attempts` SMALLINT UNSIGNED NOT NULL,
    `reserved_at` INT UNSIGNED NULL,
    `available_at` INT UNSIGNED NOT NULL,
    `created_at` INT UNSIGNED NOT NULL,
    PRIMARY KEY (`id`),
    INDEX `idx_jobs_queue` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `job_batches` (
    `id` VARCHAR(255) NOT NULL,
    `name` VARCHAR(255) NOT NULL,
    `total_jobs` INT NOT NULL,
    `pending_jobs` INT NOT NULL,
    `failed_jobs` INT NOT NULL,
    `failed_job_ids` LONGTEXT NOT NULL,
    `options` MEDIUMTEXT NULL,
    `cancelled_at` INT NULL,
    `created_at` INT NOT NULL,
    `finished_at` INT NULL,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `failed_jobs` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `uuid` VARCHAR(255) NOT NULL,
    `connection` VARCHAR(255) NOT NULL,
    `queue` VARCHAR(255) NOT NULL,
    `payload` LONGTEXT NOT NULL,
    `exception` LONGTEXT NOT NULL,
    `failed_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_failed_jobs_uuid` (`uuid`),
    INDEX `idx_failed_jobs_connection_queue_failed_at` (`connection`, `queue`, `failed_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
