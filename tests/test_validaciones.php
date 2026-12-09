
<?php

require_once __DIR__ . '/../src/validaciones.php';


$casosNombre = [
    ["nombre válido: Teclado", "Teclado", true],
    ["nombre vacío", "", false],
    ["nombre con espacios", "  ", false],
    ["nombre válido: Mouse", "Mouse", true],
    ["nombre válido: Monitor", "Monitor", true]
];


$casosCantidad = [
    ["cantidad válida: 10", "10", true],
    ["cantidad válida: 1", "1", true],
    ["cantidad válida: 50", "50", true],
    ["cantidad vacía", "", false],
    ["cantidad con espacios", "  ", false],
    ["cantidad cero", "0", false],
    ["cantidad negativa", "-5", false],
    ["cantidad con letras", "abc", false],
    ["cantidad decimal", "1.5", false]
];

// PRUEBAS DEL CAMPO COLOR
$casosColor = [
    ["CP01 - color válido: Azul", "Azul", true],
    ["CP02 - color válido: Rojo", "Rojo", true],
    ["CP03 - color vacío", "", false],
    ["CP04 - color no permitido: Morado", "Morado", false],
    ["CP05 - color numérico", "123", false]
];

$correctas = 0;
$fallidas = 0;


echo "\n----- PRUEBAS DE NOMBRE -----\n";

foreach ($casosNombre as [$descripcion, $entrada, $esperado]) {

    $obtenido = validarNombreProducto($entrada);

    if ($obtenido === $esperado) {
        echo "PASS - $descripcion\n";
        $correctas++;
    } else {
        echo "FAIL - $descripcion\n";
        echo " Esperado: " . var_export($esperado, true) . "\n";
        echo " Obtenido: " . var_export($obtenido, true) . "\n";
        $fallidas++;
    }
}

echo "\n----- PRUEBAS DE CANTIDAD -----\n";

foreach ($casosCantidad as [$descripcion, $entrada, $esperado]) {

    $obtenido = validarCantidadProducto($entrada);

    if ($obtenido === $esperado) {
        echo "PASS - $descripcion\n";
        $correctas++;
    } else {
        echo "FAIL - $descripcion\n";
        echo " Esperado: " . var_export($esperado, true) . "\n";
        echo " Obtenido: " . var_export($obtenido, true) . "\n";
        $fallidas++;
    }
}

echo "\n----- PRUEBAS DE COLOR -----\n";

foreach ($casosColor as [$descripcion, $entrada, $esperado]) {

    $obtenido = validarColorProducto($entrada);

    if ($obtenido === $esperado) {
        echo "PASS - $descripcion\n";
        $correctas++;
    } else {
        echo "FAIL - $descripcion\n";
        echo " Esperado: " . var_export($esperado, true) . "\n";
        echo " Obtenido: " . var_export($obtenido, true) . "\n";
        $fallidas++;
    }
}

// RESUMEN GENERAL
echo "\n------- RESUMEN -------\n";
echo "Total: " . (count($casosNombre) + count($casosCantidad) + count($casosColor)) . "\n";
echo "Correctas: $correctas\n";
echo "Fallidas: $fallidas\n";

exit($fallidas > 0 ? 1 : 0);
