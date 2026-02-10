<?php
/**
 * Punto de entrada principal de la aplicación
 * Sistema de Registro Operatorio
 */

// Iniciar sesión para mensajes flash
session_start();

// Cargar el controlador
require_once __DIR__ . '/../app/controllers/NotaOperatoriaControlador.php';

// Obtener la acción solicitada
$accion = $_GET['accion'] ?? 'inicio';
$id = isset($_GET['id']) ? (int)$_GET['id'] : null;

// Instanciar el controlador
$controlador = new NotaOperatoriaControlador();

// Enrutamiento básico
switch ($accion) {
    case 'inicio':
        $controlador->inicio();
        break;
        
    case 'listar':
        $controlador->listar();
        break;
        
    case 'registrar':
        $controlador->registrar();
        break;
        
    case 'editar':
        if ($id) {
            $controlador->editar($id);
        } else {
            header('Location: index.php?accion=listar');
        }
        break;
        
    case 'guardar':
        $controlador->guardar();
        break;
        
    case 'ver':
        if ($id) {
            $controlador->ver($id);
        } else {
            header('Location: index.php?accion=listar');
        }
        break;
        
    case 'eliminar':
        if ($id) {
            $controlador->eliminar($id);
        } else {
            header('Location: index.php?accion=listar');
        }
        break;
        
    case 'reporte':
        $controlador->reporte();
        break;
        
    default:
        $controlador->inicio();
        break;
}
