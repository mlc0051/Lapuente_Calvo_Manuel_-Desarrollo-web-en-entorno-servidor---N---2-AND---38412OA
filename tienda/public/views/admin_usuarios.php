<?php
declare(strict_types=1);
$u = Auth::user();
?>
<!doctype html>
<html lang="es">

<head>
  <meta charset="utf-8">
  <title>Admin | Usuarios</title>
  <link rel="stylesheet" href="assets/css/main.css">
</head>

<body>


  <?php require __DIR__ . '/partials/topbar.php'; ?>



  <main class="container">
    <h1 class="title">Administración de usuarios</h1>
    <p class="muted">Listado de usuarios. Puedes activar/desactivar, cambiar tipo o eliminar (no te deja borrarte a ti
      mismo).</p>

    <table class="tabla">
      <thead>
        <tr>
          <th>ID</th>
          <th>Nombre</th>
          <th>Email</th>
          <th>Tipo</th>
          <th>Activo</th>
          <th>Acciones</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($usuarios as $usr): ?>
          <tr>
            <td><?php echo (int) $usr['id_usuario']; ?></td>
            <td><?php echo htmlspecialchars($usr['nombre']); ?></td>
            <td><?php echo htmlspecialchars($usr['email']); ?></td>
            <td>
              <form method="post" action="index.php?route=admin_usuario_tipo"
                style="display:flex; gap:8px; align-items:center;">
                <input type="hidden" name="id_usuario" value="<?php echo (int) $usr['id_usuario']; ?>">
                <select name="tipo" class="input" style="max-width:160px;">
                  <option value="cliente" <?php echo ($usr['tipo'] === 'cliente' ? 'selected' : ''); ?>>cliente</option>
                  <option value="admin" <?php echo ($usr['tipo'] === 'admin' ? 'selected' : ''); ?>>admin</option>
                </select>
                <button class="btn btn--ghost" type="submit">Guardar</button>
              </form>
            </td>
            <td><?php echo ((int) $usr['activo'] === 1 ? 'Sí' : 'No'); ?></td>
            <td style="display:flex; gap:10px; flex-wrap:wrap;">
              <form method="post" action="index.php?route=admin_usuario_toggle">
                <input type="hidden" name="id_usuario" value="<?php echo (int) $usr['id_usuario']; ?>">
                <button class="btn btn--ghost" type="submit">
                  <?php echo ((int) $usr['activo'] === 1 ? 'Desactivar' : 'Activar'); ?>
                </button>
              </form>

              <?php if ((int) $usr['id_usuario'] !== (int) ($u['id_usuario'] ?? 0)): ?>
                <form method="post" action="index.php?route=admin_usuario_delete"
                  onsubmit="return confirm('¿Eliminar usuario?');">
                  <input type="hidden" name="id_usuario" value="<?php echo (int) $usr['id_usuario']; ?>">
                  <button class="btn" type="submit">Eliminar</button>
                </form>
              <?php else: ?>
                <span class="muted">Tú</span>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </main>

</body>

</html>