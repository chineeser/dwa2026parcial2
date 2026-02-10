<?php
/**
 * Configuración de conexión a la base de datos
 * Sistema de Registro Operatorio
 */

// Configuración de la base de datos
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'ug_2026parcial2_registro_operatorio');
define('DB_CHARSET', 'utf8mb4');

// Configuración de la aplicación
define('APP_NAME', 'Sistema de Registro Operatorio');
define('APP_VERSION', '1.0.0');
define('BASE_URL', 'http://localhost/dwa2026parcial2/public/');

// Configuración de zona horaria
date_default_timezone_set('America/Guayaquil');

// Configuración de errores (cambiar a false en producción)
define('MOSTRAR_ERRORES', true);

if (MOSTRAR_ERRORES) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}
