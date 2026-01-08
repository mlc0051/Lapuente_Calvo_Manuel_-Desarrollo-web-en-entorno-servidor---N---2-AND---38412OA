<?php
declare(strict_types=1);
?>
<!doctype html>
<html lang="es">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Registro | Tienda DAW</title>
  <link rel="stylesheet" href="assets/css/main.css">
</head>

<body>

  <?php require __DIR__ . '/partials/topbar.php'; ?>



  <main class="container">
    <h1 class="title">Crear cuenta</h1>
    <p class="muted">Registro rápido para clientes.</p>

    <?php if (!empty($error)): ?>
      <div class="alert alert--danger"><?php echo Helpers::e($error); ?></div>
    <?php endif; ?>

    <form class="form" method="post" action="index.php?route=registro_submit">
      <label class="label">Nombre</label>
      <input class="input" type="text" name="nombre" required>

      <label class="label">Email</label>
      <input class="input" type="email" name="email" required>

      <label class="label">Contraseña (mínimo 6 caracteres)</label>
      <input class="input" type="password" name="password" minlength="6" required>

      <button class="btn" type="submit">Registrarme</button>
      <a class="btn btn--ghost" href="index.php?route=login">Ya tengo cuenta</a>
    </form>
  </main>

</body>

</html>