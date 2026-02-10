/**
 * Validaciones del lado del cliente
 * Sistema de Registro Operatorio
 */

/**
 * Inicializa las validaciones cuando el DOM está listo
 */
document.addEventListener('DOMContentLoaded', function() {
    inicializarValidacionFormulario();
});

/**
 * Configura la validación del formulario de nota operatoria
 */
function inicializarValidacionFormulario() {
    const formulario = document.getElementById('formNotaOperatoria');
    
    if (!formulario) return;
    
    // Validación en tiempo real para campos requeridos
    const camposRequeridos = formulario.querySelectorAll('[required]');
    camposRequeridos.forEach(function(campo) {
        campo.addEventListener('blur', function() {
            validarCampo(this);
        });
        
        campo.addEventListener('input', function() {
            if (this.classList.contains('is-invalid')) {
                validarCampo(this);
            }
        });
    });
    
    // Validación específica para identificación del paciente
    const identificacion = document.getElementById('identificacionPaciente');
    if (identificacion) {
        identificacion.addEventListener('input', function() {
            validarIdentificacion(this);
        });
    }
    
    // Validación específica para edad
    const edad = document.getElementById('edad');
    if (edad) {
        edad.addEventListener('input', function() {
            validarEdad(this);
        });
    }
    
    // Validación específica para nombre
    const nombre = document.getElementById('nombrePaciente');
    if (nombre) {
        nombre.addEventListener('input', function() {
            validarNombre(this);
        });
    }
    
    // Validación al enviar el formulario
    formulario.addEventListener('submit', function(evento) {
        if (!validarFormularioCompleto(formulario)) {
            evento.preventDefault();
            evento.stopPropagation();
            
            mostrarAlertaError('Por favor, corrija los errores antes de enviar el formulario.');
            
            // Hacer scroll al primer error
            const primerError = formulario.querySelector('.is-invalid');
            if (primerError) {
                primerError.scrollIntoView({ behavior: 'smooth', block: 'center' });
                primerError.focus();
            }
        }
        
        formulario.classList.add('was-validated');
    });
}

/**
 * Valida un campo individual
 * @param {HTMLElement} campo
 * @returns {boolean}
 */
function validarCampo(campo) {
    let esValido = true;
    const valor = campo.value.trim();
    
    // Validar campo requerido
    if (campo.hasAttribute('required') && valor === '') {
        esValido = false;
        establecerError(campo, 'Este campo es obligatorio');
    }
    
    // Validar longitud máxima
    if (campo.hasAttribute('maxlength') && valor.length > parseInt(campo.getAttribute('maxlength'))) {
        esValido = false;
        establecerError(campo, 'Excede la longitud máxima permitida');
    }
    
    // Validar tipo de campo
    if (campo.type === 'number') {
        const min = campo.hasAttribute('min') ? parseInt(campo.getAttribute('min')) : null;
        const max = campo.hasAttribute('max') ? parseInt(campo.getAttribute('max')) : null;
        const valorNumerico = parseInt(valor);
        
        if (isNaN(valorNumerico)) {
            esValido = false;
            establecerError(campo, 'Debe ingresar un número válido');
        } else if (min !== null && valorNumerico < min) {
            esValido = false;
            establecerError(campo, `El valor mínimo es ${min}`);
        } else if (max !== null && valorNumerico > max) {
            esValido = false;
            establecerError(campo, `El valor máximo es ${max}`);
        }
    }
    
    // Validar select
    if (campo.tagName === 'SELECT' && valor === '') {
        esValido = false;
        establecerError(campo, 'Debe seleccionar una opción');
    }
    
    if (esValido) {
        limpiarError(campo);
    }
    
    return esValido;
}

/**
 * Valida el campo de identificación del paciente
 * @param {HTMLElement} campo
 * @returns {boolean}
 */
function validarIdentificacion(campo) {
    const valor = campo.value.trim();
    
    if (valor === '') {
        establecerError(campo, 'La identificación es obligatoria');
        return false;
    }
    
    // Validar que contenga solo números y letras (para cédulas y pasaportes)
    const patron = /^[a-zA-Z0-9]+$/;
    if (!patron.test(valor)) {
        establecerError(campo, 'La identificación solo puede contener letras y números');
        return false;
    }
    
    // Validar longitud mínima
    if (valor.length < 5) {
        establecerError(campo, 'La identificación debe tener al menos 5 caracteres');
        return false;
    }
    
    limpiarError(campo);
    return true;
}

/**
 * Valida el campo de edad
 * @param {HTMLElement} campo
 * @returns {boolean}
 */
