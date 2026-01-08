<?php
declare(strict_types=1);
?>
<!doctype html>
<html lang="es">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login | Tienda DAW</title>
  <link rel="stylesheet" href="assets/css/main.css">
</head>

<body>


  <?php require __DIR__ . '/partials/topbar.php'; ?>



  <main class="container">
    <h1 class="title">Iniciar sesión</h1>
    <p class="muted">Accede con tu cuenta.</p>

    <?php if (!empty($error)): ?>
      <div class="alert alert--danger"><?php echo Helpers::e($error); ?></div>
    <?php endif; ?>

    <form class="form" method="post" action="index.php?route=login_submit">
      <label class="label">Email</label>
      <input class="input" type="email" name="email" required>

      <label class="label">Contraseña</label>
      <input class="input" type="password" name="password" required>

      <button class="btn" type="submit">Entrar</button>
      <a class="btn btn--ghost" href="index.php?route=registro">Crear cuenta</a>
    </form>
  </main>

</body>

</html>