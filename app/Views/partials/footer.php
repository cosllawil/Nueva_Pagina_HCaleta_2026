<?php

if (!isset($logoModel)) {
    require_once __DIR__ . '/../../Models/LogoModel.php';
    $logoModel = new LogoModel();
}
$logoFooter = $logoModel->getLogo('footer') ?? 'logo-white.svg';

if (!isset($sliderModel)) {
    require_once __DIR__ . '/../../Models/SliderModel.php';
    $sliderModel = new SliderModel();
}
$slides = $sliderModel->getSlides();

$archivoContador = __DIR__ . '/../../Core/contador.txt';

if (!file_exists($archivoContador)) {
    // Empezamos en 15 para que la próxima visita sea la 16
    file_put_contents($archivoContador, 15);
}

$visitas = (int) file_get_contents($archivoContador);

if (!isset($_SESSION['ya_visito'])) {
    $visitas++;
    file_put_contents($archivoContador, $visitas);
    $_SESSION['ya_visito'] = true;
}

$visitas_formateadas = str_pad($visitas, 8, "0", STR_PAD_LEFT);
?>
<!-- Footer -->
<footer class="footer" >
    <div class="container relative-container">
        <div class="footer-top">
            <!-- Column 1: Info -->
            <div class="footer-col" style="flex: 1.5;">
                <div class="logo-container footer-logo">
                    <img src="/Nueva_Pagina_HCaleta_2026/public/assets/img/logos/<?= htmlspecialchars($logoFooter) ?>" alt="Logo Hospital La Caleta" style="max-width: 250px; height: auto;">
                </div>
                <p class="footer-title">Bienvenidos al Portal</p>
                <p class="footer-desc" style="text-align: justify; line-height: 1.8;">
                    Centro hospitalario público de Segundo Nivel II-2 que ofrece servicios especializados en salud, administrado por el Gobierno Regional ubicado en el centro poblado ancashino de La Caleta, distrito de Chimbote, provincia del Santa.
                </p>
                <div class="footer-badges">
                    <div class="f-badge">
                        <div class="f-badge-icon"><i class="fa-solid fa-shield-halved"></i></div>
                        <span>Atención<br>segura</span>
                    </div>
                    <div class="f-badge">
                        <div class="f-badge-icon">
                            <span style="font-size: 10px; font-weight: bold; border: 1px solid #00b0ff; border-radius: 50%; width: 24px; height: 24px; display: flex; align-items: center; justify-content: center; color: #00b0ff;">24/7</span>
                        </div>
                        <span>Servicio<br>24/7</span>
                    </div>
                    <div class="f-badge">
                        <div class="f-badge-icon"><i class="fa-solid fa-users"></i></div>
                        <span>Profesionales<br>especializados</span>
                    </div>
                    <div class="f-badge">
                        <div class="f-badge-icon"><i class="fa-solid fa-hand-holding-heart"></i></div>
                        <span>Comprometidos<br>con tu bienestar</span>
                    </div>
                </div>
            </div>

            <!-- Column 2: Links -->
            <div class="footer-col">
                <p class="footer-title">Enlaces rápidos</p>
                <div class="footer-links">
                    <a href="#"><i class="fa-solid fa-angle-right" style="color: #00b0ff;"></i> Ministerio de Salud <i class="fa-solid fa-arrow-up-right-from-square external-link-icon"></i></a>
                    <a href="#"><i class="fa-solid fa-angle-right" style="color: #00b0ff;"></i> Gobierno Regional Áncash <i class="fa-solid fa-arrow-up-right-from-square external-link-icon"></i></a>
                    <a href="/Nueva_Pagina_HCaleta_2026/hclinica"><i class="fa-solid fa-angle-right" style="color: #00b0ff;"></i> Consulta Tu Historia Clínica <i class="fa-solid fa-arrow-up-right-from-square external-link-icon"></i></a>
                    <a href="#"><i class="fa-solid fa-angle-right" style="color: #00b0ff;"></i> Cupos Disponibles <i class="fa-solid fa-arrow-up-right-from-square external-link-icon"></i></a>
                    <a href="#"><i class="fa-solid fa-angle-right" style="color: #00b0ff;"></i> Convocatoria Cas <i class="fa-solid fa-arrow-up-right-from-square external-link-icon"></i></a>
                    <a href="#"><i class="fa-solid fa-angle-right" style="color: #00b0ff;"></i> Portal De Transparencia <i class="fa-solid fa-arrow-up-right-from-square external-link-icon"></i></a>
                    <a href="#"><i class="fa-solid fa-angle-right" style="color: #00b0ff;"></i> Libro De Reclamaciones <i class="fa-solid fa-arrow-up-right-from-square external-link-icon"></i></a>
                    <a href="#"><i class="fa-solid fa-angle-right" style="color: #00b0ff;"></i> Citas En Línea <i class="fa-solid fa-arrow-up-right-from-square external-link-icon"></i></a>
                </div>
            </div>

            <!-- Column 3: Contact -->
            <div class="footer-col" style="flex: 1.2;">
                <p class="footer-title">Información del contacto</p>
                <div class="footer-contact-item">
                    <div class="contact-icon-circle"><i class="fa-solid fa-location-dot"></i></div>
                    <div class="fc-info">
                        <strong>Av. Malecón Grau s/n</strong>
                        La Caleta - Chimbote, Áncash
                    </div>
                </div>
                <div class="footer-contact-item">
                    <div class="contact-icon-circle"><i class="fa-solid fa-phone"></i></div>
                    <div class="fc-info">
                        <strong>Teléfono (043) 327589</strong>
                        Emergencias 24/7
                    </div>
                </div>
                <div class="footer-contact-item">
                    <div class="contact-icon-circle"><i class="fa-solid fa-envelope"></i></div>
                    <div class="fc-info">
                        <strong>Correo electrónico</strong>
                        atencionalusuario@hcaleta.gob.pe
                    </div>
                </div>
                <div class="footer-contact-item">
                    <div class="contact-icon-circle"><i class="fa-brands fa-facebook-f"></i></div>
                    <div class="fc-info">
                        <strong>Red Social</strong>
                        Síguenos en Facebook
                    </div>
                </div>
                <div class="footer-contact-item" style="border-bottom: none;">
                    <div class="contact-icon-circle"><i class="fa-regular fa-clock"></i></div>
                    <div class="fc-info">
                        <strong>Horario de atención</strong>
                        Lunes a Domingo - 24 horas
                    </div>
                </div>
            </div>

            <!-- Column 4: Newsletter -->
            <div class="footer-col" style="flex: 1.1;">
                <p class="footer-title">Suscríbete al boletín</p>
                <p class="newsletter-text">Recibe noticias, novedades y campañas de salud directamente en tu correo.</p>
                <form class="newsletter-form" id="form-newsletter" novalidate>
                    <div style="position: relative;">
                        <input type="email" id="newsletter-email" placeholder="Tu correo electrónico" class="newsletter-input" style="width: 100%;">
                        <i class="fa-regular fa-envelope" style="position: absolute; right: 15px; top: 15px; color: white;"></i>
                        <div id="newsletter-error" style="color: #f87171; font-size: 13px; display: none; position: absolute; top: 100%; left: 0; margin-top: 4px;"></div>
                    </div>
                    <button type="submit" id="btn-subscribe" class="btn-subscribe" style="margin-top: 10px;">
                        Suscríbete ahora <i class="fa-solid fa-paper-plane"></i>
                    </button>
                </form>

                <div style="margin-top: 40px; display: flex; align-items: center; gap: 10px; color: white; font-weight: 500; font-size: 16px;">
                    <i class="fa-brands fa-edge" style="font-size: 20px;"></i> Visitante N° <?= $visitas_formateadas; ?>
                </div>
            </div>
        </div>

        <div class="footer-bottom">
            <div class="fb-left" style="display: flex; align-items: center; gap: 15px;">
                <div style="width: 45px; height: 45px; background: #0056b3; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-size: 20px;">
                    <i class="fa-solid fa-lock"></i>
                </div>
                <div>
                    © <?= date('Y'); ?> Hospital La Caleta.<br>
                    Todos los derechos reservados.
                </div>
            </div>

            <div class="footer-bottom-links">
                <a href="#" id="btn-privacy-policy" onclick="event.preventDefault();"><i class="fa-regular fa-circle-check" style="margin-right: 5px;"></i> Política de privacidad</a>
                <span class="divider">|</span>
                <a href="#" id="btn-cookies-policy" onclick="event.preventDefault();"><i class="fa-solid fa-file-contract" style="margin-right: 5px;"></i> Política de cookies</a>
                <span class="divider">|</span>
                <a href="#" id="btn-terms-conditions" onclick="event.preventDefault();"><i class="fa-solid fa-circle-info" style="margin-right: 5px;"></i> Términos y condiciones</a>
            </div>

            <div class="fb-right" style="display: flex; align-items: center; gap: 15px;">
                <span>Síguenos en :</span>
                <div class="social-links">
                    <a href="https://www.facebook.com/HospitalLaCaletaoficial/?locale=es_LA" target="_blank" rel="noopener noreferrer" style="background: #1877f2;"><i class="fa-brands fa-facebook-f"></i></a>
                    <a href="javascript:void(0);" style="background: #e4405f;"><i class="fa-brands fa-instagram"></i></a>
                    <a href="javascript:void(0);" style="background: #cd201f;"><i class="fa-brands fa-youtube"></i></a>
                    <a href="javascript:void(0);" style="background: #0077b5;"><i class="fa-brands fa-linkedin-in"></i></a>
                </div>
            </div>
        </div>
    </div>
