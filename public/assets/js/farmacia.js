// farmacia.js
document.addEventListener('DOMContentLoaded', function() {
    
    let currentPage = 1;
    let currentLimit = 15;
    
    const form = document.getElementById('formBusquedaFarmacia');
    const filtroTexto = document.getElementById('filtro-texto');
    const errorTexto = document.getElementById('error_texto');
    
    const resultadosContainer = document.getElementById('resultados_container');
    const loadingContainer = document.getElementById('loading_container');
    const infoAlert = document.getElementById('info_alert');
    const cardsContainer = document.getElementById('farmacia-cards-container');
    const autocompleteList = document.getElementById('autocomplete-list');
    let debounceTimer;
    
    const paginationControls = document.getElementById('pagination-controls');
    const elPagStart = document.getElementById('pag-start');
    const elPagEnd = document.getElementById('pag-end');
    const elPagTotal = document.getElementById('pag-total');
    const paginacionContainer = document.getElementById('paginacion_container');

    const validationModal = document.getElementById('validationModal');
    const modalMessage = document.getElementById('modal-message');

    function showModal(message) {
        if (modalMessage) modalMessage.innerText = message;
        if (validationModal) validationModal.classList.remove('tw-hidden');
    }

    window.closeModal = function() {
        if (validationModal) validationModal.classList.add('tw-hidden');
    }

    // Autocompletado (mostrar hasta 5 coincidencias para elegir)
    filtroTexto.addEventListener('input', function() {
        this.classList.remove('has-error');
        errorTexto.style.display = 'none';
        
        const query = this.value.trim();
        if (query.length < 2) {
            autocompleteList.style.display = 'none';
            return;
        }

        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(() => {
            const url = `/Nueva_Pagina_HCaleta_2026/public/api/farmacia/buscar?query=${encodeURIComponent(query)}&page=1&limit=5`;
            fetch(url)
                .then(response => response.json())
                .then(data => {
                    autocompleteList.innerHTML = '';
                    if (data.status === 'success' && data.data.length > 0) {
                        data.data.forEach(item => {
                            const li = document.createElement('li');
                            const nombre = item.nombre;
                            const extras = item.concentracion ? ' ' + item.concentracion : '';
                            const nombreCompleto = nombre + extras;
                            
                            // Highlight query match
                            const regex = new RegExp(`(${query})`, "gi");
                            const highlighted = nombreCompleto.replace(regex, "<strong>$1</strong>");
                            
                            li.innerHTML = `<i class="fa-solid fa-magnifying-glass"></i> <span style="color: #062863;">${highlighted}</span>`;
                            
                            li.addEventListener('click', function() {
                                // Limpiar múltiples espacios internos para que se vea bien en el input
                                const cleanNombre = nombre.replace(/\s+/g, ' ').trim();
                                filtroTexto.value = cleanNombre;
                                autocompleteList.style.display = 'none';
                                
                                // Opcional: disparar la búsqueda automáticamente al seleccionar
                                // buscarMedicamentos();
                            });
                            autocompleteList.appendChild(li);
                        });
                        autocompleteList.style.display = 'block';
                    } else {
                        autocompleteList.style.display = 'none';
                    }
                })
                .catch(() => {
                    autocompleteList.style.display = 'none';
                });
        }, 300);
    });

    // Close autocomplete when clicking outside
    document.addEventListener('click', function(e) {
        if (e.target !== filtroTexto && e.target !== autocompleteList) {
            autocompleteList.style.display = 'none';
        }
    });

    form.addEventListener('submit', function(e) {
        e.preventDefault();
        
        if (!filtroTexto.value.trim()) {
            filtroTexto.classList.add('has-error');
            errorTexto.style.display = 'block';
            showModal("Debe ingresar un texto para buscar.");
            filtroTexto.focus();
            return;
        }
        
        currentPage = 1;
        buscarMedicamentos();
    });

    function buscarMedicamentos() {
        const query = filtroTexto.value.trim();
        
        loadingContainer.style.display = 'block';
        resultadosContainer.style.display = 'none';
        if (infoAlert) infoAlert.style.display = 'none';
        
        const url = `/Nueva_Pagina_HCaleta_2026/public/api/farmacia/buscar?query=${encodeURIComponent(query)}&page=${currentPage}&limit=${currentLimit}`;
        
        fetch(url)
            .then(response => response.json())
            .then(data => {
                loadingContainer.style.display = 'none';
                
                if(data.status === 'success') {
                    if (data.data.length === 0) {
                        resultadosContainer.style.display = 'none';
                        showModal("No se encontraron medicamentos con ese nombre.");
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
                loadingContainer.style.display = 'none';
                resultadosContainer.style.display = 'block';
                mostrarError();
            });
    }

    function getBadgeConfig(status) {
        switch(parseInt(status)) {
            case 1:
                return '<span style="color: #166534; font-weight:bold;"><i class="fa-solid fa-check"></i> Disponible</span>';
            case 2:
                return '<span style="color: #b45309; font-weight:bold;"><i class="fa-solid fa-triangle-exclamation"></i> Poco Stock</span>';
            case 3:
                return '<span style="color: #b91c1c; font-weight:bold;"><i class="fa-solid fa-xmark"></i> Agotado</span>';
            default:
                return '<span style="color: #166534; font-weight:bold;"><i class="fa-solid fa-check"></i> Disponible</span>';
        }
    }

    function renderTable(data) {
        cardsContainer.innerHTML = '';
        paginacionContainer.style.display = 'flex';
        
        data.forEach(item => {
            // Simulate PNME and SIS coverage tags randomly for demo purposes
            const isPnme = Math.random() > 0.5; // Simulate PNME
            
            // Status Badges mapping to CSS classes
            let statusClass = '';
            let statusText = '';
            const statusStr = item.stock_status ? item.stock_status.toUpperCase() : 'DESCONOCIDO';
            
            switch(statusStr) {
                case 'DISPONIBLE':
                    statusClass = 'farmacia-status-disponible';
                    statusText = 'Disponible';
                    break;
                case 'POCAS_UNIDADES':
                    statusClass = 'farmacia-status-pocas';
                    statusText = 'Pocas unidades';
                    break;
                case 'AGOTADO':
                    statusClass = 'farmacia-status-agotado';
                    statusText = 'Agotado';
                    break;
                default:
                    statusClass = 'farmacia-status-none';
                    statusText = 'Desconocido';
            }

            const cubreSisHTML = parseInt(item.cubre_sis) === 1 
                             ? '<span class="farmacia-tag farmacia-tag-sis">Cubierto por SIS</span>' 
                             : '<span class="farmacia-tag farmacia-tag-none">No cubierto por SIS</span>';
            const pnmeHTML = isPnme 
                             ? '<span class="farmacia-tag farmacia-tag-pnme">PNME</span>'
                             : '<span class="farmacia-tag farmacia-tag-none">No PNME</span>';

            const card = document.createElement('div');
            card.className = 'farmacia-card';
            
            // Use the local image provided by the user
            const placeholderImg = '/Nueva_Pagina_HCaleta_2026/public/assets/img/medicamentos/medicamento.png';
            
            card.innerHTML = `
                <div class="farmacia-card-image">
                    <img src="${placeholderImg}" alt="Medicamento">
                </div>
                <div class="farmacia-card-content">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 10px; margin-bottom: 8px;">
                        <h4 class="farmacia-card-title">${item.nombre}</h4>
                        <div class="farmacia-card-status ${statusClass}">
                            ${statusText}
                        </div>
                    </div>
                    ${item.presentacion && item.presentacion !== 'N/A' ? `<p class="farmacia-card-subtitle" style="margin-bottom: 4px;"><i class="fa-solid fa-box-open" style="color:#64748b; width:16px; margin-right:4px;"></i> Presentación: <strong>${item.presentacion}</strong></p>` : ''}
                    <p class="farmacia-card-subtitle" style="margin-bottom: 4px;"><i class="fa-solid fa-droplet" style="color:#3b82f6; width:16px; margin-right:4px;"></i> Concentración: <strong>${item.concentracion || 'N/A'}</strong></p>
                    <p class="farmacia-card-subtitle"><i class="fa-solid fa-capsules" style="color:#8b5cf6; width:16px; margin-right:4px;"></i> Forma Farmacéutica: <strong>${item.FormaFarmaceutica || 'N/A'}</strong></p>
                </div>
                <a href="#" class="farmacia-card-details">
                    Ver detalles <i class="fa-solid fa-arrow-right"></i>
                </a>
            `;
            cardsContainer.appendChild(card);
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
        btnPrev.className = 'farmacia-btn-page';
        btnPrev.innerHTML = '<i class="fa-solid fa-chevron-left"></i> Anterior';
        btnPrev.onclick = () => { 
            if(page > 1) { 
                currentPage--; 
                buscarMedicamentos(); 
            } 
        };
        paginationControls.appendChild(btnPrev);
        
        // Números de página
        for(let i = 1; i <= totalPages; i++) {
            const btnNum = document.createElement('button');
            btnNum.className = 'farmacia-btn-page' + (i === page ? ' active' : '');
            btnNum.innerText = i;
            btnNum.onclick = () => { 
                currentPage = i; 
                buscarMedicamentos(); 
            };
            paginationControls.appendChild(btnNum);
        }
        
        const btnNext = document.createElement('button');
        btnNext.className = 'farmacia-btn-page';
        btnNext.innerHTML = 'Siguiente <i class="fa-solid fa-chevron-right"></i>';
        btnNext.onclick = () => { 
            if(page < totalPages) { 
                currentPage++; 
                buscarMedicamentos(); 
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
        cardsContainer.innerHTML = '<div style="text-align:center; color:red; padding: 20px; grid-column: 1 / -1;"><i class="fa-solid fa-circle-exclamation fa-2x"></i><br>Ocurrió un error al cargar el catálogo de farmacia.</div>';
        paginacionContainer.style.display = 'none';
    }

});
