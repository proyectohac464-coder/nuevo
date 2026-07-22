<?php
require_once '../includes/auth.php';
require_once '../includes/funciones.php';
verificarSesion();

$conn = getConexion();

// DEFECTO RENDIMIENTO: consulta con múltiples JOINs sin índices
// adecuados en las columnas de unión
$sql = "SELECT e.cedula, e.nombres, e.apellidos,
               c.nombre  AS curso,
               cal.parcial1, cal.parcial2, cal.examen_final,
               cal.nota_final, cal.periodo
        FROM   calificaciones cal
        JOIN   estudiantes e ON cal.estudiante_id = e.id
        JOIN   cursos      c ON cal.curso_id      = c.id
        ORDER  BY e.apellidos, e.nombres, c.nombre";

$result = mysqli_query($conn, $sql);
$datos  = [];
while ($row = mysqli_fetch_assoc($result)) {
    $datos[] = $row;
}
mysqli_close($conn);

/**
 * DEFECTO MANTENIBILIDAD — Código duplicado:
 * Esta función es idéntica a descripcionNota() en funciones.php.
 * Viola el principio DRY (Don't Repeat Yourself).
 */
function calificacionTexto($nota) {
    if ($nota >= 9) {
        return 'Sobresaliente';
    } else {
        if ($nota >= 8) {
            return 'Muy bueno';
        } else {
            if ($nota >= 7) {
                return 'Bueno';
            } else {
                if ($nota >= 5) {
                    return 'Regular';
                } else {
                    return 'Reprobado';
                }
            }
        }
    }
}

// Estadísticas
$aprobados  = count(array_filter($datos, fn($r) => $r['nota_final'] >= 7));
$reprobados = count($datos) - $aprobados;
$promedio   = count($datos) > 0
    ? round(array_sum(array_column($datos, 'nota_final')) / count($datos), 2)
    : 0;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte — SGEstudiantil</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<?php include '../includes/navbar.php'; ?>

<div class="main-container">
    <div class="page-header">
        <h2>Reporte General de Calificaciones</h2>
    </div>

    <!-- Estadísticas resumen -->
    <div class="cards-grid">
        <div class="card card-blue">
            <div class="card-number"><?= count($datos) ?></div>
            <div class="card-label">Total registros</div>
        </div>
        <div class="card card-green">
            <div class="card-number"><?= $aprobados ?></div>
            <div class="card-label">Aprobados</div>
        </div>
        <div class="card card-red">
            <div class="card-number"><?= $reprobados ?></div>
            <div class="card-label">Reprobados</div>
        </div>
        <div class="card card-orange">
            <div class="card-number"><?= $promedio ?></div>
            <div class="card-label">Promedio general</div>
        </div>
    </div>

    <div class="section">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Cédula</th>
                        <th>Estudiante</th>
                        <th>Curso</th>
                        <th>P1</th>
                        <th>P2</th>
                        <th>Final</th>
                        <th>Nota</th>
                        <th>Descripción</th>
                        <th>Período</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($datos as $d): ?>
                    <tr class="<?= $d['nota_final'] >= 7 ? '' : 'fila-reprobado' ?>">
                        <td><?= htmlspecialchars($d['cedula']) ?></td>
                        <td><?= htmlspecialchars($d['nombres'] . ' ' . $d['apellidos']) ?></td>
                        <td><?= htmlspecialchars($d['curso']) ?></td>
                        <td><?= $d['parcial1'] ?></td>
                        <td><?= $d['parcial2'] ?></td>
                        <td><?= $d['examen_final'] ?></td>
                        <td><strong><?= $d['nota_final'] ?></strong></td>
                        <td><?= calificacionTexto((float)$d['nota_final']) ?></td>
                        <td><?= htmlspecialchars($d['periodo']) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>
