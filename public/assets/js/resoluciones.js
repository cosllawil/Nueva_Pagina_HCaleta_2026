// Variables globales de paginación
let currentData = [];
let currentPage = 1;
const limit = 10;

document.addEventListener('DOMContentLoaded', () => {
    // Referencias a elementos
    const tabBtns = document.querySelectorAll('.res-tab-btn');
    const tabContents = document.querySelectorAll('.res-tab-content');
    const btnBuscar = document.getElementById('res-btn-buscar');
    const selectMes = document.getElementById('res-mes');
    const selectAnio = document.getElementById('res-anio');

    // Inicializar Select2
    if (typeof $ !== 'undefined') {
        $('#res-mes').select2({ width: '100%' });
        $('#res-anio').select2({ width: '100%' });
    }

    // Set initial button text
    const activeTabBtn = document.querySelector('.res-tab-btn.active');
    if (activeTabBtn) {
        let tabName = activeTabBtn.textContent.trim();
        btnBuscar.innerHTML = `<i class="fa-solid fa-magnifying-glass"></i> Buscar ${tabName}`;
    }

    // Lógica de Tabs
    tabBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            // Remover active de todos los botones
            tabBtns.forEach(b => b.classList.remove('active'));
            // Agregar active al clickeado
            btn.classList.add('active');

            // Ocultar todos los contenidos
            tabContents.forEach(content => content.classList.remove('active'));
            // Mostrar el contenido objetivo
            const targetId = btn.getAttribute('data-target');
            document.getElementById(targetId).classList.add('active');

            // Actualizar texto del botón buscar
            let tabName = btn.textContent.trim();
            btnBuscar.innerHTML = `<i class="fa-solid fa-magnifying-glass"></i> Buscar ${tabName}`;
            
            // Limpiar formulario y ocultar resultados al cambiar de pestaña
            if (typeof $ !== 'undefined') {
                $('#res-mes').val('').trigger('change');
                $('#res-anio').val('').trigger('change');
            } else {
                selectMes.value = '';
                selectAnio.value = '';
            }
            
            // Ocultar la tabla de resultados
            const resultadosWrapper = document.getElementById('res-resultados-wrapper');
            if (resultadosWrapper) resultadosWrapper.style.display = 'none';
            
            // Volver a mostrar la alerta de información
            const infoAlert = document.querySelector('.res-alert-info');
            if (infoAlert) infoAlert.style.display = 'block';
            
            // Volver a mostrar los títulos de sección
            document.querySelectorAll('.res-section-title').forEach(el => el.style.display = 'block');
        });
    });

    // Lógica del Buscador
    btnBuscar.addEventListener('click', () => {
        const mes = selectMes.options[selectMes.selectedIndex].text;
        const anio = selectAnio.value || 'todos los años';
        
        // Determinar qué tab está activa
        const activeTabBtn = document.querySelector('.res-tab-btn.active');
        const activeTarget = activeTabBtn.getAttribute('data-target');
        
        // Cambiar el tipo de documento según el tab para que coincida con la base de datos
        let tipoDoc = "Resoluciones";
        if(activeTarget === 'tab-directivas') tipoDoc = "Directivas";
        else if(activeTarget === 'tab-planes') tipoDoc = "Planes";

        // Contenedor de resultados de la tab activa
        const containerId = activeTarget.replace('tab-', 'results-');
        const resultsContainer = document.getElementById(containerId);
        const resultadosWrapper = document.getElementById('res-resultados-wrapper');
        const infoAlert = document.querySelector('.res-alert-info');
        
        // Mostrar loader
        const loadingContainer = document.getElementById('loading_container');
        if (loadingContainer) loadingContainer.style.display = 'flex';
        
        // Ocultar wrapper y alerta
        if (resultadosWrapper) resultadosWrapper.style.display = 'none';
        if (infoAlert) infoAlert.style.display = 'none';
        
        // Ocultar títulos de sección
        document.querySelectorAll('.res-section-title').forEach(el => el.style.display = 'none');
        
        // Realizar la petición a la API (pedimos hasta 1000 registros para paginarlos en el frontend)
        fetch(`/Nueva_Pagina_HCaleta_2026/public/api/resoluciones/buscar?mes=${encodeURIComponent(selectMes.value)}&anio=${encodeURIComponent(selectAnio.value)}&tipo=${encodeURIComponent(tipoDoc)}&limit=1000`)
            .then(response => response.json())
            .then(data => {
                // Ocultar loader
                if (loadingContainer) loadingContainer.style.display = 'none';
                
                // Limpiar resultados anteriores
                if (resultsContainer) resultsContainer.innerHTML = '';
                
                // Considerar data directo o data.data dependiendo de cómo responda tu API
                const resultsArray = Array.isArray(data) ? data : (data.data || []);
                
                if (resultsArray.length > 0) {
                    // Hay resultados
                    if (resultadosWrapper) resultadosWrapper.style.display = 'block';
                    
                    // Guardar en la variable global para la paginación
                    currentData = resultsArray;
                    currentPage = 1;
                    
                    renderTablePage();
                } else {
                    // Mostrar alerta de vacío y modal de validación
                    if (infoAlert) {
                        infoAlert.style.display = 'block';
                    }
                    if (resultadosWrapper) resultadosWrapper.style.display = 'none';
                    
                    showModal("No se encontraron registros con los datos ingresados.");
                }
            })
            .catch(error => {
                if (loadingContainer) loadingContainer.style.display = 'none';
                console.error('Error:', error);
                showModal("Ocurrió un error al buscar los documentos.");
            });
    });
});

