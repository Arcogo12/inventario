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

$casosPrecioVacio = [
    ["25.50", true],
    ["", false],
    ["   ", false],
    [[], false],
];

$casosPrecioNumerico = [
    ["19.99", true],
    ["abc", false],
    ["$50", false],
];

$casosPrecioNoNegativo = [
    ["0", true],
    ["-1", false],
    ["-0", false],
];

$casosPrecioDecimales = [
    ["12.34", true],
    ["12.345", false],
];

$casosPrecioMaximo = [
    ["99999999.99", true],
    ["100000000", false],
];

$casosPrecio = [
    ["19.99", true],
    ["-1", false],
    ["12.345", false],
    ["abc", false],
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

echo "\n--- 1. Validación Precio No Vacío ---\n";
foreach ($casosPrecioVacio as [$entrada, $esperado]) {
    $total++;
    $obtenido = validarPrecioNoVacio($entrada);
    $etiquetaEntrada = is_array($entrada) ? 'array' : "\"$entrada\"";

    if ($obtenido === $esperado) {
        $aprobadas++;
        echo "$etiquetaEntrada: paso\n";
    } else {
        $fallidas++;
        echo "$etiquetaEntrada: no paso (falló)\n";
    }
}

echo "--- 2. Validación Precio Numérico ---\n";
foreach ($casosPrecioNumerico as [$entrada, $esperado]) {
    $total++;
    $obtenido = validarPrecioNumerico($entrada);
    $etiquetaEntrada = "\"$entrada\"";

    if ($obtenido === $esperado) {
        $aprobadas++;
        echo "$etiquetaEntrada: paso\n";
    } else {
        $fallidas++;
        echo "$etiquetaEntrada: no paso (falló)\n";
    }
}

echo "--- 3. Validación Precio No Negativo ---\n";
foreach ($casosPrecioNoNegativo as [$entrada, $esperado]) {
    $total++;
    $obtenido = validarPrecioNoNegativo($entrada);
    $etiquetaEntrada = "\"$entrada\"";

    if ($obtenido === $esperado) {
        $aprobadas++;
        echo "$etiquetaEntrada: paso\n";
    } else {
        $fallidas++;
        echo "$etiquetaEntrada: no paso (falló)\n";
    }
}

echo "--- 4. Validación Precio Decimales ---\n";
foreach ($casosPrecioDecimales as [$entrada, $esperado]) {
    $total++;
    $obtenido = validarPrecioDecimales($entrada);
    $etiquetaEntrada = "\"$entrada\"";

    if ($obtenido === $esperado) {
        $aprobadas++;
        echo "$etiquetaEntrada: paso\n";
    } else {
        $fallidas++;
        echo "$etiquetaEntrada: no paso (falló)\n";
    }
}

echo "--- 5. Validación Precio Máximo ---\n";
foreach ($casosPrecioMaximo as [$entrada, $esperado]) {
    $total++;
    $obtenido = validarPrecioMaximo($entrada);
    $etiquetaEntrada = "\"$entrada\"";

    if ($obtenido === $esperado) {
        $aprobadas++;
        echo "$etiquetaEntrada: paso\n";
    } else {
        $fallidas++;
        echo "$etiquetaEntrada: no paso (falló)\n";
    }
}

echo "--- Validación Completa de Precio ---\n";
foreach ($casosPrecio as [$entrada, $esperado]) {
    $total++;
    $obtenido = validarPrecioProducto($entrada);
    $etiquetaEntrada = is_array($entrada) ? 'array' : "\"$entrada\"";

    if ($obtenido === $esperado) {
        $aprobadas++;
        echo "$etiquetaEntrada: paso\n";
    } else {
        $fallidas++;
        echo "$etiquetaEntrada: no paso (falló)\n";
    }
}

echo "\nPruebas realizadas: $total | Aprobadas: $aprobadas | Fallidas: $fallidas\n";

if ($fallidas > 0) {
    exit(1);
}