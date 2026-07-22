<?php
/**
 * Pruebas unitarias básicas — SGEstudiantil
 *
 * NOTA PEDAGÓGICA:
 * Este archivo cubre deliberadamente solo 1 de los 4 casos de prueba
 * derivados de la complejidad ciclomática de calcularNotaFinal().
 * Esto genera una cobertura de código baja, que SonarCloud detectará.
 *
 * Ejecutar desde la línea de comandos:
 *   php tests/funciones_test.php
 */

require_once __DIR__ . '/../includes/funciones.php';

$passed = 0;
$failed = 0;

function assert_equals($esperado, $obtenido, $descripcion) {
    global $passed, $failed;
    if (abs($esperado - $obtenido) < 0.01) {
        echo "  PASA ✓  $descripcion\n";
        $passed++;
    } else {
        echo "  FALLA ✗  $descripcion — Esperado: $esperado, Obtenido: $obtenido\n";
        $failed++;
    }
}

echo "=== Pruebas de calcularNotaFinal() ===\n\n";

// CT-01: Tipo normal, ambos parciales >= 7, cliente activo
// Cubre solo 1 de los 4 caminos independientes derivados de la CC
$resultado = calcularNotaFinal(8.0, 9.0, 7.5, 'normal', true);
assert_equals(8.1, $resultado, 'CT-01: tipo=normal, p1>=7, p2>=7, activo=true');

// Los demás caminos NO están cubiertos (defecto intencional):
// CT-02: p1 < 7 y p2 < 7
// CT-03: tipo = 'especial'
// CT-04: tipo = 'recuperacion'

echo "\n=== Pruebas de descripcionNota() ===\n\n";

// Solo se prueba el caso 'Sobresaliente'
$resultado = descripcionNota(9.5);
if ($resultado === 'Sobresaliente') {
    echo "  PASA ✓  descripcionNota(9.5) = 'Sobresaliente'\n";
    $passed++;
} else {
    echo "  FALLA ✗  descripcionNota(9.5) — Esperado: Sobresaliente, Obtenido: $resultado\n";
    $failed++;
}

// Casos 'Muy bueno', 'Bueno', 'Regular', 'Reprobado' NO están cubiertos

echo "\n=========================================\n";
echo "Resultado: $passed PASARON / $failed FALLARON\n";
echo "Cobertura estimada: ~30% (defecto intencional para el taller)\n";
