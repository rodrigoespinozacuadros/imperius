<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header('Location: login.php');
    exit();
}

$currentPage = 'procesadores';
$pageTitle = 'Procesadores | PCBuilderPro';

$productos = [
    ['id' => 101, 'marca' => 'AMD Ryzen', 'modelo' => 'Ryzen 3 4100', 'descripcion' => '4 núcleos / 8 hilos, 3.8 → 4.0 GHz, socket AM4', 'precio' => 249.00, 'imagen' => 'imagenes/procesadores/ryzen3_4100.jpg'],
    ['id' => 102, 'marca' => 'AMD Ryzen', 'modelo' => 'Ryzen 5 3600', 'descripcion' => '6 núcleos / 12 hilos, 3.6 → 4.2 GHz, socket AM4', 'precio' => 379.97, 'imagen' => 'imagenes/procesadores/ryzen5_3600.jpg'],
    ['id' => 103, 'marca' => 'AMD Ryzen', 'modelo' => 'Ryzen 5 4500', 'descripcion' => '6 núcleos / 12 hilos, 3.6 → 4.1 GHz, socket AM4', 'precio' => 329.00, 'imagen' => 'imagenes/procesadores/ryzen5_4500.jpg'],
    ['id' => 104, 'marca' => 'AMD Ryzen', 'modelo' => 'Ryzen 5 5500', 'descripcion' => '6 núcleos / 12 hilos, 3.6 → 4.2 GHz, socket AM4', 'precio' => 314.00, 'imagen' => 'imagenes/procesadores/ryzen5_5500.jpg'],
    ['id' => 105, 'marca' => 'AMD Ryzen', 'modelo' => 'Ryzen 5 7600', 'descripcion' => '6 núcleos / 12 hilos, 4.2 → 5.1 GHz, socket AM5', 'precio' => 820.00, 'imagen' => 'imagenes/procesadores/ryzen5_7600.jpg'],
    ['id' => 106, 'marca' => 'AMD Ryzen', 'modelo' => 'Ryzen 5 7600X', 'descripcion' => '6 núcleos / 12 hilos, 4.7 → 5.3 GHz, socket AM5', 'precio' => 917.00, 'imagen' => 'imagenes/procesadores/ryzen5_7600x.jpg'],
    ['id' => 107, 'marca' => 'AMD Ryzen', 'modelo' => 'Ryzen 7 5700G', 'descripcion' => '8 núcleos / 16 hilos, 3.8 → 4.6 GHz, AM4, iGPU integrada', 'precio' => 641.00, 'imagen' => 'imagenes/procesadores/ryzen7_5700g.jpg'],
    ['id' => 108, 'marca' => 'AMD Ryzen', 'modelo' => 'Ryzen 7 7700X', 'descripcion' => '8 núcleos / 16 hilos, 4.5 → 5.3 GHz, socket AM5', 'precio' => 1321.00, 'imagen' => 'imagenes/procesadores/ryzen7_7700x.jpg'],
    ['id' => 109, 'marca' => 'AMD Ryzen', 'modelo' => 'Ryzen 9 7900X', 'descripcion' => '12 núcleos / 24 hilos, 4.7 → 5.6 GHz, socket AM5', 'precio' => 1590.00, 'imagen' => 'imagenes/procesadores/ryzen9_7900x.jpg'],
    ['id' => 110, 'marca' => 'AMD Ryzen', 'modelo' => 'Ryzen 9 7950X', 'descripcion' => '16 núcleos / 32 hilos, 4.5 → 5.7 GHz, socket AM5', 'precio' => 2399.00, 'imagen' => 'imagenes/procesadores/ryzen9_7950x.jpg'],
    ['id' => 111, 'marca' => 'AMD Ryzen', 'modelo' => 'Ryzen 5 8500G', 'descripcion' => '6 núcleos / 12 hilos, 3.5 → 5.0 GHz, AM5, iGPU integrada', 'precio' => 589.00, 'imagen' => 'imagenes/procesadores/ryzen5_8500g.jpg'],
    ['id' => 112, 'marca' => 'AMD Ryzen', 'modelo' => 'Ryzen 9 9900X', 'descripcion' => '12 núcleos / 24 hilos, 4.4 → 5.6 GHz, AM5 (tope de gama)', 'precio' => 1759.00, 'imagen' => 'imagenes/procesadores/ryzen9_9900x.jpg'],
    ['id' => 201, 'marca' => 'Intel Core', 'modelo' => 'Core i3-12100F', 'descripcion' => '4 núcleos / 8 hilos, 3.3 → 4.3 GHz, LGA 1700', 'precio' => 349.00, 'imagen' => 'imagenes/procesadores/i3_12100f.jpg'],
    ['id' => 202, 'marca' => 'Intel Core', 'modelo' => 'Core i5-12400F', 'descripcion' => '6 núcleos / 12 hilos, 2.5 → 4.4 GHz, LGA 1700', 'precio' => 459.00, 'imagen' => 'imagenes/procesadores/i5_12400f.jpg'],
    ['id' => 203, 'marca' => 'Intel Core', 'modelo' => 'Core i5-13400', 'descripcion' => '10 núcleos (híbridos), 2.5 → 4.6 GHz, LGA 1700', 'precio' => 519.00, 'imagen' => 'imagenes/procesadores/i5_13400.jpg'],
    ['id' => 204, 'marca' => 'Intel Core', 'modelo' => 'Core i5-14400F', 'descripcion' => '10 núcleos (híbridos), 2.5 → 4.7 GHz, LGA 1700', 'precio' => 574.06, 'imagen' => 'imagenes/procesadores/i5_14400f.jpg'],
    ['id' => 205, 'marca' => 'Intel Core', 'modelo' => 'Core i7-12700K', 'descripcion' => '12 núcleos (híbridos), 3.6 → 5.0 GHz, LGA 1700', 'precio' => 1199.00, 'imagen' => 'imagenes/procesadores/i7_12700k.jpg'],
    ['id' => 206, 'marca' => 'Intel Core', 'modelo' => 'Core i7-13700K', 'descripcion' => '16 núcleos (híbridos), hasta 5.4 GHz, LGA 1700', 'precio' => 1550.00, 'imagen' => 'imagenes/procesadores/i7_13700k.jpg'],
    ['id' => 207, 'marca' => 'Intel Core', 'modelo' => 'Core i9-12900K', 'descripcion' => '16 núcleos (híbridos), hasta 5.2 GHz, LGA 1700', 'precio' => 1899.00, 'imagen' => 'imagenes/procesadores/i9_12900k.jpg'],
    ['id' => 208, 'marca' => 'Intel Core', 'modelo' => 'Core i9-13900K', 'descripcion' => '24 núcleos (híbridos), hasta 5.8 GHz, LGA 1700', 'precio' => 2399.00, 'imagen' => 'imagenes/procesadores/i9_13900k.jpg'],
    ['id' => 209, 'marca' => 'Intel Core', 'modelo' => 'Core i5-12600K', 'descripcion' => '10 núcleos (híbridos), 3.7 → 4.9 GHz, LGA 1700', 'precio' => 849.00, 'imagen' => 'imagenes/procesadores/i5_12600k.jpg'],
    ['id' => 210, 'marca' => 'Intel Core', 'modelo' => 'Core i3-13100', 'descripcion' => '4 núcleos / 8 hilos, 3.4 → 4.5 GHz, LGA 1700', 'precio' => 379.00, 'imagen' => 'imagenes/procesadores/i3_13100.jpg'],
    ['id' => 211, 'marca' => 'Intel Core', 'modelo' => 'Core i7-14700K', 'descripcion' => '20 núcleos híbridos (8P + 12E), hasta 5.6 GHz, LGA 1700', 'precio' => 1600.00, 'imagen' => 'imagenes/procesadores/i7_14700k.jpg'],
    ['id' => 212, 'marca' => 'Intel Core', 'modelo' => 'Core i9-14900K', 'descripcion' => '24 núcleos híbridos, hasta 6.0 GHz, tope de gama', 'precio' => 2799.00, 'imagen' => 'imagenes/procesadores/i9_14900k.jpg'],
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

$amd = array_values(array_filter($productos, fn($p) => stripos($p['marca'], 'AMD') !== false));
$intel = array_values(array_filter($productos, fn($p) => stripos($p['marca'], 'Intel') !== false));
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
              <li><a class="dropdown-item active" href="procesadores.php"><i class="bi bi-cpu"></i> Procesadores</a></li>
              <li><a class="dropdown-item" href="tarjetas.php"><i class="bi bi-gpu-card"></i> Tarjetas Gráficas</a></li>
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
      <h1 class="page-title">Catálogo de Procesadores</h1>
      <p class="page-sub">Selecciona entre nuestra amplia gama de procesadores AMD Ryzen e Intel Core. Precios referenciales en S/ (Perú 2025).</p>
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
      <h2 class="section-title">AMD Ryzen</h2>
      <?php if (count($amd) === 0): ?>
        <p class="text-center text-muted">No se encontraron procesadores AMD que coincidan.</p>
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

    <section class="mb-5">
      <h2 class="section-title">Intel Core</h2>
      <?php if (count($intel) === 0): ?>
        <p class="text-center text-muted">No se encontraron procesadores Intel que coincidan.</p>
      <?php else: ?>
        <div class="row g-4 catalog-grid">
          <?php foreach ($intel as $producto): ?>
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
