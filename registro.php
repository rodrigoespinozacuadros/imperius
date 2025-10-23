<?php
session_start();

if (isset($_SESSION['usuario'])) {
    header('Location: home.php');
    exit();
}

$registroExitoso = false;
$usuarioRegistrado = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuarioRegistrado = trim($_POST['usuario'] ?? '');
    $correo = trim($_POST['correo'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($usuarioRegistrado !== '' && $correo !== '' && $password !== '') {
        $registroExitoso = true;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Registro | PCBuilderPro</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link href="style.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
  <div class="login-container">
    <div class="login-box">
      <img src="imagenes/logoxd.png" alt="Logo" width="80" class="mb-3">
      <h2 class="register-title mb-3">Crea tu cuenta</h2>
      <p class="text-light mb-4">Únete a la comunidad <span class="text-info fw-bold">PCBuilderPro</span> y comienza a cotizar tus componentes de alto rendimiento.</p>

      <form method="post" action="">
        <div class="mb-3">
          <label class="form-label text-info" for="usuario">Usuario</label>
          <div class="input-group">
            <span class="input-group-text"><i class="bi bi-person"></i></span>
            <input type="text" id="usuario" name="usuario" class="form-control" placeholder="Nombre de usuario" required>
          </div>
        </div>

        <div class="mb-3">
          <label class="form-label text-info" for="correo">Correo Electrónico</label>
          <div class="input-group">
            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
            <input type="email" id="correo" name="correo" class="form-control" placeholder="example@email.com" required>
          </div>
        </div>

        <div class="mb-4">
          <label class="form-label text-info" for="password">Contraseña</label>
          <div class="input-group">
            <span class="input-group-text"><i class="bi bi-lock"></i></span>
            <input type="password" id="password" name="password" class="form-control" placeholder="••••••••" required>
          </div>
        </div>

        <button type="submit" class="btn btn-glow w-100">Registrar</button>
      </form>

      <div class="mt-4">
        <a href="login.php" class="text-info text-decoration-none d-block mt-3">¿Ya tienes una cuenta? Inicia sesión aquí</a>
      </div>
    </div>
  </div>

  <?php if ($registroExitoso): ?>
    <script>
      Swal.fire({
        icon: 'success',
        title: '¡Registro exitoso!',
        text: 'Bienvenido, <?= htmlspecialchars($usuarioRegistrado, ENT_QUOTES) ?>. Ya puedes iniciar sesión.',
        background: '#0d1117',
        color: '#00ffff',
        confirmButtonColor: '#00ffff'
      }).then(() => {
        window.location.href = 'login.php';
      });
    </script>
  <?php endif; ?>
</body>
</html>
