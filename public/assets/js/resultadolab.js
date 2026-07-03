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

    // Manejo de focus y blur para inputs no requiere lógica compleja si usamos CSS,
    // pero si queremos asegurarnos que remueva el error temporalmente:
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

            fetch('/Nueva_Pagina_HCaleta_2026/public/api/resultadolab/buscar', {
                method: 'POST',
                body: formData
            })
                .then(response => response.json())
                .then(data => {
                    document.getElementById('loading_container').style.display = 'none';
                    if (data.success) {
                        window.resultadosData = data.examenes;
                        if (!data.paciente) {
                            document.getElementById('info_alert').style.display = 'block';
                            showModal('No se encontraron registros con los datos ingresados.');
                        } else {
                            document.getElementById('resultados_container').style.display = 'block';
                            renderPatientCard(data.paciente);
                            renderExamsTable(window.resultadosData, 'Todos');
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

    // Lógica de Renderizado de Tarjeta del Paciente
    window.resultadosData = [];

    function renderPatientCard(paciente) {
        document.getElementById('res_patient_name').innerText = paciente.Paciente || '--';
        document.getElementById('res_patient_dni').innerText = paciente.DNI || '--';
        document.getElementById('res_patient_dob').innerText = paciente.FechaNacimiento || '--';
        document.getElementById('res_patient_hc').innerText = paciente.HistoriaClinica || '--';
        document.getElementById('res_patient_last_att').innerText = paciente.UltimaAtencion || '--';
        document.getElementById('res_patient_type_att').innerText = paciente.TipoAtencion || '--';
    }

    // Paginación
    let currentPage = 1;
    const rowsPerPage = 5;
    let currentFilteredData = [];

    // Filtros de pestañas
    const tabsContainer = document.getElementById('res_tabs_container');
    if (tabsContainer) {
        tabsContainer.addEventListener('click', (e) => {
            const btn = e.target.closest('.res-tab');
            if (!btn) return;
            tabsContainer.querySelectorAll('.res-tab').forEach(t => t.classList.remove('active'));
            btn.classList.add('active');
            const filter = btn.getAttribute('data-filter');
            currentPage = 1; // Reiniciar página al cambiar filtro
            renderExamsTable(window.resultadosData, filter);
        });
    }

    function renderExamsTable(examenes, filter) {
        const tbody = document.getElementById('res_table_body');
        if (!tbody) return;
        tbody.innerHTML = '';

        let filtered = examenes;
        if (filter !== 'Todos') {
            filtered = examenes.filter(ex => ex.Servicio === filter);
        }

        // Actualizar contadores
        const countTodos = examenes.length;
        const countExt = examenes.filter(e => e.Servicio === 'Consultorios Externos').length;
        const countEmerg = examenes.filter(e => e.Servicio === 'Consultorios de Emergencia').length;
        const countHosp = examenes.filter(e => e.Servicio === 'Hospitalización').length;
        
        const badges = document.querySelectorAll('.count-badge');
        if(badges.length >= 4) {
            badges[0].innerText = `(${countTodos})`;
            badges[1].innerText = `(${countExt})`;
            badges[2].innerText = `(${countEmerg})`;
            badges[3].innerText = `(${countHosp})`;
        }

        if (filtered.length === 0) {
            tbody.innerHTML = `<tr><td colspan="5" style="text-align:center; padding:20px;">No se encontraron resultados para esta sección.</td></tr>`;
            document.getElementById('paginacion_container').style.display = 'none';
            return;
        }

        currentFilteredData = filtered;
        const totalRows = currentFilteredData.length;
        const totalPages = Math.ceil(totalRows / rowsPerPage);
        
        const startIndex = (currentPage - 1) * rowsPerPage;
        const endIndex = Math.min(startIndex + rowsPerPage, totalRows);
        
        const paginatedData = currentFilteredData.slice(startIndex, endIndex);

        paginatedData.forEach(ex => {
            const tr = document.createElement('tr');
            
            let dotClass = 'dot-externo';
            if (ex.Servicio === 'Consultorios de Emergencia') dotClass = 'dot-emergencia';
            else if (ex.Servicio === 'Hospitalización') dotClass = 'dot-hospitalizacion';

            let badgeHtml = '';
            let btnClass = '';
            let btnDisabled = '';
            let iconEye = 'fa-eye';
            
            if (ex.Estado === 'Disponible') {
                badgeHtml = `<span class="badge badge-success"><i class="fa-regular fa-circle-check"></i> Disponible</span>
                             <span class="estado-fecha">${ex.FechaResultado}</span>`;
                btnClass = 'btn-action btn-view';
                btnDisabled = '';
                iconEye = 'fa-solid fa-download'; // Match convocatorias download icon
            } else {
                badgeHtml = `<span class="badge badge-warning"><i class="fa-regular fa-clock"></i> En proceso</span>
                             <span class="estado-fecha">Pendiente de resultado</span>`;
                btnClass = 'btn-action btn-view disabled';
                btnDisabled = 'disabled';
                iconEye = 'fa-solid fa-download'; // Match convocatorias download icon (disabled state)
            }

            tr.innerHTML = `
                <td>
                    <div class="res-td-fecha">
                        <div>
                            <strong>${ex.FechaAtencion || '-'}</strong>
                            <span>${ex.HoraAtencion || '-'}</span>
                        </div>
                    </div>
                </td>
                <td>
                    <div class="res-td-servicio">
                        <span class="dot ${dotClass}"></span> ${ex.Servicio || '-'}
                    </div>
                </td>
                <td>
                    <div class="res-td-examen">
                        <strong>${ex.Examen || '-'}</strong>
                        <span>Orden: ${ex.IdOrden || '-'}</span>
                    </div>
                </td>
                <td>
                    <div class="res-td-estado">
                        ${badgeHtml}
                    </div>
                </td>
                <td>
                    <div class="res-td-acciones">
                        <a href="javascript:void(0);" class="${btnClass}" ${btnDisabled ? 'style="pointer-events:none;"' : ''} onclick="openPdfModal('${ex.IdOrden}', '${ex.idProductoCPT}', '${ex.Examen}', '${ex.FechaAtencion}', '${ex.HoraAtencion}', '${ex.Servicio}')"><i class="${iconEye}"></i> Descargar</a>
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

            const paginationButtonsContainer = document.querySelector('.res-pagination-buttons');
            if (paginationButtonsContainer) {
                paginationButtonsContainer.innerHTML = '';
                
                const btnPrev = document.createElement('button');
                btnPrev.type = 'button';
                btnPrev.className = 'res-btn-page';
                btnPrev.innerHTML = '<i class="fa-solid fa-angle-left"></i> Anterior';
                btnPrev.onclick = () => {
                    if (currentPage > 1) {
                        currentPage--;
                        const activeFilter = document.querySelector('.res-tab.active').getAttribute('data-filter');
                        renderExamsTable(window.resultadosData, activeFilter);
                    }
                };
                paginationButtonsContainer.appendChild(btnPrev);

                for (let i = 1; i <= totalPages; i++) {
                    const btnNum = document.createElement('button');
                    btnNum.type = 'button';
                    btnNum.className = 'res-btn-page' + (i === currentPage ? ' active' : '');
                    btnNum.innerText = i;
                    btnNum.onclick = () => {
                        currentPage = i;
                        const activeFilter = document.querySelector('.res-tab.active').getAttribute('data-filter');
                        renderExamsTable(window.resultadosData, activeFilter);
                    };
                    paginationButtonsContainer.appendChild(btnNum);
                }

                const btnNext = document.createElement('button');
                btnNext.type = 'button';
                btnNext.className = 'res-btn-page';
                btnNext.innerHTML = 'Siguiente <i class="fa-solid fa-angle-right"></i>';
                btnNext.onclick = () => {
                    if (currentPage < totalPages) {
                        currentPage++;
                        const activeFilter = document.querySelector('.res-tab.active').getAttribute('data-filter');
                        renderExamsTable(window.resultadosData, activeFilter);
                    }
                };
                paginationButtonsContainer.appendChild(btnNext);
            }
        } else {
            if (paginacionContainer) paginacionContainer.style.display = 'none';
        }
    }

    // Exponer función de imprimir al scope global para los botones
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

// Funciones globales para el visor PDF
window.openPdfModal = function(idOrden, idProductoCpt, examenName, fechaAtencion, horaAtencion, servicio) {
    const modal = document.getElementById('pdfModal');
    if (!modal) return;
    modal.classList.remove('tw-hidden');
    
    // Mostrar loading
    const loading = document.getElementById('pdf_loading');
    const iframe = document.getElementById('pdf_iframe');
    if (loading) loading.classList.remove('tw-hidden');
    
    // Traer paciente de la UI
    const paciente = document.getElementById('res_patient_name').innerText;
    const dni = document.getElementById('res_patient_dni').innerText;
    const fechaNac = document.getElementById('res_patient_dob').innerText;
    const hc = document.getElementById('res_patient_hc').innerText;
    const atencion = `${fechaAtencion} ${horaAtencion}`;
    
    // Construir URL del PDF
    const url = new URL(window.location.origin + '/Nueva_Pagina_HCaleta_2026/public/api/resultadolab/pdf');
    url.searchParams.append('idOrden', idOrden);
    url.searchParams.append('idProductoCpt', idProductoCpt);
    url.searchParams.append('paciente', paciente);
    url.searchParams.append('dni', dni);
    url.searchParams.append('fechaNac', fechaNac);
    url.searchParams.append('hc', hc);
    url.searchParams.append('fechaAtencion', atencion);
    url.searchParams.append('tipoAtencion', servicio);
    url.searchParams.append('examenNombre', examenName);

    iframe.onload = function() {
        if (loading) loading.classList.add('tw-hidden');
    };
    
    iframe.src = url.toString();
};

document.addEventListener('DOMContentLoaded', function() {
    const btnClosePdf = document.getElementById('btn_close_pdf');
    const btnClosePdfFooter = document.getElementById('btn_close_pdf_footer');
    const pdfModal = document.getElementById('pdfModal');
    
    function closePdfModal() {
        if (pdfModal) pdfModal.classList.add('tw-hidden');
    }

    if (btnClosePdf) btnClosePdf.addEventListener('click', closePdfModal);
    if (btnClosePdfFooter) btnClosePdfFooter.addEventListener('click', closePdfModal);
});
