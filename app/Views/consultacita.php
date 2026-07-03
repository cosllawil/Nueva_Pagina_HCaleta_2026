<?php include 'partials/header.php'; ?>

<!-- Archivo CSS exclusivo para esta vista -->
<link rel="stylesheet" href="/Nueva_Pagina_HCaleta_2026/public/assets/css/consultacita.css?v=<?php echo time(); ?>">

<section class="consultacita-section">

    <!-- Banner Cabecera -->
    <div class="consultacita-banner-container">
        <div class="consultacita-banner">
            <!-- Icono de calendario -->
            <i class="fa-solid fa-calendar-check consultacita-banner-icon"></i>

            <div class="consultacita-banner-content">
                <h1 class="consultacita-banner-title">
                    <i class="fa-solid fa-calendar-check" style="margin-right: 8px;"></i> Consulta de Citas
                </h1>
                <p class="consultacita-banner-text">
                    Verifique el estado y la programación de sus citas médicas en el sistema de manera fácil y segura.
                </p>
            </div>
        </div>
    </div>

    <!-- Contenedor Principal -->
    <div class="consultacita-container">

        <!-- Formulario de Búsqueda (Bosquejo) -->
        <div class="consultacita-search-box">
            <h3 class="consultacita-title" style="color: #1e3a8a; font-weight: 900; letter-spacing: -0.5px;">Consultar Cita del Paciente</h3>

            <!-- Selector de tipo de búsqueda -->
            <div class="consultacita-search-selector">
                <label class="consultacita-radio-label">
                    <input type="radio" name="search_type" value="dni" checked class="consultacita-radio-input">
                    Búsqueda por DNI
                </label>
                <label class="consultacita-radio-label">
                    <input type="radio" name="search_type" value="apellidos" class="consultacita-radio-input">
                    Búsqueda por Apellidos
                </label>
            </div>

            <form id="formBusquedaCita" action="#" method="POST">

                <div id="busqueda_row" class="consultacita-form-row">

                    <!-- Columna 1: DNI o Apellido Paterno (Cambiante) -->
                    <div class="consultacita-form-col">
                        <label id="lbl_param1" class="consultacita-form-label">Número de DNI</label>
                        <input type="text" id="input_param1" name="dni" class="consultacita-form-input" autocomplete="off">
                        <div id="error_param1" class="consultacita-form-error">Este campo es obligatorio</div>
                    </div>

                    <!-- Columna Extra: Apellido Materno (Oculta inicialmente) -->
                    <div id="col_materno" class="consultacita-form-col" style="display: none;">
                        <label class="consultacita-form-label">Apellido Materno</label>
                        <input type="text" id="input_materno" name="materno" class="consultacita-form-input" autocomplete="off">
                        <div id="error_materno" class="consultacita-form-error">Este campo es obligatorio</div>
                    </div>

                    <!-- Columna 2: Fecha de Nacimiento (Fija) -->
                    <div class="consultacita-form-col">
                        <label class="consultacita-form-label">Fecha de Nacimiento</label>
                        <input type="date" id="input_fecha_nac" name="fecha_nac" class="consultacita-form-input">
                        <div id="error_fecha_nac" class="consultacita-form-error">Este campo es obligatorio</div>
                    </div>

                    <!-- Columna 3: Botón Buscar -->
                    <div>
                        <button type="submit" class="consultacita-btn-search">
                            <i class="fa-solid fa-magnifying-glass"></i> Consultar Cita
                        </button>
                    </div>
                </div>

                <!-- Alerta Informativa -->
                <div id="info_alert" class="consultacita-alert-info">
                    <i class="fa-solid fa-circle-info consultacita-alert-icon"></i> La información de citas disponible en esta plataforma es obtenida directamente de los registros oficiales, garantizando su autenticidad y actualización.
                </div>
            </form>

            <!-- Contenedor de Resultados -->
            <div id="resultados_container" style="display:none; margin-top: 15px;">
                <div class="consultacita-results-card">
                    <div class="consultacita-results-header">
                        <h3 class="consultacita-results-title">Resultados de la Búsqueda</h3>
                    </div>
                    <div class="table-responsive">
                        <table class="consultacita-table">
                            <thead>
                                <tr>
                                    <th>Cuenta</th>
                                    <th>Fecha</th>
                                    <th>Médico</th>
                                    <th>Estado</th>
                                    <th>Impresión</th>
                                </tr>
                            </thead>
                            <tbody id="tabla_body">
                                <!-- JS fill -->
                            </tbody>
                        </table>
                    </div>
                    <!-- Paginación -->
                    <div id="paginacion_container" class="consultacita-pagination">
                        <span id="paginacion_info" class="consultacita-pagination-info">Mostrando 1 a 5 de 10</span>
                        <div class="consultacita-pagination-buttons">
                            <button type="button" id="btn_prev" class="consultacita-btn-page"><i class="fa-solid fa-angle-left"></i> Anterior</button>
                            <button type="button" id="btn_next" class="consultacita-btn-page">Siguiente <i class="fa-solid fa-angle-right"></i></button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Contenedor de Carga (Efecto Flotante) -->
            <div id="loading_container" style="display:none; margin-top: 15px; text-align: center; padding: 40px 20px;">
                <div class="consultacita-loading-icon">
                    <i class="fa-solid fa-circle-notch fa-spin"></i>
                </div>
                <div class="consultacita-loading-text">
                    Buscando citas en el sistema...
                </div>
                <div class="consultacita-loading-subtext">
                    Por favor, espere un momento
                </div>
            </div>
        </div>

        <!-- Modal de Validación -->
        <div id="validationModal" style="display: none; position: fixed; inset: 0; z-index: 9999; overflow-y: auto;">
            <div class="consultacita-modal-overlay"></div>
            <div class="consultacita-modal-wrapper">
                <div class="consultacita-modal-content">
                    <div class="consultacita-modal-body">
                        <div class="consultacita-modal-flex">
                            <div class="consultacita-modal-icon-container">
                                <i class="fa-solid fa-triangle-exclamation consultacita-modal-icon"></i>
                            </div>
                            <div class="consultacita-modal-text-container">
                                <h3 class="consultacita-modal-title" id="modal-title">Validación</h3>
                                <p class="consultacita-modal-message" id="modal-message">
                                    El campo es obligatorio.
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="consultacita-modal-footer">
                        <button type="button" class="consultacita-btn-modal">
                            <i class="fa-solid fa-check"></i> Entendido
                        </button>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>

