<?php
$title = "Resoluciones y Directivas - Hospital La Caleta";
require 'partials/header.php';
?>

<!-- Select2 CSS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

<!-- Archivo CSS exclusivo para esta vista -->
<link rel="stylesheet" href="/Nueva_Pagina_HCaleta_2026/public/assets/css/resoluciones.css?v=<?php echo time(); ?>">

<section class="resoluciones-section">
    <!-- Banner Cabecera -->
    <div class="res-banner-container">
        <div class="res-banner">
            <i class="fa-solid fa-file-signature res-banner-icon"></i>
            <div class="res-banner-content">
                <h1 class="res-banner-title">
                    <i class="fa-solid fa-gavel" style="margin-right: 8px;"></i> Resoluciones y Directivas
                </h1>
                <p class="res-banner-text">
                    Consulte el repositorio oficial de Resoluciones, Directivas y Planes del Hospital La Caleta.
                </p>
            </div>
        </div>
    </div>

    <!-- Contenedor Principal -->
    <div class="res-container">

        <!-- Tabs de Navegación -->
        <div class="res-tabs">
            <button class="res-tab-btn active" data-target="tab-resoluciones"><i class="fa-solid fa-file-signature"></i> Resoluciones</button>
            <button class="res-tab-btn" data-target="tab-directivas"><i class="fa-solid fa-folder-open"></i> Directivas</button>
            <button class="res-tab-btn" data-target="tab-planes"><i class="fa-solid fa-layer-group"></i> Planes</button>
        </div>

        <!-- Buscador -->
        <div class="res-search-box">
            <div class="res-search-form">
                <div class="res-input-group">
                    <label>AÑO</label>
                    <select id="res-anio">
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
                <div class="res-input-group">
                    <label>MES</label>
                    <select id="res-mes">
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
                <div class="res-btn-group">
                    <button type="button" id="res-btn-buscar" class="res-btn-primary">
                        <i class="fa-solid fa-magnifying-glass"></i> Buscar
                    </button>
                </div>
            </div>
        </div>

        <div class="res-alert-info">
            <i class="fa-solid fa-circle-info"></i> La información de las resoluciones, directivas y planes publicada en esta plataforma es la oficial y vigente para la institución.
        </div>

        <!-- Contenedor de Carga (Efecto Flotante) -->
        <div id="loading_container" style="display: none;">
            <div class="convocatorias-loading-icon">
                <i class="fa-solid fa-circle-notch fa-spin"></i>
            </div>
            <div class="convocatorias-loading-text">
                Buscando documentos en el sistema...
            </div>
            <div class="convocatorias-loading-subtext">
                Por favor, espere un momento
            </div>
        </div>

        <!-- Contenedor de Resultados (Oculto inicialmente) -->
        <div id="res-resultados-wrapper" style="display: none; margin-top: 15px;">
            <div class="res-tab-content active" id="tab-resoluciones">
                <div class="convocatorias-results-card">
                    <div class="convocatorias-results-header">
                        <h3 class="convocatorias-results-title">Resultados de la Búsqueda</h3>
                    </div>
                    <div class="table-responsive">
                        <table class="convocatorias-table">
                            <thead>
                                <tr>
                                    <th>Fecha</th>
                                    <th>Descripción</th>
                                    <th>Descarga</th>
                                </tr>
                            </thead>
                            <tbody id="results-resoluciones">
                                <!-- Los resultados aparecerán aquí al buscar -->
                            </tbody>
                        </table>
                    </div>
                    <!-- Paginación -->
                    <div id="paginacion_container_resoluciones" class="convocatorias-pagination" style="display: none;">
                        <span class="convocatorias-pagination-info">Mostrando <span id="pag-start_resoluciones">0</span> a <span id="pag-end_resoluciones">0</span> de <span id="pag-total_resoluciones">0</span></span>
                        <div class="convocatorias-pagination-buttons" id="pagination-controls_resoluciones">
                            <!-- JS fill -->
                        </div>
                    </div>
                </div>
            </div>

            <div class="res-tab-content" id="tab-directivas">
                <div class="convocatorias-results-card">
                    <div class="convocatorias-results-header">
                        <h3 class="convocatorias-results-title">Resultados de la Búsquedas</h3>
                    </div>
                    <div class="table-responsive">
                        <table class="convocatorias-table">
                            <thead>
                                <tr>
                                    <th>Fecha</th>
                                    <th>Descripción</th>
                                    <th>Descarga</th>
                                </tr>
                            </thead>
                            <tbody id="results-directivas">
                                <!-- Los resultados aparecerán aquí al buscar -->
                            </tbody>
                        </table>
                    </div>
                    <!-- Paginación -->
                    <div id="paginacion_container_directivas" class="convocatorias-pagination" style="display: none;">
                        <span class="convocatorias-pagination-info">Mostrando <span id="pag-start_directivas">0</span> a <span id="pag-end_directivas">0</span> de <span id="pag-total_directivas">0</span></span>
                        <div class="convocatorias-pagination-buttons" id="pagination-controls_directivas">
                            <!-- JS fill -->
                        </div>
                    </div>
                </div>
            </div>

            <div class="res-tab-content" id="tab-planes">
                <div class="convocatorias-results-card">
                    <div class="convocatorias-results-header">
                        <h3 class="convocatorias-results-title">Resultados de la Búsqueda</h3>
                    </div>
                    <div class="table-responsive">
                        <table class="convocatorias-table">
                            <thead>
                                <tr>
                                    <th>Fecha</th>
                                    <th>Descripción</th>
                                    <th>Descarga</th>
                                </tr>
                            </thead>
                            <tbody id="results-planes">
                                <!-- Los resultados aparecerán aquí al buscar -->
                            </tbody>
                        </table>
                    </div>
                    <!-- Paginación -->
                    <div id="paginacion_container_planes" class="convocatorias-pagination" style="display: none;">
                        <span class="convocatorias-pagination-info">Mostrando <span id="pag-start_planes">0</span> a <span id="pag-end_planes">0</span> de <span id="pag-total_planes">0</span></span>
                        <div class="convocatorias-pagination-buttons" id="pagination-controls_planes">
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

<!-- jQuery y Select2 JS -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script src="/Nueva_Pagina_HCaleta_2026/public/assets/js/resoluciones.js?v=<?php echo time(); ?>"></script>
<?php require 'partials/footer.php'; ?>