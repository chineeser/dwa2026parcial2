/**
 * Funcionalidad general de la aplicación
 * Sistema de Registro Operatorio
 */

document.addEventListener('DOMContentLoaded', function() {
    inicializarSidebar();
    inicializarTooltips();
    inicializarAutoOcultarAlertas();
});

/**
 * Inicializa la funcionalidad del sidebar (menú lateral)
 */
function inicializarSidebar() {
    // Toggle del sidebar en móviles
    const burgerBtn = document.querySelector('.burger-btn');
    const sidebar = document.getElementById('sidebar');
    
    if (burgerBtn && sidebar) {
        burgerBtn.addEventListener('click', function(e) {
            e.preventDefault();
            sidebar.classList.toggle('active');
        });
    }
    
    // Cerrar sidebar al hacer clic en el botón X
    const sidebarHide = document.querySelector('.sidebar-hide');
    if (sidebarHide && sidebar) {
        sidebarHide.addEventListener('click', function(e) {
            e.preventDefault();
            sidebar.classList.remove('active');
        });
    }
    
    // Cerrar sidebar al hacer clic fuera de él en móviles
    document.addEventListener('click', function(e) {
        if (window.innerWidth < 1200) {
            if (!sidebar.contains(e.target) && !burgerBtn.contains(e.target)) {
                sidebar.classList.remove('active');
            }
        }
    });
}

/**
 * Inicializa los tooltips de Bootstrap
 */
function inicializarTooltips() {
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[title]'));
    tooltipTriggerList.forEach(function(tooltipTriggerEl) {
        // Solo inicializar si Bootstrap está disponible
        if (typeof bootstrap !== 'undefined' && bootstrap.Tooltip) {
            new bootstrap.Tooltip(tooltipTriggerEl);
        }
    });
}

/**
 * Auto-oculta las alertas después de un tiempo
 */
function inicializarAutoOcultarAlertas() {
    const alertas = document.querySelectorAll('.alert:not(.alert-permanent)');
    
    alertas.forEach(function(alerta) {
        setTimeout(function() {
            if (alerta.parentNode) {
                const bsAlert = new bootstrap.Alert(alerta);
                bsAlert.close();
            }
        }, 8000); // Ocultar después de 8 segundos
    });
}

/**
 * Función para confirmar eliminación
 * @param {number} id - ID del registro
 * @param {string} nombre - Nombre para mostrar en el mensaje
 * @returns {boolean}
 */
function confirmarEliminacionRapida(id, nombre) {
    if (confirm('¿Está seguro que desea eliminar el registro de "' + nombre + '"?\n\nEsta acción no se puede deshacer.')) {
        window.location.href = 'index.php?accion=eliminar&id=' + id;
        return true;
    }
    return false;
}

/**
 * Función para formatear fechas
 * @param {string} fechaStr - Fecha en formato string
 * @returns {string} Fecha formateada
 */
function formatearFecha(fechaStr) {
    const fecha = new Date(fechaStr);
    const opciones = { 
        year: 'numeric', 
        month: '2-digit', 
        day: '2-digit',
        hour: '2-digit',
        minute: '2-digit'
    };
    return fecha.toLocaleDateString('es-EC', opciones);
}

/**
 * Función para copiar texto al portapapeles
 * @param {string} texto - Texto a copiar
 */
function copiarAlPortapapeles(texto) {
    if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(texto).then(function() {
            mostrarToast('Texto copiado al portapapeles', 'success');
        }).catch(function(err) {
            console.error('Error al copiar: ', err);
        });
    } else {
        // Fallback para navegadores antiguos
        const textarea = document.createElement('textarea');
        textarea.value = texto;
        document.body.appendChild(textarea);
        textarea.select();
        document.execCommand('copy');
        document.body.removeChild(textarea);
        mostrarToast('Texto copiado al portapapeles', 'success');
    }
}

/**
 * Muestra un mensaje tipo toast
 * @param {string} mensaje - Mensaje a mostrar
 * @param {string} tipo - Tipo de toast (success, error, warning, info)
 */
function mostrarToast(mensaje, tipo) {
    const toastContainer = document.getElementById('toastContainer') || crearToastContainer();
    
    const toastEl = document.createElement('div');
    toastEl.className = `toast align-items-center text-white bg-${tipo === 'error' ? 'danger' : tipo} border-0`;
    toastEl.setAttribute('role', 'alert');
    toastEl.setAttribute('aria-live', 'assertive');
    toastEl.setAttribute('aria-atomic', 'true');
    
    toastEl.innerHTML = `
        <div class="d-flex">
            <div class="toast-body">
                ${mensaje}
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Cerrar"></button>
        </div>
    `;
    
    toastContainer.appendChild(toastEl);
    
    const toast = new bootstrap.Toast(toastEl, { autohide: true, delay: 3000 });
    toast.show();
    
    toastEl.addEventListener('hidden.bs.toast', function() {
        toastEl.remove();
    });
}

/**
 * Crea el contenedor de toasts si no existe
 * @returns {HTMLElement}
 */
function crearToastContainer() {
    const container = document.createElement('div');
    container.id = 'toastContainer';
    container.className = 'toast-container position-fixed bottom-0 end-0 p-3';
    container.style.zIndex = '9999';
    document.body.appendChild(container);
    return container;
}

/**
 * Función de búsqueda en tiempo real para tablas
 * @param {string} inputId - ID del input de búsqueda
 * @param {string} tablaId - ID de la tabla
 */
function busquedaEnTabla(inputId, tablaId) {
    const input = document.getElementById(inputId);
    const tabla = document.getElementById(tablaId);
    
    if (!input || !tabla) return;
    
    input.addEventListener('keyup', function() {
        const filtro = this.value.toLowerCase();
        const filas = tabla.getElementsByTagName('tbody')[0].getElementsByTagName('tr');
        
        for (let i = 0; i < filas.length; i++) {
            const celdas = filas[i].getElementsByTagName('td');
            let encontrado = false;
            
            for (let j = 0; j < celdas.length; j++) {
                const texto = celdas[j].textContent || celdas[j].innerText;
                if (texto.toLowerCase().indexOf(filtro) > -1) {
                    encontrado = true;
                    break;
                }
            }
            
            filas[i].style.display = encontrado ? '' : 'none';
        }
    });
}

/**
 * Función para exportar tabla a CSV
 * @param {string} tablaId - ID de la tabla a exportar
 * @param {string} nombreArchivo - Nombre del archivo CSV
 */
function exportarTablaCSV(tablaId, nombreArchivo) {
    const tabla = document.getElementById(tablaId);
    if (!tabla) return;
    
    let csv = [];
    const filas = tabla.querySelectorAll('tr');
    
    filas.forEach(function(fila) {
        const celdas = fila.querySelectorAll('th, td');
        const filaDatos = [];
        
        celdas.forEach(function(celda) {
            // Limpiar el texto y escapar comillas
            let texto = celda.textContent.trim().replace(/"/g, '""');
            filaDatos.push('"' + texto + '"');
        });
        
        csv.push(filaDatos.join(','));
    });
    
    // Crear el archivo CSV
    const csvContenido = '\uFEFF' + csv.join('\n'); // BOM para UTF-8
    const blob = new Blob([csvContenido], { type: 'text/csv;charset=utf-8;' });
    
    // Descargar el archivo
    const enlace = document.createElement('a');
    enlace.href = URL.createObjectURL(blob);
    enlace.download = nombreArchivo || 'exportacion.csv';
    enlace.click();
    
    mostrarToast('Archivo CSV exportado correctamente', 'success');
}
