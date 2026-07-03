function showValidationModal(message) {
    document.getElementById('modal-message').innerText = message;
    document.getElementById('validation-modal').classList.remove('tw-hidden');
}

function closeValidationModal() {
    document.getElementById('validation-modal').classList.add('tw-hidden');
}

function toggleTutorSection() {
    const checkbox = document.getElementById('chk-menor-edad');
    const section = document.getElementById('section-tutor');
    if (checkbox.checked) {
        section.classList.add('show');
    } else {
        section.classList.remove('show');
    }
}

function switchTab(tabName) {
    document.querySelectorAll('.rec-tab-btn').forEach(btn => btn.classList.remove('active'));
    event.currentTarget.classList.add('active');

    document.getElementById('tab-registrar').style.display = 'none';
    document.getElementById('tab-consultar').style.display = 'none';

    document.getElementById('tab-' + tabName).style.display = 'block';
}

function validateStep(step) {
    let fields = [];

    if (step === 1) {
        fields = [{
            id: 'nombres',
            msg: 'El campo Nombres y Apellidos es obligatorio.'
        },
        {
            id: 'numero_documento',
            msg: 'El Número de Documento es obligatorio.',
            type: 'documento',
            selectSelector: '#tipo_documento'
        },
        {
            id: 'domicilio',
            msg: 'El Domicilio Completo es obligatorio.'
        },
        {
            id: 'telefono',
            msg: 'El Teléfono / Celular es obligatorio.'
        },
        {
            id: 'correo',
            msg: 'El Correo Electrónico es obligatorio.',
            type: 'email'
        }
        ];
        if (document.getElementById('chk-menor-edad').checked) {
            fields.push({
                id: 'tutor_nombres',
                msg: 'El Nombre del Representante Legal es obligatorio si el reclamante es menor de edad.'
            }, {
                id: 'tutor_numero_documento',
                msg: 'El Documento del Representante Legal es obligatorio.',
                type: 'documento',
                selectSelector: 'select[name="tutor_tipo_documento"]'
            });
        }
    } else if (step === 2) {
        fields = [{
            id: 'area_servicio',
            msg: 'Debe seleccionar el Área o Servicio donde ocurrió el inconveniente.'
        },
        {
            id: 'fecha_inconveniente',
            msg: 'La Fecha del inconveniente es obligatoria.'
        }
        ];
    }

    for (let i = 0; i < fields.length; i++) {
        const field = fields[i];
        const el = document.getElementById(field.id);
        if (el) {
            if (!el.value.trim()) {
                el.classList.add('error');
                if (el.nextElementSibling && el.nextElementSibling.classList.contains('rec-error-msg')) el.nextElementSibling.style.display = 'block';
                showValidationModal(field.msg);
                el.focus();
                return false;
            }

            if (field.type === 'email') {
                const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (!re.test(el.value)) {
                    el.classList.add('error');
                    if (el.nextElementSibling && el.nextElementSibling.classList.contains('rec-error-msg')) {
                        el.nextElementSibling.innerText = "Correo inválido";
                        el.nextElementSibling.style.display = 'block';
                    }
                    showValidationModal("Por favor ingrese un correo electrónico válido.");
                    el.focus();
                    return false;
                }
            }

            if (field.type === 'documento') {
                const selectEl = document.querySelector(field.selectSelector);
                const tipo = selectEl ? selectEl.value : '';
                let requiredLength = 0;
                if (tipo === 'DNI') requiredLength = 8;
                else if (tipo === 'CE') requiredLength = 12;
                else if (tipo === 'PASAPORTE') requiredLength = 12;
                else if (tipo === 'CEDULA') requiredLength = 10;

                if (requiredLength > 0 && el.value.length !== requiredLength) {
                    el.classList.add('error');
                    const msgError = `El ${tipo} requiere exactamente ${requiredLength} dígitos.`;
                    if (el.nextElementSibling && el.nextElementSibling.classList.contains('rec-error-msg')) {
                        el.nextElementSibling.innerText = msgError;
                        el.nextElementSibling.style.display = 'block';
                    }
                    showValidationModal(msgError);
                    el.focus();
                    return false;
                }
            }
        }
    }

    return true;
}

