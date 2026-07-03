// Lógica base para la consulta de citas
document.addEventListener('DOMContentLoaded', function () {
    console.log('El módulo de Consulta de Citas está listo para ser programado.');

    // --- LÓGICA DE UI COPIADA DE HCLINICA ---

    // Elementos del Modal
    const validationModal = document.getElementById('validationModal');
    const modalMessage = document.getElementById('modal-message');
    const btnCloseModal = document.querySelector('.consultacita-btn-modal');
    const modalOverlay = document.querySelector('.consultacita-modal-overlay');

    function showModal(message) {
        modalMessage.innerText = message;
        validationModal.style.display = 'block';
    }

    function closeModal() {
        validationModal.style.display = 'none';
    }

    if (btnCloseModal) btnCloseModal.addEventListener('click', closeModal);
    if (modalOverlay) modalOverlay.addEventListener('click', closeModal);

    // Cambio de tipo de búsqueda
    const radios = document.querySelectorAll('.consultacita-radio-input');
    const lblParam1 = document.getElementById('lbl_param1');
    const inputParam1 = document.getElementById('input_param1');
    const colMaterno = document.getElementById('col_materno');

    radios.forEach(radio => {
        radio.addEventListener('change', function () {
            // Limpiar errores previos
            document.querySelectorAll('.consultacita-form-error').forEach(e => e.style.display = 'none');
            document.querySelectorAll('.consultacita-form-input').forEach(i => i.classList.remove('has-error'));
            document.getElementById('input_materno').value = '';
            inputParam1.value = '';

            if (this.value === 'dni') {
                lblParam1.innerText = 'Número de DNI';
                inputParam1.placeholder = '';
                inputParam1.setAttribute('maxlength', '8');
                colMaterno.style.display = 'none';
            } else if (this.value === 'apellidos') {
                lblParam1.innerText = 'Apellido Paterno';
                inputParam1.placeholder = '';
                inputParam1.removeAttribute('maxlength');
                colMaterno.style.display = 'block';
            }
        });
    });

    // Filtros de entrada (solo números o solo letras)
    if (inputParam1) {
        // Inicializar maxlength para DNI (default)
        inputParam1.setAttribute('maxlength', '8');

        inputParam1.addEventListener('input', function () {
            const searchType = document.querySelector('input[name="search_type"]:checked').value;
            if (searchType === 'dni') {
                // Solo números
                this.value = this.value.replace(/[^0-9]/g, '');
            } else {
                // Solo letras y espacios
                this.value = this.value.replace(/[^a-zA-ZáéíóúÁÉÍÓÚñÑ\s]/g, '');
            }
        });
    }

    const inputMaterno = document.getElementById('input_materno');
    if (inputMaterno) {
        inputMaterno.addEventListener('input', function () {
            // Solo letras y espacios
            this.value = this.value.replace(/[^a-zA-ZáéíóúÁÉÍÓÚñÑ\s]/g, '');
        });
    }

    // Limpiar errores automáticamente al escribir
    const inputsForm = document.querySelectorAll('.consultacita-form-input');
    inputsForm.forEach(input => {
        input.addEventListener('input', function () {
            this.classList.remove('has-error');
            const errorId = 'error_' + this.id.replace('input_', '');
            const errorEl = document.getElementById(errorId);
            if (errorEl) {
                errorEl.style.display = 'none';
            }
        });
    });

    // Navegación con Enter
    document.addEventListener('keydown', function(e) {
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

    // Formulario (Conectado al API)
    const form = document.getElementById('formBusquedaCita');
    const loadingContainer = document.getElementById('loading_container');
    const resultadosContainer = document.getElementById('resultados_container');
    const tablaBody = document.getElementById('tabla_body');
    const infoAlert = document.getElementById('info_alert');

    // Variables de paginación
    let currentData = [];
    let currentPage = 1;
    const rowsPerPage = 10;

    function renderTable() {
        const paginacionContainer = document.getElementById('paginacion_container');
        const paginacionInfo = document.getElementById('paginacion_info');
        const btnPrev = document.getElementById('btn_prev');
        const btnNext = document.getElementById('btn_next');

        tablaBody.innerHTML = '';

        const totalRows = currentData.length;
        const totalPages = Math.ceil(totalRows / rowsPerPage);

        const startIndex = (currentPage - 1) * rowsPerPage;
        const endIndex = Math.min(startIndex + rowsPerPage, totalRows);

        for (let i = startIndex; i < endIndex; i++) {
            const item = currentData[i];
            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td class="col-nowrap">${item.cuenta || '-'}</td>
                <td class="col-nowrap">${item.fecha || '-'}</td>
                <td class="col-min-width">${item.medico || '-'}</td>
                <td class="col-nowrap"><span style="background:#e0f2fe; color:#0369a1; padding:4px 8px; border-radius:12px; font-size:12px; font-weight:600;">${item.estado || '-'}</span></td>
                <td class="col-nowrap">
                    <button type="button" class="consultacita-btn-ticket" onclick="imprimirTicket('${item.cuenta || ''}', '${item.numerodoc || ''}')">
                        <i class="fa-solid fa-print"></i> Ticket
                    </button>
                </td>
            `;
            tablaBody.appendChild(tr);
        }

        if (totalRows > rowsPerPage) {
            if (paginacionContainer) paginacionContainer.style.display = 'flex';
            if (paginacionInfo) paginacionInfo.innerText = `Mostrando ${startIndex + 1} a ${endIndex} de ${totalRows}`;

            const paginationButtonsContainer = document.querySelector('.consultacita-pagination-buttons');
            if (paginationButtonsContainer) {
                paginationButtonsContainer.innerHTML = '';
                
                const btnPrev = document.createElement('button');
                btnPrev.type = 'button';
                btnPrev.className = 'consultacita-btn-page';
                btnPrev.innerHTML = '<i class="fa-solid fa-angle-left"></i> Anterior';
                btnPrev.onclick = () => {
                    if (currentPage > 1) {
                        currentPage--;
                        renderTable();
                    }
                };
                paginationButtonsContainer.appendChild(btnPrev);

                for (let i = 1; i <= totalPages; i++) {
                    const btnNum = document.createElement('button');
                    btnNum.type = 'button';
                    btnNum.className = 'consultacita-btn-page' + (i === currentPage ? ' active' : '');
                    btnNum.innerText = i;
                    btnNum.onclick = () => {
                        currentPage = i;
                        renderTable();
                    };
                    paginationButtonsContainer.appendChild(btnNum);
                }

                const btnNext = document.createElement('button');
                btnNext.type = 'button';
                btnNext.className = 'consultacita-btn-page';
                btnNext.innerHTML = 'Siguiente <i class="fa-solid fa-angle-right"></i>';
                btnNext.onclick = () => {
                    if (currentPage < totalPages) {
                        currentPage++;
                        renderTable();
                    }
                };
                paginationButtonsContainer.appendChild(btnNext);
            }
        } else {
            if (paginacionContainer) paginacionContainer.style.display = 'none';
        }
    }

    if (form) {
        form.addEventListener('submit', function (e) {
            e.preventDefault();

            // Validaciones
            let isValid = true;
            const searchType = document.querySelector('.consultacita-radio-input:checked').value;
            const inputDni = document.getElementById('input_param1');
            const inputMaterno = document.getElementById('input_materno');
            const inputFecha = document.getElementById('input_fecha_nac');

            // Limpiar errores previos
            document.getElementById('error_param1').innerText = 'Este campo es obligatorio';
            document.querySelectorAll('.consultacita-form-error').forEach(e => e.style.display = 'none');
            document.querySelectorAll('.consultacita-form-input').forEach(i => i.classList.remove('has-error'));

            // Validaciones uno por uno
            if (!inputDni.value.trim()) {
                inputDni.classList.add('has-error');
                document.getElementById('error_param1').style.display = 'block';
                if (searchType === 'dni') {
                    showModal("El Número de DNI es obligatorio.");
                } else {
                    showModal("El Apellido Paterno es obligatorio.");
                }
                inputDni.focus();
                return;
            }

            if (searchType === 'dni' && inputDni.value.trim().length < 8) {
                inputDni.classList.add('has-error');
                document.getElementById('error_param1').innerText = 'El DNI debe tener 8 dígitos';
                document.getElementById('error_param1').style.display = 'block';
                showModal("El Número de DNI debe tener exactamente 8 dígitos.");
                inputDni.focus();
                return;
            }

            if (searchType === 'apellidos' && !inputMaterno.value.trim()) {
                inputMaterno.classList.add('has-error');
                document.getElementById('error_materno').style.display = 'block';
                showModal("El Apellido Materno es obligatorio.");
                inputMaterno.focus();
                return;
            }

            if (!inputFecha.value.trim()) {
                inputFecha.classList.add('has-error');
                document.getElementById('error_fecha_nac').style.display = 'block';
                showModal("La Fecha de Nacimiento es obligatoria.");
                inputFecha.focus();
                return;
            }

            // Preparar envío
            const formData = new FormData(form);
            formData.append('search_type', searchType);
            if (searchType === 'apellidos') {
                formData.append('paterno', inputDni.value.trim()); // Param1 es paterno en este caso
            }

            // UI changes
            resultadosContainer.style.display = 'none';
            infoAlert.style.display = 'none';
            loadingContainer.style.display = 'block';

            // Llamada al API
            fetch('/Nueva_Pagina_HCaleta_2026/api/consultacita/buscar', {
                method: 'POST',
                body: formData
            })
                .then(response => response.json())
                .then(data => {
                    loadingContainer.style.display = 'none';

                    if (data.success && data.data && data.data.length > 0) {
                        // Guardar datos y renderizar primera página
                        currentData = data.data;
                        currentPage = 1;
                        renderTable();

                        resultadosContainer.style.display = 'block';
                        // Scroll a los resultados suavemente
                        resultadosContainer.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    } else {
                        infoAlert.style.display = 'block';
                        showModal("No se encontraron registros con los datos ingresados.");
                    }
                })
                .catch(error => {
                    console.error("Error en la consulta:", error);
                    loadingContainer.style.display = 'none';
                    infoAlert.style.display = 'block';
                    showModal("Ocurrió un error al conectar con el servidor. Intente nuevamente más tarde.");
                });
        });
    }
});

// Lógica del Modal del Ticket PDF
const ticketModal = document.getElementById('ticket-modal');
const ticketModalContent = document.getElementById('ticket-modal-content');
const ticketFrame = document.getElementById('ticket-pdf-frame');
const btnCloseTicket = document.getElementById('ticket-modal-close-btn');
const btnCloseTicketIcon = document.getElementById('ticket-modal-close-icon');

function openTicketModal(cuenta) {
    if (!ticketModal) return;

    // Asignar URL al iframe
    ticketFrame.src = `/Nueva_Pagina_HCaleta_2026/api/consultacita/ticket?cuenta=${cuenta}`;

    // Mostrar modal con animación
    ticketModal.classList.remove('tw-hidden');
    setTimeout(() => {
        ticketModal.classList.remove('tw-opacity-0');
        ticketModalContent.classList.remove('tw-scale-95');
        ticketModalContent.classList.add('tw-scale-100');
    }, 10);
}

function closeTicketModal() {
    if (!ticketModal) return;

    // Ocultar modal con animación
    ticketModal.classList.add('tw-opacity-0');
    ticketModalContent.classList.remove('tw-scale-100');
    ticketModalContent.classList.add('tw-scale-95');

    setTimeout(() => {
        ticketModal.classList.add('tw-hidden');
        ticketFrame.src = ''; // Limpiar iframe
    }, 300);
}

if (btnCloseTicket) btnCloseTicket.addEventListener('click', closeTicketModal);
if (btnCloseTicketIcon) btnCloseTicketIcon.addEventListener('click', closeTicketModal);

// Función para el botón de Ticket (llamado desde el onClick de la tabla)
function imprimirTicket(cuenta, doc) {
    console.log('Imprimir ticket para la cuenta:', cuenta);
    openTicketModal(cuenta);
}
