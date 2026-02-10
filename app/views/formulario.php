<?php
/**
 * Vista: Formulario de Registro/Edición
 * Formulario para crear o editar notas operatorias
 */

$tituloPagina = $esEdicion ? 'Editar Nota Operatoria' : 'Registrar Nota Operatoria';
$accion = $esEdicion ? 'editar' : 'registrar';
require_once __DIR__ . '/plantillas/encabezado.php';

// Valores por defecto
$id = $notaOperatoria['id'] ?? '';
$nombrePaciente = $notaOperatoria['nombrePaciente'] ?? '';
$identificacionPaciente = $notaOperatoria['identificacionPaciente'] ?? '';
$edad = $notaOperatoria['edad'] ?? '';
$sexo = $notaOperatoria['sexo'] ?? '';
$tipoProcedimiento = $notaOperatoria['tipoProcedimiento'] ?? '';
$diagnosticoPreoperatorio = $notaOperatoria['diagnosticoPreoperatorio'] ?? '';
$diagnosticoPostoperatorio = $notaOperatoria['diagnosticoPostoperatorio'] ?? '';
$notaOperatoriaTexto = $notaOperatoria['notaOperatoria'] ?? '';
$hallazgos = $notaOperatoria['hallazgos'] ?? '';
?>

<section class="section">
    <div class="row">
        <div class="col-12 col-lg-10 col-xl-8 mx-auto">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">
                        <i class="bi bi-<?= $esEdicion ? 'pencil-square' : 'plus-circle' ?> me-2"></i>
                        <?= $esEdicion ? 'Editar Nota Operatoria' : 'Nueva Nota Operatoria' ?>
                    </h4>
                    <p class="text-muted">Complete todos los campos obligatorios (*)</p>
                </div>
                
                <div class="card-body">
                    <?php if (!empty($errores)): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <h5 class="alert-heading"><i class="bi bi-exclamation-triangle me-2"></i>Errores de validación:</h5>
                            <ul class="mb-0">
                                <?php foreach ($errores as $error): ?>
                                    <li><?= htmlspecialchars($error) ?></li>
                                <?php endforeach; ?>
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
                        </div>
                    <?php endif; ?>
                    
                    <form id="formNotaOperatoria" method="POST" action="index.php?accion=guardar" novalidate>
                        <?php if ($esEdicion): ?>
                            <input type="hidden" name="id" value="<?= htmlspecialchars($id) ?>">
                        <?php endif; ?>
                        
                        <!-- Datos del Paciente -->
                        <fieldset class="border p-3 mb-4">
                            <legend class="w-auto px-2 fs-6 text-primary">
                                <i class="bi bi-person-fill me-1"></i>Datos del Paciente
                            </legend>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="nombrePaciente" class="form-label">
                                        Nombre del Paciente <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" class="form-control" id="nombrePaciente" name="nombrePaciente" 
                                           value="<?= htmlspecialchars($nombrePaciente) ?>" 
                                           required maxlength="150" 
                                           placeholder="Ingrese el nombre completo">
                                    <div class="invalid-feedback">Por favor, ingrese el nombre del paciente.</div>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label for="identificacionPaciente" class="form-label">
                                        Identificación del Paciente <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" class="form-control" id="identificacionPaciente" name="identificacionPaciente" 
                                           value="<?= htmlspecialchars($identificacionPaciente) ?>" 
                                           required maxlength="20" 
                                           placeholder="Cédula o pasaporte">
                                    <div class="invalid-feedback">Por favor, ingrese la identificación del paciente.</div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label for="edad" class="form-label">
                                        Edad <span class="text-danger">*</span>
                                    </label>
                                    <input type="number" class="form-control" id="edad" name="edad" 
                                           value="<?= htmlspecialchars($edad) ?>" 
                                           required min="0" max="150" 
                                           placeholder="Años">
                                    <div class="invalid-feedback">Ingrese una edad válida (0-150).</div>
                                </div>
                                
                                <div class="col-md-4 mb-3">
                                    <label for="sexo" class="form-label">
                                        Sexo <span class="text-danger">*</span>
                                    </label>
                                    <select class="form-select" id="sexo" name="sexo" required>
                                        <option value="">Seleccione...</option>
                                        <option value="Masculino" <?= $sexo === 'Masculino' ? 'selected' : '' ?>>Masculino</option>
                                        <option value="Femenino" <?= $sexo === 'Femenino' ? 'selected' : '' ?>>Femenino</option>
                                        <option value="Otro" <?= $sexo === 'Otro' ? 'selected' : '' ?>>Otro</option>
                                    </select>
                                    <div class="invalid-feedback">Por favor, seleccione el sexo.</div>
                                </div>
                                
                                <div class="col-md-4 mb-3">
                                    <label for="tipoProcedimiento" class="form-label">
                                        Tipo de Procedimiento <span class="text-danger">*</span>
                                    </label>
                                    <select class="form-select" id="tipoProcedimiento" name="tipoProcedimiento" required>
                                        <option value="">Seleccione...</option>
                                        <option value="Cirugia menor" <?= $tipoProcedimiento === 'Cirugia menor' ? 'selected' : '' ?>>Cirugía menor</option>
                                        <option value="Cirugia mayor" <?= $tipoProcedimiento === 'Cirugia mayor' ? 'selected' : '' ?>>Cirugía mayor</option>
                                        <option value="Laparoscopia" <?= $tipoProcedimiento === 'Laparoscopia' ? 'selected' : '' ?>>Laparoscopia</option>
                                        <option value="Litotripcia" <?= $tipoProcedimiento === 'Litotripcia' ? 'selected' : '' ?>>Litotripcia</option>
                                        <option value="Histerectomia" <?= $tipoProcedimiento === 'Histerectomia' ? 'selected' : '' ?>>Histerectomía</option>
                                    </select>
                                    <div class="invalid-feedback">Por favor, seleccione el tipo de procedimiento.</div>
                                </div>
                            </div>
                        </fieldset>
                        
                        <!-- Información Clínica -->
                        <fieldset class="border p-3 mb-4">
                            <legend class="w-auto px-2 fs-6 text-primary">
                                <i class="bi bi-clipboard2-pulse me-1"></i>Información Clínica
                            </legend>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="diagnosticoPreoperatorio" class="form-label">
                                        Diagnóstico Preoperatorio
                                    </label>
                                    <textarea class="form-control" id="diagnosticoPreoperatorio" name="diagnosticoPreoperatorio" 
                                              rows="3" placeholder="Describa el diagnóstico previo a la operación"><?= htmlspecialchars($diagnosticoPreoperatorio) ?></textarea>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label for="diagnosticoPostoperatorio" class="form-label">
                                        Diagnóstico Postoperatorio
                                    </label>
                                    <textarea class="form-control" id="diagnosticoPostoperatorio" name="diagnosticoPostoperatorio" 
                                              rows="3" placeholder="Describa el diagnóstico posterior a la operación"><?= htmlspecialchars($diagnosticoPostoperatorio) ?></textarea>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="notaOperatoria" class="form-label">
                                        Nota Operatoria
                                    </label>
                                    <textarea class="form-control" id="notaOperatoria" name="notaOperatoria" 
                                              rows="4" placeholder="Describa los detalles del procedimiento realizado"><?= htmlspecialchars($notaOperatoriaTexto) ?></textarea>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label for="hallazgos" class="form-label">
                                        Hallazgos
                                    </label>
                                    <textarea class="form-control" id="hallazgos" name="hallazgos" 
                                              rows="4" placeholder="Describa los hallazgos durante el procedimiento"><?= htmlspecialchars($hallazgos) ?></textarea>
                                </div>
                            </div>
                        </fieldset>
                        
                        <!-- Botones de acción -->
                        <div class="d-flex justify-content-between align-items-center mt-4">
                            <a href="index.php?accion=listar" class="btn btn-outline-secondary">
                                <i class="bi bi-arrow-left me-1"></i>Cancelar
                            </a>
                            <div>
                                <button type="reset" class="btn btn-outline-warning me-2">
                                    <i class="bi bi-eraser me-1"></i>Limpiar
                                </button>
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-<?= $esEdicion ? 'check-circle' : 'save' ?> me-1"></i>
                                    <?= $esEdicion ? 'Actualizar' : 'Guardar' ?>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/plantillas/pie.php'; ?>
