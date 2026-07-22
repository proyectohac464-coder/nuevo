<?php
require_once '../includes/auth.php';
require_once '../includes/funciones.php';
verificarSesion();

$estudianteId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Obtener datos del estudiante
$conn = getConexion();
// DEFECTO: SELECT * — se traen todas las columnas
$resEst = mysqli_query($conn,
    "SELECT * FROM estudiantes WHERE id = $estudianteId"
);
$estudiante = mysqli_fetch_assoc($resEst);

if (!$estudiante) {
    header('Location: estudiantes.php');
    exit;
}

// Registrar calificación
$mensaje = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cursoId = (int)($_POST['curso_id']     ?? 0);
    $p1      = (float)($_POST['parcial1']   ?? 0);
    $p2      = (float)($_POST['parcial2']   ?? 0);
    $ef      = (float)($_POST['examen']     ?? 0);
    $periodo = $_POST['periodo']            ?? '';

    // Calcular nota final con la función de alta complejidad
    $notaFinal = calcularNotaFinal($p1, $p2, $ef, 'normal', true);

    $sqlIns = "INSERT INTO calificaciones
                 (estudiante_id, curso_id, parcial1, parcial2, examen_final, nota_final, periodo)
               VALUES
                 ($estudianteId, $cursoId, $p1, $p2, $ef, $notaFinal, '$periodo')";

    if (mysqli_query($conn, $sqlIns)) {
        $mensaje = 'Calificación registrada. Nota final: ' . $notaFinal;
    } else {
        $mensaje = 'Error al registrar la calificación.';
    }
}

// Obtener calificaciones (con defecto N+1)
$calificaciones = obtenerCalificaciones($estudianteId);

// Obtener cursos para el formulario
$resCursos = mysqli_query($conn, "SELECT * FROM cursos ORDER BY nombre");
$cursos = [];
while ($c = mysqli_fetch_assoc($resCursos)) { $cursos[] = $c; }

mysqli_close($conn);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Calificaciones — SGEstudiantil</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<?php include '../includes/navbar.php'; ?>

<div class="main-container">
    <div class="page-header">
        <h2>Calificaciones</h2>
        <p>Estudiante: <strong>
            <?= htmlspecialchars($estudiante['nombres'] . ' ' . $estudiante['apellidos']) ?>
        </strong> — Cédula: <?= htmlspecialchars($estudiante['cedula']) ?></p>
    </div>

    <?php if ($mensaje): ?>
        <div class="alert alert-success"><?= htmlspecialchars($mensaje) ?></div>
    <?php endif; ?>

    <!-- Formulario de ingreso de nota -->
    <div class="card-form">
        <h3>Registrar calificación</h3>
        <form method="POST">
            <div class="form-grid">
                <div class="form-group">
                    <label>Curso *</label>
                    <select name="curso_id" required>
                        <option value="">-- Seleccione --</option>
                        <?php foreach ($cursos as $c): ?>
                            <option value="<?= $c['id'] ?>">
                                <?= htmlspecialchars($c['nombre']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Parcial 1 (0–10)</label>
                    <input type="number" name="parcial1" min="0" max="10" step="0.01" value="0">
                </div>
                <div class="form-group">
                    <label>Parcial 2 (0–10)</label>
                    <input type="number" name="parcial2" min="0" max="10" step="0.01" value="0">
                </div>
                <div class="form-group">
                    <label>Examen Final (0–10)</label>
                    <input type="number" name="examen" min="0" max="10" step="0.01" value="0">
                </div>
                <div class="form-group">
                    <label>Período</label>
                    <input type="text" name="periodo" placeholder="Ej: 2024-A" value="2024-A">
                </div>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Guardar Calificación</button>
                <a href="estudiantes.php" class="btn btn-secondary">Volver</a>
            </div>
        </form>
    </div>

    <!-- Listado de calificaciones -->
    <div class="section">
        <h3>Historial de calificaciones</h3>
        <?php if (empty($calificaciones)): ?>
            <p class="text-muted">No hay calificaciones registradas para este estudiante.</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Curso</th>
                            <th>Parcial 1</th>
                            <th>Parcial 2</th>
                            <th>Examen Final</th>
                            <th>Nota Final</th>
                            <th>Descripción</th>
                            <th>Período</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($calificaciones as $cal): ?>
                        <tr class="<?= $cal['nota_final'] >= 7 ? '' : 'fila-reprobado' ?>">
                            <td><?= htmlspecialchars($cal['curso']) ?></td>
                            <td><?= $cal['parcial1'] ?></td>
                            <td><?= $cal['parcial2'] ?></td>
                            <td><?= $cal['examen_final'] ?></td>
                            <td><strong><?= $cal['nota_final'] ?></strong></td>
                            <td><?= descripcionNota((float)$cal['nota_final']) ?></td>
                            <td><?= htmlspecialchars($cal['periodo']) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

</body>
</html>
