// controlinterno.js
document.addEventListener('DOMContentLoaded', function() {
    
    // Variables de estado
    let currentData = [];
    let currentPage = 1;
    let currentLimit = 10;
    
    // Elementos del DOM (Formulario)
    const radios = document.querySelectorAll('.controlinterno-radio-input');
    const colAnio = document.getElementById('col_anio');
    const colMes = document.getElementById('col_mes');
    const colDescripcion = document.getElementById('col_descripcion');
    
    const filtroTexto = document.getElementById('filtro-texto');
    const filtroAnio = document.getElementById('filtro-anio');
    const filtroMes = document.getElementById('filtro-mes');
    
    const form = document.getElementById('formBusquedaControlInterno');
    const errorTexto = document.getElementById('error_texto');
    
    // Elementos del DOM (Resultados)
    const resultadosContainer = document.getElementById('resultados_container');
    const loadingContainer = document.getElementById('loading_container');
    const tbody = document.getElementById('controlinterno-body');
    const paginationControls = document.getElementById('pagination-controls');
    const elPagStart = document.getElementById('pag-start');
    const elPagEnd = document.getElementById('pag-end');
    const elPagTotal = document.getElementById('pag-total');
    const paginacionContainer = document.getElementById('paginacion_container');

    // Inicializar Select2 para AÃƒÂ±o y Mes
    if (typeof $ !== 'undefined') {
        $('#filtro-anio').select2({
            width: '100%'
        });
        $('#filtro-mes').select2({
            width: '100%'
        });

        // Quitar error automÃƒÂ¡ticamente al seleccionar (Select2)
        $('#filtro-anio, #filtro-mes').on('change', function() {
            this.classList.remove('has-error');
            const errorElement = document.getElementById('error_' + this.id.split('-')[1]);
            if (errorElement) errorElement.style.display = 'none';
        });
    }

    // Elementos del Modal
    const validationModal = document.getElementById('validationModal');
    const modalMessage = document.getElementById('modal-message');
    const btnCloseModal = document.querySelector('.controlinterno-btn-modal');
    const modalOverlay = document.querySelector('.controlinterno-modal-overlay');

    // Elementos del Modal PDF
    const pdfModal = document.getElementById('pdfModal');
    const pdfModalContent = document.getElementById('pdfModalContent');
    const pdfIframe = document.getElementById('pdfIframe');
    const closePdfBtn = document.getElementById('closePdfBtn');
    const closePdfIcon = document.getElementById('closePdfIcon');
    
    // FunciÃƒÂ³n global para abrir el PDF
    window.abrirPdfModal = function(url) {
        if (pdfIframe && pdfModal) {
            pdfIframe.src = url;
            pdfModal.classList.remove('tw-hidden');
            // AnimaciÃƒÂ³n de entrada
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
            // AnimaciÃƒÂ³n de salida
            pdfModal.classList.add('tw-opacity-0');
            if (pdfModalContent) {
                pdfModalContent.classList.remove('tw-scale-100');
                pdfModalContent.classList.add('tw-scale-95');
            }
            // Esperar transiciÃƒÂ³n antes de ocultar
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

    function showModal(message) {
        if (modalMessage) modalMessage.innerText = message;
        if (validationModal) validationModal.classList.remove('tw-hidden');
    }

    // Modal exposes closeModal to global scope so onclick="closeModal()" works
    window.closeModal = function() {
        if (validationModal) validationModal.classList.add('tw-hidden');
    }

    if (btnCloseModal) btnCloseModal.addEventListener('click', closeModal);
    if (modalOverlay) modalOverlay.addEventListener('click', closeModal);

    // Cambiar tipo de bÃƒÂºsqueda
    radios.forEach(radio => {
        radio.addEventListener('change', function () {
            // Ocultar errores
            const errorTexto = document.getElementById('error_texto');
            if (errorTexto) errorTexto.style.display = 'none';

            // Reiniciar inputs
            const filtroAnio = document.getElementById('filtro-anio');
            const filtroMes = document.getElementById('filtro-mes');
            const filtroTexto = document.getElementById('filtro-texto');
            
            if (typeof $ !== 'undefined' && $(filtroAnio).data('select2')) {
                $(filtroAnio).val(new Date().getFullYear().toString()).trigger('change');
                $(filtroMes).val('').trigger('change');
            } else {
                if (filtroAnio) filtroAnio.value = new Date().getFullYear().toString();
                if (filtroMes) filtroMes.value = '';
            }
            if (filtroTexto) filtroTexto.value = '';

            // Reiniciar la vista de resultados (Ocultar tabla, mostrar alerta)
            const resultadosContainer = document.getElementById('resultados_container');
            const infoAlert = document.getElementById('info_alert');
            
            if (resultadosContainer) resultadosContainer.style.display = 'none';
            if (infoAlert) infoAlert.style.display = 'block';

            // Alternar la visibilidad de las columnas
            if (this.value === 'anio') {
                colAnio.style.display = 'block';
                colMes.style.display = 'block';
                colDescripcion.style.display = 'none';
            } else {
                colAnio.style.display = 'none';
                colMes.style.display = 'none';
                colDescripcion.style.display = 'block';
            }
        });
    });
    
    // Quitar error al escribir
    filtroTexto.addEventListener('input', function() {
        this.classList.remove('has-error');
        errorTexto.style.display = 'none';
    });

    // Formulario Submit
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const searchType = document.querySelector('.controlinterno-radio-input:checked').value;
        
        // Validación
        if (searchType === 'descripcion' && !filtroTexto.value.trim()) {
            filtroTexto.classList.add('has-error');
            if (errorTexto) errorTexto.style.display = 'block'; 
            showModal("El campo de búsqueda por descripción es obligatorio.");
            filtroTexto.focus();
            return;
        }
        
        currentPage = 1;
        cargarControlInterno(searchType);
    });

    function cargarControlInterno(searchType) {
        let texto = '';
        let anio = '';
        let mes = '';
        
        if (searchType === 'anio') {
            anio = filtroAnio.value;
            mes = filtroMes.value;
        } else {
            texto = filtroTexto.value;
        }
        
        // Mostrar loader flotante, ocultar resultados y alerta
        if (loadingContainer) loadingContainer.style.display = 'block';
        resultadosContainer.style.display = 'none';
        
        const infoAlert = document.getElementById('info_alert');
        if (infoAlert) infoAlert.style.display = 'none';
        
        const url = `/Nueva_Pagina_HCaleta_2026/public/api/controlinterno/buscar?texto=${encodeURIComponent(texto)}&anio=${anio}&mes=${mes}&page=${currentPage}&limit=${currentLimit}`;
        
        fetch(url)
            .then(response => response.json())
            .then(data => {
                if (loadingContainer) loadingContainer.style.display = 'none';
                
                if(data.status === 'success') {
                    if (data.data.length === 0) {
                        resultadosContainer.style.display = 'none';
                        showModal("No se encontraron registros con los datos ingresados.");
                        
                        const infoAlert = document.getElementById('info_alert');
                        if (infoAlert) infoAlert.style.display = 'block';
                    } else {
                        resultadosContainer.style.display = 'block';
                        renderTable(data.data);
                        renderPagination(data.total, data.page, data.limit);
                        updateCounters(data.total, data.page, data.limit, data.data.length);
                    }
                } else {
                    resultadosContainer.style.display = 'block';
                    mostrarError();
                }
            })
            .catch(error => {
                console.error("Error fetching data:", error);
                if (loadingContainer) loadingContainer.style.display = 'none';
                resultadosContainer.style.display = 'block';
                mostrarError();
            });
    }
    
    function renderTable(data) {
        tbody.innerHTML = '';
        
        paginacionContainer.style.display = 'flex';
        
        data.forEach(item => {
            const fechaParts = item.fecha.split('-');
            const dateObj = new Date(fechaParts[0], fechaParts[1]-1, fechaParts[2]);
            const opciones = { day: '2-digit', month: 'short', year: 'numeric' };
            const fechaFormateada = dateObj.toLocaleDateString('es-ES', opciones).replace('.', ''); 
            const fechaCapitalizada = fechaFormateada.split(' ').map(w => w.charAt(0).toUpperCase() + w.slice(1)).join(' ');
            
            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td class="col-nowrap">${fechaCapitalizada}</td>
                <td style="white-space: normal; min-width: 250px;">${item.descripcion}</td>
                <td class="col-nowrap">
                    <a href="javascript:void(0);" onclick="abrirPdfModal('/Nueva_Pagina_HCaleta_2026/public/uploads/control/${item.archivo}')" class="controlinterno-btn-ticket" style="text-decoration: none; display: inline-flex; align-items: center; gap: 6px;">
                        <i class="fa-solid fa-download"></i> Descargar
                    </a>
                </td>
            `;
            tbody.appendChild(tr);
        });
    }
    
    function renderPagination(total, page, limit) {
        paginationControls.innerHTML = '';
        const totalPages = Math.ceil(total / limit);
        
        if (totalPages <= 1) {
            paginacionContainer.style.display = 'none';
            return;
        }
        
        const btnPrev = document.createElement('button');
        btnPrev.className = 'controlinterno-btn-page';
        btnPrev.innerHTML = '<i class="fa-solid fa-angle-left"></i> Anterior';
        btnPrev.onclick = () => { 
            if(page > 1) { 
                currentPage--; 
                const searchType = document.querySelector('.controlinterno-radio-input:checked').value;
                cargarControlInterno(searchType); 
            } 
        };
        paginationControls.appendChild(btnPrev);

        for (let i = 1; i <= totalPages; i++) {
            const btnNum = document.createElement('button');
            btnNum.className = 'controlinterno-btn-page' + (i === page ? ' active' : '');
            btnNum.innerText = i;
            btnNum.onclick = () => { 
                currentPage = i; 
                const searchType = document.querySelector('.controlinterno-radio-input:checked').value;
                cargarControlInterno(searchType); 
            };
            paginationControls.appendChild(btnNum);
        }
        
        const btnNext = document.createElement('button');
        btnNext.className = 'controlinterno-btn-page';
        btnNext.innerHTML = 'Siguiente <i class="fa-solid fa-angle-right"></i>';
        btnNext.onclick = () => { 
            if(page < totalPages) { 
                currentPage++; 
                const searchType = document.querySelector('.controlinterno-radio-input:checked').value;
                cargarControlInterno(searchType); 
            } 
        };
        paginationControls.appendChild(btnNext);
    }
    
    function updateCounters(total, page, limit, currentItemsCount) {
        elPagTotal.innerText = total;
        
        if (total === 0) {
            elPagStart.innerText = 0;
            elPagEnd.innerText = 0;
        } else {
            const start = ((page - 1) * limit) + 1;
            const end = start + currentItemsCount - 1;
            elPagStart.innerText = start;
            elPagEnd.innerText = end;
        }
    }
    
    function mostrarError() {
        tbody.innerHTML = '<tr><td colspan="3" style="text-align:center; padding: 40px; color: #ef4444;"><i class="fa-solid fa-circle-exclamation fa-2x" style="margin-bottom: 10px;"></i><br>OcurriÃƒÂ³ un error al cargar los documentos de control interno. Intente nuevamente.</td></tr>';
        paginacionContainer.style.display = 'none';
    }

});
