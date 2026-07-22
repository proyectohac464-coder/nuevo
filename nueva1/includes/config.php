<?php
// ============================================================
// Configuración del sistema SGEstudiantil
// IST Tsa'chila — Editar estas constantes según el entorno
// ============================================================

// Conexión a la base de datos
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');           // DEFECTO: contraseña vacía en producción
define('DB_NAME', 'sgestion');
define('DB_CHARSET', 'utf8mb4');

// Configuración general
define('SITE_NAME', 'SGEstudiantil');
define('SITE_URL',  'http://localhost/sgestion');
define('VERSION',   '1.0.0');

// Sesión
define('SESSION_TIMEOUT', 3600); // 1 hora en segundos

// Paginación
define('REGISTROS_POR_PAGINA', 10);
