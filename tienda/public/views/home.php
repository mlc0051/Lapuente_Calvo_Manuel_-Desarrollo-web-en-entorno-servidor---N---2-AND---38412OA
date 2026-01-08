<?php
declare(strict_types=1);
$u = Auth::user();
?>
<!doctype html>
<html lang="es">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Inicio | Tienda DAW</title>
  <link rel="stylesheet" href="assets/css/main.css">
</head>

<body>


  <?php require __DIR__ . '/partials/topbar.php'; ?>



  <main class="container">
    <h1 class="title">Bienvenido</h1>
    <p class="muted">Proyecto 2º DAW con arquitectura de 3 capas (Presentación / Negocio / Datos).</p>

    <?php if (!$u): ?>
      <div class="actions">
        <a class="btn" href="index.php?route=login">Iniciar sesión</a>
        <a class="btn btn--ghost" href="index.php?route=registro">Crear cuenta</a>
        <a class="btn btn--ghost" href="index.php?route=catalogo">Ver catálogo</a>
      </div>
    <?php else: ?>
      <p class="muted">Has iniciado sesión como <strong><?php echo Helpers::e($u['nombre']); ?></strong>.</p>
      <div class="actions">
        <a class="btn" href="index.php?route=catalogo">Ir al catálogo</a>
        <a class="btn btn--ghost" href="index.php?route=carrito">Ver carrito</a>
        <a class="btn btn--ghost" href="index.php?route=historico">Mis pedidos</a>
      </div>
    <?php endif; ?>
  </main>

  <script src="assets/js/main.js"></script>
</body>

</html>