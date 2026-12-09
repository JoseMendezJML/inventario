<?php

require_once __DIR__ . '/../src/validaciones.php';
require_once __DIR__ . '/../src/productos.php';

$conexion = null;
$setupError = null;
$correctas = 0;
$fallidas = 0;

try {
    require __DIR__ . '/conexion_pruebas.php';

    $baseDatosConectada = $conexion->query('SELECT DATABASE()')->fetchColumn();
    if ($baseDatosConectada !== 'inventario_test') {
        throw new RuntimeException(
            'Las pruebas solo pueden ejecutarse en la base de datos inventario_test.'
        );
    }

    $columnaColor = $conexion->query(
        "SHOW COLUMNS FROM productos LIKE 'color'"
    )->fetch();

    if ($columnaColor === false) {
        throw new RuntimeException(
            'Falta la columna color. Ejecute tests/estructura_pruebas.sql en HeidiSQL.'
        );
    }

    $conexion->beginTransaction();
} catch (Throwable $error) {
    $setupError = $error;
}

$prefijo = 'PRUEBA_COLOR_' . bin2hex(random_bytes(5));

$registrarProducto = static function (
    string $nombre,
    int $cantidad,
    string $color
) use (&$conexion): bool {
    if (!validarColorProducto($color)) {
        return false;
    }

    insertarProducto($conexion, $nombre, $cantidad, $color);

    return true;
};

$consultarProducto = static function (string $nombre) use (&$conexion): array {
    $consulta = $conexion->prepare(
        'SELECT nombre, cantidad, color
         FROM productos
         WHERE nombre = :nombre'
    );
    $consulta->execute(['nombre' => $nombre]);

    return $consulta->fetchAll();
};

$verificar = static function (bool $condicion, string $mensaje): void {
    if (!$condicion) {
        throw new RuntimeException($mensaje);
    }
};

$casos = [
    [
        'Prueba existente: registro y consulta de producto',
        static function () use ($prefijo, $registrarProducto, $consultarProducto, $verificar): void {
            $nombre = $prefijo . '_EXISTENTE';
            $color = 'Azul';

            $registrado = $registrarProducto($nombre, 5, $color);
            $productos = $consultarProducto($nombre);

            $verificar(
                $registrado
                && count($productos) === 1
                && $productos[0]['nombre'] === $nombre
                && (int) $productos[0]['cantidad'] === 5
                && $productos[0]['color'] === $color,
                'El producto existente no se guardó con sus datos esperados.'
            );
        }
    ],
    [
        'CP01: registrar producto con color Azul',
        static function () use ($prefijo, $registrarProducto, $consultarProducto, $verificar): void {
            $nombre = $prefijo . '_CP01';
            $color = 'Azul';

            $registrado = $registrarProducto($nombre, 10, $color);
            $productos = $consultarProducto($nombre);

            $verificar(
                $registrado
                && count($productos) === 1
                && $productos[0]['nombre'] === $nombre
                && (int) $productos[0]['cantidad'] === 10
                && $productos[0]['color'] === 'Azul',
                'El producto Azul no se insertó correctamente.'
            );
        }
    ],
    [
        'CP02: consultar el color Rojo mediante SELECT',
        static function () use ($prefijo, $registrarProducto, $consultarProducto, $verificar): void {
            $nombre = $prefijo . '_CP02';
            $registrado = $registrarProducto($nombre, 10, 'Rojo');
            $productos = $consultarProducto($nombre);

            $verificar(
                $registrado
                && count($productos) === 1
                && $productos[0]['color'] === 'Rojo',
                'El valor recuperado para el color no coincide exactamente con Rojo.'
            );
        }
    ],
    [
        'CP03: rechazar color vacío sin insertar',
        static function () use ($prefijo, $registrarProducto, $consultarProducto, $verificar): void {
            $nombre = $prefijo . '_CP03';
            $registrado = $registrarProducto($nombre, 10, '');
            $productos = $consultarProducto($nombre);

            $verificar(
                !$registrado && count($productos) === 0,
                'El color vacío fue aceptado o produjo un registro.'
            );
        }
    ],
    [
        'CP04: rechazar color Morado sin insertar',
        static function () use ($prefijo, $registrarProducto, $consultarProducto, $verificar): void {
            $nombre = $prefijo . '_CP04';
            $registrado = $registrarProducto($nombre, 10, 'Morado');
            $productos = $consultarProducto($nombre);

            $verificar(
                !$registrado && count($productos) === 0,
                'El color Morado fue aceptado o produjo un registro.'
            );
        }
    ],
    [
        'CP05: rechazar color 123 sin insertar',
        static function () use ($prefijo, $registrarProducto, $consultarProducto, $verificar): void {
            $nombre = $prefijo . '_CP05';
            $registrado = $registrarProducto($nombre, 10, '123');
            $productos = $consultarProducto($nombre);

            $verificar(
                !$registrado && count($productos) === 0,
                'El color 123 fue aceptado o produjo un registro.'
            );
        }
    ]
];

try {
    foreach ($casos as [$descripcion, $prueba]) {
        try {
            if ($setupError !== null) {
                throw new RuntimeException(
                    'No se pudo preparar la base de pruebas: '
                    . $setupError->getMessage(),
                    0,
                    $setupError
                );
            }

            $prueba();
            echo "PASS - $descripcion" . PHP_EOL;
            $correctas++;
        } catch (Throwable $error) {
            echo "FAIL - $descripcion: " . $error->getMessage() . PHP_EOL;
            $fallidas++;
        }
    }
} finally {
    if ($conexion instanceof PDO && $conexion->inTransaction()) {
        try {
            $conexion->rollBack();
            echo 'Limpieza: registros generados por las pruebas eliminados.' . PHP_EOL;
        } catch (Throwable $error) {
            echo 'FAIL - Limpieza de registros de prueba: '
                . $error->getMessage()
                . PHP_EOL;
            $fallidas++;
        }
    }
}

echo PHP_EOL . '------- RESUMEN -------' . PHP_EOL;
echo 'Total: ' . count($casos) . PHP_EOL;
echo "Correctas: $correctas" . PHP_EOL;
echo "Fallidas: $fallidas" . PHP_EOL;

exit($fallidas > 0 ? 1 : 0);
