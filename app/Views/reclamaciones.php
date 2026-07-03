<?php include 'partials/header.php'; ?>

<link rel="stylesheet" href="/Nueva_Pagina_HCaleta_2026/public/assets/css/reclamaciones.css?v=<?php echo time(); ?>">

<!-- Select2 CSS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

<section class="reclamaciones-section">
    <!-- Banner Cabecera (Fuera del formulario) -->
    <div style="max-width: 950px; width: 95%; margin: 0 auto 15px auto;">
        <div class="rec-banner" style="margin-bottom: 0;">
            <i class="fa-solid fa-book-medical rec-banner-watermark"></i>
            <div class="rec-banner-content">
                <h1 class="rec-banner-title"><i class="fa-solid fa-book-medical" style="margin-right: 8px;"></i>Libro de Reclamaciones en Salud</h1>
                <p class="rec-banner-desc" style="margin-bottom: 0;">Registre su queja o reclamo si considera que sus derechos han sido vulnerados durante la atención de salud o en trámites administrativos.</p>
            </div>
        </div>
    </div>
    <div class="reclamaciones-container">

        <!-- Tab Navigation -->
        <div class="rec-tabs">
            <div class="rec-tabs-inner">
                <button class="rec-tab-btn active" onclick="switchTab('registrar')">Registrar Reclamación</button>
                <button class="rec-tab-btn" onclick="switchTab('consultar')">Consultar Estado</button>
            </div>
        </div>


        <!-- REGISTRAR TAB CONTENT -->
        <div id="tab-registrar" class="rec-tab-content">

            <!-- Stepper -->
            <div class="rec-stepper" id="stepper">
                <div class="rec-step active" id="indicator-step-1">
                    <div class="rec-step-circle">1</div>
                    <div class="rec-step-label">Identificación</div>
                </div>
                <div class="rec-step" id="indicator-step-2">
                    <div class="rec-step-circle">2</div>
                    <div class="rec-step-label">Detalle Suceso</div>
                </div>
                <div class="rec-step" id="indicator-step-3">
                    <div class="rec-step-circle">3</div>
                    <div class="rec-step-label">Detalle Reclamo</div>
                </div>
            </div>

            <!-- Form Wrapper -->
            <div class="rec-form-wrapper">
                <form id="form-reclamacion">

                    <!-- STEP 1: IDENTIFICACIÓN -->
                    <div class="rec-step-content active" id="step-1">
                        <h3 class="rec-step-title" style="color: #1e3a8a; font-weight: 900; letter-spacing: -0.5px;">PASO 1: IDENTIFICACIÓN DEL RECLAMANTE</h3>
                        <p class="rec-step-desc">Por favor ingrese sus datos personales de contacto para comunicarnos con usted.</p>

                        <div class="rec-form-group full-width">
                            <label class="rec-label">NOMBRES Y APELLIDOS COMPLETOS *</label>
                            <input type="text" name="nombres" id="nombres" class="rec-input" autocomplete="off" oninput="this.value = this.value.replace(/[^a-zA-ZáéíóúÁÉÍÓÚñÑ\s]/g, '');" required>
                            <span class="rec-error-msg">Este campo es obligatorio</span>
                        </div>

                        <div class="rec-grid-2">
                            <div class="rec-form-group">
                                <label class="rec-label">TIPO DE DOCUMENTO *</label>
                                <select name="tipo_documento" id="tipo_documento" class="rec-select" required>
                                    <option value="DNI">DNI</option>
                                    <option value="CE">Carnet de Extranjería</option>
                                    <option value="PASAPORTE">Pasaporte</option>
                                    <option value="CEDULA">Cédula de Identidad</option>
                                </select>
                            </div>
                            <div class="rec-form-group">
                                <label class="rec-label">NÚMERO DE DOCUMENTO *</label>
                                <input type="text" name="numero_documento" id="numero_documento" class="rec-input" autocomplete="off" oninput="this.value = this.value.replace(/[^0-9]/g, '');" required>
                                <span class="rec-error-msg">Este campo es obligatorio</span>
                            </div>
                        </div>

                        <div class="rec-form-group full-width">
                            <label class="rec-label">DOMICILIO COMPLETO (DIRECCIÓN, DISTRITO, PROVINCIA) *</label>
                            <input type="text" name="domicilio" id="domicilio" class="rec-input" autocomplete="off" required>
                            <span class="rec-error-msg">Este campo es obligatorio</span>
                        </div>

                        <div class="rec-grid-2">
                            <div class="rec-form-group">
                                <label class="rec-label">TELÉFONO / CELULAR *</label>
                                <input type="text" name="telefono" id="telefono" class="rec-input" autocomplete="off" maxlength="9" oninput="this.value = this.value.replace(/[^0-9]/g, '');" required>
                                <span class="rec-error-msg">Este campo es obligatorio</span>
                            </div>
                            <div class="rec-form-group">
                                <label class="rec-label">CORREO ELECTRÓNICO *</label>
                                <input type="email" name="correo" id="correo" class="rec-input" autocomplete="off" required>
                                <span class="rec-error-msg">Correo válido obligatorio</span>
                            </div>
                        </div>

                        <div class="rec-checkbox-group">
                            <input type="checkbox" name="menor_edad" id="chk-menor-edad" value="1" onchange="toggleTutorSection()">
                            <label for="chk-menor-edad" class="rec-checkbox-label">La persona reclamante es menor de edad</label>
                        </div>

                        <!-- Tutor Section -->
                        <div class="rec-tutor-section" id="section-tutor">
                            <div class="rec-tutor-header">
                                <h4 style="color: #1e3a8a; font-weight: 900; letter-spacing: -0.5px;">DATOS DEL REPRESENTANTE LEGAL</h4>
                                <p>Obligatorio por ley cuando el reclamante directo es un menor.</p>
                            </div>

                            <div class="rec-form-group full-width">
                                <label class="rec-label">NOMBRES Y APELLIDOS DEL TUTOR </label>
                                <input type="text" name="tutor_nombres" id="tutor_nombres" class="rec-input" autocomplete="off" oninput="this.value = this.value.replace(/[^a-zA-ZáéíóúÁÉÍÓÚñÑ\s]/g, '');">
                                <span class="rec-error-msg">Obligatorio si es menor</span>
                            </div>

                            <div class="rec-grid-2">
                                <div class="rec-form-group">
                                    <label class="rec-label">TIPO DOCUMENTO</label>
                                    <select name="tutor_tipo_documento" class="rec-select">
                                        <option value="DNI">DNI </option>
                                        <option value="CE">Carnet de Extranjería</option>
                                        <option value="PASAPORTE">Pasaporte</option>
                                        <option value="CEDULA">Cédula de Identidad</option>
                                    </select>
                                </div>
                                <div class="rec-form-group">
                                    <label class="rec-label">N° DOCUMENTO</label>
                                    <input type="text" name="tutor_numero_documento" id="tutor_numero_documento" class="rec-input" autocomplete="off" oninput="this.value = this.value.replace(/[^0-9]/g, '');">
                                    <span class="rec-error-msg">Obligatorio</span>
                                </div>
                            </div>

                            <div class="rec-grid-2">
                                <div class="rec-form-group">
                                    <label class="rec-label">E-MAIL DEL TUTOR</label>
                                    <input type="email" name="tutor_correo" id="tutor_correo" class="rec-input" autocomplete="off">
                                </div>
                                <div class="rec-form-group">
                                    <label class="rec-label">TELÉFONO DEL TUTOR</label>
                                    <input type="text" name="tutor_telefono" id="tutor_telefono" class="rec-input" autocomplete="off" maxlength="9" oninput="this.value = this.value.replace(/[^0-9]/g, '');">
                                </div>
                            </div>
                            <div class="rec-form-group full-width">
                                <label class="rec-label">DOMICILIO DEL TUTOR</label>
                                <input type="text" name="tutor_domicilio" id="tutor_domicilio" class="rec-input" autocomplete="off">
                            </div>
                        </div>

                        <div class="rec-form-actions">
                            <button type="button" class="rec-btn rec-btn-primary" onclick="nextStep(2)">Siguiente Paso &rarr;</button>
                        </div>
                    </div>

                    <!-- STEP 2: DETALLE DEL SERVICIO -->
                    <div class="rec-step-content" id="step-2">
                        <h3 class="rec-step-title" style="color: #1e3a8a; font-weight: 900; letter-spacing: -0.5px;">PASO 2: DETALLE DEL SERVICIO O SUCESO</h3>
                        <p class="rec-step-desc">Defina en qué área o circunstancia se originó el inconveniente.</p>

                        <div class="rec-grid-2">
                            <div class="rec-form-group">
                                <label class="rec-label">ÁREA / SERVICIO DONDE OCURRIÓ *</label>
                                <select name="area_servicio" id="area_servicio" class="rec-select" required>
                                    <option value="">Seleccione...</option>
                                    <?php if (!empty($servicios)): ?>
                                        <?php foreach ($servicios as $srv): ?>
                                            <option value="<?= htmlspecialchars($srv['nombre']) ?>"><?= htmlspecialchars($srv['nombre']) ?></option>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </select>
                                <span class="rec-error-msg">Seleccione un área</span>
                            </div>
                            <div class="rec-form-group">
                                <label class="rec-label">FECHA DEL INCONVENIENTE *</label>
                                <input type="date" name="fecha_inconveniente" id="fecha_inconveniente" class="rec-input" required>
                                <span class="rec-error-msg">Seleccione la fecha</span>
                            </div>
                        </div>

                        <div class="rec-form-group full-width">
                            <label class="rec-label">PERSONAL INVOLUCRADO (OPCIONAL)</label>
                            <input type="text" name="personal_involucrado" id="personal_involucrado" class="rec-input" autocomplete="off" oninput="this.value = this.value.replace(/[^a-zA-ZáéíóúÁÉÍÓÚñÑ\s]/g, '');">
                        </div>

                        <div class="rec-form-actions" style="justify-content: space-between;">
                            <button type="button" class="rec-btn rec-btn-secondary" onclick="prevStep(1)">&larr; Atrás</button>
                            <button type="button" class="rec-btn rec-btn-primary" onclick="nextStep(3)">Siguiente Paso &rarr;</button>
                        </div>
                    </div>

                    <!-- STEP 3: DETALLE DE LA RECLAMACIÓN -->
                    <div class="rec-step-content" id="step-3">
                        <h3 class="rec-step-title" style="color: #1e3a8a; font-weight: 900; letter-spacing: -0.5px;">PASO 3: DETALLE DE LA RECLAMACIÓN</h3>
                        <p class="rec-step-desc">Explique a detalle qué ocurrió y cuál es su requerimiento específico.</p>

                        <div class="rec-form-group full-width">
                            <label class="rec-label">TIPO DE DISCONFORMIDAD *</label>
                            <div class="rec-radio-cards">
                                <label class="rec-radio-card">
                                    <input type="radio" name="tipo_disconformidad" value="RECLAMO" checked>
                                    <div class="rec-radio-content">
                                        <h4>RECLAMO</h4>
                                        <p>Por disconformidades del servicio médico o cobros.</p>
                                    </div>
                                </label>
                                <label class="rec-radio-card">
                                    <input type="radio" name="tipo_disconformidad" value="QUEJA">
                                    <div class="rec-radio-content">
                                        <h4>QUEJA</h4>
                                        <p>Por maltrato, demoras en atención o infraestructura.</p>
                                    </div>
                                </label>
                            </div>
                        </div>

                        <div class="rec-form-group full-width">
                            <label class="rec-label">DETALLE DE LOS HECHOS DISCONFORMES (¿QUÉ SUCEDIÓ?) *</label>
                            <textarea name="detalle_hechos" id="detalle_hechos" class="rec-textarea" required></textarea>
                            <span class="rec-error-msg">Detalle requerido</span>
                        </div>

                        <div class="rec-form-group full-width">
                            <label class="rec-label">PEDIDO O SOLICITUD CONCRETA DEL USUARIO *</label>
                            <textarea name="pedido_solicitud" id="pedido_solicitud" class="rec-textarea" required></textarea>
                            <span class="rec-error-msg">Solicitud requerida</span>
                        </div>

                        <div class="rec-form-group full-width">
                            <label class="rec-label">¿AUTORIZA LA NOTIFICACIÓN DEL RESULTADO DEL RECLAMO A SU CORREO ELECTRÓNICO? *</label>
                            <div class="rec-radio-inline">
                                <label><input type="radio" name="autoriza_correo" value="si" checked> Sí, autorizo</label>
                                <label><input type="radio" name="autoriza_correo" value="no"> No autorizo</label>
                            </div>
                        </div>

                        <div class="rec-checkbox-group" style="background: transparent; border: 1px solid #e2e8f0;">
                            <input type="checkbox" id="chk-datos" required>
                            <label for="chk-datos" class="rec-checkbox-label" style="font-weight: 400; font-size: 13px;">
                                Autorizo de forma expresa el tratamiento de mis datos personales para la gestión de este trámite, conforme a la <strong>Ley N° 29733</strong> (Ley de Protección de Datos Personales en el Perú) y declaro bajo juramento que toda la información brindada es fidedigna.
                            </label>
                        </div>
                        <span id="error-datos" class="rec-error-msg" style="display:none; margin-top:-15px; margin-bottom:15px; padding-left:15px;">Debe aceptar los términos</span>

                        <!-- INDECOPI LEGAL BOX -->
                        <div class="rec-legal-box">
                            <h5><i class="fa-solid fa-scale-balanced"></i> Información Legal Obligatoria</h5>
                            <ul>
                                <li><strong>RECLAMO:</strong> Disconformidad relacionada a los servicios médicos o atenciones de salud brindadas por el hospital.</li>
                                <li><strong>QUEJA:</strong> Disconformidad no relacionada a los servicios de salud; por ejemplo, maltrato, demoras en atención o infraestructura.</li>
                                <li><strong>PLAZO DE RESPUESTA:</strong> El Hospital deberá dar respuesta a su comunicación en un plazo máximo e improrrogable de <strong>quince (15) días hábiles</strong> (Ley N° 31435).</li>
                                <li><strong>INDECOPI:</strong> La formulación del reclamo no impide acudir a otras vías de solución de controversias ni es requisito previo para presentar una denuncia ante el INDECOPI.</li>
                            </ul>
                        </div>

                        <div class="rec-form-actions" style="justify-content: space-between;">
                            <button type="button" class="rec-btn rec-btn-secondary" onclick="prevStep(2)">&larr; Atrás</button>
                            <button type="button" id="btn-submit" class="rec-btn rec-btn-primary" onclick="submitForm()">Enviar Reclamación <i class="fa-solid fa-paper-plane"></i></button>
                        </div>
                    </div>

                    <!-- SUCCESS SCREEN -->
                    <div class="rec-step-content" id="step-success">
                        <div class="rec-success">
                            <h2>Reclamación Recibida Correctamente</h2>
                            <p>Su queja o reclamo ha sido incorporado en el sistema con el siguiente código correlativo:</p>

                            <div class="rec-ticket">
                                <div class="rec-ticket-header">
                                    <div class="ticket-header-title">
                                        <span>CONSTANCIA DE RECLAMACIÓN</span>
                                    </div>
                                    <div class="ticket-header-code">
                                        <strong id="res-codigo">HLC-2026-00001</strong>
                                    </div>
                                </div>
                                <div class="rec-ticket-grid">
                                    <div class="rec-ticket-item">
                                        <span>FECHA Y HORA:</span>
                                        <strong id="res-fecha">17/06/2026 10:53:39</strong>
                                    </div>
                                    <div class="rec-ticket-item">
                                        <span>TIPO DE HOJA:</span>
                                        <strong id="res-tipo">RECLAMO</strong>
                                    </div>
                                    <div class="rec-ticket-item">
                                        <span>USUARIO RECLAMANTE:</span>
                                        <strong id="res-usuario">Pedro Castillo</strong>
                                    </div>
                                    <div class="rec-ticket-item">
                                        <span>N° DOCUMENTO:</span>
                                        <strong id="res-documento">43985874</strong>
                                    </div>
                                    <div class="rec-ticket-item" style="grid-column: 1 / -1;">
                                        <span>CORREO REGISTRADO:</span>
                                        <strong id="res-correo">ELPATRON@PATRON.COM</strong>
                                    </div>
                                </div>
                                <div class="rec-ticket-footer">
                                    Se ha enviado una copia detallada a su correo. El hospital evaluará su reclamación y emitirá respuesta oficial en un plazo máximo de <strong>15 días hábiles</strong> (Ley N.° 31435).
                                </div>
                            </div>

                            <div class="rec-success-actions">
                                <button type="button" class="rec-btn rec-btn-primary" onclick="window.print()"><i class="fa-solid fa-print"></i> Imprimir Constancia</button>
                                <button type="button" class="rec-btn rec-btn-secondary" onclick="resetForm()"><i class="fa-solid fa-plus"></i> Registrar Otro Reclamo</button>
                            </div>
                        </div>
                    </div>

                </form>
            </div>
        </div>

        <!-- CONSULTAR TAB CONTENT -->
        <div id="tab-consultar" class="rec-tab-content" style="display: none;">
            <div class="rec-form-wrapper">
                <h3 style="color: #1e3a8a; font-weight: 900; margin: 0 0 25px 0; border-bottom: 2px solid #f1f5f9; padding-bottom: 15px;">Consultar Estado de Reclamación</h3>

                <!-- Selector de tipo de búsqueda (Visual) -->
                <div class="rec-search-selector">
                    <label class="rec-radio-label">
                        <input type="radio" name="search_type_rec" value="codigo" checked class="rec-radio-input">
                        Búsqueda por código
                    </label>
                </div>

                <form id="form-consultar" novalidate onsubmit="consultarEstado(event)">
                    <div style="display: grid; grid-template-columns: 1.5fr 1fr auto; gap: 20px; align-items: end; margin-bottom: 32px; width: 100%;">
                        <div class="rec-form-group" style="margin-bottom: 0; position: relative;">
                            <label class="rec-label" style="display: block; font-size: 13px; font-weight: 700; color: #64748b; margin-bottom: 8px; text-transform: uppercase;">CÓDIGO DE RECLAMACIÓN *</label>
                            <input type="text" id="con-codigo" style="width: 100%; height: 45px; padding: 10px 15px; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 14px; outline: none; transition: border 0.3s;" onfocus="this.style.borderColor='#3b82f6'" onblur="this.style.borderColor='#e2e8f0'" oninput="this.classList.remove('error'); if(this.nextElementSibling) this.nextElementSibling.style.display='none';" autocomplete="off" required>
                            <span class="rec-error-msg" style="position: absolute; top: 100%; left: 0; white-space: nowrap; margin-top: 4px; display: none;">Este campo es obligatorio</span>
                        </div>

                        <div class="rec-form-group" style="margin-bottom: 0; position: relative;">
                            <label class="rec-label" style="display: block; font-size: 13px; font-weight: 700; color: #64748b; margin-bottom: 8px; text-transform: uppercase;">NÚMERO DE DOCUMENTO (DNI/CE) *</label>
                            <input type="text" id="con-documento" style="width: 100%; height: 45px; padding: 10px 15px; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 14px; outline: none; transition: border 0.3s;" onfocus="this.style.borderColor='#3b82f6'" onblur="this.style.borderColor='#e2e8f0'" maxlength="8" oninput="this.value = this.value.replace(/[^0-9]/g, ''); this.classList.remove('error'); if(this.nextElementSibling) this.nextElementSibling.style.display='none';" autocomplete="off" required>
                            <span class="rec-error-msg" style="position: absolute; top: 100%; left: 0; white-space: nowrap; margin-top: 4px; display: none;">Este campo es obligatorio</span>
                        </div>

                        <button type="submit" id="btn-consultar" class="rec-btn rec-btn-primary" style="display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 12px 25px; border-radius: 8px; font-size: 14px; font-weight: 600; margin-bottom: 0; white-space: nowrap;">
                            Consultar Estado <i class="fa-solid fa-magnifying-glass"></i>
                        </button>
                    </div>

                    <!-- Alerta Informativa -->
                    <div id="alerta_informativa_consulta" style="background: #f0f9ff; padding: 15px; border-radius: 8px; font-size: 13px; color: #0284c7; margin-top: 25px;">
                        <i class="fa-solid fa-circle-info" style="margin-right: 5px;"></i> La información de reclamaciones disponible en esta plataforma es obtenida directamente de los registros oficiales, garantizando su autenticidad y actualización.
                    </div>

                    <!-- Contenedor de Carga (Efecto Flotante) -->
                    <div id="loading_container_consulta" style="display: none; width: 100%; margin-top: 15px; text-align: center; padding: 40px 20px;">
                        <div style="color: #3b82f6; font-size: 2.5rem; margin-bottom: 15px;">
                            <i class="fa-solid fa-circle-notch fa-spin"></i>
                        </div>
                        <div style="color: #475569; font-weight: 600; font-size: 15px;">
                            Buscando reclamación en el sistema...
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
                                    <h3 style="margin: 0; color: #16a34a; font-size: 18px; font-weight: 700;">Reclamación encontrada</h3>
                                    <p style="margin: 5px 0 0 0; color: #64748b; font-size: 14px;">Detalle y estado actual de su reclamo/queja.</p>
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
                                <h4 style="margin: 0 0 30px 0; color: #1e3a8a; font-size: 16px; font-weight: 700;">Estado de su reclamación</h4>
                                <div style="position: relative;">
                                    <div style="position: absolute; left: 15px; top: 15px; bottom: 30px; width: 2px; border-left: 2px dashed #e2e8f0; z-index: 1;"></div>
                                    <div id="timeline_line_progress" style="position: absolute; left: 15px; top: 15px; height: 0%; width: 2px; border-left: 2px solid #22c55e; z-index: 1; transition: height 0.3s ease;"></div>

                                    <!-- Paso 1 -->
                                    <div style="display: flex; gap: 20px; margin-bottom: 30px; position: relative; z-index: 2;">
                                        <div id="step1_icon" style="width: 32px; height: 32px; border-radius: 50%; background: white; border: 2px solid #cbd5e1; display: flex; align-items: center; justify-content: center; flex-shrink: 0; outline: 1px solid transparent;"></div>
                                        <div style="flex: 1; padding-top: 4px;">
                                            <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 5px;">
                                                <div>
                                                    <p id="step1_title" style="margin: 0; font-weight: 700; color: #334155; font-size: 15px;">Reclamación registrada</p>
                                                    <p style="margin: 5px 0 0 0; font-size: 13px; color: #475569;">Su reclamo o queja ha sido registrada correctamente.</p>
                                                </div>
                                                <div id="step1_badge" style="display:none; background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 6px; padding: 4px 10px; text-align: center; flex-shrink: 0; margin-left: 10px;">
                                                    <p id="res_fecha_registro_box" style="margin: 0; font-size: 11px; color: #166534; font-weight: 700;"></p>
                                                    <p id="res_hora_registro_box" style="margin: 0; font-size: 11px; color: #166534;"></p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Paso 2 -->
                                    <div style="display: flex; gap: 20px; margin-bottom: 30px; position: relative; z-index: 2;">
                                        <div id="step2_icon" style="width: 32px; height: 32px; border-radius: 50%; background: white; border: 2px solid #cbd5e1; display: flex; align-items: center; justify-content: center; flex-shrink: 0; outline: 1px solid transparent;"></div>
                                        <div style="flex: 1; padding-top: 4px;">
                                            <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 5px;">
                                                <div>
                                                    <p id="step2_title" style="margin: 0; font-weight: 700; color: #334155; font-size: 15px;">En revisión por OAU</p>
                                                    <p style="margin: 5px 0 0 0; font-size: 13px; color: #475569;">La Oficina de Atención al Usuario está procesando su expediente.</p>
                                                </div>
                                                <div id="step2_badge" style="display:none; background: #fff7ed; border: 1px solid #ffedd5; border-radius: 6px; padding: 4px 10px; text-align: center; flex-shrink: 0; margin-left: 10px;">
                                                    <p id="step2_badge_title" style="margin: 0; font-size: 11px; color: #ea580c; font-weight: 700;">Actual</p>
                                                    <p id="res_fecha_revision_box" style="margin: 0; font-size: 10px; color: #ea580c;"></p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Paso 3 -->
                                    <div style="display: flex; gap: 20px; margin-bottom: 30px; position: relative; z-index: 2;">
                                        <div id="step3_icon" style="width: 32px; height: 32px; border-radius: 50%; background: white; border: 2px solid #cbd5e1; display: flex; align-items: center; justify-content: center; flex-shrink: 0; outline: 1px solid transparent;"></div>
                                        <div style="flex: 1; padding-top: 4px;">
                                            <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 5px;">
                                                <div>
                                                    <p id="step3_title" style="margin: 0; font-weight: 700; color: #334155; font-size: 15px;">Evaluación de la solicitud</p>
                                                    <p style="margin: 5px 0 0 0; font-size: 13px; color: #64748b;">Su expediente se derivará al área competente para el descargo correspondiente.</p>
                                                </div>
                                                <div id="step3_badge" style="display:none; background: #fff7ed; border: 1px solid #ffedd5; border-radius: 6px; padding: 4px 10px; text-align: center; flex-shrink: 0; margin-left: 10px;">
                                                    <p id="step3_badge_title" style="margin: 0; font-size: 11px; color: #ea580c; font-weight: 700;">Actual</p>
                                                    <p id="res_fecha_evaluacion_box" style="margin: 0; font-size: 10px; color: #ea580c;"></p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Paso 4 -->
                                    <div style="display: flex; gap: 20px; position: relative; z-index: 2;">
                                        <div id="step4_icon" style="width: 32px; height: 32px; border-radius: 50%; background: white; border: 2px solid #cbd5e1; display: flex; align-items: center; justify-content: center; flex-shrink: 0; outline: 1px solid transparent;"></div>
                                        <div style="flex: 1; padding-top: 4px;">
                                            <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 5px;">
                                                <div>
                                                    <p id="step4_title" style="margin: 0; font-weight: 700; color: #334155; font-size: 15px;">Notificación oficial de resolución</p>
                                                    <p style="margin: 5px 0 0 0; font-size: 13px; color: #64748b;">Le informaremos formalmente la respuesta dentro de los plazos de ley.</p>
                                                </div>
                                                <div id="step4_badge" style="display:none; background: #fff7ed; border: 1px solid #ffedd5; border-radius: 6px; padding: 4px 10px; text-align: center; flex-shrink: 0; margin-left: 10px;">
                                                    <p id="step4_badge_title" style="margin: 0; font-size: 11px; color: #ea580c; font-weight: 700;">Actual</p>
                                                    <p id="res_fecha_resolucion_box" style="margin: 0; font-size: 10px; color: #ea580c;"></p>
                                                </div>
                                            </div>
                                            <!-- Caja para mostrar la respuesta si la hay -->
                                            <div id="resolucion_texto_box" style="display:none; margin-top: 15px; padding: 15px; background-color: #f8fafc; border-radius: 8px; border: 1px solid #e2e8f0;">
                                                <p style="margin: 0 0 5px 0; font-size: 13px; font-weight: bold; color: #1e3a8a;">Respuesta de Resolución:</p>
                                                <p id="resolucion_texto_content" style="margin: 0 0 15px 0; font-size: 13px; color: #334155; line-height: 1.5;"></p>
                                                <div id="resolucion_pdf_container" style="display:none; margin-top: 10px;">
                                                    <a href="#" id="resolucion_pdf_btn" target="_blank" style="display: inline-flex; align-items: center; gap: 8px; background-color: #ef4444; color: white; padding: 10px 20px; border-radius: 6px; text-decoration: none; font-weight: 600; font-size: 13px; transition: background 0.3s;" onmouseover="this.style.backgroundColor='#dc2626'" onmouseout="this.style.backgroundColor='#ef4444'">
                                                        <i class="fa-solid fa-file-pdf" style="font-size: 16px;"></i> Descargar archivo
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>

                            <!-- Cajas Inferiores -->
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                                <div style="background: #fffbeb; border: 1px solid #fef3c7; border-radius: 12px; padding: 20px;">
                                    <div style="display: flex; gap: 10px; margin-bottom: 15px;">
                                        <i class="fa-solid fa-gavel" style="color: #d97706; font-size: 24px;"></i>
                                        <div>
                                            <p style="margin: 0 0 5px 0; font-size: 11px; color: #b45309; font-weight: 700; text-transform: uppercase;">Tiempo máximo legal de respuesta</p>
                                            <p style="margin: 0; font-size: 16px; color: #1e293b; font-weight: 800;">15 días hábiles</p>
                                        </div>
                                    </div>
                                    <p style="margin: 0; font-size: 12px; color: #475569;">Conforme a la Ley N° 31435, se le responderá en este plazo improrrogable.</p>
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
                                    <p style="margin: 0 0 5px 0; font-size: 14px; color: #1e3a8a; font-weight: 700;">Información legal importante</p>
                                    <p style="margin: 0; font-size: 12px; color: #475569;">La presentación de su reclamo no impide que acuda a otras vías como INDECOPI o SUSALUD en caso de no obtener una respuesta satisfactoria.</p>
                                </div>
                            </div>
                            <button type="button" style="background: white; border: 1px solid #e2e8f0; color: #3b82f6; font-weight: 600; font-size: 13px; padding: 8px 16px; border-radius: 8px; cursor: pointer; display: flex; align-items: center; gap: 8px; flex-shrink: 0; transition: background 0.3s;" onmouseover="this.style.background='#f1f5f9'" onmouseout="this.style.background='white'">
                                <i class="fa-solid fa-headset"></i> Oficina de Atención al Usuario
                            </button>
                        </div>

                        <div style="text-align: center; margin-top: 30px;">
                            <button type="button" class="rec-btn rec-btn-secondary" onclick="ocultarResultadoConsulta()" style="padding: 12px 30px; border-radius: 8px; font-size: 15px; font-weight: 600; display: inline-block;">
                                &larr; Volver a consultar
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

    </div>

    <!-- Indecopi Info Outside Card -->
    <div style="max-width: 950px; width: 95%; margin: 20px auto 0 auto; padding: 0;">
        <div class="indecopi-card">
            <div style="flex-shrink: 0;">
                <img src="/Nueva_Pagina_HCaleta_2026/public/assets/img/indecopi/indecopi.png" alt="Indecopi" style="height: 50px;">
            </div>
            <div style="font-size: 13px; color: #475569; line-height: 1.6;">
                <div style="color: #1e4b70; font-size: 15px; margin-bottom: 5px;">Este establecimiento cuenta con un <strong>Libro de Reclamaciones</strong></div>
                Conforme a la <strong>Ley N.° 29571</strong> — Código de Protección y Defensa del Consumidor. Si no se resuelve su reclamo en el plazo legal (<strong>15 días hábiles</strong>), puede acudir a <strong>INDECOPI</strong>:<br>
                <a href="https://www.indecopi.gob.pe" target="_blank" style="color: #0d6efd; text-decoration: underline; font-weight: 600;">www.indecopi.gob.pe</a> o llamar al <strong>224-7777</strong> (Lima) / <strong>0800-4-4040</strong> (provincias, gratuito).
            </div>
        </div>
    </div>
