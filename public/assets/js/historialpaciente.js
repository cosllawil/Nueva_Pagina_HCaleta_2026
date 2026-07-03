document.addEventListener('DOMContentLoaded', function () {
    // Lógica del Modal
    function showModal(message) {
        document.getElementById('modal-message').innerText = message;
        document.getElementById('validationModal').style.display = 'block';
    }

    function closeModal() {
        document.getElementById('validationModal').style.display = 'none';
    }

    // Attach closeModal to overlay and button
    const modalOverlay = document.querySelector('.resultadolab-modal-overlay');
    const modalCloseBtn = document.querySelector('.resultadolab-btn-modal');
    if (modalOverlay) modalOverlay.addEventListener('click', closeModal);
    if (modalCloseBtn) modalCloseBtn.addEventListener('click', closeModal);

    // Funciones auxiliares para errores inline
    function clearErrors() {
        const fields = ['input_param1', 'input_materno', 'input_fecha_nac'];
        fields.forEach(id => {
            const input = document.getElementById(id);
            const error = document.getElementById('error_' + id.replace('input_', ''));
            if (input) {
                input.classList.remove('has-error');
                input.removeAttribute('data-error');
            }
            if (error) error.style.display = 'none';
        });
    }

    function showErrorField(inputId, message) {
        const input = document.getElementById(inputId);
        const error = document.getElementById('error_' + inputId.replace('input_', ''));
        if (input) {
            input.classList.add('has-error');
            input.setAttribute('data-error', 'true');
        }
        if (error) {
            error.innerText = message;
            error.style.display = 'block';
        }
    }

    // Manejo de focus y blur para inputs
    const inputsForm = document.querySelectorAll('.resultadolab-form-input');
    inputsForm.forEach(input => {
        input.addEventListener('input', function () {
            this.classList.remove('has-error');
            this.removeAttribute('data-error');
            const errorId = 'error_' + this.id.replace('input_', '');
            const errorEl = document.getElementById(errorId);
            if (errorEl) {
                errorEl.style.display = 'none';
            }
        });

        input.addEventListener('blur', function () {
            if (this.getAttribute('data-error') !== 'true') {
                this.classList.remove('has-error');
            }
        });
    });

    // Navegación con Enter
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Enter') {
            const activeId = document.activeElement.id;
            const searchTypeEl = document.querySelector('input[name="search_type"]:checked');
            if (!searchTypeEl) return;
            const searchType = searchTypeEl.value;

            if (activeId === 'input_param1') {
                e.preventDefault();
                if (searchType === 'dni') {
                    document.getElementById('input_fecha_nac').focus();
                } else {
                    document.getElementById('input_materno').focus();
                }
            } else if (activeId === 'input_materno') {
                e.preventDefault();
                document.getElementById('input_fecha_nac').focus();
            } else if (activeId === 'input_fecha_nac') {
                e.preventDefault();
                const btnSubmit = document.querySelector('button[type="submit"]');
                if (btnSubmit) btnSubmit.click();
            }
        }
    });

    // Validación al hacer Submit
    const form = document.getElementById('formBusquedaHC');
    if (form) {
        form.addEventListener('submit', function (e) {
            e.preventDefault(); // Detenemos el envío
            clearErrors();

            const searchTypeEl = document.querySelector('input[name="search_type"]:checked');
            if (!searchTypeEl) return;

            const searchType = searchTypeEl.value;
            const param1 = document.getElementById('input_param1').value.trim();
            const materno = document.getElementById('input_materno').value.trim();
            const fechaNac = document.getElementById('input_fecha_nac').value;

            // Validaciones separadas por cada input
            if (searchType === 'dni') {
                if (param1 === '') {
                    showErrorField('input_param1', 'Este campo es obligatorio');
                    showModal('El campo Número de DNI es obligatorio.');
                    return;
                }
                if (param1.length < 8) {
                    showErrorField('input_param1', 'Debe tener exactamente 8 dígitos');
                    showModal('El Número de DNI debe tener exactamente 8 dígitos.');
                    return;
                }
                if (fechaNac === '') {
                    showErrorField('input_fecha_nac', 'Este campo es obligatorio');
                    showModal('El campo Fecha de Nacimiento es obligatorio.');
                    return;
                }
            } else {
                if (param1 === '') {
                    showErrorField('input_param1', 'Este campo es obligatorio');
                    showModal('El campo Apellido Paterno es obligatorio.');
                    return;
                }
                if (materno === '') {
                    showErrorField('input_materno', 'Este campo es obligatorio');
                    showModal('El campo Apellido Materno es obligatorio.');
                    return;
                }
                if (fechaNac === '') {
                    showErrorField('input_fecha_nac', 'Este campo es obligatorio');
                    showModal('El campo Fecha de Nacimiento es obligatorio.');
                    return;
                }
            }

            // Si todo está correcto, iniciar Fetch a la API
            const btnSubmit = document.querySelector('button[type="submit"]');
            btnSubmit.disabled = true;

            document.getElementById('resultados_container').style.display = 'none';
            document.getElementById('info_alert').style.display = 'none';
            document.getElementById('loading_container').style.display = 'block';

            const formData = new FormData();
            formData.append('search_type', searchType);
            formData.append('dni', param1);
            formData.append('paterno', searchType === 'apellidos' ? param1 : '');
            formData.append('materno', materno);
            formData.append('fecha_nac', fechaNac);

            fetch('/Nueva_Pagina_HCaleta_2026/public/api/historialpaciente/buscar', {
                method: 'POST',
                body: formData
            })
                .then(response => response.json())
                .then(data => {
                    document.getElementById('loading_container').style.display = 'none';
                    if (data.success) {
                        if (!data.paciente) {
                            document.getElementById('info_alert').style.display = 'block';
                            showModal('No se encontraron registros con los datos ingresados.');
                        } else {
                            document.getElementById('resultados_container').style.display = 'block';
                            renderPatientCard(data.paciente);
                            if (data.resultados) {
                                currentResultados = data.resultados;
                                currentFilter = 'Todos';
                                // Reset tab styles
                                document.querySelectorAll('.filter-tab').forEach(t => {
                                    t.classList.remove('active');
                                });
                                const tabTodos = document.querySelector('.filter-tab[data-filter="Todos"]');
                                if(tabTodos) {
                                    tabTodos.classList.add('active');
                                }
                                renderPatientTable(data.resultados, 'Todos');
                            }
                        }
                    } else {
                        document.getElementById('info_alert').style.display = 'block';
                        showModal(data.message || 'Error al buscar en la base de datos.');
                    }
                })
                .catch(error => {
                    document.getElementById('loading_container').style.display = 'none';
                    document.getElementById('info_alert').style.display = 'block';
                    console.error('Error:', error);
                    showModal('Ocurrió un error de conexión con el servidor.');
                })
                .finally(() => {
                    btnSubmit.disabled = false;
                });
        });
    }

    let currentResultados = [];
    let currentFilter = 'Todos';
    let currentPage = 1;
    const rowsPerPage = 5;
    let currentFilteredData = [];

    // Lógica de Renderizado de Tarjeta del Paciente
    function renderPatientCard(paciente) {
        document.getElementById('res_patient_name').innerText = paciente.Paciente || '--';
        document.getElementById('res_patient_dni').innerText = paciente.DNI || '--';
        document.getElementById('res_patient_hc').innerText = paciente.HistoriaClinica || '--';
        document.getElementById('res_patient_dob').innerText = paciente.FechaNacimiento || '--';
        document.getElementById('res_patient_insurance').innerText = paciente.Aseguramiento || '--';
        document.getElementById('res_patient_total_att').innerText = paciente.TotalAtenciones || '0';
        document.getElementById('res_patient_last_att').innerText = paciente.UltimaAtencion || '--';
    }

    function renderPatientTable(resultados, filter = 'Todos') {
        const tbody = document.getElementById('res_table_body');
        if (!tbody) return;
        tbody.innerHTML = '';
        
        // Count totals
        let countTodos = 0;
        let countExternos = 0;
        let countEmergencia = 0;
        let countHospitalizacion = 0;

        if (resultados) {
            countTodos = resultados.length;
            resultados.forEach(row => {
                const tipo = row.TipoAtencion || 'Consultorios Externos';
                if (tipo.includes('Emergencia')) countEmergencia++;
                else if (tipo.includes('Hospitalización') || tipo.includes('Hospitalizacion')) countHospitalizacion++;
                else countExternos++;
            });
        }

        // Update counts in DOM
        const elTodos = document.getElementById('count_todos');
        const elExternos = document.getElementById('count_externos');
        const elEmergencia = document.getElementById('count_emergencia');
        const elHospitalizacion = document.getElementById('count_hospitalizacion');
        
        if (elTodos) elTodos.innerText = countTodos;
        if (elExternos) elExternos.innerText = countExternos;
        if (elEmergencia) elEmergencia.innerText = countEmergencia;
        if (elHospitalizacion) elHospitalizacion.innerText = countHospitalizacion;

        // Show tabs container if we have results
        const tabsContainer = document.getElementById('filter_tabs_container');
        if (tabsContainer) {
            tabsContainer.style.display = countTodos > 0 ? 'flex' : 'none';
        }

        // Filter results
        let filteredResultados = [];
        if (resultados) {
            if (filter === 'Todos') {
                filteredResultados = resultados;
            } else {
                filteredResultados = resultados.filter(row => {
                    const tipo = row.TipoAtencion || 'Consultorios Externos';
                    if (filter === 'Consultorios de Emergencia') return tipo.includes('Emergencia');
                    if (filter === 'Hospitalización') return tipo.includes('Hospitalización') || tipo.includes('Hospitalizacion');
                    if (filter === 'Consultorios Externos') return !tipo.includes('Emergencia') && !tipo.includes('Hospitalización') && !tipo.includes('Hospitalizacion');
                    return false;
                });
            }
        }

        if (!filteredResultados || filteredResultados.length === 0) {
            tbody.innerHTML = '<tr><td colspan="5" style="text-align:center; padding: 20px;">No hay atenciones registradas para este filtro</td></tr>';
            document.getElementById('paginacion_container').style.display = 'none';
            return;
        }

        currentFilteredData = filteredResultados;
        const totalRows = currentFilteredData.length;
        const totalPages = Math.ceil(totalRows / rowsPerPage);
        
        const startIndex = (currentPage - 1) * rowsPerPage;
        const endIndex = Math.min(startIndex + rowsPerPage, totalRows);
        
        const paginatedData = currentFilteredData.slice(startIndex, endIndex);

        paginatedData.forEach(row => {
            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td class="col-nowrap">${row.Fecha || '--'}</td>
                <td>${row.IdCuentaAtencion || '--'}</td>
                <td>${row.Servicio || '--'}</td>
                <td>${row.Aseguramiento || '--'}</td>
                <td>
                    <div class="res-td-acciones">
                        <a href="javascript:void(0);" onclick="window.openPdfModal('${row.IdCuentaAtencion}')" class="btn-action btn-view">
                            <i class="fa-solid fa-download"></i> Descargar
                        </a>
                    </div>
                </td>
            `;
            tbody.appendChild(tr);
        });

        // Actualizar UI de paginación
        const paginacionContainer = document.getElementById('paginacion_container');
        const paginacionInfo = document.getElementById('paginacion_info');
        
        if (totalRows > rowsPerPage) {
            if (paginacionContainer) paginacionContainer.style.display = 'flex';
            if (paginacionInfo) paginacionInfo.innerText = `Mostrando ${startIndex + 1} a ${endIndex} de ${totalRows}`;

            const paginationButtonsContainer = document.querySelector('.resultadolab-pagination-buttons');
            if (paginationButtonsContainer) {
                paginationButtonsContainer.innerHTML = '';
                
                const btnPrev = document.createElement('button');
                btnPrev.type = 'button';
                btnPrev.className = 'resultadolab-btn-page';
                btnPrev.innerHTML = '<i class="fa-solid fa-angle-left"></i> Anterior';
                btnPrev.onclick = () => {
                    if (currentPage > 1) {
                        currentPage--;
                        renderPatientTable(currentResultados, currentFilter);
                    }
                };
                paginationButtonsContainer.appendChild(btnPrev);

                for (let i = 1; i <= totalPages; i++) {
                    const btnNum = document.createElement('button');
                    btnNum.type = 'button';
                    btnNum.className = 'resultadolab-btn-page' + (i === currentPage ? ' active' : '');
                    btnNum.innerText = i;
                    btnNum.onclick = () => {
                        currentPage = i;
                        renderPatientTable(currentResultados, currentFilter);
                    };
                    paginationButtonsContainer.appendChild(btnNum);
                }

                const btnNext = document.createElement('button');
                btnNext.type = 'button';
                btnNext.className = 'resultadolab-btn-page';
                btnNext.innerHTML = 'Siguiente <i class="fa-solid fa-angle-right"></i>';
                btnNext.onclick = () => {
                    if (currentPage < totalPages) {
                        currentPage++;
                        renderPatientTable(currentResultados, currentFilter);
                    }
                };
                paginationButtonsContainer.appendChild(btnNext);
            }
        } else {
            if (paginacionContainer) paginacionContainer.style.display = 'none';
        }
    }

    // Event listener for filter tabs
    document.querySelectorAll('.filter-tab').forEach(tab => {
        tab.addEventListener('click', function() {
            // Update active state
            document.querySelectorAll('.filter-tab').forEach(t => {
                t.classList.remove('active');
            });
            this.classList.add('active');
            
            currentFilter = this.getAttribute('data-filter');
            currentPage = 1; // Reset to page 1 on filter change
            renderPatientTable(currentResultados, currentFilter);
        });
    });

    // Interacción del bosquejo: Cambiar entre DNI y Apellidos
    document.querySelectorAll('input[name="search_type"]').forEach(radio => {
        radio.addEventListener('change', function () {
            clearErrors();

            // Limpiar campos e interfaz
            document.getElementById('input_param1').value = '';
            document.getElementById('input_materno').value = '';
            document.getElementById('input_fecha_nac').value = '';
            document.getElementById('resultados_container').style.display = 'none';
            document.getElementById('info_alert').style.display = 'block';

            const lbl = document.getElementById('lbl_param1');
            const input = document.getElementById('input_param1');
            const colMaterno = document.getElementById('col_materno');
            const row = document.getElementById('busqueda_row');

            if (this.value === 'dni') {
                lbl.innerText = 'NÚMERO DE DNI';
                input.name = 'dni';
                colMaterno.style.display = 'none';
                if (window.innerWidth > 768) row.style.gridTemplateColumns = '1.5fr 1fr auto';
            } else {
                lbl.innerText = 'APELLIDO PATERNO';
                input.name = 'paterno';
                colMaterno.style.display = 'block'; // Muestra el apellido materno
                if (window.innerWidth > 768) row.style.gridTemplateColumns = '1fr 1fr 1fr auto';
            }
        });
    });

    // Responsividad para el Grid en móviles
    const rowElement = document.getElementById('busqueda_row');
    if (rowElement && window.innerWidth <= 768) {
        rowElement.style.gridTemplateColumns = '1fr';
    }
    window.addEventListener('resize', function () {
        const row = document.getElementById('busqueda_row');
        if (!row) return;
        const checkedRadio = document.querySelector('input[name="search_type"]:checked');
        if (!checkedRadio) return;

        const isDni = checkedRadio.value === 'dni';

        if (window.innerWidth <= 768) {
            row.style.gridTemplateColumns = '1fr';
        } else {
            row.style.gridTemplateColumns = isDni ? '1.5fr 1fr auto' : '1fr 1fr 1fr auto';
        }
    });

    // Validaciones de solo números para DNI y solo letras para Apellidos
    const inputParam1 = document.getElementById('input_param1');
    const inputMaterno = document.getElementById('input_materno');

    if (inputParam1) {
        inputParam1.addEventListener('input', function () {
            const isDni = document.querySelector('input[name="search_type"]:checked').value === 'dni';
            if (isDni) {
                // Solo números, máximo 8 dígitos para DNI peruano
                this.value = this.value.replace(/[^0-9]/g, '').slice(0, 8);
            } else {
                // Solo letras, tildes y espacios
                this.value = this.value.replace(/[^a-zA-Z\sñÑáéíóúÁÉÍÓÚ]/g, '');
            }
        });
    }

    if (inputMaterno) {
        inputMaterno.addEventListener('input', function () {
            // Solo letras, tildes y espacios
            this.value = this.value.replace(/[^a-zA-Z\sñÑáéíóúÁÉÍÓÚ]/g, '');
        });
    }
});

window.openPdfModal = function(idCuentaAtencion) {
    const dni = document.getElementById('res_patient_dni').innerText;
    const fechaNacRaw = document.getElementById('res_patient_dob').innerText;
    // La fecha en el DOM está como DD/MM/YYYY pero el endpoint SQL necesita YYYY-MM-DD
    // O podemos simplemente enviarla tal cual y el controlador la maneja, pero aseguramos:
    // Actually, SQL CONVERT(DATE, 'DD/MM/YYYY', 103) works natively with YYYY-MM-DD.
    // Let's use the raw input from the form which is guaranteed to be YYYY-MM-DD if available, or just convert it:
    let fechaNac = document.getElementById('input_fecha_nac').value;
    if (!fechaNac && fechaNacRaw) {
        const parts = fechaNacRaw.split('/');
        if (parts.length === 3) fechaNac = `${parts[2]}-${parts[1]}-${parts[0]}`;
    }

    const url = `/Nueva_Pagina_HCaleta_2026/public/api/historialpaciente/pdf?idCuentaAtencion=${idCuentaAtencion}&dni=${dni}&fechaNac=${fechaNac}`;
    const iframe = document.getElementById('pdf_iframe');
    const loading = document.getElementById('pdf_loading');
    
    if (loading) loading.classList.remove('tw-hidden');
    
    if (iframe) {
        iframe.onload = function() {
            if (loading) loading.classList.add('tw-hidden');
        };
        iframe.src = url;
    }

    const modal = document.getElementById('pdfModal');
    if (modal) {
        modal.classList.remove('tw-hidden');
    }
};

window.closePdfModal = function() {
    const modal = document.getElementById('pdfModal');
    if (modal) {
        modal.classList.add('tw-hidden');
    }
    const iframe = document.getElementById('pdf_iframe');
    if (iframe) iframe.src = '';
};

document.addEventListener('DOMContentLoaded', function() {
    const btnClosePdf = document.getElementById('btn_close_pdf');
    const btnClosePdfFooter = document.getElementById('btn_close_pdf_footer');
    
    if (btnClosePdf) {
        btnClosePdf.addEventListener('click', window.closePdfModal);
    }
    if (btnClosePdfFooter) {
        btnClosePdfFooter.addEventListener('click', window.closePdfModal);
    }
});
