<?php
require_once __DIR__ . '/../Models/ServiciosModel.php';
$serviciosModel = new ServiciosModel();
$bgServicios = $serviciosModel->getAllImages();

include 'partials/header.php';
?>

<!-- Hero Section -->
<section class="hero">
    <div class="container">
        <div class="hero-content">
            <div class="hero-badge"><i class="fa-solid fa-circle-check"></i> Comprometidos con tu bienestar</div>
            <h1>Reserva tu cita<br><span>médica</span> en línea</h1>
            <p>Conoce nuestros especialistas y reserva tu cita médica<br>de manera rápida y segura.</p>

            <div class="hero-buttons">
                <a href="/Nueva_Pagina_HCaleta_2026/agendarcita" id="btn-hero-agendar" class="btn btn-primary">Agendar una cita <i class="fa-regular fa-calendar-check"></i></a>
                <a href="#" id="btn-hero-servicios" class="btn btn-outline">Conocer servicios <i class="fa-solid fa-arrow-right"></i></a>
            </div>

            <div class="hero-stats">
                <div class="stat-item">
                    <i class="fa-solid fa-user stat-icon"></i>
                    <div class="stat-info">
                        <span class="stat-value">120+</span>
                        <span class="stat-label">Médicos<br>Especialistas</span>
                    </div>
                </div>
                <div class="stat-item">
                    <i class="fa-solid fa-user-group stat-icon"></i>
                    <div class="stat-info">
                        <span class="stat-value">25,000+</span>
                        <span class="stat-label">Pacientes<br>atendidos/año</span>
                    </div>
                </div>
                <div class="stat-item">
                    <i class="fa-solid fa-shield-halved stat-icon"></i>
                    <div class="stat-info">
                        <span class="stat-value">98%</span>
                        <span class="stat-label">Satisfacción<br>de pacientes</span>
                    </div>
                </div>
                <div class="stat-item">
                    <i class="fa-solid fa-clock stat-icon"></i>
                    <div class="stat-info">
                        <span class="stat-value">24/7</span>
                        <span class="stat-label">atención de<br>Emergencias</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <button id="btn-hero-prev" class="hero-nav-btn prev"><i class="fa-solid fa-chevron-left"></i></button>
    <button id="btn-hero-next" class="hero-nav-btn next"><i class="fa-solid fa-chevron-right"></i></button>

    <div class="hero-pagination">
        <div class="hero-dot active"></div>
        <div class="hero-dot"></div>
        <div class="hero-dot"></div>
    </div>
    <div>
</section>


<!-- Quick Access Section -->
<section class="quick-access-section" style="background: #f8f9fa; padding: 20px 0 10px 0;" data-aos="fade-up">
    <div class="container">
        <!-- Main Wrapper -->
        <div class="dp-main-wrapper" style="background: #ffffff; border-radius: 24px; padding: 35px;">

            <!-- Section Header -->
            <div class="specialties-header" style="margin-bottom: 15px; align-items: center;">
                <div style="display: flex; align-items: center; gap: 12px;">
                    <div>
                        <h2 class="cb-title" style="color: #1e3a8a; font-weight: 900; letter-spacing: -0.5px;">Accesos <span class="text-primary" style="color: #0d6efd;">rápidos</span></h2>
                        <p style="color: #64748b; font-size: 15px; margin: 0; font-weight: 400;">Encuentra la información y atención que necesitas de forma inmediata.</p>
                    </div>
                </div>
            </div>

            <!-- Fila 1: 3 Botones Principales -->
            <div class="quick-access-grid-3">
                <a href="#" id="link-qa-emergencia" class="quick-card card-lg color-danger">
                    <div class="qc-icon"><i class="fa-solid fa-truck-medical"></i></div>
                    <div class="qc-text">
                        <h3>EMERGENCIA</h3>
                        <p>atención 24/7</p>
                    </div>
                    <div class="qc-arrow"><i class="fa-solid fa-arrow-right"></i></div>
                </a>
                <a href="#" id="link-qa-consulta-externa" class="quick-card card-lg color-success">
                    <div class="qc-icon"><i class="fa-solid fa-user-group"></i></div>
                    <div class="qc-text">
                        <h3>CONSULTA EXTERNA</h3>
                        <p>atención especializada</p>
                    </div>
                    <div class="qc-arrow"><i class="fa-solid fa-arrow-right"></i></div>
                </a>
                <a href="#" id="link-qa-hospitalizacion" class="quick-card card-lg color-primary">
                    <div class="qc-icon"><i class="fa-solid fa-bed-pulse"></i></div>
                    <div class="qc-text">
                        <h3>HOSPITALIZACIÓN</h3>
                        <p>Cuidado y recuperación</p>
                    </div>
                    <div class="qc-arrow"><i class="fa-solid fa-arrow-right"></i></div>
                </a>
            </div>

            <!-- Fila 2: 6 Botones Secundarios -->
            <div class="quick-access-grid-6" style="margin-top: 20px;">
                <a href="/Nueva_Pagina_HCaleta_2026/hclinica" id="link-qa-small-${qaIndex++}" class="quick-card card-sm color-primary">
                    <div class="qc-icon"><i class="fa-regular fa-user"></i></div>
                    <div class="qc-text">
                        <h4>Conoce tu Historia Clínica</h4>
                        <p>Consulta en línea</p>
                    </div>
                    <div class="qc-arrow"><i class="fa-solid fa-chevron-right"></i></div>
                </a>
                <a href="/Nueva_Pagina_HCaleta_2026/resultadolab" id="link-qa-small-${qaIndex++}" class="quick-card card-sm color-primary">
                    <div class="qc-icon"><i class="fa-solid fa-flask"></i></div>
                    <div class="qc-text">
                        <h4>Resultados de<br>Laboratorio</h4>
                        <p>Consulta en línea</p>
                    </div>
                    <div class="qc-arrow"><i class="fa-solid fa-chevron-right"></i></div>
                </a>
                <a href="/Nueva_Pagina_HCaleta_2026/agendarcita" id="link-qa-small-${qaIndex++}" class="quick-card card-sm color-primary">
                    <div class="qc-icon"><i class="fa-regular fa-calendar-check"></i></div>
                    <div class="qc-text">
                        <h4>Agendar Cita</h4>
                        <p>Reserva tu atención</p>
                    </div>
                    <div class="qc-arrow"><i class="fa-solid fa-chevron-right"></i></div>
                </a>
                <a href="/Nueva_Pagina_HCaleta_2026/historialpaciente" id="link-qa-small-${qaIndex++}" class="quick-card card-sm color-primary">
                    <div class="qc-icon"><i class="fa-solid fa-display"></i></div>
                    <div class="qc-text">
                        <h4>Historial</h4>
                        <p>Atenciones del Paciente</p>
                    </div>
                    <div class="qc-arrow"><i class="fa-solid fa-chevron-right"></i></div>
                </a>
                <a href="/Nueva_Pagina_HCaleta_2026/farmacia" id="link-qa-small-${qaIndex++}" class="quick-card card-sm color-primary">
                    <div class="qc-icon"><i class="fa-solid fa-capsules"></i></div>
                    <div class="qc-text">
                        <h4>Farmacia</h4>
                        <p>Disponibilidad</p>
                    </div>
                    <div class="qc-arrow"><i class="fa-solid fa-chevron-right"></i></div>
                </a>
                <a href="/Nueva_Pagina_HCaleta_2026/procedimientos" class="quick-card card-sm color-success">
                    <div class="qc-icon"><i class="fa-solid fa-file-invoice-dollar"></i></div>
                    <div class="qc-text">
                        <h4>Tarifario de Procedimientos</h4>
                        <p>Consulta de costos</p>
                    </div>
                    <div class="qc-arrow"><i class="fa-solid fa-chevron-right"></i></div>
                </a>
            </div>

        </div> <!-- End Main Wrapper -->

    </div>
