<?php
require_once '../includes/auth.php';
require_once '../includes/funciones.php';
verificarSesion();

$resultados = [];
$termino    = '';

if (isset($_GET['q']) && !empty($_GET['q'])) {
    // DEFECTO: $_GET['q'] se pasa sin sanitizar a la función
    // que construye la consulta SQL con concatenación directa
    $termino    = $_GET['q'];
    $resultados = buscarEstudiante($termino);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Buscar Estudiante — SGEstudiantil</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<?php include '../includes/navbar.php'; ?>

<div class="main-container">
    <div class="page-header">
        <h2>Buscar Estudiante</h2>
    </div>

    <div class="search-box">
        <form method="GET" action="buscar.php">
            <div class="search-row">
                <input type="text"
                       name="q"
                       placeholder="Ingrese nombre, apellido o cédula..."
                       value="<?= htmlspecialchars($termino) ?>"
                       class="search-input">
                <button type="submit" class="btn btn-primary">Buscar</button>
            </div>
        </form>
    </div>

    <?php if (!empty($termino)): ?>
        <div class="section">
            <h3>Resultados para: <em>"<?= htmlspecialchars($termino) ?>"</em>
                (<?= count($resultados) ?> encontrado<?= count($resultados) !== 1 ? 's' : '' ?>)
            </h3>

            <?php if (empty($resultados)): ?>
                <p class="text-muted">No se encontraron estudiantes con ese criterio.</p>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Cédula</th>
                                <th>Nombres</th>
                                <th>Apellidos</th>
                                <th>Email</th>
                                <th>Teléfono</th>
                                <th>Semestre</th>
                                <th>Acción</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($resultados as $est): ?>
                            <tr>
                                <td><?= htmlspecialchars($est['cedula']) ?></td>
                                <td><?= htmlspecialchars($est['nombres']) ?></td>
                                <td><?= htmlspecialchars($est['apellidos']) ?></td>
                                <td><?= htmlspecialchars($est['email']) ?></td>
                                <td><?= htmlspecialchars($est['telefono']) ?></td>
                                <td><?= $est['semestre'] ?>°</td>
                                <td>
                                    <a href="calificaciones.php?id=<?= $est['id'] ?>"
                                       class="btn btn-sm btn-secondary">Ver notas</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>

</body>
</html>
