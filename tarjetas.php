<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header('Location: login.php');
    exit();
}

$currentPage = 'tarjetas';
$pageTitle = 'Tarjetas Gráficas | PCBuilderPro';

$productos = [
    ['id' => 301, 'marca' => 'NVIDIA GeForce', 'modelo' => 'GeForce GTX 1650', 'descripcion' => '4GB GDDR5 — Entrada económica para eSports 1080p', 'precio' => 950.00, 'imagen' => 'imagenes/tarjetas/gtx1650.jpg'],
    ['id' => 302, 'marca' => 'NVIDIA GeForce', 'modelo' => 'GeForce GTX 1660 Super', 'descripcion' => '6GB GDDR6 — Muy buena opción 1080p/1440p', 'precio' => 1200.00, 'imagen' => 'imagenes/tarjetas/gtx1660super.jpg'],
    ['id' => 303, 'marca' => 'NVIDIA GeForce', 'modelo' => 'GeForce RTX 2060', 'descripcion' => '6GB GDDR6, Ray Tracing — 1080p alto con trazado', 'precio' => 1399.00, 'imagen' => 'imagenes/tarjetas/rtx2060.jpg'],
    ['id' => 304, 'marca' => 'NVIDIA GeForce', 'modelo' => 'GeForce RTX 3060', 'descripcion' => '12GB GDDR6, DLSS — Excelente para 1080p/1440p', 'precio' => 1629.00, 'imagen' => 'imagenes/tarjetas/rtx3060.jpg'],
    ['id' => 305, 'marca' => 'NVIDIA GeForce', 'modelo' => 'GeForce RTX 3060 Ti', 'descripcion' => '8GB GDDR6 — Gran rendimiento 1440p', 'precio' => 1899.00, 'imagen' => 'imagenes/tarjetas/rtx3060ti.jpg'],
    ['id' => 306, 'marca' => 'NVIDIA GeForce', 'modelo' => 'GeForce RTX 3070', 'descripcion' => '8GB GDDR6 — 1440p / entrada a 4K gaming', 'precio' => 2399.00, 'imagen' => 'imagenes/tarjetas/rtx3070.jpg'],
    ['id' => 307, 'marca' => 'NVIDIA GeForce', 'modelo' => 'GeForce RTX 3070 Ti', 'descripcion' => '8GB GDDR6X — Más potencia en 1440p', 'precio' => 2699.00, 'imagen' => 'imagenes/tarjetas/rtx3070ti.jpg'],
    ['id' => 308, 'marca' => 'NVIDIA GeForce', 'modelo' => 'GeForce RTX 3080', 'descripcion' => '10GB GDDR6X — 4K gaming sólido', 'precio' => 3299.00, 'imagen' => 'imagenes/tarjetas/rtx3080.jpg'],
    ['id' => 309, 'marca' => 'NVIDIA GeForce', 'modelo' => 'GeForce RTX 3080 Ti', 'descripcion' => '12GB GDDR6X — Excelente 4K con trazado', 'precio' => 3999.00, 'imagen' => 'imagenes/tarjetas/rtx3080ti.jpg'],
    ['id' => 310, 'marca' => 'NVIDIA GeForce', 'modelo' => 'GeForce RTX 4070', 'descripcion' => '12GB GDDR6X, DLSS 3 — Excelente 1440p y 4K medio', 'precio' => 3199.00, 'imagen' => 'imagenes/tarjetas/rtx4070.jpg'],
    ['id' => 311, 'marca' => 'NVIDIA GeForce', 'modelo' => 'GeForce RTX 4070 Ti', 'descripcion' => '12GB GDDR6X — Alto rendimiento 1440p/4K', 'precio' => 3990.00, 'imagen' => 'imagenes/tarjetas/rtx4070ti.jpg'],
    ['id' => 312, 'marca' => 'NVIDIA GeForce', 'modelo' => 'GeForce RTX 4090', 'descripcion' => '24GB GDDR6X — Tope de gama 4K/8K y trabajo profesional', 'precio' => 8999.00, 'imagen' => 'imagenes/tarjetas/rtx4090.jpg'],
    ['id' => 401, 'marca' => 'AMD Radeon', 'modelo' => 'Radeon RX 6500 XT', 'descripcion' => '4GB GDDR6 — Opción económica para 1080p ligero', 'precio' => 1100.00, 'imagen' => 'imagenes/tarjetas/rx6500xt.jpg'],
    ['id' => 402, 'marca' => 'AMD Radeon', 'modelo' => 'Radeon RX 6600', 'descripcion' => '8GB GDDR6 — Eficiencia y buen 1080p', 'precio' => 1500.00, 'imagen' => 'imagenes/tarjetas/rx6600.jpg'],
    ['id' => 403, 'marca' => 'AMD Radeon', 'modelo' => 'Radeon RX 6600 XT', 'descripcion' => '8GB GDDR6 — Rendimiento 1440p en muchos títulos', 'precio' => 1600.00, 'imagen' => 'imagenes/tarjetas/rx6600xt.jpg'],
    ['id' => 404, 'marca' => 'AMD Radeon', 'modelo' => 'Radeon RX 6650 XT', 'descripcion' => '8GB GDDR6 — Mejora de rendimiento para 1440p', 'precio' => 1900.00, 'imagen' => 'imagenes/tarjetas/rx6650xt.jpg'],
    ['id' => 405, 'marca' => 'AMD Radeon', 'modelo' => 'Radeon RX 6700 XT', 'descripcion' => '12GB GDDR6 — Excelente para 1440p y streaming', 'precio' => 2600.00, 'imagen' => 'imagenes/tarjetas/rx6700xt.jpg'],
    ['id' => 406, 'marca' => 'AMD Radeon', 'modelo' => 'Radeon RX 6750 XT', 'descripcion' => '12GB GDDR6 — 1440p alto y buen precio/rendimiento', 'precio' => 2799.00, 'imagen' => 'imagenes/tarjetas/rx6750xt.jpg'],
    ['id' => 407, 'marca' => 'AMD Radeon', 'modelo' => 'Radeon RX 6800', 'descripcion' => '16GB GDDR6 — 1440p/4K inicial', 'precio' => 2399.00, 'imagen' => 'imagenes/tarjetas/rx6800.jpg'],
    ['id' => 408, 'marca' => 'AMD Radeon', 'modelo' => 'Radeon RX 6800 XT', 'descripcion' => '16GB GDDR6 — 4K con buena tasa de FPS', 'precio' => 2699.00, 'imagen' => 'imagenes/tarjetas/rx6800xt.jpg'],
    ['id' => 409, 'marca' => 'AMD Radeon', 'modelo' => 'Radeon RX 6900 XT', 'descripcion' => '16GB GDDR6 — Tope de gama anterior para 4K', 'precio' => 3199.00, 'imagen' => 'imagenes/tarjetas/rx6900xt.jpg'],
    ['id' => 410, 'marca' => 'AMD Radeon', 'modelo' => 'Radeon RX 7700 XT', 'descripcion' => '12GB GDDR6, RDNA3 — Fuerte 1440p y trazado básico', 'precio' => 2899.00, 'imagen' => 'imagenes/tarjetas/rx7700xt.jpg'],
    ['id' => 411, 'marca' => 'AMD Radeon', 'modelo' => 'Radeon RX 7800 XT', 'descripcion' => '16GB GDDR6, RDNA3 — Excelente 1440p/4K', 'precio' => 3399.00, 'imagen' => 'imagenes/tarjetas/rx7800xt.jpg'],
    ['id' => 412, 'marca' => 'AMD Radeon', 'modelo' => 'Radeon RX 7900 XTX', 'descripcion' => '24GB GDDR6, RDNA3 — Tope de gama AMD para 4K/creación', 'precio' => 4599.00, 'imagen' => 'imagenes/tarjetas/rx7900xtx.jpg'],
];

