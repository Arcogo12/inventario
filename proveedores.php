<?php

require_once __DIR__ . '/config/conexion.php';

$consulta = $conexion->query(
    'SELECT
        id,
        nombre,
        telefono,
        fecharegistro
    FROM proveedores
    ORDER BY id asc'
);

$proveedores = $consulta->fetchAll(PDO::FETCH_ASSOC);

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

    <title>PROVEEDORES - INVENTARIO</title>

    <link rel="stylesheet" href="css/estilos.css">
</head>

<body>
    <header class="encabezado">
        <div class="contenido-encabezado">
            <p class="etiqueta">GPDS</p>

            <h1>PROVEEDORES</h1>

            <p>
                Registro y consulta de proveedores
            </p>

            <nav class="menu">
                <a href="index.php">Productos</a>
                <a href="proveedores.php" class="activo">Proveedores</a>
            </nav>
        </div>
    </header>

    <main class="contenedor">
        <section class="tarjeta formulario">
            <h2>Registrar proveedor</h2>

            <p class="descripcion">
                Escriba el nombre del proveedor y su teléfono.
            </p>

            <?php if ($estado === 'guardado'): ?>
                <div class="mensaje correcto">
                    Proveedor registrado correctamente.
                </div>
            <?php endif; ?>

            <?php if ($estado === 'incompleto'): ?>
                <div class="mensaje error">
                    Debe completar todos los campos.
                </div>
            <?php endif; ?>

            <?php if ($estado === 'nombre_invalido'): ?>
                <div class="mensaje error">
                    El nombre debe tener entre 3 y 50 caracteres.
                </div>
            <?php endif; ?>

            <?php if ($estado === 'telefono_vacio'): ?>
                <div class="mensaje error">
                    Debe escribir el teléfono del proveedor.
                </div>
            <?php endif; ?>

            <?php if ($estado === 'telefono_espacios'): ?>
                <div class="mensaje error">
                    El teléfono no debe contener espacios.
                </div>
            <?php endif; ?>

            <?php if ($estado === 'telefono_digitos'): ?>
                <div class="mensaje error">
                    El teléfono solo debe contener números.
                </div>
            <?php endif; ?>

            <?php if ($estado === 'telefono_longitud'): ?>
                <div class="mensaje error">
                    El teléfono debe tener exactamente 10 dígitos.
                </div>
            <?php endif; ?>

            <?php if ($estado === 'telefono_repetido'): ?>
                <div class="mensaje error">
                    El teléfono no puede tener todos los dígitos iguales.
                </div>
            <?php endif; ?>

            <form action="guardar_proveedor.php" method="POST">
                <div class="campo">
                    <label for="nombre">
                        Nombre del proveedor
                    </label>

                    <input
                        type="text"
                        id="nombre"
                        name="nombre"
                        maxlength="80"
                        placeholder="Ejemplo: Distribuidora Sur"
                        required
                    >
                </div>

                <div class="campo">
                    <label for="telefono">
                        Teléfono
                    </label>

                    <input
                        type="text"
                        id="telefono"
                        name="telefono"
                        maxlength="15"
                        placeholder="Ejemplo: 9931234567"
                        required
                    >
                </div>

                <button type="submit">
                    Registrar proveedor
                </button>
            </form>
        </section>

        <section class="tarjeta listado">
            <div class="titulo-listado">
                <div>
                    <h2>Proveedores registrados</h2>

                    <p class="descripcion">
                        Total: <?php echo count($proveedores); ?>
                    </p>
                </div>
            </div>

            <div class="tabla-contenedor">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Proveedor</th>
                            <th>Teléfono</th>
                            <th>Fecha</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php if (count($proveedores) === 0): ?>
                            <tr>
                                <td colspan="4" class="sin-registros">
                                    No hay proveedores registrados.
                                </td>
                            </tr>
                        <?php endif; ?>

                        <?php foreach ($proveedores as $proveedor): ?>
                            <tr>
                                <td>
                                    <?php echo $proveedor['id']; ?>
                                </td>

                                <td>
                                    <?php
                                    echo htmlspecialchars(
                                        $proveedor['nombre']
                                    );
                                    ?>
                                </td>

                                <td>
                                    <?php
                                    echo htmlspecialchars(
                                        $proveedor['telefono']
                                    );
                                    ?>
                                </td>

                                <td>
                                    <?php
                                    echo $proveedor['fecharegistro'];
                                    ?>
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
