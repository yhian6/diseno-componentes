CREATE DATABASE IF NOT EXISTS disenocomponentes
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_general_ci;

USE disenocomponentes;

CREATE TABLE IF NOT EXISTS usuarios (
    id_usuario INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    nombre_completo VARCHAR(120) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    rol VARCHAR(50) NOT NULL,
    estado VARCHAR(20) NOT NULL DEFAULT 'Activo'
);

INSERT INTO usuarios (username, nombre_completo, email, password, rol, estado)
SELECT
    'admin',
    'Administrador del sistema',
    'admin@local.test',
    '$2y$10$9YTvrGqxsl.wO07xCMwH6uSlt8Erg80/8lTG7OyNYNXO3KYNiLkn6',
    'Administrador',
    'Activo'
WHERE NOT EXISTS (
    SELECT 1 FROM usuarios WHERE username = 'admin'
);