</footer>

<!-- Chatbot Widget -->
<div class="chat-widget" id="chatWidget">
    <div class="chat-window" id="chatWindow">
        <div class="chat-header">
            <div class="chat-header-info">
                <div class="chat-avatar-top">
                    <img src="/Nueva_Pagina_HCaleta_2026/public/assets/img/chatbots/chatbox.png" alt="Atención" style="width: 100%; height: 100%; object-fit: contain; border-radius: 50%;">
                    <span class="online-indicator"></span>
                </div>
                <div class="chat-header-text">
                    <h4>CALETITA IA </h4>
                    <p>En línea ahora</p>
                </div>
            </div>
            <button class="chat-close" id="chatCloseBtn"><i class="fa-solid fa-xmark"></i></button>
        </div>

        <div class="chat-body">
            <div class="chat-date-separator">Hoy</div>
            <!-- Primer Mensaje -->
            <div class="chat-message received">
                <div class="chat-msg-avatar" style="background: transparent;">
                    <img src="/Nueva_Pagina_HCaleta_2026/public/assets/img/chatbots/chatbox.png" alt="Bot" style="width: 100%; height: 100%; object-fit: contain; border-radius: 50%;">
                </div>
                <div class="chat-msg-content">
                    <div class="chat-msg-bubble">
                        <?php
                        $hora = (int)(new DateTime('now', new DateTimeZone('America/Lima')))->format('G');
                        if ($hora >= 6 && $hora < 12) {
                            $saludo = "buenos días";
                        } elseif ($hora >= 12 && $hora < 19) {
                            $saludo = "buenas tardes";
                        } else {
                            $saludo = "buenas noches";
                        }
                        ?>
                        ¡Hola, <?= $saludo ?>! 👋 Bienvenido, soy el <b>asistente virtual del Hospital La Caleta</b>. ¿En qué podemos ayudarte el día de hoy?
                    </div>
                </div>
            </div>

            <!-- Segundo Mensaje -->
            <div class="chat-message received">
                <div class="chat-msg-avatar" style="background: transparent;">
                    <img src="/Nueva_Pagina_HCaleta_2026/public/assets/img/chatbots/chatbox.png" alt="Bot" style="width: 100%; height: 100%; object-fit: contain; border-radius: 50%;">
                </div>
                <div class="chat-msg-content">
                    <div class="chat-msg-bubble">
                        Elige un tema o escribe tu consulta al <b>asistente virtual del Hospital La Caleta</b>.
                    </div>

                    <!-- Opciones del Chat -->
                    <div class="chat-options-grid">
                        <button class="chat-option-btn"><i class="fa-solid fa-book-medical"></i><span>Saber Mi Historia Clínica</span></button>
                        <button class="chat-option-btn"><i class="fa-solid fa-calendar-plus"></i><span>Cupos Disponibles</span></button>
                        <button class="chat-option-btn"><i class="fa-solid fa-microscope"></i><span>Resultados de Exámenes</span></button>
                        <button class="chat-option-btn"><i class="fa-solid fa-calendar-check"></i><span>Mi Próxima Cita Agendada</span></button>
                        <button class="chat-option-btn"><i class="fa-solid fa-user-doctor"></i><span>Nuestros Especialistas</span></button>
                        <button class="chat-option-btn"><i class="fa-solid fa-circle-info"></i><span>Información General</span></button>
                    </div>

                    <span class="chat-time">
                        <script>
                            document.write(new Date().toLocaleTimeString('es-PE', {
                                hour: '2-digit',
                                minute: '2-digit'
                            }));
                        </script>
                    </span>
                </div>
            </div>
        </div>

        <div class="chat-footer">
            <input type="text" placeholder="Escribe tu mensaje..." class="chat-input">
            <button class="chat-send"><i class="fa-solid fa-paper-plane"></i></button>
        </div>
    </div>
    <button class="chat-toggle" id="chatToggleBtn">
        <img src="/Nueva_Pagina_HCaleta_2026/public/assets/img/chatbots/chatbox.png" alt="Chat" class="chat-icon-main" style="width: 100%; height: 100%; object-fit: cover; border-radius: 50%; transform: scale(1.35);">
        <i class="fa-solid fa-xmark chat-icon-close" style="display: none;"></i>
    </button>