</section>

<!-- Search & Assistant Section -->
<section class="search-assistant-section" data-aos="fade-up">
    <div class="container">
        <div class="sa-grid">
            <!-- Left: Search Box -->
            <div class="sa-search-box">
                <div class="sa-top-row">
                    <div class="sa-header">
                        <h2 class="cb-title" style="color: #1e3a8a; font-weight: 900; letter-spacing: -0.5px;">¿Qué estás <span class="text-primary" style="color: #0d6efd;">buscando?</span></h2>
                        <p>Encuentra Médicos, especialidades,<br>servicios y más...</p>
                    </div>

                    <div class="sa-search-form">
                        <input type="text" placeholder="Buscar médico, especialidad, servicio...">
                        <button type="submit"><i class="fa-solid fa-magnifying-glass"></i></button>
                    </div>
                </div>

                <div class="sa-tags">
                    <span class="sa-tag-title" style="font-weight: 800; color: #1e3a8a; display: inline-flex; align-items: center; gap: 6px; font-size: 14px; margin-right: 4px;">
                        <i class="fa-solid fa-star" style="color: #0d6efd;"></i> Lo más buscado
                    </span>
                    <a href="#" class="sa-tag"><i class="fa-regular fa-heart"></i> Cardiología</a>
                    <a href="#" class="sa-tag"><i class="fa-solid fa-stethoscope"></i> Pediatría</a>
                    <a href="#" class="sa-tag"><i class="fa-solid fa-person-pregnant"></i> Ginecología</a>
                    <a href="#" class="sa-tag"><i class="fa-solid fa-bone"></i> Traumatología</a>
                    <a href="#" class="sa-tag"><i class="fa-solid fa-brain"></i> Neurología</a>
                    <a href="#" class="sa-tag" style="color: #0d6efd; background: #f1f5f9; padding: 6px 12px; border-radius: 20px; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 4px; font-size: 12.5px;">
                        Ver más <i class="fa-solid fa-chevron-right" style="font-size: 11px;"></i>
                    </a>
                </div>
            </div>

            <!-- Right: Assistant Box -->
            <div class="sa-assistant-box">
                <div class="sa-assistant-img">
                    <img src="/Nueva_Pagina_HCaleta_2026/public/assets/img/chatbots/asistente.png" alt="Asistente AI">
                </div>
                <div class="sa-assistant-content">
                    <h3 class="cb-title" style="color: #1e3a8a; font-weight: 900; letter-spacing: -0.5px;">CALETITA <span class="text-primary" style="color: #0d6efd;">IA</span></h3>
                    <h4>Asistente virtual IA</h4>
                    <p>¿En qué puedo ayudarte hoy?</p>
                    <a href="javascript:void(0);" class="btn-chat-ai" onclick="document.getElementById('chatToggleBtn').click(); return false;">Chatear ahora</a>
                </div>
            </div>
        </div>

        <!-- Banner Cronograma de Citas -->
        <div class="cronograma-banner" style="margin-top: 20px; box-shadow: 0 20px 40px -10px rgba(0,0,0,0.06); border: 1px solid #f1f5f9; position: relative;">
            <img src="/Nueva_Pagina_HCaleta_2026/public/assets/img/medico/calendario.png" alt="Calendario" style="position: absolute; right: 0px; top: 0px; height: 320px; object-fit: contain; opacity: 0.9; pointer-events: none; z-index: 0;" />

            <div class="cb-left" style="margin-left: -20px; margin-top: -15px; margin-bottom: -15px;">
                <img src="/Nueva_Pagina_HCaleta_2026/public/assets/img/medico/cuaderno.png" alt="Cuaderno" style="height: 260px; object-fit: contain; pointer-events: none; transform: translate(15px, 30px) scale(1.15);" />
            </div>

            <div class="cb-center" style="text-align: left; padding-left: 20px;">
                <h2 class="cb-title" style="color: #1e3a8a; font-weight: 900; letter-spacing: -0.5px;">Cronograma <span class="text-primary" style="color: #0d6efd; text-decoration: underline; text-decoration-color: #0d6efd; text-underline-offset: 6px; text-decoration-thickness: 3px;">de citas</span></h2>
                <p class="cb-desc" style="margin-bottom: 25px; color: #475569; font-weight: 500; font-size: 15px; line-height: 1.5;">Visualiza la programación mensual de todas las especialidades, verifica los días de atención y mantente informado sobre la disponibilidad de cada servicio médico.</p>

                <div class="cb-features" style="justify-content: flex-start; gap: 20px;">
                    <div class="cb-feature cb-feature-pro">
                        <div class="cb-f-icon" style="width: 44px; height: 44px; background: #eff6ff; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #0d6efd; transition: all 0.3s ease;">
                            <i class="fa-regular fa-calendar-check" style="font-size: 18px;"></i>
                        </div>
                        <div class="cb-feature-text" style="color: #1e293b; font-weight: 500;">Horarios<br>disponibles</div>
                    </div>
                    <div class="cb-divider" style="opacity: 0.5;"></div>
                    <div class="cb-feature cb-feature-pro">
                        <div class="cb-f-icon" style="width: 44px; height: 44px; background: #eff6ff; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #0d6efd; transition: all 0.3s ease;">
                            <i class="fa-solid fa-user-doctor" style="font-size: 18px;"></i>
                        </div>
                        <div class="cb-feature-text" style="color: #1e293b; font-weight: 500;">Especialistas<br>calificados</div>
                    </div>
                    <div class="cb-divider" style="opacity: 0.5;"></div>
                    <div class="cb-feature cb-feature-pro">
                        <div class="cb-f-icon" style="width: 44px; height: 44px; background: #eff6ff; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #0d6efd; transition: all 0.3s ease;">
                            <i class="fa-solid fa-shield-halved" style="font-size: 18px;"></i>
                        </div>
                        <div class="cb-feature-text" style="color: #1e293b; font-weight: 500;">Atención<br>segura</div>
                    </div>
                </div>
            </div>

            <div class="cb-right" style="flex-shrink: 0; z-index: 5; margin-top: 140px; position: relative;">

                <!-- Compact White Card -->
                <div style="background: white; border-radius: 10px; padding: 12px 16px; display: flex; align-items: center; gap: 12px; box-shadow: 0 8px 25px rgba(0,0,0,0.06); border: 1px solid #f1f5f9; position: relative; z-index: 1;">

                    <!-- Calendar Icon with Dots -->
                    <div style="position: relative; display: flex; align-items: center; justify-content: center;">
                        <div style="position: absolute; left: -6px; top: 50%; transform: translateY(-50%); display: grid; grid-template-columns: repeat(3, 1fr); gap: 3px; opacity: 0.15; z-index: 1;">
                            <div style="width: 3px; height: 3px; background: #0d6efd; border-radius: 50%;"></div>
                            <div style="width: 3px; height: 3px; background: #0d6efd; border-radius: 50%;"></div>
                            <div style="width: 3px; height: 3px; background: #0d6efd; border-radius: 50%;"></div>
                            <div style="width: 3px; height: 3px; background: #0d6efd; border-radius: 50%;"></div>
                            <div style="width: 3px; height: 3px; background: #0d6efd; border-radius: 50%;"></div>
                            <div style="width: 3px; height: 3px; background: #0d6efd; border-radius: 50%;"></div>
                            <div style="width: 3px; height: 3px; background: #0d6efd; border-radius: 50%;"></div>
                            <div style="width: 3px; height: 3px; background: #0d6efd; border-radius: 50%;"></div>
                            <div style="width: 3px; height: 3px; background: #0d6efd; border-radius: 50%;"></div>
                            <div style="width: 3px; height: 3px; background: #0d6efd; border-radius: 50%;"></div>
                            <div style="width: 3px; height: 3px; background: #0d6efd; border-radius: 50%;"></div>
                            <div style="width: 3px; height: 3px; background: #0d6efd; border-radius: 50%;"></div>
                        </div>
                        <div style="color: #0d6efd; font-size: 35px; position: relative; z-index: 2; margin-left: 8px;">
                            <i class="fa-solid fa-calendar-check"></i>
                        </div>
                    </div>

                    <!-- Divider -->
                    <div style="width: 1px; height: 35px; background: #e2e8f0;"></div>

                    <!-- Text and Button Layout -->
                    <div style="display: flex; align-items: center; gap: 12px;">
                        <div style="text-align: left; max-width: 160px;">
                            <div style="font-weight: 800; color: #1e293b; font-size: 13px; margin-bottom: 2px;">¡Organiza tu visita!</div>
                            <div style="font-size: 11px; color: #64748b; font-weight: 500; line-height: 1.2;">Revisa el horario de nuestros doctores.</div>
                        </div>
                        <a href="javascript:void(0);" onclick="document.getElementById('btn-cronograma').click(); return false;" class="btn-primary cta-btn" style="padding: 8px 14px; font-size: 13px; font-weight: 600; border-radius: 8px; display: flex; align-items: center; gap: 6px; white-space: nowrap;">Ver cronograma <i class="fa-solid fa-arrow-right" style="font-size: 12px;"></i></a>
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>

