<?php

require_once __DIR__ . '/config/conexion.php';
require_once __DIR__ . '/src/validaciones.php';
require_once __DIR__ . '/src/productos.php';

function registrarEvento(string $nivel, string $idSolicitud, string $mensaje): void
{
    $linea = sprintf(
        "%s [%s] solicitud=%s %s%s",
        date('Y-m-d H:i:s'),
        $nivel,
        $idSolicitud,
        $mensaje,
        PHP_EOL
    );

    $rutas = [];
    $rutaConfigurada = getenv('INVENTARIO_LOG_PATH');
    if ($rutaConfigurada !== false && $rutaConfigurada !== '') {
        $rutas[] = $rutaConfigurada;
    }

    $directorioTemporal = sys_get_temp_dir();
    if ($directorioTemporal !== '') {
        $rutas[] = $directorioTemporal
            . DIRECTORY_SEPARATOR
            . 'inventario-eventos.log';
    }

    foreach (array_unique($rutas) as $ruta) {
        if (@error_log($linea, 3, $ruta)) {
            return;
        }
    }

    @error_log($linea);
}

function registrarEtapa(string $idSolicitud, float $inicio, string $etapa): void
{
    $milisegundos = (microtime(true) - $inicio) * 1000;

    registrarEvento(
        'TRACE',
        $idSolicitud,
        sprintf('etapa=%s tiempo_ms=%.3f', $etapa, $milisegundos)
    );
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$idSolicitud = bin2hex(random_bytes(8));
$inicioSolicitud = microtime(true);
registrarEtapa($idSolicitud, $inicioSolicitud, 'recepcion');

//Obtener los datos del formulario
$nombre = $_POST['nombre'] ?? '';
$cantidad = $_POST['cantidad'] ?? '';
$color = $_POST['color'] ?? '';

// Comprobar que los datos tengan el tipo esperado
if (!is_string($nombre) || !is_string($cantidad)) {
    header('Location: index.php?estado=incompleto');
    exit;
}

if (!is_string($color)) {
    registrarEvento(
        'WARNING',
        $idSolicitud,
        'Registro rechazado: color inválido'
    );
    header('Location: index.php?estado=color_invalido');
    exit;
}

// Eliminar espacios innecesarios
$nombre = trim($nombre);
$cantidad = trim($cantidad);
$color = trim($color);

// Verificar campos vacíos
if ($nombre === '' || $cantidad === '') {
    header('Location: index.php?estado=incompleto');
    exit;
}

// Validar el nombre del producto
if (!validarNombreProducto($nombre)) {
    header('Location: index.php?estado=nombre_invalido');
    exit;
}

// Validar la cantidad
if (!validarCantidadProducto($cantidad)) {
    registrarEvento(
        'WARNING',
        $idSolicitud,
        'Registro rechazado: cantidad inválida'
    );
    header('Location: index.php?estado=cantidad_invalida');
    exit;
}

if (!validarColorProducto($color)) {
    registrarEvento(
        'WARNING',
        $idSolicitud,
        'Registro rechazado: color inválido'
    );
    header('Location: index.php?estado=color_invalido');
    exit;
}

registrarEtapa($idSolicitud, $inicioSolicitud, 'validacion_correcta');

registrarEtapa($idSolicitud, $inicioSolicitud, 'inicio_insercion');

insertarProducto($conexion, $nombre, (int) $cantidad, $color);

registrarEtapa($idSolicitud, $inicioSolicitud, 'fin_insercion');
registrarEvento(
    'INFO',
    $idSolicitud,
    'Producto registrado correctamente'
);

// Regresar al formulario
registrarEtapa($idSolicitud, $inicioSolicitud, 'envio_redireccion');
header('Location: index.php?estado=guardado');
exit;
