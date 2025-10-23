<?php
session_start();

if (isset($_SESSION['usuario'])) {
    header('Location: home.php');
    exit();
}

$mensaje = '';
$tipo = 'info';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $metodo = $_POST['metodo'] ?? 'correo';
    $correo = trim($_POST['correo'] ?? '');
    $telefono = trim($_POST['telefono'] ?? '');

    if ($metodo === 'correo' && $correo !== '') {
        $mensaje = "Se envió un enlace de recuperación a $correo (simulado).";
        $tipo = 'success';
    } elseif ($metodo === 'telefono' && $telefono !== '') {
        $mensaje = "Se envió un código de recuperación al número $telefono (simulado).";
        $tipo = 'success';
    } else {
        $mensaje = 'Por favor, completa el campo correspondiente según el método seleccionado.';
        $tipo = 'danger';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Recuperar Contraseña | PCBuilderPro</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="style.css" rel="stylesheet">
</head>
<body>
  <div class="login-container">
    <div class="login-box text-start">
      <div class="text-center">
        <img src="imagenes/logoxd.png" alt="Logo" width="90" class="mb-3">
        <h2 class="register-title">Recuperar Contraseña</h2>
        <p class="text-muted mb-4">Selecciona el método con el que deseas recuperar tu cuenta.</p>
      </div>

      <?php if ($mensaje !== ''): ?>
        <div class="alert alert-<?= htmlspecialchars($tipo) ?>" role="alert">
          <?= htmlspecialchars($mensaje) ?>
        </div>
      <?php endif; ?>

      <form method="post" action="">
        <div class="mb-3">
          <label class="form-label text-info" for="metodo">Método de Recuperación</label>
          <select name="metodo" id="metodo" class="form-select" onchange="toggleMetodo()" required>
            <option value="correo"<?= isset($metodo) && $metodo === 'correo' ? ' selected' : '' ?>>Correo Electrónico</option>
            <option value="telefono"<?= isset($metodo) && $metodo === 'telefono' ? ' selected' : '' ?>>Número de Teléfono</option>
          </select>
        </div>

        <div class="mb-3" id="correoField">
          <label class="form-label" for="correo">Correo Electrónico</label>
          <input type="email" name="correo" id="correo" class="form-control" placeholder="ejemplo@correo.com" value="<?= htmlspecialchars($correo ?? '') ?>">
        </div>

        <div class="mb-3 d-none" id="telefonoField">
          <label class="form-label" for="telefono">Número de Teléfono</label>
          <input type="tel" name="telefono" id="telefono" class="form-control" placeholder="+51 999 999 999" pattern="[0-9+ ]+" value="<?= htmlspecialchars($telefono ?? '') ?>">
        </div>

        <button type="submit" class="btn btn-neon w-100 mt-3">Enviar Recuperación</button>
      </form>

      <div class="mt-3 text-center">
        <a href="login.php" class="text-info text-decoration-none">← Volver al inicio de sesión</a>
      </div>
    </div>
  </div>

  <script>
    function toggleMetodo() {
      const metodo = document.getElementById('metodo').value;
      const correoField = document.getElementById('correoField');
      const telefonoField = document.getElementById('telefonoField');
      if (metodo === 'correo') {
        correoField.classList.remove('d-none');
        telefonoField.classList.add('d-none');
      } else {
        correoField.classList.add('d-none');
        telefonoField.classList.remove('d-none');
      }
    }

    toggleMetodo();
  </script>
</body>
</html>
