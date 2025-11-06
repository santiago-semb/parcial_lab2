-- Tabla para categorías de las tareas
CREATE TABLE `categories` (
    `id` BIGINT NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(100) NOT NULL,
    `description` VARCHAR(255) NULL,
    `total_todos` INT DEFAULT 0,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insertar datos de ejemplo
INSERT INTO categories (name, description) VALUES
('Backend', 'Tareas relacionadas con lógica y base de datos'),
('Frontend', 'Diseño y desarrollo del lado del cliente'),
('Documentación', 'Guías, comentarios o manuales'),
('Bugs', 'Errores detectados en el sistema'),
('Optimización', 'Mejoras de rendimiento o limpieza de código'),
('Investigación', 'Pruebas de nuevas herramientas o frameworks'),
('Planificación', 'Organización de tareas y metas');