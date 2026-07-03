<?php
require_once __DIR__ . '/../../Models/LogoModel.php';
$logoModel = new LogoModel();
$logoPrincipal = $logoModel->getLogo('principal') ?? 'logo.svg';
$logoPreloader = $logoModel->getLogo('preloader') ?? 'logo_nuevo.png';
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="/Nueva_Pagina_HCaleta_2026/public/assets/img/logos/favicon.png">
    <title>Hospital La Caleta - Chimbote, Áncash</title>

    <!-- SEO -->
    <meta name="description" content="Hospital La Caleta, establecimiento de salud público Nivel II-2 en Chimbote, Áncash. Ofrecemos servicios especializados en salud, emergencia 24/7, consultas médicas, transparencia y más.">
    <meta name="keywords" content="Hospital La Caleta, Chimbote, Áncash, salud, citas médicas, emergencia, MINSA, SIS, transparencia, hospital público">
    <meta name="author" content="Hospital La Caleta">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="https://www.hcaleta.gob.pe/">

    <!-- Open Graph / Redes Sociales -->
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Hospital La Caleta">
    <meta property="og:title" content="Hospital La Caleta - Chimbote, Áncash">
    <meta property="og:description" content="Portal institucional del Hospital La Caleta en Chimbote, Áncash. Cuidamos tu salud con excelencia y compromiso.">
    <meta property="og:url" content="https://www.hcaleta.gob.pe/">
    <meta property="og:image" content="https://www.hcaleta.gob.pe/public/assets/img/logos/logo-white.svg">
    <meta property="og:locale" content="es_PE">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- CSS -->
    <link rel="stylesheet" href="/Nueva_Pagina_HCaleta_2026/public/assets/css/style.css?v=<?= rand(1000, 9999) ?>&final=11">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- AOS Animation CSS -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <!-- Tailwind CSS (Estricto cumplimiento) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            prefix: 'tw-',
            corePlugins: {
                preflight: false,
            }
        }
    </script>
</head>

<body>
    <!-- Preloader -->
    <div id="preloader">
        <img src="/Nueva_Pagina_HCaleta_2026/public/assets/img/logos/<?= htmlspecialchars($logoPreloader) ?>" alt="Cargando Hospital La Caleta" class="preloader-logo">
    </div>

    <!-- Topbar -->
    <div class="topbar">
        <div class="container">
            <div class="topbar-left">
                <div class="topbar-item">
                    <i class="fa-solid fa-phone"></i> Emergencias 24/7
                </div>
                <div class="topbar-item">
                    <i class="fa-solid fa-phone-volume"></i> (043) 327589
                </div>
                <div class="topbar-item">
                    <a href="mailto:info@hospitalcaleta.gob.pe"><i class="fa-regular fa-envelope"></i> mesa_partes@hcaleta.gob.pe</a>
                </div>
            </div>
            <div class="topbar-right">
                <a href="#" id="btn-ubicanos"><i class="fa-solid fa-location-dot"></i> Ubícanos</a>
                <a href="#" id="btn-horario"><i class="fa-regular fa-clock"></i> Horarios de atención</a>
                <a href="/Nueva_Pagina_HCaleta_2026/login"><i class="fa-regular fa-user"></i> Iniciar Sesión</a>
                <div class="social-links">
                    <a href="https://www.facebook.com/HospitalLaCaletaoficial/?locale=es_LA" target="_blank" rel="noopener noreferrer"><i class="fa-brands fa-facebook-f"></i></a>
                    <a href="javascript:void(0);"><i class="fa-brands fa-instagram"></i></a>
                    <a href="javascript:void(0);"><i class="fa-brands fa-youtube"></i></a>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Header -->
    <header class="header">
        <div class="container">
            <div class="logo-container">
                <a href="/Nueva_Pagina_HCaleta_2026/" class="logo-link">
                    <img src="/Nueva_Pagina_HCaleta_2026/public/assets/img/logos/<?= htmlspecialchars($logoPrincipal) ?>" alt="Hospital La Caleta" class="main-logo">
                </a>
            </div>

            <button class="mobile-menu-toggle" id="mobileMenuBtn" aria-label="Abrir menú">
                <i class="fa-solid fa-bars"></i>
            </button>

            <nav class="main-nav">
                <ul>
                    <li><a href="/Nueva_Pagina_HCaleta_2026/" class="active">INICIO</a></li>
                    <li class="has-submenu">
                        <a href="#">NOSOTROS <i class="fa-solid fa-chevron-down"></i></a>
                        <ul class="submenu">
                            <li><a href="/Nueva_Pagina_HCaleta_2026/mvision"><i class="fa-solid fa-bullseye"></i> Misión y Visión</a></li>
                            <li><a href="#"><i class="fa-solid fa-book-open"></i> Reseña Histórica</a></li>
                            <li><a href="#"><i class="fa-solid fa-sitemap"></i> Organigrama</a></li>
                            <li><a href="#"><i class="fa-solid fa-address-book"></i> Directorio</a></li>
                        </ul>
                    </li>
                    <li class="has-submenu">
                        <a href="#">SERVICIOS <i class="fa-solid fa-chevron-down"></i></a>
                        <ul class="submenu">
                            <li><a href="#"><i class="fa-solid fa-briefcase-medical"></i> Cartera de Servicios</a></li>
                            <li><a href="#"><i class="fa-solid fa-stethoscope"></i> Consulta Externa</a></li>
                            <li><a href="#"><i class="fa-solid fa-bed-pulse"></i> Hospitalización</a></li>
                            <li><a href="#"><i class="fa-solid fa-truck-medical"></i> Emergencia</a></li>
                            <li><a href="#"><i class="fa-solid fa-microscope"></i> Apoyo al Diagnóstico</a></li>
                        </ul>
                    </li>
                    <li class="has-submenu">
                        <a href="#">SERVICIOS EN LÍNEA <i class="fa-solid fa-chevron-down"></i></a>
                        <ul class="submenu">
                            <li><a href="/Nueva_Pagina_HCaleta_2026/hclinica"><i class="fa-solid fa-file-medical"></i> Historia Clínica</a></li>
                            <li><a href="/Nueva_Pagina_HCaleta_2026/agendarcita"><i class="fa-solid fa-calendar-plus"></i> Agendar Cita</a></li>
                            <li><a href="/Nueva_Pagina_HCaleta_2026/consultacita"><i class="fa-solid fa-calendar-check"></i> Consulta Tu Cita</a></li>
                            <li><a href="/Nueva_Pagina_HCaleta_2026/convocatorias"><i class="fa-solid fa-bullhorn"></i> Convocatorias</a></li>
                            <li><a href="/Nueva_Pagina_HCaleta_2026/reclamaciones"><i class="fa-solid fa-book"></i> Libro de Reclamaciones</a></li>
                            <li><a href="/Nueva_Pagina_HCaleta_2026/cuposdisponibles"><i class="fa-solid fa-ticket"></i> Cupos Disponibles</a></li>
                        </ul>
                    </li>
                    <li><a href="#">TRANSPARENCIA</a></li>
                    <li><a href="/Nueva_Pagina_HCaleta_2026/contacto">CONTACTO</a></li>
                    <li class="nav-btn-item">
                        <a href="javascript:void(0);" id="btn-cronograma" class="btn-nav"><i class="fa-regular fa-calendar-days"></i> Cronograma</a>
                    </li>
                </ul>
            </nav>
        </div>
    </header>