<?php

function validarNombreProducto(string $nombre): bool
{
    $nombre = trim($nombre);

    return mb_strlen($nombre, 'UTF-8') >= 3
        && mb_strlen($nombre, 'UTF-8') <= 50;
}

function validarNombre(string $nombre): bool
{
    return validarNombreProducto($nombre);
}

function validarCantidadProducto($cantidad): bool
{
    if (!is_int($cantidad) && !is_string($cantidad)) {
        return false;
    }

    return filter_var(
        $cantidad,
        FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 0]]
    ) !== false;
}

// 1. Que no este vacio y sea texto o numero
function validarPrecioNoVacio($precio): bool
{
    if (!is_int($precio) && !is_float($precio) && !is_string($precio)) {
        return false;
    }

    return trim((string) $precio) !== '';
}

// 2. Que sea un valor numerico valido
function validarPrecioNumerico($precio): bool
{
    if (!validarPrecioNoVacio($precio)) {
        return false;
    }

    $texto = trim((string) $precio);

    return preg_match('/^-?\d+(\.\d+)?$/', $texto) === 1;
}

// 3. Que no sea negativo
function validarPrecioNoNegativo($precio): bool
{
    if (!validarPrecioNumerico($precio)) {
        return false;
    }

    $texto = trim((string) $precio);

    if ($texto[0] === '-') {
        return false;
    }

    return (float) $texto >= 0;
}

// 4. Maximo 2 decimales
function validarPrecioDecimales($precio): bool
{
    if (!validarPrecioNumerico($precio)) {
        return false;
    }

    $partes = explode('.', trim((string) $precio));

    if (count($partes) === 2 && strlen($partes[1]) > 2) {
        return false;
    }

    return true;
}

// 5. Que no pase del maximo permitido (DECIMAL 10,2)
function validarPrecioMaximo($precio): bool
{
    if (!validarPrecioNumerico($precio)) {
        return false;
    }

    return (float) trim((string) $precio) <= 99999999.99;
}

function validarPrecioProducto($precio): bool
{
    return validarPrecioNoVacio($precio)
        && validarPrecioNumerico($precio)
        && validarPrecioNoNegativo($precio)
        && validarPrecioDecimales($precio)
        && validarPrecioMaximo($precio);
}
