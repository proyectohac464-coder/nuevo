<?php
require_once '../includes/auth.php';
require_once '../includes/funciones.php';
verificarSesion();

$conn    = getConexion();
$mensaje = '';

// Agregar curso
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre    = $_POST['nombre']    ?? '';
    $codigo    = $_POST['codigo']    ?? '';
    $creditos  = (int)($_POST['creditos']  ?? 3);
    $carreraId = (int)($_POST['carrera_id'] ?? 0);

    // DEFECTO: concatenación directa sin sanitización
    $sql = "INSERT INTO cursos (nombre, codigo, creditos, carrera_id)
            VALUES ('$nombre', '$codigo', $creditos, $carreraId)";

    if (mysqli_query($conn, $sql)) {
        $mensaje = 'Curso registrado correctamente.';
    } else {
        $mensaje = 'Error: ' . mysqli_error($conn);  // DEFECTO: expone error interno
    }
}

// Listar cursos — DEFECTO: SELECT * + N+1 para nombre de carrera
$resCursos = mysqli_query($conn, "SELECT * FROM cursos ORDER BY nombre");
$cursos = [];
while ($c = mysqli_fetch_assoc($resCursos)) {
    // DEFECTO N+1: consulta por cada curso para obtener carrera
    $resCarrera = mysqli_query($conn, "SELECT nombre FROM carreras WHERE id = {$c['carrera_id']}");
    $carrera    = mysqli_fetch_assoc($resCarrera);
    $c['carrera'] = $carrera['nombre'] ?? '—';
    $cursos[] = $c;
}

$carreras = obtenerCarreras();
mysqli_close($conn);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Cursos — SGEstudiantil</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<?php include '../includes/navbar.php'; ?>

<div class="main-container">
    <div class="page-header"><h2>Gestión de Cursos</h2></div>

    <?php if ($mensaje): ?>
        <div class="alert alert-success"><?= htmlspecialchars($mensaje) ?></div>
    <?php endif; ?>

    <div class="card-form">
        <h3>Registrar nuevo curso</h3>
        <form method="POST">
            <div class="form-grid">
                <div class="form-group">
                    <label>Nombre del curso *</label>
                    <input type="text" name="nombre" placeholder="Ej: Programación Web" required>
                </div>
                <div class="form-group">
                    <label>Código *</label>
                    <input type="text" name="codigo" placeholder="Ej: PWB201" required>
                </div>
                <div class="form-group">
                    <label>Créditos</label>
                    <input type="number" name="creditos" value="3" min="1" max="8">
                </div>
                <div class="form-group">
                    <label>Carrera</label>
                    <select name="carrera_id">
                        <option value="0">-- Sin asignar --</option>
                        <?php foreach ($carreras as $c): ?>
                            <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['nombre']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Registrar Curso</button>
            </div>
        </form>
    </div>

    <div class="section">
        <h3>Cursos registrados (<?= count($cursos) ?>)</h3>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Nombre</th>
                        <th>Créditos</th>
                        <th>Carrera</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($cursos as $c): ?>
                    <tr>
                        <td><?= htmlspecialchars($c['codigo']) ?></td>
                        <td><?= htmlspecialchars($c['nombre']) ?></td>
                        <td><?= $c['creditos'] ?></td>
                        <td><?= htmlspecialchars($c['carrera']) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>
