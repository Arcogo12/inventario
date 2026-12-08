<?php

require_once __DIR__ . '/config/conexion.php';
require_once __DIR__ . '/src/validaciones.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: proveedores.php');
    exit;
}

$nombre = $_POST['nombre'] ?? '';
$telefono = $_POST['telefono'] ?? '';

if (!is_string($nombre) || !is_string($telefono)) {
    header('Location: proveedores.php?estado=incompleto');
    exit;
}

$nombre = trim($nombre);
$telefono = trim($telefono);

if ($nombre === '' || $telefono === '') {
    header('Location: proveedores.php?estado=incompleto');
    exit;
}

if (!validarNombreProducto($nombre)) {
    header('Location: proveedores.php?estado=nombre_invalido');
    exit;
}

$sentencia = $conexion->prepare(
    'INSERT INTO proveedores (nombre, telefono)
     VALUES (:nombre, :telefono)'
);

$sentencia->execute([
    'nombre' => $nombre,
    'telefono' => $telefono
]);

header('Location: proveedores.php?estado=guardado');
exit;