</div>

<!-- Offline Overlay -->
<div id="offline-overlay" class="offline-overlay">
    <div class="offline-content">
        <i class="fa-solid fa-wifi searching-wifi" style="font-size: 50px; color: #ff4757; margin-bottom: 15px;"></i>
        <h2>¡Ups! Sin conexión a Internet</h2>
        <p>Parece que has perdido tu conexión. Por favor, revisa tu red e inténtalo de nuevo.</p>
        <button onclick="window.location.reload()" class="btn btn-primary" style="margin-top: 15px;"><i class="fa-solid fa-rotate-right"></i> Reintentar</button>
    </div>
</div>

<!-- Global Custom Modal for Newsletter (Migrado de cuposdisponibles) -->
<div id="newsletter-modal" style="display: none; position: fixed; inset: 0; z-index: 9999; overflow-y: auto;">
    <div class="global-modal-overlay" id="newsletter-modal-overlay"></div>
    <div class="global-modal-wrapper">
        <div class="global-modal-content">
            <div class="global-modal-body">
                <div class="global-modal-flex">
                    <div class="global-modal-icon-container" id="newsletter-modal-icon">
                        <i class="fa-solid fa-check global-modal-icon" id="newsletter-modal-icon-i"></i>
                    </div>
                    <div class="global-modal-text-container">
                        <h3 class="global-modal-title" id="newsletter-modal-title">Validación</h3>
                        <p class="global-modal-message" id="newsletter-modal-text">
                            Te hemos enviado un correo de confirmación.
                        </p>
                    </div>
                </div>
            </div>
            <div class="global-modal-footer">
                <button type="button" class="global-btn-modal" id="newsletter-modal-close">
                    <i id="newsletter-modal-btn-icon" class="fa-solid fa-check"></i> <span id="newsletter-modal-btn-text">Entendido</span>
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Tailwind Custom Modal for Privacy Policy -->
<div id="privacy-modal" class="tw-fixed tw-inset-0 tw-z-[9999] tw-hidden tw-flex tw-items-center tw-justify-center tw-bg-gray-900/60 tw-backdrop-blur-sm tw-transition-opacity tw-duration-300 tw-opacity-0">
    <div class="tw-bg-white tw-rounded-2xl tw-shadow-2xl tw-w-11/12 tw-max-w-3xl tw-max-h-[85vh] tw-flex tw-flex-col tw-overflow-hidden tw-transform tw-scale-95 tw-transition-transform tw-duration-300" id="privacy-modal-content">

        <!-- Header -->
        <div class="tw-px-6 tw-py-4 tw-border-b tw-border-gray-100 tw-flex tw-justify-between tw-items-center tw-bg-gray-50">
            <h3 class="tw-text-xl tw-font-bold tw-text-gray-800 tw-flex tw-items-center tw-gap-2">
                <i class="fa-solid fa-shield-halved tw-text-blue-600"></i> Política de Privacidad
            </h3>
            <button id="privacy-modal-close-icon" class="tw-h-9 tw-w-9 tw-flex tw-items-center tw-justify-center tw-rounded-full tw-bg-transparent tw-text-gray-400 hover:tw-bg-gray-100 hover:tw-text-gray-700 focus:tw-outline-none focus:tw-ring-2 focus:tw-ring-gray-200 tw-transition-all tw-duration-200">
                <i class="fa-solid fa-xmark tw-text-xl"></i>
            </button>
        </div>

        <!-- Body (Scrollable) -->
        <div class="tw-p-6 tw-overflow-y-auto tw-flex-1 tw-text-left tw-text-gray-600 tw-text-sm tw-space-y-4">

            <div>
                <h4 class="tw-font-bold tw-text-gray-800 tw-text-base tw-mb-1">1. Identidad y Domicilio</h4>
                <p>El Hospital La Caleta, ubicado en Av. Malecón Grau s/n, La Caleta - Chimbote, Áncash, es el titular del banco de datos donde se almacenará su información, en cumplimiento con la Ley de Protección de Datos Personales (Ley N° 29733).</p>
            </div>

            <div>
                <h4 class="tw-font-bold tw-text-gray-800 tw-text-base tw-mb-1">2. ¿Qué información recopilamos?</h4>
                <p>Recopilamos datos de identificación (nombres, apellidos, DNI) y datos de contacto (correo electrónico, teléfono) proporcionados voluntariamente por los usuarios a través de nuestros formularios digitales.</p>
            </div>

            <div>
                <h4 class="tw-font-bold tw-text-gray-800 tw-text-base tw-mb-1">3. Finalidad del tratamiento</h4>
                <p>Los datos solicitados se utilizarán exclusivamente para:</p>
                <ul class="tw-list-disc tw-pl-5 tw-mt-1 tw-space-y-1">
                    <li>Gestionar consultas y citas médicas.</li>
                    <li>Envío de boletines informativos, campañas de salud y avisos.</li>
                    <li>Atención de quejas a través del Libro de Reclamaciones.</li>
                    <li>Fines estadísticos internos.</li>
                </ul>
            </div>

            <div>
                <h4 class="tw-font-bold tw-text-gray-800 tw-text-base tw-mb-1">4. Confidencialidad y Seguridad</h4>
                <p>En el Hospital La Caleta garantizamos que su información es estrictamente confidencial. Utilizamos servidores seguros y protocolos encriptados para evitar accesos no autorizados. <strong>No vendemos, no alquilamos , ni compartimos su información con terceros.</strong></p>
            </div>

            <div>
                <h4 class="tw-font-bold tw-text-gray-800 tw-text-base tw-mb-1">5. Derechos ARCO</h4>
                <p>Usted puede ejercer sus derechos de <strong>Acceso, Rectificación, Cancelación y Oposición (ARCO)</strong> enviando una solicitud al correo electrónico <span class="tw-font-semibold">atencionalusuario@hcaleta.gob.pe</span> o acercándose a nuestra oficina de Mesa de Partes presencial.</p>
            </div>

        </div>

        <!-- Footer -->
        <div class="tw-px-6 tw-py-4 tw-border-t tw-border-gray-100 tw-bg-gray-50 tw-flex tw-justify-end">
            <button id="privacy-modal-close-btn" class="tw-inline-flex tw-justify-center tw-items-center tw-gap-2 tw-rounded-xl tw-border tw-border-transparent tw-bg-blue-600 tw-px-6 tw-py-2.5 tw-text-sm tw-font-semibold tw-text-white tw-shadow-sm hover:tw-bg-blue-700 focus:tw-outline-none focus:tw-ring-2 focus:tw-ring-blue-500 focus:tw-ring-offset-2 tw-transition-colors">
                <i class="fa-solid fa-check"></i> Entendido
            </button>
        </div>
    </div>
