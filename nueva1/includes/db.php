<?php
require_once __DIR__ . '/config.php';

/**
 * Retorna una conexión MySQLi a la base de datos.
 * DEFECTO RENDIMIENTO: se crea una nueva conexión en cada llamada
 * en lugar de reutilizar una conexión persistente.
 */
function getConexion() {
    // DEFECTO: nueva conexión por cada llamada (sin singleton)
    $conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

    if (!$conn) {
        // DEFECTO SEGURIDAD: expone detalles internos del error al usuario
        die("Error de conexión: " . mysqli_connect_error());
    }

    mysqli_set_charset($conn, DB_CHARSET);
    return $conn;
}