function validarEdad(campo) {
    const valor = campo.value.trim();
    
    if (valor === '') {
        establecerError(campo, 'La edad es obligatoria');
        return false;
    }
    
    const edad = parseInt(valor);
    
    if (isNaN(edad)) {
        establecerError(campo, 'Ingrese una edad válida');
        return false;
    }
    
    if (edad < 0) {
        establecerError(campo, 'La edad no puede ser negativa');
        return false;
    }
    
    if (edad > 150) {
        establecerError(campo, 'La edad no puede ser mayor a 150 años');
        return false;
    }
    
    limpiarError(campo);
    return true;
}

/**
 * Valida el campo de nombre del paciente
 * @param {HTMLElement} campo
 * @returns {boolean}
 */
function validarNombre(campo) {
    const valor = campo.value.trim();
    
    if (valor === '') {
        establecerError(campo, 'El nombre del paciente es obligatorio');
        return false;
    }
    
    // Validar que contenga al menos dos palabras (nombre y apellido)
    const palabras = valor.split(' ').filter(function(p) { return p.length > 0; });
    if (palabras.length < 2) {
        // Solo advertencia, no bloquear
        campo.classList.add('is-warning');
    } else {
        campo.classList.remove('is-warning');
    }
    
    // Validar que contenga solo letras, espacios y caracteres especiales de nombres
    const patron = /^[a-zA-ZáéíóúÁÉÍÓÚñÑüÜ\s]+$/;
    if (!patron.test(valor)) {
        establecerError(campo, 'El nombre solo puede contener letras y espacios');
        return false;
    }
    
    if (valor.length < 3) {
        establecerError(campo, 'El nombre debe tener al menos 3 caracteres');
        return false;
    }
    
    limpiarError(campo);
    return true;
}

/**
 * Valida el formulario completo
 * @param {HTMLFormElement} formulario
 * @returns {boolean}
 */
function validarFormularioCompleto(formulario) {
    let esValido = true;
    
    // Validar todos los campos requeridos
    const camposRequeridos = formulario.querySelectorAll('[required]');
    camposRequeridos.forEach(function(campo) {
        if (!validarCampo(campo)) {
            esValido = false;
        }
    });
    
    // Validaciones específicas
    const identificacion = document.getElementById('identificacionPaciente');
    if (identificacion && !validarIdentificacion(identificacion)) {
        esValido = false;
    }
    
    const edad = document.getElementById('edad');
    if (edad && !validarEdad(edad)) {
        esValido = false;
    }
    
    const nombre = document.getElementById('nombrePaciente');
    if (nombre && !validarNombre(nombre)) {
        esValido = false;
    }
    
    return esValido;
}

/**
 * Establece un mensaje de error en un campo
 * @param {HTMLElement} campo
 * @param {string} mensaje
 */
function establecerError(campo, mensaje) {
    campo.classList.remove('is-valid');
    campo.classList.add('is-invalid');
    
    let feedback = campo.parentNode.querySelector('.invalid-feedback');
    if (!feedback) {
        feedback = document.createElement('div');
        feedback.className = 'invalid-feedback';
        campo.parentNode.appendChild(feedback);
    }
    feedback.textContent = mensaje;
}

/**
 * Limpia el error de un campo
 * @param {HTMLElement} campo
 */
function limpiarError(campo) {
    campo.classList.remove('is-invalid');
    campo.classList.add('is-valid');
}

/**
 * Muestra una alerta de error
 * @param {string} mensaje
 */
function mostrarAlertaError(mensaje) {
    // Buscar si ya existe una alerta
    let alertaExistente = document.querySelector('.alert-validacion');
    if (alertaExistente) {
        alertaExistente.remove();
    }
    
    const alerta = document.createElement('div');
    alerta.className = 'alert alert-danger alert-dismissible fade show alert-validacion';
    alerta.setAttribute('role', 'alert');
    alerta.innerHTML = `
        <i class="bi bi-exclamation-triangle me-2"></i>
        ${mensaje}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
    `;
    
    const formulario = document.getElementById('formNotaOperatoria');
    if (formulario) {
        formulario.parentNode.insertBefore(alerta, formulario);
    }
    
    // Auto-cerrar después de 5 segundos
    setTimeout(function() {
        if (alerta.parentNode) {
            alerta.remove();
        }
    }, 5000);
}

/**
 * Muestra una alerta de éxito
 * @param {string} mensaje
 */
function mostrarAlertaExito(mensaje) {
    const alerta = document.createElement('div');
    alerta.className = 'alert alert-success alert-dismissible fade show';
    alerta.setAttribute('role', 'alert');
    alerta.innerHTML = `
        <i class="bi bi-check-circle me-2"></i>
        ${mensaje}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
    `;
    
    const formulario = document.getElementById('formNotaOperatoria');
    if (formulario) {
        formulario.parentNode.insertBefore(alerta, formulario);
    }
}
