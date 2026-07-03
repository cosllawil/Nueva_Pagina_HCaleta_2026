<?php include 'partials/header.php'; ?>

<!-- Select2 CSS (Buscador en combo) -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

<!-- Archivo CSS exclusivo para esta vista -->
<link rel="stylesheet" href="/Nueva_Pagina_HCaleta_2026/public/assets/css/agendarcita.css?v=<?php echo time(); ?>">
<link rel="stylesheet" href="/Nueva_Pagina_HCaleta_2026/public/assets/css/consultacita.css?v=<?php echo time(); ?>">

<section class="agendarcita-section">
    <!-- Banner Cabecera -->
    <div class="agendarcita-banner-container">
        <div class="agendarcita-banner">
            <!-- Icono de calendario -->
            <i class="fa-solid fa-calendar-plus agendarcita-banner-icon"></i>

            <div class="agendarcita-banner-content">
                <h1 class="agendarcita-banner-title">
                    <i class="fa-solid fa-calendar-plus" style="margin-right: 8px;"></i> Agendar Cita
                </h1>
                <p class="agendarcita-banner-text">
                    Acceda a nuestros servicios médicos programando su cita de manera rápida, segura y desde la comodidad de su hogar.
                </p>
            </div>
        </div>
    </div>

    <!-- Contenedor Principal -->
    <div class="container">
        <div class="wizard-container" id="wizardContainer" style="padding-top: 40px;">

            <!-- Tabs de Navegación -->
            <div class="page-tabs" style="margin-top: 0;">
                <div class="page-tabs-inner">
                    <button type="button" class="page-tab-btn active" onclick="switchTab('agendar')">
                        Agendar Cita
                    </button>
                    <button type="button" class="page-tab-btn" onclick="switchTab('consultar')">
                        Consultar Estado
                    </button>
                </div>
            </div>

            <!-- Progress Bar -->
            <div id="tab-agendar" style="display: block; padding: 0 20px; box-sizing: border-box;">
                <div class="wizard-progress-bar">
                    <div class="progress-line"></div>
                    <div class="step-wrapper">
                        <div class="progress-step active" data-step="1">1</div>
                        <span class="step-label">Atención</span>
                    </div>
                    <div class="step-wrapper">
                        <div class="progress-step" data-step="2">2</div>
                        <span class="step-label">Paciente</span>
                    </div>
                    <div class="step-wrapper">
                        <div class="progress-step" data-step="3">3</div>
                        <span class="step-label">Especialidad</span>
                    </div>
                    <div class="step-wrapper">
                        <div class="progress-step" data-step="4" id="label_step_4">4</div>
                        <span class="step-label" id="text_step_4">Detalle</span>
                    </div>
                    <div class="step-wrapper">
                        <div class="progress-step" data-step="5" id="label_step_5">5</div>
                        <span class="step-label" id="text_step_5">Fecha</span>
                    </div>
                    <div class="step-wrapper" id="step_particular_6">
                        <div class="progress-step" data-step="6">6</div>
                        <span class="step-label">Hora</span>
                    </div>
                    <div class="step-wrapper" id="step_particular_7" style="display: none;">
                        <div class="progress-step" data-step="7">7</div>
                        <span class="step-label">Resumen</span>
                    </div>
                    <div class="step-wrapper" id="step_particular_8" style="display: none;">
                        <div class="progress-step" data-step="8">8</div>
                        <span class="step-label">Éxito</span>
                    </div>
                </div>

                <div class="wizard-content-wrapper">

                    <!-- PASO 1: Tipo de atención -->
                    <div class="wizard-step active" id="step1">
                        <h2 class="step-title" style="color: #1e3a8a; font-weight: 900; letter-spacing: -0.5px;">PASO 1: TIPO DE ATENCIÓN</h2>
                        <p class="step-desc">Seleccione cómo desea atenderse</p>

                        <div class="options-grid">
                            <label class="option-card" id="card_sis">
                                <input type="radio" name="tipo_atencion" value="sis" class="hidden-radio">
                                <div class="option-content">
                                    <i class="fa-solid fa-hospital-user" style="font-size: 2.5rem; margin-bottom: 10px; color: #0d6efd;"></i>
                                    <h3 class="text-blue-800 font-bold">SIS</h3>
                                    <p class="text-gray-500 text-sm text-center">Atención por el Seguro Integral de Salud</p>
                                </div>
                            </label>

                            <label class="option-card" id="card_particular">
                                <input type="radio" name="tipo_atencion" value="particular" class="hidden-radio">
                                <div class="option-content">
                                    <i class="fa-solid fa-user-doctor" style="font-size: 2.5rem; margin-bottom: 10px; color: #16a34a;"></i>
                                    <h3 class="text-green-800 font-bold">PARTICULAR</h3>
                                    <p class="text-gray-500 text-sm text-center">Consulta Médica Particular Programada</p>
                                </div>
                            </label>
                        </div>
                        <div class="step-footer">
                            <button type="button" class="btn-next" onclick="nextStep(2)">Siguiente Paso <i class="fa-solid fa-arrow-right arrow-icon"></i></button>
                        </div>
                    </div>

                    <!-- PASO 2: Datos personales (PARTICULAR) -->
                    <div class="wizard-step" id="step2_particular">
                        <h2 class="step-title" style="color: #1e3a8a; font-weight: 900; letter-spacing: -0.5px;">PASO 2: DATOS PERSONALES (PARTICULAR)</h2>
                        <p class="step-desc">Por favor ingrese sus datos personales de contacto para su atención.</p>

                        <div class="form-grid">
                            <div class="form-group">
                                <label>DNI</label>
                                <div style="display: flex;">
                                    <input type="text" id="dni" maxlength="8" autocomplete="off" oninput="this.value = this.value.replace(/[^0-9]/g, '');" style="flex: 1; border-top-right-radius: 0; border-bottom-right-radius: 0;">
                                    <button type="button" id="btn_consultar_paciente" onclick="consultarPaciente()" style="background: #1e3a8a; color: white; border: 1px solid #1e3a8a; border-top-left-radius: 0; border-bottom-left-radius: 0; border-top-right-radius: 6px; border-bottom-right-radius: 6px; padding: 0 16px; cursor: pointer; font-weight: 600; display: flex; align-items: center; gap: 6px; transition: background 0.3s;" onmouseover="this.style.background='#1e40af'" onmouseout="this.style.background='#1e3a8a'">
                                        <i class="fa-solid fa-magnifying-glass"></i> Consultar
                                    </button>
                                </div>
                            </div>
                            <div class="form-group">
                                <label>Fecha de nacimiento</label>
                                <input type="date" id="fecha_nac" autocomplete="off">
                            </div>
                            <div class="form-group full-width">
                                <label>Apellidos y Nombres</label>
                                <input type="text" id="nombres" readonly="readonly" style="background:#FFFFFF" autocomplete="off" oninput="this.value = this.value.replace(/[^a-zA-ZáéíóúÁÉÍÓÚñÑ\s]/g, '');">
                            </div>
                            <div class="form-group">
                                <label>Historia Clínica</label>
                                <input type="text" readonly="readonly" style="background:#FFFFFF" id="historia_clinica">
                            </div>
                            <div class="form-group">
                                <label>Sexo</label>
                                <select id="sexo" class="form-select">
                                    <option value="">Seleccione...</option>
                                    <option value="MASCULINO">MASCULINO</option>
                                    <option value="FEMENINO">FEMENINO</option>
                                </select>
                            </div>
                            <div class="form-group full-width" style="margin-bottom: 0;">
                                <div class="tw-grid tw-grid-cols-1 sm:tw-grid-cols-3 tw-gap-5">
                                    <div class="form-group sm:tw-col-span-1" style="margin-bottom: 0;">
                                        <label>Celular</label>
                                        <input type="text" id="celular" maxlength="9" autocomplete="off" oninput="this.value = this.value.replace(/[^0-9]/g, '');">
                                    </div>
                                    <div class="form-group sm:tw-col-span-2" style="margin-bottom: 0;">
                                        <label>Correo electrónico</label>
                                        <input type="email" id="correo" autocomplete="new-password">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="step-footer split">
                            <button type="button" class="btn-prev" onclick="prevStep(1)"><i class="fa-solid fa-arrow-left arrow-icon"></i> Volver</button>
                            <button type="button" id="btn_next_step2" class="btn-next" onclick="nextStep(3)" disabled style="opacity: 0.5; cursor: not-allowed;">Siguiente Paso <i class="fa-solid fa-arrow-right arrow-icon"></i></button>
                        </div>
                    </div>

                    <!-- PASO 2: Datos personales (SIS) -->
                    <div class="wizard-step" id="step2_sis">
                        <h2 class="step-title" style="color: #1e3a8a; font-weight: 900; letter-spacing: -0.5px;">PASO 2: VERIFICACIÓN SIS</h2>
                        <p class="step-desc">Ingrese su DNI para consultar sus datos en el SIS.</p>

                        <div class="form-grid">


                            <!-- Fila 1: DNI y Nombres -->
                            <div class="form-group full-width" style="margin-bottom: 12px; display: flex; flex-direction: row; gap: 20px; flex-wrap: wrap; align-items: flex-end;">

                                <div id="dni_sis_column" style="flex: 1; min-width: 300px; max-width: 350px;">
                                    <label style="font-weight: 700; color: #64748b; font-size: 13px; text-transform: uppercase; margin-bottom: 8px; display: block;">DNI del paciente</label>
                                    <div style="display: flex; width: 100%;">
                                        <input type="text" id="dni_sis" class="sis-input-clean sis-input-joined" maxlength="8" autocomplete="off" oninput="this.value = this.value.replace(/[^0-9]/g, '');" style="flex: 1;">
                                        <button type="button" id="btn_validar_sis" class="sis-btn-validar sis-btn-joined" onclick="consultarSIS()">
                                            <i class="fa-solid fa-shield-halved"></i> Validar SIS
                                        </button>
                                    </div>
                                </div>

                                <div style="flex: 2; min-width: 250px;">
                                    <label style="font-weight: 700; color: #64748b; font-size: 13px; text-transform: uppercase; margin-bottom: 8px; display: block;">Apellidos y Nombres</label>
                                    <input type="text" id="nombres_sis" readonly="readonly" style="background:#FFFFFF; width: 100%;" class="sis-input-clean">
                                </div>
                            </div>

                            <!-- Fila 2: Captcha -->
                            <div class="form-group full-width sis-captcha-box">
                                <div style="display: flex; gap: 40px; align-items: flex-end; flex-wrap: wrap;">

                                    <!-- Captcha Imagen y Boton de actualizar -->
                                    <div style="display: flex; gap: 16px; align-items: center;">
                                        <div>
                                            <label style="font-weight: 700; color: #64748b; font-size: 13px; text-transform: uppercase; margin-bottom: 8px; display: block; text-align: center;">Captcha</label>
                                            <div id="captcha_container_sis" style="height: 42px; width: 140px; display: flex; align-items: center; justify-content: center; overflow: hidden;">
                                                <!-- Captcha image will go here -->
                                            </div>
                                        </div>
                                        <a href="#" onclick="reloadCaptchaSIS(); return false;" class="text-blue-600 hover:text-blue-800 transition-colors" style="font-size: 13px; font-weight: 500; text-decoration: none; display: flex; align-items: center; gap: 6px; margin-top: 24px;">
                                            <i class="fa-solid fa-arrows-rotate"></i> Actualizar código
                                        </a>
                                    </div>

                                    <!-- Captcha Input -->
                                    <div id="captcha_sis_column" style="flex: 1; min-width: 250px; position: relative;">
                                        <label style="font-weight: 700; color: #64748b; font-size: 13px; text-transform: uppercase; margin-bottom: 8px; display: block;">Escriba el código captcha</label>
                                        <input type="text" id="captcha_sis" autocomplete="off" style="width: 100%; height: 45px; padding: 10px 15px; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 14px; outline: none; transition: border 0.3s; text-transform: uppercase;" onfocus="this.style.borderColor='#3b82f6'" onblur="if(!this.classList.contains('error')) this.style.borderColor='#e2e8f0'">
                                    </div>
                                </div>
                            </div>


                            <div class="form-group full-width">
                                <label>Establecimiento (Centro de Salud)</label>
                                <input type="text" id="establecimiento_sis" readonly="readonly" style="background:#FFFFFF">
                            </div>
                            <div class="form-group full-width" style="display: flex; flex-direction: row; gap: 20px; flex-wrap: wrap;">
                                <div style="flex: 1; min-width: 150px;">
                                    <label>Nº Afiliación</label>
                                    <input type="text" id="afiliacion_sis" readonly="readonly" style="background:#FFFFFF; width: 100%;">
                                </div>
                                <div style="flex: 1; min-width: 150px;">
                                    <label>Tipo Seguro</label>
                                    <input type="text" id="tipo_seguro_sis" readonly="readonly" style="background:#FFFFFF; width: 100%;">
                                </div>
                            </div>

                            <div class="form-group full-width" style="display: flex; flex-direction: row; gap: 20px; flex-wrap: wrap;">
                                <div style="flex: 2; min-width: 200px;">
                                    <label>Historia Clínica</label>
                                    <input type="text" id="historia_clinica_sis" readonly="readonly" style="background:#FFFFFF;width: 100%;">
                                </div>
                                <div style="flex: 1.2; min-width: 130px;">
                                    <label>Fecha de Nacimiento</label>
                                    <input type="date" id="fecha_nacimiento_sis" style="width: 100%;">
                                </div>
                                <div style="flex: 0.8; min-width: 100px;">
                                    <label>Sexo</label>
                                    <select id="sexo_sis" class="form-select">
                                        <option value="">Seleccione...</option>
                                        <option value="M">Masculino</option>
                                        <option value="F">Femenino</option>
                                    </select>
                                </div>
                            </div>

                            <div class="form-group full-width" style="display: flex; flex-direction: row; gap: 20px; flex-wrap: wrap;">
                                <div style="flex: 1; min-width: 150px;">
                                    <label>Celular</label>
                                    <input type="text" id="celular_sis" style="width: 100%;">
                                </div>
                                <div style="flex: 2; min-width: 250px;">
                                    <label>Correo electrónico</label>
                                    <input type="email" id="correo_sis" style="width: 100%;">
                                </div>
                            </div>

                        </div>
                        <div class="step-footer split">
                            <button type="button" class="btn-prev" onclick="prevStep(1)"><i class="fa-solid fa-arrow-left arrow-icon"></i> Volver</button>
                            <button type="button" id="btn_next_step2_sis" class="btn-next" onclick="nextStep(3)" disabled style="opacity: 0.5; cursor: not-allowed;">Siguiente Paso <i class="fa-solid fa-arrow-right arrow-icon"></i></button>
                        </div>
                    </div>

                    <!-- PASO 3: Especialidad -->
                    <div class="wizard-step" id="step3">
                        <h2 class="step-title" style="color: #1e3a8a; font-weight: 900; letter-spacing: -0.5px;">PASO 3: ESPECIALIDAD</h2>
                        <p class="step-desc">Seleccione la especialidad que desea atenderse</p>

                        <div class="form-group" style="max-width: 400px; margin: 0 0 20px 0; text-align: left;">
                            <label style="display: block; font-size: 13px; font-weight: 700; color: #64748b; text-transform: uppercase; margin-bottom: 10px;">
                                Especialidad Médica
                            </label>
                            <select id="especialidad" class="form-select">
                                <option value="">Cargando especialidades...</option>
                            </select>
                        </div>

                        <div class="step-footer split mt-4">
                            <button type="button" class="btn-prev" onclick="prevStep(2)"><i class="fa-solid fa-arrow-left arrow-icon"></i> Volver</button>
                            <button type="button" class="btn-next" onclick="nextStep(4)">Siguiente Paso <i class="fa-solid fa-arrow-right arrow-icon"></i></button>
                        </div>
                    </div>

                    <!-- RAMA SIS -->
                    <!-- PASO 4 (SIS): Subir Referencia -->
                    <div class="wizard-step sis-flow" id="step4_sis">
                        <h2 class="step-title" style="color: #1e3a8a; font-weight: 900; letter-spacing: -0.5px;">PASO 4: SUBIR REFERENCIA (OBLIGATORIO)</h2>
                        <p class="step-desc">Adjunte la referencia emitida por el establecimiento de salud.</p>

                        <div class="tw-grid tw-grid-cols-1 md:tw-grid-cols-2 tw-gap-8 tw-items-start tw-mb-4">
                            <div>
                                <div class="form-group" style="max-width: 400px; margin: 0 0 20px 0; text-align: left;">
                                    <label>N° de referencia</label>
                                    <input type="text" id="num_referencia" autocomplete="off" oninput="this.value = this.value.replace(/[^0-9]/g, '');">
                                </div>

                                <div class="file-upload-box" id="file_upload_box" style="margin: 0; max-width: 400px;">
                                    <input type="file" id="archivo_referencia" accept=".pdf" class="hidden-file-input">
                                    <i class="fa-solid fa-cloud-arrow-up text-4xl text-blue-500 mb-3"></i>
                                    <p class="tw-font-bold tw-text-gray-700">Haga clic para adjuntar PDF</p>
                                    <p class="text-xs text-gray-500 mt-1">Formato: PDF | Tamaño máx: 5 MB</p>
                                    <p class="tw-text-sm tw-text-blue-500 tw-mt-4 tw-mb-0">Arrastre y suelte el archivo aquí</p>
                                    <div id="file_name_display" class="mt-2 text-sm font-bold text-blue-700"></div>
                                </div>
                            </div>

                            <div class="tw-bg-[#f0f9ff] tw-rounded-2xl tw-p-6 tw-border tw-border-blue-100" style="text-align: left;">
                                <div class="tw-flex tw-items-center tw-gap-3 tw-mb-4">
                                    <div class="tw-bg-blue-100 tw-text-blue-600 tw-p-2 tw-rounded-lg">
                                        <i class="fa-regular fa-file-lines tw-text-xl"></i>
                                    </div>
                                    <h3 class="tw-text-blue-900 tw-font-bold tw-text-lg tw-m-0">¿Qué documento debo adjuntar?</h3>
                                </div>

                                <div class="tw-flex tw-flex-col sm:tw-flex-row tw-gap-4">
                                    <div class="tw-flex-1">
                                        <p class="tw-text-sm tw-text-gray-600 tw-mb-3">La referencia debe ser emitida por un establecimiento de salud autorizado y contener:</p>
                                        <ul class="tw-space-y-2 tw-mb-0 tw-pl-0 tw-list-none">
                                            <li class="tw-flex tw-items-start tw-gap-2 tw-text-sm tw-text-gray-600">
                                                <i class="fa-regular fa-circle-check tw-text-green-500 tw-mt-1"></i> Datos del paciente
                                            </li>
                                            <li class="tw-flex tw-items-start tw-gap-2 tw-text-sm tw-text-gray-600">
                                                <i class="fa-regular fa-circle-check tw-text-green-500 tw-mt-1"></i> Diagnóstico o motivo de atención
                                            </li>
                                            <li class="tw-flex tw-items-start tw-gap-2 tw-text-sm tw-text-gray-600">
                                                <i class="fa-regular fa-circle-check tw-text-green-500 tw-mt-1"></i> Especialidad solicitada
                                            </li>
                                            <li class="tw-flex tw-items-start tw-gap-2 tw-text-sm tw-text-gray-600">
                                                <i class="fa-regular fa-circle-check tw-text-green-500 tw-mt-1"></i> Firma y sello del profesional
                                            </li>
                                            <li class="tw-flex tw-items-start tw-gap-2 tw-text-sm tw-text-gray-600">
                                                <i class="fa-regular fa-circle-check tw-text-green-500 tw-mt-1"></i> Fecha de emisión
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="agendarcita-alert-info" style="width: 100%; max-width: 100%; margin: 25px auto; text-align: left;">
                            <i class="fa-solid fa-circle-info"></i>
                            <span>Asegúrese de que el documento sea legible y completo para agilizar la validación de su solicitud.</span>
                        </div>

                        <div class="step-footer split mt-4">
                            <button type="button" class="btn-prev" onclick="prevStep(3)"><i class="fa-solid fa-arrow-left arrow-icon"></i> Volver</button>
                            <button type="button" class="btn-next" onclick="enviarSolicitudSIS()">Enviar Solicitud <i class="fa-solid fa-arrow-right arrow-icon"></i></button>
                        </div>
                    </div>

                    <!-- PASO 5 (SIS): Éxito -->
                    <div class="wizard-step sis-flow" id="step5_sis">
                        <div style="text-align: center; margin-bottom: 32px;">
                            <div class="dashboard-check-icon">
                                <i class="fa-solid fa-check"></i>
                            </div>
                            <h2 class="dashboard-title">¡Solicitud registrada correctamente!</h2>
                            <p class="dashboard-subtitle">Hemos recibido su solicitud y está siendo procesada.</p>
                        </div>

                        <div class="dashboard-grid-container">

                            <!-- Columna Izquierda (Ocupa 2 de 3 columnas en Desktop) -->
                            <div class="dashboard-col">

                                <!-- Tarjeta Principal -->
                                <div class="dashboard-card">
                                    <div style="text-align: center; margin-bottom: 24px;">
                                        <p style="font-size: 12px; font-weight: 700; color: #6b7280; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 8px;">N° DE SOLICITUD</p>
                                        <div class="dashboard-ticket-box">
                                            <span id="ticket_sis_num" style="font-size: 30px; font-weight: 700; color: #1e3a8a;">--</span>
                                        </div>
                                    </div>

                                    <div class="info-grid">
                                        <div class="info-item">
                                            <div class="info-label">
                                                <i class="fa-solid fa-stethoscope" style="color: #3b82f6;"></i>
                                                ESPECIALIDAD SOLICITADA
                                            </div>
                                            <p id="ticket_sis_esp" class="info-value">--</p>
                                        </div>
                                        <div class="info-item">
                                            <div class="info-label">
                                                <i class="fa-regular fa-calendar" style="color: #3b82f6;"></i>
                                                FECHA Y HORA DE SOLICITUD
                                            </div>
                                            <p class="info-value" id="ticket_sis_date">--<br><span style="font-size: 12px; font-weight: 400; color: #4b5563;">--</span></p>
                                        </div>
                                        <div class="info-item">
                                            <div class="info-label">
                                                <i class="fa-regular fa-user" style="color: #3b82f6;"></i>
                                                TIPO DE ATENCIÓN
                                            </div>
                                            <p class="info-value" style="color: #2563eb;">SIS</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Alerta de Éxito -->
                                <div class="dashboard-alert-blue">
                                    <div style="background: #2563eb; color: white; border-radius: 50%; width: 28px; height: 28px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; margin-top: 2px;">
                                        <i class="fa-solid fa-info" style="font-size: 12px;"></i>
                                    </div>
                                    <div>
                                        <p style="font-weight: 700; color: #1e3a8a; font-size: 14px; margin-bottom: 4px;">Su solicitud ha sido registrada correctamente.</p>
                                        <p style="font-size: 12px; color: #4b5563; margin: 0; line-height: 1.5;">El personal de admisión verificará la información proporcionada y la documentación adjunta para continuar con el proceso de atención.</p>
                                    </div>
                                </div>

                                <!-- Timeline Card -->
                                <div class="dashboard-card">
                                    <h3 style="font-size: 14px; font-weight: 700; color: #1e3a8a; text-transform: uppercase; margin-bottom: 24px;">ESTADO DE SU SOLICITUD</h3>

                                    <div class="timeline-container">
                                        <div class="timeline-line-bg"></div>

                                        <!-- Step 1 -->
                                        <div class="timeline-step">
                                            <div class="timeline-step-badge completed">
                                                <i class="fa-solid fa-check"></i>
                                            </div>
                                            <div class="timeline-content">
                                                <div>
                                                    <h4 class="timeline-title" style="color: #16a34a;">Solicitud registrada</h4>
                                                    <p class="timeline-desc">Su solicitud ha sido recibida correctamente.</p>
                                                </div>
                                                <div class="badge-green" style="display: flex; flex-direction: column; align-items: flex-end; gap: 2px;">
                                                    <div id="ticket_sis_date_timeline" style="color: #16a34a; font-size: 12px; font-weight: 600; display: flex; align-items: center; gap: 4px;">
                                                        <i class="fa-regular fa-calendar"></i> --
                                                    </div>
                                                    <span id="ticket_sis_time_timeline" style="font-size: 11px; color: #15803d; font-weight: 500;">--</span>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Step 2 -->
                                        <div class="timeline-step">
                                            <div class="timeline-subline-green"></div>
                                            <div class="timeline-step-badge current">
                                                <i class="fa-regular fa-clock"></i>
                                            </div>
                                            <div class="timeline-content">
                                                <div>
                                                    <h4 class="timeline-title" style="color: #ea580c;">En revisión por Admisión</h4>
                                                    <p class="timeline-desc">El personal de admisión está evaluando su solicitud.</p>
                                                </div>
                                                <div class="badge-orange" id="ticket_sis_estado_timeline">--</div>
                                            </div>
                                        </div>

                                        <!-- Step 3 -->
                                        <div class="timeline-step">
                                            <div class="timeline-subline-dashed"></div>
                                            <div class="timeline-step-badge future"></div>
                                            <div class="timeline-content">
                                                <div>
                                                    <h4 class="timeline-title" style="color: #6b7280;">Programación de cita</h4>
                                                    <p class="timeline-desc">Se asignará su cita según disponibilidad de cupos.</p>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Step 4 -->
                                        <div class="timeline-step" style="margin-bottom: 0;">
                                            <div class="timeline-subline-dashed"></div>
                                            <div class="timeline-step-badge future"></div>
                                            <div class="timeline-content">
                                                <div>
                                                    <h4 class="timeline-title" style="color: #6b7280;">Notificación al paciente</h4>
                                                    <p class="timeline-desc">Le informaremos el resultado a través de los canales registrados.</p>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                </div>

                            </div>

                            <!-- Columna Derecha -->
                            <div class="dashboard-col">
                                <!-- Resumen -->
                                <div class="dashboard-card">
                                    <h3 style="font-size: 13px; font-weight: 700; color: #1e3a8a; text-transform: uppercase; margin-bottom: 16px; text-align: center;">RESUMEN DE SU SOLICITUD</h3>

                                    <ul class="summary-list">
                                        <li class="summary-item">
                                            <div class="summary-label">
                                                <i class="fa-regular fa-file-lines" style="width: 16px; text-align: center; color: #3b82f6;"></i>
                                                N° de solicitud
                                            </div>
                                            <span class="summary-value" id="ticket_sis_num_summary">--</span>
                                        </li>

                                        <li class="summary-item">
                                            <div class="summary-label">
                                                <i class="fa-solid fa-stethoscope" style="width: 16px; text-align: center; color: #3b82f6;"></i>
                                                Especialidad
                                            </div>
                                            <span class="summary-value" id="ticket_sis_esp_summary" style="max-width: 130px; line-height: 1.2; text-transform: uppercase;">--</span>
                                        </li>

                                        <li class="summary-item">
                                            <div class="summary-label">
                                                <i class="fa-solid fa-clipboard-list" style="width: 16px; text-align: center; color: #3b82f6;"></i>
                                                N° de referencia
                                            </div>
                                            <span class="summary-value" id="ticket_sis_ref_summary">--</span>
                                        </li>

                                        <li class="summary-item">
                                            <div class="summary-label">
                                                <i class="fa-regular fa-file-pdf" style="width: 16px; text-align: center; color: #3b82f6;"></i>
                                                Archivo adjunto
                                            </div>
                                            <div style="display: flex; align-items: center; gap: 4px;">
                                                <span class="summary-value" id="ticket_sis_file_summary" style="font-weight: 500;">--</span>
                                                <i class="fa-solid fa-circle-check" style="color: #22c55e; font-size: 14px;"></i>
                                            </div>
                                        </li>

                                        <li class="summary-item">
                                            <div class="summary-label">
                                                <i class="fa-regular fa-calendar" style="width: 16px; text-align: center; color: #3b82f6;"></i>
                                                Fecha de solicitud
                                            </div>
                                            <div style="text-align: right;">
                                                <span class="summary-value" id="ticket_sis_date_summary" style="display: block;">--</span>
                                                <span id="ticket_sis_time_summary" style="font-size: 11px; color: #4b5563; font-weight: 500;">--</span>
                                            </div>
                                        </li>

                                        <li class="summary-item" style="border-bottom: none; padding-bottom: 0; margin-bottom: 0;">
                                            <div class="summary-label">
                                                <i class="fa-solid fa-circle" style="width: 16px; text-align: center; color: #f97316; font-size: 8px;"></i>
                                                Estado actual
                                            </div>
                                            <div class="badge-orange" id="ticket_sis_estado_summary" style="font-size: 11px; padding: 6px 10px; background: #fff7ed; border: 1px solid #fed7aa;">--</div>
                                        </li>
                                    </ul>
                                </div>

                                <!-- Estimated Time Card -->
                                <div class="dashboard-alert-yellow" style="display: flex; flex-direction: column; gap: 12px;">
                                    <h3 style="font-size: 12px; font-weight: 700; color: #713f12; text-transform: uppercase; margin: 0; display: flex; align-items: center; gap: 8px;">
                                        <i class="fa-regular fa-clock" style="font-size: 16px; color: #ca8a04;"></i> TIEMPO ESTIMADO DE RESPUESTA
                                    </h3>
                                    <p style="font-size: 16px; font-weight: 700; color: #1e293b; margin: 0;">24 a 48 horas hábiles</p>
                                    <p style="font-size: 12px; color: #475569; margin: 0; line-height: 1.5;">Le notificaremos una vez que su solicitud haya sido evaluada.</p>
                                </div>

                                <!-- Notified by Card -->
                                <div class="dashboard-alert-green" style="display: flex; flex-direction: column; gap: 16px;">
                                    <h3 style="font-size: 12px; font-weight: 700; color: #166534; text-transform: uppercase; margin: 0; display: flex; align-items: center; gap: 8px;">
                                        <i class="fa-regular fa-bell" style="font-size: 16px; color: #22c55e;"></i> SERÁ NOTIFICADO POR
                                    </h3>
                                    <ul class="notification-list">
                                        <li class="notification-item">
                                            <i class="fa-brands fa-whatsapp" style="color: #22c55e; font-size: 16px; width: 20px; text-align: center;"></i>
                                            <span style="font-size: 13px; color: #1f2937; font-weight: 500;">WhatsApp</span>
                                        </li>
                                        <li class="notification-item">
                                            <i class="fa-regular fa-envelope" style="color: #3b82f6; font-size: 16px; width: 20px; text-align: center;"></i>
                                            <span style="font-size: 13px; color: #1f2937; font-weight: 500;">Correo electrónico</span>
                                        </li>
                                        <li class="notification-item">
                                            <i class="fa-solid fa-desktop" style="color: #3b82f6; font-size: 14px; width: 20px; text-align: center;"></i>
                                            <span style="font-size: 13px; color: #1f2937; font-weight: 500;">Portal web</span>
                                        </li>
                                    </ul>
                                </div>
                            </div>

                            <!-- Bottom Card: Information Full Width -->
                            <div style="grid-column: 1 / -1;">
                                <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 20px; display: flex; align-items: flex-start; justify-content: space-between; flex-wrap: wrap; gap: 15px;">
                                    <div style="display: flex; gap: 15px; flex: 1; min-width: 250px;">
                                        <i class="fa-solid fa-shield-halved" style="color: #3b82f6; font-size: 24px;"></i>
                                        <div>
                                            <p style="margin: 0 0 5px 0; font-size: 14px; color: #1e3a8a; font-weight: 700;">Información importante</p>
                                            <p style="margin: 0; font-size: 12px; color: #475569;">Puede consultar el estado de su solicitud en cualquier momento. Si tiene alguna consulta, comuníquese con nuestro equipo de admisión.</p>
                                        </div>
                                    </div>
                                    <button type="button" style="background: white; border: 1px solid #e2e8f0; color: #3b82f6; font-weight: 600; font-size: 13px; padding: 8px 16px; border-radius: 8px; cursor: pointer; display: flex; align-items: center; gap: 8px; flex-shrink: 0; transition: background 0.3s;" onmouseover="this.style.background='#f1f5f9'" onmouseout="this.style.background='white'">
                                        <i class="fa-solid fa-headset"></i> Oficina de Admisión
                                    </button>
                                </div>
                            </div>

                        </div>

                        <div style="text-align: center; margin-top: 30px;">
                            <button type="button" onclick="resetAgendarCitaForm()" style="padding: 12px 30px; border-radius: 8px; font-size: 15px; font-weight: 600; display: inline-flex; align-items: center; justify-content: center; gap: 8px; background: #dc2626; color: white; border: none; cursor: pointer; transition: all 0.3s ease; box-shadow: 0 4px 6px -1px rgba(220, 38, 38, 0.4);" onmouseover="this.style.background='#b91c1c'; this.style.transform='translateY(-2px)'; this.style.boxShadow='0 8px 15px rgba(220, 38, 38, 0.4)'; const i = this.querySelector('i'); if(i) i.style.transform='translateX(-5px) scale(1.1)';" onmouseout="this.style.background='#dc2626'; this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 6px -1px rgba(220, 38, 38, 0.4)'; const i = this.querySelector('i'); if(i) i.style.transform='translateX(0) scale(1)';">
                                <i class="fa-solid fa-arrow-left" style="transition: transform 0.3s ease;"></i> Agendar otra cita
                            </button>
                        </div>
                    </div>

                    <!-- RAMA PARTICULAR -->
                    <!-- PASO 4 (PARTICULAR): Médico -->
                    <!-- PASO 4 (PARTICULAR): Confirmación -->
                    <div class="wizard-step particular-flow" id="step4_part">
                        <div style="max-width: 850px; margin: 0 auto 24px auto; text-align: left;">

                            <!-- Cabecera Principal (Dentro de un card) -->
                            <div style="background: white; border-radius: 12px; border: 1px solid #e2e8f0; padding: 24px; display: flex; gap: 20px; align-items: center; margin-bottom: 24px; box-shadow: 0 2px 4px rgba(0,0,0,0.02);">
                                <div style="background-color: #1e3a8a; color: white; width: 56px; height: 56px; border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0; position: relative;">
                                    <i class="fa-solid fa-shield" style="font-size: 32px;"></i>
                                    <div style="position: absolute; background: #1e3a8a; border-radius: 50%; width: 20px; height: 20px; display: flex; align-items: center; justify-content: center; bottom: -2px; right: -2px; border: 2px solid white;">
                                        <i class="fa-solid fa-check" style="font-size: 10px; color: white;"></i>
                                    </div>
                                </div>
                                <div>
                                    <h2 style="color: #1e3a8a; font-size: 24px; font-weight: 800; margin: 0 0 6px 0; letter-spacing: -0.5px;">Verificación final de solicitud</h2>
                                    <p style="color: #4b5563; font-size: 14px; margin: 0 0 2px 0; line-height: 1.4;">Revise cuidadosamente la información antes de enviar su solicitud , Una vez registrada, será evaluada por el personal de admisión</p>
                                </div>
                            </div>

                            <!-- Grid de 2 columnas -->
                            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; margin-bottom: 24px;">

                                <!-- Columna 1: Datos del Paciente -->
                                <div style="border: 1px solid #e2e8f0; border-radius: 12px; padding: 20px;">
                                    <h3 style="color: #1e3a8a; font-size: 14px; font-weight: 800; margin: 0 0 20px 0; display: flex; align-items: center; gap: 10px; text-transform: uppercase;">
                                        <i class="fa-solid fa-user" style="color: #3b82f6;"></i> DATOS DEL PACIENTE
                                    </h3>

                                    <div style="display: flex; flex-direction: column; gap: 16px;">
                                        <!-- Item DNI -->
                                        <div style="display: flex; align-items: center; gap: 16px; border-bottom: 1px solid #f1f5f9; padding-bottom: 16px;">
                                            <div style="width: 40px; height: 40px; border-radius: 50%; background: #eff6ff; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                                                <i class="fa-regular fa-address-card" style="color: #3b82f6; font-size: 18px;"></i>
                                            </div>
                                            <div>
                                                <p style="font-size: 12px; color: #64748b; margin: 0 0 4px 0;">DNI</p>
                                                <p style="font-size: 15px; color: #0f172a; font-weight: 700; margin: 0;" id="resumen_dni">--</p>
                                            </div>
                                        </div>

                                        <!-- Item Nombres -->
                                        <div style="display: flex; align-items: center; gap: 16px; border-bottom: 1px solid #f1f5f9; padding-bottom: 16px;">
                                            <div style="width: 40px; height: 40px; border-radius: 50%; background: #eff6ff; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                                                <i class="fa-solid fa-user" style="color: #3b82f6; font-size: 18px;"></i>
                                            </div>
                                            <div>
                                                <p style="font-size: 12px; color: #64748b; margin: 0 0 4px 0;">Nombres</p>
                                                <p style="font-size: 15px; color: #0f172a; font-weight: 700; margin: 0; text-transform: uppercase;" id="resumen_nombres">--</p>
                                            </div>
                                        </div>

                                        <!-- Item Tipo Atención -->
                                        <div style="display: flex; align-items: center; gap: 16px;">
                                            <div style="width: 40px; height: 40px; border-radius: 50%; background: #eff6ff; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                                                <i class="fa-solid fa-user-doctor" style="color: #3b82f6; font-size: 18px;"></i>
                                            </div>
                                            <div>
                                                <p style="font-size: 12px; color: #64748b; margin: 0 0 4px 0;">Tipo de atención</p>
                                                <p style="font-size: 15px; color: #0f172a; font-weight: 700; margin: 0;">Particular</p>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Alert Note -->
                                    <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 12px 16px; margin-top: 20px; display: flex; align-items: center; gap: 12px;">
                                        <div style="width: 20px; height: 20px; border-radius: 50%; border: 1.5px solid #3b82f6; display: flex; align-items: center; justify-content: center; color: #3b82f6; font-weight: bold; font-size: 11px;">i</div>
                                        <span style="color: #1e3a8a; font-size: 13px; font-weight: 500;">Verifique que sus datos sean correctos.</span>
                                    </div>
                                </div>

                                <!-- Columna 2: Especialidad y Estado -->
                                <div style="border: 1px solid #e2e8f0; border-radius: 12px; padding: 20px;">
                                    <h3 style="color: #166534; font-size: 14px; font-weight: 800; margin: 0 0 20px 0; display: flex; align-items: center; gap: 10px; text-transform: uppercase;">
                                        <i class="fa-solid fa-stethoscope" style="color: #22c55e;"></i> ESPECIALIDAD SOLICITADA
                                    </h3>

                                    <!-- Box Especialidad -->
                                    <div style="background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 8px; padding: 16px; display: flex; align-items: center; gap: 16px; margin-bottom: 16px;">
                                        <div style="width: 48px; height: 48px; border-radius: 50%; background: #22c55e; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                                            <i class="fa-solid fa-stethoscope" style="color: white; font-size: 24px;"></i>
                                        </div>
                                        <div>
                                            <p style="font-size: 12px; color: #166534; margin: 0 0 4px 0;">Especialidad solicitada</p>
                                            <p style="font-size: 14px; color: #14532d; font-weight: 800; margin: 0; text-transform: uppercase;" id="resumen_esp">--</p>
                                        </div>
                                    </div>

                                    <!-- Box Estado -->
                                    <div style="background: #fafafa; border: 1px solid #e5e5e5; border-radius: 8px; padding: 16px; margin-bottom: 16px;">
                                        <p style="font-size: 12px; color: #525252; margin: 0 0 8px 0;">Estado inicial de su solicitud</p>
                                        <div style="display: inline-flex; align-items: center; gap: 8px; background: #fff7ed; border-radius: 6px; padding: 6px 12px;">
                                            <i class="fa-regular fa-clock" style="color: #ea580c; font-size: 14px;"></i>
                                            <span style="color: #ea580c; font-weight: 700; font-size: 13px;">PENDIENTE DE VALIDACIÓN</span>
                                        </div>
                                    </div>

                                    <!-- Box Footer Note -->
                                    <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 16px; display: flex; align-items: center; gap: 16px;">
                                        <i class="fa-regular fa-calendar" style="color: #64748b; font-size: 24px; flex-shrink: 0;"></i>
                                        <p style="color: #0f172a; font-size: 13px; line-height: 1.5; margin: 0;">Su solicitud será evaluada por el personal de admisión en el menor tiempo posible.</p>
                                    </div>
                                </div>

                            </div>

                            <!-- Checkbox Declaracion -->
                            <label style="background: #fffbeb; border: 1px solid #fde68a; border-radius: 8px; padding: 20px; display: flex; align-items: center; gap: 20px; cursor: pointer; margin-bottom: 20px; transition: background 0.3s;" onmouseover="this.style.background='#fef3c7'" onmouseout="this.style.background='#fffbeb'">
                                <div style="position: relative; display: flex; align-items: center; justify-content: center; flex-shrink: 0; width: 24px; height: 24px;">
                                    <input type="checkbox" id="confirm_datos" style="width: 24px; height: 24px; cursor: pointer; border-radius: 6px; border: 1px solid #d1d5db; appearance: none; background: white; outline: none; margin: 0; transition: all 0.2s;" onchange="document.getElementById('confirm_check_icon').style.display = this.checked ? 'block' : 'none'; this.style.background = this.checked ? '#d97706' : 'white'; this.style.borderColor = this.checked ? '#d97706' : '#d1d5db';">
                                    <i id="confirm_check_icon" class="fa-solid fa-check" style="color: white; font-size: 14px; position: absolute; pointer-events: none; display: none;"></i>
                                </div>
                                <div style="flex: 1; padding-right: 80px;">
                                    <p style="color: #1e3a8a; font-weight: 700; font-size: 14px; margin: 0 0 8px 0; line-height: 1.4;">Declaro que los datos proporcionados son correctos y solicito la evaluación de mi solicitud para la especialidad seleccionada.</p>
                                    <p style="color: #4b5563; font-size: 12px; margin: 0;">Al marcar esta casilla, confirmo que he leído y acepto las condiciones del servicio.</p>
                                </div>
                            </label>

                            <!-- Mensaje de Seguridad -->
                            <div style="background: #f0f9ff; border: 1px solid #bfdbfe; border-radius: 8px; padding: 20px; display: flex; align-items: flex-start; gap: 20px;">
                                <div style="width: 40px; height: 48px; position: relative; flex-shrink: 0; display: flex; align-items: center; justify-content: center;">
                                    <div style="width: 32px; height: 40px; background: white; border: 2px solid #1e3a8a; border-radius: 4px; border-bottom-left-radius: 16px; border-bottom-right-radius: 16px; display: flex; align-items: center; justify-content: center;">
                                        <i class="fa-solid fa-lock" style="color: #1e3a8a; font-size: 14px;"></i>
                                    </div>
                                </div>
                                <div>
                                    <p style="color: #1e3a8a; font-weight: 700; font-size: 13px; margin: 0 0 6px 0; text-transform: uppercase;">SEGURIDAD Y CONFIDENCIALIDAD</p>
                                    <p style="color: #475569; font-size: 12px; margin: 0; line-height: 1.5;">La información registrada será utilizada únicamente para la gestión de su solicitud de cita médica conforme a las políticas institucionales del Hospital La Caleta. Sus datos están protegidos.</p>
                                </div>
                            </div>

                        </div>

                        <div class="step-footer mt-4" style="display: flex; justify-content: space-between; max-width: 850px; margin: 0 auto;">
                            <button type="button" class="btn-prev" onclick="prevStep(3)"><i class="fa-solid fa-arrow-left arrow-icon"></i> Volver</button>
                            <button type="button" class="btn-next" onclick="enviarSolicitudParticular()">Enviar Solicitud <i class="fa-solid fa-arrow-right arrow-icon"></i></button>
                        </div>
                    </div>

                    <!-- PASO 5 (PARTICULAR): Éxito -->
                    <div class="wizard-step particular-flow" id="step5_part">
                        <div style="text-align: center; margin-bottom: 32px;">
                            <div class="dashboard-check-icon">
                                <i class="fa-solid fa-check"></i>
                            </div>
                            <h2 class="dashboard-title">¡Solicitud registrada correctamente!</h2>
                            <p class="dashboard-subtitle">Hemos recibido su solicitud y está siendo procesada.</p>
                        </div>

                        <div class="dashboard-grid-container">

                            <!-- Columna Izquierda (Ocupa 2 de 3 columnas en Desktop) -->
                            <div class="dashboard-col">

                                <!-- Tarjeta Principal -->
                                <div class="dashboard-card">
                                    <div style="text-align: center; margin-bottom: 24px;">
                                        <p style="font-size: 12px; font-weight: 700; color: #6b7280; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 8px;">N° DE SOLICITUD</p>
                                        <div class="dashboard-ticket-box">
                                            <span id="ticket_part_num" style="font-size: 30px; font-weight: 700; color: #1e3a8a;">--</span>
                                        </div>
                                    </div>

                                    <div class="info-grid">
                                        <div class="info-item">
                                            <div class="info-label">
                                                <i class="fa-solid fa-stethoscope" style="color: #3b82f6;"></i>
                                                ESPECIALIDAD SOLICITADA
                                            </div>
                                            <p id="ticket_part_esp" class="info-value">--</p>
                                        </div>
                                        <div class="info-item">
                                            <div class="info-label">
                                                <i class="fa-regular fa-calendar" style="color: #3b82f6;"></i>
                                                FECHA Y HORA DE SOLICITUD
                                            </div>
                                            <p class="info-value" id="ticket_part_date">--<br><span style="font-size: 12px; font-weight: 400; color: #4b5563;">--</span></p>
                                        </div>
                                        <div class="info-item">
                                            <div class="info-label">
                                                <i class="fa-regular fa-user" style="color: #3b82f6;"></i>
                                                TIPO DE ATENCIÓN
                                            </div>
                                            <p class="info-value" style="color: #2563eb;">PARTICULAR</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Alerta de Éxito -->
                                <div class="dashboard-alert-blue">
                                    <div style="background: #2563eb; color: white; border-radius: 50%; width: 28px; height: 28px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; margin-top: 2px;">
                                        <i class="fa-solid fa-info" style="font-size: 12px;"></i>
                                    </div>
                                    <div>
                                        <p style="font-weight: 700; color: #1e3a8a; font-size: 14px; margin-bottom: 4px;">Su solicitud ha sido registrada correctamente.</p>
                                        <p style="font-size: 12px; color: #4b5563; margin: 0; line-height: 1.5;">El personal de admisión verificará la información proporcionada para continuar con el proceso de atención y asignación de cupo.</p>
                                    </div>
                                </div>

                                <!-- Timeline Card -->
                                <div class="dashboard-card">
                                    <h3 style="font-size: 14px; font-weight: 700; color: #1e3a8a; text-transform: uppercase; margin-bottom: 24px;">ESTADO DE SU SOLICITUD</h3>

                                    <div class="timeline-container">
                                        <div class="timeline-line-bg"></div>

                                        <!-- Step 1 -->
                                        <div class="timeline-step">
                                            <div class="timeline-step-badge completed">
                                                <i class="fa-solid fa-check"></i>
                                            </div>
                                            <div class="timeline-content">
                                                <div>
                                                    <h4 class="timeline-title" style="color: #16a34a;">Solicitud registrada</h4>
                                                    <p class="timeline-desc">Su solicitud ha sido recibida correctamente.</p>
                                                </div>
                                                <div class="badge-green" style="display: flex; flex-direction: column; align-items: flex-end; gap: 2px;">
                                                    <div id="ticket_part_date_timeline" style="color: #16a34a; font-size: 12px; font-weight: 600; display: flex; align-items: center; gap: 4px;">
                                                        <i class="fa-regular fa-calendar"></i> --
                                                    </div>
                                                    <span id="ticket_part_time_timeline" style="font-size: 11px; color: #15803d; font-weight: 500;">--</span>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Step 2 -->
                                        <div class="timeline-step">
                                            <div class="timeline-subline-green"></div>
                                            <div class="timeline-step-badge current">
                                                <i class="fa-regular fa-clock"></i>
                                            </div>
                                            <div class="timeline-content">
                                                <div>
                                                    <h4 class="timeline-title" style="color: #ea580c;">En revisión por Admisión</h4>
                                                    <p class="timeline-desc">El personal de admisión está evaluando su solicitud.</p>
                                                </div>
                                                <div class="badge-orange" id="ticket_part_estado_timeline">--</div>
                                            </div>
                                        </div>

                                        <!-- Step 3 -->
                                        <div class="timeline-step">
                                            <div class="timeline-subline-dashed"></div>
                                            <div class="timeline-step-badge future"></div>
                                            <div class="timeline-content">
                                                <div>
                                                    <h4 class="timeline-title" style="color: #6b7280;">Programación de cita</h4>
                                                    <p class="timeline-desc">Se asignará su cita según disponibilidad de cupos.</p>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Step 4 -->
                                        <div class="timeline-step" style="margin-bottom: 0;">
                                            <div class="timeline-subline-dashed"></div>
                                            <div class="timeline-step-badge future"></div>
                                            <div class="timeline-content">
                                                <div>
                                                    <h4 class="timeline-title" style="color: #6b7280;">Notificación al paciente</h4>
                                                    <p class="timeline-desc">Le informaremos el resultado a través de los canales registrados.</p>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                </div>

                            </div>

                            <!-- Columna Derecha -->
                            <div class="dashboard-col">
                                <!-- Resumen -->
                                <div class="dashboard-card">
                                    <h3 style="font-size: 13px; font-weight: 700; color: #1e3a8a; text-transform: uppercase; margin-bottom: 16px; text-align: center;">RESUMEN DE SU SOLICITUD</h3>

                                    <ul class="summary-list">
                                        <li class="summary-item">
                                            <div class="summary-label">
                                                <i class="fa-regular fa-file-lines" style="width: 16px; text-align: center; color: #3b82f6;"></i>
                                                N° de solicitud
                                            </div>
                                            <span class="summary-value" id="ticket_part_num_summary">--</span>
                                        </li>

                                        <li class="summary-item">
                                            <div class="summary-label">
                                                <i class="fa-solid fa-stethoscope" style="width: 16px; text-align: center; color: #3b82f6;"></i>
                                                Especialidad
                                            </div>
                                            <span class="summary-value" id="ticket_part_esp_summary" style="max-width: 130px; line-height: 1.2; text-transform: uppercase;">--</span>
                                        </li>

                                        <li class="summary-item">
                                            <div class="summary-label">
                                                <i class="fa-regular fa-calendar" style="width: 16px; text-align: center; color: #3b82f6;"></i>
                                                Fecha de solicitud
                                            </div>
                                            <div style="text-align: right;">
                                                <span class="summary-value" id="ticket_part_date_summary" style="display: block;">--</span>
                                                <span id="ticket_part_time_summary" style="font-size: 11px; color: #4b5563; font-weight: 500;">--</span>
                                            </div>
                                        </li>

                                        <li class="summary-item" style="border-bottom: none; padding-bottom: 0; margin-bottom: 0;">
                                            <div class="summary-label">
                                                <i class="fa-solid fa-circle" style="width: 16px; text-align: center; color: #f97316; font-size: 8px;"></i>
                                                Estado actual
                                            </div>
                                            <div class="badge-orange" id="ticket_part_estado_summary" style="font-size: 11px; padding: 6px 10px; background: #fff7ed; border: 1px solid #fed7aa;">--</div>
                                        </li>
                                    </ul>
                                </div>

                                <!-- Estimated Time Card -->
                                <div class="dashboard-alert-yellow" style="display: flex; flex-direction: column; gap: 12px;">
                                    <h3 style="font-size: 12px; font-weight: 700; color: #713f12; text-transform: uppercase; margin: 0; display: flex; align-items: center; gap: 8px;">
                                        <i class="fa-regular fa-clock" style="font-size: 16px; color: #ca8a04;"></i> TIEMPO ESTIMADO DE RESPUESTA
                                    </h3>
                                    <p style="font-size: 16px; font-weight: 700; color: #1e293b; margin: 0;">24 a 48 horas hábiles</p>
                                    <p style="font-size: 12px; color: #475569; margin: 0; line-height: 1.5;">Le notificaremos una vez que su solicitud haya sido evaluada.</p>
                                </div>

                                <!-- Notified by Card -->
                                <div class="dashboard-alert-green" style="display: flex; flex-direction: column; gap: 16px;">
                                    <h3 style="font-size: 12px; font-weight: 700; color: #166534; text-transform: uppercase; margin: 0; display: flex; align-items: center; gap: 8px;">
                                        <i class="fa-regular fa-bell" style="font-size: 16px; color: #22c55e;"></i> SERÁ NOTIFICADO POR
                                    </h3>
                                    <ul class="notification-list">
                                        <li class="notification-item">
                                            <i class="fa-brands fa-whatsapp" style="color: #22c55e; font-size: 16px; width: 20px; text-align: center;"></i>
                                            <span style="font-size: 13px; color: #1f2937; font-weight: 500;">WhatsApp</span>
                                        </li>
                                        <li class="notification-item">
                                            <i class="fa-regular fa-envelope" style="color: #3b82f6; font-size: 16px; width: 20px; text-align: center;"></i>
                                            <span style="font-size: 13px; color: #1f2937; font-weight: 500;">Correo electrónico</span>
                                        </li>
                                        <li class="notification-item">
                                            <i class="fa-solid fa-desktop" style="color: #3b82f6; font-size: 14px; width: 20px; text-align: center;"></i>
                                            <span style="font-size: 13px; color: #1f2937; font-weight: 500;">Portal web</span>
                                        </li>
                                    </ul>
                                </div>
                            </div>

                            <!-- Bottom Card: Information Full Width -->
                            <div style="grid-column: 1 / -1;">
                                <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 20px; display: flex; align-items: flex-start; justify-content: space-between; flex-wrap: wrap; gap: 15px;">
                                    <div style="display: flex; gap: 15px; flex: 1; min-width: 250px;">
                                        <i class="fa-solid fa-shield-halved" style="color: #3b82f6; font-size: 24px;"></i>
                                        <div>
                                            <p style="margin: 0 0 5px 0; font-size: 14px; color: #1e3a8a; font-weight: 700;">Información importante</p>
                                            <p style="margin: 0; font-size: 12px; color: #475569;">Puede consultar el estado de su solicitud en cualquier momento. Si tiene alguna consulta, comuníquese con nuestro equipo de admisión.</p>
                                        </div>
                                    </div>
                                    <button type="button" style="background: white; border: 1px solid #e2e8f0; color: #3b82f6; font-weight: 600; font-size: 13px; padding: 8px 16px; border-radius: 8px; cursor: pointer; display: flex; align-items: center; gap: 8px; flex-shrink: 0; transition: background 0.3s;" onmouseover="this.style.background='#f1f5f9'" onmouseout="this.style.background='white'">
                                        <i class="fa-solid fa-headset"></i> Oficina de Admisión
                                    </button>
                                </div>
                            </div>

                        </div>

                        <div style="text-align: center; margin-top: 30px;">
                            <button type="button" onclick="resetAgendarCitaForm()" style="padding: 12px 30px; border-radius: 8px; font-size: 15px; font-weight: 600; display: inline-flex; align-items: center; justify-content: center; gap: 8px; background: #dc2626; color: white; border: none; cursor: pointer; transition: all 0.3s ease; box-shadow: 0 4px 6px -1px rgba(220, 38, 38, 0.4);" onmouseover="this.style.background='#b91c1c'; this.style.transform='translateY(-2px)'; this.style.boxShadow='0 8px 15px rgba(220, 38, 38, 0.4)'; const i = this.querySelector('i'); if(i) i.style.transform='translateX(-5px) scale(1.1)';" onmouseout="this.style.background='#dc2626'; this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 6px -1px rgba(220, 38, 38, 0.4)'; const i = this.querySelector('i'); if(i) i.style.transform='translateX(0) scale(1)';">
                                <i class="fa-solid fa-arrow-left" style="transition: transform 0.3s ease;"></i> Agendar otra cita
                            </button>
                        </div>
                    </div>

                </div> <!-- end wizard-content-wrapper -->
            </div> <!-- end tab-agendar -->

            <!-- TAB CONSULTAR -->
            <div id="tab-consultar" style="display: none;">
                <div class="rec-form-wrapper" style="width: 100%; padding: 10px 20px; box-sizing: border-box;">
                    <h3 class="rec-step-title" style="color: #1e3a8a; font-weight: 900; margin-bottom: 25px; border-bottom: 2px solid #f1f5f9; padding-bottom: 15px;">Consultar Estado de Cita</h3>

                    <!-- Selector de tipo de búsqueda -->
                    <div style="margin-bottom: 25px; background: #f8fafc; padding: 15px; border-radius: 8px; border: 1px solid #e2e8f0; display: inline-flex; gap: 30px;">
                        <label style="font-size: 14px; font-weight: 600; color: #334155; cursor: pointer; display: flex; align-items: center; gap: 8px; margin-bottom: 0;">
                            <input type="radio" checked style="width: 18px; height: 18px; accent-color: #0d6efd; margin: 0; cursor: pointer;">
                            Búsqueda por N° de solicitud
                        </label>
                    </div>

                    <div id="consultarBuscador">
                        <form id="form-consultar" novalidate onsubmit="event.preventDefault(); mostrarResultadoConsulta();">
                            <div style="display: flex; gap: 20px; align-items: flex-end; flex-wrap: wrap; width: 100%;">
                                <div class="rec-form-group" style="flex: 1; min-width: 250px; margin-bottom: 0; position: relative;">
                                    <label class="rec-label" style="display: block; font-size: 13px; font-weight: 700; color: #64748b; margin-bottom: 8px; text-transform: uppercase;">N° DE SOLICITUD *</label>
                                    <input type="text" id="consultar_num_solicitud" style="width: 100%; height: 45px; padding: 10px 15px; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 14px; outline: none; transition: border 0.3s;" onfocus="this.style.borderColor='#3b82f6'" onblur="if(!this.classList.contains('error')) this.style.borderColor='#e2e8f0'" oninput="hideRecFieldError(this)" autocomplete="off" required>
                                    <span class="rec-error-msg" style="position: absolute; top: 100%; left: 0; white-space: nowrap; margin-top: 4px; display: none; color: #ef4444; font-size: 12px;">Este campo es obligatorio</span>
                                </div>

                                <div class="rec-form-group" style="flex: 1; min-width: 250px; margin-bottom: 0; position: relative;">
                                    <label class="rec-label" style="display: block; font-size: 13px; font-weight: 700; color: #64748b; margin-bottom: 8px; text-transform: uppercase;">NÚMERO DE DOCUMENTO (DNI/CE) *</label>
                                    <input type="text" id="consultar_num_documento" style="width: 100%; height: 45px; padding: 10px 15px; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 14px; outline: none; transition: border 0.3s;" onfocus="this.style.borderColor='#3b82f6'" onblur="if(!this.classList.contains('error')) this.style.borderColor='#e2e8f0'" maxlength="8" oninput="this.value = this.value.replace(/[^0-9]/g, ''); hideRecFieldError(this);" autocomplete="off" required>
                                    <span class="rec-error-msg" style="position: absolute; top: 100%; left: 0; white-space: nowrap; margin-top: 4px; display: none; color: #ef4444; font-size: 12px;">Este campo es obligatorio</span>
                                </div>

                                <style>
                                    .btn-consultar-estado {
                                        background: linear-gradient(135deg, #0d6efd 0%, #0056b3 100%);
                                        color: white;
                                        border: none;
                                        border-radius: 8px;
                                        font-weight: 600;
                                        cursor: pointer;
                                        font-size: 14px;
                                        transition: transform 0.2s, box-shadow 0.2s;
                                        display: inline-flex;
                                        align-items: center;
                                        justify-content: center;
                                        white-space: nowrap;
                                        padding: 12px 25px;
                                        box-shadow: 0 4px 12px rgba(13, 110, 253, 0.3);
                                    }

                                    .btn-consultar-estado:hover {
                                        transform: translateY(-2px);
                                        box-shadow: 0 6px 15px rgba(13, 110, 253, 0.4);
                                    }
                                </style>
                                <button type="button" class="btn-consultar-estado" onclick="mostrarResultadoConsulta()">
                                    Consultar Estado <i class="fa-solid fa-magnifying-glass" style="margin-left: 8px;"></i>
                                </button>
                            </div>

                            <!-- Alerta Informativa -->
                            <div id="alerta_informativa_agendar" style="background: #f0f9ff; padding: 15px; border-radius: 8px; font-size: 13px; color: #0284c7; margin-top: 25px;">
                                <i class="fa-solid fa-circle-info" style="margin-right: 5px;"></i> La información de citas disponible en esta plataforma es obtenida directamente de los registros oficiales, garantizando su autenticidad y actualización.
                            </div>
                        </form>
                    </div>

                    <!-- Contenedor de Carga (Efecto Flotante) -->
                    <div id="loading_container_consulta" style="display: none; width: 100%; margin-top: 15px; text-align: center; padding: 40px 20px;">
                        <div style="color: #3b82f6; font-size: 2.5rem; margin-bottom: 15px;">
                            <i class="fa-solid fa-circle-notch fa-spin"></i>
                        </div>
                        <div style="color: #475569; font-weight: 600; font-size: 15px;">
                            Buscando solicitud en el sistema...
                        </div>
                        <div style="color: #94a3b8; font-size: 13px; margin-top: 5px;">
                            Por favor, espere un momento
                        </div>
                    </div>

                    <!-- RESULTADO DE CONSULTA -->
                    <div id="consultarResultado" style="display: none; margin-top: 25px;">

                        <!-- Encabezado de resultado -->
                        <div style="background: white; border: 1px solid #e2e8f0; border-radius: 12px; padding: 20px; display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05); flex-wrap: wrap; gap: 15px;">
                            <div style="display: flex; align-items: center; gap: 15px;">
                                <div style="width: 50px; height: 50px; border-radius: 50%; background: white; border: 3px solid #22c55e; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                                    <i class="fa-solid fa-check" style="color: #22c55e; font-size: 24px;"></i>
                                </div>
                                <div>
                                    <h3 style="margin: 0; color: #16a34a; font-size: 18px; font-weight: 700;">Solicitud encontrada</h3>
                                    <p style="margin: 5px 0 0 0; color: #64748b; font-size: 14px;">Detalle y estado actual de su programación.</p>
                                </div>
                            </div>
                            <div style="display: flex; align-items: center; gap: 15px; background: #f0fdf4; border: 1px solid #bbf7d0; padding: 10px 20px; border-radius: 8px;">
                                <span style="color: #166534; font-size: 12px; font-weight: 600;">Estado actual</span>
                                <span id="res_estado_badge" style="color: #16a34a; font-size: 14px; font-weight: 800; text-transform: uppercase; display: flex; align-items: center; gap: 6px;"></span>
                            </div>
                        </div>

                        <div style="display: flex; flex-direction: column; gap: 20px;">
                            <!-- Timeline (Ancho Completo Arriba) -->
                            <div style="background: white; border: 1px solid #e2e8f0; border-radius: 12px; padding: 25px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05); width: 100%;">
                                <h4 style="margin: 0 0 30px 0; color: #1e3a8a; font-size: 16px; font-weight: 700;">Estado de su solicitud</h4>
                                <div id="timeline_container" style="position: relative;">
                                    <!-- Dynamic timeline goes here -->
                                </div>
                            </div>

                            <!-- Cajas Inferiores -->
                            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px;">
                                <div style="background: #eff6ff; border: 1px solid #bfdbfe; border-radius: 12px; padding: 20px;">
                                    <div style="display: flex; gap: 10px; margin-bottom: 15px;">
                                        <i class="fa-regular fa-calendar-check" style="color: #2563eb; font-size: 24px;"></i>
                                        <div>
                                            <p style="margin: 0 0 5px 0; font-size: 11px; color: #1d4ed8; font-weight: 700; text-transform: uppercase;">Tiempo estimado de confirmación</p>
                                            <p style="margin: 0; font-size: 16px; color: #1e3a8a; font-weight: 800;">24 a 48 horas hábiles</p>
                                        </div>
                                    </div>
                                    <p style="margin: 0; font-size: 12px; color: #475569;">Los tiempos pueden variar de acuerdo a la demanda de la especialidad solicitada.</p>
                                </div>

                                <div style="background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 12px; padding: 20px;">
                                    <p style="margin: 0 0 15px 0; font-size: 11px; color: #166534; font-weight: 700; text-transform: uppercase;">Será notificado mediante</p>
                                    <div style="display: flex; flex-direction: column; gap: 10px;">
                                        <div style="display: flex; align-items: center; gap: 8px;">
                                            <i class="fa-brands fa-whatsapp" style="color: #22c55e; font-size: 16px;"></i>
                                            <span style="font-size: 13px; color: #1e293b; font-weight: 600;">WhatsApp</span>
                                        </div>
                                        <div style="display: flex; align-items: center; gap: 8px;">
                                            <i class="fa-regular fa-envelope" style="color: #3b82f6; font-size: 16px;"></i>
                                            <span style="font-size: 13px; color: #1e293b; font-weight: 600;">Correo electrónico</span>
                                        </div>
                                        <div style="display: flex; align-items: center; gap: 8px;">
                                            <i class="fa-solid fa-desktop" style="color: #3b82f6; font-size: 16px;"></i>
                                            <span style="font-size: 13px; color: #1e293b; font-weight: 600;">Portal web (Esta sección)</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 20px; margin-top: 20px; display: flex; align-items: flex-start; justify-content: space-between; flex-wrap: wrap; gap: 15px;">
                            <div style="display: flex; gap: 15px; flex: 1; min-width: 250px;">
                                <i class="fa-solid fa-shield-halved" style="color: #3b82f6; font-size: 24px;"></i>
                                <div>
                                    <p style="margin: 0 0 5px 0; font-size: 14px; color: #1e3a8a; font-weight: 700;">Información importante sobre su cita</p>
                                    <p style="margin: 0; font-size: 12px; color: #475569;">La asignación de cupos está sujeta a la disponibilidad de cada especialidad. El día programado, recuerde asistir con 30 minutos de anticipación portando su DNI.</p>
                                </div>
                            </div>
                            <button type="button" style="background: white; border: 1px solid #e2e8f0; color: #3b82f6; font-weight: 600; font-size: 13px; padding: 8px 16px; border-radius: 8px; cursor: pointer; display: flex; align-items: center; gap: 8px; flex-shrink: 0; transition: background 0.3s;" onmouseover="this.style.background='#f1f5f9'" onmouseout="this.style.background='white'">
                                <i class="fa-solid fa-headset"></i> Oficina de Atención al Usuario
                            </button>
                        </div>

                        <div style="text-align: center; margin-top: 30px;">
                            <button type="button" onclick="ocultarResultadoConsulta()" style="padding: 12px 30px; border-radius: 8px; font-size: 15px; font-weight: 600; display: inline-flex; align-items: center; justify-content: center; gap: 8px; background: #dc2626; color: white; border: none; cursor: pointer; transition: all 0.3s ease; box-shadow: 0 4px 6px -1px rgba(220, 38, 38, 0.4);" onmouseover="this.style.background='#b91c1c'; this.style.transform='translateY(-2px)'; this.style.boxShadow='0 8px 15px rgba(220, 38, 38, 0.4)'; const i = this.querySelector('i'); if(i) i.style.transform='translateX(-5px) scale(1.1)';" onmouseout="this.style.background='#dc2626'; this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 6px -1px rgba(220, 38, 38, 0.4)'; const i = this.querySelector('i'); if(i) i.style.transform='translateX(0) scale(1)';">
                                <i class="fa-solid fa-arrow-left" style="transition: transform 0.3s ease;"></i> Volver a consultar
                            </button>
                        </div>

                    </div>
                </div>
            </div> <!-- end tab-consultar -->
        </div>
    </div>
</section>


<!-- Tailwind Modal -->
<div id="validation-modal" class="tw-fixed tw-inset-0 tw-hidden" style="z-index: 9999;" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="tw-flex tw-items-end tw-justify-center tw-min-h-screen tw-pt-4 tw-px-4 tw-pb-20 tw-text-center sm:tw-block sm:tw-p-0">
        <div class="tw-fixed tw-inset-0 tw-bg-gray-500 tw-bg-opacity-75 tw-transition-opacity" aria-hidden="true" onclick="closeValidationModal()"></div>
        <span class="tw-hidden sm:tw-inline-block sm:tw-align-middle sm:tw-h-screen" aria-hidden="true">&#8203;</span>
        <div id="validation-modal-content" class="tw-inline-block tw-align-bottom tw-bg-white tw-rounded-lg tw-text-left tw-overflow-hidden tw-shadow-xl tw-transform tw-transition-all sm:tw-my-8 sm:tw-align-middle sm:tw-max-w-sm sm:tw-w-full">
            <div class="tw-bg-white tw-px-4 tw-pt-5 tw-pb-4 sm:tw-p-6 sm:tw-pb-4">
                <div class="sm:tw-flex sm:tw-items-start">
                    <div class="tw-mx-auto tw-flex-shrink-0 tw-flex tw-items-center tw-justify-center tw-h-12 tw-w-12 tw-rounded-full tw-bg-red-100 sm:tw-mx-0 sm:tw-h-10 sm:tw-w-10">
                        <i id="modal-icon" class="fa-solid fa-triangle-exclamation tw-text-red-600"></i>
                    </div>
                    <div class="tw-mt-3 tw-text-center sm:tw-mt-0 sm:tw-ml-4 sm:tw-text-left">
                        <h3 class="tw-text-lg tw-leading-6 tw-font-medium tw-text-gray-900" id="modal-title">
                            Validación
                        </h3>
                        <div class="tw-mt-2">
                            <p class="tw-text-sm tw-text-gray-500" id="modal-message">
                                Por favor, complete todos los campos obligatorios antes de continuar.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="tw-bg-gray-50 tw-px-4 tw-py-3 sm:tw-px-6 sm:tw-flex sm:tw-flex-row-reverse">
                <button type="button" onclick="closeValidationModal()" class="tw-w-full tw-inline-flex tw-items-center tw-justify-center tw-rounded-md tw-border tw-border-transparent tw-shadow-sm tw-px-4 tw-py-2 tw-bg-red-600 tw-text-base tw-font-medium tw-text-white hover:tw-bg-red-700 focus:tw-outline-none focus:tw-ring-2 focus:tw-ring-offset-2 focus:tw-ring-red-500 sm:tw-ml-3 sm:tw-w-auto sm:tw-text-sm">
                    <i class="fa-solid fa-check tw-mr-2"></i> Entendido
                </button>
            </div>
        </div>
    </div>
</div>

<!-- New Patient Modal -->
<div id="new-patient-modal" class="tw-fixed tw-inset-0 tw-z-[9999] tw-hidden tw-flex tw-items-center tw-justify-center tw-bg-gray-900/60 tw-backdrop-blur-sm tw-transition-opacity tw-duration-300 tw-opacity-0" aria-labelledby="new-patient-modal-title" role="dialog" aria-modal="true">
    <div id="new-patient-modal-content" class="tw-bg-white tw-rounded-2xl tw-shadow-2xl tw-w-11/12 tw-max-w-3xl tw-max-h-[85vh] tw-flex tw-flex-col tw-overflow-hidden tw-transform tw-scale-95 tw-transition-transform tw-duration-300">
        <div class="tw-px-6 tw-py-4 tw-border-b tw-border-gray-100 tw-flex tw-justify-between tw-items-center tw-bg-gray-50">
            <h3 class="tw-text-xl tw-font-bold tw-text-gray-800 tw-flex tw-items-center tw-gap-2">
                <i id="new-patient-modal-icon" class="fa-solid fa-user-plus tw-text-blue-600"></i>
                <span id="new-patient-modal-title">PACIENTE NUEVO</span>
            </h3>
            <button type="button" onclick="closeNewPatientModal()" class="tw-h-9 tw-w-9 tw-flex tw-items-center tw-justify-center tw-rounded-full tw-bg-transparent tw-border tw-border-gray-800 tw-text-gray-800 hover:tw-bg-gray-100 focus:tw-outline-none focus:tw-ring-2 focus:tw-ring-gray-200 tw-transition-all tw-duration-200">
                <i class="fa-solid fa-xmark tw-text-xl"></i>
            </button>
        </div>
        <div class="tw-p-6 tw-overflow-y-auto tw-flex-1 tw-text-left tw-text-gray-600 tw-text-sm tw-space-y-4">
            <div id="new-patient-modal-message">
            </div>
        </div>
        <div class="tw-px-6 tw-py-4 tw-border-t tw-border-gray-100 tw-bg-gray-50 tw-flex tw-justify-end">
            <button type="button" onclick="closeNewPatientModal()" class="tw-inline-flex tw-justify-center tw-items-center tw-gap-2 tw-rounded-xl tw-border tw-border-transparent tw-bg-blue-600 tw-px-6 tw-py-2.5 tw-text-sm tw-font-semibold tw-text-white tw-shadow-sm hover:tw-bg-blue-700 focus:tw-outline-none focus:tw-ring-2 focus:tw-ring-blue-500 focus:tw-ring-offset-2 tw-transition-colors">
                <i class="fa-solid fa-check"></i> Entendido
            </button>
        </div>
    </div>
</div>

<!-- Modal for selecting Multiple SIS -->
<div id="sisSelectionModal" class="tw-fixed tw-z-[9999] tw-inset-0 tw-overflow-y-auto" style="display: none;" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="tw-flex tw-items-end tw-justify-center tw-min-h-screen tw-pt-4 tw-px-4 tw-pb-20 tw-text-center sm:tw-block sm:tw-p-0">

        <!-- Background overlay -->
        <div class="tw-fixed tw-inset-0 tw-bg-gray-900 tw-bg-opacity-60 tw-transition-opacity tw-backdrop-blur-sm" aria-hidden="true" onclick="closeSisSelectionModal()"></div>

        <!-- This element is to trick the browser into centering the modal contents. -->
        <span class="tw-hidden sm:tw-inline-block sm:tw-align-middle sm:tw-h-screen" aria-hidden="true">&#8203;</span>

        <!-- Modal panel -->
        <div class="tw-inline-block tw-align-bottom tw-bg-white tw-rounded-2xl tw-text-left tw-overflow-hidden tw-shadow-2xl tw-transform tw-transition-all sm:tw-my-8 sm:tw-align-middle sm:tw-max-w-3xl sm:tw-w-full">

            <!-- Header -->
            <div class="tw-bg-white tw-px-6 tw-py-4 tw-border-b tw-border-gray-100 tw-flex tw-justify-between tw-items-center">
                <h3 class="tw-text-xl tw-font-bold tw-text-gray-800 tw-flex tw-items-center tw-gap-2" id="modal-title-sis">
                    <i class="fa-solid fa-layer-group tw-text-blue-600"></i> Selecciona un Seguro Activo
                </h3>
                <button type="button" onclick="closeSisSelectionModal()" class="tw-h-9 tw-w-9 tw-flex tw-items-center tw-justify-center tw-rounded-full tw-border tw-border-gray-300 tw-bg-transparent tw-text-gray-500 hover:tw-bg-gray-100 hover:tw-text-gray-800 focus:tw-outline-none focus:tw-ring-2 focus:tw-ring-gray-200 tw-transition-all tw-duration-200">
                    <i class="fa-solid fa-xmark tw-text-xl"></i>
                </button>
            </div>

            <!-- Body (Scrollable) -->
            <div class="tw-bg-gray-50 tw-px-6 tw-py-6 tw-max-h-[60vh] tw-overflow-y-auto">
                <p class="tw-text-sm tw-text-gray-600 tw-mb-4">
                    Hemos detectado más de un seguro SIS activo para este paciente. Por favor, haz clic en el seguro que deseas utilizar para esta cita:
                </p>

                <div id="sis-options-container" class="tw-flex tw-flex-col tw-gap-3">
                    <!-- Options will be injected here via JS -->
                </div>
            </div>

            <!-- Footer -->
            <div class="tw-bg-white tw-px-6 tw-py-4 tw-border-t tw-border-gray-100 tw-flex tw-justify-end">
                <button type="button" onclick="closeSisSelectionModal()" class="tw-inline-flex tw-justify-center tw-items-center tw-gap-2 tw-rounded-xl tw-border tw-border-transparent tw-bg-blue-600 tw-px-6 tw-py-2.5 tw-text-sm tw-font-semibold tw-text-white tw-shadow-sm hover:tw-bg-blue-700 focus:tw-outline-none focus:tw-ring-2 focus:tw-ring-blue-500 focus:tw-ring-offset-2 tw-transition-colors">
                    <i class="fa-solid fa-check"></i> Entendido
                </button>
            </div>
        </div>
    </div>
</div>

<!-- jQuery (Requerido por Select2) -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- Select2 JS -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script src="/Nueva_Pagina_HCaleta_2026/public/assets/js/agendarcita.js?v=<?php echo time(); ?>"></script>
<script src="/Nueva_Pagina_HCaleta_2026/public/assets/js/consultacita.js?v=<?php echo time(); ?>"></script>

<?php require_once 'partials/footer.php'; ?>