document.addEventListener('DOMContentLoaded', () => {
    const selects = [
        { select: document.getElementById('tipo_documento'), input: document.getElementById('numero_documento') },
        { select: document.querySelector('select[name="tutor_tipo_documento"]'), input: document.getElementById('tutor_numero_documento') }
    ];
    selects.forEach(pair => {
        if (pair.select && pair.input) {
            const updateValidation = () => {
                const tipo = pair.select.value;
                let maxLength = 8;
                let msg = '';
                switch (tipo) {
                    case 'DNI': maxLength = 8; break;
                    case 'CE': maxLength = 12; break;
                    case 'PASAPORTE': maxLength = 12; break;
                    case 'CEDULA': maxLength = 10; break;
                }
                pair.input.setAttribute('maxlength', maxLength);

                pair.input.addEventListener('input', function () {
                    this.value = this.value.replace(/[^a-zA-Z0-9]/g, '');
                });
            };
            pair.select.addEventListener('change', () => {
                pair.input.value = '';
                pair.input.classList.remove('error');
                if (pair.input.nextElementSibling && pair.input.nextElementSibling.classList.contains('rec-error-msg')) {
                    pair.input.nextElementSibling.style.display = 'none';
                }
                updateValidation();
                pair.input.focus();
            });
            updateValidation();
        }
    });
});

// Live remove errors
document.querySelectorAll('.rec-input, .rec-select, .rec-textarea').forEach(el => {
    el.addEventListener('input', () => {
        el.classList.remove('error');
        if (el.nextElementSibling && el.nextElementSibling.classList.contains('rec-error-msg')) {
            el.nextElementSibling.style.display = 'none';
        }
    });
});

function nextStep(step) {
    const currentStep = step - 1;
    if (!validateStep(currentStep)) return;

    document.querySelectorAll('.rec-step-content').forEach(el => el.classList.remove('active'));
    document.getElementById('step-' + step).classList.add('active');
    updateIndicators(step);
}

function prevStep(step) {
    document.querySelectorAll('.rec-step-content').forEach(el => el.classList.remove('active'));
    document.getElementById('step-' + step).classList.add('active');
    updateIndicators(step);
}

function updateIndicators(currentStep) {
    document.querySelectorAll('.rec-step').forEach((el, index) => {
        let stepNum = index + 1;
        el.classList.remove('active', 'completed');
        if (stepNum < currentStep) {
            el.classList.add('completed');
        } else if (stepNum === currentStep) {
            el.classList.add('active');
        }
    });
}

async function submitForm() {
    // Validate Step 3 fields
    const fields = [{
        id: 'detalle_hechos',
        msg: 'Debe detallar los hechos disconformes de su reclamo.'
    },
    {
        id: 'pedido_solicitud',
        msg: 'Debe especificar el pedido o solicitud concreta.'
    }
    ];

    for (let i = 0; i < fields.length; i++) {
        const field = fields[i];
        const el = document.getElementById(field.id);
        if (el && !el.value.trim()) {
            el.classList.add('error');
            if (el.nextElementSibling && el.nextElementSibling.classList.contains('rec-error-msg')) el.nextElementSibling.style.display = 'block';
            showValidationModal(field.msg);
            el.focus();
            return;
        }
    }

    const chkDatos = document.getElementById('chk-datos');
    const errorDatos = document.getElementById('error-datos');
    if (!chkDatos.checked) {
        errorDatos.style.display = 'block';
        showValidationModal("Para continuar, debe autorizar el tratamiento de sus datos personales conforme a la Ley N° 29733.");
        chkDatos.focus();
        return;
    } else {
        errorDatos.style.display = 'none';
    }

    const btn = document.getElementById('btn-submit');
    btn.innerHTML = '<i class="fa-solid fa-circle-notch fa-spin"></i> Enviando...';
    btn.disabled = true;

    const form = document.getElementById('form-reclamacion');
    const formData = new FormData(form);

    try {
        const res = await fetch('/Nueva_Pagina_HCaleta_2026/public/api/reclamaciones/guardar', {
            method: 'POST',
            body: formData
        });
        const data = await res.json();

        if (data.success) {
            document.getElementById('stepper').style.display = 'none';
            document.querySelectorAll('.rec-step-content').forEach(el => el.classList.remove('active'));

            document.getElementById('res-codigo').innerText = data.codigo;
            document.getElementById('res-fecha').innerText = data.fecha;
            document.getElementById('res-tipo').innerText = data.tipo;
            document.getElementById('res-usuario').innerText = data.nombres;
            document.getElementById('res-documento').innerText = data.numero_documento;
            document.getElementById('res-correo').innerText = data.correo;

            document.getElementById('step-success').classList.add('active');
        } else {
            alert('Error: ' + data.message);
        }
    } catch (e) {
        alert('Error al enviar el reclamo. Intente nuevamente.');
    } finally {
        btn.innerHTML = 'Enviar Reclamación <i class="fa-solid fa-paper-plane"></i>';
        btn.disabled = false;
    }
}

