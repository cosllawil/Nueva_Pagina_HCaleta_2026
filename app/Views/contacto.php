<?php
$title = "Contacto - Hospital La Caleta";
require 'partials/header.php';
?>

<!-- Archivo CSS exclusivo para esta vista -->
<link rel="stylesheet" href="/Nueva_Pagina_HCaleta_2026/public/assets/css/contacto.css?v=<?php echo time(); ?>">

<section class="contacto-section">

    <!-- Banner Cabecera (Se mantiene igual) -->
    <div class="contacto-banner-container">
        <div class="contacto-banner">
            <i class="fa-solid fa-address-book contacto-banner-icon"></i>
            <div class="contacto-banner-content">
                <h1 class="contacto-banner-title">
                    <i class="fa-solid fa-headset" style="margin-right: 8px;"></i> Contacto
                </h1>
                <p class="contacto-banner-text">
                    Contáctanos para resolver cualquier duda o consulta.
                </p>
            </div>
        </div>
    </div>

    <!-- Contenedor Principal (El ancho y wrapper se mantienen intactos) -->
    <div class="contacto-container">

        <!-- Fila Superior: 4 Tarjetas -->
        <div class="ct2-top-cards">
            <!-- Tarjeta 1: Dirección -->
            <div class="ct2-card">
                <div class="ct2-icon bg-light-blue text-blue">
                    <i class="fa-solid fa-location-dot"></i>
                </div>
                <div class="ct2-info">
                    <h4>Dirección</h4>
                    <p>Av. Malecón Grau S/N<br>La Caleta, Chimbote<br>Áncash, Perú</p>
                </div>
                <div class="ct2-bg-icon text-blue"><i class="fa-regular fa-building"></i></div>
            </div>

            <!-- Tarjeta 2: Central telefónica -->
            <div class="ct2-card">
                <div class="ct2-icon bg-light-green text-green">
                    <i class="fa-solid fa-phone"></i>
                </div>
                <div class="ct2-info">
                    <h4>Central de citas</h4>
                    <h3 class="text-blue-dark">043 - 702030</h3>
                    <p>Lunes a Viernes<br>7:00 a.m. - 1:00 p.m.</p>
                </div>
                <div class="ct2-bg-icon text-green"><i class="fa-solid fa-phone-volume"></i></div>
            </div>

            <!-- Tarjeta 3: Emergencia -->
            <div class="ct2-card">
                <div class="ct2-icon bg-light-red text-red">
                    <i class="fa-solid fa-truck-medical"></i>
                </div>
                <div class="ct2-info">
                    <h4>Emergencia</h4>
                    <p class="text-red">Atención 24 horas<br>Todos los días</p>
                </div>
                <div class="ct2-bg-icon text-red"><i class="fa-solid fa-truck-medical"></i></div>
            </div>




        </div>

        <!-- Sección Media: Accesos, Mapa y Formulario -->
        <div class="ct2-middle-section">

            <!-- Columna Izquierda: Accesos y Mapa -->
            <div class="ct2-left">
                <h3 class="ct2-section-title">Accesos rápidos</h3>

                <div class="ct2-quick-links">




                    <!-- Botón 3: WhatsApp (Borde Verde WhatsApp) -->
                    <a href="#" class="ct2-ql-btn ct2-ql-outline-whatsapp">
                        <div class="ct2-ql-icon"><i class="fa-brands fa-whatsapp"></i></div>
                        <div class="ct2-ql-text">
                            <h4>WhatsApp</h4>
                            <p>Escríbenos</p>
                        </div>
                        <div class="ct2-ql-arrow"><i class="fa-solid fa-chevron-right"></i></div>
                    </a>

                    <!-- Botón 4: Mesa de partes (Borde Morado) -->
                    <a href="#" class="ct2-ql-btn ct2-ql-outline-purple">
                        <div class="ct2-ql-icon"><i class="fa-solid fa-file-lines"></i></div>
                        <div class="ct2-ql-text">
                            <h4>Mesa de partes</h4>
                            <p>Trámites y documentos</p>
                        </div>
                        <div class="ct2-ql-arrow"><i class="fa-solid fa-chevron-right"></i></div>
                    </a>
                </div>

                <!-- Mapa con Tarjeta Flotante -->
                <div class="ct2-map-box">
                    <iframe src="https://maps.google.com/maps?q=-9.0749469,-78.6045689&t=&z=17&ie=UTF8&iwloc=&output=embed" allowfullscreen="" loading="lazy"></iframe>

                    <!-- Tarjeta Flotante Izquierda -->
                    <div class="ct2-map-floating">
                        <div class="ct2-mf-header">
                            <div class="ct2-mf-icon"><i class="fa-solid fa-location-dot"></i></div>
                            <div class="ct2-mf-title">
                                <h4>Hospital La Caleta</h4>
                                <p>Av. Malecón Grau S/N<br>La Caleta, Chimbote, Áncash</p>
                            </div>
                        </div>
                        <a href="https://www.google.com/maps/place/Hospital+La+Caleta/@-9.0749469,-78.6045689,17z/data=!3m1!4b1!4m6!3m5!1s0x91ab810d11ebba69:0xd57d13ab3d8dc4cf!8m2!3d-9.0749469!4d-78.601994!16s%2Fg%2F1tlwb4br?entry=ttu&g_ep=EgoyMDI2MDYyNC4wIKXMDSoASAFQAw%3D%3D" target="_blank" class="ct2-mf-btn">
                            <i class="fa-solid fa-location-dot"></i>
                            <div>Abrir en Google Maps<br><span>Iniciar ruta desde tu ubicación</span></div>
                        </a>
                    </div>

                    <!-- Zoom Controls Simulación (Opcional, el iframe ya trae los de Google) -->
                </div>
            </div>

            <!-- Columna Derecha: Formulario -->
            <div class="ct2-right">
                <div class="ct2-form-card">
                    <div class="ct2-form-header">
                        <div class="ct2-fh-icon"><i class="fa-solid fa-comment-dots"></i></div>
                        <div class="ct2-fh-text">
                            <h3>Déjanos tu consulta</h3>
                            <p>Completa el formulario y te responderemos a la brevedad.</p>
                        </div>
                    </div>

                    <form id="contacto-form" action="#" method="POST" autocomplete="off" novalidate onsubmit="return validateContactoForm(event)">
                        <div class="ct2-form-row">
                            <div class="ct2-input-group">
                                <i class="fa-regular fa-user ct2-input-icon"></i>
                                <input type="text" id="nombres" placeholder="Nombres">
                                <div class="ct2-error-msg" id="error-nombres"></div>
                            </div>
                            <div class="ct2-input-group">
                                <i class="fa-regular fa-user ct2-input-icon"></i>
                                <input type="text" id="apellidos" placeholder="Apellidos">
                                <div class="ct2-error-msg" id="error-apellidos"></div>
                            </div>
                        </div>
                        <div class="ct2-input-group">
                            <i class="fa-regular fa-envelope ct2-input-icon"></i>
                            <input type="email" id="correo" placeholder="Correo electrónico">
                            <div class="ct2-error-msg" id="error-correo"></div>
                        </div>
                        <div class="ct2-input-group">
                            <i class="fa-solid fa-phone ct2-input-icon"></i>
                            <input type="text" id="telefono" placeholder="Teléfono" maxlength="9" oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                            <div class="ct2-error-msg" id="error-telefono"></div>
                        </div>
                        <div class="ct2-input-group ct2-textarea-group">
                            <i class="fa-solid fa-pen ct2-input-icon"></i>
                            <textarea id="mensaje" placeholder="Mensaje"></textarea>
                            <div class="ct2-error-msg" id="error-mensaje"></div>
                        </div>

                        <button type="submit" class="ct2-submit-btn">
                            Enviar consulta <i class="fa-regular fa-paper-plane" style="margin-left: 8px;"></i>
                        </button>
                    </form>
                </div>
            </div>

        </div>

        <!-- Banner Inferior de Características -->
        <div class="ct2-bottom-banner">
            <div class="ct2-feature">
                <div class="ct2-f-icon text-blue"><i class="fa-solid fa-shield-halved"></i></div>
                <div class="ct2-f-text">
                    <h4>Atención segura y confiable</h4>
                    <p>Comprometidos con tu salud<br>y bienestar.</p>
                </div>
            </div>

            <div class="ct2-feature">
                <div class="ct2-f-icon text-blue-dark"><i class="fa-solid fa-user-group"></i></div>
                <div class="ct2-f-text">
                    <h4>Orientación personalizada</h4>
                    <p>Nuestro equipo está listo para<br>brindarte la mejor atención.</p>
                </div>
            </div>
            <div class="ct2-feature">
                <div class="ct2-f-icon text-red"><i class="fa-solid fa-heart-pulse"></i></div>
                <div class="ct2-f-text">
                    <h4>Emergencia 24/7</h4>
                    <p>Atención inmediata todos<br>los días del año.</p>
                </div>
            </div>
        </div>

    </div>
</section>

<!-- Modal de Validación Tailwind -->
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

<script src="/Nueva_Pagina_HCaleta_2026/public/assets/js/contacto.js"></script>
<?php require 'partials/footer.php'; ?>