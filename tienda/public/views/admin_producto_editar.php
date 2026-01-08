<?php
declare(strict_types=1);
?>
<!doctype html>
<html lang="es">

<head>
  <meta charset="utf-8">
  <title>Editar producto | Tienda DAW</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="assets/css/main.css">
</head>

<body>

  <?php require __DIR__ . '/partials/topbar.php'; ?>


  <div class="container">
    <h1 class="title">Editar producto</h1>
    <p class="muted">Modifica los datos y guarda los cambios.</p>

    <?php if (!empty($error)): ?>
      <div class="alert alert--danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <section class="form">
      <form method="post" action="index.php?route=admin_productos_actualizar">
        <input type="hidden" name="id_producto" value="<?= (int) $producto['id_producto'] ?>">

        <label class="label">Nombre</label>
        <input class="input" name="nombre" value="<?= htmlspecialchars((string) $producto['nombre']) ?>" required>

        <label class="label">Descripción</label>
        <textarea class="input" name="descripcion"
          rows="4"><?= htmlspecialchars((string) ($producto['descripcion'] ?? '')) ?></textarea>

        <label class="label">Precio</label>
        <input class="input" name="precio" type="number" step="0.01" min="0"
          value="<?= htmlspecialchars((string) $producto['precio']) ?>" required>

        <label class="label">Stock</label>
        <input class="input" name="stock" type="number" min="0" value="<?= (int) $producto['stock'] ?>" required>

        <label class="label">Imagen (ruta/URL)</label>
        <input class="input" name="imagen" value="<?= htmlspecialchars((string) ($producto['imagen'] ?? '')) ?>">

        <div class="actions">
          <button class="btn" type="submit">Guardar cambios</button>
          <a class="btn btn--ghost" href="index.php?route=admin_productos">Volver</a>
        </div>
      </form>
    </section>
  </div>

</body>

</html>