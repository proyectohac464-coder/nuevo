# Sistema de Gestión de Estudiantes — SGEstudiantil

Sistema web en **PHP 8 + MySQL** para gestionar estudiantes, cursos y calificaciones.

---

## ⚠️ INSTALACIÓN PASO A PASO (XAMPP)

### Paso 1 — Descomprimir en el lugar correcto

Descomprimir `sgestion.zip` **dentro de la carpeta `htdocs`** de XAMPP:

```
C:\xampp\htdocs\sgestion\
```

La estructura debe quedar así:
```
C:\xampp\htdocs\
    sgestion\
        index.php          ← archivo raíz
        dashboard.php
        css\
        includes\
        modules\
        database\
        tests\
```

> ❌ ERROR COMÚN: si ves `Not Found`, es porque la carpeta quedó en:
> `C:\xampp\htdocs\sgestion\sgestion\` (doble carpeta).
> Mueve los archivos un nivel arriba.

### Paso 2 — Iniciar XAMPP

Abrir XAMPP Control Panel y dar clic en **Start** para:
- **Apache**
- **MySQL**

### Paso 3 — Crear la base de datos

1. Abrir el navegador y entrar a: `http://localhost/phpmyadmin`
2. Clic en **"Nueva"** (panel izquierdo)
3. Escribir el nombre: `sgestion` → clic en **"Crear"**
4. Clic en la pestaña **"Importar"**
5. Clic en **"Seleccionar archivo"** → buscar `sgestion\database\sgestion.sql`
6. Clic en **"Continuar"** (botón al fondo de la página)

### Paso 4 — Configurar la conexión

Abrir el archivo `sgestion\includes\config.php` con un editor de texto y verificar:

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');       // dejar vacío si XAMPP no tiene contraseña
define('DB_NAME', 'sgestion');
```

### Paso 5 — Abrir el sistema

Abrir el navegador y entrar a:

```
http://localhost/sgestion/
```

### Credenciales de acceso

| Usuario | Contraseña | Rol |
|---|---|---|
| admin | admin123 | Administrador |
| docente1 | docente123 | Docente |

---

## Páginas del sistema

| URL | Descripción |
|---|---|
| `http://localhost/sgestion/` | Login |
| `http://localhost/sgestion/dashboard.php` | Panel principal |
| `http://localhost/sgestion/modules/estudiantes.php` | Gestión de estudiantes |
| `http://localhost/sgestion/modules/cursos.php` | Gestión de cursos |
| `http://localhost/sgestion/modules/calificaciones.php` | Calificaciones |
| `http://localhost/sgestion/modules/buscar.php` | Búsqueda |
| `http://localhost/sgestion/modules/reporte.php` | Reporte general |

---

## Estructura del proyecto

```
sgestion/
├── index.php               ← Login
├── dashboard.php           ← Panel principal
├── css/
│   └── style.css
├── includes/
│   ├── config.php          ← ⚙️ Editar con tus credenciales
│   ├── db.php
│   ├── auth.php
│   ├── funciones.php
│   ├── navbar.php
│   └── logout.php
├── modules/
│   ├── estudiantes.php
│   ├── cursos.php
│   ├── calificaciones.php
│   ├── buscar.php
│   └── reporte.php
├── tests/
│   └── funciones_test.php
└── database/
    └── sgestion.sql        ← Script de base de datos
```

---

## Requisitos

- XAMPP con PHP 8.0+ y MySQL 5.7+
- Navegador Chrome o Firefox

---

*Proyecto de práctica — IST Tsa'chila | Unidad 9: Calidad de Productos de Software*
