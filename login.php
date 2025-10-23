<?php
session_start();

if (isset($_SESSION['usuario'])) {
    header('Location: home.php');
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = trim($_POST['usuario'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($usuario === 'admin' && $password === '12345') {
        $_SESSION['usuario'] = $usuario;
        header('Location: home.php');
        exit();
    }

    $error = 'Usuario o contraseña incorrectos.';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login | PCBuilderPro</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="style.css" rel="stylesheet">
</head>
<body>
  <div class="login-container">
    <div class="login-box">
      <img src="imagenes/logoxd.png" alt="Logo" width="80" class="mb-3">
      <h2>Iniciar Sesión</h2>

      <?php if ($error !== ''): ?>
        <div class="alert alert-danger py-2" role="alert">
          <?= htmlspecialchars($error) ?>
        </div>
      <?php endif; ?>

      <form method="post" action="">
        <div class="mb-3 text-start">
          <label class="form-label" for="usuario">Usuario</label>
          <input type="text" id="usuario" name="usuario" class="form-control" required>
        </div>
        <div class="mb-3 text-start">
          <label class="form-label" for="password">Contraseña</label>
          <input type="password" id="password" name="password" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-neon w-100 mt-2">Ingresar</button>
      </form>

      <div class="mt-4">
        <a href="recuperar.php" class="text-info d-block mb-2 text-decoration-none">¿Olvidaste tu contraseña?</a>
        <a href="registro.php" class="btn btn-outline-info w-100 mt-2">Crear nueva cuenta</a>
      </div>

      <p class="mt-4 text-muted">© <?= date('Y') ?> PCBuilderPro</p>
    </div>
  </div>
</body>
</html>
