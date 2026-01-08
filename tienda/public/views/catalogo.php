<?php
declare(strict_types=1);


$productos = $productos ?? [];
$u = Auth::user();

function producto_imagen(array $p): string
{
  $img = trim((string) ($p['imagen'] ?? ''));
  if ($img === '') {
    return 'assets/img/productos/placeholder.jpg';
  }
  return $img;
}
?>
<!doctype html>
<html lang="es">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Catálogo | Tienda DAW</title>
  <link rel="stylesheet" href="assets/css/main.css">
</head>

<body>


  <?php require __DIR__ . '/partials/topbar.php'; ?>



  <main class="container">
    <h1 class="title">Catálogo</h1>
    <p class="muted">Explora los productos disponibles y añádelos al carrito.</p>

    <?php if (empty($productos)): ?>
      <div class="alert alert--danger">No hay productos disponibles en este momento.</div>
    <?php else: ?>
      <section class="catalogo">
        <?php foreach ($productos as $p): ?>
          <?php
          $idProducto = (int) ($p['id_producto'] ?? 0);
          $nombre = (string) ($p['nombre'] ?? '');
          $desc = (string) ($p['descripcion'] ?? '');
          $precio = (float) ($p['precio'] ?? 0);
          $stock = (int) ($p['stock'] ?? 0);

          $sinStock = ($stock <= 0);
          $imgSrc = producto_imagen($p);
          ?>

          <article class="producto">
            <img class="producto__img" src="<?php echo htmlspecialchars($imgSrc); ?>"
              alt="<?php echo htmlspecialchars($nombre); ?>">

            <div class="producto__body">
              <h3><?php echo htmlspecialchars($nombre); ?></h3>

              <p><?php echo htmlspecialchars($desc); ?></p>

              <div class="producto__meta">
                <div class="price"><?php echo number_format($precio, 2); ?> €</div>
                <span class="badge <?php echo $sinStock ? 'badge--danger' : 'badge--ok'; ?>">
                  <?php echo $sinStock ? 'Sin stock' : ('Stock: ' . $stock); ?>
                </span>
              </div>

              <div class="producto__actions">
                <form method="post" action="index.php?route=carrito_add" style="flex:1;">
                  <input type="hidden" name="id_producto" value="<?php echo $idProducto; ?>">
                  <input type="hidden" name="cantidad" value="1">
                  <button class="btn" type="submit" <?php echo $sinStock ? 'disabled' : ''; ?>>
                    Añadir al carrito
                  </button>
                </form>

                <a class="btn btn--ghost" href="index.php?route=carrito">Ver carrito</a>
              </div>
            </div>
          </article>

        <?php endforeach; ?>
      </section>
    <?php endif; ?>
  </main>

</body>

</html>