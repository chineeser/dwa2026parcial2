<?php
/**
 * Vista: Reporte de Notas Operatorias
 * Muestra un reporte completo con estadísticas
 */

$tituloPagina = 'Reporte de Notas Operatorias';
$accion = 'reporte';
require_once __DIR__ . '/plantillas/encabezado.php';
?>

<section class="section">
    <!-- Resumen de estadísticas -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">
                        <i class="bi bi-bar-chart-line me-2"></i>Resumen Estadístico
                    </h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <div class="card bg-primary text-white">
                                <div class="card-body text-center">
                                    <h2 class="mb-0"><?= count($notasOperatorias ?? []) ?></h2>
                                    <p class="mb-0">Total de Registros</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <div class="card bg-success text-white">
                                <div class="card-body text-center">
                                    <h2 class="mb-0"><?= count($estadisticasProcedimientos ?? []) ?></h2>
                                    <p class="mb-0">Tipos de Procedimientos</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <div class="card bg-info text-white">
                                <div class="card-body text-center">
                                    <h2 class="mb-0"><?= date('d/m/Y') ?></h2>
                                    <p class="mb-0">Fecha del Reporte</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <?php if (!empty($estadisticasProcedimientos)): ?>
                    <div class="row mt-3">
                        <div class="col-md-6">
                            <h6 class="text-muted">Distribución por Procedimiento</h6>
                            <?php 
                            $total = array_sum(array_column($estadisticasProcedimientos, 'cantidad'));
                            $colores = ['bg-primary', 'bg-success', 'bg-info', 'bg-warning', 'bg-danger'];
                            foreach ($estadisticasProcedimientos as $indice => $estadistica): 
                                $porcentaje = $total > 0 ? round(($estadistica['cantidad'] / $total) * 100, 1) : 0;
                                $colorClass = $colores[$indice % count($colores)];
                            ?>
                            <div class="mb-2">
                                <div class="d-flex justify-content-between">
                                    <span><?= htmlspecialchars($estadistica['tipoProcedimiento']) ?></span>
                                    <span><?= $estadistica['cantidad'] ?> (<?= $porcentaje ?>%)</span>
                                </div>
                                <div class="progress" style="height: 10px;">
                                    <div class="progress-bar <?= $colorClass ?>" role="progressbar" 
                                         style="width: <?= $porcentaje ?>%"></div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        
                        <div class="col-md-6">
                            <h6 class="text-muted">Tabla de Procedimientos</h6>
                            <table class="table table-sm table-bordered">
                                <thead class="table-light">
                                    <tr>
                                        <th>Procedimiento</th>
                                        <th class="text-center">Cantidad</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($estadisticasProcedimientos as $estadistica): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($estadistica['tipoProcedimiento']) ?></td>
                                        <td class="text-center">
                                            <span class="badge bg-primary"><?= $estadistica['cantidad'] ?></span>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                                <tfoot class="table-secondary">
                                    <tr>
                                        <th>Total</th>
                                        <th class="text-center"><?= $total ?></th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Tabla completa de registros -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title mb-0">
                        <i class="bi bi-table me-2"></i>Listado Completo de Notas Operatorias
                    </h4>
                    <button class="btn btn-outline-primary btn-sm" onclick="imprimirReporte()">
                        <i class="bi bi-printer me-1"></i>Imprimir
                    </button>
                </div>
                
                <div class="card-body" id="areaImpresion">
                    <?php if (!empty($notasOperatorias)): ?>
                        <div class="table-responsive">
                            <table class="table table-striped table-bordered table-hover">
                                <thead class="table-dark">
                                    <tr>
                                        <th>#</th>
                                        <th>Paciente</th>
                                        <th>Identificación</th>
                                        <th>Edad</th>
                                        <th>Sexo</th>
                                        <th>Procedimiento</th>
                                        <th>Diagnóstico Pre</th>
                                        <th>Diagnóstico Post</th>
                                        <th>Fecha</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($notasOperatorias as $indice => $nota): ?>
                                    <tr>
                                        <td><?= $indice + 1 ?></td>
                                        <td><strong><?= htmlspecialchars($nota['nombrePaciente']) ?></strong></td>
                                        <td><code><?= htmlspecialchars($nota['identificacionPaciente']) ?></code></td>
                                        <td><?= $nota['edad'] ?></td>
                                        <td>
                                            <?php 
                                            $badgeClass = match($nota['sexo']) {
                                                'Masculino' => 'bg-primary',
                                                'Femenino' => 'bg-danger',
                                                default => 'bg-secondary'
                                            };
                                            ?>
                                            <span class="badge <?= $badgeClass ?>"><?= $nota['sexo'] ?></span>
                                        </td>
                                        <td><span class="badge bg-info"><?= htmlspecialchars($nota['tipoProcedimiento']) ?></span></td>
                                        <td>
                                            <small><?= htmlspecialchars(substr($nota['diagnosticoPreoperatorio'] ?? '', 0, 50)) ?>
                                            <?= strlen($nota['diagnosticoPreoperatorio'] ?? '') > 50 ? '...' : '' ?></small>
                                        </td>
                                        <td>
                                            <small><?= htmlspecialchars(substr($nota['diagnosticoPostoperatorio'] ?? '', 0, 50)) ?>
                                            <?= strlen($nota['diagnosticoPostoperatorio'] ?? '') > 50 ? '...' : '' ?></small>
                                        </td>
                                        <td><small><?= date('d/m/Y', strtotime($nota['fechaRegistro'])) ?></small></td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-info text-center">
                            <i class="bi bi-info-circle me-2"></i>
                            No hay datos registrados para mostrar en el reporte.
                            <br>
                            <a href="index.php?accion=registrar" class="btn btn-primary mt-3">
                                <i class="bi bi-plus-circle me-1"></i>Crear primer registro
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
function imprimirReporte() {
    const contenido = document.getElementById('areaImpresion').innerHTML;
    const ventana = window.open('', '', 'height=600,width=800');
    ventana.document.write('<html><head><title>Reporte - Sistema de Registro Operatorio</title>');
    ventana.document.write('<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">');
    ventana.document.write('</head><body class="p-4">');
    ventana.document.write('<h2 class="text-center mb-4"><i class="bi bi-file-medical"></i> Reporte de Notas Operatorias</h2>');
    ventana.document.write('<p class="text-center text-muted">Fecha de generación: ' + new Date().toLocaleDateString('es-EC') + '</p>');
    ventana.document.write('<hr>');
    ventana.document.write(contenido);
    ventana.document.write('</body></html>');
    ventana.document.close();
    
    setTimeout(function() {
        ventana.print();
    }, 500);
}
</script>

<?php require_once __DIR__ . '/plantillas/pie.php'; ?>