<!-- Specialties Section -->
<section class="specialties-section" style="padding: 10px 0 10px 0; background: var(--bg-light);" data-aos="fade-up">
    <div class="container">
        <div class="specialties-card-wrapper">
            <div class="specialties-header">
                <div>
                    <h2 class="cb-title" style="color: #1e3a8a; font-weight: 900; letter-spacing: -0.5px;">Programación <span class="text-primary" style="color: #0d6efd;">médica</span></h2>
                    <p style="color: #64748b; font-size: 15px; margin: 0; font-weight: 400;">
                        <?php
                        $meses = array("Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio", "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre");
                        echo "Correspondiente al mes de " . $meses[date('n') - 1] . " " . date('Y');
                        ?>
                    </p>
                </div>
                <div class="specialties-header-actions">
                    <div class="slider-arrows">
                        <button class="slider-nav-btn prev-btn"><i class="fa-solid fa-chevron-left"></i></button>
                        <button class="slider-nav-btn next-btn"><i class="fa-solid fa-chevron-right"></i></button>
                    </div>
                    <a href="#" class="view-all-link">Ver todos los Médicos &nbsp;<i class="fa-solid fa-arrow-right"></i></a>
                </div>
            </div>

            <div class="specialties-slider-container">
                <?php if (!empty($medicosProgramados)): ?>
                    <div class="specialties-slider card-carousel">
                        <?php foreach ($medicosProgramados as $index => $medico):
                            // Normalizar el nombre del servicio para buscar su foto
                            // Elimina números, HC, CE., "proc", "proced", "procedimiento", "cm" y cualquier texto entre paréntesis
                            $nombreBase = trim(preg_replace('/\(.*?\)|[0-9]+|\bHC\b|\bCE\.?\b|\bproc\.?\b|\bproced\.?\b|\bprocedimientos?\b|\bprocedmiento\b|\bcm\b/i', '', $medico['servicio']));
                            $unwanted_array = array(
                                'Á' => 'a',
                                'É' => 'e',
                                'Í' => 'i',
                                'Ó' => 'o',
                                'Ú' => 'u',
                                'Ñ' => 'n',
                                'á' => 'a',
                                'é' => 'e',
                                'í' => 'i',
                                'ó' => 'o',
                                'ú' => 'u',
                                'ñ' => 'n'
                            );
                            $nombreBase = strtr($nombreBase, $unwanted_array);
                            $nombreBase = strtolower($nombreBase);
                            $nombreImagen = trim(preg_replace('/[^a-z0-9]+/i', '_', $nombreBase), '_');

                            // Unificar imágenes para especialidades con distintas variantes
                            if (strpos($nombreImagen, 'neumolog') !== false) {
                                $nombreImagen = 'neumologa';
                            } elseif (strpos($nombreImagen, 'oftalmolog') !== false) {
                                $nombreImagen = 'oftalmologia';
                            } elseif (strpos($nombreImagen, 'rayos_x') !== false || strpos($nombreImagen, 'ratos_x') !== false || strpos($nombreImagen, 'diagnostico_por_imagen') !== false || strpos($nombreImagen, 'radiografia') !== false) {
                                $nombreImagen = 'rayos_x';
                            } elseif (strpos($nombreImagen, 'gastro') !== false && strpos($nombreImagen, 'gastroenterologia') === false) {
                                $nombreImagen = 'gastroenterologia';
                            } elseif (strpos($nombreImagen, 'otorrino') !== false && strpos($nombreImagen, 'otorrinolaringologia') === false) {
                                $nombreImagen = 'otorrinolaringologia';
                            } elseif (strpos($nombreImagen, 'odontolog') !== false || strpos($nombreImagen, 'odontoestomatologia') !== false) {
                                $nombreImagen = 'odontologia';
                            } elseif (strpos($nombreImagen, 'pct') !== false || strpos($nombreImagen, 'tuberculosis') !== false) {
                                $nombreImagen = 'tuberculosis';
                            } elseif (strpos($nombreImagen, 'psiquiatri') !== false) {
                                $nombreImagen = 'psiquiatria';
                            } elseif (strpos($nombreImagen, 'lactancia') !== false || strpos($nombreImagen, 'consejeria_lm') !== false) {
                                $nombreImagen = 'consejeria_lactancia';
                            } elseif (strpos($nombreImagen, 'cabeza') !== false && strpos($nombreImagen, 'cuello') !== false) {
                                $nombreImagen = 'cirugia_de_cabeza_y_cuello';
                            } elseif (strpos($nombreImagen, 'eva_') !== false || strpos($nombreImagen, 'evaluacion_') !== false) {
                                $nombreImagen = 'eva';
                            } elseif ($nombreImagen === 'de_cirugia') {
                                $nombreImagen = 'cirugia';
                            } elseif (strpos($nombreImagen, 'sop_') !== false || strpos($nombreImagen, '_sop') !== false || $nombreImagen === 'sop' || strpos($nombreImagen, 'operaciones') !== false || strpos($nombreImagen, 'centro_quirurgico') !== false || strpos($nombreImagen, 'operativo_estandar') !== false) {
                                $nombreImagen = 'sop';
                            } elseif (strpos($nombreImagen, 'cancer') !== false) {
                                $nombreImagen = 'cancer';
                            } elseif (strpos($nombreImagen, 'ekg') !== false) {
                                $nombreImagen = 'electrocardiograma';
                            } elseif (strpos($nombreImagen, 'cirugia_ambulatoria') !== false) {
                                $nombreImagen = 'cirugia_ambulatoria';
                            } elseif (strpos($nombreImagen, 'endocrinologia') !== false) {
                                $nombreImagen = 'endocrinologia';
                            }

                            // Limpiar prefijos adicionales como HOSP, TELECONSEJERIA, SERV, UNIDAD DE, SALA DE
                            $prefijos = ['hosp_', 'teleconsejeria_', 'serv_', 'unidad_de_', 'telemedicina_', 'program_', 'sala_de_', 'tele_', 'tele'];
                            foreach ($prefijos as $prefijo) {
                                if (strpos($nombreImagen, $prefijo) === 0) {
                                    $nombreImagen = substr($nombreImagen, strlen($prefijo));
                                }
                            }

                            // Corrección de errores ortográficos específicos
                            $nombreImagen = str_replace(['anatomla', 'patologla', 'cllnica', 'cuelo'], ['anatomia', 'patologia', 'clinica', 'cuello'], $nombreImagen);


                            $rutaFisicaDir = $_SERVER['DOCUMENT_ROOT'] . '/Nueva_Pagina_HCaleta_2026/public/assets/img/Programacion_Medica/';

                            if (file_exists($rutaFisicaDir . $nombreImagen . '.png')) {
                                $imgSrc = '/Nueva_Pagina_HCaleta_2026/public/assets/img/Programacion_Medica/' . $nombreImagen . '.png';
                            } elseif (file_exists($rutaFisicaDir . $nombreImagen . '.jpg')) {
                                $imgSrc = '/Nueva_Pagina_HCaleta_2026/public/assets/img/Programacion_Medica/' . $nombreImagen . '.jpg';
                            } else {
                                // Imágenes genéricas de respaldo si aún no has subido la foto de esa especialidad
                                $images = [
                                    "https://images.unsplash.com/photo-1612349317150-e413f6a5b16d?auto=format&fit=crop&w=400&q=80",
                                    "https://images.unsplash.com/photo-1584515933487-779824d29309?auto=format&fit=crop&w=400&q=80",
                                    "https://images.unsplash.com/photo-1590611936760-eeb9bc598548?auto=format&fit=crop&w=400&q=80",
                                    "https://images.unsplash.com/photo-1622253692010-333f2da6031d?auto=format&fit=crop&w=400&q=80",
                                    "https://images.unsplash.com/photo-1559839734-2b71ea197ec2?auto=format&fit=crop&w=400&q=80"
                                ];
                                $imgSrc = $images[$index % count($images)];
                            }

                            // Obtener un solo nombre y los apellidos
                            $apPaterno = trim($medico['ApellidoPaterno']);
                            $apMaterno = trim($medico['ApellidoMaterno']);
                            $nombresArr = explode(' ', trim($medico['Nombres']));
                            $primerNombre = $nombresArr[0] ?? '';

                            $nombreCompleto = $primerNombre . ' ' . $apPaterno . ' ' . $apMaterno;
                            $nombre = mb_convert_case(mb_strtolower($nombreCompleto, 'UTF-8'), MB_CASE_TITLE, 'UTF-8');

                            // Limpiar el nombre del servicio quitando números, HC y CE.
                            $servicioLimpio = trim(preg_replace('/[0-9]+|\bHC\b|CE\./i', '', $medico['servicio']));
                            // Abreviar palabras largas
                            $servicioLimpio = str_ireplace('Procedimiento', 'Proced.', $servicioLimpio);
                            $servicio = mb_convert_case(mb_strtolower($servicioLimpio, 'UTF-8'), MB_CASE_TITLE, 'UTF-8');
                        ?>
                            <div class="spec-card">
                                <div class="spec-img">
                                    <img src="<?= $imgSrc ?>" alt="<?= htmlspecialchars($nombre) ?>">
                                </div>
                                <div class="spec-content" style="display: flex; flex-direction: column; flex-grow: 1; justify-content: flex-start;">
                                    <h3 style="font-size: 16px; line-height: 1.3; margin-bottom: 8px; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; text-overflow: ellipsis;"><?= htmlspecialchars($servicio) ?></h3>
                                    <div style="font-weight: 600; color: #1e293b; margin-bottom: 4px; font-size: 15px;"><i class="fa-solid fa-user-doctor" style="color:#0284c7;"></i> <?= htmlspecialchars($nombre) ?></div>
                                    <div style="font-size: 13px; color: #64748b; margin-bottom: 4px;"><i class="fa-regular fa-clock"></i> Turno: <?= htmlspecialchars($medico['turno']) ?></div>
                                    <?php
                                    $turnos = (int)$medico['turnos_mes'];
                                    $colorTurnos = $turnos > 0 ? '#64748b' : '#ef4444';
                                    $iconTurnos = $turnos > 0 ? 'fa-calendar-check' : 'fa-calendar-xmark';
                                    $fontWeight = $turnos > 0 ? 'normal' : '600';
                                    ?>
                                    <div style="font-size: 13px; color: <?= $colorTurnos ?>; margin-bottom: 12px; font-weight: <?= $fontWeight ?>;"><i class="fa-regular <?= $iconTurnos ?>"></i> Días programados: <?= htmlspecialchars($medico['turnos_mes']) ?></div>

                                    <div class="spec-footer">
                                        <div class="spec-time">
                                            <span>Tiempo prom.:</span>
                                            <strong><?= htmlspecialchars($medico['Tiempo']) ?> min</strong>
                                        </div>
                                        <?php if ($turnos > 0): ?>
                                            <a href="/Nueva_Pagina_HCaleta_2026/agendarcita" class="btn btn-outline-primary btn-sm">Reservar cita <i class="fa-solid fa-arrow-right" style="margin-left: 4px;"></i></a>
                                        <?php else: ?>
                                            <a class="btn btn-outline-primary btn-sm" style="background-color: #fee2e2 !important; color: #dc2626 !important; border-color: #fca5a5 !important; cursor: not-allowed; text-decoration: none;"><i class="fa-solid fa-ban" style="margin-right: 4px;"></i> Sin cupos</a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div style="padding: 100px 20px; text-align: center; width: 100%; display: flex; flex-direction: column; align-items: center; justify-content: center; margin: 0 auto;">
                        <div style="width: 70px; height: 70px; border-radius: 50%; background: #f0f9ff; display: flex; align-items: center; justify-content: center; margin-bottom: 16px; box-shadow: 0 4px 14px rgba(2, 132, 199, 0.15);">
                            <i class="fa-solid fa-notes-medical" style="font-size: 30px; color: #0ea5e9;"></i>
                        </div>
                        <h3 style="font-size: 18px; color: #1e293b; margin-bottom: 8px; font-weight: 600; text-align: center;">Sin programación disponible</h3>
                        <p style="color: #64748b; margin: 0 auto; font-size: 15px; text-align: center; line-height: 1.5;">Por el momento no hay Médicos programados en el sistema.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<section class="dashboard-summary-section" data-aos="fade-up">
    <div class="container">
        <div class="ds-card-wrapper">
            <div class="ds-content">
                <div class="ds-header">
                    <div>
                        <h2 class="cb-title" style="color: #1e3a8a; font-weight: 900; letter-spacing: -0.5px;">Resumen de <span class="text-primary" style="color: #0d6efd;">atención</span></h2>
                        <p style="color: #64748b; font-size: 15px; margin: 0; font-weight: 400;">
                            <?php
                            $meses = array("Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio", "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre");
                            echo "Información actualizada mes de " . $meses[date('n') - 1] . " " . date('Y');
                            ?>
                        </p>
                    </div>
                    <div class="view-all-link">
                        <?php
                        date_default_timezone_set('America/Lima');
                        $horaActualizacion = date('h:i A');
                        ?>
                        Actualizado: <?= $horaActualizacion ?>
                        <i class="fa-regular fa-clock"></i>
                    </div>
                </div>

                <div class="ds-grid">
                    <!-- Card 1 -->
                    <div class="ds-stat-card ds-card-blue">
                        <div class="ds-stat-top">
                            <div class="ds-stat-icon"><i class="fa-solid fa-user-doctor"></i></div>
                            <div class="ds-stat-value"><?= number_format($dashboardStats['MedicosProgramados'] ?? 0, 0, '.', ',') ?></div>
                        </div>
                        <div class="ds-stat-title">Médicos programados del mes</div>
                        <div class="ds-stat-footer">
                            <div class="ds-stat-trend" <?= ($dashboardStats['DiffMedicos'] ?? 0) < 0 ? 'style="color: var(--accent-red);"' : '' ?>>
                                <i class="fa-solid <?= ($dashboardStats['DiffMedicos'] ?? 0) >= 0 ? 'fa-arrow-trend-up' : 'fa-arrow-trend-down' ?>"></i>
                                <?= ($dashboardStats['DiffMedicos'] ?? 0) >= 0 ? '+' : '' ?><?= $dashboardStats['DiffMedicos'] ?? 0 ?>% vs. mes pasado
                            </div>
                            <i class="fa-solid fa-chart-simple" style="opacity: 0.5;"></i>
                        </div>
                    </div>

                    <!-- Card 2 -->
                    <div class="ds-stat-card ds-card-green">
                        <div class="ds-stat-top">
                            <div class="ds-stat-icon"><i class="fa-solid fa-suitcase-medical"></i></div>
                            <div class="ds-stat-value"><?= number_format($dashboardStats['EspecialidadesActivas'] ?? 0, 0, '.', ',') ?></div>
                        </div>
                        <div class="ds-stat-title">Especialidades activas</div>
                        <div class="ds-stat-footer">
                            <div class="ds-stat-trend" <?= ($dashboardStats['DiffEspecialidades'] ?? 0) < 0 ? 'style="color: var(--accent-red);"' : '' ?>>
                                <i class="fa-solid <?= ($dashboardStats['DiffEspecialidades'] ?? 0) >= 0 ? 'fa-arrow-trend-up' : 'fa-arrow-trend-down' ?>"></i>
                                <?= ($dashboardStats['DiffEspecialidades'] ?? 0) >= 0 ? '+' : '' ?><?= $dashboardStats['DiffEspecialidades'] ?? 0 ?>% vs. mes pasado
                            </div>
                            <i class="fa-solid fa-chart-simple" style="opacity: 0.5;"></i>
                        </div>
                    </div>

                    <!-- Card 3 -->
                    <div class="ds-stat-card ds-card-purple">
                        <div class="ds-stat-top">
                            <div class="ds-stat-icon"><i class="fa-regular fa-calendar-check"></i></div>
                            <div class="ds-stat-value"><?= number_format($dashboardStats['CitasProgramadas'] ?? 0, 0, '.', ',') ?></div>
                        </div>
                        <div class="ds-stat-title">Citas programadas del mes</div>
                        <div class="ds-stat-footer">
                            <div class="ds-stat-trend" <?= ($dashboardStats['DiffCitas'] ?? 0) < 0 ? 'style="color: var(--accent-red);"' : '' ?>>
                                <i class="fa-solid <?= ($dashboardStats['DiffCitas'] ?? 0) >= 0 ? 'fa-arrow-trend-up' : 'fa-arrow-trend-down' ?>"></i>
                                <?= ($dashboardStats['DiffCitas'] ?? 0) >= 0 ? '+' : '' ?><?= $dashboardStats['DiffCitas'] ?? 0 ?>% vs. mes pasado
                            </div>
                            <i class="fa-solid fa-chart-simple" style="opacity: 0.5;"></i>
                        </div>
                    </div>

                    <!-- Card 4 -->
                    <div class="ds-stat-card ds-card-orange">
                        <div class="ds-stat-top">
                            <div class="ds-stat-icon"><i class="fa-solid fa-ticket"></i></div>
                            <div class="ds-stat-value"><?= number_format($dashboardStats['CuposDisponibles'] ?? 0, 0, '.', ',') ?></div>
                        </div>
                        <div class="ds-stat-title">Cupos disponibles del mes</div>
                        <div class="ds-stat-footer">
                            <div class="ds-stat-trend" <?= ($dashboardStats['DiffCupos'] ?? 0) < 0 ? 'style="color: var(--accent-red);"' : '' ?>>
                                <i class="fa-solid <?= ($dashboardStats['DiffCupos'] ?? 0) >= 0 ? 'fa-arrow-trend-up' : 'fa-arrow-trend-down' ?>"></i>
                                <?= ($dashboardStats['DiffCupos'] ?? 0) >= 0 ? '+' : '' ?><?= $dashboardStats['DiffCupos'] ?? 0 ?>% vs. mes pasado
                            </div>
                            <i class="fa-solid fa-chart-simple" style="opacity: 0.5;"></i>
                        </div>
                    </div>
                </div>

                <div class="ds-banner">
                    <div class="ds-banner-item">
                        <div class="ds-banner-icon ds-banner-blue"><i class="fa-solid fa-shield-halved"></i></div>
                        <div class="ds-banner-text">
                            <h4>Información confiable</h4>
                            <p>Datos en tiempo real desde sistema.</p>
                        </div>
                    </div>
                    <div class="ds-banner-item">
                        <div class="ds-banner-icon ds-banner-green"><i class="fa-regular fa-clock"></i></div>
                        <div class="ds-banner-text">
                            <h4>atención oportuna</h4>
                            <p>Consulta los servicios y cupos disponibles al instante.</p>
                        </div>
                    </div>
                    <div class="ds-banner-item">
                        <div class="ds-banner-icon ds-banner-purple"><i class="fa-solid fa-heart-pulse"></i></div>
                        <div class="ds-banner-text">
                            <h4>Mejoramos por ti</h4>
                            <p>Trabajamos para brindarte una atención de calidad.</p>
                        </div>
                    </div>
                    <div class="ds-banner-item">
                        <div class="ds-banner-icon ds-banner-orange"><i class="fa-regular fa-star"></i></div>
                        <div class="ds-banner-text">
                            <h4>Tu salud, nuestra prioridad</h4>
                            <p>Comprometidos con tu bienestar y el de tu familia.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Stats Banner Section -->
