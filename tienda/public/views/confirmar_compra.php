<?php
declare(strict_types=1);
?>
<!doctype html>
<html lang="es">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Confirmación | Tienda DAW</title>
  <link rel="stylesheet" href="assets/css/main.css">
</head>

<body>


  <?php require __DIR__ . '/partials/topbar.php'; ?>



  <main class="container">
    <h1 class="title">Confirmación de compra</h1>

    <?php if (!empty($error)): ?>
      <p class="muted"><?php echo Helpers::e($error); ?></p>
      <a class="btn" href="index.php?route=carrito">Volver al carrito</a>
    <?php else: ?>
      <p>Pedido realizado correctamente.</p>
      <p><strong>Total:</strong> <?php echo number_format((float) $resultado['total'], 2); ?> €</p>

      <div class="panel panel--pad">
        <ul class="list">
          <?php
          $items = $items ?? ($data['items'] ?? ($pedido['items'] ?? []));
          if (!is_array($items)) {
            $items = [];
          }
          ?>

          <?php foreach ($items as $it): ?>

          <?php endforeach; ?>

        </ul>
      </div>

      <div class="actions">
        <a class="btn" href="index.php?route=historico">Ver mis pedidos</a>
        <a class="btn btn--ghost" href="index.php?route=catalogo">Volver al catálogo</a>
      </div>
    <?php endif; ?>
  </main>

</body>

</html>