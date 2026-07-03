<?php
require_once __DIR__ . '/../Models/LoginModel.php';
$loginModel = new LoginModel();
$loginBg = $loginModel->getBackground();
?>
<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Panel de Administración oficial del Hospital La Caleta. Acceso exclusivo para el equipo autorizado.">
  <title>Iniciar Sesión - Hospital La Caleta</title>
  <link rel="icon" type="image/png" href="/Nueva_Pagina_HCaleta_2026/public/assets/img/logos/favicon.png">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Poppins:ital,wght@0,400;0,500;0,600;0,700;0,800;0,900;1,700;1,900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="/Nueva_Pagina_HCaleta_2026/public/assets/css/login.css?v=2">
  <style>
    .main-card {
      background: url('/Nueva_Pagina_HCaleta_2026/public/assets/img/login/<?= htmlspecialchars($loginBg) ?>') no-repeat center center !important;
      background-size: cover !important;
    }
  </style>
</head>

<body oncontextmenu="return false;">

  <!-- Preloader -->
  <div id="preloader">
    <img src="/Nueva_Pagina_HCaleta_2026/public/assets/img/logos/logo_nuevo.png" alt="Cargando Hospital La Caleta" class="preloader-logo">
  </div>

  <!-- Animated Background -->
  <div id="particles-js"></div>

  <!-- El gran Card que tiene la foto de fondo -->
  <main class="main-card" style="z-index: 2;">

    <!-- Textos sobre la imagen en el lado izquierdo -->
    <section class="left-content">
      <div class="logo-area">
        <img src="/Nueva_Pagina_HCaleta_2026/public/assets/img/logos/logo.svg" alt="Logo Hospital La Caleta">
      </div>

      <div class="welcome-text">
        <h1>Panel de</h1>
        <h2>Administración</h2>
        <div class="blue-line-small"></div>
        <p>
          Acceso exclusivo para el equipo autorizado. <br>
          Gestiona el contenido web del Hospital La Caleta.
        </p>
      </div>
    </section>

    <!-- El Card Flotante Blanco a la derecha -->
    <section class="floating-login-card">

      <h3>Iniciar sesión</h3>
      <div class="blue-line-small" style="margin-bottom: 25px;"></div>

      <form action="#" method="POST">
        <div class="input-container">
          <label for="email">Correo electrónico</label>
          <div class="input-group">
            <i class="fa-regular fa-envelope left-icon"></i>
            <input type="email" id="email" name="email" placeholder="Ingresa tu correo electrónico" required>
          </div>
        </div>

        <div class="input-container">
          <label for="password">Contraseña</label>
          <div class="input-group">
            <i class="fa-solid fa-lock left-icon"></i>
            <input type="password" id="password" placeholder="Ingresa tu contraseña" required>
            <i class="fa-regular fa-eye-slash toggle-password" onclick="togglePassword()"></i>
          </div>
        </div>

        <div class="options">
          <label class="custom-checkbox" for="remember">
            <input type="checkbox" id="remember" name="remember">
            <span class="checkmark"></span>
            Recordarme
          </label>
          <a href="#" class="forgot-pass">¿Olvidaste tu contraseña?</a>
        </div>

        <button type="submit" class="btn-login">
          <span>Ingresar</span>
          <i class="fa-solid fa-arrow-right"></i>
        </button>
      </form>

      <div class="register-link">
        <a href="/Nueva_Pagina_HCaleta_2026/"><i class="fa-solid fa-arrow-left"></i> Regresar al Portal Principal</a>
      </div>

    </section>
  </main>

  <!-- Offline Overlay -->
  <div id="offline-overlay" class="offline-overlay">
    <div class="offline-content">
      <i class="fa-solid fa-wifi searching-wifi" style="font-size: 50px; color: #ff4757; margin-bottom: 15px;"></i>
      <h2>¡Ups! Sin conexión a Internet</h2>
      <p>Parece que has perdido tu conexión. Por favor, revisa tu red e inténtalo de nuevo.</p>
      <button onclick="window.location.reload()" class="btn-reintentar"><i class="fa-solid fa-rotate-right"></i> Reintentar</button>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/particles.js@2.0.0/particles.min.js"></script>
  <script src="/Nueva_Pagina_HCaleta_2026/public/assets/js/login.js"></script>
</body>

</html>

