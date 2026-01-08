<?php
declare(strict_types=1);

$u = Auth::user();
$route = $_GET['route'] ?? 'home';

function active(string $r, string $current): string
{
  return $r === $current ? ' nav__link--active' : '';
}
?>
<div class="topbar">
  <div class="topbar__inner">
    <div class="brand">Tienda DAW</div>

    <nav class="nav">
      <a class="nav__link<?= active('home', $route) ?>" href="index.php">Inicio</a>
      <a class="nav__link<?= active('catalogo', $route) ?>" href="index.php?route=catalogo">Productos</a>

      <?php if ($u): ?>
        <a class="nav__link<?= active('carrito', $route) ?>" href="index.php?route=carrito">Carrito</a>
        <a class="nav__link<?= active('historico', $route) ?>" href="index.php?route=historico">Mis pedidos</a>

        <?php if (($u['tipo'] ?? '') === 'admin'): ?>
          <a class="nav__link<?= active('admin_usuarios', $route) ?>" href="index.php?route=admin_usuarios">Usuarios</a>
          <a class="nav__link<?= active('admin_productos', $route) ?>" href="index.php?route=admin_productos">Admin
            productos</a>
        <?php endif; ?>

        <a class="nav__link" href="index.php?route=logout">Salir</a>
      <?php else: ?>
        <a class="nav__link<?= active('login', $route) ?>" href="index.php?route=login">Login</a>
        <a class="nav__link<?= active('registro', $route) ?>" href="index.php?route=registro">Registro</a>
      <?php endif; ?>
    </nav>
  </div>
</div>