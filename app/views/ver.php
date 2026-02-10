<?php
/**
 * Vista: Ver Detalle de Nota Operatoria
 * Muestra la información completa de una nota operatoria
 */

$tituloPagina = 'Detalle de Nota Operatoria';
$accion = 'ver';
require_once __DIR__ . '/plantillas/encabezado.php';
?>

<section class="section">
    <div class="row">
        <div class="col-12 col-lg-10 col-xl-8 mx-auto">
            <!-- Encabezado con acciones -->
            <div class="d-flex justify-content-between align-items-center mb-3">
                <a href="index.php?accion=listar" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i>Volver al listado
                </a>
                <div>
                    <a href="index.php?accion=editar&id=<?= $notaOperatoria['id'] ?>" class="btn btn-warning">
                        <i class="bi bi-pencil me-1"></i>Editar
                    </a>
                    <button type="button" class="btn btn-danger" 
                            onclick="confirmarEliminacion(<?= $notaOperatoria['id'] ?>, '<?= htmlspecialchars(addslashes($notaOperatoria['nombrePaciente'])) ?>')">
                        <i class="bi bi-trash me-1"></i>Eliminar
                    </button>
                </div>
            </div>
            
            <!-- Tarjeta principal -->
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="mb-0">
                            <i class="bi bi-file-medical me-2"></i>
                            Nota Operatoria #<?= $notaOperatoria['id'] ?>
                        </h4>
                        <span class="badge bg-light text-dark">
                            <i class="bi bi-calendar3 me-1"></i>
                            <?= date('d/m/Y H:i', strtotime($notaOperatoria['fechaRegistro'])) ?>
                        </span>
                    </div>
                </div>
                
                <div class="card-body">
                    <!-- Información del Paciente -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <h5 class="border-bottom pb-2 text-primary">
                                <i class="bi bi-person-fill me-2"></i>Datos del Paciente
                            </h5>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted small">Nombre Completo</label>
                            <p class="form-control-plaintext fw-bold fs-5">
                                <?= htmlspecialchars($notaOperatoria['nombrePaciente']) ?>
                            </p>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted small">Identificación</label>
                            <p class="form-control-plaintext">
                                <code class="fs-5"><?= htmlspecialchars($notaOperatoria['identificacionPaciente']) ?></code>
                            </p>
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label class="form-label text-muted small">Edad</label>
                            <p class="form-control-plaintext">
                                <span class="badge bg-secondary fs-6"><?= $notaOperatoria['edad'] ?> años</span>
                            </p>
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label class="form-label text-muted small">Sexo</label>
                            <p class="form-control-plaintext">
                                <?php 
                                $badgeClass = match($notaOperatoria['sexo']) {
                                    'Masculino' => 'bg-primary',
                                    'Femenino' => 'bg-danger',
                                    default => 'bg-secondary'
                                };
                                $icono = match($notaOperatoria['sexo']) {
                                    'Masculino' => 'gender-male',
                                    'Femenino' => 'gender-female',
                                    default => 'gender-ambiguous'
                                };
                                ?>
                                <span class="badge <?= $badgeClass ?> fs-6">
                                    <i class="bi bi-<?= $icono ?> me-1"></i>
                                    <?= htmlspecialchars($notaOperatoria['sexo']) ?>
                                </span>
                            </p>
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label class="form-label text-muted small">Tipo de Procedimiento</label>
                            <p class="form-control-plaintext">
                                <span class="badge bg-info fs-6">
                                    <i class="bi bi-hospital me-1"></i>
                                    <?= htmlspecialchars($notaOperatoria['tipoProcedimiento']) ?>
                                </span>
                            </p>
                        </div>
                    </div>
                    
                    <!-- Información Clínica -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <h5 class="border-bottom pb-2 text-primary">
                                <i class="bi bi-clipboard2-pulse me-2"></i>Información Clínica
                            </h5>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <div class="card bg-light">
                                <div class="card-header py-2">
                                    <strong><i class="bi bi-file-text me-1"></i>Diagnóstico Preoperatorio</strong>
                                </div>
                                <div class="card-body">
                                    <?php if (!empty($notaOperatoria['diagnosticoPreoperatorio'])): ?>
                                        <p class="mb-0"><?= nl2br(htmlspecialchars($notaOperatoria['diagnosticoPreoperatorio'])) ?></p>
                                    <?php else: ?>
                                        <p class="text-muted mb-0 fst-italic">No registrado</p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <div class="card bg-light">
                                <div class="card-header py-2">
                                    <strong><i class="bi bi-file-text-fill me-1"></i>Diagnóstico Postoperatorio</strong>
                                </div>
                                <div class="card-body">
                                    <?php if (!empty($notaOperatoria['diagnosticoPostoperatorio'])): ?>
                                        <p class="mb-0"><?= nl2br(htmlspecialchars($notaOperatoria['diagnosticoPostoperatorio'])) ?></p>
                                    <?php else: ?>
                                        <p class="text-muted mb-0 fst-italic">No registrado</p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <div class="card bg-light">
                                <div class="card-header py-2">
                                    <strong><i class="bi bi-journal-medical me-1"></i>Nota Operatoria</strong>
                                </div>
                                <div class="card-body">
                                    <?php if (!empty($notaOperatoria['notaOperatoria'])): ?>
                                        <p class="mb-0"><?= nl2br(htmlspecialchars($notaOperatoria['notaOperatoria'])) ?></p>
                                    <?php else: ?>
                                        <p class="text-muted mb-0 fst-italic">No registrado</p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <div class="card bg-light">
                                <div class="card-header py-2">
                                    <strong><i class="bi bi-search me-1"></i>Hallazgos</strong>
                                </div>
                                <div class="card-body">
                                    <?php if (!empty($notaOperatoria['hallazgos'])): ?>
                                        <p class="mb-0"><?= nl2br(htmlspecialchars($notaOperatoria['hallazgos'])) ?></p>
                                    <?php else: ?>
                                        <p class="text-muted mb-0 fst-italic">No registrado</p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Metadatos -->
                    <div class="row">
                        <div class="col-12">
                            <h5 class="border-bottom pb-2 text-primary">
                                <i class="bi bi-info-circle me-2"></i>Información del Registro
                            </h5>
                        </div>
                        
                        <div class="col-md-6">
                            <p><i class="bi bi-calendar-plus me-2 text-success"></i>
                                <strong>Fecha de Registro:</strong> 
                                <?= date('d/m/Y H:i:s', strtotime($notaOperatoria['fechaRegistro'])) ?>
                            </p>
                        </div>
                        
                        <div class="col-md-6">
                            <p><i class="bi bi-calendar-check me-2 text-warning"></i>
                                <strong>Última Actualización:</strong> 
                                <?= date('d/m/Y H:i:s', strtotime($notaOperatoria['fechaActualizacion'])) ?>
                            </p>
                        </div>
                    </div>
                </div>
                
                <div class="card-footer text-muted text-center">
                    <small>ID del Registro: <?= $notaOperatoria['id'] ?></small>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Modal de confirmación de eliminación -->
<div class="modal fade" id="modalEliminar" tabindex="-1" aria-labelledby="modalEliminarLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="modalEliminarLabel">
                    <i class="bi bi-exclamation-triangle me-2"></i>Confirmar Eliminación
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
                <p>¿Está seguro que desea eliminar la nota operatoria del paciente:</p>
                <p class="fw-bold text-center" id="nombrePacienteEliminar"></p>
                <p class="text-muted small">Esta acción no se puede deshacer.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="bi bi-x-lg me-1"></i>Cancelar
                </button>
                <a href="#" id="btnConfirmarEliminar" class="btn btn-danger">
                    <i class="bi bi-trash me-1"></i>Eliminar
                </a>
            </div>
        </div>
    </div>
</div>

<script>
function confirmarEliminacion(id, nombrePaciente) {
    document.getElementById('nombrePacienteEliminar').textContent = nombrePaciente;
    document.getElementById('btnConfirmarEliminar').href = 'index.php?accion=eliminar&id=' + id;
    
    const modal = new bootstrap.Modal(document.getElementById('modalEliminar'));
    modal.show();
}
</script>

<?php require_once __DIR__ . '/plantillas/pie.php'; ?>
