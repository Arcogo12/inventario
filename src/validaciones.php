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
function validarTelefonoNoVacio($telefono): bool
{
    if (!is_string($telefono) && !is_int($telefono)) {
        return false;
    }

    return trim((string) $telefono) !== '';
}

// 2. Que no tenga espacios en medio
function validarTelefonoSinEspacios($telefono): bool
{
    if (!validarTelefonoNoVacio($telefono)) {
        return false;
    }

    $texto = trim((string) $telefono);

    return strpos($texto, ' ') === false;
}

// 3. Que solo tenga digitos (sin letras ni simbolos)
function validarTelefonoSoloDigitos($telefono): bool
{
    if (!validarTelefonoSinEspacios($telefono)) {
        return false;
    }

    $texto = trim((string) $telefono);

    return ctype_digit($texto);
}

// 4. Que tenga exactamente 10 digitos
function validarTelefonoLongitud($telefono): bool
{
    if (!validarTelefonoSoloDigitos($telefono)) {
        return false;
    }

    $texto = trim((string) $telefono);

    return strlen($texto) === 10;
}

// 5. Que no sean todos los digitos iguales (ej. 0000000000)
function validarTelefonoNoRepetido($telefono): bool
{
    if (!validarTelefonoLongitud($telefono)) {
        return false;
    }

    $texto = trim((string) $telefono);

    return count(array_unique(str_split($texto))) > 1;
}

function validarTelefonoProveedor($telefono): bool
{
    return validarTelefonoNoVacio($telefono)
        && validarTelefonoSinEspacios($telefono)
        && validarTelefonoSoloDigitos($telefono)
        && validarTelefonoLongitud($telefono)
        && validarTelefonoNoRepetido($telefono);
}
