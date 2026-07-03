<?php include 'partials/header.php'; ?>

<!-- Archivo CSS extraído y enlazado -->
<link rel="stylesheet" href="/Nueva_Pagina_HCaleta_2026/public/assets/css/resultadolab.css?v=<?php echo time(); ?>">

<section class="resultadolab-section">

    <!-- Banner Cabecera -->
    <div class="resultadolab-banner-container">
        <div class="resultadolab-banner">

            <i class="fa-solid fa-flask resultadolab-banner-icon"></i>

            <div class="resultadolab-banner-content">
                <h1 class="resultadolab-banner-title">
                    <i class="fa-solid fa-flask" style="margin-right: 8px;"></i> Resultados de Laboratorio
                </h1>
                <p class="resultadolab-banner-text">
                    Consulte de forma rápida sus resultados de laboratorio de Consulta Externa y verifique sus datos personales de registro.
                </p>
            </div>
        </div>
    </div>

    <!-- Contenedor Principal -->
    <div class="resultadolab-container">

        <!-- Formulario de Búsqueda (Bosquejo) -->
        <div class="resultadolab-search-box">
            <h3 class="resultadolab-search-title" style="color: #1e3a8a; font-weight: 900; letter-spacing: -0.5px;">Consultar Datos del Paciente</h3>

            <!-- Selector de tipo de búsqueda -->
            <div class="resultadolab-search-selector">
                <label class="resultadolab-radio-label">
                    <input type="radio" name="search_type" value="dni" checked class="resultadolab-radio-input">
                    Búsqueda por DNI
                </label>
                <label class="resultadolab-radio-label">
                    <input type="radio" name="search_type" value="apellidos" class="resultadolab-radio-input">
                    Búsqueda por Apellidos
                </label>
            </div>

            <form id="formBusquedaHC" action="#" method="POST">

                <div id="busqueda_row" class="resultadolab-form-row">

                    <!-- Columna 1: DNI o Apellido Paterno (Cambiante) -->
                    <div class="resultadolab-form-col">
                        <label id="lbl_param1" class="resultadolab-form-label">Número de DNI</label>
                        <input type="text" id="input_param1" name="dni" class="resultadolab-form-input" autocomplete="off">
                        <div id="error_param1" class="resultadolab-form-error">Este campo es obligatorio</div>
                    </div>

                    <!-- Columna Extra: Apellido Materno (Oculta inicialmente) -->
                    <div id="col_materno" class="resultadolab-form-col" style="display: none;">
                        <label class="resultadolab-form-label">Apellido Materno</label>
                        <input type="text" id="input_materno" name="materno" class="resultadolab-form-input" autocomplete="off">
                        <div id="error_materno" class="resultadolab-form-error">Este campo es obligatorio</div>
                    </div>

                    <!-- Columna 2: Fecha de Nacimiento (Fija) -->
                    <div class="resultadolab-form-col">
                        <label class="resultadolab-form-label">Fecha de Nacimiento</label>
                        <input type="date" id="input_fecha_nac" name="fecha_nac" class="resultadolab-form-input">
                        <div id="error_fecha_nac" class="resultadolab-form-error">Este campo es obligatorio</div>
                    </div>

                    <!-- Columna 3: Botón Buscar -->
                    <div>
                        <button type="submit" class="resultadolab-btn-search">
                            <i class="fa-solid fa-magnifying-glass"></i> Consultar Resultados
                        </button>
                    </div>
                </div>

                <!-- Alerta Informativa -->
                <div id="info_alert" class="resultadolab-alert-info">
                    <i class="fa-solid fa-circle-info resultadolab-alert-icon"></i> La información de citas disponible en esta plataforma es obtenida directamente de los registros oficiales, garantizando su autenticidad y actualización.
                </div>
            </form>

            <!-- Contenedor de Carga (Efecto Flotante) -->
            <div id="loading_container">
                <div class="resultadolab-loading-icon">
                    <i class="fa-solid fa-circle-notch fa-spin"></i>
                </div>
                <div class="resultadolab-loading-text">
                    Buscando resultados en el sistema...
                </div>
                <div class="resultadolab-loading-subtext">
                    Por favor, espere un momento
                </div>
            </div>

            <!-- Contenedor de Resultados -->
            <div id="resultados_container">

                <!-- Patient Card -->
                <div class="tw-flex tw-flex-col tw-border tw-border-solid tw-border-slate-200 tw-rounded-xl tw-bg-slate-50 tw-overflow-hidden tw-shadow-sm tw-mb-6 tw-w-full">
                    <!-- Header -->
                    <div class="tw-px-5 tw-py-4 tw-flex tw-items-center tw-gap-4 tw-w-full">
                        <!-- Icon -->
                        <div class="tw-w-11 tw-h-11 tw-flex-shrink-0">
                            <img src="/Nueva_Pagina_HCaleta_2026/public/assets/img/iconos/user_icon.png" alt="Usuario" class="tw-w-full tw-h-full tw-object-contain">
                        </div>
                        <!-- Name -->
                        <div class="tw-flex-1">
                            <div class="tw-text-[11px] tw-font-bold tw-text-slate-900 tw-uppercase">PACIENTE</div>
                            <div class="tw-text-lg tw-font-extrabold tw-text-slate-900 tw-uppercase" id="res_patient_name">--</div>
                        </div>
                    </div>

                    <!-- Divider (Inset line) -->
                    <div class="tw-w-full tw-px-5">
                        <div class="tw-w-full tw-h-[1px] tw-bg-slate-200"></div>
                    </div>

                    <!-- Grid info -->
                    <div class="tw-grid tw-w-full tw-grid-cols-1 sm:tw-grid-cols-2 md:tw-grid-cols-[14%_21%_19%_23%_23%]">
                        <div class="tw-relative tw-px-4 tw-py-3 tw-border-b tw-border-slate-200 md:tw-border-b-0">
                            <div class="tw-text-[10px] tw-font-bold tw-text-slate-900 tw-uppercase tw-mb-1">DNI</div>
                            <div class="tw-text-[13px] tw-text-slate-900" id="res_patient_dni">--</div>
                            <!-- Separador Vertical Interno -->
                            <div class="tw-absolute tw-right-0 tw-top-4 tw-bottom-4 tw-w-[1px] tw-bg-slate-200 tw-hidden md:tw-block"></div>
                        </div>
                        <div class="tw-relative tw-px-4 tw-py-3 tw-border-b tw-border-slate-200 md:tw-border-b-0">
                            <div class="tw-text-[10px] tw-font-bold tw-text-slate-900 tw-uppercase tw-mb-1">FECHA DE NACIMIENTO</div>
                            <div class="tw-text-[13px] tw-text-slate-900" id="res_patient_dob">--</div>
                            <div class="tw-absolute tw-right-0 tw-top-4 tw-bottom-4 tw-w-[1px] tw-bg-slate-200 tw-hidden md:tw-block"></div>
                        </div>
                        <div class="tw-relative tw-px-4 tw-py-3 tw-border-b tw-border-slate-200 md:tw-border-b-0">
                            <div class="tw-text-[10px] tw-font-bold tw-text-slate-900 tw-uppercase tw-mb-1">HISTORIA CLÍNICA</div>
                            <div class="tw-text-[13px] tw-text-slate-900" id="res_patient_hc">--</div>
                            <div class="tw-absolute tw-right-0 tw-top-4 tw-bottom-4 tw-w-[1px] tw-bg-slate-200 tw-hidden md:tw-block"></div>
                        </div>
                        <div class="tw-relative tw-px-4 tw-py-3 tw-border-b tw-border-slate-200 md:tw-border-b-0">
                            <div class="tw-text-[10px] tw-font-bold tw-text-slate-900 tw-uppercase tw-mb-1">FECHA DE ATENCIÓN</div>
                            <div class="tw-text-[13px] tw-text-slate-900" id="res_patient_last_att">--</div>
                            <div class="tw-absolute tw-right-0 tw-top-4 tw-bottom-4 tw-w-[1px] tw-bg-slate-200 tw-hidden md:tw-block"></div>
                        </div>
                        <div class="tw-px-4 tw-py-3 sm:tw-col-span-2 md:tw-col-span-1">
                            <div class="tw-text-[10px] tw-font-bold tw-text-slate-900 tw-uppercase tw-mb-1">TIPO DE ATENCIÓN</div>
                            <div class="tw-text-[13px] tw-text-slate-900 md:tw-whitespace-nowrap" id="res_patient_type_att">--</div>
                        </div>
                    </div>
                </div>

                <!-- Filtros tipo Pestañas (Fuera de la tarjeta) -->
                <div class="resultadolab-tabs" id="res_tabs_container" style="margin-top: 20px;">
                    <button class="res-tab active" data-filter="Todos"><i class="fa-solid fa-table-cells"></i> Todos <span class="count-badge">(0)</span></button>
                    <button class="res-tab" data-filter="Consultorios Externos"><i class="fa-solid fa-stethoscope"></i> Consultorios Externos <span class="count-badge">(0)</span></button>
                    <button class="res-tab" data-filter="Consultorios de Emergencia"><i class="fa-solid fa-truck-medical" style="color:#ef4444;"></i> Consultorios de Emergencia <span class="count-badge">(0)</span></button>
                    <button class="res-tab" data-filter="Hospitalización"><i class="fa-solid fa-bed-pulse" style="color:#22c55e;"></i> Hospitalización <span class="count-badge">(0)</span></button>
                </div>

                <!-- Tabla de Resultados en formato Tarjeta (Estilo Consultacita) -->
                <div class="resultadolab-results-card">
                    <div class="resultadolab-results-header">
                        <h3 class="resultadolab-results-title">
                            Resultados de la Búsqueda
                        </h3>
                    </div>
                    <div class="table-responsive tw-overflow-x-auto tw-w-full">
                        <table class="resultadolab-table">
                            <thead>
                                <tr>
                                    <th>F. de Atención</th>
                                    <th>Servicio</th>
                                    <th>Examen</th>
                                    <th>Estado</th>
                                    <th>Descarga</th>
                                </tr>
                            </thead>
                            <tbody id="res_table_body">
                                <!-- Las filas se inyectarán aquí dinámicamente -->
                            </tbody>
                        </table>
                    </div>
                    <!-- Paginación -->
                    <div id="paginacion_container" class="resultadolab-pagination" style="display: none;">
                        <span id="paginacion_info" class="resultadolab-pagination-info">Mostrando 1 a 5 de 10</span>
                        <div class="resultadolab-pagination-buttons">
                            <button type="button" id="btn_prev" class="resultadolab-btn-page"><i class="fa-solid fa-angle-left"></i> Anterior</button>
                            <button type="button" id="btn_next" class="resultadolab-btn-page">Siguiente <i class="fa-solid fa-angle-right"></i></button>
                        </div>
                    </div>

                </div>

                <!-- Alerta Importante Final -->
                <div class="tw-bg-[#f0f9ff] tw-text-[#0284c7] tw-rounded-lg tw-p-[15px] tw-mt-6 tw-flex tw-items-center tw-gap-3 tw-text-[13px]">
                    <i class="fa-solid fa-circle-info tw-text-[16px]"></i>
                    <div>
                        <strong>Importante:</strong> Los resultados mostrados corresponden a exámenes de laboratorio. Ante cualquier duda, consulte con su médico tratante.
                    </div>
                </div>
            </div>

            <!-- Modal de Validación (Estilo Reclamaciones) -->
            <div id="validationModal">
                <!-- Overlay oscuro -->
                <div class="resultadolab-modal-overlay"></div>

                <!-- Contenedor del Modal -->
                <div class="resultadolab-modal-wrapper">
                    <div class="resultadolab-modal-content">

                        <div class="resultadolab-modal-body">
                            <div class="resultadolab-modal-flex">
                                <!-- Icono de advertencia rojo -->
                                <div class="resultadolab-modal-icon-container">
                                    <i class="fa-solid fa-triangle-exclamation resultadolab-modal-icon"></i>
                                </div>
                                <div class="resultadolab-modal-text-container">
                                    <h3 class="resultadolab-modal-title" id="modal-title">Validación</h3>
                                    <p class="resultadolab-modal-message" id="modal-message">
                                        El campo es obligatorio.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="resultadolab-modal-footer">
                            <button type="button" class="resultadolab-btn-modal">
                                <i class="fa-solid fa-check"></i> Entendido
                            </button>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <!-- Modal de PDF (Iframe Tailwind) -->
        <div id="pdfModal" class="tw-fixed tw-inset-0 tw-z-[9999] tw-hidden tw-flex tw-items-center tw-justify-center tw-bg-gray-900/60 tw-backdrop-blur-sm tw-transition-opacity tw-duration-300">
            <div class="tw-bg-white tw-rounded-2xl tw-shadow-2xl tw-w-11/12 tw-max-w-3xl tw-h-[85vh] tw-flex tw-flex-col tw-overflow-hidden tw-transform tw-transition-transform tw-duration-300">

                <!-- Header -->
                <div class="tw-px-6 tw-py-4 tw-border-b tw-border-gray-100 tw-flex tw-justify-between tw-items-center tw-bg-gray-50">
                    <h3 class="tw-text-xl tw-font-bold tw-text-gray-800 tw-flex tw-items-center tw-gap-2">
                        <i class="fa-solid fa-file-pdf tw-text-blue-600"></i> Resultado de Examen
                    </h3>
                    <button id="btn_close_pdf" class="tw-h-9 tw-w-9 tw-flex tw-items-center tw-justify-center tw-rounded-full tw-bg-transparent tw-text-gray-400 hover:tw-bg-gray-100 hover:tw-text-gray-700 focus:tw-outline-none focus:tw-ring-2 focus:tw-ring-gray-200 tw-transition-all tw-duration-200">
                        <i class="fa-solid fa-xmark tw-text-xl"></i>
                    </button>
                </div>

                <!-- Body (PDF Iframe) -->
                <div class="tw-flex-1 tw-relative tw-w-full tw-h-full tw-bg-gray-200">
                    <!-- Indicador de Carga -->
                    <div id="pdf_loading" class="tw-absolute tw-inset-0 tw-bg-white/90 tw-z-20 tw-flex tw-flex-col tw-justify-center tw-items-center tw-hidden">
                        <i class="fa-solid fa-circle-notch fa-spin tw-text-4xl tw-text-[#0284c7] tw-mb-4"></i>
                        <p class="tw-text-gray-500 tw-font-semibold">Generando documento PDF...</p>
                    </div>

                    <iframe id="pdf_iframe" src="" width="100%" height="100%" style="border:0;" allowfullscreen=""></iframe>
                </div>

                <!-- Footer -->
                <div class="tw-px-6 tw-py-4 tw-border-t tw-border-gray-100 tw-bg-gray-50 tw-flex tw-justify-end">
                    <button id="btn_close_pdf_footer" class="tw-inline-flex tw-justify-center tw-items-center tw-gap-2 tw-rounded-xl tw-border tw-border-transparent tw-bg-blue-600 tw-px-6 tw-py-2.5 tw-text-sm tw-font-semibold tw-text-white tw-shadow-sm hover:tw-bg-blue-700 focus:tw-outline-none focus:tw-ring-2 focus:tw-ring-blue-500 focus:tw-ring-offset-2 tw-transition-colors">
                        <i class="fa-solid fa-check"></i> Cerrar
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Archivo JS extraído y enlazado -->
<script src="/Nueva_Pagina_HCaleta_2026/public/assets/js/resultadolab.js?v=<?= time() ?>"></script>

<?php include 'partials/footer.php'; ?>