<?php
/**
 * Controlador: NotaOperatoriaControlador
 * Gestiona las peticiones HTTP para las notas operatorias
 */

require_once __DIR__ . '/../models/NotaOperatoria.php';

class NotaOperatoriaControlador {
    private $modelo;
    
    /**
     * Constructor - Inicializa el modelo
     */
    public function __construct() {
        $this->modelo = new NotaOperatoria();
    }
    
    /**
     * Muestra la página de inicio con estadísticas
     */
    public function inicio() {
        $totalRegistros = $this->modelo->contarRegistros();
        $estadisticasProcedimientos = $this->modelo->obtenerEstadisticasPorProcedimiento();
        $ultimosRegistros = array_slice($this->modelo->obtenerTodas(), 0, 5);
        
        require_once __DIR__ . '/../views/inicio.php';
    }
    
    /**
     * Lista todas las notas operatorias
     */
    public function listar() {
        $busqueda = $_GET['buscar'] ?? '';
        
        if (!empty($busqueda)) {
            $notasOperatorias = $this->modelo->buscar($busqueda);
        } else {
            $notasOperatorias = $this->modelo->obtenerTodas();
        }
        
        require_once __DIR__ . '/../views/listar.php';
    }
    
    /**
     * Muestra el formulario de registro
     */
    public function registrar() {
        $notaOperatoria = null;
        $errores = [];
        $esEdicion = false;
        
        require_once __DIR__ . '/../views/formulario.php';
    }
    
    /**
     * Muestra el formulario de edición
     * @param int $id
     */
    public function editar($id) {
        $notaOperatoria = $this->modelo->obtenerPorId($id);
        
        if (!$notaOperatoria) {
            $_SESSION['mensaje'] = ['tipo' => 'error', 'texto' => 'Registro no encontrado'];
            header('Location: index.php?accion=listar');
            exit;
        }
        
        $errores = [];
        $esEdicion = true;
        
        require_once __DIR__ . '/../views/formulario.php';
    }
    
    /**
     * Procesa el guardado de una nota operatoria (crear o actualizar)
     */
    public function guardar() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?accion=registrar');
            exit;
        }
        
        // Recoger y sanitizar datos del formulario
        $datos = NotaOperatoria::sanitizarDatos([
            'nombrePaciente' => $_POST['nombrePaciente'] ?? '',
            'identificacionPaciente' => $_POST['identificacionPaciente'] ?? '',
            'edad' => $_POST['edad'] ?? '',
            'sexo' => $_POST['sexo'] ?? '',
            'tipoProcedimiento' => $_POST['tipoProcedimiento'] ?? '',
            'diagnosticoPreoperatorio' => $_POST['diagnosticoPreoperatorio'] ?? '',
            'diagnosticoPostoperatorio' => $_POST['diagnosticoPostoperatorio'] ?? '',
            'notaOperatoria' => $_POST['notaOperatoria'] ?? '',
            'hallazgos' => $_POST['hallazgos'] ?? ''
        ]);
        
        $id = isset($_POST['id']) && !empty($_POST['id']) ? (int)$_POST['id'] : null;
        
        // Crear o actualizar según corresponda
        if ($id) {
            $resultado = $this->modelo->actualizar($id, $datos);
        } else {
            $resultado = $this->modelo->crear($datos);
        }
        
        if ($resultado['exito']) {
            $_SESSION['mensaje'] = ['tipo' => 'exito', 'texto' => $resultado['mensaje']];
            header('Location: index.php?accion=listar');
            exit;
        } else {
            $errores = $resultado['errores'];
            $notaOperatoria = $datos;
            $notaOperatoria['id'] = $id;
            $esEdicion = $id !== null;
            
            require_once __DIR__ . '/../views/formulario.php';
        }
    }
    
    /**
     * Muestra el detalle de una nota operatoria
     * @param int $id
     */
    public function ver($id) {
        $notaOperatoria = $this->modelo->obtenerPorId($id);
        
        if (!$notaOperatoria) {
            $_SESSION['mensaje'] = ['tipo' => 'error', 'texto' => 'Registro no encontrado'];
            header('Location: index.php?accion=listar');
            exit;
        }
        
        require_once __DIR__ . '/../views/ver.php';
    }
    
    /**
     * Elimina una nota operatoria
     * @param int $id
     */
    public function eliminar($id) {
        $resultado = $this->modelo->eliminar($id);
        
        if ($resultado['exito']) {
            $_SESSION['mensaje'] = ['tipo' => 'exito', 'texto' => $resultado['mensaje']];
        } else {
            $_SESSION['mensaje'] = ['tipo' => 'error', 'texto' => implode(', ', $resultado['errores'])];
        }
        
        header('Location: index.php?accion=listar');
        exit;
    }
    
    /**
     * Genera un reporte en formato tabla
     */
    public function reporte() {
        $notasOperatorias = $this->modelo->obtenerTodas();
        $estadisticasProcedimientos = $this->modelo->obtenerEstadisticasPorProcedimiento();
        
        require_once __DIR__ . '/../views/reporte.php';
    }
}
