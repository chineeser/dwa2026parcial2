<?php
/**
 * Modelo: NotaOperatoria
 * Gestiona las operaciones CRUD para las notas operatorias
 */

require_once __DIR__ . '/../config/Conexion.php';

class NotaOperatoria {
    private $db;
    private $tabla = 'notasOperatorias';
    
    // Propiedades del modelo
    public $id;
    public $nombrePaciente;
    public $identificacionPaciente;
    public $edad;
    public $sexo;
    public $tipoProcedimiento;
    public $diagnosticoPreoperatorio;
    public $diagnosticoPostoperatorio;
    public $notaOperatoria;
    public $hallazgos;
    public $fechaRegistro;
    public $fechaActualizacion;
    public $estado;
    
    /**
     * Constructor - Inicializa la conexión a la base de datos
     */
    public function __construct() {
        $this->db = Conexion::obtenerInstancia()->obtenerConexion();
    }
    
    /**
     * Obtiene todas las notas operatorias activas
     * @return array
     */
    public function obtenerTodas() {
        try {
            $consulta = "SELECT * FROM {$this->tabla} WHERE estado = 1 ORDER BY fechaRegistro DESC";
            $stmt = $this->db->prepare($consulta);
            $stmt->execute();
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            return [];
        }
    }
    
    /**
     * Obtiene una nota operatoria por su ID
     * @param int $id
     * @return array|false
     */
    public function obtenerPorId($id) {
        try {
            $consulta = "SELECT * FROM {$this->tabla} WHERE id = :id AND estado = 1";
            $stmt = $this->db->prepare($consulta);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetch();
        } catch (PDOException $e) {
            return false;
        }
    }
    
    /**
     * Busca notas operatorias por nombre o identificación del paciente
     * @param string $termino
     * @return array
     */
    public function buscar($termino) {
        try {
            $terminoBusqueda = "%{$termino}%";
            $consulta = "SELECT * FROM {$this->tabla} 
                        WHERE estado = 1 
                        AND (nombrePaciente LIKE :termino OR identificacionPaciente LIKE :termino2)
                        ORDER BY fechaRegistro DESC";
            $stmt = $this->db->prepare($consulta);
            $stmt->bindParam(':termino', $terminoBusqueda, PDO::PARAM_STR);
            $stmt->bindParam(':termino2', $terminoBusqueda, PDO::PARAM_STR);
            $stmt->execute();
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            return [];
        }
    }
    
    /**
     * Crea una nueva nota operatoria
     * @param array $datos
     * @return array Resultado de la operación
     */
    public function crear($datos) {
        try {
            // Validación en backend
            $errores = $this->validarDatos($datos);
            if (!empty($errores)) {
                return ['exito' => false, 'errores' => $errores];
            }
            
            $consulta = "INSERT INTO {$this->tabla} 
                        (nombrePaciente, identificacionPaciente, edad, sexo, tipoProcedimiento, 
                         diagnosticoPreoperatorio, diagnosticoPostoperatorio, notaOperatoria, hallazgos) 
                        VALUES 
                        (:nombrePaciente, :identificacionPaciente, :edad, :sexo, :tipoProcedimiento,
                         :diagnosticoPreoperatorio, :diagnosticoPostoperatorio, :notaOperatoria, :hallazgos)";
            
            $stmt = $this->db->prepare($consulta);
            
            $stmt->bindParam(':nombrePaciente', $datos['nombrePaciente'], PDO::PARAM_STR);
            $stmt->bindParam(':identificacionPaciente', $datos['identificacionPaciente'], PDO::PARAM_STR);
            $stmt->bindParam(':edad', $datos['edad'], PDO::PARAM_INT);
            $stmt->bindParam(':sexo', $datos['sexo'], PDO::PARAM_STR);
            $stmt->bindParam(':tipoProcedimiento', $datos['tipoProcedimiento'], PDO::PARAM_STR);
            $stmt->bindParam(':diagnosticoPreoperatorio', $datos['diagnosticoPreoperatorio'], PDO::PARAM_STR);
            $stmt->bindParam(':diagnosticoPostoperatorio', $datos['diagnosticoPostoperatorio'], PDO::PARAM_STR);
            $stmt->bindParam(':notaOperatoria', $datos['notaOperatoria'], PDO::PARAM_STR);
            $stmt->bindParam(':hallazgos', $datos['hallazgos'], PDO::PARAM_STR);
            
            $stmt->execute();
            
            return [
                'exito' => true, 
                'mensaje' => 'Nota operatoria registrada correctamente',
                'id' => $this->db->lastInsertId()
            ];
            
        } catch (PDOException $e) {
            return ['exito' => false, 'errores' => ['Error al guardar: ' . $e->getMessage()]];
        }
    }
    
