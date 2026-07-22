<?php
require_once 'includes/auth.php';

// Si ya tiene sesión activa, redirigir al dashboard
if (session_status() === PHP_SESSION_NONE) session_start();
if (isset($_SESSION['usuario_id'])) {
    header('Location: dashboard.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario  = $_POST['usuario']  ?? '';
    $password = $_POST['password'] ?? '';

    if (!empty($usuario) && !empty($password)) {
        $user = login($usuario, $password);
        if ($user) {
            header('Location: dashboard.php');
            exit;
        } else {
            $error = 'Usuario o contraseña incorrectos.';
        }
    } else {
        $error = 'Por favor ingrese usuario y contraseña.';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SG Estudiantil — Iniciar Sesión</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="login-body">

<div class="login-container">
    <div class="login-card">
        <div class="login-header">
            <h1>SG Estudiantil</h1>
            <p>Sistema de Gestión de Estudiantes</p>

        </div>

        <?php if ($error): ?>
            <div class="alert alert-error"><?= $error ?></div>
        <?php endif; ?>

        <form method="POST" action="index.php">
            <div class="form-group">
                <label for="usuario">Usuario</label>
                <input type="text"
                       id="usuario"
                       name="usuario"
                       placeholder="Ingrese su usuario"
                       value="<?= htmlspecialchars($_POST['usuario'] ?? '') ?>"
                       required>
            </div>

            <div class="form-group">
                <label for="password">Contraseña</label>
                <!-- DEFECTO: campo de tipo text en lugar de password -->
                <input type="text"
                       id="password"
                       name="password"
                       placeholder="Ingrese su contraseña"
                       required>
            </div>

            <button type="submit" class="btn btn-primary btn-block">
                Iniciar Sesión
            </button>
        </form>

        <div class="login-footer">
            <small>v1.0.0 &mdash; &copy; 2024</small>
        </div>
    </div>
</div>

</body>
</html>
