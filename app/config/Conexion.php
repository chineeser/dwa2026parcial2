<?php
/**
 * Clase de conexión a la base de datos usando PDO
 * Patrón Singleton para una única instancia de conexión
 */

require_once __DIR__ . '/configuracion.php';

class Conexion {
    private static $instancia = null;
    private $conexion;
    
    /**
     * Constructor privado para evitar instanciación directa
     */
    private function __construct() {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
            
            $opciones = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
                PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES " . DB_CHARSET
            ];
            
            $this->conexion = new PDO($dsn, DB_USER, DB_PASS, $opciones);
            
        } catch (PDOException $e) {
            if (MOSTRAR_ERRORES) {
                die("Error de conexión: " . $e->getMessage());
            } else {
                die("Error de conexión a la base de datos. Por favor, contacte al administrador.");
            }
        }
    }
    
    /**
     * Obtiene la instancia única de la conexión (Singleton)
     * @return Conexion
     */
    public static function obtenerInstancia() {
        if (self::$instancia === null) {
            self::$instancia = new self();
        }
        return self::$instancia;
    }
    
    /**
     * Obtiene el objeto PDO de conexión
     * @return PDO
     */
    public function obtenerConexion() {
        return $this->conexion;
    }
    
    /**
     * Evita la clonación del objeto
     */
    private function __clone() {}
    
    /**
     * Evita la deserialización del objeto
     */
    public function __wakeup() {
        throw new Exception("No se puede deserializar un singleton");
    }
}