    /**
     * Actualiza una nota operatoria existente
     * @param int $id
     * @param array $datos
     * @return array Resultado de la operación
     */
    public function actualizar($id, $datos) {
        try {
            // Validación en backend
            $errores = $this->validarDatos($datos);
            if (!empty($errores)) {
                return ['exito' => false, 'errores' => $errores];
            }
            
            $consulta = "UPDATE {$this->tabla} SET 
                        nombrePaciente = :nombrePaciente,
                        identificacionPaciente = :identificacionPaciente,
                        edad = :edad,
                        sexo = :sexo,
                        tipoProcedimiento = :tipoProcedimiento,
                        diagnosticoPreoperatorio = :diagnosticoPreoperatorio,
                        diagnosticoPostoperatorio = :diagnosticoPostoperatorio,
                        notaOperatoria = :notaOperatoria,
                        hallazgos = :hallazgos
                        WHERE id = :id AND estado = 1";
            
            $stmt = $this->db->prepare($consulta);
            
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->bindParam(':nombrePaciente', $datos['nombrePaciente'], PDO::PARAM_STR);
            $stmt->bindParam(':identificacionPaciente', $datos['identificacionPaciente'], PDO::PARAM_STR);
            $stmt->bindParam(':edad', $datos['edad'], PDO::PARAM_INT);
            $stmt->bindParam(':sexo', $datos['sexo'], PDO::PARAM_STR);
            $stmt->bindParam(':tipoProcedimiento', $datos['tipoProcedimiento'], PDO::PARAM_STR);
            $stmt->bindParam(':diagnosticoPreoperatorio', $datos['diagnosticoPreoperatorio'], PDO::PARAM_STR);
            $stmt->bindParam(':diagnosticoPostoperatorio', $datos['diagnosticoPostoperatorio'], PDO::PARAM_STR);
            $stmt->bindParam(':notaOperatoria', $datos['notaOperatoria'], PDO::PARAM_STR);
            $stmt->bindParam(':hallazgos', $datos['hallazgos'], PDO::PARAM_STR);
            
            $stmt->execute();
            
            return [
                'exito' => true, 
                'mensaje' => 'Nota operatoria actualizada correctamente'
            ];
            
        } catch (PDOException $e) {
            return ['exito' => false, 'errores' => ['Error al actualizar: ' . $e->getMessage()]];
        }
    }
    
    /**
     * Elimina (desactiva) una nota operatoria (eliminación lógica)
     * @param int $id
     * @return array Resultado de la operación
     */
    public function eliminar($id) {
        try {
            $consulta = "UPDATE {$this->tabla} SET estado = 0 WHERE id = :id";
            $stmt = $this->db->prepare($consulta);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            
            if ($stmt->rowCount() > 0) {
                return ['exito' => true, 'mensaje' => 'Nota operatoria eliminada correctamente'];
            } else {
                return ['exito' => false, 'errores' => ['No se encontró el registro a eliminar']];
            }
            
        } catch (PDOException $e) {
            return ['exito' => false, 'errores' => ['Error al eliminar: ' . $e->getMessage()]];
        }
    }
    
    /**
     * Cuenta el total de registros activos
     * @return int
     */
    public function contarRegistros() {
        try {
            $consulta = "SELECT COUNT(*) as total FROM {$this->tabla} WHERE estado = 1";
            $stmt = $this->db->prepare($consulta);
            $stmt->execute();
            $resultado = $stmt->fetch();
            return $resultado['total'];
        } catch (PDOException $e) {
            return 0;
        }
    }
    
    /**
     * Obtiene estadísticas por tipo de procedimiento
     * @return array
     */
    public function obtenerEstadisticasPorProcedimiento() {
        try {
            $consulta = "SELECT tipoProcedimiento, COUNT(*) as cantidad 
                        FROM {$this->tabla} 
                        WHERE estado = 1 
                        GROUP BY tipoProcedimiento 
                        ORDER BY cantidad DESC";
            $stmt = $this->db->prepare($consulta);
            $stmt->execute();
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            return [];
        }
    }
    
    /**
     * Valida los datos antes de guardar
     * @param array $datos
     * @return array Errores encontrados
     */
    private function validarDatos($datos) {
        $errores = [];
        
        // Validar nombre del paciente
        if (empty(trim($datos['nombrePaciente'] ?? ''))) {
            $errores[] = 'El nombre del paciente es obligatorio';
        } elseif (strlen($datos['nombrePaciente']) > 150) {
            $errores[] = 'El nombre del paciente no puede exceder 150 caracteres';
        }
        
        // Validar identificación del paciente
        if (empty(trim($datos['identificacionPaciente'] ?? ''))) {
            $errores[] = 'La identificación del paciente es obligatoria';
        } elseif (strlen($datos['identificacionPaciente']) > 20) {
            $errores[] = 'La identificación no puede exceder 20 caracteres';
        }
        
        // Validar edad
        if (!isset($datos['edad']) || $datos['edad'] === '') {
            $errores[] = 'La edad es obligatoria';
        } elseif (!is_numeric($datos['edad']) || $datos['edad'] < 0 || $datos['edad'] > 150) {
            $errores[] = 'La edad debe ser un número entre 0 y 150';
        }
        
        // Validar sexo
        $sexosValidos = ['Masculino', 'Femenino', 'Otro'];
        if (empty($datos['sexo']) || !in_array($datos['sexo'], $sexosValidos)) {
            $errores[] = 'Debe seleccionar un sexo válido';
        }
        
        // Validar tipo de procedimiento
        $procedimientosValidos = ['Cirugia menor', 'Cirugia mayor', 'Laparoscopia', 'Litotripcia', 'Histerectomia'];
        if (empty($datos['tipoProcedimiento']) || !in_array($datos['tipoProcedimiento'], $procedimientosValidos)) {
            $errores[] = 'Debe seleccionar un tipo de procedimiento válido';
        }
        
        return $errores;
    }
    
    /**
     * Sanitiza los datos de entrada
     * @param array $datos
     * @return array Datos sanitizados
     */
    public static function sanitizarDatos($datos) {
        $datosSanitizados = [];
        
        foreach ($datos as $clave => $valor) {
            if (is_string($valor)) {
                $datosSanitizados[$clave] = htmlspecialchars(trim($valor), ENT_QUOTES, 'UTF-8');
            } else {
                $datosSanitizados[$clave] = $valor;
            }
        }
        
        return $datosSanitizados;
    }
}
