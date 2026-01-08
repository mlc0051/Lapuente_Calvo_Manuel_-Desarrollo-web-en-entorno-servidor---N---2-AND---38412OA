<?php
declare(strict_types=1);

/** @var array $pedidos */
/** @var array|null $u */

$u = Auth::user();
?>
<!doctype html>
<html lang="es">

<head>
  <meta charset="utf-8">
  <title>Mis pedidos | Tienda DAW</title>
  <link rel="stylesheet" href="assets/css/main.css">
</head>

<body>

  <?php require __DIR__ . '/partials/topbar.php'; ?>

  <div class="container">
    <h1 class="title">Mis pedidos</h1>
    <p class="muted">Histórico de compras asociadas a tu usuario.</p>

    <?php if (empty($pedidos)): ?>
      <div class="alert">
        No tienes pedidos todavía.
        <div class="actions" style="margin-top:12px;">
          <a class="btn" href="index.php?route=catalogo">Ir al catálogo</a>
        </div>
      </div>
    <?php else: ?>

      <?php foreach ($pedidos as $p): ?>
        <div class="panel" style="padding:16px; margin-top:16px;">
          <div style="display:flex; justify-content:space-between; align-items:center; gap:12px; flex-wrap:wrap;">
            <strong>Pedido #<?= (int) ($p['id_pedido'] ?? 0) ?></strong>
            <div style="color:var(--muted);">
              <?= htmlspecialchars((string) ($p['fecha'] ?? '')) ?>
            </div>
            <strong><?= number_format((float) ($p['total'] ?? 0), 2) ?> €</strong>
          </div>

          <table class="tabla">
            <thead>
              <tr>
                <th>Producto</th>
                <th>Precio</th>
                <th style="width:110px;">Cantidad</th>
                <th style="width:120px;">Subtotal</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach (($p['items'] ?? []) as $it): ?>
                <tr>
                  <td><?= htmlspecialchars((string) ($it['nombre_producto'] ?? '')) ?></td>
                  <td><?= number_format((float) ($it['precio_unitario'] ?? 0), 2) ?> €</td>
                  <td><?= (int) ($it['cantidad'] ?? 0) ?></td>
                  <td><?= number_format((float) ($it['subtotal'] ?? 0), 2) ?> €</td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endforeach; ?>

    <?php endif; ?>
  </div>

</body>

</html>