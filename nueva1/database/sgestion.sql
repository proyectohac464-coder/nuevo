-- ============================================================
-- Base de datos: sgestion
-- Sistema de Gestión de Estudiantes — IST Tsa'chila
-- ============================================================

CREATE DATABASE IF NOT EXISTS sgestion
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_spanish_ci;

USE sgestion;

-- ── USUARIOS DEL SISTEMA ─────────────────────────────────────
CREATE TABLE IF NOT EXISTS usuarios (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    usuario     VARCHAR(50)  NOT NULL UNIQUE,
    password    VARCHAR(255) NOT NULL,
    nombre      VARCHAR(100) NOT NULL,
    rol         ENUM('admin','docente') NOT NULL DEFAULT 'docente',
    activo      TINYINT(1) NOT NULL DEFAULT 1,
    creado_en   TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ── CARRERAS ─────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS carreras (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    nombre      VARCHAR(100) NOT NULL,
    codigo      VARCHAR(10)  NOT NULL UNIQUE,
    descripcion TEXT
);

-- ── CURSOS ───────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS cursos (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    nombre      VARCHAR(100) NOT NULL,
    codigo      VARCHAR(10)  NOT NULL UNIQUE,
    creditos    INT NOT NULL DEFAULT 3,
    carrera_id  INT,
    docente_id  INT,
    FOREIGN KEY (carrera_id) REFERENCES carreras(id),
    FOREIGN KEY (docente_id) REFERENCES usuarios(id)
);

-- ── ESTUDIANTES ──────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS estudiantes (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    cedula      VARCHAR(10)  NOT NULL UNIQUE,
    nombres     VARCHAR(100) NOT NULL,
    apellidos   VARCHAR(100) NOT NULL,
    email       VARCHAR(150),
    telefono    VARCHAR(15),
    carrera_id  INT,
    semestre    INT NOT NULL DEFAULT 1,
    activo      TINYINT(1) NOT NULL DEFAULT 1,
    creado_en   TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (carrera_id) REFERENCES carreras(id)
);

-- ── CALIFICACIONES ───────────────────────────────────────────
CREATE TABLE IF NOT EXISTS calificaciones (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    estudiante_id   INT NOT NULL,
    curso_id        INT NOT NULL,
    parcial1        DECIMAL(4,2) DEFAULT 0,
    parcial2        DECIMAL(4,2) DEFAULT 0,
    examen_final    DECIMAL(4,2) DEFAULT 0,
    nota_final      DECIMAL(4,2) DEFAULT 0,
    periodo         VARCHAR(20) NOT NULL,
    FOREIGN KEY (estudiante_id) REFERENCES estudiantes(id),
    FOREIGN KEY (curso_id)      REFERENCES cursos(id)
);

-- ── DATOS DE PRUEBA ──────────────────────────────────────────

-- Usuarios (contraseñas en texto plano — defecto intencional A02)
INSERT INTO usuarios (usuario, password, nombre, rol) VALUES
('admin',    'admin123',    'Administrador del Sistema', 'admin'),
('docente1', 'docente123',  'Carlos Andrade',            'docente'),
('docente2', 'pass456',     'María Villacís',            'docente');

-- Carreras
INSERT INTO carreras (nombre, codigo, descripcion) VALUES
('Tecnología en Desarrollo de Software', 'TDS', 'Carrera de desarrollo de software'),
('Tecnología en Redes y Comunicaciones',  'TRC', 'Carrera de redes y telecomunicaciones'),
('Tecnología en Electrónica',             'TE',  'Carrera de electrónica industrial');

-- Cursos
INSERT INTO cursos (nombre, codigo, creditos, carrera_id, docente_id) VALUES
('Programación Orientada a Objetos', 'POO101', 4, 1, 2),
('Base de Datos Avanzadas',          'BDA201', 3, 1, 2),
('Seguridad Informática',            'SEG301', 3, 1, 3),
('Redes de Computadoras',            'RED101', 4, 2, 3),
('Circuitos Digitales',              'CIR101', 4, 3, 2);

-- Estudiantes
INSERT INTO estudiantes (cedula, nombres, apellidos, email, telefono, carrera_id, semestre) VALUES
('1712345678', 'Ana',      'García Torres',    'ana.garcia@ist.edu.ec',    '0991234567', 1, 3),
('1798765432', 'Luis',     'Morales Vega',     'luis.morales@ist.edu.ec',  '0987654321', 1, 3),
('1756789012', 'Patricia', 'Suárez León',      'patricia.suarez@ist.edu.ec','0976543210', 2, 2),
('1734567890', 'Roberto',  'Chávez Díaz',      'roberto.chavez@ist.edu.ec', '0965432109', 2, 2),
('1723456789', 'Sofía',    'Benítez Mora',     'sofia.benitez@ist.edu.ec',  '0954321098', 3, 4),
('1745678901', 'Diego',    'Acosta Paredes',   'diego.acosta@ist.edu.ec',   '0943210987', 1, 1),
('1767890123', 'Lucía',    'Ramírez Castro',   'lucia.ramirez@ist.edu.ec',  '0932109876', 3, 5),
('1789012345', 'Marcos',   'Herrera Quispe',   'marcos.herrera@ist.edu.ec', '0921098765', 1, 2);

-- Calificaciones
INSERT INTO calificaciones (estudiante_id, curso_id, parcial1, parcial2, examen_final, nota_final, periodo) VALUES
(1, 1, 8.50, 9.00, 8.75, 8.75, '2024-A'),
(1, 2, 7.00, 8.00, 7.50, 7.50, '2024-A'),
(2, 1, 6.50, 7.00, 5.00, 6.17, '2024-A'),
(2, 2, 9.00, 8.50, 9.50, 9.00, '2024-A'),
(3, 3, 7.50, 8.00, 8.50, 8.00, '2024-A'),
(4, 4, 5.00, 6.00, 4.50, 5.17, '2024-A'),
(5, 5, 9.50, 9.00, 9.75, 9.42, '2024-A'),
(6, 1, 8.00, 7.50, 8.25, 7.92, '2024-A');