$busqueda = '';
if (isset($_GET['q'])) {
    $busqueda = trim($_GET['q']);
    if ($busqueda !== '') {
        $productos = array_filter($productos, function (array $producto) use ($busqueda) {
            $textoBusqueda = mb_strtolower($busqueda);
            return str_contains(mb_strtolower($producto['modelo']), $textoBusqueda)
                || str_contains(mb_strtolower($producto['marca']), $textoBusqueda)
                || str_contains(mb_strtolower($producto['descripcion']), $textoBusqueda);
        });
    }
}

$nvidia = array_values(array_filter($productos, fn($p) => stripos($p['marca'], 'NVIDIA') !== false || stripos($p['marca'], 'GeForce') !== false));
$amd = array_values(array_filter($productos, fn($p) => stripos($p['marca'], 'AMD') !== false || stripos($p['marca'], 'Radeon') !== false));
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($pageTitle) ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link href="style.css" rel="stylesheet">
</head>
<body class="with-navbar">
  <nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container container-max">
      <a class="navbar-brand" href="home.php">
        <img src="imagenes/logoxd.png" alt="Logo PCBuilderPro" style="width:40px;height:auto;">
        PCBuilderPro
      </a>
      <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navMain">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse justify-content-end" id="navMain">
        <ul class="navbar-nav align-items-center gap-3">
          <li class="nav-item"><a class="nav-link" href="home.php"><i class="bi bi-house"></i> Inicio</a></li>
          <li class="nav-item"><a class="nav-link" href="carrito.php"><i class="bi bi-cart4"></i> Carrito</a></li>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle active" href="#" role="button" data-bs-toggle="dropdown"><i class="bi bi-pc-display"></i> Productos</a>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="procesadores.php"><i class="bi bi-cpu"></i> Procesadores</a></li>
              <li><a class="dropdown-item active" href="tarjetas.php"><i class="bi bi-gpu-card"></i> Tarjetas Gráficas</a></li>
              <li><a class="dropdown-item" href="ram.php"><i class="bi bi-memory"></i> Memoria RAM</a></li>
              <li><a class="dropdown-item" href="motherboard.php"><i class="bi bi-motherboard"></i> MotherBoard</a></li>
              <li><a class="dropdown-item" href="monitores.php"><i class="bi bi-display"></i> Monitores</a></li>
              <li><a class="dropdown-item" href="perifericos.php"><i class="bi bi-keyboard"></i> Periféricos</a></li>
              <li><a class="dropdown-item" href="case.php"><i class="bi bi-pc"></i> Case</a></li>
              <li><a class="dropdown-item" href="fuente.php"><i class="bi bi-plug"></i> Fuente de Poder</a></li>
            </ul>
          </li>
          <li class="nav-item"><a class="nav-link" href="estructura.php"><i class="bi bi-diagram-3"></i> Estructura</a></li>
          <li class="nav-item"><a class="nav-link text-danger fw-semibold" href="logout.php"><i class="bi bi-box-arrow-right"></i> Salir</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <main class="container container-max mt-5 mb-5">
    <div class="page-hero text-center mb-4">
      <h1 class="page-title">Tarjetas Gráficas</h1>
      <p class="page-sub">Encuentra la GPU ideal para tu setup — desde eSports 1080p hasta 4K profesional. Precios referenciales en S/ (Perú 2025).</p>
    </div>

    <form method="get" class="catalog-actions mb-3" onsubmit="return true;">
      <input type="search" name="q" class="form-control search-input" placeholder="Buscar por marca, modelo o característica..." value="<?= htmlspecialchars($busqueda) ?>">
      <button class="btn btn-outline-info" type="submit"><i class="bi bi-search"></i> Buscar</button>
      <button id="clearBtn" type="button" class="btn btn-dark" title="Limpiar búsqueda"><i class="bi bi-x-circle"></i></button>
    </form>

    <div class="d-flex justify-content-end align-items-center gap-2 mb-3">
      <small class="text-muted">Filtrado rápido:</small>
      <input id="quickFilter" class="form-control form-control-sm w-auto" placeholder="Filtrar en tiempo real (modelo/marca)">
    </div>

    <section class="mb-5">
      <h2 class="section-title">NVIDIA GeForce</h2>
      <?php if (count($nvidia) === 0): ?>
        <p class="text-center text-muted">No se encontraron GPUs NVIDIA que coincidan.</p>
      <?php else: ?>
        <div class="row g-4 catalog-grid">
          <?php foreach ($nvidia as $producto): ?>
            <div class="col-lg-3 col-md-4 col-sm-6 producto-card" data-modelo="<?= htmlspecialchars($producto['modelo']) ?>" data-marca="<?= htmlspecialchars($producto['marca']) ?>">
              <div class="card card-product">
                <img src="<?= htmlspecialchars($producto['imagen']) ?>" class="card-img-top" alt="<?= htmlspecialchars($producto['modelo']) ?>">
                <div class="card-body">
                  <h5 class="card-title"><?= htmlspecialchars($producto['modelo']) ?></h5>
                  <p class="card-desc"><?= htmlspecialchars($producto['descripcion']) ?></p>
                  <div class="d-flex justify-content-between align-items-center">
                    <span class="price">S/ <?= number_format($producto['precio'], 2, '.', ',') ?></span>
                    <span class="text-muted" style="font-size:0.82rem;">SKU <?= htmlspecialchars($producto['id']) ?></span>
                  </div>
                  <button class="btn btn-outline-info btn-add mt-3" type="button" onclick="addToCartPreview(<?= json_encode($producto['modelo']) ?>, <?= json_encode($producto['precio']) ?>)">
                    <i class="bi bi-cart-plus"></i> Añadir al carrito
                  </button>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </section>

    <section class="mb-5">
      <h2 class="section-title">AMD Radeon</h2>
      <?php if (count($amd) === 0): ?>
        <p class="text-center text-muted">No se encontraron GPUs AMD que coincidan.</p>
      <?php else: ?>
        <div class="row g-4 catalog-grid">
          <?php foreach ($amd as $producto): ?>
            <div class="col-lg-3 col-md-4 col-sm-6 producto-card" data-modelo="<?= htmlspecialchars($producto['modelo']) ?>" data-marca="<?= htmlspecialchars($producto['marca']) ?>">
              <div class="card card-product">
                <img src="<?= htmlspecialchars($producto['imagen']) ?>" class="card-img-top" alt="<?= htmlspecialchars($producto['modelo']) ?>">
                <div class="card-body">
                  <h5 class="card-title"><?= htmlspecialchars($producto['modelo']) ?></h5>
                  <p class="card-desc"><?= htmlspecialchars($producto['descripcion']) ?></p>
                  <div class="d-flex justify-content-between align-items-center">
                    <span class="price">S/ <?= number_format($producto['precio'], 2, '.', ',') ?></span>
                    <span class="text-muted" style="font-size:0.82rem;">SKU <?= htmlspecialchars($producto['id']) ?></span>
                  </div>
                  <button class="btn btn-outline-info btn-add mt-3" type="button" onclick="addToCartPreview(<?= json_encode($producto['modelo']) ?>, <?= json_encode($producto['precio']) ?>)">
                    <i class="bi bi-cart-plus"></i> Añadir al carrito
                  </button>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </section>
  </main>

  <div id="toast-notif" class="toast align-items-center text-white" role="alert" aria-live="assertive" aria-atomic="true">
    <div class="d-flex">
      <div class="toast-body" id="toast-body">Producto agregado</div>
      <button type="button" class="btn-close btn-close-white me-2 m-auto" aria-label="Cerrar" onclick="hideToast()"></button>
    </div>
  </div>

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
    ScrollReveal({ reset: false, distance: '40px', duration: 900, delay: 80 });
    ScrollReveal().reveal('.card-product', { interval: 80, origin: 'bottom', opacity: 0.01 });

    function showToast(message) {
      const toastEl = document.getElementById('toast-notif');
      const body = document.getElementById('toast-body');
      body.textContent = message;
      toastEl.style.display = 'block';
      toastEl.classList.add('show');
      setTimeout(hideToast, 1800);
    }

    function hideToast() {
      const toastEl = document.getElementById('toast-notif');
      toastEl.classList.remove('show');
      toastEl.style.display = 'none';
    }

    function addToCartPreview(modelo, precio) {
      const msg = `✅ "${modelo}" agregado (S/ ${Number(precio).toFixed(2)})`;
      showToast(msg);
    }

    document.getElementById('quickFilter').addEventListener('input', function () {
      const query = this.value.trim().toLowerCase();
      document.querySelectorAll('.producto-card').forEach(card => {
        const modelo = (card.dataset.modelo || '').toLowerCase();
        const marca = (card.dataset.marca || '').toLowerCase();
        card.style.display = query === '' || modelo.includes(query) || marca.includes(query) ? '' : 'none';
      });
    });

    document.getElementById('clearBtn').addEventListener('click', () => {
      const url = new URL(window.location.href);
      url.searchParams.delete('q');
      window.location.href = url.toString();
    });
  </script>
</body>
</html>
