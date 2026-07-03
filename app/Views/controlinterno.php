<?php include 'partials/header.php'; ?>

<!-- Select2 CSS (Buscador en combo) -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

<!-- Archivo CSS exclusivo para esta vista -->
<link rel="stylesheet" href="/Nueva_Pagina_HCaleta_2026/public/assets/css/controlinterno.css?v=<?php echo time(); ?>">

<section class="controlinterno-section">

    <!-- Banner Cabecera -->
    <div class="controlinterno-banner-container">
        <div class="controlinterno-banner">
            <!-- Icono -->
            <i class="fa-solid fa-shield-halved controlinterno-banner-icon"></i>

            <div class="controlinterno-banner-content">
                <h1 class="controlinterno-banner-title">
                    <i class="fa-solid fa-shield-halved" style="margin-right: 8px;"></i> Sistema de control interno
                </h1>
                <p class="controlinterno-banner-text">
                    La aplicación de las políticas públicas y el uso de los recursos y bienes del Estado.
                </p>
            </div>
        </div>
    </div>

    <!-- Contenedor Principal -->
    <div class="controlinterno-container">

        <div class="controlinterno-search-box">
            <h3 class="controlinterno-title" style="color: #1e3a8a; font-weight: 900; letter-spacing: -0.5px;">Buscar Documentos aquí</h3>

            <!-- Selector de tipo de búsqueda -->
            <div class="controlinterno-search-selector">
                <label class="controlinterno-radio-label">
                    <input type="radio" name="search_type" value="anio" checked class="controlinterno-radio-input">
                    Búsqueda por año
                </label>
                <label class="controlinterno-radio-label">
                    <input type="radio" name="search_type" value="descripcion" class="controlinterno-radio-input">
                    Búsqueda por descripción
                </label>
            </div>

            <form id="formBusquedaControlInterno" action="#" method="POST">
                <div class="controlinterno-form-row">

                    <!-- Búsqueda por Año (Campos Año y Mes) -->
                    <div id="col_anio" class="controlinterno-form-col">
                        <label class="controlinterno-form-label">AÑO</label>
                        <select id="filtro-anio" class="controlinterno-form-input">
                            <option value="">Todos</option>
                            <?php
                            $anioActual = date('Y');
                            if (isset($anios) && is_array($anios)) {
                                foreach ($anios as $a) {
                                    $selected = ($a['Anio'] == $anioActual) ? 'selected' : '';
                                    echo '<option value="' . htmlspecialchars($a['Anio']) . '" ' . $selected . '>' . htmlspecialchars($a['Anio']) . '</option>';
                                }
                            }
                            ?>
                        </select>
                    </div>

                    <div id="col_mes" class="controlinterno-form-col">
                        <label class="controlinterno-form-label">MES</label>
                        <select id="filtro-mes" class="controlinterno-form-input">
                            <option value="">Todos</option>
                            <option value="1">Enero</option>
                            <option value="2">Febrero</option>
                            <option value="3">Marzo</option>
                            <option value="4">Abril</option>
                            <option value="5">Mayo</option>
                            <option value="6">Junio</option>
                            <option value="7">Julio</option>
                            <option value="8">Agosto</option>
                            <option value="9">Septiembre</option>
                            <option value="10">Octubre</option>
                            <option value="11">Noviembre</option>
                            <option value="12">Diciembre</option>
                        </select>
                    </div>

                    <!-- Búsqueda por Descripción (Texto) -->
                    <div id="col_descripcion" class="controlinterno-form-col" style="display: none;">
                        <label class="controlinterno-form-label">BUSCAR POR DESCRIPCION</label>
                        <input type="text" id="filtro-texto" class="controlinterno-form-input" autocomplete="off">
                        <div id="error_texto" class="controlinterno-form-error">Debe ingresar un texto para buscar</div>
                    </div>

                    <!-- Botón Buscar -->
                    <div>
                        <button type="submit" class="controlinterno-btn-search">
                            <i class="fa-solid fa-magnifying-glass"></i> Buscar Documentos
                        </button>
                    </div>
                </div>

                <!-- Alerta Informativa (Estilo texto consultacita) -->
                <div id="info_alert" class="controlinterno-alert-info">
                    <i class="fa-solid fa-circle-info controlinterno-alert-icon"></i> La información publicada en esta plataforma es la oficial y vigente para la institución.
                </div>
            </form>

            <!-- Contenedor de Carga (Efecto Flotante) -->
            <div id="loading_container">
                <div class="controlinterno-loading-icon">
                    <i class="fa-solid fa-circle-notch fa-spin"></i>
                </div>
                <div class="controlinterno-loading-text">
                    Buscando documentos en el sistema...
                </div>
                <div class="controlinterno-loading-subtext">
                    Por favor, espere un momento
                </div>
            </div>

            <!-- Contenedor de Resultados (Oculto inicialmente) -->
            <div id="resultados_container" style="display: none; margin-top: 15px;">
                <div class="controlinterno-results-card">
                    <div class="controlinterno-results-header">
                        <h3 class="controlinterno-results-title">Resultados de la Búsqueda</h3>
                    </div>
                    <div class="table-responsive">
                        <table class="controlinterno-table">
                            <thead>
                                <tr>
                                    <th>Fecha</th>
                                    <th>Descripción</th>
                                    <th>Descarga</th>
                                </tr>
                            </thead>
                            <tbody id="controlinterno-body">
                                <!-- JS fill -->
                                <tr>
                                    <td colspan="3" style="text-align:center; padding: 40px;">Cargando documentos...</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <!-- Paginación -->
                    <div id="paginacion_container" class="controlinterno-pagination">
                        <span id="paginacion_info" class="controlinterno-pagination-info">Mostrando <span id="pag-start">0</span> a <span id="pag-end">0</span> de <span id="pag-total">0</span></span>
                        <div class="controlinterno-pagination-buttons" id="pagination-controls">
                            <!-- JS fill -->
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <!-- Tailwind Modal de Validación -->
        <div id="validationModal" class="tw-fixed tw-inset-0 tw-hidden" style="z-index: 9999;" aria-labelledby="modal-title" role="dialog" aria-modal="true">
            <div class="tw-flex tw-items-end tw-justify-center tw-min-h-screen tw-pt-4 tw-px-4 tw-pb-20 tw-text-center sm:tw-block sm:tw-p-0">
                <div class="tw-fixed tw-inset-0 tw-bg-gray-500 tw-bg-opacity-75 tw-transition-opacity" aria-hidden="true" onclick="closeModal()"></div>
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
                                        No se encontraron registros.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="tw-bg-gray-50 tw-px-4 tw-py-3 sm:tw-px-6 sm:tw-flex sm:tw-flex-row-reverse">
                        <button type="button" onclick="closeModal()" class="tw-w-full tw-inline-flex tw-items-center tw-justify-center tw-rounded-md tw-border tw-border-transparent tw-shadow-sm tw-px-4 tw-py-2 tw-bg-red-600 tw-text-base tw-font-medium tw-text-white hover:tw-bg-red-700 focus:tw-outline-none focus:tw-ring-2 focus:tw-ring-offset-2 focus:tw-ring-red-500 sm:tw-ml-3 sm:tw-w-auto sm:tw-text-sm">
                            <i class="fa-solid fa-check tw-mr-2"></i> Entendido
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal PDF (Tailwind CSS) -->
        <div id="pdfModal" class="tw-fixed tw-inset-0 tw-z-[9999] tw-hidden tw-flex tw-items-center tw-justify-center tw-bg-gray-900/60 tw-backdrop-blur-sm tw-transition-opacity tw-duration-300 tw-opacity-0">
            <div class="tw-bg-white tw-rounded-2xl tw-shadow-2xl tw-w-11/12 tw-max-w-4xl tw-h-[85vh] tw-flex tw-flex-col tw-overflow-hidden tw-transform tw-scale-95 tw-transition-transform tw-duration-300" id="pdfModalContent">

                <!-- Header -->
                <div class="tw-px-6 tw-py-4 tw-border-b tw-border-gray-100 tw-flex tw-justify-between tw-items-center tw-bg-gray-50">
                    <h3 class="tw-text-xl tw-font-bold tw-text-gray-800 tw-flex tw-items-center tw-gap-2">
                        <i class="fa-solid fa-file-pdf tw-text-red-600"></i> Documento
                    </h3>
                    <button id="closePdfIcon" class="tw-h-9 tw-w-9 tw-flex tw-items-center tw-justify-center tw-rounded-full tw-bg-transparent tw-text-gray-400 hover:tw-bg-gray-100 hover:tw-text-gray-700 focus:tw-outline-none focus:tw-ring-2 focus:tw-ring-gray-200 tw-transition-all tw-duration-200">
                        <i class="fa-solid fa-xmark tw-text-xl"></i>
                    </button>
                </div>

                <!-- Body (PDF Iframe) -->
                <div class="tw-flex-1 tw-relative tw-w-full tw-h-full tw-bg-gray-200">
                    <iframe id="pdfIframe" src="" width="100%" height="100%" style="border:0;" allowfullscreen=""></iframe>
                </div>

                <!-- Footer -->
                <div class="tw-px-6 tw-py-4 tw-border-t tw-border-gray-100 tw-bg-gray-50 tw-flex tw-justify-end">
                    <button id="closePdfBtn" class="tw-inline-flex tw-justify-center tw-items-center tw-gap-2 tw-rounded-xl tw-border tw-border-transparent tw-bg-blue-600 tw-px-6 tw-py-2.5 tw-text-sm tw-font-semibold tw-text-white tw-shadow-sm hover:tw-bg-blue-700 focus:tw-outline-none focus:tw-ring-2 focus:tw-ring-blue-500 focus:tw-ring-offset-2 tw-transition-colors">
                        <i class="fa-solid fa-check"></i> Cerrar
                    </button>
                </div>
            </div>
        </div>

    </div>
</section>

<!-- jQuery (Requerido por Select2) -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- Select2 JS -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<!-- Script exclusivo de la vista -->
<script src="/Nueva_Pagina_HCaleta_2026/public/assets/js/controlinterno.js?v=<?php echo time(); ?>"></script>

<?php require_once 'partials/footer.php'; ?>