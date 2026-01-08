<?php
declare(strict_types=1);
?>
<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <title>Confirmación | Tienda DAW</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="assets/css/main.css">
</head>

<body>

    <?php require __DIR__ . '/partials/topbar.php'; ?>

    <main class="container">
        <h1 class="title">Confirmación de compra</h1>

        <?php if (!empty($error)): ?>
            <div class="alert alert--danger"><?php echo htmlspecialchars((string) $error); ?></div>
            <div class="actions">
                <a class="btn" href="index.php?route=carrito">Volver al carrito</a>
                <a class="btn btn--ghost" href="index.php?route=catalogo">Seguir comprando</a>
            </div>
        <?php else: ?>
            <p class="muted">Pedido realizado correctamente.</p>

            <p><strong>Nº pedido:</strong> <?php echo (int) $resultado['id_pedido']; ?></p>
            <p><strong>Total:</strong> <?php echo number_format((float) $resultado['total'], 2); ?> €</p>

            <h2 style="margin-top:18px;">Productos adquiridos</h2>

            <ul>
                <?php foreach (($resultado['items'] ?? []) as $it): ?>
                    <li>
                        <?php echo htmlspecialchars((string) $it['nombre']); ?>
                        × <?php echo (int) $it['cantidad']; ?>
                        (<?php echo number_format((float) $it['precio'], 2); ?> €)
                    </li>
                <?php endforeach; ?>
            </ul>

            <div class="actions">
                <a class="btn" href="index.php?route=historico">Ver mis pedidos</a>
                <a class="btn btn--ghost" href="index.php?route=catalogo">Volver al catálogo</a>
            </div>
        <?php endif; ?>
    </main>

</body>

</html>