</div>

<!-- Tailwind Custom Modal for Cookies Policy -->
<div id="cookies-modal" class="tw-fixed tw-inset-0 tw-z-[9999] tw-hidden tw-flex tw-items-center tw-justify-center tw-bg-gray-900/60 tw-backdrop-blur-sm tw-transition-opacity tw-duration-300 tw-opacity-0">
    <div class="tw-bg-white tw-rounded-2xl tw-shadow-2xl tw-w-11/12 tw-max-w-3xl tw-max-h-[85vh] tw-flex tw-flex-col tw-overflow-hidden tw-transform tw-scale-95 tw-transition-transform tw-duration-300" id="cookies-modal-content">

        <!-- Header -->
        <div class="tw-px-6 tw-py-4 tw-border-b tw-border-gray-100 tw-flex tw-justify-between tw-items-center tw-bg-gray-50">
            <h3 class="tw-text-xl tw-font-bold tw-text-gray-800 tw-flex tw-items-center tw-gap-2">
                <i class="fa-solid fa-cookie-bite tw-text-orange-500"></i> Política de Cookies
            </h3>
            <button id="cookies-modal-close-icon" class="tw-h-9 tw-w-9 tw-flex tw-items-center tw-justify-center tw-rounded-full tw-bg-transparent tw-text-gray-400 hover:tw-bg-gray-100 hover:tw-text-gray-700 focus:tw-outline-none focus:tw-ring-2 focus:tw-ring-gray-200 tw-transition-all tw-duration-200">
                <i class="fa-solid fa-xmark tw-text-xl"></i>
            </button>
        </div>

        <!-- Body (Scrollable) -->
        <div class="tw-p-6 tw-overflow-y-auto tw-flex-1 tw-text-left tw-text-gray-600 tw-text-sm tw-space-y-4">

            <div>
                <h4 class="tw-font-bold tw-text-gray-800 tw-text-base tw-mb-1">1. ¿Qué son las cookies?</h4>
                <p>Las cookies son pequeños archivos de texto que se descargan y almacenan en su dispositivo (computadora, smartphone o tablet) cuando visita nuestra página web. Ayudan a que el sitio web funcione correctamente y a mejorar la experiencia del usuario.</p>
            </div>

            <div>
                <h4 class="tw-font-bold tw-text-gray-800 tw-text-base tw-mb-1">2. ¿Qué tipo de cookies usamos?</h4>
                <ul class="tw-list-disc tw-pl-5 tw-mt-1 tw-space-y-1">
                    <li><strong>Cookies Técnicas (Estrictamente Necesarias):</strong> Son indispensables para navegar por el sitio web. Por ejemplo, mantienen la sesión del usuario activa. Sin ellas, funciones básicas no operarían adecuadamente.</li>
                    <li><strong>Cookies de Análisis:</strong> Nos permiten cuantificar el número de visitantes para realizar la medición y análisis estadístico del uso que hacen del portal, con el fin de introducir mejoras.</li>
                </ul>
            </div>

            <div>
                <h4 class="tw-font-bold tw-text-gray-800 tw-text-base tw-mb-1">3. ¿Cómo deshabilitar las cookies?</h4>
                <p>Usted puede restringir, bloquear o borrar las cookies de este sitio web desde la configuración de su navegador web (Google Chrome, Mozilla Firefox, Safari, Edge, etc.). Tenga en cuenta que deshabilitar cookies técnicas podría afectar el correcto funcionamiento del portal.</p>
            </div>

            <div>
                <h4 class="tw-font-bold tw-text-gray-800 tw-text-base tw-mb-1">4. Actualizaciones de la política</h4>
                <p>El Hospital La Caleta se reserva el derecho de modificar esta Política de Cookies en función de nuevas exigencias legislativas, por lo que se aconseja a los usuarios su visita periódica.</p>
            </div>

        </div>

        <!-- Footer -->
        <div class="tw-px-6 tw-py-4 tw-border-t tw-border-gray-100 tw-bg-gray-50 tw-flex tw-justify-end">
            <button id="cookies-modal-close-btn" class="tw-inline-flex tw-justify-center tw-items-center tw-gap-2 tw-rounded-xl tw-border tw-border-transparent tw-bg-blue-600 tw-px-6 tw-py-2.5 tw-text-sm tw-font-semibold tw-text-white tw-shadow-sm hover:tw-bg-blue-700 focus:tw-outline-none focus:tw-ring-2 focus:tw-ring-blue-500 focus:tw-ring-offset-2 tw-transition-colors">
                <i class="fa-solid fa-check"></i> Entendido
            </button>
        </div>
    </div>
