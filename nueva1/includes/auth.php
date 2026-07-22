<?php
require_once __DIR__ . '/db.php';

/**
 * Intenta autenticar al usuario con usuario y contraseña.
 *
 * DEFECTO A03 — Inyección SQL: la contraseña se concatena
 *   directamente en la consulta SQL sin sanitización.
 * DEFECTO A02 — Fallos criptográficos: la contraseña se
 *   compara en texto plano en lugar de usar password_verify().
 * DEFECTO A07 — Sin límite de intentos de inicio de sesión.
 *
 * @param string $usuario
 * @param string $password
 * @return array|false  Datos del usuario o false si falla
 */
function login($usuario, $password) {
    $conn = getConexion();

    // DEFECTO A03: concatenación directa — vulnerable a SQL Injection
    $sql = "SELECT * FROM usuarios
            WHERE usuario = '$usuario'
            AND   password = '$password'
            AND   activo = 1";

    $result = mysqli_query($conn, $sql);

    if ($result && mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);

        // DEFECTO A01: no se regenera el ID de sesión tras login
        session_start();
        $_SESSION['usuario_id']  = $user['id'];
        $_SESSION['usuario']     = $user['usuario'];
        $_SESSION['nombre']      = $user['nombre'];
        $_SESSION['rol']         = $user['rol'];

        mysqli_close($conn);
        return $user;
    }

    mysqli_close($conn);
    return false;
}

/**
 * Verifica que exista una sesión activa.
 * DEFECTO A01: no verifica el tiempo de expiración de la sesión.
 */
function verificarSesion() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    if (!isset($_SESSION['usuario_id'])) {
        header('Location: ../index.php');
        exit;
    }
}

/**
 * Cierra la sesión del usuario actual.
 */
function logout() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    session_destroy();
    header('Location: ../index.php');
    exit;
}

/**
 * Retorna true si el usuario tiene rol de administrador.
 */
function esAdmin() {
    return isset($_SESSION['rol']) && $_SESSION['rol'] === 'admin';
}
