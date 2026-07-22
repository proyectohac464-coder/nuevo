<?php
if (session_status() === PHP_SESSION_NONE) session_start();
// Ruta base del proyecto — funciona desde cualquier subdirectorio
$base = '/sgestion';
?>
<nav class="navbar">
    <div class="navbar-brand">
        <a href="<?= $base ?>/dashboard.php">SGEstudiantil</a>
    </div>
    <ul class="navbar-menu">
        <li><a href="<?= $base ?>/modules/estudiantes.php">Estudiantes</a></li>
        <li><a href="<?= $base ?>/modules/cursos.php">Cursos</a></li>
        <li><a href="<?= $base ?>/modules/calificaciones.php">Calificaciones</a></li>
        <li><a href="<?= $base ?>/modules/buscar.php">Buscar</a></li>
        <li><a href="<?= $base ?>/modules/reporte.php">Reportes</a></li>
    </ul>
    <div class="navbar-user">
        <span><?= htmlspecialchars($_SESSION['nombre'] ?? 'Usuario') ?></span>
        <a href="<?= $base ?>/includes/logout.php" class="btn btn-sm btn-danger">Salir</a>
    </div>
</nav>