</div>

<!-- Tailwind Custom Modal for Terms and Conditions -->
<div id="terms-modal" class="tw-fixed tw-inset-0 tw-z-[9999] tw-hidden tw-flex tw-items-center tw-justify-center tw-bg-gray-900/60 tw-backdrop-blur-sm tw-transition-opacity tw-duration-300 tw-opacity-0">
    <div class="tw-bg-white tw-rounded-2xl tw-shadow-2xl tw-w-11/12 tw-max-w-3xl tw-max-h-[85vh] tw-flex tw-flex-col tw-overflow-hidden tw-transform tw-scale-95 tw-transition-transform tw-duration-300" id="terms-modal-content">

        <!-- Header -->
        <div class="tw-px-6 tw-py-4 tw-border-b tw-border-gray-100 tw-flex tw-justify-between tw-items-center tw-bg-gray-50">
            <h3 class="tw-text-xl tw-font-bold tw-text-gray-800 tw-flex tw-items-center tw-gap-2">
                <i class="fa-solid fa-file-signature tw-text-indigo-600"></i> Términos y Condiciones
            </h3>
            <button id="terms-modal-close-icon" class="tw-h-9 tw-w-9 tw-flex tw-items-center tw-justify-center tw-rounded-full tw-bg-transparent tw-text-gray-400 hover:tw-bg-gray-100 hover:tw-text-gray-700 focus:tw-outline-none focus:tw-ring-2 focus:tw-ring-gray-200 tw-transition-all tw-duration-200">
                <i class="fa-solid fa-xmark tw-text-xl"></i>
            </button>
        </div>

        <!-- Body (Scrollable) -->
        <div class="tw-p-6 tw-overflow-y-auto tw-flex-1 tw-text-left tw-text-gray-600 tw-text-sm tw-space-y-4">

            <div>
                <h4 class="tw-font-bold tw-text-gray-800 tw-text-base tw-mb-1">1. Aceptación de los términos</h4>
                <p>Al acceder y utilizar el portal web del Hospital La Caleta, usted acepta estar sujeto a los presentes Términos y Condiciones de Uso. Si no está de acuerdo con alguno de los términos, le rogamos no utilizar nuestros servicios en línea.</p>
            </div>

            <div>
                <h4 class="tw-font-bold tw-text-gray-800 tw-text-base tw-mb-1">2. Uso de los servicios</h4>
                <p>El portal está diseñado para brindar información sobre servicios de salud, permitir la consulta de citas y resultados, y proporcionar un canal de comunicación. El usuario se compromete a proporcionar información veraz, exacta y actualizada en los formularios que se requieran.</p>
            </div>

            <div>
                <h4 class="tw-font-bold tw-text-gray-800 tw-text-base tw-mb-1">3. Propiedad Intelectual</h4>
                <p>Todo el contenido de este sitio (textos, gráficos, logotipos, íconos, imágenes) es propiedad exclusiva del Hospital La Caleta o de sus proveedores de contenido, y está protegido por las leyes de propiedad intelectual peruanas e internacionales.</p>
            </div>

            <div>
                <h4 class="tw-font-bold tw-text-gray-800 tw-text-base tw-mb-1">4. Limitación de Responsabilidad</h4>
                <p>El Hospital La Caleta se esfuerza por mantener la información del sitio actualizada y sin errores. Sin embargo, no asume responsabilidad por interrupciones técnicas del sistema, problemas de conexión o el uso indebido de la información por parte de terceros.</p>
            </div>

            <div>
                <h4 class="tw-font-bold tw-text-gray-800 tw-text-base tw-mb-1">5. Modificaciones</h4>
                <p>El Hospital se reserva el derecho de modificar estos Términos y Condiciones en cualquier momento sin previo aviso. Es responsabilidad del usuario revisar periódicamente esta sección.</p>
            </div>

        </div>

        <!-- Footer -->
        <div class="tw-px-6 tw-py-4 tw-border-t tw-border-gray-100 tw-bg-gray-50 tw-flex tw-justify-end">
            <button id="terms-modal-close-btn" class="tw-inline-flex tw-justify-center tw-items-center tw-gap-2 tw-rounded-xl tw-border tw-border-transparent tw-bg-blue-600 tw-px-6 tw-py-2.5 tw-text-sm tw-font-semibold tw-text-white tw-shadow-sm hover:tw-bg-blue-700 focus:tw-outline-none focus:tw-ring-2 focus:tw-ring-blue-500 focus:tw-ring-offset-2 tw-transition-colors">
                <i class="fa-solid fa-check"></i> Entendido
            </button>
        </div>
    </div>
