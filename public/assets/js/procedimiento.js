document.addEventListener('DOMContentLoaded', function() {
    
    // Variables globales para la paginación
    let currentPage = 1;
    let currentLimit = 10;
    
    const formBusqueda = document.getElementById('formBusquedaProcedimiento');
    const inputTexto = document.getElementById('filtro-texto');
    const loadingContainer = document.getElementById('loading_container');
    const resultadosContainer = document.getElementById('resultados_container');
    const tbody = document.getElementById('procedimiento-tbody');
    const paginacionContainer = document.getElementById('paginacion_container');
    const paginationControls = document.getElementById('pagination-controls');
    
    const elPagStart = document.getElementById('pag-start');
    const elPagEnd = document.getElementById('pag-end');
    const elPagTotal = document.getElementById('pag-total');
    const infoAlert = document.getElementById('info_alert');
    const errorTexto = document.getElementById('error_texto');
    const autocompleteList = document.getElementById('autocomplete-list');
    let debounceTimer;
    
    // Al cargar la página no buscamos nada automáticamente, 
    // pero si quisiéramos podríamos llamar a buscarProcedimientos()
    
    formBusqueda.addEventListener('submit', function(e) {
        e.preventDefault();
        autocompleteList.style.display = 'none';
        currentPage = 1; // Reset to first page on new search
        buscarProcedimientos();
    });

    // Autocompletado (mostrar hasta 5 coincidencias para elegir)
    inputTexto.addEventListener('input', function() {
        this.classList.remove('has-error');
        errorTexto.style.display = 'none';
        
        const query = this.value.trim();
        if (query.length < 2) {
            autocompleteList.style.display = 'none';
            return;
        }

        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(() => {
            const url = `/Nueva_Pagina_HCaleta_2026/public/api/procedimientos/buscar?query=${encodeURIComponent(query)}&page=1&limit=5`;
            fetch(url)
                .then(response => response.json())
                .then(data => {
                    autocompleteList.innerHTML = '';
                    if (data.status === 'success' && data.data.length > 0) {
                        data.data.forEach(item => {
                            const li = document.createElement('li');
                            const nombre = item.Procedimiento;
                            
                            // Highlight query match
                            const regex = new RegExp(`(${query})`, "gi");
                            const highlighted = nombre.replace(regex, "<strong>$1</strong>");
                            
                            li.innerHTML = `<i class="fa-solid fa-magnifying-glass"></i> <span style="color: #062863;">${highlighted}</span>`;
                            
                            li.addEventListener('click', function() {
                                // Limpiar múltiples espacios internos para que se vea bien en el input
                                const cleanNombre = nombre.replace(/\s+/g, ' ').trim();
                                inputTexto.value = cleanNombre;
                                autocompleteList.style.display = 'none';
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
        if (e.target !== inputTexto && e.target !== autocompleteList) {
            autocompleteList.style.display = 'none';
        }
    });
    
    function buscarProcedimientos() {
        // Ocultar errores previos
        errorTexto.style.display = 'none';
        
        const texto = inputTexto.value.trim();
        
        // Si quieres validar que ingrese algo:
        if (texto === '') {
            inputTexto.classList.add('has-error');
            errorTexto.style.display = 'block';
            showModal("Debe ingresar un texto para buscar.");
            inputTexto.focus();
            return;
        }
        
        inputTexto.classList.remove('has-error');
        
        loadingContainer.style.display = 'block';
        resultadosContainer.style.display = 'none';
        if (infoAlert) infoAlert.style.display = 'none';
        
        const url = `/Nueva_Pagina_HCaleta_2026/public/api/procedimientos/buscar?query=${encodeURIComponent(texto)}&page=${currentPage}&limit=${currentLimit}`;
        
        fetch(url)
            .then(response => response.json())
            .then(data => {
                loadingContainer.style.display = 'none';
                
                if(data.status === 'success') {
                    if (data.data.length === 0) {
                        resultadosContainer.style.display = 'none';
                        showModal("No se encontraron procedimientos con ese nombre.");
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

    function renderTable(data) {
        tbody.innerHTML = '';
        paginacionContainer.style.display = 'flex';
        
        data.forEach(item => {
            const tr = document.createElement('tr');
            
            // Format price as currency (S/)
            const precioRaw = parseFloat(item.PrecioParticular);
            const precioFormatted = isNaN(precioRaw) ? 'No disponible' : 'S/ ' + precioRaw.toFixed(2);
            
            tr.innerHTML = `
                <td><strong>${item.Codigo || 'N/A'}</strong></td>
                <td style="font-weight: 500; color: #1e293b;">${item.Procedimiento || 'N/A'}</td>
                <td style="color: #0f172a; font-weight: 700;">${precioFormatted}</td>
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
        btnPrev.className = 'procedimiento-btn-page';
        btnPrev.innerHTML = '<i class="fa-solid fa-angle-left"></i> Anterior';
        btnPrev.onclick = () => { 
            if(page > 1) { 
                currentPage--; 
                buscarProcedimientos(); 
            } 
        };
        paginationControls.appendChild(btnPrev);
        
        // Números de página
        for(let i = 1; i <= totalPages; i++) {
            const btnNum = document.createElement('button');
            btnNum.className = 'procedimiento-btn-page' + (i === page ? ' active' : '');
            btnNum.innerText = i;
            btnNum.onclick = () => { 
                currentPage = i; 
                buscarProcedimientos(); 
            };
            paginationControls.appendChild(btnNum);
        }
        
        const btnNext = document.createElement('button');
        btnNext.className = 'procedimiento-btn-page';
        btnNext.innerHTML = 'Siguiente <i class="fa-solid fa-angle-right"></i>';
        btnNext.onclick = () => { 
            if(page < totalPages) { 
                currentPage++; 
                buscarProcedimientos(); 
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
        tbody.innerHTML = '<tr><td colspan="3" style="text-align:center; color:red; padding: 20px;"><i class="fa-solid fa-circle-exclamation fa-2x"></i><br>Ocurrió un error al cargar el tarifario.</td></tr>';
        paginacionContainer.style.display = 'none';
    }

    // Funciones del Modal Global (reutilizado de farmacia/convocatorias)
    window.showModal = function(message) {
        const modal = document.getElementById('validationModal');
        const modalMessage = document.getElementById('modal-message');
        if (modalMessage) {
            modalMessage.innerText = message;
        }
        if (modal) {
            modal.classList.remove('tw-hidden');
        }
    };

    window.closeModal = function() {
        const modal = document.getElementById('validationModal');
        if (modal) {
            modal.classList.add('tw-hidden');
        }
    };
});
