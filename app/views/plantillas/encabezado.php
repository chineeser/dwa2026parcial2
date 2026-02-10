<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $tituloPagina ?? 'Sistema de Registro Operatorio' ?></title>
    
    <!-- Favicon -->
    <link rel="shortcut icon" href="https://zuramai.github.io/mazer/assets/compiled/svg/favicon.svg" type="image/x-icon">
    
    <!-- CSS Mazer Template -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200">
    
    <!-- Estilos personalizados -->
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <div id="app">
        <!-- Sidebar -->
        <div id="sidebar">
            <div class="sidebar-wrapper active">
                <div class="sidebar-header position-relative">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="logo">
                            <a href="index.php">
                                <span class="material-symbols-outlined text-primary" style="font-size: 2rem;">health_and_safety</span>
                                <span class="ms-2 fw-bold text-primary">SRO</span>
                            </a>
                        </div>
                        <div class="sidebar-toggler x">
                            <a href="#" class="sidebar-hide d-xl-none d-block"><i class="bi bi-x bi-middle"></i></a>
                        </div>
                    </div>
                </div>
                
                <div class="sidebar-menu">
                    <ul class="menu">
                        <li class="sidebar-title">Menú Principal</li>
                        
                        <li class="sidebar-item <?= ($accion ?? 'inicio') === 'inicio' ? 'active' : '' ?>">
                            <a href="index.php?accion=inicio" class="sidebar-link">
                                <i class="bi bi-house-fill"></i>
                                <span>Inicio</span>
                            </a>
                        </li>
                        
                        <li class="sidebar-item <?= in_array($accion ?? '', ['listar', 'ver', 'editar']) ? 'active' : '' ?>">
                            <a href="index.php?accion=listar" class="sidebar-link">
                                <i class="bi bi-list-ul"></i>
                                <span>Listar Registros</span>
                            </a>
                        </li>
                        
                        <li class="sidebar-item <?= ($accion ?? '') === 'registrar' ? 'active' : '' ?>">
                            <a href="index.php?accion=registrar" class="sidebar-link">
                                <i class="bi bi-plus-circle-fill"></i>
                                <span>Nuevo Registro</span>
                            </a>
                        </li>
                        
                        <li class="sidebar-item <?= ($accion ?? '') === 'reporte' ? 'active' : '' ?>">
                            <a href="index.php?accion=reporte" class="sidebar-link">
                                <i class="bi bi-file-earmark-bar-graph-fill"></i>
                                <span>Reporte</span>
                            </a>
                        </li>
                        
                        <li class="sidebar-title">Información</li>
                        
                        <li class="sidebar-item">
                            <a href="https://github.com" target="_blank" class="sidebar-link">
                                <i class="bi bi-github"></i>
                                <span>Repositorio GitHub</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        
        <!-- Main Content -->
        <div id="main">
            <header class="mb-3">
                <a href="#" class="burger-btn d-block d-xl-none">
                    <i class="bi bi-justify fs-3"></i>
                </a>
            </header>
            
            <div class="page-heading">
                <h3><?= $tituloPagina ?? 'Sistema de Registro Operatorio' ?></h3>
            </div>
            
            <div class="page-content">
                <?php
                // Mostrar mensajes flash
                if (isset($_SESSION['mensaje'])) {
                    $tipoAlerta = $_SESSION['mensaje']['tipo'] === 'exito' ? 'success' : 'danger';
                    $icono = $_SESSION['mensaje']['tipo'] === 'exito' ? 'check-circle' : 'exclamation-circle';
                    echo "<div class='alert alert-{$tipoAlerta} alert-dismissible fade show' role='alert'>
                            <i class='bi bi-{$icono}-fill me-2'></i>
                            {$_SESSION['mensaje']['texto']}
                            <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Cerrar'></button>
                          </div>";
                    unset($_SESSION['mensaje']);
                }
                ?>
