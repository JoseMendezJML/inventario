<?php

function insertarProducto(PDO $conexion, string $nombre, int $cantidad, string $color): void
{
    $sentencia = $conexion->prepare(
        'INSERT INTO productos (nombre, cantidad, color)
         VALUES (:nombre, :cantidad, :color)'
    );

    $sentencia->execute([
        'nombre' => $nombre,
        'cantidad' => $cantidad,
        'color' => $color
    ]);
}
