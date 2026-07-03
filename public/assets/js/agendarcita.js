function showValidationModal(message, title = "Validación", isNewPatient = false) {
    // If it's a new patient, route it to the new patient modal
    if (isNewPatient) {
        showNewPatientModal(message, title);
        return;
    }

    const modalTitle = document.getElementById('modal-title');
    const modalIcon = document.getElementById('modal-icon');
    
    modalTitle.innerHTML = title;
    modalTitle.style.color = '';
    modalIcon.className = "fa-solid fa-triangle-exclamation tw-text-red-600";
    
    document.getElementById('modal-message').innerHTML = message;
    
    const modal = document.getElementById('validation-modal');
    const modalContent = document.getElementById('validation-modal-content');
    
    modal.classList.remove('tw-hidden');
    // Trigger reflow
    void modal.offsetWidth;
    
    modal.classList.remove('tw-opacity-0');
    modalContent.classList.remove('tw-scale-95');
    modalContent.classList.add('tw-scale-100');
}

function closeValidationModal() {
    const modal = document.getElementById('validation-modal');
    const modalContent = document.getElementById('validation-modal-content');
    
    modal.classList.add('tw-opacity-0');
    modalContent.classList.remove('tw-scale-100');
    modalContent.classList.add('tw-scale-95');
    
    setTimeout(() => {
        modal.classList.add('tw-hidden');
    }, 300);
}

function showNewPatientModal(message, title = "PACIENTE NUEVO") {
    const modalTitle = document.getElementById('new-patient-modal-title');
    modalTitle.innerHTML = title;
    
    document.getElementById('new-patient-modal-message').innerHTML = message;
    
    const modal = document.getElementById('new-patient-modal');
    const modalContent = document.getElementById('new-patient-modal-content');
    
    modal.classList.remove('tw-hidden');
    // Trigger reflow
    void modal.offsetWidth;
    
    modal.classList.remove('tw-opacity-0');
    modalContent.classList.remove('tw-scale-95');
    modalContent.classList.add('tw-scale-100');
}

function closeNewPatientModal() {
    const modal = document.getElementById('new-patient-modal');
    const modalContent = document.getElementById('new-patient-modal-content');
    
    modal.classList.add('tw-opacity-0');
    modalContent.classList.remove('tw-scale-100');
    modalContent.classList.add('tw-scale-95');
    
    setTimeout(() => {
        modal.classList.add('tw-hidden');
    }, 300);
}

// Variables de estado
let currentStep = 1;
let tipoAtencion = ''; // 'sis' o 'particular'
let datosPaciente = {};
let especialidadesData = [];
let medicosData = [];
let fechaSeleccionada = '';
let horaSeleccionada = '';

// Funciones Helper
function resetForms() {
    // Campos SIS
    const sisFields = ['dni_sis', 'nombres_sis', 'afiliacion_sis', 'tipo_seguro_sis', 'establecimiento_sis', 'historia_clinica_sis', 'fecha_nacimiento_sis', 'sexo_sis', 'celular_sis', 'correo_sis', 'num_referencia', 'archivo_referencia'];
    sisFields.forEach(id => {
        const el = document.getElementById(id);
        if (el) el.value = '';
    });
    
    // Campos Particular
    const partFields = ['dni', 'fecha_nac', 'nombres', 'historia_clinica', 'celular', 'correo'];
    partFields.forEach(id => {
        const el = document.getElementById(id);
        if (el) el.value = '';
    });

    // Selects
    const esp = document.getElementById('especialidad');
    if (esp) esp.value = '';
    const med = document.getElementById('medico');
    if (med) med.value = '';
    
    // Variables de estado de cita
    fechaSeleccionada = '';
    horaSeleccionada = '';
    
    // Deshabilitar botones de Siguiente
    const btnNextSis = document.getElementById('btn_next_step2_sis');
    if (btnNextSis) { btnNextSis.disabled = true; btnNextSis.style.opacity = '0.5'; btnNextSis.style.cursor = 'not-allowed'; }
    
    const btnNextPart = document.getElementById('btn_next_step2_part');
    if (btnNextPart) { btnNextPart.disabled = true; btnNextPart.style.opacity = '0.5'; btnNextPart.style.cursor = 'not-allowed'; }
}

document.addEventListener('DOMContentLoaded', () => {
    // 1. Listeners para Tipo de Atención
    const radios = document.querySelectorAll('input[name="tipo_atencion"]');
    radios.forEach(radio => {
        radio.addEventListener('change', (e) => {
            tipoAtencion = e.target.value;
            resetForms(); // Limpiar formularios al cambiar de opción

            // UI Updates
            document.getElementById('card_sis').classList.remove('selected');
            document.getElementById('card_particular').classList.remove('selected');

            if (tipoAtencion === 'sis') {
                document.getElementById('card_sis').classList.add('selected');
                document.documentElement.style.setProperty('--theme-color', 'var(--sis-color)');
                // Ocultar pasos extras y actualizar labels
                document.getElementById('text_step_4').textContent = 'Referencia';
                document.getElementById('text_step_5').textContent = 'Éxito';
                document.getElementById('step_particular_6').style.display = 'none';
                document.getElementById('step_particular_7').style.display = 'none';
                document.getElementById('step_particular_8').style.display = 'none';
                document.getElementById('sis_notice').style.display = 'block';
            } else {
                document.getElementById('card_particular').classList.add('selected');
                document.documentElement.style.setProperty('--theme-color', 'var(--part-color)');
                // Actualizar labels para el flujo particular simplificado
                document.getElementById('text_step_4').textContent = 'Confirmación';
                document.getElementById('text_step_5').textContent = 'Éxito';
                const step6 = document.getElementById('step_particular_6');
                if (step6) step6.style.display = 'none';
                const step7 = document.getElementById('step_particular_7');
                if (step7) step7.style.display = 'none';
                const step8 = document.getElementById('step_particular_8');
                if (step8) step8.style.display = 'none';
                document.getElementById('sis_notice').style.display = 'none';
            }

            // Limpiar datos ingresados al cambiar de opción
            const currentTipo = tipoAtencion;

            const inputs = document.querySelectorAll('.wizard-content-wrapper input[type="text"], .wizard-content-wrapper input[type="email"], .wizard-content-wrapper input[type="date"], .wizard-content-wrapper input[type="number"]');
            inputs.forEach(input => input.value = '');

            clearFieldErrors();

            const selects = document.querySelectorAll('.wizard-content-wrapper select');
            selects.forEach(select => {
                select.value = '';
                if (typeof $ !== 'undefined' && $(select).hasClass('select2-hidden-accessible')) {
                    $(select).val(null).trigger('change');
                }
            });

            const fileBox = document.getElementById('file_upload_box');
            const fileNameDisplay = document.getElementById('file_name_display');
            if (fileBox) {
                fileBox.style.borderColor = '#d1d5db';
                fileBox.style.background = 'transparent';
            }
            if (fileNameDisplay) {
                fileNameDisplay.textContent = '';
            }
        });
    });

    // 2. Cargar Especialidades al iniciar
    cargarEspecialidades();

    // 3. Listener para File Upload (SIS)
    const fileBox = document.getElementById('file_upload_box');
    const fileInput = document.getElementById('archivo_referencia');
    if (fileBox && fileInput) {
        fileBox.addEventListener('click', (e) => {
            if (e.target !== fileInput) {
                fileInput.click();
            }
        });
        fileInput.addEventListener('change', (e) => {
            const file = e.target.files[0];
            if (file) {
                if (file.type !== 'application/pdf') {
                    showValidationModal('Solo se permiten archivos PDF');
                    fileInput.value = '';
                    document.getElementById('file_name_display').textContent = '';
                    fileBox.style.borderColor = '#d1d5db';
                    fileBox.style.background = 'transparent';
                    return;
                }
                if (file.size > 5 * 1024 * 1024) {
                    showValidationModal('El archivo supera el tamaño permitido de 5 MB');
                    fileInput.value = '';
                    document.getElementById('file_name_display').textContent = '';
                    fileBox.style.borderColor = '#d1d5db';
                    fileBox.style.background = 'transparent';
                    return;
                }
                document.getElementById('file_name_display').textContent = file.name;
                fileBox.style.borderColor = '#2563eb';
                fileBox.style.background = '#e0e7ff';
            }
        });
    }

    // 4. Limpiar errores al escribir
    const formInputs = document.querySelectorAll('.form-group input, .form-group select');
    formInputs.forEach(input => {
        const removeError = function () {
            this.classList.remove('input-error');
            let formGroup = this.closest('.form-group');
            let errorSpan = formGroup ? formGroup.querySelector('.error-msg') : this.parentNode.querySelector('.error-msg');
            if (errorSpan) {
                errorSpan.style.display = 'none';
            }
            if (this.id === 'dni') {
                const btnNext = document.getElementById('btn_next_step2');
                if (btnNext) {
                    btnNext.disabled = true;
                    btnNext.style.opacity = '0.5';
                    btnNext.style.cursor = 'not-allowed';
                }
            }
        };
        input.addEventListener('input', removeError);
        input.addEventListener('change', removeError);
    });

    // 5. Navegación con tecla Enter
    const enterSequence = {
        'dni': 'fecha_nac',
        'fecha_nac': 'nombres',
        'nombres': 'celular',
        'celular': 'correo',
        'consultar_num_solicitud': 'consultar_num_documento'
    };

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Enter') {
            const activeId = document.activeElement.id;

            if (enterSequence[activeId]) {
                e.preventDefault();
                const nextInput = document.getElementById(enterSequence[activeId]);
                if (nextInput) nextInput.focus();
            } else if (activeId === 'correo') {
                e.preventDefault();
                // Simular clic en "Siguiente Paso" del Paso 2
                const btn = document.querySelector('#step2 .btn-next');
                if (btn) btn.click();
            } else if (activeId === 'consultar_num_documento') {
                e.preventDefault();
                // Ejecutar la consulta directamente
                mostrarResultadoConsulta();
            }
        }
    });
});

