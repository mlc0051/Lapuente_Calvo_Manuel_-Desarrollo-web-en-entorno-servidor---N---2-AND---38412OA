<?php
declare(strict_types=1);
?>
<!doctype html>
<html lang="es">

<head>
  <meta charset="utf-8">
  <title>Carrito | Tienda DAW</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="assets/css/main.css">
</head>

<body>

  <?php require __DIR__ . '/partials/topbar.php'; ?>

  <main class="container">
    <h1 class="title">Carrito</h1>

    <?php if (!empty($error)): ?>
      <div class="alert alert--danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <?php if (empty($items)): ?>
      <p class="muted">Tu carrito está vacío.</p>
      <a class="btn" href="index.php?route=catalogo">Volver al catálogo</a>
    <?php else: ?>

      <form method="post" action="index.php?route=carrito_update">
        <table class="tabla">
          <thead>
            <tr>
              <th>Producto</th>
              <th>Precio</th>
              <th style="width:140px;">Cantidad</th>
              <th>Subtotal</th>
              <th style="width:120px;"></th>
            </tr>
          </thead>
          <tbody>
            <?php $total = 0.0; ?>
            <?php foreach ($items as $it): ?>
              <?php
              $cant = (int) $it['cantidad'];
              $precio = (float) $it['precio'];
              $sub = $precio * $cant;
              $total += $sub;
              ?>
              <tr>
                <td><?= htmlspecialchars((string) $it['nombre']) ?></td>
                <td><?= number_format($precio, 2) ?> €</td>
                <td>
                  <input class="input" type="number" min="0" step="1" name="cantidades[<?= (int) $it['id_producto'] ?>]"
                    value="<?= $cant ?>">
                </td>
                <td><?= number_format($sub, 2) ?> €</td>
                <td>
                  <form method="post" action="index.php?route=carrito_remove">
                    <input type="hidden" name="id_producto" value="<?= (int) $it['id_producto'] ?>">
                    <button class="btn btn--ghost" type="submit">Quitar</button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>

        <div class="actions" style="margin-top:14px;">
          <button class="btn" type="submit">Actualizar carrito</button>
          <a class="btn btn--ghost" href="index.php?route=catalogo">Seguir comprando</a>
        </div>
      </form>

      <p class="total">Total: <?= number_format($total, 2) ?> €</p>

      <div class="actions">
        <a class="btn" href="index.php?route=confirmar_compra">Confirmar compra</a>
      </div>

    <?php endif; ?>
  </main>

</body>

</html>