<section class="stats-banner-section" style="padding: 10px 0; background: var(--bg-light); position: relative; z-index: 10;" data-aos="fade-up">
    <div class="container">
        <!-- Dots decoration background -->
        <div style="position: absolute; top: 10%; left: 2%; opacity: 0.05; background-image: radial-gradient(#0d6efd 2px, transparent 2px); background-size: 15px 15px; width: 120px; height: 120px; z-index: 0;"></div>

        <div class="cronograma-banner" style="box-shadow: 0 20px 40px -10px rgba(0,0,0,0.06); border: 1px solid #f1f5f9; position: relative;">
            <!-- Imagen del Médico de Fondo en la Derecha -->
            <img src="/Nueva_Pagina_HCaleta_2026/public/assets/img/medico/medico.png" alt="Médico" class="cb-bg-shape cb-shape-2" style="background: transparent; top: -20px; right: -30px; object-fit: cover; object-position: center 5%; opacity: 0.85; pointer-events: none;" />

            <div class="cb-left" style="margin-left: -20px; margin-top: -15px; margin-bottom: -15px;">
                <img src="/Nueva_Pagina_HCaleta_2026/public/assets/img/medico/agendacita.png" alt="Agenda Cita" style="height: 260px; object-fit: contain; pointer-events: none;" />
            </div>

            <div class="cb-center" style="text-align: left;">
                <h2 class="cb-title" style="color: #1e3a8a; font-weight: 900; letter-spacing: -0.5px;">Agenda tu <span class="text-primary" style="color: #0d6efd; text-decoration: underline; text-decoration-color: #0d6efd; text-underline-offset: 6px; text-decoration-thickness: 3px;">cita ahora</span></h2>

                <p class="cb-desc" style="margin-bottom: 25px; color: #475569; font-weight: 500; font-size: 15px; line-height: 1.5;">Consulta la disponibilidad de nuestros especialistas, revisa los horarios de atención disponibles y elige la fecha y hora que mejor se adapten a tus necesidades.</p>

                <div class="cb-features" style="justify-content: flex-start; gap: 20px;">
                    <div class="cb-feature cb-feature-pro">
                        <div class="cb-f-icon" style="width: 44px; height: 44px; background: #eff6ff; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #0d6efd; transition: all 0.3s ease;">
                            <i class="fa-regular fa-calendar-check" style="font-size: 19px;"></i>
                        </div>
                        <div class="cb-feature-text" style="color: #1e293b; font-weight: 500;">Reserva<br>ahora</div>
                    </div>
                    <div class="cb-divider" style="opacity: 0.5;"></div>
                    <div class="cb-feature cb-feature-pro">
                        <div class="cb-f-icon" style="width: 44px; height: 44px; background: #eff6ff; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #0d6efd; transition: all 0.3s ease;">
                            <i class="fa-solid fa-user-doctor" style="font-size: 18px;"></i>
                        </div>
                        <div class="cb-feature-text" style="color: #1e293b; font-weight: 500;">Doctores<br>expertos</div>
                    </div>
                    <div class="cb-divider" style="opacity: 0.5;"></div>
                    <div class="cb-feature cb-feature-pro">
                        <div class="cb-f-icon" style="width: 44px; height: 44px; background: #eff6ff; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #0d6efd; transition: all 0.3s ease;">
                            <i class="fa-solid fa-shield-halved" style="font-size: 18px;"></i>
                        </div>
                        <div class="cb-feature-text" style="color: #1e293b; font-weight: 500;">Cuidado<br>integral</div>
                    </div>
                </div>
            </div>

            <div class="cb-right" style="flex-shrink: 0; z-index: 5; margin-top: 140px; position: relative;">

                <!-- Compact White Card -->
                <div style="background: white; border-radius: 10px; padding: 12px 16px; display: flex; align-items: center; gap: 12px; box-shadow: 0 8px 25px rgba(0,0,0,0.06); border: 1px solid #f1f5f9; position: relative; z-index: 1;">

                    <!-- Timer Icon with Dots -->
                    <div style="position: relative; display: flex; align-items: center; justify-content: center;">
                        <div style="position: absolute; left: -6px; top: 50%; transform: translateY(-50%); display: grid; grid-template-columns: repeat(3, 1fr); gap: 3px; opacity: 0.15; z-index: 1;">
                            <div style="width: 3px; height: 3px; background: #0d6efd; border-radius: 50%;"></div>
                            <div style="width: 3px; height: 3px; background: #0d6efd; border-radius: 50%;"></div>
                            <div style="width: 3px; height: 3px; background: #0d6efd; border-radius: 50%;"></div>
                            <div style="width: 3px; height: 3px; background: #0d6efd; border-radius: 50%;"></div>
                            <div style="width: 3px; height: 3px; background: #0d6efd; border-radius: 50%;"></div>
                            <div style="width: 3px; height: 3px; background: #0d6efd; border-radius: 50%;"></div>
                            <div style="width: 3px; height: 3px; background: #0d6efd; border-radius: 50%;"></div>
                            <div style="width: 3px; height: 3px; background: #0d6efd; border-radius: 50%;"></div>
                            <div style="width: 3px; height: 3px; background: #0d6efd; border-radius: 50%;"></div>
                            <div style="width: 3px; height: 3px; background: #0d6efd; border-radius: 50%;"></div>
                            <div style="width: 3px; height: 3px; background: #0d6efd; border-radius: 50%;"></div>
                            <div style="width: 3px; height: 3px; background: #0d6efd; border-radius: 50%;"></div>
                        </div>
                        <div style="color: #0d6efd; font-size: 35px; position: relative; z-index: 2; margin-left: 8px;">
                            <i class="fa-solid fa-stopwatch"></i>
                        </div>
                    </div>

                    <!-- Divider -->
                    <div style="width: 1px; height: 35px; background: #e2e8f0;"></div>

                    <!-- Text and Button Layout -->
                    <div style="display: flex; align-items: center; gap: 12px;">
                        <div style="text-align: left; max-width: 160px;">
                            <div style="font-weight: 800; color: #1e293b; font-size: 13px; margin-bottom: 2px;">¡Tu salud no puede esperar!</div>
                            <div style="font-size: 11px; color: #64748b; font-weight: 500; line-height: 1.2;">Agenda tu cita de manera rápida y fácil.</div>
                        </div>
                        <a href="agendarcita" class="btn-primary cta-btn" style="padding: 8px 14px; font-size: 13px; font-weight: 600; border-radius: 8px; display: flex; align-items: center; gap: 6px; white-space: nowrap;">Agendar ahora <i class="fa-solid fa-arrow-right" style="font-size: 12px;"></i></a>
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>

