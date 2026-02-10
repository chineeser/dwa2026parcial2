<?php
/**
 * Vista: Listar Notas Operatorias
 * Muestra todas las notas operatorias en una tabla
 */

$tituloPagina = 'Listado de Notas Operatorias';
$accion = 'listar';
require_once __DIR__ . '/plantillas/encabezado.php';
?>

<section class="section">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="card-title mb-0">
                <i class="bi bi-list-ul me-2"></i>Notas Operatorias Registradas
            </h4>
            <a href="index.php?accion=registrar" class="btn btn-primary">
                <i class="bi bi-plus-circle me-1"></i> Nuevo Registro
            </a>
        </div>
        
        <div class="card-body">
            <!-- Barra de búsqueda -->
            <div class="row mb-4">
                <div class="col-md-6 col-lg-4">
                    <form method="GET" action="index.php" class="input-group">
                        <input type="hidden" name="accion" value="listar">
                        <input type="text" class="form-control" name="buscar" 
                               placeholder="Buscar por nombre o identificación..." 
                               value="<?= htmlspecialchars($busqueda ?? '') ?>">
                        <button class="btn btn-outline-primary" type="submit">
                            <i class="bi bi-search"></i>
                        </button>
                        <?php if (!empty($busqueda)): ?>
                            <a href="index.php?accion=listar" class="btn btn-outline-secondary" title="Limpiar búsqueda">
                                <i class="bi bi-x-lg"></i>
                            </a>
                        <?php endif; ?>
                    </form>
                </div>
                <div class="col-md-6 col-lg-8 text-end">
                    <span class="badge bg-info fs-6">
                        <i class="bi bi-journal-medical me-1"></i>
                        Total: <?= count($notasOperatorias ?? []) ?> registros
                    </span>
                </div>
            </div>
            
            <?php if (!empty($notasOperatorias)): ?>
                <div class="table-responsive">
                    <table class="table table-striped table-hover" id="tablaNotas">
                        <thead class="table-dark">
                            <tr>
                                <th>#</th>
                                <th>Paciente</th>
                                <th>Identificación</th>
                                <th>Edad</th>
                                <th>Sexo</th>
                                <th>Procedimiento</th>
                                <th>Fecha Registro</th>
                                <th class="text-center">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($notasOperatorias as $indice => $nota): ?>
                            <tr>
                                <td><?= $indice + 1 ?></td>
                                <td>
                                    <strong><?= htmlspecialchars($nota['nombrePaciente']) ?></strong>
                                </td>
                                <td>
                                    <code><?= htmlspecialchars($nota['identificacionPaciente']) ?></code>
                                </td>
                                <td><?= $nota['edad'] ?> años</td>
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
                                <td>
                                    <span class="badge bg-info"><?= htmlspecialchars($nota['tipoProcedimiento']) ?></span>
                                </td>
                                <td>
                                    <small><?= date('d/m/Y H:i', strtotime($nota['fechaRegistro'])) ?></small>
                                </td>
                                <td class="text-center">
                                    <div class="btn-group" role="group">
                                        <a href="index.php?accion=ver&id=<?= $nota['id'] ?>" 
                                           class="btn btn-sm btn-outline-primary" title="Ver detalle">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="index.php?accion=editar&id=<?= $nota['id'] ?>" 
                                           class="btn btn-sm btn-outline-warning" title="Editar">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <button type="button" class="btn btn-sm btn-outline-danger" 
                                                title="Eliminar"
                                                onclick="confirmarEliminacion(<?= $nota['id'] ?>, '<?= htmlspecialchars(addslashes($nota['nombrePaciente'])) ?>')">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="alert alert-warning text-center">
                    <i class="bi bi-exclamation-triangle me-2" style="font-size: 2rem;"></i>
                    <p class="mb-2">
                        <?php if (!empty($busqueda)): ?>
                            No se encontraron registros para "<strong><?= htmlspecialchars($busqueda) ?></strong>".
                        <?php else: ?>
                            No hay notas operatorias registradas.
                        <?php endif; ?>
                    </p>
                    <a href="index.php?accion=registrar" class="btn btn-primary">
                        <i class="bi bi-plus-circle me-1"></i> Crear nuevo registro
                    </a>
                </div>
            <?php endif; ?>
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
