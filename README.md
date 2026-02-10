# Sistema de Registro Operatorio

![PHP](https://img.shields.io/badge/PHP-8.0+-777BB4?style=flat-square&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8.0+-4479A1?style=flat-square&logo=mysql&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-7952B3?style=flat-square&logo=bootstrap&logoColor=white)
![License](https://img.shields.io/badge/License-MIT-green?style=flat-square)

## 📋 Descripción

Sistema web desarrollado en PHP con MySQL para la gestión de notas operatorias médicas. Permite registrar, visualizar, editar y eliminar información de procedimientos quirúrgicos de manera estructurada y dinámica.

**Proyecto desarrollado para:**  
Universidad de Guayaquil - Carrera de Ingeniería en Sistemas Computacionales
Desarrollo de Aplicaciones Web - Segundo Parcial 2026

## 🚀 Características

- ✅ CRUD completo (Crear, Leer, Actualizar, Eliminar)
- ✅ Arquitectura MVC (Modelo-Vista-Controlador)
- ✅ Conexión segura a MySQL con PDO
- ✅ Validaciones en Frontend (HTML5 + JavaScript)
- ✅ Validaciones en Backend (PHP)
- ✅ Interfaz moderna con template Mazer
- ✅ Diseño responsive (Bootstrap 5)
- ✅ Reportes con estadísticas
- ✅ Función de búsqueda
- ✅ Eliminación lógica de registros

## 📁 Estructura del Proyecto

```
dwa2026parcial2/
├── app/
│   ├── config/
│   │   ├── configuracion.php     # Configuración de la aplicación
│   │   └── Conexion.php          # Clase de conexión a BD (Singleton)
│   ├── controllers/
│   │   └── NotaOperatoriaControlador.php  # Controlador principal
│   ├── models/
│   │   └── NotaOperatoria.php    # Modelo de datos
│   └── views/
│       ├── plantillas/
│       │   ├── encabezado.php    # Header y navegación
│       │   └── pie.php           # Footer y scripts
│       ├── inicio.php            # Dashboard principal
│       ├── listar.php            # Listado de registros
│       ├── formulario.php        # Formulario crear/editar
│       ├── ver.php               # Detalle de registro
│       └── reporte.php           # Reporte con estadísticas
├── database/
│   └── database.sql              # Script de base de datos
├── public/
│   ├── css/
│   │   └── estilos.css           # Estilos personalizados
│   ├── js/
│   │   ├── aplicacion.js         # Funciones generales
│   │   └── validaciones.js       # Validaciones del cliente
│   └── index.php                 # Punto de entrada
└── README.md                     # Este archivo
```

## 🛠️ Requisitos del Sistema

- **PHP** >= 8.0
- **MySQL** >= 5.7 o MariaDB >= 10.3
- **Servidor Web**: Apache (con mod_rewrite) o Nginx
- **Extensiones PHP**: PDO, pdo_mysql

## ⚙️ Instalación

### 1. Clonar el repositorio

```bash
git clone https://github.com/chineeser/dwa2026parcial2.git
cd dwa2026parcial2
```

### 2. Crear la base de datos

Ejecutar el script SQL en MySQL/MariaDB:

```bash
mysql -u root -p < database/database.sql
```

O importar desde phpMyAdmin:
1. Abrir phpMyAdmin
2. Crear nueva base de datos: `ug_2026parcial2_registro_operatorio`
3. Importar archivo: `database/database.sql`

### 3. Configurar la conexión

Editar el archivo `app/config/configuracion.php`:

```php
define('DB_HOST', 'localhost');     // Servidor de base de datos
define('DB_USER', 'root');          // Usuario de MySQL
define('DB_PASS', '');              // Contraseña de MySQL
define('DB_NAME', 'ug_2026parcial2_registro_operatorio'); // Nombre de la BD
```

### 4. Configurar el servidor web

#### Opción A: XAMPP/WAMP
1. Copiar el proyecto a la carpeta `htdocs` (XAMPP) o `www` (WAMP)
2. Acceder desde: `http://localhost/dwa2026parcial2/public/`

#### Opción B: PHP Built-in Server
```bash
cd public
php -S localhost:8000
```
Acceder desde: `http://localhost:8000/`

## 📱 Uso del Sistema

### Navegación Principal

| Sección | Descripción |
|---------|-------------|
| **Inicio** | Dashboard con estadísticas y últimos registros |
| **Listar Registros** | Tabla con todas las notas operatorias |
| **Nuevo Registro** | Formulario para crear nueva nota |
| **Reporte** | Estadísticas y reporte completo |

### Operaciones CRUD

- **Crear**: Clic en "Nuevo Registro" → Llenar formulario → Guardar
- **Leer**: Clic en el ícono 👁️ para ver detalle completo
- **Actualizar**: Clic en el ícono ✏️ para editar
- **Eliminar**: Clic en el ícono 🗑️ → Confirmar eliminación

## 📊 Modelo de Datos

### Tabla: `notasOperatorias`

| Campo | Tipo | Descripción |
|-------|------|-------------|
| `id` | INT | Identificador único (auto-increment) |
| `nombrePaciente` | VARCHAR(150) | Nombre completo del paciente |
| `identificacionPaciente` | VARCHAR(20) | Cédula o pasaporte |
| `edad` | INT | Edad en años |
| `sexo` | ENUM | Masculino, Femenino, Otro |
| `tipoProcedimiento` | VARCHAR(100) | Tipo de cirugía realizada |
| `diagnosticoPreoperatorio` | TEXT | Diagnóstico previo |
| `diagnosticoPostoperatorio` | TEXT | Diagnóstico posterior |
| `notaOperatoria` | TEXT | Descripción del procedimiento |
| `hallazgos` | TEXT | Hallazgos durante la operación |
| `fechaRegistro` | DATETIME | Fecha de creación |
| `fechaActualizacion` | DATETIME | Fecha de última modificación |
| `estado` | TINYINT | 1=Activo, 0=Eliminado |

## 🎨 Tecnologías Utilizadas

### Backend
- **PHP 8**: Lenguaje del lado del servidor
- **PDO**: Capa de abstracción para base de datos
- **MySQL**: Sistema gestor de base de datos

### Frontend
- **HTML5**: Estructura de las páginas
- **CSS3**: Estilos personalizados
- **JavaScript**: Validaciones y funcionalidad
- **Bootstrap 5.3**: Framework CSS responsive
- **Bootstrap Icons**: Iconografía
- **Material Symbols**: Iconos de Google

### Template
- **Mazer**: [https://zuramai.github.io/mazer/](https://zuramai.github.io/mazer/)

## ✅ Validaciones Implementadas

### Frontend (JavaScript)
- Campos requeridos no vacíos
- Validación de formato de identificación
- Rango de edad válido (0-150)
- Nombre con al menos 3 caracteres
- Solo letras y espacios en nombres

### Backend (PHP)
- Sanitización de datos de entrada
- Validación de tipos de datos
- Verificación de valores permitidos en ENUM
- Protección contra SQL Injection (PDO)
- Escape de caracteres especiales (XSS)

## 📝 Tipos de Procedimientos

- Cirugía menor
- Cirugía mayor
- Laparoscopia
- Litotripcia
- Histerectomía

## 🔒 Seguridad

- Consultas preparadas (PDO) para prevenir SQL Injection
- Sanitización de entrada con `htmlspecialchars()`
- Validación de datos en cliente y servidor
- Eliminación lógica (soft delete)
- Escape de datos en vistas

## 👨‍💻 Autor

Luis Alberto Sánchez Herrera  
Universidad de Guayaquil  
Facultad de Ciencias Matemáticas y Físicas  
Carrera de Ingeniería en Sistemas Computacionales
Malla de Actualización Curricular
Proyecto de Segundo Parcial

## 📄 Licencia

Este proyecto está bajo la Licencia MIT. Ver el archivo [LICENSE](LICENSE) para más detalles.

## 🙏 Agradecimientos

- Universidad de Guayaquil
- Docente de Desarrollo de Aplicaciones Web
- [Mazer Admin Template](https://zuramai.github.io/mazer/)
- [Bootstrap](https://getbootstrap.com/)
- [PHP.net](https://www.php.net/)

---

⭐ **¡Si te fue útil este proyecto, dale una estrella en GitHub!** ⭐
