<?php
declare(strict_types=1);

$u = Auth::user();
?>
<!doctype html>
<html lang="es">

<head>
  <meta charset="utf-8">
  <title>Admin productos | Tienda DAW</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="assets/css/main.css">
</head>

<body>

  <?php require __DIR__ . '/partials/topbar.php'; ?>


  <div class="container">
    <h1 class="title">Admin productos</h1>
    <p class="muted">Alta, edición y borrado de productos (solo administrador).</p>

    <?php if (!empty($error)): ?>
      <div class="alert alert--danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <section class="form">
      <div class="label">Crear producto</div>

      <form method="post" action="index.php?route=admin_productos_crear">
        <label class="label">Nombre</label>
        <input class="input" name="nombre" required>

        <label class="label">Descripción</label>
        <textarea class="input" name="descripcion" rows="3"></textarea>

        <label class="label">Precio</label>
        <input class="input" name="precio" type="number" step="0.01" min="0" required>

        <label class="label">Stock</label>
        <input class="input" name="stock" type="number" min="0" required>

        <label class="label">Imagen (ruta/URL)</label>
        <input class="input" name="imagen" placeholder="assets/img/producto.jpg o URL">

        <button class="btn" type="submit">Crear</button>
      </form>
    </section>

    <h2 style="margin-top:26px;">Productos</h2>

    <table class="tabla">
      <thead>
        <tr>
          <th>ID</th>
          <th>Nombre</th>
          <th>Precio</th>
          <th>Stock</th>
          <th style="width:220px;">Acciones</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($productos as $p): ?>
          <tr>
            <td><?= (int) $p['id_producto'] ?></td>
            <td><?= htmlspecialchars((string) $p['nombre']) ?></td>
            <td><?= number_format((float) $p['precio'], 2) ?> €</td>
            <td><?= (int) $p['stock'] ?></td>
            <td>
              <a class="btn btn--ghost"
                href="index.php?route=admin_productos_editar&id=<?= (int) $p['id_producto'] ?>">Editar</a>

              <form method="post" action="index.php?route=admin_productos_eliminar" style="display:inline;">
                <input type="hidden" name="id_producto" value="<?= (int) $p['id_producto'] ?>">
                <button class="btn btn--ghost" type="submit"
                  onclick="return confirm('¿Eliminar producto?');">Eliminar</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>

  </div>
</body>

</html>