<?php
/**
 * Vista: Inicio (Dashboard)
 * Muestra estadísticas y resumen del sistema
 */

$tituloPagina = 'Inicio - Dashboard';
$accion = 'inicio';
require_once __DIR__ . '/plantillas/encabezado.php';
?>

<section class="row">
    <!-- Card de bienvenida -->
    <div class="col-12 mb-4">
        <div class="card">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h4 class="card-title">
                            <span class="material-symbols-outlined text-primary me-2" style="vertical-align: middle;">health_and_safety</span>
                            Bienvenido al Sistema de Registro Operatorio
                        </h4>
                        <p class="card-text text-muted">
                            Este sistema permite registrar información básica de notas operatorias y visualizar 
                            reportes con los datos ingresados. Gestione procedimientos quirúrgicos de manera 
                            eficiente y organizada.
                        </p>
                        <a href="index.php?accion=registrar" class="btn btn-primary">
                            <i class="bi bi-plus-circle me-1"></i> Nueva Nota Operatoria
                        </a>
                        <a href="index.php?accion=listar" class="btn btn-outline-secondary">
                            <i class="bi bi-list-ul me-1"></i> Ver Registros
                        </a>
                    </div>
                    <div class="col-md-4 text-center d-none d-md-block">
                        <span class="material-symbols-outlined text-primary" style="font-size: 8rem; opacity: 0.6;">medical_information</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Tarjetas de estadísticas -->
    <div class="col-6 col-lg-3 col-md-6">
        <div class="card">
            <div class="card-body px-4 py-4-5">
                <div class="row">
                    <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start">
                        <div class="stats-icon purple mb-2">
                            <i class="bi bi-journal-medical"></i>
                        </div>
                    </div>
                    <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                        <h6 class="text-muted font-semibold">Total Registros</h6>
                        <h6 class="font-extrabold mb-0"><?= $totalRegistros ?? 0 ?></h6>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-6 col-lg-3 col-md-6">
        <div class="card">
            <div class="card-body px-4 py-4-5">
                <div class="row">
                    <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start">
                        <div class="stats-icon blue mb-2">
                            <i class="bi bi-clipboard2-pulse"></i>
                        </div>
                    </div>
                    <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                        <h6 class="text-muted font-semibold">Procedimientos</h6>
                        <h6 class="font-extrabold mb-0"><?= count($estadisticasProcedimientos ?? []) ?></h6>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-6 col-lg-3 col-md-6">
        <div class="card">
            <div class="card-body px-4 py-4-5">
                <div class="row">
                    <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start">
                        <div class="stats-icon green mb-2">
                            <i class="bi bi-calendar-check"></i>
                        </div>
                    </div>
                    <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                        <h6 class="text-muted font-semibold">Mes Actual</h6>
                        <h6 class="font-extrabold mb-0"><?= date('M Y') ?></h6>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-6 col-lg-3 col-md-6">
        <div class="card">
            <div class="card-body px-4 py-4-5">
                <div class="row">
                    <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start">
                        <div class="stats-icon red mb-2">
                            <i class="bi bi-activity"></i>
                        </div>
                    </div>
                    <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                        <h6 class="text-muted font-semibold">Estado</h6>
                        <h6 class="font-extrabold mb-0">Activo</h6>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="row">
    <!-- Estadísticas por procedimiento -->
    <div class="col-12 col-lg-6">
        <div class="card">
            <div class="card-header">
                <h4><i class="bi bi-bar-chart-fill me-2"></i>Estadísticas por Procedimiento</h4>
            </div>
            <div class="card-body">
                <?php if (!empty($estadisticasProcedimientos)): ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Procedimiento</th>
                                    <th>Cantidad</th>
                                    <th>Porcentaje</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $total = array_sum(array_column($estadisticasProcedimientos, 'cantidad'));
                                foreach ($estadisticasProcedimientos as $estadistica): 
                                    $porcentaje = $total > 0 ? round(($estadistica['cantidad'] / $total) * 100, 1) : 0;
                                ?>
                                <tr>
                                    <td><?= htmlspecialchars($estadistica['tipoProcedimiento']) ?></td>
                                    <td><span class="badge bg-primary"><?= $estadistica['cantidad'] ?></span></td>
                                    <td>
                                        <div class="progress" style="height: 20px;">
                                            <div class="progress-bar bg-success" role="progressbar" 
                                                 style="width: <?= $porcentaje ?>%;" 
                                                 aria-valuenow="<?= $porcentaje ?>" aria-valuemin="0" aria-valuemax="100">
                                                <?= $porcentaje ?>%
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle me-2"></i>
                        No hay datos estadísticos disponibles.
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <!-- Últimos registros -->
    <div class="col-12 col-lg-6">
        <div class="card">
            <div class="card-header">
                <h4><i class="bi bi-clock-history me-2"></i>Últimos Registros</h4>
            </div>
            <div class="card-body">
                <?php if (!empty($ultimosRegistros)): ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Paciente</th>
                                    <th>Procedimiento</th>
                                    <th>Fecha</th>
                                    <th>Acción</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($ultimosRegistros as $registro): ?>
                                <tr>
                                    <td><?= htmlspecialchars($registro['nombrePaciente']) ?></td>
                                    <td>
                                        <span class="badge bg-secondary"><?= htmlspecialchars($registro['tipoProcedimiento']) ?></span>
                                    </td>
                                    <td><?= date('d/m/Y', strtotime($registro['fechaRegistro'])) ?></td>
                                    <td>
                                        <a href="index.php?accion=ver&id=<?= $registro['id'] ?>" 
                                           class="btn btn-sm btn-outline-primary" title="Ver detalle">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="text-center mt-3">
                        <a href="index.php?accion=listar" class="btn btn-outline-primary btn-sm">
                            Ver todos los registros <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                <?php else: ?>
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle me-2"></i>
                        No hay registros disponibles. 
                        <a href="index.php?accion=registrar">Crear el primero</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/plantillas/pie.php'; ?>
