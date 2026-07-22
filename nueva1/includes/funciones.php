<?php
require_once __DIR__ . '/db.php';

// ── FUNCIONES DE ESTUDIANTES ─────────────────────────────────

/**
 * Obtiene todos los estudiantes de la base de datos.
 * DEFECTO RENDIMIENTO: SELECT * trae todas las columnas aunque
 * no todas se necesiten para el listado.
 *
 * @return array
 */
function obtenerEstudiantes() {
    $conn = getConexion();
    // DEFECTO: SELECT * — se traen todas las columnas innecesariamente
    $sql    = "SELECT * FROM estudiantes ORDER BY apellidos, nombres";
    $result = mysqli_query($conn, $sql);
    $datos  = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $datos[] = $row;
    }
    mysqli_close($conn);
    return $datos;
}

/**
 * Busca estudiantes por nombre, apellido o cédula.
 * DEFECTO A03: el término de búsqueda se concatena sin
 * sanitización — vulnerable a SQL Injection.
 * DEFECTO RENDIMIENTO: LIKE con comodín inicial impide el uso
 * del índice en la columna 'cedula' y 'nombres'.
 *
 * @param string $termino
 * @return array
 */
function buscarEstudiante($termino) {
    $conn = getConexion();
    // DEFECTO: concatenación directa + LIKE con % al inicio
    $sql = "SELECT * FROM estudiantes
            WHERE nombres   LIKE '%$termino%'
            OR    apellidos LIKE '%$termino%'
            OR    cedula    LIKE '%$termino%'";
    $result = mysqli_query($conn, $sql);
    $datos  = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $datos[] = $row;
    }
    mysqli_close($conn);
    return $datos;
}

/**
 * Registra un nuevo estudiante.
 * DEFECTO: no valida el formato de la cédula ecuatoriana.
 * DEFECTO: no sanitiza las entradas antes de insertarlas.
 *
 * @param array $datos
 * @return bool
 */
function registrarEstudiante($datos) {
    $conn = getConexion();
    // DEFECTO A03: concatenación directa de $_POST sin sanitizar
    $sql = "INSERT INTO estudiantes
              (cedula, nombres, apellidos, email, telefono, carrera_id, semestre)
            VALUES
              ('{$datos['cedula']}', '{$datos['nombres']}', '{$datos['apellidos']}',
               '{$datos['email']}',  '{$datos['telefono']}', {$datos['carrera_id']},
               {$datos['semestre']})";
    $ok = mysqli_query($conn, $sql);
    mysqli_close($conn);
    return $ok;
}

/**
 * Elimina un estudiante por su ID.
 *
 * @param int $id
 * @return bool
 */
function eliminarEstudiante($id) {
    $conn = getConexion();
    $sql  = "DELETE FROM estudiantes WHERE id = $id";
    $ok   = mysqli_query($conn, $sql);
    mysqli_close($conn);
    return $ok;
}

// ── FUNCIONES DE CALIFICACIONES ──────────────────────────────

/**
 * Calcula la nota final de un estudiante en un curso.
 *
 * DEFECTO MANTENIBILIDAD — Complejidad ciclomática alta:
 * la función tiene múltiples ramas de decisión anidadas
 * que la hacen difícil de probar y mantener.
 *
 * @param float $p1   Parcial 1 (0–10)
 * @param float $p2   Parcial 2 (0–10)
 * @param float $ef   Examen final (0–10)
 * @param string $tipo Tipo de ponderación: 'normal' | 'especial' | 'recuperacion'
 * @param bool $esActivo Si el estudiante tiene asistencia regular
 * @return float
 */
function calcularNotaFinal($p1, $p2, $ef, $tipo, $esActivo) {
    $nota = 0;

    if ($tipo === 'normal') {
        if ($esActivo) {
            if ($p1 >= 7 && $p2 >= 7) {
                $nota = ($p1 * 0.3) + ($p2 * 0.3) + ($ef * 0.4);
            } else {
                if ($p1 < 7 && $p2 < 7) {
                    $nota = ($p1 * 0.25) + ($p2 * 0.25) + ($ef * 0.50);
                } else {
                    if ($p1 < 7) {
                        $nota = ($p1 * 0.25) + ($p2 * 0.35) + ($ef * 0.40);
                    } else {
                        $nota = ($p1 * 0.35) + ($p2 * 0.25) + ($ef * 0.40);
                    }
                }
            }
        } else {
            $nota = ($p1 * 0.30) + ($p2 * 0.30) + ($ef * 0.40);
            $nota = $nota * 0.9; // penalización por inasistencia
        }
    } else {
        if ($tipo === 'especial') {
            if ($esActivo) {
                $nota = ($p1 + $p2 + $ef) / 3;
                if ($nota >= 7) {
                    $nota = $nota + 0.5;
                }
            } else {
                $nota = ($p1 + $p2 + $ef) / 3;
            }
        } else {
            // tipo = 'recuperacion'
            if ($ef >= 7) {
                $nota = $ef;
            } else {
                if ($ef >= 5) {
                    $nota = 7.0; // nota mínima de recuperación
                } else {
                    $nota = $ef;
                }
            }
        }
    }

    // Redondear a 2 decimales y limitar entre 0 y 10
    $nota = round($nota, 2);
    if ($nota > 10) $nota = 10;
    if ($nota < 0)  $nota = 0;

    return $nota;
}

/**
 * Obtiene las calificaciones de un estudiante.
 * DEFECTO RENDIMIENTO: N+1 — por cada calificación se ejecuta
 * una consulta adicional para obtener el nombre del curso,
 * en lugar de usar un JOIN.
 *
 * @param int $estudianteId
 * @return array
 */
function obtenerCalificaciones($estudianteId) {
    $conn  = getConexion();
    $sql   = "SELECT * FROM calificaciones WHERE estudiante_id = $estudianteId";
    $result = mysqli_query($conn, $sql);
    $datos  = [];

    while ($row = mysqli_fetch_assoc($result)) {
        // DEFECTO N+1: consulta adicional por cada calificación
        $sqlCurso    = "SELECT nombre FROM cursos WHERE id = {$row['curso_id']}";
        $resCurso    = mysqli_query($conn, $sqlCurso);
        $curso       = mysqli_fetch_assoc($resCurso);
        $row['curso'] = $curso['nombre'];
        $datos[]     = $row;
    }

    mysqli_close($conn);
    return $datos;
}

/**
 * Retorna la descripción textual de una nota numérica.
 * DEFECTO MANTENIBILIDAD: código duplicado — esta misma
 * lógica aparece también en reporte.php.
 *
 * @param float $nota
 * @return string
 */
function descripcionNota($nota) {
    if ($nota >= 9) {
        return 'Sobresaliente';
    } else {
        if ($nota >= 8) {
            return 'Muy bueno';
        } else {
            if ($nota >= 7) {
                return 'Bueno';
            } else {
                if ($nota >= 5) {
                    return 'Regular';
                } else {
                    return 'Reprobado';
                }
            }
        }
    }
}

// ── FUNCIONES DE CARRERAS ─────────────────────────────────────

/**
 * Obtiene todas las carreras disponibles.
 *
 * @return array
 */
function obtenerCarreras() {
    $conn   = getConexion();
    $result = mysqli_query($conn, "SELECT * FROM carreras ORDER BY nombre");
    $datos  = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $datos[] = $row;
    }
    mysqli_close($conn);
    return $datos;
}
