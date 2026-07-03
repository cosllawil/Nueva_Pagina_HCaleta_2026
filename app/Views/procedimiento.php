<?php
$title = "Tarifario de Procedimientos";
require 'partials/header.php';
?>

<!-- Archivo CSS exclusivo para esta vista -->
<link rel="stylesheet" href="/Nueva_Pagina_HCaleta_2026/public/assets/css/procedimiento.css?v=<?php echo time(); ?>">

<section class="procedimiento-section">

    <!-- Banner Cabecera -->
    <div class="procedimiento-banner-container">
        <div class="procedimiento-banner">
            <!-- Icono -->
            <i class="fa-solid fa-clipboard-list procedimiento-banner-icon"></i>

            <div class="procedimiento-banner-content">
                <h1 class="procedimiento-banner-title">
                    <i class="fa-solid fa-clipboard-list" style="margin-right: 8px;"></i> Tarifario de Procedimientos
                </h1>
                <p class="procedimiento-banner-text">
                    Consulta el listado y costos de los procedimientos médicos realizados en nuestra institución.
                </p>
            </div>
        </div>
    </div>

    <!-- Contenedor Principal -->
    <div class="procedimiento-container">

        <div class="procedimiento-search-box">
            <h3 class="procedimiento-title" style="color: #1e3a8a; font-weight: 900; letter-spacing: -0.5px;">Buscar Procedimiento</h3>

            <form id="formBusquedaProcedimiento" action="#" method="POST">
                <div class="procedimiento-form-row">

                    <!-- Búsqueda por Descripción -->
                    <div id="col_descripcion" class="procedimiento-form-col" style="flex: 3;">
                        <label class="procedimiento-form-label">BUSCAR POR DESCRIPCIÓN</label>
                        <div style="position: relative; width: 100%;">
                            <input type="text" id="filtro-texto" class="procedimiento-form-input" autocomplete="off">
                            <ul id="autocomplete-list" class="procedimiento-autocomplete-list"></ul>
                        </div>
                        <span id="error_texto" class="procedimiento-error" style="display:none; color: #ef4444; font-size: 0.875rem; position: absolute; left: 0; bottom: -25px; width: 100%;">Debe ingresar un texto para buscar.</span>
                    </div>

                    <div class="procedimiento-form-col" style="flex: 1; display: flex; align-items: flex-end;">
                        <button type="submit" class="procedimiento-btn-search" style="width: 100%;">
                            <i class="fa-solid fa-magnifying-glass"></i> Buscar Tarifario
                        </button>
                    </div>

                </div>

                <!-- Alerta Informativa -->
                <div id="info_alert" class="procedimiento-alert-info">
                    <i class="fa-solid fa-circle-info procedimiento-alert-icon"></i> Los precios mostrados corresponden al tarifario vigente. Pueden estar sujetos a evaluación médica previa.
                </div>
            </form>

            <!-- Contenedor de Carga (Efecto Flotante) -->
            <div id="loading_container" style="display:none; margin-top: 15px; text-align: center; padding: 40px 20px;">
                <div class="procedimiento-loading-icon">
                    <i class="fa-solid fa-circle-notch fa-spin"></i>
                </div>
                <div class="procedimiento-loading-text">
                    Buscando procedimientos en el sistema...
                </div>
                <div class="procedimiento-loading-subtext">
                    Por favor, espere un momento
                </div>
            </div>

            <!-- Contenedor de Resultados -->
            <div id="resultados_container" style="display: none; margin-top: 20px;">
                <div class="procedimiento-results-card">
                    <div class="procedimiento-results-header">
                        <h3 class="procedimiento-results-title">Resultados de la Búsqueda</h3>
                    </div>
                    <div class="table-responsive" style="margin-top: 0;">
                        <table class="procedimiento-table">
                            <thead>
                                <tr>
                                    <th style="width: 15%;">Código</th>
                                    <th style="width: 65%;">Procedimiento</th>
                                    <th style="width: 20%;">Precio</th>
                                </tr>
                            </thead>
                            <tbody id="procedimiento-tbody">
                                <!-- Filas generadas por JS -->
                            </tbody>
                        </table>
                    </div>

                    <!-- Paginación dentro de la tarjeta -->
                    <div id="paginacion_container" class="procedimiento-pagination">
                        <span id="paginacion_info" class="procedimiento-pagination-info">Mostrando <span id="pag-start">0</span> a <span id="pag-end">0</span> de <span id="pag-total">0</span></span>
                        <div class="procedimiento-pagination-buttons" id="pagination-controls">
                            <!-- JS fill -->
                        </div>
                    </div>
                </div>

            </div>
        </div>

    </div>
</section>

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

<script src="/Nueva_Pagina_HCaleta_2026/public/assets/js/procedimiento.js?v=<?= time() ?>"></script>

<?php include 'partials/footer.php'; ?>