// Funciones de paginación
function renderTablePage() {
    const activeTabBtn = document.querySelector('.res-tab-btn.active');
    const activeTarget = activeTabBtn.getAttribute('data-target');
    const suffix = activeTarget.replace('tab-', '');
    const tbody = document.getElementById('results-' + suffix);
    
    tbody.innerHTML = '';
    
    const start = (currentPage - 1) * limit;
    const end = start + limit;
    const paginatedItems = currentData.slice(start, end);
    
    paginatedItems.forEach(item => {
        const tr = document.createElement('tr');
        
        let fechaCapitalizada = "Fecha no especificada";
        if (item.fecha) {
            const fechaParts = item.fecha.split('-');
            if (fechaParts.length === 3) {
                const dateObj = new Date(fechaParts[0], fechaParts[1]-1, fechaParts[2]);
                const opcionesFecha = { day: '2-digit', month: 'short', year: 'numeric' };
                const fechaFormateada = dateObj.toLocaleDateString('es-ES', opcionesFecha).replace('.', '');
                fechaCapitalizada = fechaFormateada.split(' ').map(w => w.charAt(0).toUpperCase() + w.slice(1)).join(' ');
            }
        }
        
        tr.innerHTML = `
            <td class="col-nowrap">${fechaCapitalizada}</td>
            <td style="white-space: normal; min-width: 250px;">${item.descripcion}</td>
            <td class="col-nowrap">
                <a href="javascript:void(0);" onclick="abrirPdfModal('/Nueva_Pagina_HCaleta_2026/public/uploads/resoluciones/${item.archivo}')" class="convocatorias-btn-ticket" style="text-decoration: none; display: inline-flex; align-items: center; gap: 6px;" title="Ver Documento">
                    <i class="fa-solid fa-download"></i> Descargar
                </a>
            </td>
        `;
        tbody.appendChild(tr);
    });
    
    renderPagination(suffix);
}

