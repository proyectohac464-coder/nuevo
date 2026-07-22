<?php
require_once '../includes/auth.php';
require_once '../includes/funciones.php';
verificarSesion();

$mensaje = '';
$tipo    = '';

// ── ELIMINAR ─────────────────────────────────────────────────
if (isset($_GET['eliminar'])) {
    // DEFECTO A01: no verifica si el usuario tiene permiso de admin
    $id = (int) $_GET['eliminar'];
    if (eliminarEstudiante($id)) {
        $mensaje = 'Estudiante eliminado correctamente.';
        $tipo    = 'success';
    } else {
        $mensaje = 'Error al eliminar el estudiante.';
        $tipo    = 'error';
    }
}

// ── REGISTRAR ────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accion'])
    && $_POST['accion'] === 'registrar') {

    // DEFECTO: no se valida ningún campo antes de insertar
    $datos = [
        'cedula'     => $_POST['cedula']     ?? '',
        'nombres'    => $_POST['nombres']    ?? '',
        'apellidos'  => $_POST['apellidos']  ?? '',
        'email'      => $_POST['email']      ?? '',
        'telefono'   => $_POST['telefono']   ?? '',
        'carrera_id' => $_POST['carrera_id'] ?? 0,
        'semestre'   => $_POST['semestre']   ?? 1,
    ];

    if (registrarEstudiante($datos)) {
        $mensaje = 'Estudiante registrado correctamente.';
        $tipo    = 'success';
    } else {
        $mensaje = 'Error al registrar el estudiante.';
        $tipo    = 'error';
    }
}

$estudiantes = obtenerEstudiantes();
$carreras    = obtenerCarreras();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Estudiantes — SGEstudiantil</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<?php include '../includes/navbar.php'; ?>

<div class="main-container">
    <div class="page-header">
        <h2>Gestión de Estudiantes</h2>
    </div>

    <?php if ($mensaje): ?>
        <div class="alert alert-<?= $tipo ?>"><?= $mensaje ?></div>
    <?php endif; ?>

    <!-- Formulario de registro -->
    <div class="card-form">
        <h3>Registrar nuevo estudiante</h3>
        <form method="POST" action="estudiantes.php">
            <input type="hidden" name="accion" value="registrar">
            <div class="form-grid">
                <div class="form-group">
                    <label>Cédula *</label>
                    <input type="text" name="cedula" placeholder="Ej: 1712345678" required>
                </div>
                <div class="form-group">
                    <label>Nombres *</label>
                    <input type="text" name="nombres" placeholder="Nombres del estudiante" required>
                </div>
                <div class="form-group">
                    <label>Apellidos *</label>
                    <input type="text" name="apellidos" placeholder="Apellidos del estudiante" required>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" placeholder="correo@ejemplo.com">
                </div>
                <div class="form-group">
                    <label>Teléfono</label>
                    <input type="text" name="telefono" placeholder="09XXXXXXXX">
                </div>
                <div class="form-group">
                    <label>Carrera *</label>
                    <select name="carrera_id" required>
                        <option value="">-- Seleccione --</option>
                        <?php foreach ($carreras as $c): ?>
                            <option value="<?= $c['id'] ?>">
                                <?= htmlspecialchars($c['nombre']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Semestre *</label>
                    <select name="semestre">
                        <?php for ($i = 1; $i <= 6; $i++): ?>
                            <option value="<?= $i ?>"><?= $i ?>° Semestre</option>
                        <?php endfor; ?>
                    </select>
                </div>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Registrar Estudiante</button>
            </div>
        </form>
    </div>

    <!-- Listado -->
    <div class="section">
        <h3>Estudiantes registrados (<?= count($estudiantes) ?>)</h3>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Cédula</th>
                        <th>Nombres</th>
                        <th>Apellidos</th>
                        <th>Email</th>
                        <th>Semestre</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($estudiantes)): ?>
                        <tr><td colspan="7" class="text-center">No hay estudiantes registrados.</td></tr>
                    <?php else: ?>
                        <?php foreach ($estudiantes as $i => $est): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td><?= htmlspecialchars($est['cedula']) ?></td>
                            <td><?= htmlspecialchars($est['nombres']) ?></td>
                            <td><?= htmlspecialchars($est['apellidos']) ?></td>
                            <td><?= htmlspecialchars($est['email']) ?></td>
                            <td><?= $est['semestre'] ?>°</td>
                            <td>
                                <a href="calificaciones.php?id=<?= $est['id'] ?>"
                                   class="btn btn-sm btn-secondary">Notas</a>
                                <!-- DEFECTO A01: enlace de eliminación sin confirmación CSRF -->
                                <a href="estudiantes.php?eliminar=<?= $est['id'] ?>"
                                   class="btn btn-sm btn-danger"
                                   onclick="return confirm('¿Eliminar estudiante?')">
                                   Eliminar
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>