<!-- Tailwind Custom Modal for Ticket PDF -->
<div id="ticket-modal" class="tw-fixed tw-inset-0 tw-z-[9999] tw-hidden tw-flex tw-items-center tw-justify-center tw-bg-gray-900/60 tw-backdrop-blur-sm tw-transition-opacity tw-duration-300 tw-opacity-0">
    <div class="tw-bg-white tw-rounded-2xl tw-shadow-2xl tw-w-11/12 tw-max-w-3xl tw-h-[85vh] tw-flex tw-flex-col tw-overflow-hidden tw-transform tw-scale-95 tw-transition-transform tw-duration-300" id="ticket-modal-content">

        <!-- Header -->
        <div class="tw-px-6 tw-py-4 tw-border-b tw-border-gray-100 tw-flex tw-justify-between tw-items-center tw-bg-gray-50">
            <h3 class="tw-text-xl tw-font-bold tw-text-gray-800 tw-flex tw-items-center tw-gap-2">
                <i class="fa-solid fa-print tw-text-blue-600"></i> Ticket de Cita
            </h3>
            <button id="ticket-modal-close-icon" class="tw-h-9 tw-w-9 tw-flex tw-items-center tw-justify-center tw-rounded-full tw-bg-transparent tw-text-gray-400 hover:tw-bg-gray-100 hover:tw-text-gray-700 focus:tw-outline-none focus:tw-ring-2 focus:tw-ring-gray-200 tw-transition-all tw-duration-200">
                <i class="fa-solid fa-xmark tw-text-xl"></i>
            </button>
        </div>

        <!-- Body (PDF Iframe) -->
        <div class="tw-flex-1 tw-relative tw-w-full tw-h-full tw-bg-gray-200">
            <iframe id="ticket-pdf-frame" src="" width="100%" height="100%" style="border:0;" allowfullscreen=""></iframe>
        </div>

        <!-- Footer -->
        <div class="tw-px-6 tw-py-4 tw-border-t tw-border-gray-100 tw-bg-gray-50 tw-flex tw-justify-end">
            <button id="ticket-modal-close-btn" class="tw-inline-flex tw-justify-center tw-items-center tw-gap-2 tw-rounded-xl tw-border tw-border-transparent tw-bg-blue-600 tw-px-6 tw-py-2.5 tw-text-sm tw-font-semibold tw-text-white tw-shadow-sm hover:tw-bg-blue-700 focus:tw-outline-none focus:tw-ring-2 focus:tw-ring-blue-500 focus:tw-ring-offset-2 tw-transition-colors">
                <i class="fa-solid fa-check"></i> Cerrar
            </button>
        </div>
    </div>
</div>

<!-- Script exclusivo de la vista -->
<script src="/Nueva_Pagina_HCaleta_2026/public/assets/js/consultacita.js?v=<?php echo time(); ?>"></script>

<?php require_once 'partials/footer.php'; ?>