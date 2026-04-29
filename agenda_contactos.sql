-- =============================================
--  AGENDA DE CONTACTOS — Script SQL
--  Ejecutar en MySQL/MariaDB antes de usar
-- =============================================

-- Crear base de datos
CREATE DATABASE IF NOT EXISTS agenda_contactos
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE agenda_contactos;

-- Crear tabla de contactos
CREATE TABLE IF NOT EXISTS contactos (
    id          INT UNSIGNED    NOT NULL AUTO_INCREMENT,
    nombre      VARCHAR(100)    NOT NULL,
    apellido    VARCHAR(100)    NOT NULL,
    telefono    VARCHAR(20)     NOT NULL,
    foto        VARCHAR(255)    NOT NULL,          -- obligatorio
    email       VARCHAR(150)    DEFAULT NULL,      -- opcional
    direccion   VARCHAR(250)    DEFAULT NULL,      -- opcional
    notas       TEXT            DEFAULT NULL,      -- opcional
    created_at  TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at  TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Datos de ejemplo (opcional — puedes eliminar estas líneas)
INSERT INTO contactos (nombre, apellido, telefono, foto, email, direccion, notas) VALUES
('Juan',   'García',   '9611234567', 'placeholder.jpg', 'juan@correo.com',   'Av. Principal 123',  'Amigo de la universidad'),
('María',  'López',    '9629876543', 'placeholder.jpg', 'maria@correo.com',  'Calle Flores 45',    NULL),
('Carlos', 'Martínez', '9615551234', 'placeholder.jpg', NULL,                NULL,                 'Compañero de trabajo');
