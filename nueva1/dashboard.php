<?php
require_once 'includes/auth.php';
require_once 'includes/funciones.php';
verificarSesion();

// Contadores para el panel — DEFECTO N+1: múltiples consultas
// individuales en lugar de una sola consulta con COUNT
$conn = getConexion();

$totalEstudiantes = mysqli_fetch_row(
    mysqli_query($conn, "SELECT COUNT(*) FROM estudiantes WHERE activo = 1")
)[0];

$totalCursos = mysqli_fetch_row(
    mysqli_query($conn, "SELECT COUNT(*) FROM cursos")
)[0];

$totalDocentes = mysqli_fetch_row(
    mysqli_query($conn, "SELECT COUNT(*) FROM usuarios WHERE rol = 'docente'")
)[0];

$totalCarreras = mysqli_fetch_row(
    mysqli_query($conn, "SELECT COUNT(*) FROM carreras")
)[0];

mysqli_close($conn);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Dashboard — SGEstudiantil</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php include 'includes/navbar.php'; ?>

<div class="main-container">
    <div class="page-header">
        <h2>Panel Principal</h2>
        <p>Bienvenido, <strong><?= htmlspecialchars($_SESSION['nombre']) ?></strong>
           &mdash; Rol: <?= htmlspecialchars($_SESSION['rol']) ?></p>
    </div>

    <!-- Tarjetas de resumen -->
    <div class="cards-grid">
        <div class="card card-blue">
            <div class="card-number"><?= $totalEstudiantes ?></div>
            <div class="card-label">Estudiantes activos</div>
        </div>
        <div class="card card-green">
            <div class="card-number"><?= $totalCursos ?></div>
            <div class="card-label">Cursos</div>
        </div>
        <div class="card card-orange">
            <div class="card-number"><?= $totalDocentes ?></div>
            <div class="card-label">Docentes</div>
        </div>
        <div class="card card-purple">
            <div class="card-number"><?= $totalCarreras ?></div>
            <div class="card-label">Carreras</div>
        </div>
    </div>

    <!-- Accesos rápidos -->
    <div class="section">
        <h3>Accesos rápidos</h3>
        <div class="btn-group">
            <a href="modules/estudiantes.php" class="btn btn-primary">Gestionar Estudiantes</a>
            <a href="modules/cursos.php"       class="btn btn-secondary">Gestionar Cursos</a>
            <a href="modules/buscar.php"        class="btn btn-secondary">Buscar Estudiante</a>
            <a href="modules/reporte.php"       class="btn btn-secondary">Ver Reporte</a>
        </div>
    </div>
</div>

</body>
</html>