</div>

<!-- Tailwind Custom Modal for Cronograma -->
<div id="cronograma-modal" class="tw-fixed tw-inset-0 tw-z-[9999] tw-hidden tw-flex tw-items-center tw-justify-center tw-bg-gray-900/60 tw-backdrop-blur-sm tw-transition-opacity tw-duration-300 tw-opacity-0">
    <div class="tw-bg-white tw-rounded-2xl tw-shadow-2xl tw-w-11/12 tw-max-w-4xl tw-max-h-[90vh] tw-flex tw-flex-col tw-overflow-hidden tw-transform tw-scale-95 tw-transition-transform tw-duration-300" id="cronograma-modal-content">

        <!-- Header -->
        <div class="tw-px-6 tw-py-4 tw-border-b tw-border-gray-100 tw-flex tw-justify-between tw-items-center tw-bg-gray-50">
            <h3 class="tw-text-xl tw-font-bold tw-text-gray-800 tw-flex tw-items-center tw-gap-2">
                <i class="fa-regular fa-calendar-days tw-text-blue-600"></i> Cronograma de Citas
            </h3>
            <button id="cronograma-modal-close-icon" class="tw-h-9 tw-w-9 tw-flex tw-items-center tw-justify-center tw-rounded-full tw-bg-transparent tw-text-gray-400 hover:tw-bg-gray-100 hover:tw-text-gray-700 focus:tw-outline-none focus:tw-ring-2 focus:tw-ring-gray-200 tw-transition-all tw-duration-200">
                <i class="fa-solid fa-xmark tw-text-xl"></i>
            </button>
        </div>

        <!-- Body (Image container) -->
        <div class="tw-p-4 tw-overflow-y-auto tw-flex-1 tw-flex tw-justify-center tw-items-start tw-bg-gray-100 tw-relative tw-min-h-[300px]">
            <div id="cronograma-loader" class="tw-absolute tw-inset-0 tw-flex tw-items-center tw-justify-center tw-bg-gray-100 tw-z-10">
                <i class="fa-solid fa-circle-notch fa-spin tw-text-4xl tw-text-blue-600"></i>
            </div>
            <img id="cronograma-img" src="" alt="Cronograma de Citas" class="tw-max-w-full tw-h-auto tw-rounded tw-shadow tw-hidden tw-my-auto">
            <div id="cronograma-error" class="tw-hidden tw-text-red-500 tw-font-bold tw-text-center tw-w-full"></div>
        </div>

        <!-- Footer -->
        <div class="tw-px-6 tw-py-4 tw-border-t tw-border-gray-100 tw-bg-gray-50 tw-flex tw-justify-end">
            <button id="cronograma-modal-close-btn" class="tw-inline-flex tw-justify-center tw-items-center tw-gap-2 tw-rounded-xl tw-border tw-border-transparent tw-bg-blue-600 tw-px-6 tw-py-2.5 tw-text-sm tw-font-semibold tw-text-white tw-shadow-sm hover:tw-bg-blue-700 focus:tw-outline-none focus:tw-ring-2 focus:tw-ring-blue-500 focus:tw-ring-offset-2 tw-transition-colors">
                <i class="fa-solid fa-check"></i> Cerrar
            </button>
        </div>
    </div>