function resetAgendarCitaForm() {
    // Resetear variables de estado
    currentStep = 1;
    tipoAtencion = '';
    datosPaciente = {};
    fechaSeleccionada = '';
    horaSeleccionada = '';

    const btnNextStep2 = document.getElementById('btn_next_step2');
    if (btnNextStep2) {
        btnNextStep2.disabled = true;
        btnNextStep2.style.opacity = '0.5';
        btnNextStep2.style.cursor = 'not-allowed';
    }
    
    const btnNextStep2Sis = document.getElementById('btn_next_step2_sis');
    if (btnNextStep2Sis) {
        btnNextStep2Sis.disabled = true;
        btnNextStep2Sis.style.opacity = '0.5';
        btnNextStep2Sis.style.cursor = 'not-allowed';
    }

    // Limpiar formulario principal (inputs manuales)
    const inputs = document.querySelectorAll('.wizard-content-wrapper input[type="text"], .wizard-content-wrapper input[type="email"], .wizard-content-wrapper input[type="date"], .wizard-content-wrapper input[type="number"]');
    inputs.forEach(input => input.value = '');

    const selects = document.querySelectorAll('.wizard-content-wrapper select');
    selects.forEach(select => {
        select.value = '';
        if (typeof $ !== 'undefined' && $(select).hasClass('select2-hidden-accessible')) {
            $(select).val(null).trigger('change');
        }
    });

    // Deseleccionar tarjetas de tipo de atención
    const cardSis = document.getElementById('card_sis');
    if (cardSis) cardSis.classList.remove('selected');
    const cardPart = document.getElementById('card_particular');
    if (cardPart) cardPart.classList.remove('selected');

    const radios = document.querySelectorAll('input[name="tipo_atencion"]');
    radios.forEach(radio => radio.checked = false);

    // Restaurar color por defecto
    document.documentElement.style.setProperty('--theme-color', 'var(--primary-color)');

    // Limpiar alertas y errores
    clearFieldErrors();

    // Limpiar UI de archivo adjunto si existe
    const fileBox = document.getElementById('file_upload_box');
    const fileNameDisplay = document.getElementById('file_name_display');
    if (fileBox) {
        fileBox.style.borderColor = '#d1d5db';
        fileBox.style.background = 'transparent';
    }
    if (fileNameDisplay) {
        fileNameDisplay.textContent = '';
    }

    // Volver al paso 1 visualmente
    showStep(1);

    // Scroll hacia arriba
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

// Navegación
function showStep(stepNum) {
    // Hide all
    document.querySelectorAll('.wizard-step').forEach(step => {
        step.classList.remove('active');
    });

    // Update Progress Bar
    document.querySelectorAll('.progress-step').forEach(p => {
        const pNum = parseInt(p.dataset.step);
        p.classList.remove('active', 'completed');
        if (pNum < stepNum) {
            p.classList.add('completed');
        } else if (pNum === stepNum) {
            p.classList.add('active');
        }
    });

    // Determine which step to show based on flow
    let stepId = `step${stepNum}`;
    if (stepNum === 2) {
        stepId = tipoAtencion === 'sis' ? 'step2_sis' : 'step2_particular';
    } else if (stepNum >= 4) {
        if (tipoAtencion === 'sis') {
            if (stepNum > 5) return; // SIS ends at 5
            stepId = `step${stepNum}_sis`;
        } else {
            stepId = `step${stepNum}_part`;
        }
    }

    const stepEl = document.getElementById(stepId);
    if (stepEl) {
        stepEl.classList.add('active');
    }
    
    // Auto load Captcha when entering step 2 SIS
    if (stepId === 'step2_sis' && stepNum === 2) {
        const img = document.getElementById('imgCaptcha');
        if (!img) {
            reloadCaptchaSIS();
        }
    }
}

// Utilidades para mostrar errores en los campos
function showFieldError(inputId, message) {
    const input = document.getElementById(inputId);
    input.classList.add('input-error');

    let formGroup = input.closest('.form-group');
    // Si el input está dentro del contenedor complejo del captcha, no lo usemos como parent
    if (formGroup && formGroup.classList.contains('sis-captcha-box')) {
        formGroup = null; 
    }
    let parent = formGroup || input.parentNode;
    
    let errorSpan = parent.querySelector('.error-msg');
    if (!errorSpan) {
        errorSpan = document.createElement('div');
        errorSpan.classList.add('error-msg');
        parent.appendChild(errorSpan);
    }
    errorSpan.innerText = message || "Este campo es obligatorio";
    errorSpan.style.display = 'block';
}

function clearFieldErrors() {
    document.querySelectorAll('.input-error').forEach(el => el.classList.remove('input-error'));
    document.querySelectorAll('.error-msg').forEach(el => el.style.display = 'none');
}

function nextStep(targetStep) {
    // Validaciones antes de avanzar
    if (currentStep === 1 && !tipoAtencion) {
        showValidationModal('Seleccione el tipo de atención para continuar');
        return;
    }

    if (currentStep === 2) {
        clearFieldErrors();
        
        if (tipoAtencion === 'particular') {
            const dni = document.getElementById('dni').value;
            const fecha_nac = document.getElementById('fecha_nac').value;
            const nombres = document.getElementById('nombres').value;
            const correo = document.getElementById('correo').value;
            const celular = document.getElementById('celular').value;

            if (!dni || dni.length !== 8) {
                showFieldError('dni', 'Este campo es obligatorio');
                showValidationModal('Complete su DNI correctamente (8 dígitos)', 'Validación', false);
                return;
            }

            if (!fecha_nac) {
                showFieldError('fecha_nac', 'Este campo es obligatorio');
                showValidationModal('Seleccione su Fecha de nacimiento', 'Validación', false);
                return;
            }

            if (!nombres) {
                showFieldError('nombres', 'Este campo es obligatorio');
                showValidationModal('Complete sus Nombres y Apellidos', 'Validación', false);
                return;
            }

            if (!celular || celular.length !== 9) {
                showFieldError('celular', 'Este campo es obligatorio');
                showValidationModal('Complete su número de Celular correctamente (9 dígitos)', 'Validación', false);
                return;
            }

            if (!correo || !correo.includes('@')) {
                showFieldError('correo', 'Este campo es obligatorio');
                showValidationModal('Por favor ingrese un correo electrónico válido que contenga un @', 'Validación', false);
                return;
            }
        } else if (tipoAtencion === 'sis') {
            const dni_sis = document.getElementById('dni_sis').value;
            const nombres_sis = document.getElementById('nombres_sis').value;
            
            if (!dni_sis || dni_sis.length !== 8) {
                showFieldError('dni_sis', 'Este campo es obligatorio');
                showValidationModal('Complete su DNI correctamente (8 dígitos)', 'Validación', false);
                return;
            }
            
            if (!nombres_sis) {
                showValidationModal('Por favor valide su cobertura SIS antes de continuar.', 'Validación', false);
                return;
            }
        }
    }

    if (currentStep === 3) {
        clearFieldErrors();
        const esp = document.getElementById('especialidad').value;
        if (!esp) {
            showFieldError('especialidad', 'Este campo es obligatorio');
            showValidationModal('Seleccione una especialidad');
            return;
        }
    }

    currentStep = targetStep;
    showStep(currentStep);

    // Acciones al entrar a un paso
    if (currentStep === 4 && tipoAtencion === 'particular') {
        prepararResumenParticular();
    }
}

function prevStep(targetStep) {
    currentStep = targetStep;
    showStep(currentStep);
}

// APIs (Simuladas con Fetch a backend)
async function cargarEspecialidades() {
    try {
        const res = await fetch('/Nueva_Pagina_HCaleta_2026/api/agendarcita/especialidades');
        const json = await res.json();
        const select = document.getElementById('especialidad');
        select.innerHTML = '<option value="">Seleccione especialidad...</option>';
        if (json.success) {
            especialidadesData = json.data;
            json.data.forEach(esp => {
                select.innerHTML += `<option value="${esp.IdServicio}">${esp.Nombre}</option>`;
            });
        }

        // Inicializar Select2
        if (typeof $ !== 'undefined') {
            $('#especialidad').select2({
                width: '100%'
            });

            // Si el usuario selecciona, quitar cualquier marca de error
            $('#especialidad').on('change', function () {
                this.classList.remove('input-error');
                let errorSpan = this.parentNode.querySelector('.error-msg');
                if (errorSpan) {
                    errorSpan.style.display = 'none';
                }
            });
        }
    } catch (e) {
        console.error(e);
    }
}

async function cargarMedicos(idServicio) {
    try {
        const res = await fetch(`/Nueva_Pagina_HCaleta_2026/api/agendarcita/medicos?id_servicio=${idServicio}`);
        const json = await res.json();
        const select = document.getElementById('medico');
        select.innerHTML = '<option value="">Seleccione médico...</option>';
        document.getElementById('medico_info').style.display = 'none';

        if (json.success) {
            medicosData = json.data;
            json.data.forEach(med => {
                select.innerHTML += `<option value="${med.IdMedico}">${med.NombreCompleto}</option>`;
            });
        }
    } catch (e) {
        console.error(e);
    }
}

function mostrarInfoMedico() {
    const val = document.getElementById('medico').value;
    const card = document.getElementById('medico_info');
    if (!val) {
        card.style.display = 'none';
        return;
    }

    const medico = medicosData.find(m => m.IdMedico == val);
    if (medico) {
        document.getElementById('medico_nombre').textContent = medico.NombreCompleto;
        document.getElementById('medico_especialidad').textContent = document.getElementById('especialidad').options[document.getElementById('especialidad').selectedIndex].text;
        document.getElementById('medico_cmp').textContent = `CMP: ${medico.CMP}`;
        card.style.display = 'block';
    }
}

async function cargarFechas() {
    try {
        const res = await fetch('/Nueva_Pagina_HCaleta_2026/api/agendarcita/fechas');
        const json = await res.json();
        const container = document.getElementById('fechas_container');
        container.innerHTML = '';
        fechaSeleccionada = '';
        document.getElementById('btn_next_5').disabled = true;

        if (json.success) {
            json.data.forEach(item => {
                const btn = document.createElement('button');
                btn.className = 'grid-btn';
                // Formato simple DD/MM
                const dateObj = new Date(item.fecha + 'T00:00:00');
                btn.innerHTML = `${dateObj.getDate()}/${dateObj.getMonth() + 1}<br><small>${dateObj.getFullYear()}</small>`;

                btn.onclick = () => {
                    document.querySelectorAll('#fechas_container .grid-btn').forEach(b => b.classList.remove('selected'));
                    btn.classList.add('selected');
                    fechaSeleccionada = item.fecha;
                    document.getElementById('btn_next_5').disabled = false;
                    cargarHorarios();
                };
                container.appendChild(btn);
            });
        }
    } catch (e) {
        console.error(e);
    }
}

async function cargarHorarios() {
    try {
        const res = await fetch('/Nueva_Pagina_HCaleta_2026/api/agendarcita/horarios');
        const json = await res.json();
        const container = document.getElementById('horarios_container');
        container.innerHTML = '';
        horaSeleccionada = '';
        document.getElementById('btn_next_6').disabled = true;

        if (json.success) {
            json.data.forEach(item => {
                const btn = document.createElement('button');
                btn.className = 'grid-btn';
                btn.textContent = item.hora;

                btn.onclick = () => {
                    document.querySelectorAll('#horarios_container .grid-btn').forEach(b => b.classList.remove('selected'));
                    btn.classList.add('selected');
                    horaSeleccionada = item.hora;
                    document.getElementById('btn_next_6').disabled = false;
                };
                container.appendChild(btn);
            });
        }
    } catch (e) {
        console.error(e);
    }
}

function prepararResumenParticular() {
    const selectEsp = document.getElementById('especialidad');
    document.getElementById('resumen_dni').textContent = document.getElementById('dni').value;
    document.getElementById('resumen_nombres').textContent = document.getElementById('nombres').value;
    document.getElementById('resumen_esp').textContent = selectEsp.options[selectEsp.selectedIndex].text;
}

// Envío Final
async function enviarSolicitudSIS() {
    clearFieldErrors();
    const numRef = document.getElementById('num_referencia').value;
    const fileInput = document.getElementById('archivo_referencia');

    if (!numRef) {
        showFieldError('num_referencia', 'Este campo es obligatorio');
        showValidationModal('Por favor ingrese el N° de referencia');
        return;
    }

    if (!fileInput.files.length) {
        showValidationModal('El archivo PDF de la referencia es obligatorio');
        return;
    }

    const selectEsp = document.getElementById('especialidad');
    const formData = new FormData();
    formData.append('referencia_pdf', fileInput.files[0]);
    formData.append('num_referencia', numRef);
    formData.append('dni', document.getElementById('dni_sis') ? document.getElementById('dni_sis').value : document.getElementById('dni').value);
    formData.append('fecha_nac', document.getElementById('fecha_nacimiento_sis') ? document.getElementById('fecha_nacimiento_sis').value : '');
    formData.append('nombres', document.getElementById('nombres_sis') ? document.getElementById('nombres_sis').value : '');
    formData.append('celular', document.getElementById('celular_sis') ? document.getElementById('celular_sis').value : '');
    formData.append('correo', document.getElementById('correo_sis') ? document.getElementById('correo_sis').value : '');
    formData.append('historia_clinica', document.getElementById('historia_clinica_sis') ? document.getElementById('historia_clinica_sis').value : '');
    formData.append('sexo', document.getElementById('sexo_sis') ? document.getElementById('sexo_sis').value : '');
    formData.append('tipo_seguro', document.getElementById('tipo_seguro_sis') ? document.getElementById('tipo_seguro_sis').value : '');
    formData.append('numero_afiliacion', document.getElementById('afiliacion_sis') ? document.getElementById('afiliacion_sis').value : '');
    formData.append('establecimiento', document.getElementById('establecimiento_sis') ? document.getElementById('establecimiento_sis').value : '');
    formData.append('id_especialidad', selectEsp.value);
    formData.append('especialidad_nombre', selectEsp.options[selectEsp.selectedIndex].text);

    // Show loading
    const btnSubmit = document.querySelector('#step4_sis .btn-next');
    const originalText = btnSubmit.innerHTML;
    btnSubmit.innerHTML = '<i class="fa-solid fa-circle-notch fa-spin"></i> Enviando...';
    btnSubmit.disabled = true;

    try {
        const res = await fetch('/Nueva_Pagina_HCaleta_2026/api/agendarcita/upload', {
            method: 'POST',
            body: formData
        });
        const json = await res.json();

        if (json.success) {
            const ticket = json.ticket || `SIS-2026-${Math.floor(1000 + Math.random() * 9000)}`;
            document.getElementById('ticket_sis_num').textContent = ticket;
            const ticketSummary = document.getElementById('ticket_sis_num_summary');
            if (ticketSummary) ticketSummary.textContent = ticket;

            const esp = document.getElementById('especialidad');
            const espText = esp.options[esp.selectedIndex].text;
            document.getElementById('ticket_sis_esp').textContent = espText;
            const espSummary = document.getElementById('ticket_sis_esp_summary');
            if (espSummary) espSummary.textContent = espText;

            const numRef = document.getElementById('num_referencia').value;
            const refSummary = document.getElementById('ticket_sis_ref_summary');
            if (refSummary) refSummary.textContent = numRef;

            const fileInputElem = document.getElementById('archivo_referencia');
            if (fileInputElem.files.length > 0) {
                const fileName = fileInputElem.files[0].name;
                const fileSummary = document.getElementById('ticket_sis_file_summary');
                if (fileSummary) fileSummary.textContent = fileName;
            }

            const now = new Date();
            const dateStr = now.toLocaleDateString('es-PE', { day: '2-digit', month: '2-digit', year: 'numeric' });
            const timeStr = now.toLocaleTimeString('es-PE', { hour: '2-digit', minute: '2-digit' });

            const dateInfo = document.getElementById('ticket_sis_date');
            if (dateInfo) dateInfo.innerHTML = `${dateStr}<br><span style="font-size: 12px; font-weight: 400; color: #4b5563;">${timeStr}</span>`;

            const dateSummary = document.getElementById('ticket_sis_date_summary');
            if (dateSummary) dateSummary.textContent = dateStr;

            const timeSummary = document.getElementById('ticket_sis_time_summary');
            if (timeSummary) timeSummary.textContent = timeStr;

            const dateTimeline = document.getElementById('ticket_sis_date_timeline');
            if (dateTimeline) dateTimeline.innerHTML = `<i class="fa-regular fa-calendar"></i> ${dateStr}`;

            const timeTimeline = document.getElementById('ticket_sis_time_timeline');
            if (timeTimeline) timeTimeline.textContent = timeStr;

            const estadoSummary = document.getElementById('ticket_sis_estado_summary');
            if (estadoSummary && json.estado) estadoSummary.textContent = json.estado;

            const estadoTimeline = document.getElementById('ticket_sis_estado_timeline');
            if (estadoTimeline && json.estado) estadoTimeline.textContent = json.estado;

            nextStep(5);
        } else {
            showValidationModal(json.message);
        }
    } catch (e) {
        showValidationModal('Error de conexión');
    } finally {
        btnSubmit.innerHTML = originalText;
        btnSubmit.disabled = false;
    }
}

async function enviarSolicitudParticular() {
    const confirm = document.getElementById('confirm_datos');
    if (!confirm.checked) {
        showValidationModal('Debe confirmar que sus datos son correctos');
        return;
    }

    const selectEsp = document.getElementById('especialidad');

    const formData = new FormData();
    formData.append('dni', document.getElementById('dni').value);
    formData.append('fecha_nac', document.getElementById('fecha_nac').value);
    formData.append('nombres', document.getElementById('nombres').value);
    formData.append('celular', document.getElementById('celular').value);
    formData.append('correo', document.getElementById('correo').value);
    formData.append('id_especialidad', selectEsp.value);
    formData.append('especialidad_nombre', selectEsp.options[selectEsp.selectedIndex].text);

    const btnSubmit = document.querySelector('#step4_part .btn-next');
    const originalText = btnSubmit.innerHTML;
    btnSubmit.innerHTML = '<i class="fa-solid fa-circle-notch fa-spin"></i> Registrando cita...';
    btnSubmit.disabled = true;

    try {
        const res = await fetch('/Nueva_Pagina_HCaleta_2026/api/agendarcita/registrar-particular', {
            method: 'POST',
            body: formData
        });
        const json = await res.json();

        if (json.success) {
            const ticket = json.ticket;
            document.getElementById('ticket_part_num').textContent = ticket;
            const ticketSummary = document.getElementById('ticket_part_num_summary');
            if (ticketSummary) ticketSummary.textContent = ticket;

            const esp = document.getElementById('especialidad');
            const espText = esp.options[esp.selectedIndex].text;
            document.getElementById('ticket_part_esp').textContent = espText;
            const espSummary = document.getElementById('ticket_part_esp_summary');
            if (espSummary) espSummary.textContent = espText;

            const now = new Date();
            const dateStr = now.toLocaleDateString('es-PE', { day: '2-digit', month: '2-digit', year: 'numeric' });
            const timeStr = now.toLocaleTimeString('es-PE', { hour: '2-digit', minute: '2-digit' });

            const dateInfo = document.getElementById('ticket_part_date');
            if (dateInfo) dateInfo.innerHTML = `${dateStr}<br><span style="font-size: 12px; font-weight: 400; color: #4b5563;">${timeStr}</span>`;

            const dateSummary = document.getElementById('ticket_part_date_summary');
            if (dateSummary) dateSummary.textContent = dateStr;

            const timeSummary = document.getElementById('ticket_part_time_summary');
            if (timeSummary) timeSummary.textContent = timeStr;

            const dateTimeline = document.getElementById('ticket_part_date_timeline');
            if (dateTimeline) dateTimeline.innerHTML = `<i class="fa-regular fa-calendar"></i> ${dateStr}`;

            const timeTimeline = document.getElementById('ticket_part_time_timeline');
            if (timeTimeline) timeTimeline.textContent = timeStr;

            const estadoTimeline = document.getElementById('ticket_part_estado_timeline');
            if (estadoTimeline && json.estado) estadoTimeline.textContent = json.estado;

            const estadoSummary = document.getElementById('ticket_part_estado_summary');
            if (estadoSummary && json.estado) estadoSummary.textContent = json.estado;

            nextStep(5); // Éxito Particular
        } else {
            showValidationModal(json.message);
        }
    } catch (e) {
        showValidationModal('Error de conexión');
    } finally {
        btnSubmit.innerHTML = originalText;
        btnSubmit.disabled = false;
    }
}


// =========================================
// TIMELINE REFACTORING (CLEAN CODE)
// =========================================
function showRecFieldError(id, msg) {
    const el = document.getElementById(id);
    if (el) {
        el.classList.add('error');
        el.style.borderColor = '#ef4444'; // Borde rojo brillante
        if (el.nextElementSibling && el.nextElementSibling.classList.contains('rec-error-msg')) {
            el.nextElementSibling.innerText = msg;
            el.nextElementSibling.style.display = 'block';
        }
    }
}

function hideRecFieldError(el) {
    if (el) {
        el.classList.remove('error');
        el.style.borderColor = '#3b82f6'; // Azul de focus
        if (el.nextElementSibling && el.nextElementSibling.classList.contains('rec-error-msg')) {
            el.nextElementSibling.style.display = 'none';
        }
    }
}

function clearRecFieldErrors() {
    document.querySelectorAll('.error').forEach(el => {
        el.classList.remove('error');
        el.style.borderColor = '#e2e8f0';
    });
    document.querySelectorAll('.rec-error-msg').forEach(el => el.style.display = 'none');
}

function mostrarResultadoConsulta() {
    clearRecFieldErrors();

    const numSolicitud = document.getElementById('consultar_num_solicitud').value.trim();
    const numDocumento = document.getElementById('consultar_num_documento').value.trim();

    if (!numSolicitud) {
        showRecFieldError('consultar_num_solicitud', 'Este campo es obligatorio');
        showValidationModal('Por favor, ingrese el N° de solicitud.');
        return;
    }

    if (!numDocumento) {
        showRecFieldError('consultar_num_documento', 'Este campo es obligatorio');
        showValidationModal('Por favor, ingrese el Número de documento (DNI/CE).');
        return;
    }

    if (numDocumento.length < 8) {
        showRecFieldError('consultar_num_documento', 'El Número de documento debe tener 8 dígitos.');
        showValidationModal('El Número de documento debe tener 8 dígitos.');
        return;
    }

    const btnConsultar = document.querySelector('.btn-next[onclick="mostrarResultadoConsulta()"]');
    btnConsultar.disabled = true;

    document.getElementById('consultarResultado').style.display = 'none';
    document.getElementById('loading_container_consulta').style.display = 'block';

    const formData = new FormData();
    formData.append('num_solicitud', numSolicitud);
    formData.append('dni', numDocumento);

    fetch('/Nueva_Pagina_HCaleta_2026/public/api/agendarcita/consultar-estado', {
        method: 'POST',
        body: formData
    })
        .then(response => response.json())
        .then(res => {
            btnConsultar.disabled = false;
            document.getElementById('loading_container_consulta').style.display = 'none';

            if (res.success && res.data) {
                const estadoUpper = res.data.estado.toUpperCase();
                let iconHeader = '<i class="fa-regular fa-clock" style="font-size: 16px;"></i>';
                let badgeColor = '#f97316';
                let badgeBg = '#fff7ed';
                let badgeBorder = '#ffedd5';

                if (estadoUpper === 'ASIGNADO' || estadoUpper === 'ATENDIDO') {
                    iconHeader = '<i class="fa-solid fa-check" style="font-size: 16px;"></i>';
                    badgeColor = '#16a34a';
                    badgeBg = '#f0fdf4';
                    badgeBorder = '#bbf7d0';
                } else if (estadoUpper === 'RECHAZADO') {
                    iconHeader = '<i class="fa-solid fa-xmark" style="font-size: 16px;"></i>';
                    badgeColor = '#dc2626';
                    badgeBg = '#fef2f2';
                    badgeBorder = '#fecaca';
                }

                const badgeContainer = document.getElementById('res_estado_badge').parentNode;
                badgeContainer.style.background = badgeBg;
                badgeContainer.style.border = '1px solid ' + badgeBorder;
                document.getElementById('res_estado_badge').style.color = badgeColor;
                document.getElementById('res_estado_badge').innerHTML = estadoUpper + ' ' + iconHeader;

                // Render Dynamic Timeline
                renderTimeline(estadoUpper, res.data);

                document.getElementById('consultarResultado').style.display = 'block';
                const alerta = document.getElementById('alerta_informativa_agendar');
                if (alerta) alerta.style.display = 'none';
                window.scrollTo({
                    top: document.getElementById('consultarResultado').offsetTop,
                    behavior: 'smooth'
                });
            } else {
                showValidationModal(res.message || 'No se encontró la solicitud.');
            }
        })
        .catch(err => {
            btnConsultar.disabled = false;
            document.getElementById('loading_container_consulta').style.display = 'none';
            showValidationModal('Ocurrió un error al consultar. Intente nuevamente.');
            console.error(err);
        });
}

function ocultarResultadoConsulta() {
    document.getElementById('consultarResultado').style.display = 'none';
    const alerta = document.getElementById('alerta_informativa_agendar');
    if (alerta) alerta.style.display = 'block';
    document.getElementById('consultarBuscador').style.display = 'block';
    document.getElementById('consultar_num_solicitud').value = '';
    document.getElementById('consultar_num_documento').value = '';
}

function renderTimeline(estado, data) {
    const container = document.getElementById('timeline_container');
    let html = '';

    let fDate = null;
    let dateStr = '';
    let timeStr = '';
    if (data.fecha_registro) {
        fDate = new Date(data.fecha_registro.replace(/-/g, '/'));
        dateStr = fDate.toLocaleDateString('es-PE', {
            day: '2-digit',
            month: '2-digit',
            year: 'numeric'
        });
        timeStr = fDate.toLocaleTimeString('es-PE', {
            hour: '2-digit',
            minute: '2-digit'
        });
    }

    // Configuración de pasos
    let s1 = {
        color: '#cbd5e1',
        bg: 'white',
        icon: '',
        title: '#334155',
        text: '#64748b',
        box: ''
    };
    let s2 = { ...s1 };
    let s3 = { ...s1 };
    let s4 = { ...s1 };
    let line1Height = 0;

    // Paso 1: Solicitud registrada
    s1 = {
        color: '#22c55e',
        bg: '#22c55e',
        icon: '<i class="fa-solid fa-check" style="font-size: 12px; color: white;"></i>',
        title: '#16a34a',
        text: '#475569',
        box: `<div class="ag-timeline-badge" style="background: #f0fdf4; border: 1px solid #bbf7d0;"><p class="badge-title" style="color: #166534;">${dateStr}</p><p style="color: #166534;">${timeStr}</p></div>`
    };

    if (estado === 'PENDIENTE') {
        line1Height = 40;
        s2 = {
            color: '#f97316',
            bg: '#f97316',
            icon: '<i class="fa-regular fa-clock" style="font-size: 14px; color: white;"></i>',
            title: '#ea580c',
            text: '#475569',
            box: `<div class="ag-timeline-badge" style="background: #fff7ed; border: 1px solid #ffedd5;"><p class="badge-title" style="color: #ea580c;">Actual</p></div>`
        };
    } else if (estado === 'ASIGNADO') {
        line1Height = 120;
        s2 = {
            color: '#22c55e',
            bg: '#22c55e',
            icon: '<i class="fa-solid fa-check" style="font-size: 12px; color: white;"></i>',
            title: '#16a34a',
            text: '#475569',
            box: ''
        };
        s3 = {
            color: '#f97316',
            bg: '#f97316',
            icon: '<i class="fa-regular fa-clock" style="font-size: 14px; color: white;"></i>',
            title: '#ea580c',
            text: '#475569',
            box: `<div class="ag-timeline-badge" style="background: #fff7ed; border: 1px solid #ffedd5;"><p class="badge-title" style="color: #ea580c;">Actual</p></div>`
        };
    } else if (estado === 'ATENDIDO') {
        line1Height = 200;
        s2 = {
            color: '#22c55e',
            bg: '#22c55e',
            icon: '<i class="fa-solid fa-check" style="font-size: 12px; color: white;"></i>',
            title: '#16a34a',
            text: '#475569',
            box: ''
        };
        s3 = {
            color: '#22c55e',
            bg: '#22c55e',
            icon: '<i class="fa-solid fa-check" style="font-size: 12px; color: white;"></i>',
            title: '#16a34a',
            text: '#475569',
            box: ''
        };
        s4 = {
            color: '#22c55e',
            bg: '#22c55e',
            icon: '<i class="fa-solid fa-check" style="font-size: 12px; color: white;"></i>',
            title: '#16a34a',
            text: '#475569',
            box: ''
        };
    } else if (estado === 'RECHAZADO') {
        line1Height = 120;
        s2 = {
            color: '#dc2626',
            bg: '#dc2626',
            icon: '<i class="fa-solid fa-xmark" style="font-size: 14px; color: white;"></i>',
            title: '#b91c1c',
            text: '#475569',
            box: ''
        };
        s3 = {
            color: '#dc2626',
            bg: '#dc2626',
            icon: '<i class="fa-solid fa-circle-exclamation" style="font-size: 14px; color: white;"></i>',
            title: '#b91c1c',
            text: '#475569',
            box: `<div class="ag-timeline-badge" style="background: #fef2f2; border: 1px solid #fecaca;"><p class="badge-title" style="color: #dc2626;">Actual</p></div>`
        };
    }

    html += `<div class="ag-timeline-line-dashed"></div>`;
    html += `<div class="ag-timeline-line-solid" style="height: ${line1Height}px;"></div>`;

    // Paso 1
    html += renderStep(s1, "Solicitud registrada", "Su solicitud ha ingresado correctamente al sistema.");

    // Paso 2
    if (estado === 'RECHAZADO') {
        html += renderStep(s2, "Solicitud Rechazada", "La solicitud no procedió o la referencia es inválida.");
    } else {
        html += renderStep(s2, "En evaluación por Admisión", "Estamos verificando la disponibilidad de cupos y horarios.");
    }

    // Paso 3
    if (estado === 'RECHAZADO') {
        let textObs = data.observacion ? data.observacion : "No se especificó un motivo. Por favor, comuníquese con el establecimiento.";
        html += renderStep(s3, "Motivo de Rechazo", textObs, true);
    } else {
        let t3 = "Se asignará el médico y el turno correspondiente a su especialidad.";
        if (estado === 'ATENDIDO') t3 = "Su cupo ha sido asignado correctamente.";
        html += renderStep(s3, "Asignación de Cupo", t3);

        // Paso 4
        let t4 = "Le enviaremos su Ticket de Cita listo para su impresión o visualización.";
        if (estado === 'ATENDIDO') t4 = "Ticket generado. <a href='/Nueva_Pagina_HCaleta_2026/consultacita' style='color:#2563eb; font-weight:700; text-decoration:none;'>Descargue su ticket aquí</a> para visualizar los detalles como el médico, fecha y hora.";
        html += renderStep(s4, "Confirmación de cita", t4, true);
    }

    container.innerHTML = html;
}

function renderStep(s, titleText, descText, isLast = false) {
    const isPadded = s.bg === 'white';
    const outlineColor = s.bg === 'white' ? '#cbd5e1' : s.color;
    const outlineStyle = s.bg === 'white' ? '2px solid' : '1px solid';

    return `
    <div class="ag-timeline-step ${isLast ? '' : 'not-last'}">
        <div class="ag-timeline-icon" style="background: ${s.bg}; outline: ${outlineStyle} ${outlineColor};">
            ${s.icon}
        </div>
        <div class="ag-timeline-content ${isPadded ? 'padded' : ''}">
            <div class="ag-timeline-header">
                <div>
                    <p class="ag-timeline-title" style="color: ${s.title};">${titleText}</p>
                    <p class="ag-timeline-desc" style="color: ${s.text};">${descText}</p>
                </div>
                ${s.box}
            </div>
        </div>
    </div>`;
}

// Funcionalidad de Pestañas (Tabs)
function switchTab(tabId) {
    const tabBtns = document.querySelectorAll('.page-tab-btn');
    tabBtns.forEach(btn => btn.classList.remove('active'));

    document.getElementById('tab-agendar').style.display = 'none';
    document.getElementById('tab-consultar').style.display = 'none';

    if (tabId === 'agendar') {
        document.getElementById('tab-agendar').style.display = 'block';
        tabBtns[0].classList.add('active');
    } else if (tabId === 'consultar') {
        document.getElementById('tab-consultar').style.display = 'block';
        tabBtns[1].classList.add('active');
    }
}

function switchModule(module) {
    if (module === 'agendar') {
        document.getElementById('moduleAgendar').style.display = 'block';
        document.getElementById('moduleConsultar').style.display = 'none';
        document.getElementById('tabAgendar').classList.add('active');
        document.getElementById('tabConsultar').classList.remove('active');
    } else {
        document.getElementById('moduleAgendar').style.display = 'none';
        document.getElementById('moduleConsultar').style.display = 'block';
        document.getElementById('tabAgendar').classList.remove('active');
        document.getElementById('tabConsultar').classList.add('active');

        // Reset to search view on tab switch
        if (document.getElementById('consultarBuscador')) {
            document.getElementById('consultarBuscador').style.display = 'block';
            document.getElementById('consultarResultado').style.display = 'none';
        }
    }
}

async function consultarPaciente() {
    await consultarSIGH();
}

async function reloadCaptchaSIS() {
    const captchaContainer = document.getElementById('captcha_container_sis');
    
    captchaContainer.innerHTML = '<span class="text-gray-400 text-xs font-semibold uppercase tracking-wider"><i class="fa-solid fa-spinner fa-spin"></i> Conectando...</span>';

    try {
        const formData = new FormData();
        formData.append('dni', '00000000'); // Dummy DNI needed by backend validation

        const response = await fetch('/Nueva_Pagina_HCaleta_2026/public/api/agendarcita/sis/iniciar', {
            method: 'POST',
            body: formData,
            credentials: 'same-origin'
        });
        
        const data = await response.json();
        if (data.ok) {
            captchaContainer.innerHTML = `<img id="imgCaptcha" src="/Nueva_Pagina_HCaleta_2026/public/api/agendarcita/sis/captcha?t=${new Date().getTime()}" style="height: 100%; width: 100%; object-fit: contain;" alt="Captcha SIS">`;
        } else {
            showValidationModal(data.mensaje, 'Error SIS', false);
        }
    } catch (e) {
        showValidationModal('Error al conectar con el servidor SIS', 'Error de Conexión', false);
    }
}

async function consultarSIS() {
    const dni_sis = document.getElementById('dni_sis').value;
    const captcha_sis = document.getElementById('captcha_sis').value;
    const btnValidar = document.getElementById('btn_validar_sis');
    
    if (!dni_sis || dni_sis.length !== 8) {
        showFieldError('dni_sis', 'Ingrese un DNI válido (8 dígitos)');
        showValidationModal('Por favor ingrese su DNI correctamente (8 dígitos) para validar en SIS.', 'Validación', false);
        return;
    }
    
    if (!captcha_sis) {
        showFieldError('captcha_sis', 'Ingrese el código Captcha');
        showValidationModal('Debe ingresar el código captcha de la imagen.', 'Validación', false);
        return;
    }
    
    btnValidar.disabled = true;
    btnValidar.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Validando...';
    
    try {
        const formData = new FormData();
        formData.append('dni', dni_sis);
        formData.append('captcha', captcha_sis);

        const response = await fetch('/Nueva_Pagina_HCaleta_2026/public/api/agendarcita/sis/validar', {
            method: 'POST',
            body: formData,
            credentials: 'same-origin'
        });
        
        const data = await response.json();
        
        if (data.activo) {
            if (data.multiples) {
                // Generar HTML para las opciones
                let html = '';
                data.seguros.forEach((seguro, index) => {
                    html += `
                        <div class="tw-bg-white tw-border tw-border-gray-200 hover:tw-border-blue-400 hover:tw-shadow-md tw-rounded-xl tw-p-4 tw-cursor-pointer tw-transition-all tw-duration-200 tw-group" onclick="seleccionarSeguroSis(${index})">
                            <div class="tw-flex tw-justify-between tw-items-center">
                                <div class="tw-text-left">
                                    <p class="tw-text-base tw-font-bold tw-text-gray-900 group-hover:tw-text-blue-700">${seguro.tipoSeguro}</p>
                                    <p class="tw-text-sm tw-text-gray-600 tw-mt-1"><i class="fa-regular fa-id-card tw-w-5"></i> Afiliación: <span class="tw-font-medium">${seguro.numeroAfiliacion}</span></p>
                                    <p class="tw-text-sm tw-text-gray-600 tw-mt-1"><i class="fa-regular fa-hospital tw-w-5"></i> Establecimiento: <span class="tw-font-medium">${seguro.establecimiento}</span></p>
                                </div>
                                <div class="tw-h-10 tw-w-10 tw-rounded-full tw-bg-gray-50 tw-flex tw-items-center tw-justify-center group-hover:tw-bg-blue-50 group-hover:tw-text-blue-600 tw-transition-colors">
                                    <i class="fa-solid fa-chevron-right tw-text-gray-400 group-hover:tw-text-blue-600"></i>
                                </div>
                            </div>
                        </div>
                    `;
                });
                document.getElementById('sis-options-container').innerHTML = html;
                window.sisSegurosTemp = data.seguros; // guardar temporalmente para uso de seleccionarSeguroSis
                window.sisDniTemp = dni_sis;
                document.getElementById('sisSelectionModal').style.display = 'block';
            } else {
                // Caso único o ya auto-seleccionado
                completarDatosSisYConsultarSigh(data, dni_sis);
            }
        } else {
            // Limpiar datos si no tiene SIS o está inactivo
            document.getElementById('nombres_sis').value = '';
            document.getElementById('afiliacion_sis').value = '';
            document.getElementById('tipo_seguro_sis').value = '';
            document.getElementById('establecimiento_sis').value = '';
            document.getElementById('historia_clinica_sis').value = '';
            document.getElementById('fecha_nacimiento_sis').value = '';
            document.getElementById('sexo_sis').value = '';
            document.getElementById('celular_sis').value = '';
            document.getElementById('correo_sis').value = '';
            
            // Deshabilitar botón Siguiente
            const btnNext = document.getElementById('btn_next_step2_sis');
            if(btnNext) {
                btnNext.disabled = true;
                btnNext.style.opacity = '0.5';
                btnNext.style.cursor = 'not-allowed';
            }

            const mensajeError = data.mensaje ? data.mensaje : 'Paciente no cuenta con el SIS activo o esta dado de baja';
            const tituloModal = (data.mensaje && data.mensaje.toLowerCase().includes('captcha')) ? 'Error de Validación' : 'SIS Inactivo';
            showValidationModal(mensajeError, tituloModal, false);
            reloadCaptchaSIS(); // regenerar captcha si falla
        }
    } catch (e) {
        showValidationModal('Error JS: ' + (e.message || e), 'Error', false);
        console.error("Error completo:", e);
        reloadCaptchaSIS();
    } finally {
        btnValidar.disabled = false;
        btnValidar.innerHTML = '<i class="fa-solid fa-shield-halved"></i> Validar SIS';
    }
}

async function consultarSIGH() {
    const dniInput = document.getElementById('dni');
    const dni = dniInput.value;

    if (!dni || dni.length !== 8) {
        showFieldError('dni', 'Ingrese un DNI válido (8 dígitos)');
        showValidationModal('Por favor ingrese su DNI correctamente (8 dígitos) para consultar.', 'Validación', false);
        return;
    }

    const btn = document.getElementById('btn_consultar_paciente');
    const originalText = btn.innerHTML;
    btn.innerHTML = '<i class="fa-solid fa-circle-notch fa-spin"></i>';
    btn.disabled = true;

    try {
        const formData = new FormData();
        formData.append('dni', dni);

        const res = await fetch('/Nueva_Pagina_HCaleta_2026/api/agendarcita/buscar-sigh', {
            method: 'POST',
            body: formData
        });
        const json = await res.json();

        if (json.success && json.data) {
            clearFieldErrors();
            const btnNext = document.getElementById('btn_next_step2');
            if (btnNext) {
                btnNext.disabled = false;
                btnNext.style.opacity = '1';
                btnNext.style.cursor = 'pointer';
            }
            if (json.data.Paciente) {
                document.getElementById('nombres').value = json.data.Paciente;
            }
            if (json.data.FechaNacimiento) {
                document.getElementById('fecha_nac').value = json.data.FechaNacimiento;
            }
            if (json.data.HistoriaClinica) {
                document.getElementById('historia_clinica').value = json.data.HistoriaClinica;
            }
            if (json.data.Sexo) {
                const selectSexo = document.getElementById('sexo');
                const valUpper = json.data.Sexo.toUpperCase().trim();
                let found = false;
                for (let i = 0; i < selectSexo.options.length; i++) {
                    if (selectSexo.options[i].value.toUpperCase() === valUpper) {
                        selectSexo.selectedIndex = i;
                        found = true;
                        break;
                    }
                }
                if (!found) {
                    selectSexo.add(new Option(json.data.Sexo, valUpper));
                    selectSexo.value = valUpper;
                }
            }
            if (json.data.Celular && json.data.Celular !== 'No registrado') {
                document.getElementById('celular').value = json.data.Celular;
            }
            if (json.data.CorreoElectronico && json.data.CorreoElectronico.trim() !== '') {
                document.getElementById('correo').value = json.data.CorreoElectronico;
            }
        } else {
            const btnNext = document.getElementById('btn_next_step2');
            if (btnNext) {
                btnNext.disabled = true;
                btnNext.style.opacity = '0.5';
                btnNext.style.cursor = 'not-allowed';
            }
            
            // Limpiar datos
            document.getElementById('nombres').value = '';
            document.getElementById('fecha_nac').value = '';
            document.getElementById('historia_clinica').value = '';
            document.getElementById('sexo').value = '';
            document.getElementById('celular').value = '';
            document.getElementById('correo').value = '';

            const msgNuevo = `<div style="text-align: left;">
                <ol style="padding-left: 20px; color: #4b5563; font-size: 15px; margin: 0; line-height: 1.8;">
                    <li>Debe acercase al Hospital La Caleta a la ventanilla de admisión para aperturar su Historia Clínica.</li>
                    <li>Solicitar su cita para la especialidad que requiera.</li>
                    <li>Dirigirse a caja y hacer pago por concepto de consulta.</li>
                    <li>Ir a consultorio de la especialidad requerida.</li>
                </ol>
                <div style="margin-top: 15px; padding: 10px; background-color: #eff6ff; border-radius: 4px;">
                    <p style="margin: 0; color: #1e3a8a; font-size: 14px; line-height: 1.5;">
                        <i class="fa-solid fa-circle-info" style="margin-right: 5px;"></i>
                        <strong>Nota:</strong> Una vez que ya tenga su historia clínica creada en el hospital, podrá reservar su cita a través de la página web en las próximas citas que tenga.
                    </p>
                </div>
            </div>`;
            showValidationModal(msgNuevo, 'PACIENTE NUEVO', true);
        }
    } catch (e) {
        console.error(e);
        showValidationModal('Error de conexión al consultar en SIGH.');
    } finally {
        btn.innerHTML = originalText;
        btn.disabled = false;
    }
}

function closeSisSelectionModal() {
    document.getElementById('sisSelectionModal').style.display = 'none';
}

function seleccionarSeguroSis(index) {
    if (window.sisSegurosTemp && window.sisSegurosTemp[index]) {
        closeSisSelectionModal();
        const seguro = window.sisSegurosTemp[index];
        const dni_sis = window.sisDniTemp;
        completarDatosSisYConsultarSigh(seguro, dni_sis);
    }
}

async function completarDatosSisYConsultarSigh(data, dni_sis) {
    document.getElementById('nombres_sis').value = data.nombres;
    document.getElementById('afiliacion_sis').value = data.numeroAfiliacion;
    document.getElementById('tipo_seguro_sis').value = data.tipoSeguro;
    document.getElementById('establecimiento_sis').value = data.establecimiento;
    
    // Consultar SIGH
    try {
        const sighData = new FormData();
        sighData.append('dni', dni_sis);
        const resSigh = await fetch('/Nueva_Pagina_HCaleta_2026/api/agendarcita/buscar-sigh', {
            method: 'POST',
            body: sighData
        });
        const jsonSigh = await resSigh.json();
        
        if (jsonSigh.success && jsonSigh.data) {
            if (jsonSigh.data.HistoriaClinica) {
                document.getElementById('historia_clinica_sis').value = jsonSigh.data.HistoriaClinica;
            }
            if (jsonSigh.data.FechaNacimiento) {
                document.getElementById('fecha_nacimiento_sis').value = jsonSigh.data.FechaNacimiento;
            }
            if (jsonSigh.data.Sexo) {
                const selectSexo = document.getElementById('sexo_sis');
                const valUpper = jsonSigh.data.Sexo.toUpperCase().trim();
                let found = false;
                for (let i = 0; i < selectSexo.options.length; i++) {
                    if (selectSexo.options[i].value.toUpperCase() === valUpper) {
                        selectSexo.selectedIndex = i;
                        found = true;
                        break;
                    }
                }
                if (!found) {
                    selectSexo.add(new Option(jsonSigh.data.Sexo, valUpper));
                    selectSexo.value = valUpper;
                }
            }
            if (jsonSigh.data.Celular && jsonSigh.data.Celular !== 'No registrado') {
                document.getElementById('celular_sis').value = jsonSigh.data.Celular;
            }
            if (jsonSigh.data.CorreoElectronico && jsonSigh.data.CorreoElectronico.trim() !== '') {
                document.getElementById('correo_sis').value = jsonSigh.data.CorreoElectronico;
            }
            
            // Habilitar siguiente paso
            const btnNext = document.getElementById('btn_next_step2_sis');
            if(btnNext) {
                btnNext.disabled = false;
                btnNext.style.opacity = '1';
                btnNext.style.cursor = 'pointer';
            }
        } else {
            // Paciente no existe en SIGH
            const msgNuevo = `<div style="text-align: left;">
                <ol style="padding-left: 20px; color: #4b5563; font-size: 15px; margin: 0; line-height: 1.8;">
                    <li>Debe acercase al Hospital La Caleta a la ventanilla de admisión para aperturar su Historia Clínica.</li>
                    <li>Contar con tu DNI y una hoja de referencia médica emitida por tu centro de salud.</li>
                    <li>Solicitar su cita para la especialidad que requiera.</li>
                    <li>Ir a consultorio de la especialidad requerida.</li>
                </ol>
                <div style="margin-top: 15px; padding: 10px; background-color: #eff6ff; border-radius: 4px;">
                    <p style="margin: 0; color: #1e3a8a; font-size: 14px; line-height: 1.5;">
                        <i class="fa-solid fa-circle-info" style="margin-right: 5px;"></i>
                        <strong>Nota:</strong> Una vez que ya tenga su historia clínica creada en el hospital, podrá reservar su cita a través de la página web en las próximas citas que tenga.
                    </p>
                </div>
            </div>`;
            showValidationModal(msgNuevo, 'PACIENTE NUEVO SIS', true);
            
            // Deshabilitar botón de siguiente paso
            const btnNext = document.getElementById('btn_next_step2_sis');
            if(btnNext) {
                btnNext.disabled = true;
                btnNext.style.opacity = '0.5';
                btnNext.style.cursor = 'not-allowed';
            }
        }
    } catch (errorSigh) {
        console.error("Error consultando SIGH:", errorSigh);
    }
}