function resetForm() {
    document.getElementById('form-reclamacion').reset();
    toggleTutorSection();
    document.getElementById('stepper').style.display = 'flex';
    nextStep(1);
}

async function consultarEstado(e) {
    e.preventDefault();

    const elCodigo = document.getElementById('con-codigo');
    if (!elCodigo.value.trim()) {
        elCodigo.classList.add('error');
        if (elCodigo.nextElementSibling && elCodigo.nextElementSibling.classList.contains('rec-error-msg')) elCodigo.nextElementSibling.style.display = 'block';
        showValidationModal("El Código de Reclamación es obligatorio para consultar el estado.");
        elCodigo.focus();
        return;
    }

    const elDocumento = document.getElementById('con-documento');
    if (!elDocumento.value.trim()) {
        elDocumento.classList.add('error');
        if (elDocumento.nextElementSibling && elDocumento.nextElementSibling.classList.contains('rec-error-msg')) elDocumento.nextElementSibling.style.display = 'block';
        showValidationModal("El Número de Documento es obligatorio para verificar su identidad.");
        elDocumento.focus();
        return;
    }
    
    if (elDocumento.value.trim().length !== 8) {
        elDocumento.classList.add('error');
        if (elDocumento.nextElementSibling && elDocumento.nextElementSibling.classList.contains('rec-error-msg')) {
            elDocumento.nextElementSibling.innerText = "Debe tener 8 dígitos";
            elDocumento.nextElementSibling.style.display = 'block';
        }
        showValidationModal("El Número de Documento debe tener exactamente 8 dígitos.");
        elDocumento.focus();
        return;
    }

    const codigo = elCodigo.value.trim();
    const documento = elDocumento.value.trim();
    const btn = document.getElementById('btn-consultar');
    
    btn.disabled = true;

    document.getElementById('consultarResultado').style.display = 'none';
    document.getElementById('loading_container_consulta').style.display = 'block';

    const formData = new FormData();
    formData.append('codigo', codigo);
    formData.append('documento', documento);

    try {
        const res = await fetch('/Nueva_Pagina_HCaleta_2026/public/api/reclamaciones/consultar', {
            method: 'POST',
            body: formData
        });
        const data = await res.json();

        btn.disabled = false;
        document.getElementById('loading_container_consulta').style.display = 'none';

        if (data.success) {
            const estado = data.data.estado;
            document.getElementById('res_estado_badge').innerHTML = estado + ' <i class="fa-regular fa-clock" style="font-size: 16px;"></i>';
            
            // Helper function to split date
            const splitDate = (dateStr) => {
                if (!dateStr) return { date: '', time: '' };
                const parts = dateStr.split(' ');
                return { date: parts[0], time: parts[1] || '' };
            };

            const fReg = splitDate(data.data.fecha_registro);
            document.getElementById('res_fecha_registro_box').innerText = fReg.date;
            document.getElementById('res_hora_registro_box').innerText = fReg.time;
            document.getElementById('step1_badge').style.display = 'block';

            const fRev = splitDate(data.data.fecha_revision);
            if (fRev.date) document.getElementById('res_fecha_revision_box').innerHTML = 'Desde ' + fRev.date + '<br>' + fRev.time;
            
            const fEva = splitDate(data.data.fecha_evaluacion);
            if (fEva.date) document.getElementById('res_fecha_evaluacion_box').innerHTML = 'Desde ' + fEva.date + '<br>' + fEva.time;

            const fRes = splitDate(data.data.fecha_resolucion);
            if (fRes.date) document.getElementById('res_fecha_resolucion_box').innerHTML = 'Desde ' + fRes.date + '<br>' + fRes.time;

            // Reset all icons and badges
            for(let i=1; i<=4; i++) {
                const icon = document.getElementById('step' + i + '_icon');
                if(icon) {
                    icon.style.background = 'white';
                    icon.style.borderColor = '#cbd5e1';
                    icon.style.color = 'transparent';
                    icon.innerHTML = '';
                    icon.style.outlineColor = 'transparent';
                }
                const title = document.getElementById('step' + i + '_title');
                if(title) title.style.color = '#334155';
                
                if(i > 1) {
                    const badge = document.getElementById('step' + i + '_badge');
                    if(badge) {
                        badge.style.display = 'none';
                        badge.style.background = '#fff7ed';
                        badge.style.borderColor = '#ffedd5';
                        const badgeTitle = document.getElementById('step' + i + '_badge_title');
                        if (badgeTitle) {
                            badgeTitle.style.color = '#ea580c';
                            badgeTitle.innerText = 'Actual';
                        }
                        const boxId = i === 2 ? 'res_fecha_revision_box' : (i === 3 ? 'res_fecha_evaluacion_box' : 'res_fecha_resolucion_box');
                        const box = document.getElementById(boxId);
                        if (box) box.style.color = '#ea580c';
                    }
                }
            }
            
            const resolucionBox = document.getElementById('resolucion_texto_box');
            if(resolucionBox) resolucionBox.style.display = 'none';

            let currentStep = 1;
            if (estado === 'EN REVISION') currentStep = 2;
            else if (estado === 'EVALUACION') currentStep = 3;
            else if (estado === 'RESUELTA') currentStep = 4;

            // Animate progress line
            const progressLine = document.getElementById('timeline_line_progress');
            if(progressLine) {
                // 1 -> 0%, 2 -> 33%, 3 -> 66%, 4 -> 100%
                progressLine.style.height = ((currentStep - 1) * 33.33) + '%';
            }

            // Fill completed and active steps
            for(let i=1; i<=4; i++) {
                const icon = document.getElementById('step' + i + '_icon');
                const title = document.getElementById('step' + i + '_title');
                const badge = document.getElementById('step' + i + '_badge');
                
                if (i < currentStep) {
                    // Completed step
                    if(icon) {
                        icon.style.background = '#22c55e';
                        icon.style.borderColor = 'white';
                        icon.style.borderWidth = '4px';
                        icon.style.outlineColor = '#22c55e';
                        icon.style.color = 'white';
                        icon.innerHTML = '<i class="fa-solid fa-check" style="font-size: 12px;"></i>';
                    }
                    if(title) title.style.color = '#16a34a';
                    if(badge && i > 1) {
                        badge.style.display = 'block';
                        badge.style.background = '#f0fdf4';
                        badge.style.borderColor = '#bbf7d0';
                        const badgeTitle = document.getElementById('step' + i + '_badge_title');
                        if(badgeTitle) {
                            badgeTitle.innerText = 'Completado';
                            badgeTitle.style.color = '#166534';
                        }
                        const boxId = i === 2 ? 'res_fecha_revision_box' : (i === 3 ? 'res_fecha_evaluacion_box' : 'res_fecha_resolucion_box');
                        const box = document.getElementById(boxId);
                        if(box) box.style.color = '#166534';
                    }
                } else if (i === currentStep) {
                    // Active step
                    if(icon) {
                        if(estado === 'RESUELTA') {
                            // If resolved, last step is also green
                            icon.style.background = '#22c55e';
                            icon.style.borderColor = 'white';
                            icon.style.borderWidth = '4px';
                            icon.style.outlineColor = '#22c55e';
                            icon.style.color = 'white';
                            icon.innerHTML = '<i class="fa-solid fa-check" style="font-size: 12px;"></i>';
                            if(title) title.style.color = '#16a34a';
                            if(badge) {
                                badge.style.display = 'block';
                                badge.style.background = '#f0fdf4';
                                badge.style.borderColor = '#bbf7d0';
                                const badgeTitle = document.getElementById('step' + i + '_badge_title');
                                if(badgeTitle) {
                                    badgeTitle.innerText = 'Resuelto';
                                    badgeTitle.style.color = '#166534';
                                }
                                const boxId = i === 2 ? 'res_fecha_revision_box' : (i === 3 ? 'res_fecha_evaluacion_box' : 'res_fecha_resolucion_box');
                                const box = document.getElementById(boxId);
                                if(box) box.style.color = '#166534';
                            }
                        } else {
                            // Orange active
                            icon.style.background = '#f97316';
                            icon.style.borderColor = 'white';
                            icon.style.borderWidth = '4px';
                            icon.style.outlineColor = '#f97316';
                            icon.style.color = 'white';
                            icon.innerHTML = '<i class="fa-regular fa-clock" style="font-size: 14px;"></i>';
                            if(title) title.style.color = '#ea580c';
                            if(badge && i > 1) badge.style.display = 'block';
                        }
                    }
                }
            }

            // Show resolucion texto if resuelta
            if (estado === 'RESUELTA' && data.data.respuesta_resolucion) {
                if(resolucionBox) {
                    resolucionBox.style.display = 'block';
                    document.getElementById('resolucion_texto_content').innerText = data.data.respuesta_resolucion;
                    
                    const pdfContainer = document.getElementById('resolucion_pdf_container');
                    const pdfBtn = document.getElementById('resolucion_pdf_btn');
                    if(data.data.ruta_pdf_resolucion) {
                        pdfContainer.style.display = 'block';
                        pdfBtn.href = data.data.ruta_pdf_resolucion;
                    } else {
                        pdfContainer.style.display = 'none';
                    }
                }
            }

            document.getElementById('consultarResultado').style.display = 'block';
            const alerta = document.getElementById('alerta_informativa_consulta');
            if(alerta) alerta.style.display = 'none';
            window.scrollTo({
                top: document.getElementById('consultarResultado').offsetTop,
                behavior: 'smooth'
            });
        } else {
            showValidationModal(data.message || 'No se encontró la reclamación.');
        }
    } catch (e) {
        btn.disabled = false;
        document.getElementById('loading_container_consulta').style.display = 'none';
        showValidationModal('Ocurrió un error al consultar. Intente nuevamente.');
        console.error(e);
    }
}

