// Lógica para Cupos Disponibles
document.addEventListener('DOMContentLoaded', function () {
    console.log('El módulo de Cupos Disponibles está listo.');

    // Inicializar Select2 para la búsqueda de especialidades
    if (typeof $ !== 'undefined') {
        $('#input_especialidad').select2({
            width: '100%'
        });

        // Integración con validación para quitar error al cambiar con select2
        $('#input_especialidad').on('change', function() {
            this.classList.remove('has-error');
            const errorElement = document.getElementById('error_especialidad');
            if (errorElement) errorElement.style.display = 'none';
        });
    }

    // Elementos del Modal
    const validationModal = document.getElementById('validationModal');
    const modalMessage = document.getElementById('modal-message');
    const btnCloseModal = document.querySelector('.cuposdisponibles-btn-modal');
    const modalOverlay = document.querySelector('.cuposdisponibles-modal-overlay');

    function showModal(message) {
        modalMessage.innerText = message;
        validationModal.style.display = 'block';
    }

    function closeModal() {
        validationModal.style.display = 'none';
    }

    if (btnCloseModal) btnCloseModal.addEventListener('click', closeModal);
    if (modalOverlay) modalOverlay.addEventListener('click', closeModal);

    // Quitar borde rojo al escribir
    document.querySelectorAll('.cuposdisponibles-form-input').forEach(input => {
        input.addEventListener('input', function () {
            this.classList.remove('has-error');
            const errorElement = document.getElementById('error_' + this.name);
            if (errorElement) errorElement.style.display = 'none';
        });
        input.addEventListener('change', function () {
            this.classList.remove('has-error');
            const errorElement = document.getElementById('error_' + this.name);
            if (errorElement) errorElement.style.display = 'none';
        });
    });

    let currentData = [];

    function renderCards() {
        const grid = document.getElementById('resultados_grid');
        grid.innerHTML = '';

        // Función para capitalizar texto bonito (soporta ñ y tildes)
        const capitalize = (str) => {
            return str.toLowerCase().replace(/(^|[\s-])([a-zñáéíóúü])/gi, (match, sep, char) => sep + char.toUpperCase());
        };

        // Función auxiliar para generar tarjetas
        const buildCardsHtml = (datos, tipoTurno) => {
            if (datos.length === 0) return '';
            
            const totalCupos = datos.reduce((sum, item) => sum + parseInt(item.cupos_libres), 0);
            
            // Determinar colores y estilos según el tipo de turno
            const upperTipo = tipoTurno.toUpperCase();
            let turnoClass = 'tarde';
            let turnoIcon = 'fa-cloud-sun'; 

            if (upperTipo.includes('PROCED')) {
                if (upperTipo.includes('TARDE')) {
                    turnoClass = 'procedimiento-tarde';
                } else {
                    turnoClass = 'procedimiento';
                }
                turnoIcon = 'fa-notes-medical';
            } else if (upperTipo.includes('MAÑANA')) {
                turnoClass = 'manana';
                turnoIcon = 'fa-sun';
            }
            
            const turnoTitle = capitalize(tipoTurno);
            
            let html = `
                <div class="turno-block ${turnoClass}">
                    <div class="turno-header ${turnoClass}">
                        <div><i class="fa-solid ${turnoIcon}"></i> Turno: ${turnoTitle}</div>
                        <div class="turno-badge-total">
                            <i class="fa-solid fa-user-group"></i> ${totalCupos} cupos disponibles
                        </div>
                    </div>
                    <div class="cards-grid">
            `;

            datos.forEach(item => {
                const cupos = parseInt(item.cupos_libres);
                const isAvailable = cupos > 0;
                
                const badgeClass = isAvailable ? 'disponible' : 'sincupos';
                const badgeText = isAvailable ? 'Disponible' : 'Sin cupos';

                html += `
                    <div class="doc-card">
                        <div class="doc-card-icon ${turnoClass}">
                            <i class="fa-solid fa-stethoscope"></i>
                        </div>
                        <div class="doc-card-info">
                            <h4 class="doc-card-title">${item.servicio}</h4>
                            <p class="doc-card-doctor">
                                <i class="fa-regular fa-user"></i> ${item.medico}
                            </p>
                            <p class="doc-card-shift">
                                <i class="fa-regular fa-clock"></i> ${turnoTitle}
                            </p>
                        </div>
                        <div class="doc-card-badge">
                            <div class="badge-circle ${badgeClass}">
                                <span class="badge-number">${cupos}</span>
                                <span class="badge-text-small">${cupos === 1 ? 'cupo' : 'cupos'}</span>
                            </div>
                            <span class="badge-status ${badgeClass}">${badgeText}</span>
                        </div>
                    </div>
                `;
            });

            html += `
                    </div>
                </div>
            `;
            return html;
        };

        // Extraer turnos únicos para agrupar dinámicamente
        const turnosUnicos = [...new Set(currentData.map(d => d.turno))];
        let finalHtml = '';
        
        turnosUnicos.forEach(t => {
            const turnoData = currentData.filter(d => d.turno === t);
            finalHtml += buildCardsHtml(turnoData, t);
        });

        grid.innerHTML = finalHtml;
    }

    // Submit del Formulario
    const form = document.getElementById('formBusquedaCupos');
    if (form) {
        form.addEventListener('submit', function (e) {
            e.preventDefault();

            const inputEspecialidad = document.getElementById('input_especialidad');
            const inputTurno = document.getElementById('input_turno');
            const inputFecha = document.getElementById('input_fecha_cupo');
            
            // Limpiar errores previos
            document.querySelectorAll('.cuposdisponibles-form-error').forEach(e => e.style.display = 'none');
            document.querySelectorAll('.cuposdisponibles-form-input').forEach(i => i.classList.remove('has-error'));

            // Validaciones uno por uno
            if (!inputEspecialidad.value.trim()) {
                inputEspecialidad.classList.add('has-error');
                document.getElementById('error_especialidad').style.display = 'block';
                showModal("Debe seleccionar una Especialidad para realizar la búsqueda.");
                inputEspecialidad.focus();
                return;
            }

            // Validar fecha
            if (!inputFecha.value.trim()) {
                inputFecha.classList.add('has-error');
                document.getElementById('error_fecha_cupo').style.display = 'block';
                showModal("La Fecha de Búsqueda es obligatoria.");
                inputFecha.focus();
                return;
            }

            // Preparar envío
            const formData = new FormData(form);

            // UI changes
            const resultadosContainer = document.getElementById('resultados_container');
            const infoAlert = document.getElementById('info_alert');
            const loadingContainer = document.getElementById('loading_container');

            resultadosContainer.style.display = 'none';
            infoAlert.style.display = 'none';
            loadingContainer.style.display = 'block';

            // Fetch
            fetch('/Nueva_Pagina_HCaleta_2026/api/cuposdisponibles/buscar', {
                method: 'POST',
                body: formData
            })
                .then(response => response.json())
                .then(data => {
                    loadingContainer.style.display = 'none';

                    if (data.success && data.data && data.data.length > 0) {
                        currentData = data.data;
                        renderCards();

                        resultadosContainer.style.display = 'block';
                        resultadosContainer.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    } else {
                        infoAlert.style.display = 'block';
                        showModal("No se encontraron cupos disponibles para los criterios seleccionados.");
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
