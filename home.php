<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header('Location: login.php');
    exit();
}

$currentPage = 'home';
$pageTitle = 'Inicio | PCBuilderPro';
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($pageTitle) ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link href="style.css" rel="stylesheet">
</head>
<body class="with-navbar">
  <nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
      <a class="navbar-brand" href="home.php">
        <img src="imagenes/logoxd.png" alt="Logo PCBuilderPro">
        PCBuilderPro
      </a>
      <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
        <ul class="navbar-nav align-items-center gap-3">
          <li class="nav-item"><a class="nav-link<?= $currentPage === 'home' ? ' active' : '' ?>" href="home.php"><i class="bi bi-house"></i>Inicio</a></li>
          <li class="nav-item"><a class="nav-link" href="carrito.php"><i class="bi bi-cart4"></i>Carrito</a></li>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle<?= in_array($currentPage, ['procesadores', 'tarjetas']) ? ' active' : '' ?>" href="#" role="button" data-bs-toggle="dropdown"><i class="bi bi-pc-display"></i>Productos</a>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item<?= $currentPage === 'procesadores' ? ' active' : '' ?>" href="procesadores.php"><i class="bi bi-cpu"></i> Procesadores</a></li>
              <li><a class="dropdown-item<?= $currentPage === 'tarjetas' ? ' active' : '' ?>" href="tarjetas.php"><i class="bi bi-gpu-card"></i> Tarjetas Gráficas</a></li>
              <li><a class="dropdown-item" href="ram.php"><i class="bi bi-memory"></i> Memoria RAM</a></li>
              <li><a class="dropdown-item" href="motherboard.php"><i class="bi bi-motherboard"></i> MotherBoard</a></li>
              <li><a class="dropdown-item" href="monitores.php"><i class="bi bi-display"></i> Monitores</a></li>
              <li><a class="dropdown-item" href="perifericos.php"><i class="bi bi-keyboard"></i> Periféricos</a></li>
              <li><a class="dropdown-item" href="case.php"><i class="bi bi-pc"></i> Case</a></li>
              <li><a class="dropdown-item" href="fuente.php"><i class="bi bi-plug"></i> Fuente de Poder</a></li>
            </ul>
          </li>
          <li class="nav-item"><a class="nav-link" href="estructura.php"><i class="bi bi-diagram-3"></i>Estructura</a></li>
          <li class="nav-item"><a class="nav-link text-danger fw-semibold" href="logout.php"><i class="bi bi-box-arrow-right"></i>Salir</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <main class="container mt-5 text-center">
    <h1 class="mb-4">Bienvenido a PCBuilderPro 💻</h1>
    <p class="lead">
      <strong>PCBuilderPro</strong> es una plataforma creada por estudiantes de Computación e Informática del
      <strong>IESTP Antenor Orrego Espinoza</strong> con el propósito de fomentar la educación tecnológica aplicada.
      Buscamos ofrecer una experiencia completa en el armado de computadoras personalizadas, combinando el conocimiento académico con la práctica profesional.
      Nuestro compromiso es brindar asesoramiento confiable, herramientas didácticas y soluciones tecnológicas para estudiantes, gamers y profesionales en el ámbito informático.
    </p>

    <div class="info-section">
      <div class="info-box text-start">
        <h4 class="section-title">📍 Ubicación</h4>
        <p>Nos encontramos en <strong>Chorrillos, Lima – Perú</strong>. Atendemos de lunes a sábado de <strong>9:00 a.m. a 8:00 p.m.</strong> en Av. Ciro Alegría s/n cuadra 2 Urb. Chorrillos 15057. Brindamos atención en tienda y en línea.</p>
      </div>

      <div class="info-box text-start">
        <h4 class="section-title">🎯 Objetivos</h4>
        <ul>
          <li>Fortalecer el aprendizaje técnico de los estudiantes de Computación e Informática.</li>
          <li>Ofrecer equipos y componentes de alto rendimiento al mejor precio.</li>
          <li>Crear un espacio de práctica real para el desarrollo profesional.</li>
          <li>Apoyar proyectos tecnológicos educativos y emprendedores.</li>
        </ul>
      </div>

      <div class="info-box text-start">
        <h4 class="section-title">📖 Nuestra Historia</h4>
        <p>
          Fundada en 2019, <strong>PCBuilderPro</strong> surgió como un proyecto educativo orientado a poner en práctica los conocimientos adquiridos en el
          <strong>IESTP Antenor Orrego Espinoza</strong>. Con el tiempo, evolucionó hasta convertirse en un espacio digital donde la educación y la tecnología se unen
          para impulsar el desarrollo de la informática en el Perú. Nuestro equipo está conformado por jóvenes apasionados por el hardware, el software y la innovación tecnológica.
        </p>
      </div>
    </div>
  </main>

  <footer>
    <p>© <?= date('Y') ?> PCBuilderPro — Desarrollado por estudiantes del IESTP Antenor Orrego Espinoza.<br>
    <a href="mailto:contacto@pcbuilderpro.com">contacto@pcbuilderpro.com</a> |
    <a href="https://www.facebook.com/"><i class="bi bi-facebook"></i> Facebook</a> |
    <a href="https://www.tiktok.com/"><i class="bi bi-tiktok"></i> TikTok</a> |
    <a href="https://wa.me/51999999999"><i class="bi bi-whatsapp"></i> WhatsApp</a></p>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://unpkg.com/scrollreveal"></script>
  <script>
    ScrollReveal({ reset: false, distance: '60px', duration: 1200, delay: 100 });
    ScrollReveal().reveal('h1', { origin: 'top' });
    ScrollReveal().reveal('.lead', { origin: 'bottom', delay: 200 });
    ScrollReveal().reveal('.info-box', { interval: 200, origin: 'bottom' });
  </script>
</body>
</html>
