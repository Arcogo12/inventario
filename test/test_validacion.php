<?php

require_once __DIR__ . '/../src/validaciones.php';

$casosNombre = [
    ["Teclado", true],
    ["", false],
    ["      ", false],
    ["Mouse", true],
];

$casosCantidad = [
    [10, true],
    [0, true],
    [-5, false],
    ["abc", false],
];

$casosTelVacio = [
    ["9931234567", true],
    ["", false],
    [[], false],
];

$casosTelEspacios = [
    ["9931234567", true],
    ["993 123 4567", false],
];

$casosTelDigitos = [
    ["9931234567", true],
    ["993-123-4567", false],
];

$casosTelLongitud = [
    ["9931234567", true],
    ["993123", false],
];

$casosTelRepetido = [
    ["9931234567", true],
    ["0000000000", false],
];

$casosTelCompleto = [
    ["9931234567", true],
    ["993 123456", false],
    ["99312abcde", false],
    ["1111111111", false],
];

$total = 0;
$aprobadas = 0;
$fallidas = 0;

echo "Pasó las pruebas de esto:\n\n";

echo "--- Validación de Nombre ---\n";
foreach ($casosNombre as [$entrada, $esperado]) {
    $total++;
    $obtenido = validarNombreProducto($entrada);
    $etiquetaEntrada = ($entrada === '' || trim((string)$entrada) === '') ? "\"$entrada\"" : $entrada;

    if ($obtenido === $esperado) {
        $aprobadas++;
        echo "$etiquetaEntrada: paso\n";
    } else {
        $fallidas++;
        echo "$etiquetaEntrada: no paso (falló)\n";
    }
}

echo "\n--- Validación de Cantidad ---\n";
foreach ($casosCantidad as [$entrada, $esperado]) {
    $total++;
    $obtenido = validarCantidadProducto($entrada);
    $etiquetaEntrada = is_string($entrada) ? "\"$entrada\"" : (string)$entrada;

    if ($obtenido === $esperado) {
        $aprobadas++;
        echo "$etiquetaEntrada: paso\n";
    } else {
        $fallidas++;
        echo "$etiquetaEntrada: no paso (falló)\n";
    }
}

echo "\n--- 1. Teléfono No Vacío ---\n";
foreach ($casosTelVacio as [$entrada, $esperado]) {
    $total++;
    $obtenido = validarTelefonoNoVacio($entrada);
    $etiqueta = is_array($entrada) ? 'array' : "\"$entrada\"";

    if ($obtenido === $esperado) {
        $aprobadas++;
        echo "$etiqueta: paso\n";
    } else {
        $fallidas++;
        echo "$etiqueta: no paso (falló)\n";
    }
}

echo "--- 2. Teléfono Sin Espacios ---\n";
foreach ($casosTelEspacios as [$entrada, $esperado]) {
    $total++;
    $obtenido = validarTelefonoSinEspacios($entrada);

    if ($obtenido === $esperado) {
        $aprobadas++;
        echo "\"$entrada\": paso\n";
    } else {
        $fallidas++;
        echo "\"$entrada\": no paso (falló)\n";
    }
}

echo "--- 3. Teléfono Solo Dígitos ---\n";
foreach ($casosTelDigitos as [$entrada, $esperado]) {
    $total++;
    $obtenido = validarTelefonoSoloDigitos($entrada);

    if ($obtenido === $esperado) {
        $aprobadas++;
        echo "\"$entrada\": paso\n";
    } else {
        $fallidas++;
        echo "\"$entrada\": no paso (falló)\n";
    }
}

echo "--- 4. Teléfono Longitud (10) ---\n";
foreach ($casosTelLongitud as [$entrada, $esperado]) {
    $total++;
    $obtenido = validarTelefonoLongitud($entrada);

    if ($obtenido === $esperado) {
        $aprobadas++;
        echo "\"$entrada\": paso\n";
    } else {
        $fallidas++;
        echo "\"$entrada\": no paso (falló)\n";
    }
}

echo "--- 5. Teléfono No Repetido ---\n";
foreach ($casosTelRepetido as [$entrada, $esperado]) {
    $total++;
    $obtenido = validarTelefonoNoRepetido($entrada);

    if ($obtenido === $esperado) {
        $aprobadas++;
        echo "\"$entrada\": paso\n";
    } else {
        $fallidas++;
        echo "\"$entrada\": no paso (falló)\n";
    }
}

echo "--- Validación Completa Teléfono ---\n";
foreach ($casosTelCompleto as [$entrada, $esperado]) {
    $total++;
    $obtenido = validarTelefonoProveedor($entrada);

    if ($obtenido === $esperado) {
        $aprobadas++;
        echo "\"$entrada\": paso\n";
    } else {
        $fallidas++;
        echo "\"$entrada\": no paso (falló)\n";
    }
}

echo "\nPruebas realizadas: $total | Aprobadas: $aprobadas | Fallidas: $fallidas\n";

if ($fallidas > 0) {
    exit(1);
}