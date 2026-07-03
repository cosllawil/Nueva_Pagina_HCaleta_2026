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
    const modalOverlay = document.querySelector('.hclinica-modal-overlay');
    const modalCloseBtn = document.querySelector('.hclinica-btn-modal');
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
    const inputsForm = document.querySelectorAll('.hclinica-form-input');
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

            fetch('/Nueva_Pagina_HCaleta_2026/public/api/hclinica/buscar', {
                method: 'POST',
                body: formData
            })
                .then(response => response.json())
                .then(data => {
                    document.getElementById('loading_container').style.display = 'none';
                    if (data.success) {
                        window.resultadosData = data.data;
                        window.currentPage = 1;
                        if (window.resultadosData.length === 0) {
                            document.getElementById('info_alert').style.display = 'block';
                            showModal('No se encontraron registros con los datos ingresados.');
                        } else {
                            document.getElementById('resultados_container').style.display = 'block';
                            renderTable();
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

    // Lógica de Renderizado de Tabla y Paginación
    window.resultadosData = [];
    window.currentPage = 1;
    const itemsPerPage = 5;

    function renderTable() {
        const tbody = document.getElementById('tabla_body');
        if (!tbody) return;
        tbody.innerHTML = '';

        const totalItems = window.resultadosData.length;
        const totalPages = Math.ceil(totalItems / itemsPerPage);

        const startIndex = (window.currentPage - 1) * itemsPerPage;
        const endIndex = Math.min(startIndex + itemsPerPage, totalItems);

        const pageData = window.resultadosData.slice(startIndex, endIndex);

        pageData.forEach((row, index) => {
            const tr = document.createElement('tr');
            tr.style.borderBottom = '1px solid #f1f5f9';
            if (index % 2 !== 0) tr.style.backgroundColor = '#f8fafc';
            else tr.style.backgroundColor = 'white';

            // Convertir tipo de sexo
            let sexoTexto = row.sexo;
            if (row.sexo == '1' || row.sexo === 'M' || row.sexo === 'MASCULINO') sexoTexto = 'MASCULINO';
            else if (row.sexo == '2' || row.sexo === 'F' || row.sexo === 'FEMENINO') sexoTexto = 'FEMENINO';

            tr.innerHTML = `
                <td style="font-weight: 600;">${row.Numero || '-'}</td>
                <td class="col-nowrap">${row.Datos || '-'}</td>
                <td class="col-nowrap">${row.nacimiento || '-'}</td>
                <td>${sexoTexto || '-'}</td>
                <td class="col-nowrap">${row.hc || '-'}</td>
            `;
            tbody.appendChild(tr);
        });

        // Paginación UI
        const pagContainer = document.getElementById('paginacion_container');
        if (totalItems > itemsPerPage) {
            pagContainer.style.display = 'flex';
            document.getElementById('paginacion_info').innerText = `Mostrando ${startIndex + 1} a ${endIndex} de ${totalItems} resultados`;

            const paginationButtonsContainer = document.querySelector('.hclinica-pagination-buttons');
            if (paginationButtonsContainer) {
                paginationButtonsContainer.innerHTML = '';
                
                const btnPrev = document.createElement('button');
                btnPrev.type = 'button';
                btnPrev.className = 'hclinica-btn-page';
                btnPrev.innerHTML = '<i class="fa-solid fa-angle-left"></i> Anterior';
                btnPrev.onclick = () => {
                    if (window.currentPage > 1) {
                        window.currentPage--;
                        renderTable();
                    }
                };
                paginationButtonsContainer.appendChild(btnPrev);

                for (let i = 1; i <= totalPages; i++) {
                    const btnNum = document.createElement('button');
                    btnNum.type = 'button';
                    btnNum.className = 'hclinica-btn-page' + (i === window.currentPage ? ' active' : '');
                    btnNum.innerText = i;
                    btnNum.onclick = () => {
                        window.currentPage = i;
                        renderTable();
                    };
                    paginationButtonsContainer.appendChild(btnNum);
                }

                const btnNext = document.createElement('button');
                btnNext.type = 'button';
                btnNext.className = 'hclinica-btn-page';
                btnNext.innerHTML = 'Siguiente <i class="fa-solid fa-angle-right"></i>';
                btnNext.onclick = () => {
                    if (window.currentPage < totalPages) {
                        window.currentPage++;
                        renderTable();
                    }
                };
                paginationButtonsContainer.appendChild(btnNext);
            }
        } else {
            pagContainer.style.display = 'none';
        }
    }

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