function renderPagination(suffix) {
    const paginacionContainer = document.getElementById('paginacion_container_' + suffix);
    const paginationControls = document.getElementById('pagination-controls_' + suffix);
    const pagStart = document.getElementById('pag-start_' + suffix);
    const pagEnd = document.getElementById('pag-end_' + suffix);
    const pagTotal = document.getElementById('pag-total_' + suffix);
    
    const total = currentData.length;
    paginationControls.innerHTML = '';
    const totalPages = Math.ceil(total / limit);
    
    if (totalPages <= 1) {
        paginacionContainer.style.display = 'none';
        return;
    }
    
    paginacionContainer.style.display = 'flex';
    
    const startCount = ((currentPage - 1) * limit) + 1;
    const endCount = Math.min(currentPage * limit, total);
    
    pagStart.innerText = startCount;
    pagEnd.innerText = endCount;
    pagTotal.innerText = total;
    
    // Botón Anterior
    const btnPrev = document.createElement('button');
    btnPrev.className = 'convocatorias-btn-page';
    btnPrev.innerHTML = '<i class="fa-solid fa-angle-left"></i> Anterior';
    btnPrev.onclick = () => { 
        if(currentPage > 1) { 
            currentPage--; 
            renderTablePage(); 
        } 
    };
    paginationControls.appendChild(btnPrev);
    
    // Números de página
    for(let i = 1; i <= totalPages; i++) {
        const btnNum = document.createElement('button');
        btnNum.className = 'convocatorias-btn-page' + (i === currentPage ? ' active' : '');
        btnNum.innerText = i;
        btnNum.onclick = () => { 
            currentPage = i; 
            renderTablePage(); 
        };
        paginationControls.appendChild(btnNum);
    }
    
    // Botón Siguiente
    const btnNext = document.createElement('button');
    btnNext.className = 'convocatorias-btn-page';
    btnNext.innerHTML = 'Siguiente <i class="fa-solid fa-angle-right"></i>';
    btnNext.onclick = () => { 
        if(currentPage < totalPages) { 
            currentPage++; 
            renderTablePage(); 
        } 
    };
    paginationControls.appendChild(btnNext);
}

// Elementos del Modal PDF
const pdfModal = document.getElementById('pdfModal');
const pdfModalContent = document.getElementById('pdfModalContent');
const pdfIframe = document.getElementById('pdfIframe');
const closePdfBtn = document.getElementById('closePdfBtn');
const closePdfIcon = document.getElementById('closePdfIcon');

// Función global para abrir el PDF
window.abrirPdfModal = function(url) {
    if (pdfIframe && pdfModal) {
        pdfIframe.src = url;
        pdfModal.classList.remove('tw-hidden');
        // Animación de entrada
        setTimeout(() => {
            pdfModal.classList.remove('tw-opacity-0');
            if (pdfModalContent) {
                pdfModalContent.classList.remove('tw-scale-95');
                pdfModalContent.classList.add('tw-scale-100');
            }
        }, 10);
    }
};

function closePdfModal() {
    if (pdfModal) {
        // Animación de salida
        pdfModal.classList.add('tw-opacity-0');
        if (pdfModalContent) {
            pdfModalContent.classList.remove('tw-scale-100');
            pdfModalContent.classList.add('tw-scale-95');
        }
        // Esperar transición antes de ocultar
        setTimeout(() => {
            pdfModal.classList.add('tw-hidden');
            if (pdfIframe) pdfIframe.src = ''; // Limpiar src
        }, 300);
    }
}

if (closePdfBtn) closePdfBtn.addEventListener('click', closePdfModal);
if (closePdfIcon) closePdfIcon.addEventListener('click', closePdfModal);

// Cerrar si hace clic en el fondo gris exterior
if (pdfModal) {
    pdfModal.addEventListener('click', function(e) {
        if (e.target === pdfModal) {
            closePdfModal();
        }
    });
}

const validationModal = document.getElementById('validationModal');
const modalMessage = document.getElementById('modal-message');

function showModal(message) {
    if (modalMessage) modalMessage.innerText = message;
    if (validationModal) validationModal.classList.remove('tw-hidden');
}

// Global closeModal so it works via onclick="closeModal()" in HTML
window.closeModal = function() {
    if (validationModal) validationModal.classList.add('tw-hidden');
}

