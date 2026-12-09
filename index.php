<?php

require_once __DIR__ . '/config/conexion.php';
require_once __DIR__ . '/src/validaciones.php';

$consulta = $conexion->query(
    'SELECT
        id,
        nombre,
        cantidad,
        color,
        fecharegistro
    FROM productos
    ORDER BY id ASC'
);

$productos = $consulta->fetchAll(PDO::FETCH_ASSOC);

$estado = $_GET['estado'] ?? '';

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>INVENTARIO</title>

    <link rel="stylesheet" href="css/estilos.css?v=<?= hash_file('sha256', __DIR__ . '/css/estilos.css') ?>">

</head>

<body>

    <header class="encabezado">

        <div class="contenido-encabezado">

            <p class="etiqueta">
                GPDS
            </p>

            <h1>
                INVENTARIO
            </h1>

            <p>
                Registro y consulta de productos
            </p>

        </div>

    </header>


    <main class="contenedor">


        <!-- FORMULARIO PARA REGISTRAR -->

        <section class="tarjeta formulario">

            <h2>
                Registrar producto
            </h2>

            <p class="descripcion">
                Escriba el nombre del producto, su cantidad y seleccione un color.
            </p>


            <?php if ($estado === 'guardado'): ?>

                <div class="mensaje correcto">
                    Producto registrado correctamente.
                </div>

            <?php endif; ?>


            <?php if ($estado === 'actualizado'): ?>

                <div class="mensaje correcto">
                    Producto actualizado correctamente.
                </div>

            <?php endif; ?>


            <?php if ($estado === 'eliminado'): ?>

                <div class="mensaje correcto">
                    Producto eliminado correctamente.
                </div>

            <?php endif; ?>


            <?php if ($estado === 'incompleto'): ?>

                <div class="mensaje error">
                    Debe completar todos los campos.
                </div>

            <?php endif; ?>


            <?php if ($estado === 'cantidad_invalida'): ?>

                <div class="mensaje error">
                    La cantidad debe ser un número entero mayor que cero.
                </div>

            <?php endif; ?>

            <?php if ($estado === 'color_invalido'): ?>

                <div class="mensaje error">
                    Debe seleccionar un color válido para el producto.
                </div>

            <?php endif; ?>


            <?php if ($estado === 'nombre_invalido'): ?>

                <div class="mensaje error">
                    El nombre del producto debe tener al menos 3 caracteres.
                </div>

            <?php endif; ?>


            <form action="guardar.php" method="POST">


                <div class="campo">

                    <label for="nombre">
                        Nombre del producto
                    </label>

                    <input
                        type="text"
                        id="nombre"
                        name="nombre"
                        minlength="3"
                        maxlength="100"
                        placeholder="Ejemplo: Café"
                        required
                    >

                </div>


                <div class="campo">

                    <label for="cantidad">
                        Cantidad
                    </label>

                    <input
                        type="number"
                        id="cantidad"
                        name="cantidad"
                        min="1"
                        step="1"
                        placeholder="Ejemplo: 10"
                        required
                    >

                </div>

                <div class="campo">

                    <label for="color">
                        Color
                    </label>

                    <select id="color" name="color" required>
                        <option value="" selected>Selecciona un color</option>
                        <?php foreach (coloresValidosProducto() as $color): ?>
                            <option value="<?php echo htmlspecialchars($color, ENT_QUOTES, 'UTF-8'); ?>">
                                <?php echo htmlspecialchars($color, ENT_QUOTES, 'UTF-8'); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>

                </div>


                <button type="submit">
                    Registrar producto
                </button>

            </form>

        </section>


        <!-- LISTADO DE PRODUCTOS -->

        <section class="tarjeta listado">


            <div class="titulo-listado">

                <div>

                    <h2>
                        Productos registrados
                    </h2>

                    <p class="descripcion">

                        Total:
                        <?php echo count($productos); ?>

                    </p>

                </div>

            </div>


            <div class="tabla-contenedor">


                <table>


                    <thead>

                        <tr>

                            <th>
                                ID
                            </th>

                            <th>
                                Producto
                            </th>

                            <th>
                                Color
                            </th>

                            <th>
                                Cantidad
                            </th>

                            <th>
                                Estado
                            </th>

                            <th>
                                Fecha
                            </th>

                            <th>
                                Acciones
                            </th>

                        </tr>

                    </thead>


                    <tbody>


                        <?php if (count($productos) === 0): ?>

                            <tr>

                                <td
                                    colspan="7"
                                    class="sin-registros"
                                >
                                    No hay productos registrados.
                                </td>

                            </tr>

                        <?php endif; ?>


                        <?php foreach ($productos as $producto): ?>

                            <tr>


                                <td>

                                    <?php
                                    echo $producto['id'];
                                    ?>

                                </td>

                                <td>

                                    <?php
                                    echo htmlspecialchars(
                                        $producto['nombre']
                                    );
                                    ?>

                                </td>


                                <td>

                                    <?php

                                    echo htmlspecialchars(
                                        $producto['color'] ?? 'Sin registrar',
                                        ENT_QUOTES,
                                        'UTF-8'
                                    );

                                    ?>

                                </td>


                                <td>

                                    <?php
                                    echo $producto['cantidad'];
                                    ?>

                                </td>


                                <td>


                                    <?php if ($producto['cantidad'] > 0): ?>

                                        <span class="estado disponible">

                                            Disponible

                                        </span>

                                    <?php else: ?>

                                        <span class="estado agotado">

                                            Sin existencia

                                        </span>

                                    <?php endif; ?>


                                </td>


                                <td>

                                    <?php

                                    echo $producto['fecharegistro'];

                                    ?>

                                </td>


                                <!-- BOTONES -->

                                <td>


                                    <a
                                        href="editar.php?id=<?php echo $producto['id']; ?>"
                                        class="boton-editar"
                                    >
                                        Editar
                                    </a>


                                    <a
                                        href="eliminar.php?id=<?php echo $producto['id']; ?>"
                                        class="boton-eliminar"
                                        onclick="return confirm('¿Está seguro de eliminar este producto?');"
                                    >
                                        Eliminar
                                    </a>


                                </td>


                            </tr>

                        <?php endforeach; ?>


                    </tbody>


                </table>


            </div>


        </section>


    </main>


    <footer>

        U1. Planeación del proceso de desarrollo de software

    </footer>


</body>

</html>