function ocultarResultadoConsulta() {
    document.getElementById('consultarResultado').style.display = 'none';
    const alerta = document.getElementById('alerta_informativa_consulta');
    if(alerta) alerta.style.display = 'block';
    document.getElementById('con-codigo').value = '';
    document.getElementById('con-documento').value = '';
    document.getElementById('con-codigo').focus();
    window.scrollTo({
        top: document.getElementById('form-consultar').offsetTop,
        behavior: 'smooth'
    });
}

// Navegación con Enter
document.addEventListener('keydown', function(e) {
    if (e.key === 'Enter') {
        const activeId = document.activeElement.id;

        const seq = {
            'nombres': 'numero_documento',
            'numero_documento': 'domicilio',
            'domicilio': 'telefono',
            'telefono': 'correo',
            
            'tutor_nombres': 'tutor_numero_documento',
            'tutor_numero_documento': 'tutor_correo',
            'tutor_correo': 'tutor_telefono',
            'tutor_telefono': 'tutor_domicilio',
            
            'area_servicio': 'fecha_inconveniente',
            'fecha_inconveniente': 'personal_involucrado',
            
            'con-codigo': 'con-documento'
        };

        if (seq[activeId]) {
            e.preventDefault();
            const nextEl = document.getElementById(seq[activeId]);
            if (nextEl) nextEl.focus();
        } else if (activeId === 'correo') {
            e.preventDefault();
            const chk = document.getElementById('chk-menor-edad');
            if (chk && chk.checked) {
                document.getElementById('tutor_nombres').focus();
            } else {
                const btn = document.querySelector('#step-1 .rec-btn-primary');
                if (btn) btn.click();
            }
        } else if (activeId === 'tutor_domicilio') {
            e.preventDefault();
            const btn = document.querySelector('#step-1 .rec-btn-primary');
            if (btn) btn.click();
        } else if (activeId === 'personal_involucrado') {
            e.preventDefault();
            const btn = document.querySelector('#step-2 .rec-btn-primary');
            if (btn) btn.click();
        } else if (activeId === 'con-documento') {
            e.preventDefault();
            const btn = document.getElementById('btn-consultar');
            if (btn) btn.click();
        }
    }
});

// Inicialización de Select2 cuando el documento esté listo
document.addEventListener('DOMContentLoaded', function () {
    if (typeof $ !== 'undefined') {
        $('#area_servicio').select2({
            placeholder: "Seleccione...",
            allowClear: true,
            width: '100%'
        });

        // Integración con validación para quitar error al cambiar
        $('#area_servicio').on('change', function() {
            this.classList.remove('has-error');
            const errorElement = this.nextElementSibling;
            if (errorElement && errorElement.classList.contains('rec-error-msg')) {
                errorElement.style.display = 'none';
            }
        });
    }
});