</div>

<!-- Tailwind Custom Modal for Horario de Atención -->
<div id="horario-modal" class="tw-fixed tw-inset-0 tw-z-[9999] tw-hidden tw-flex tw-items-center tw-justify-center tw-bg-gray-900/60 tw-backdrop-blur-sm tw-transition-opacity tw-duration-300 tw-opacity-0">
    <div class="tw-bg-white tw-rounded-2xl tw-shadow-2xl tw-w-11/12 tw-max-w-4xl tw-max-h-[90vh] tw-flex tw-flex-col tw-overflow-hidden tw-transform tw-scale-95 tw-transition-transform tw-duration-300" id="horario-modal-content">

        <!-- Header -->
        <div class="tw-px-6 tw-py-4 tw-border-b tw-border-gray-100 tw-flex tw-justify-between tw-items-center tw-bg-gray-50">
            <h3 class="tw-text-xl tw-font-bold tw-text-gray-800 tw-flex tw-items-center tw-gap-2">
                <i class="fa-regular fa-clock tw-text-blue-600"></i> Horario de Atención
            </h3>
            <button id="horario-modal-close-icon" class="tw-h-9 tw-w-9 tw-flex tw-items-center tw-justify-center tw-rounded-full tw-bg-transparent tw-text-gray-400 hover:tw-bg-gray-100 hover:tw-text-gray-700 focus:tw-outline-none focus:tw-ring-2 focus:tw-ring-gray-200 tw-transition-all tw-duration-200">
                <i class="fa-solid fa-xmark tw-text-xl"></i>
            </button>
        </div>

        <!-- Body (Image container) -->
        <div class="tw-p-4 tw-overflow-y-auto tw-flex-1 tw-flex tw-justify-center tw-items-start tw-bg-gray-100 tw-relative tw-min-h-[300px]">
            <div id="horario-loader" class="tw-absolute tw-inset-0 tw-flex tw-items-center tw-justify-center tw-bg-gray-100 tw-z-10">
                <i class="fa-solid fa-circle-notch fa-spin tw-text-4xl tw-text-blue-600"></i>
            </div>
            <img id="horario-img" src="" alt="Horario de Atención" class="tw-max-w-full tw-h-auto tw-rounded tw-shadow tw-hidden tw-my-auto">
            <div id="horario-error" class="tw-hidden tw-text-red-500 tw-font-bold tw-text-center tw-w-full"></div>
        </div>

        <!-- Footer -->
        <div class="tw-px-6 tw-py-4 tw-border-t tw-border-gray-100 tw-bg-gray-50 tw-flex tw-justify-end">
            <button id="horario-modal-close-btn" class="tw-inline-flex tw-justify-center tw-items-center tw-gap-2 tw-rounded-xl tw-border tw-border-transparent tw-bg-blue-600 tw-px-6 tw-py-2.5 tw-text-sm tw-font-semibold tw-text-white tw-shadow-sm hover:tw-bg-blue-700 focus:tw-outline-none focus:tw-ring-2 focus:tw-ring-blue-500 focus:tw-ring-offset-2 tw-transition-colors">
                <i class="fa-solid fa-check"></i> Cerrar
            </button>
        </div>
    </div>
</div>