<!-- Servicios Digitales Section -->
<section class="digital-portal-section" style="background: #f8fafc; padding: 10px 0 25px 0;" data-aos="fade-up">
    <div class="container dp-container">
        <div class="dp-main-wrapper" style="background: #ffffff; border-radius: 24px; padding: 35px;">
            <!-- Wrapper Header -->
            <div class="specialties-header" style="margin-bottom: 15px; align-items: center;">
                <div style="display: flex; align-items: center; gap: 12px;">
                    <div>
                        <h2 class="cb-title" style="color: #1e3a8a; font-weight: 900; letter-spacing: -0.5px;">Servicios en <span class="text-primary" style="color: #0d6efd;">línea</span></h2>
                        <p style="color: #64748b; font-size: 15px; margin: 0; font-weight: 400;">Realiza tus trámites y consultas de forma rápida y segura.</p>
                    </div>
                </div>
                <div class="specialties-header-actions">
                    <a href="#" class="view-all-link">Ver todos los servicios &nbsp;<i class="fa-solid fa-arrow-right"></i></a>
                </div>
            </div>

            <!-- Grid Cards -->
            <div class="dp-grid" style="margin-bottom: 30px !important;">

                <!-- Card 1 -->
                <div class="dp-card dp-c-blue" style="position: relative; overflow: hidden;">
                    <div class="dp-text-col" style="z-index: 2;">
                        <h3>Consulta tu cita<br>en línea</h3>
                        <p>Revisa tus citas programadas actualmente.</p>
                        <a href="/Nueva_Pagina_HCaleta_2026/consultacita" id="${dpIds[idIndex++] || 'btn-dp-' + idIndex}" class="dp-btn">Ingresar &nbsp; <i class="fa-solid fa-arrow-right-long"></i></a>
                    </div>

                    <div style="position: absolute; right: 0; top: 0; bottom: 0; width: 45%; z-index: 1;">
                        <img src="/Nueva_Pagina_HCaleta_2026/public/assets/img/Servicios/<?= htmlspecialchars($bgServicios['calendario'] ?? 'fondo_calendario.jpg') ?>" alt="" style="width: 100%; height: 100%; object-fit: cover; object-position: 80% center;">
                        <div style="position: absolute; top: 0; left: -1px; bottom: 0; width: 60%; background: linear-gradient(to right, #ffffff 0%, rgba(255,255,255,0.8) 40%, transparent 100%);"></div>
                    </div>
                </div>

                <!-- Card 2 -->
                <div class="dp-card dp-c-green" style="position: relative; overflow: hidden;">
                    <div class="dp-text-col" style="z-index: 2;">
                        <h3>Cupos disponibles<br>en línea</h3>
                        <p>Verifica los cupos disponibles en tiempo real.</p>
                        <a href="/Nueva_Pagina_HCaleta_2026/cuposdisponibles" id="${dpIds[idIndex++] || 'btn-dp-' + idIndex}" class="dp-btn">Ingresar &nbsp; <i class="fa-solid fa-arrow-right-long"></i></a>
                    </div>

                    <div style="position: absolute; right: 0; top: 0; bottom: 0; width: 45%; z-index: 1;">
                        <img src="/Nueva_Pagina_HCaleta_2026/public/assets/img/Servicios/<?= htmlspecialchars($bgServicios['cupos'] ?? 'fondo_cupos.jpg') ?>" alt="" style="width: 100%; height: 100%; object-fit: cover; object-position: 80% center;">
                        <div style="position: absolute; top: 0; left: -1px; bottom: 0; width: 60%; background: linear-gradient(to right, #ffffff 0%, rgba(255,255,255,0.8) 40%, transparent 100%);"></div>
                    </div>
                </div>

                <!-- Card 3 -->
                <div class="dp-card dp-c-orange" style="position: relative; overflow: hidden;">
                    <div class="dp-text-col" style="z-index: 2;">
                        <h3>Libro de<br>reclamaciones</h3>
                        <p>Registra tu reclamo virtual de forma rápida y segura.</p>
                        <a href="/Nueva_Pagina_HCaleta_2026/public/reclamaciones" id="${dpIds[idIndex++] || 'btn-dp-' + idIndex}" class="dp-btn" style="background:#ea580c;">Ingresar &nbsp; <i class="fa-solid fa-arrow-right-long"></i></a>
                    </div>

                    <div style="position: absolute; right: 0; top: 0; bottom: 0; width: 45%; z-index: 1;">
                        <img src="/Nueva_Pagina_HCaleta_2026/public/assets/img/Servicios/<?= htmlspecialchars($bgServicios['libro'] ?? 'fondo_libro.jpg') ?>" alt="" style="width: 100%; height: 100%; object-fit: cover; object-position: 80% center;">
                        <div style="position: absolute; top: 0; left: -1px; bottom: 0; width: 60%; background: linear-gradient(to right, #ffffff 0%, rgba(255,255,255,0.8) 40%, transparent 100%);"></div>
                    </div>
                </div>

                <!-- Card 4 -->
                <div class="dp-card dp-c-purple" style="position: relative; overflow: hidden;">
                    <div class="dp-text-col" style="z-index: 2;">
                        <h3>Proceso de<br>convocatorias</h3>
                        <p>Consulta de procesos vigentes y resultados.</p>
                        <a href="/Nueva_Pagina_HCaleta_2026/convocatorias" id="${dpIds[idIndex++] || 'btn-dp-' + idIndex}" class="dp-btn">Ingresar &nbsp; <i class="fa-solid fa-arrow-right-long"></i></a>
                    </div>

                    <div style="position: absolute; right: 0; top: 0; bottom: 0; width: 45%; z-index: 1;">
                        <img src="/Nueva_Pagina_HCaleta_2026/public/assets/img/Servicios/<?= htmlspecialchars($bgServicios['convocatorias'] ?? 'fondo_convocatorias.jpg') ?>" alt="" style="width: 100%; height: 100%; object-fit: cover; object-position: 80% center;">
                        <div style="position: absolute; top: 0; left: -1px; bottom: 0; width: 60%; background: linear-gradient(to right, #ffffff 0%, rgba(255,255,255,0.8) 40%, transparent 100%);"></div>
                    </div>
                </div>

                <!-- Card 5 -->
                <div class="dp-card dp-c-teal" style="position: relative; overflow: hidden;">
                    <div class="dp-text-col" style="z-index: 2;">
                        <h3>Sistema de<br>control interno</h3>
                        <p>Accede al sistema de control interno.</p>
                        <a href="/Nueva_Pagina_HCaleta_2026/controlinterno" id="${dpIds[idIndex++] || 'btn-dp-' + idIndex}" class="dp-btn">Ingresar &nbsp; <i class="fa-solid fa-arrow-right-long"></i></a>
                    </div>

                    <div style="position: absolute; right: 0; top: 0; bottom: 0; width: 45%; z-index: 1;">
                        <img src="/Nueva_Pagina_HCaleta_2026/public/assets/img/Servicios/<?= htmlspecialchars($bgServicios['sistema'] ?? 'fondo_sistema.jpg') ?>" alt="" style="width: 100%; height: 100%; object-fit: cover; object-position: 80% center;">
                        <div style="position: absolute; top: 0; left: -1px; bottom: 0; width: 60%; background: linear-gradient(to right, #ffffff 0%, rgba(255,255,255,0.8) 40%, transparent 100%);"></div>
                    </div>
                </div>

                <!-- Card 6 -->
                <div class="dp-card dp-c-darkblue" style="position: relative; overflow: hidden;">
                    <div class="dp-text-col" style="z-index: 2;">
                        <h3>Seguimiento de<br>documentos</h3>
                        <p>Consulta el estado de tus trámites en línea.</p>
                        <a href="#" id="${dpIds[idIndex++] || 'btn-dp-' + idIndex}" class="dp-btn">Ingresar &nbsp; <i class="fa-solid fa-arrow-right-long"></i></a>
                    </div>

                    <div style="position: absolute; right: 0; top: 0; bottom: 0; width: 45%; z-index: 1;">
                        <img src="/Nueva_Pagina_HCaleta_2026/public/assets/img/Servicios/<?= htmlspecialchars($bgServicios['seguimiento'] ?? 'fondo_seguimiento.jpg') ?>" alt="" style="width: 100%; height: 100%; object-fit: cover; object-position: 80% center;">
                        <div style="position: absolute; top: 0; left: -1px; bottom: 0; width: 60%; background: linear-gradient(to right, #ffffff 0%, rgba(255,255,255,0.8) 40%, transparent 100%);"></div>
                    </div>
                </div>

                <!-- Card 7 -->
                <div class="dp-card dp-c-violet" style="position: relative; overflow: hidden;">
                    <div class="dp-text-col" style="z-index: 2;">
                        <h3>Resoluciones y<br>Directivas</h3>
                        <p>Listado de resoluciones y directivas vigentes.</p>
                        <a href="/Nueva_Pagina_HCaleta_2026/resoluciones" id="${dpIds[idIndex++] || 'btn-dp-' + idIndex}" class="dp-btn">Ingresar &nbsp; <i class="fa-solid fa-arrow-right-long"></i></a>
                    </div>

                    <div style="position: absolute; right: 0; top: 0; bottom: 0; width: 45%; z-index: 1;">
                        <img src="/Nueva_Pagina_HCaleta_2026/public/assets/img/Servicios/<?= htmlspecialchars($bgServicios['correo'] ?? 'fondo_correo.jpg') ?>" alt="" style="width: 100%; height: 100%; object-fit: cover; object-position: 80% center;">
                        <div style="position: absolute; top: 0; left: -1px; bottom: 0; width: 60%; background: linear-gradient(to right, #ffffff 0%, rgba(255,255,255,0.8) 40%, transparent 100%);"></div>
                    </div>
                </div>

                <!-- Card 8 -->
                <div class="dp-card dp-c-blue2" style="position: relative; overflow: hidden;">
                    <div class="dp-text-col" style="z-index: 2;">
                        <h3>Directorio<br>telefónico</h3>
                        <p>Contacta y anexa con las áreas y servicios.</p>
                        <a href="#" id="${dpIds[idIndex++] || 'btn-dp-' + idIndex}" class="dp-btn">Ingresar &nbsp; <i class="fa-solid fa-arrow-right-long"></i></a>
                    </div>

                    <div style="position: absolute; right: 0; top: 0; bottom: 0; width: 45%; z-index: 1;">
                        <img src="/Nueva_Pagina_HCaleta_2026/public/assets/img/Servicios/<?= htmlspecialchars($bgServicios['telefono'] ?? 'fondo_telefono.jpg') ?>" alt="" style="width: 100%; height: 100%; object-fit: cover; object-position: 80% center;">
                        <div style="position: absolute; top: 0; left: -1px; bottom: 0; width: 60%; background: linear-gradient(to right, #ffffff 0%, rgba(255,255,255,0.8) 40%, transparent 100%);"></div>
                    </div>
                </div>

                <!-- Card 9 -->
                <div class="dp-card dp-c-purple2" style="position: relative; overflow: hidden;">
                    <div class="dp-text-col" style="z-index: 2;">
                        <h3>Consulta de<br>boletas de pago</h3>
                        <p>Consulta tus boletas de pago de forma segura.</p>
                        <a href="#" id="${dpIds[idIndex++] || 'btn-dp-' + idIndex}" class="dp-btn">Ingresar &nbsp; <i class="fa-solid fa-arrow-right-long"></i></a>
                    </div>

                    <div style="position: absolute; right: 0; top: 0; bottom: 0; width: 45%; z-index: 1;">
                        <img src="/Nueva_Pagina_HCaleta_2026/public/assets/img/Servicios/<?= htmlspecialchars($bgServicios['citaciones'] ?? 'fondo_citaciones.jpg') ?>" alt="" style="width: 100%; height: 100%; object-fit: cover; object-position: 80% center;">
                        <div style="position: absolute; top: 0; left: -1px; bottom: 0; width: 60%; background: linear-gradient(to right, #ffffff 0%, rgba(255,255,255,0.8) 40%, transparent 100%);"></div>
                    </div>
                </div>
            </div>

            <!-- Security Banner -->
            <div class="dp-security-banner">
                <div class="dp-security-item">
                    <div class="dp-security-icon"><i class="fa-solid fa-shield-halved"></i></div>
                    <div class="dp-security-text">
                        <h4>Todos nuestros servicios son seguros</h4>
                        <p>y están disponibles las 24 horas del día,<br>los 7 días de la semana.</p>
                    </div>
                </div>

                <div class="dp-divider"></div>

                <div class="dp-security-item">
                    <div class="dp-security-icon"><i class="fa-solid fa-lock"></i></div>
                    <div class="dp-security-text">
                        <h4>Tu información está protegida</h4>
                        <p>con los más altos estándares de seguridad<br>y privacidad.</p>
                    </div>
                </div>
            </div>

        </div>
    </div>
    </div>
</section>

<?php include 'partials/footer.php'; ?>