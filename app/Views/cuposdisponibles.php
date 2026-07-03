<?php include 'partials/header.php'; ?>

<!-- Select2 CSS (Buscador en combo) -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

<!-- Archivo CSS exclusivo para esta vista -->
<link rel="stylesheet" href="/Nueva_Pagina_HCaleta_2026/public/assets/css/cuposdisponibles.css?v=<?php echo time(); ?>">

<section class="cuposdisponibles-section">

    <!-- Banner Cabecera -->
    <div class="cuposdisponibles-banner-container">
        <div class="cuposdisponibles-banner">
            <!-- Icono de calendario con ticket -->
            <i class="fa-solid fa-ticket cuposdisponibles-banner-icon"></i>

            <div class="cuposdisponibles-banner-content">
                <h1 class="cuposdisponibles-banner-title">
                    <i class="fa-solid fa-ticket" style="margin-right: 8px;"></i> Cupos Disponibles
                </h1>
                <p class="cuposdisponibles-banner-text">
                    Consulte en tiempo real los cupos médicos disponibles por especialidad y fecha de atención.
                </p>
            </div>
        </div>
    </div>

    <!-- Contenedor Principal -->
    <div class="cuposdisponibles-container">

        <!-- Formulario de Búsqueda -->
        <div class="cuposdisponibles-search-box">
            <h3 class="cuposdisponibles-title" style="color: #1e3a8a; font-weight: 900; letter-spacing: -0.5px;">Buscar Disponibilidad de Cupos</h3>

            <form id="formBusquedaCupos" class="cuposdisponibles-form" novalidate>
                <div class="cuposdisponibles-form-row">

                    <!-- Columna 1: Especialidad -->
                    <div class="cuposdisponibles-form-col">
                        <label class="cuposdisponibles-form-label">Especialidad</label>
                        <select id="input_especialidad" name="especialidad" class="cuposdisponibles-form-input">
                            <option value="TODAS">Todas las especialidades</option>
                            <?php if (!empty($especialidades)): ?>
                                <?php foreach ($especialidades as $esp): ?>
                                    <option value="<?= htmlspecialchars($esp['Nombre']) ?>"><?= htmlspecialchars($esp['Nombre']) ?></option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                        <div id="error_especialidad" class="cuposdisponibles-form-error">Este campo es obligatorio</div>
                    </div>

                    <!-- Columna Nueva: Turno -->
                    <div class="cuposdisponibles-form-col">
                        <label class="cuposdisponibles-form-label">Turno</label>
                        <select id="input_turno" name="turno" class="cuposdisponibles-form-input">
                            <option value="">Todos los turnos...</option>
                            <?php if (!empty($turnos)): ?>
                                <?php foreach ($turnos as $tur): ?>
                                    <option value="<?= htmlspecialchars($tur['Descripcion']) ?>"><?= htmlspecialchars($tur['Descripcion']) ?></option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                        <div id="error_turno" class="cuposdisponibles-form-error">Este campo es obligatorio</div>
                    </div>

                    <!-- Columna 2: Fecha -->
                    <div class="cuposdisponibles-form-col">
                        <label class="cuposdisponibles-form-label">Fecha de Búsqueda</label>
                        <input type="date" id="input_fecha_cupo" name="fecha_cupo" class="cuposdisponibles-form-input">
                        <div id="error_fecha_cupo" class="cuposdisponibles-form-error">Este campo es obligatorio</div>
                    </div>

                    <!-- Columna 3: Botón Buscar -->
                    <div>
                        <button type="submit" class="cuposdisponibles-btn-search">
                            <i class="fa-solid fa-magnifying-glass"></i> Consultar Cupos
                        </button>
                    </div>
                </div>

                <!-- Alerta Informativa -->
                <div id="info_alert" class="cuposdisponibles-alert-info">
                    <i class="fa-solid fa-circle-info cuposdisponibles-alert-icon"></i>La información de citas disponible en esta plataforma es obtenida directamente de los registros oficiales, garantizando su autenticidad y actualización.
                </div>
            </form>

            <!-- Contenedor de Resultados (Nuevo Diseño Grid) -->
            <div id="resultados_container" style="display: none;">
                <div id="resultados_grid" class="cuposdisponibles-results">
                    <!-- Se llenará con JS -->
                </div>

                <!-- Nota informativa inferior -->
                <div class="cuposdisponibles-footer-note">
                    <i class="fa-solid fa-circle-info"></i> Los cupos pueden variar. Te recomendamos realizar la reserva lo antes posible.
                </div>
            </div>

            <!-- Contenedor de Carga (Efecto Flotante) -->
            <div id="loading_container" style="display:none; margin-top: 15px; text-align: center; padding: 40px 20px;">
                <div class="cuposdisponibles-loading-icon">
                    <i class="fa-solid fa-circle-notch fa-spin"></i>
                </div>
                <div class="cuposdisponibles-loading-text">
                    Buscando cupos en el sistema...
                </div>
                <div class="cuposdisponibles-loading-subtext">
                    Por favor, espere un momento
                </div>
            </div>
        </div>

        <!-- Modal de Validación -->
        <div id="validationModal" style="display: none; position: fixed; inset: 0; z-index: 9999; overflow-y: auto;">
            <div class="cuposdisponibles-modal-overlay"></div>
            <div class="cuposdisponibles-modal-wrapper">
                <div class="cuposdisponibles-modal-content">
                    <div class="cuposdisponibles-modal-body">
                        <div class="cuposdisponibles-modal-flex">
                            <div class="cuposdisponibles-modal-icon-container">
                                <i class="fa-solid fa-triangle-exclamation cuposdisponibles-modal-icon"></i>
                            </div>
                            <div class="cuposdisponibles-modal-text-container">
                                <h3 class="cuposdisponibles-modal-title" id="modal-title">Validación</h3>
                                <p class="cuposdisponibles-modal-message" id="modal-message">
                                    El campo es obligatorio.
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="cuposdisponibles-modal-footer">
                        <button type="button" class="cuposdisponibles-btn-modal">
                            <i class="fa-solid fa-check"></i> Entendido
                        </button>
                    </div>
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
<script src="/Nueva_Pagina_HCaleta_2026/public/assets/js/cuposdisponibles.js?v=<?php echo time(); ?>"></script>

<?php require_once 'partials/footer.php'; ?>