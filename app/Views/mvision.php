<?php
$title = "Misión y Visión - Hospital La Caleta";
require 'partials/header.php';
?>

<!-- Archivo CSS exclusivo para esta vista -->
<link rel="stylesheet" href="/Nueva_Pagina_HCaleta_2026/public/assets/css/mvision.css?v=<?php echo time(); ?>">

<!-- Incluir FontAwesome para los íconos si no está en el header -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<section class="mvision-section">

    <!-- Banner Cabecera (Restaurado) -->
    <div class="mvision-banner-container">
        <div class="mvision-banner">
            <i class="fa-solid fa-bullseye mvision-banner-icon"></i>
            <div class="mvision-banner-content">
                <h1 class="mvision-banner-title">
                    <i class="fa-solid fa-bullseye" style="margin-right: 8px;"></i> Misión y Visión
                </h1>
                <p class="mvision-banner-text">
                    Nuestros pilares fundamentales que guían nuestro compromiso con la salud y bienestar de la población.
                </p>
            </div>
        </div>
    </div>

    <!-- Contenedor Principal (Wrapper que respeta el ancho de la web de 950px) -->
    <div class="mvision-container">

        <div class="mv-stacked-grid">

            <!-- Tarjeta Misión -->
            <div class="mv-stacked-card mv-card-mision">
                <div class="mv-img-layer" style="background-image: url('/Nueva_Pagina_HCaleta_2026/public/assets/img/fotos_caleta/5.png');"></div>
                <div class="mv-white-layer">

                    <div class="mv-card-corner bottom-right">
                    </div>

                    <div class="mv-content-inner">
                        <div class="mv-title-row">
                            <div class="mv-title-icon"><i class="fa-solid fa-hand-holding-heart"></i></div>
                            <div class="mv-title-text-group">
                                <h2 class="mv-cc-title" style="color: #1e3a8a; font-weight: 900; letter-spacing: -0.5px;">MISIÓN</h2>
                                <div class="title-line theme-color">
                                    <div class="line-long"></div>
                                    <div class="line-dot"></div>
                                    <div class="line-short"></div>
                                </div>
                            </div>
                        </div>
                        <p class="mv-cc-text">
                            Somos un Hospital del Ministerio de Salud que brinda servicios de salud especializados (Preventivo, Promocional, Recuperativo y Rehabilitador), con un enfoque integral en la atención de salud a la persona humana en todos sus ciclos de vida, participando de la formación de recursos humanos calificados y en la solución de los principales problemas sanitarios.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Tarjeta Visión -->
            <div class="mv-stacked-card mv-card-vision">
                <div class="mv-img-layer" style="background-image: url('/Nueva_Pagina_HCaleta_2026/public/assets/img/fotos_caleta/4.png');"></div>
                <div class="mv-white-layer">

                    <div class="mv-card-corner bottom-left">
                    </div>

                    <div class="mv-content-inner">
                        <div class="mv-title-row">
                            <div class="mv-title-icon"><i class="fa-regular fa-hospital"></i></div>
                            <div class="mv-title-text-group">
                                <h2 class="mv-cc-title" style="color: #1e3a8a; font-weight: 900; letter-spacing: -0.5px;">VISIÓN</h2>
                                <div class="title-line theme-color">
                                    <div class="line-long"></div>
                                    <div class="line-dot"></div>
                                    <div class="line-short"></div>
                                </div>
                            </div>
                        </div>
                        <p class="mv-cc-text">
                            Hospital público del Ministerio de salud, modelo de buenas prácticas de gestión administrativa y clínica, camino a la alta complejidad, reconocido por el sector y la comunidad regional como hospital referencial en servicios especializados de salud , facilitador líder en la formación de recursos humanos e investigación científica.
                        </p>
                    </div>
                </div>
            </div>

        </div> <!-- End mv-stacked-grid -->

        <div class="mv-valores-section">
            <div class="mv-valores-title-wrapper">
                <span class="mv-valores-subtitle" style="color: #1e3a8a; font-weight: 900; letter-spacing: -0.5px;">NUESTROS</span>
                <h2 class="mv-valores-title" style="color: #1e3a8a; font-weight: 900; letter-spacing: -0.5px;">VALORES</h2>
            </div>

            <div class="mv-valores-card">
                <!-- Item 1 -->
                <div class="mv-val-item val-int">
                    <div class="mv-val-icon"><i class="fa-solid fa-shield-halved"></i></div>
                    <div class="mv-val-content">
                        <h3 class="mv-val-name">INTEGRIDAD</h3>
                        <p class="mv-val-desc">Actuamos con honestidad y transparencia.</p>
                    </div>
                </div>

                <!-- Item 2 -->
                <div class="mv-val-item val-res">
                    <div class="mv-val-icon"><i class="fa-solid fa-handshake"></i></div>
                    <div class="mv-val-content">
                        <h3 class="mv-val-name">RESPETO</h3>
                        <p class="mv-val-desc">Valoramos a cada persona en todas sus diferencias.</p>
                    </div>
                </div>

                <!-- Item 3 -->
                <div class="mv-val-item val-com">
                    <div class="mv-val-icon"><i class="fa-solid fa-users"></i></div>
                    <div class="mv-val-content">
                        <h3 class="mv-val-name">COMPROMISO</h3>
                        <p class="mv-val-desc">Trabajamos con vocación y responsabilidad.</p>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>

<?php require 'partials/footer.php'; ?>