<!-- Tailwind Custom Modal for Ubicanos (Mapa) -->
<div id="mapa-modal" class="tw-fixed tw-inset-0 tw-z-[9999] tw-hidden tw-flex tw-items-center tw-justify-center tw-bg-gray-900/60 tw-backdrop-blur-sm tw-transition-opacity tw-duration-300 tw-opacity-0">
    <div class="tw-bg-white tw-rounded-2xl tw-shadow-2xl tw-w-11/12 tw-max-w-5xl tw-h-[80vh] tw-flex tw-flex-col tw-overflow-hidden tw-transform tw-scale-95 tw-transition-transform tw-duration-300" id="mapa-modal-content">

        <!-- Header -->
        <div class="tw-px-6 tw-py-4 tw-border-b tw-border-gray-100 tw-flex tw-justify-between tw-items-center tw-bg-gray-50">
            <h3 class="tw-text-xl tw-font-bold tw-text-gray-800 tw-flex tw-items-center tw-gap-2">
                <i class="fa-solid fa-location-dot tw-text-red-600"></i> Ubicación del Hospital La Caleta
            </h3>
            <button id="mapa-modal-close-icon" class="tw-h-9 tw-w-9 tw-flex tw-items-center tw-justify-center tw-rounded-full tw-bg-transparent tw-text-gray-400 hover:tw-bg-gray-100 hover:tw-text-gray-700 focus:tw-outline-none focus:tw-ring-2 focus:tw-ring-gray-200 tw-transition-all tw-duration-200">
                <i class="fa-solid fa-xmark tw-text-xl"></i>
            </button>
        </div>

        <!-- Body (Google Maps iframe) -->
        <div class="tw-flex-1 tw-relative tw-w-full tw-h-full">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3957.514436814389!2d-78.60155202500057!3d-9.077977490984952!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x91ab814041b37b01%3A0xc0fb1df8c89408b0!2sHospital%20La%20Caleta!5e0!3m2!1ses-PE!2spe!4v1716388902525!5m2!1ses-PE!2spe" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>

        <!-- Footer -->
        <div class="tw-px-6 tw-py-4 tw-border-t tw-border-gray-100 tw-bg-gray-50 tw-flex tw-justify-end">
            <button id="mapa-modal-close-btn" class="tw-inline-flex tw-justify-center tw-items-center tw-gap-2 tw-rounded-xl tw-border tw-border-transparent tw-bg-blue-600 tw-px-6 tw-py-2.5 tw-text-sm tw-font-semibold tw-text-white tw-shadow-sm hover:tw-bg-blue-700 focus:tw-outline-none focus:tw-ring-2 focus:tw-ring-blue-500 focus:tw-ring-offset-2 tw-transition-colors">
                <i class="fa-solid fa-check"></i> Cerrar
            </button>
        </div>
    </div>
</div>

<!-- Cookie Consent Banner -->
<div id="cookie-consent-banner" class="tw-fixed tw-bottom-4 tw-left-4 tw-z-[9998] tw-hidden tw-transform tw-translate-y-10 tw-opacity-0 tw-transition-all tw-duration-500">
    <div class="tw-bg-white tw-rounded-2xl tw-shadow-[0_10px_40px_rgba(0,0,0,0.15)] tw-border tw-border-gray-100 tw-p-5 tw-w-11/12 tw-max-w-sm tw-flex tw-flex-col tw-gap-4">
        <div class="tw-flex tw-items-start tw-gap-3">
            <div class="tw-mt-1 tw-flex-shrink-0 tw-h-10 tw-w-10 tw-bg-orange-50 tw-text-orange-500 tw-rounded-full tw-flex tw-items-center tw-justify-center">
                <i class="fa-solid fa-cookie-bite tw-text-xl"></i>
            </div>
            <div>
                <h4 class="tw-font-bold tw-text-gray-800 tw-text-base tw-mb-1">Valoramos tu privacidad</h4>
                <p class="tw-text-gray-600 tw-text-xs tw-leading-relaxed">
                    Utilizamos cookies propias y de terceros para mejorar tu experiencia de navegación y analizar nuestro tráfico.
                </p>
            </div>
        </div>
        <div class="tw-flex tw-items-center tw-justify-end tw-gap-3 tw-mt-dim2">
            <button id="btn-cookie-config" class="tw-border-none tw-inline-flex tw-justify-center tw-items-center tw-gap-2 tw-rounded-xl tw-bg-red-500 tw-px-5 tw-py-2.5 tw-text-sm tw-font-bold tw-text-white tw-shadow-md hover:tw-bg-red-600 hover:tw-shadow-lg focus:tw-outline-none focus:tw-ring-2 focus:tw-ring-red-500 focus:tw-ring-offset-2 tw-transition-all tw-duration-200">
                <i class="fa-solid fa-gear"></i> Saber más
            </button>
            <button id="btn-cookie-accept" class="tw-border-none tw-inline-flex tw-justify-center tw-items-center tw-gap-2 tw-rounded-xl tw-bg-blue-600 tw-px-6 tw-py-2.5 tw-text-sm tw-font-bold tw-text-white tw-shadow-md hover:tw-bg-blue-700 hover:tw-shadow-lg focus:tw-outline-none focus:tw-ring-2 focus:tw-ring-blue-500 focus:tw-ring-offset-2 tw-transition-all tw-duration-200">
                <i class="fa-solid fa-check"></i> Aceptar
            </button>
        </div>
    </div>
</div>

<!-- Dynamic Slider Data -->
<script>
    window.sliderData = <?= json_encode($slides) ?>;
</script>

<!-- Scripts -->
<script src="/Nueva_Pagina_HCaleta_2026/public/assets/js/main.js?v=53"></script>

<!-- Preloader Script -->
<script>
    window.addEventListener('load', function() {
        const preloader = document.getElementById('preloader');
        if (preloader) {
            preloader.classList.add('preloader-fade-out');
            setTimeout(() => {
                preloader.style.display = 'none';
            }, 500);
        }
    });
</script>

<!-- AOS Animation JS -->
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({
        duration: 800,
        easing: 'ease-out-cubic',
        once: true,
        offset: 50
    });
</script>
</body>

</html>