</section>

<!-- Tailwind Modal -->
<div id="validation-modal" class="tw-fixed tw-inset-0 tw-hidden" style="z-index: 9999;" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="tw-flex tw-items-end tw-justify-center tw-min-h-screen tw-pt-4 tw-px-4 tw-pb-20 tw-text-center sm:tw-block sm:tw-p-0">
        <div class="tw-fixed tw-inset-0 tw-bg-gray-500 tw-bg-opacity-75 tw-transition-opacity" aria-hidden="true" onclick="closeValidationModal()"></div>
        <span class="tw-hidden sm:tw-inline-block sm:tw-align-middle sm:tw-h-screen" aria-hidden="true">&#8203;</span>
        <div class="tw-inline-block tw-align-bottom tw-bg-white tw-rounded-lg tw-text-left tw-overflow-hidden tw-shadow-xl tw-transform tw-transition-all sm:tw-my-8 sm:tw-align-middle sm:tw-max-w-sm sm:tw-w-full">
            <div class="tw-bg-white tw-px-4 tw-pt-5 tw-pb-4 sm:tw-p-6 sm:tw-pb-4">
                <div class="sm:tw-flex sm:tw-items-start">
                    <div class="tw-mx-auto tw-flex-shrink-0 tw-flex tw-items-center tw-justify-center tw-h-12 tw-w-12 tw-rounded-full tw-bg-red-100 sm:tw-mx-0 sm:tw-h-10 sm:tw-w-10">
                        <i class="fa-solid fa-triangle-exclamation tw-text-red-600"></i>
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

<!-- jQuery y Select2 -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script src="/Nueva_Pagina_HCaleta_2026/public/assets/js/reclamaciones.js?v=<?= time() ?>"></script>

<?php include 'partials/footer.php'; ?>