<?php include 'partials/header.php'; ?>

<!-- Archivo CSS extraído y enlazado -->
<link rel="stylesheet" href="/Nueva_Pagina_HCaleta_2026/public/assets/css/hclinica.css?v=<?php echo time(); ?>">

<section class="hclinica-section">

    <!-- Banner Cabecera -->
    <div class="hclinica-banner-container">
        <div class="hclinica-banner">

            <i class="fa-solid fa-notes-medical hclinica-banner-icon"></i>

            <div class="hclinica-banner-content">
                <h1 class="hclinica-banner-title">
                    <i class="fa-solid fa-notes-medical" style="margin-right: 8px;"></i> Consulta de Historia Clínica
                </h1>
                <p class="hclinica-banner-text">
                    Consulte de forma rápida su número de historia clínica y verifique que sus datos personales de registro estén actualizados en el sistema.
                </p>
            </div>
        </div>
    </div>

    <!-- Contenedor Principal -->
    <div class="hclinica-container">

        <!-- Formulario de Búsqueda (Bosquejo) -->
        <div class="hclinica-search-box">
            <h3 class="hclinica-search-title" style="color: #1e3a8a; font-weight: 900; letter-spacing: -0.5px;">Consultar Datos del Paciente</h3>

            <!-- Selector de tipo de búsqueda -->
            <div class="hclinica-search-selector">
                <label class="hclinica-radio-label">
                    <input type="radio" name="search_type" value="dni" checked class="hclinica-radio-input">
                    Búsqueda por DNI
                </label>
                <label class="hclinica-radio-label">
                    <input type="radio" name="search_type" value="apellidos" class="hclinica-radio-input">
                    Búsqueda por Apellidos
                </label>
            </div>

            <form id="formBusquedaHC" action="#" method="POST">

                <div id="busqueda_row" class="hclinica-form-row">

                    <!-- Columna 1: DNI o Apellido Paterno (Cambiante) -->
                    <div class="hclinica-form-col">
                        <label id="lbl_param1" class="hclinica-form-label">Número de DNI</label>
                        <input type="text" id="input_param1" name="dni" class="hclinica-form-input" autocomplete="off">
                        <div id="error_param1" class="hclinica-form-error">Este campo es obligatorio</div>
                    </div>

                    <!-- Columna Extra: Apellido Materno (Oculta inicialmente) -->
                    <div id="col_materno" class="hclinica-form-col" style="display: none;">
                        <label class="hclinica-form-label">Apellido Materno</label>
                        <input type="text" id="input_materno" name="materno" class="hclinica-form-input" autocomplete="off">
                        <div id="error_materno" class="hclinica-form-error">Este campo es obligatorio</div>
                    </div>

                    <!-- Columna 2: Fecha de Nacimiento (Fija) -->
                    <div class="hclinica-form-col">
                        <label class="hclinica-form-label">Fecha de Nacimiento</label>
                        <input type="date" id="input_fecha_nac" name="fecha_nac" class="hclinica-form-input">
                        <div id="error_fecha_nac" class="hclinica-form-error">Este campo es obligatorio</div>
                    </div>

                    <!-- Columna 3: Botón Buscar -->
                    <div>
                        <button type="submit" class="hclinica-btn-search">
                            <i class="fa-solid fa-magnifying-glass"></i> Consultar Historia
                        </button>
                    </div>
                </div>

                <!-- Alerta Informativa -->
                <div id="info_alert" class="hclinica-alert-info">
                    <i class="fa-solid fa-circle-info hclinica-alert-icon"></i> La información de citas disponible en esta plataforma es obtenida directamente de los registros oficiales, garantizando su autenticidad y actualización.
                </div>
            </form>

            <!-- Contenedor de Resultados -->
            <div id="resultados_container">
                <div class="hclinica-results-card">
                    <div class="hclinica-results-header">
                        <h3 class="hclinica-results-title">Resultados de la Búsqueda</h3>
                    </div>
                    <div class="table-responsive">
                        <table class="hclinica-table">
                            <thead>
                                <tr>
                                    <th>N° Doc</th>
                                    <th>Apellidos y Nombres</th>
                                    <th>F. Nacimiento</th>
                                    <th>Sexo</th>
                                    <th>N° Historia</th>
                                </tr>
                            </thead>
                            <tbody id="tabla_body">
                                <!-- JS fill -->
                            </tbody>
                        </table>
                    </div>
                    <!-- Paginación -->
                    <div id="paginacion_container" class="hclinica-pagination">
                        <span id="paginacion_info" class="hclinica-pagination-info">Mostrando 1 a 5 de 10</span>
                        <div class="hclinica-pagination-buttons">
                            <button type="button" id="btn_prev" class="hclinica-btn-page">Anterior</button>
                            <button type="button" id="btn_next" class="hclinica-btn-page">Siguiente</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Contenedor de Carga (Efecto Flotante) -->
            <div id="loading_container">
                <div class="hclinica-loading-icon">
                    <i class="fa-solid fa-circle-notch fa-spin"></i>
                </div>
                <div class="hclinica-loading-text">
                    Buscando paciente en el sistema...
                </div>
                <div class="hclinica-loading-subtext">
                    Por favor, espere un momento
                </div>
            </div>
        </div>

        <!-- Modal de Validación (Estilo Reclamaciones) -->
        <div id="validationModal">
            <!-- Overlay oscuro -->
            <div class="hclinica-modal-overlay"></div>

            <!-- Contenedor del Modal -->
            <div class="hclinica-modal-wrapper">
                <div class="hclinica-modal-content">

                    <div class="hclinica-modal-body">
                        <div class="hclinica-modal-flex">
                            <!-- Icono de advertencia rojo -->
                            <div class="hclinica-modal-icon-container">
                                <i class="fa-solid fa-triangle-exclamation hclinica-modal-icon"></i>
                            </div>
                            <div class="hclinica-modal-text-container">
                                <h3 class="hclinica-modal-title" id="modal-title">Validación</h3>
                                <p class="hclinica-modal-message" id="modal-message">
                                    El campo es obligatorio.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="hclinica-modal-footer">
                        <button type="button" class="hclinica-btn-modal">
                            <i class="fa-solid fa-check"></i> Entendido
                        </button>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>

<!-- Archivo JS extraído y enlazado -->
<script src="/Nueva_Pagina_HCaleta_2026/public/assets/js/hclinica.js?v=<?= time() ?>"></script>

<?php include 'partials/footer.php'; ?>