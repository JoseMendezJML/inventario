CREATE DATABASE IF NOT EXISTS inventario_test
    DEFAULT CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE inventario_test;

CREATE TABLE IF NOT EXISTS productos (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nombre VARCHAR(60) NOT NULL,
    cantidad INT NOT NULL,
    color VARCHAR(20) NULL,
    fecharegistro TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET @columna_color_existe = (
    SELECT COUNT(*)
    FROM information_schema.columns
    WHERE table_schema = DATABASE()
      AND table_name = 'productos'
      AND column_name = 'color'
);

SET @agregar_columna_color = IF(
    @columna_color_existe = 0,
    'ALTER TABLE productos ADD COLUMN color VARCHAR(20) NULL',
    'SELECT 1'
);

PREPARE sentencia_color FROM @agregar_columna_color;
EXECUTE sentencia_color;
DEALLOCATE PREPARE sentencia_color;
